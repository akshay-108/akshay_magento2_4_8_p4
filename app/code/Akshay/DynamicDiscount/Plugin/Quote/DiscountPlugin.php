<?php

namespace Akshay\DynamicDiscount\Plugin\Quote;

use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Quote\Api\Data\ShippingAssignmentInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address\Total;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\SalesRule\Model\Quote\Discount;
use Akshay\DynamicDiscount\Model\DiscountManager;

/**
 * Adds the session-backed lucky discount after Magento sales-rule discounts.
 */
class DiscountPlugin
{
    private $discountManager;
    private $priceCurrency;

    public function __construct(
        DiscountManager $discountManager,
        PriceCurrencyInterface $priceCurrency
    ) {
        $this->discountManager = $discountManager;
        $this->priceCurrency = $priceCurrency;
    }

    /**
     * @param Discount $subject
     * @param Discount $result
     * @param Quote $quote
     * @param ShippingAssignmentInterface $shippingAssignment
     * @param Total $total
     * @return Discount
     */
    public function afterCollect(
        Discount $subject,
        Discount $result,
        Quote $quote,
        ShippingAssignmentInterface $shippingAssignment,
        Total $total
    ): Discount {
        $items = $shippingAssignment->getItems();
        if ($items === null || $items === []) {
            return $result;
        }

        $percent = $this->discountManager->getPercent($quote);
        if ($percent === null) {
            return $result;
        }

        $baseSubtotal = (float)$total->getBaseSubtotal();
        if ($baseSubtotal <= 0) {
            return $result;
        }

        $baseDiscount = $this->priceCurrency->round($baseSubtotal * ($percent / 100));
        if ($baseDiscount <= 0) {
            return $result;
        }

        $storeDiscount = $this->priceCurrency->convertAndRound($baseDiscount, $quote->getStore());
        $this->distributeToItems($items, $baseDiscount, $storeDiscount, $quote);

        $total->addTotalAmount('discount', -$storeDiscount);
        $total->addBaseTotalAmount('discount', -$baseDiscount);
        $total->setDiscountAmount((float)$total->getDiscountAmount() - $storeDiscount);
        $total->setBaseDiscountAmount((float)$total->getBaseDiscountAmount() - $baseDiscount);
        $total->setSubtotalWithDiscount((float)$total->getSubtotal() + (float)$total->getDiscountAmount());
        $total->setBaseSubtotalWithDiscount((float)$total->getBaseSubtotal() + (float)$total->getBaseDiscountAmount());

        $address = $shippingAssignment->getShipping()->getAddress();
        $address->setDiscountAmount((float)$address->getDiscountAmount() - $storeDiscount);
        $address->setBaseDiscountAmount((float)$address->getBaseDiscountAmount() - $baseDiscount);
        $address->setSubtotalWithDiscount((float)$total->getSubtotalWithDiscount());
        $address->setBaseSubtotalWithDiscount((float)$total->getBaseSubtotalWithDiscount());

        $label = (string)__('Lucky Discount %1%', $percent);
        $existing = trim((string)$total->getDiscountDescription());
        $description = $existing !== '' ? $existing . ', ' . $label : $label;
        $total->setDiscountDescription($description);
        $address->setDiscountDescription($description);

        $quote->setData('dynamic_discount_percent', $percent);
        $quote->setData('dynamic_discount_amount', $storeDiscount);
        $quote->setData('base_dynamic_discount_amount', $baseDiscount);
        $address->setData('dynamic_discount_percent', $percent);
        $address->setData('dynamic_discount_amount', $storeDiscount);
        $address->setData('base_dynamic_discount_amount', $baseDiscount);

        return $result;
    }

    /**
     * @param AbstractItem[] $items
     */
    private function distributeToItems(
        array $items,
        float $baseDiscount,
        float $storeDiscount,
        Quote $quote
    ): void {
        $eligible = [];
        $baseTotal = 0.0;
        foreach ($items as $item) {
            if ($item->getParentItem()) {
                continue;
            }
            $baseRow = (float)$item->getBaseRowTotal();
            if ($baseRow <= 0) {
                continue;
            }
            $eligible[] = $item;
            $baseTotal += $baseRow;
        }

        if ($eligible === [] || $baseTotal <= 0) {
            return;
        }

        $baseRemaining = $baseDiscount;
        $storeRemaining = $storeDiscount;
        $lastIndex = count($eligible) - 1;

        foreach ($eligible as $index => $item) {
            if ($index === $lastIndex) {
                $itemBase = $baseRemaining;
                $itemStore = $storeRemaining;
            } else {
                $ratio = (float)$item->getBaseRowTotal() / $baseTotal;
                $itemBase = $this->priceCurrency->round($baseDiscount * $ratio);
                $itemStore = $this->priceCurrency->convertAndRound($itemBase, $quote->getStore());
                $baseRemaining -= $itemBase;
                $storeRemaining -= $itemStore;
            }

            $item->setDiscountAmount((float)$item->getDiscountAmount() + $itemStore);
            $item->setBaseDiscountAmount((float)$item->getBaseDiscountAmount() + $itemBase);
        }
    }
}
