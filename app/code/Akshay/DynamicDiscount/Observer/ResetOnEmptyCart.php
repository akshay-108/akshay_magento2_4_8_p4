<?php

namespace Akshay\DynamicDiscount\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Item as QuoteItem;
use Akshay\DynamicDiscount\Model\DiscountManager;

class ResetOnEmptyCart implements ObserverInterface
{
    private $discountManager;

    public function __construct(
         DiscountManager $discountManager
    ) {
        $this->discountManager = $discountManager;
    }

    public function execute(Observer $observer): void
    {
        $quote = $this->resolveQuote($observer);
        if ($quote === null || $this->hasVisibleItems($quote)) {
            return;
        }

        $this->discountManager->reset($quote);
    }

    private function resolveQuote(Observer $observer): ?Quote
    {
        $cart = $observer->getEvent()->getCart();
        if ($cart && method_exists($cart, 'getQuote')) {
            $quote = $cart->getQuote();
            if ($quote instanceof Quote) {
                return $quote;
            }
        }

        $quote = $observer->getEvent()->getQuote();
        if ($quote instanceof Quote) {
            return $quote;
        }

        $item = $observer->getEvent()->getQuoteItem() ?? $observer->getEvent()->getItem();
        if ($item instanceof QuoteItem && $item->getQuote() instanceof Quote) {
            return $item->getQuote();
        }

        return null;
    }

    private function hasVisibleItems(Quote $quote): bool
    {
        foreach ($quote->getAllVisibleItems() as $item) {
            if ((float)$item->getQty() > 0) {
                return true;
            }
        }

        return false;
    }
}
