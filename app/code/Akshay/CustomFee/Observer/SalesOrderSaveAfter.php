<?php

namespace Akshay\CustomFee\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Akshay\CustomFee\Helper\Data;

class SalesOrderSaveAfter implements ObserverInterface
{
    protected $dataHelper;

    public function __construct(Data $dataHelper)
    {
        $this->dataHelper = $dataHelper;
    }

    public function execute(Observer $observer)
    {
        $order = $observer->getEvent()->getOrder();

        $fee = $this->dataHelper->getHandlingFee();
        $order->setData('custom_fee', $fee);
        // VERY IMPORTANT: use resource save (not full save)
        $order->getResource()->saveAttribute($order, 'custom_fee');
    }
}
