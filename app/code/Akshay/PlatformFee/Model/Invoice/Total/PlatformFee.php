<?php

namespace Akshay\PlatformFee\Model\Invoice\Total;

use Magento\Sales\Model\Order\Invoice;
use Magento\Sales\Model\Order\Invoice\Total\AbstractTotal;

class PlatformFee extends AbstractTotal
{
    /**
     * @inheritDoc
     */
    public function collect(Invoice $invoice)
    {
        $order = $invoice->getOrder();
        $fee = (float)$order->getPlatformFee();
        $baseFee = (float)$order->getBasePlatformFee();
        if ($fee == 0.0) {
            return $this;
        }

        $alreadyInvoiced = 0.0;
        $alreadyInvoicedBase = 0.0;
        foreach ($order->getInvoiceCollection() as $existing) {
            if (!$existing->getId() || (int)$existing->getId() === (int)$invoice->getId()) {
                continue;
            }
            if ((int)$existing->getState() === Invoice::STATE_CANCELED) {
                continue;
            }
            $alreadyInvoiced += (float)$existing->getPlatformFee();
            $alreadyInvoicedBase += (float)$existing->getBasePlatformFee();
        }

        $left = $fee - $alreadyInvoiced;
        $baseLeft = $baseFee - $alreadyInvoicedBase;
        if ($left <= 0) {
            return $this;
        }

        $invoice->setPlatformFee($left);
        $invoice->setBasePlatformFee($baseLeft);
        $invoice->setGrandTotal((float)$invoice->getGrandTotal() + $left);
        $invoice->setBaseGrandTotal((float)$invoice->getBaseGrandTotal() + $baseLeft);

        return $this;
    }
}
