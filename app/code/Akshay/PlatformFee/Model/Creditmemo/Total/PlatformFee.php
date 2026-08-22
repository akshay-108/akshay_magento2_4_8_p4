<?php

namespace Akshay\PlatformFee\Model\Creditmemo\Total;

use Magento\Sales\Model\Order\Creditmemo;
use Magento\Sales\Model\Order\Creditmemo\Total\AbstractTotal;

class PlatformFee extends AbstractTotal
{
    /**
     * @inheritDoc
     */
    public function collect(Creditmemo $creditmemo)
    {
        $order = $creditmemo->getOrder();
        $fee = (float)$order->getPlatformFee();
        $baseFee = (float)$order->getBasePlatformFee();
        if ($fee == 0.0) {
            return $this;
        }

        $alreadyRefunded = 0.0;
        $alreadyRefundedBase = 0.0;
        foreach ($order->getCreditmemosCollection() as $existing) {
            if (!$existing->getId() || (int)$existing->getId() === (int)$creditmemo->getId()) {
                continue;
            }
            $alreadyRefunded += (float)$existing->getPlatformFee();
            $alreadyRefundedBase += (float)$existing->getBasePlatformFee();
        }

        $left = $fee - $alreadyRefunded;
        $baseLeft = $baseFee - $alreadyRefundedBase;
        if ($left <= 0) {
            return $this;
        }

        $creditmemo->setPlatformFee($left);
        $creditmemo->setBasePlatformFee($baseLeft);
        $creditmemo->setGrandTotal((float)$creditmemo->getGrandTotal() + $left);
        $creditmemo->setBaseGrandTotal((float)$creditmemo->getBaseGrandTotal() + $baseLeft);

        return $this;
    }
}
