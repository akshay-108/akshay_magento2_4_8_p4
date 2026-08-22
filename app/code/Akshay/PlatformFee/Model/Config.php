<?php

namespace Akshay\PlatformFee\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    public const CODE = 'platform_fee';

    private const XML_PATH_ENABLED = 'akshay_platform_fee/general/enabled';
    private const XML_PATH_AMOUNT = 'akshay_platform_fee/general/amount';
    private const XML_PATH_TITLE = 'akshay_platform_fee/general/title';

    private $scopeConfig;

    public function __construct(
        ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getAmount(?int $storeId = null): float
    {
        return (float)$this->scopeConfig->getValue(self::XML_PATH_AMOUNT, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getTitle(?int $storeId = null): string
    {
        $title = (string)$this->scopeConfig->getValue(self::XML_PATH_TITLE, ScopeInterface::SCOPE_STORE, $storeId);
        return $title !== '' ? $title : (string)__('Platform Fee');
    }
}
