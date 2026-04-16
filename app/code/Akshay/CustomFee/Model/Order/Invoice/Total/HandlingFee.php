<?php

namespace Akshay\CustomFee\Model\Order\Invoice\Total;

use Magento\Sales\Model\Order\Invoice\Total\AbstractTotal;
use Akshay\CustomFee\Helper\Data;

class CustomFee extends AbstractTotal
{
    protected $dataHelper;

    public function __construct(Data $dataHelper)
    {
        $this->dataHelper = $dataHelper;
    }

    public function collect(\Magento\Sales\Model\Order\Invoice $invoice)
    {
        $order = $invoice->getOrder();
        $fee = $order->getData('custom_fee');

        if ($fee > 0) {
            $invoice->setData('custom_fee', $fee);
            $invoice->setGrandTotal($invoice->getGrandTotal() + $fee);
            $invoice->setBaseGrandTotal($invoice->getBaseGrandTotal() + $fee);
        }

        return $this;
    }
}
