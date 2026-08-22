<?php

namespace Akshay\PlatformFee\Plugin\Quote;

use Magento\Quote\Api\CartTotalRepositoryInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\TotalSegmentInterfaceFactory;
use Magento\Quote\Api\Data\TotalsExtensionFactory;
use Magento\Quote\Api\Data\TotalsInterface;
use Akshay\PlatformFee\Model\Config;

class CartTotalRepositoryPlugin
{
    private $quoteRepository;
    private $segmentFactory;
    private $extensionFactory;
    private $config;

    public function __construct(
        CartRepositoryInterface $quoteRepository,
        TotalSegmentInterfaceFactory $segmentFactory,
        TotalsExtensionFactory $extensionFactory,
        Config $config
    ) {
        $this->quoteRepository = $quoteRepository;
        $this->segmentFactory = $segmentFactory;
        $this->extensionFactory = $extensionFactory;
        $this->config = $config;
    }

    public function afterGet(
        CartTotalRepositoryInterface $subject,
        TotalsInterface $totals,
        $cartId
    ): TotalsInterface {
        try {
            $quote = $this->quoteRepository->getActive($cartId);
        } catch (\Exception) {
            return $totals;
        }

        $amount = (float)$quote->getPlatformFee();
        if ($amount <= 0) {
            return $totals;
        }

        $extension = $totals->getExtensionAttributes() ?: $this->extensionFactory->create();
        $extension->setPlatformFee($amount);
        $extension->setBasePlatformFee((float)$quote->getBasePlatformFee());
        $totals->setExtensionAttributes($extension);

        $segments = $totals->getTotalSegments() ?: [];
        if (!isset($segments[Config::CODE])) {
            $segment = $this->segmentFactory->create();
            $segment->setCode(Config::CODE);
            $segment->setTitle($this->config->getTitle((int)$quote->getStoreId()));
            $segment->setValue($amount);
            $segments[Config::CODE] = $segment;
            $totals->setTotalSegments($segments);
        }

        return $totals;
    }
}
