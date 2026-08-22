<?php
/**
 * Copyright © Sandesh. All rights reserved.
 */
declare(strict_types=1);

namespace Akshay\DynamicDiscount\Block\Adminhtml\Order;

use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template;

class Totals extends Template
{
    /**
     * Relabel Magento's Discount total as Lucky Discount when that is the source.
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

        $percent = (int)$source->getData('dynamic_discount_percent');
        if ($percent <= 0 && method_exists($source, 'getOrder') && $source->getOrder()) {
            $percent = (int)$source->getOrder()->getData('dynamic_discount_percent');
        }
        if ($percent <= 0) {
            return $this;
        }

        $discountTotal = $parent->getTotal('discount');
        if ($discountTotal) {
            $discountTotal->setLabel(__('Lucky Discount (%1%)', $percent));
            return $this;
        }

        $amount = (float)$source->getData('dynamic_discount_amount');
        $baseAmount = (float)$source->getData('base_dynamic_discount_amount');
        if ($amount == 0.0 && method_exists($source, 'getOrder') && $source->getOrder()) {
            $amount = (float)$source->getOrder()->getData('dynamic_discount_amount');
            $baseAmount = (float)$source->getOrder()->getData('base_dynamic_discount_amount');
        }
        if ($amount == 0.0) {
            return $this;
        }

        $parent->addTotalBefore(
            new DataObject([
                'code' => 'dynamic_discount',
                'strong' => false,
                'value' => -abs($amount),
                'base_value' => -abs($baseAmount),
                'label' => __('Lucky Discount (%1%)', $percent),
            ]),
            'grand_total'
        );

        return $this;
    }
}
