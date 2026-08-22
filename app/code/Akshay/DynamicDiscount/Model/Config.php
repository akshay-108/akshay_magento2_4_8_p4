<?php

namespace Akshay\DynamicDiscount\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_PATH_ENABLED = 'akshay_dynamic_discount/general/enabled';
    private const XML_PATH_MIN_PERCENT = 'akshay_dynamic_discount/general/min_percent';
    private const XML_PATH_MAX_PERCENT = 'akshay_dynamic_discount/general/max_percent';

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

    public function getMinPercent(?int $storeId = null): int
    {
        $min = (int)$this->scopeConfig->getValue(self::XML_PATH_MIN_PERCENT, ScopeInterface::SCOPE_STORE, $storeId);
        return max(1, min(100, $min > 0 ? $min : 5));
    }

    public function getMaxPercent(?int $storeId = null): int
    {
        $max = (int)$this->scopeConfig->getValue(self::XML_PATH_MAX_PERCENT, ScopeInterface::SCOPE_STORE, $storeId);
        $max = max(1, min(100, $max > 0 ? $max : 20));
        return max($this->getMinPercent($storeId), $max);
    }
}
