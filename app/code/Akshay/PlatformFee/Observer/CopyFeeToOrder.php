<?php

namespace Akshay\PlatformFee\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote;
use Magento\Sales\Model\Order;

class CopyFeeToOrder implements ObserverInterface
{
    public function execute(Observer $observer): void
    {
        $quote = $observer->getEvent()->getQuote();
        $order = $observer->getEvent()->getOrder();
        if (!$quote instanceof Quote || !$order instanceof Order) {
            return;
        }

        $fee = (float)$quote->getPlatformFee();
        if ($fee <= 0) {
            return;
        }

        $order->setPlatformFee($fee);
        $order->setBasePlatformFee((float)$quote->getBasePlatformFee());
    }
}
