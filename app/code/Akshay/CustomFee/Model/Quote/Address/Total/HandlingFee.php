<?php

namespace Akshay\CustomFee\Model\Quote\Address\Total;

use Magento\Quote\Model\Quote\Address\Total\AbstractTotal;
use Akshay\CustomFee\Helper\Data;

class CustomFee extends AbstractTotal
{
    protected $dataHelper;

    public function __construct(Data $dataHelper)
    {
        $this->setCode('custom_fee');
        $this->dataHelper = $dataHelper;
    }

    public function collect(
        \Magento\Quote\Model\Quote $quote,
        \Magento\Quote\Api\Data\ShippingAssignmentInterface $shippingAssignment,
        \Magento\Quote\Model\Quote\Address\Total $total
    ) {
        parent::collect($quote, $shippingAssignment, $total);

        if (!count($shippingAssignment->getItems())) {
            return $this;
        }

        $fee = $this->dataHelper->getHandlingFee();

        $total->addTotalAmount('custom_fee', $fee);
        $total->addBaseTotalAmount('custom_fee', $fee);

        $quote->setData('custom_fee', $fee);

        return $this;
    }

    public function fetch(
        \Magento\Quote\Model\Quote $quote,
        \Magento\Quote\Model\Quote\Address\Total $total
    ) {
        return [
            'code' => 'custom_fee',
            'title' => 'Custom Fee',
            'value' => $quote->getData('custom_fee')
        ];
    }
}