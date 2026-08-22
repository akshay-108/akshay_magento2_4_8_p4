<?php

namespace Akshay\PlatformFee\Block\Sales;

use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Akshay\PlatformFee\Model\Config;

class Totals extends Template
{
    private $config;

    public function __construct(
        Context $context,
        Config $config,
        array $data = []
    ) {
        $this->config = $config;
        parent::__construct($context, $data);
    }

    /**
     * Add Platform Fee to parent totals before grand total.
     */
    public function initTotals(): self
    {
        $parent = $this->getParentBlock();
        if (!$parent) {
            return $this;
        }

        $source = $parent->getSource();
        if ($source === null) {
            return $this;
        }

        $amount = (float)$source->getPlatformFee();
        if ($amount == 0.0) {
            return $this;
        }

        $parent->addTotalBefore(
            new DataObject([
                'code' => Config::CODE,
                'strong' => false,
                'value' => $amount,
                'base_value' => (float)$source->getBasePlatformFee(),
                'label' => $this->config->getTitle($this->resolveStoreId($source)),
            ]),
            'grand_total'
        );

        return $this;
    }

    private function resolveStoreId(object $source): ?int
    {
        if (method_exists($source, 'getStoreId') && $source->getStoreId()) {
            return (int)$source->getStoreId();
        }
        if (method_exists($source, 'getOrder') && $source->getOrder()) {
            return (int)$source->getOrder()->getStoreId();
        }

        return null;
    }
}
