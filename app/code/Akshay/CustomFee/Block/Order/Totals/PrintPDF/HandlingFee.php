<?php

namespace Akshay\CustomFee\Block\Order\Totals\PrintPDF;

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

        $fee = $order->getData('custom_fee');

        if (!$fee || $fee <= 0) {
            return $this;
        }

        $total = new DataObject([
            'code'  => 'custom_fee',
            'value' => $fee,
            'label' => __('Custom Fee'),
        ]);

        $parent->addTotal($total, 'shipping');

        return $this;
    }
}