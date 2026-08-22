<?php

namespace Akshay\DynamicDiscount\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

class ConfigProvider implements ConfigProviderInterface
{
    private $checkoutSession;
    private $discountManager;
    private $config;

    public function __construct(
        CheckoutSession $checkoutSession,
        DiscountManager $discountManager,
        Config $config
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->discountManager = $discountManager;
        $this->config = $config;
    }

    /**
     * @return array<string, mixed>
     */
    public function getConfig(): array
    {
        $percent = null;
        $amount = 0.0;
        try {
            $quote = $this->checkoutSession->getQuote();
            $percent = $this->discountManager->getPercent($quote);
            $amount = (float)$quote->getData('dynamic_discount_amount');
        } catch (LocalizedException | NoSuchEntityException) {
            $percent = null;
        }

        return [
            'akshayDynamicDiscount' => [
                'enabled' => $this->config->isEnabled(),
                'percent' => $percent,
                'amount' => $amount,
                'title' => $percent ? (string)__('Lucky Discount (%1%)', $percent) : (string)__('Lucky Discount'),
            ],
        ];
    }
}
