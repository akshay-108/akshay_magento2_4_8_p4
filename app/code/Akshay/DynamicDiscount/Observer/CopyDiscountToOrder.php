<?php

namespace Akshay\DynamicDiscount\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote;
use Magento\Sales\Model\Order;
use Akshay\DynamicDiscount\Model\DiscountManager;

class CopyDiscountToOrder implements ObserverInterface
{
    private $discountManager;

    public function __construct(
        DiscountManager $discountManager
    ) {
        $this->discountManager = $discountManager;
    }

    public function execute(Observer $observer): void
    {
        $quote = $observer->getEvent()->getQuote();
        $order = $observer->getEvent()->getOrder();
        if (!$quote instanceof Quote || !$order instanceof Order) {
            return;
        }

        $percent = (int)$quote->getData('dynamic_discount_percent');
        if ($percent <= 0) {
            $percent = (int)$this->discountManager->getPercent($quote);
        }
        if ($percent <= 0) {
            return;
        }

        $order->setData('dynamic_discount_percent', $percent);
        $order->setData(
            'dynamic_discount_amount',
            $quote->getData('dynamic_discount_amount') ?: $order->getData('dynamic_discount_amount')
        );
        $order->setData(
            'base_dynamic_discount_amount',
            $quote->getData('base_dynamic_discount_amount') ?: $order->getData('base_dynamic_discount_amount')
        );

        $label = (string)__('Lucky Discount %1%', $percent);
        $existing = trim((string)$order->getDiscountDescription());
        if ($existing === '') {
            $order->setDiscountDescription($label);
            return;
        }
        if (!str_contains($existing, $label)) {
            $order->setDiscountDescription($existing . ', ' . $label);
        }
    }
}
