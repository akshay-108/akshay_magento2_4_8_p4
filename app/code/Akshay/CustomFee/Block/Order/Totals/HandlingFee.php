<?php

namespace Akshay\CustomFee\Block\Order\Totals;

use Magento\Framework\View\Element\Template;
use Magento\Framework\DataObject;

class CustomFee extends Template
{
    public function initTotals()
    {
        $parent = $this->getParentBlock();

        if (!$parent) {
            return $this;
        }

        $order = $parent->getOrder();

        $fee = $order->getData('handling_fee');

        if (!$fee || $fee <= 0) {
            return $this;
        }

        $total = new DataObject([
            'code'  => 'handling_fee',
            'value' => $fee,
            'label' => __('Handling Fee'),
        ]);

        $parent->addTotal($total, 'shipping');

        return $this;
    }
}