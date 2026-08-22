<?php

namespace Akshay\SpecialInstruction\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_PATH_ENABLED = 'akshay_special_instruction/general/enabled';
    private const XML_PATH_MAX_LENGTH = 'akshay_special_instruction/general/max_length';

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

    public function getMaxLength(?int $storeId = null): int
    {
        $length = (int)$this->scopeConfig->getValue(self::XML_PATH_MAX_LENGTH, ScopeInterface::SCOPE_STORE, $storeId);
        return $length > 0 ? $length : 1000;
    }
}
