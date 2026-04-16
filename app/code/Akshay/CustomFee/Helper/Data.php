<?php

namespace Akshay\CustomFee\Helper;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Data extends \Magento\Framework\App\Helper\AbstractHelper 
{
    protected $scopeConfig;

    public function __construct(ScopeConfigInterface $scopeConfig) {
        $this->scopeConfig = $scopeConfig;
    }

    public function getHandlingFee() {
        // Path format: 'section/group/field'
        return $this->scopeConfig->getValue(
            'custom_config/configuration/custom_fee',
            ScopeInterface::SCOPE_STORE
        );
    }
}
