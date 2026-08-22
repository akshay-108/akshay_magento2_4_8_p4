<?php

namespace Akshay\SpecialInstruction\ViewModel;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\Store\Model\StoreManagerInterface;
use Akshay\SpecialInstruction\Model\Config;

class CartInstruction implements ArgumentInterface
{
    private $config;
    private $urlBuilder;
    private $storeManager;

    public function __construct(
        Config $config,
        UrlInterface $urlBuilder,
        StoreManagerInterface $storeManager
    ) {
        $this->config = $config;
        $this->urlBuilder = $urlBuilder;
        $this->storeManager = $storeManager;
    }

    public function isEnabled(): bool
    {
        return $this->config->isEnabled($this->getStoreId());
    }

    public function getMaxLength(): int
    {
        return $this->config->getMaxLength($this->getStoreId());
    }

    public function getSaveUrl(): string
    {
        return $this->urlBuilder->getUrl('specialinstruction/cart/save');
    }

    public function getInstruction(AbstractItem $item): string
    {
        return (string)$item->getData('special_instruction');
    }

    private function getStoreId(): int
    {
        return (int)$this->storeManager->getStore()->getId();
    }
}
