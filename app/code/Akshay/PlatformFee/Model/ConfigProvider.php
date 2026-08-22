<?php

namespace Akshay\PlatformFee\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

class ConfigProvider implements ConfigProviderInterface
{
    private $config;
    private $checkoutSession;

    public function __construct(
        Config $config,
        CheckoutSession $checkoutSession
    ) {
        $this->config = $config;
        $this->checkoutSession = $checkoutSession;
    }

    /**
     * @return array<string, mixed>
     */
    public function getConfig(): array
    {
        $amount = 0.0;
        try {
            $amount = (float)$this->checkoutSession->getQuote()->getPlatformFee();
        } catch (LocalizedException | NoSuchEntityException) {
            $amount = 0.0;
        }

        if ($amount <= 0 && $this->config->isEnabled()) {
            $amount = $this->config->getAmount();
        }

        return [
            'akshayPlatformFee' => [
                'title' => $this->config->getTitle(),
                'enabled' => $this->config->isEnabled(),
                'amount' => $amount,
            ],
        ];
    }
}
