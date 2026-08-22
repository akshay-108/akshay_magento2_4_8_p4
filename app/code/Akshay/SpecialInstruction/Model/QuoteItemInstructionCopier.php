<?php

namespace Sandesh\SpecialInstruction\Model;

use Magento\Quote\Model\Quote\Address\Item as AddressItem;
use Magento\Quote\Model\Quote\Item as QuoteItem;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Sales\Model\Order\Item as OrderItem;

/**
 * Copies special instruction data from a quote item onto the matching order item.
 */
class QuoteItemInstructionCopier
{
    private const NOTE_LABEL = 'Item Note';
    private const LEGACY_NOTE_LABEL = 'Special Instruction';

    /**
     * Copy quote_item.special_instruction (and display options) onto the order item.
     *
     * @param QuoteItem|AddressItem|AbstractItem $quoteItem
     */
    public function copy(object $quoteItem, OrderItemInterface $orderItem): void
    {
        $sourceItem = $this->resolveQuoteItem($quoteItem);
        if ($sourceItem === null) {
            return;
        }

        $instruction = trim((string)$sourceItem->getData('special_instruction'));
        $orderItem->setData('special_instruction', $instruction !== '' ? $instruction : null);

        if ($instruction === '' || !$orderItem instanceof OrderItem) {
            return;
        }

        $this->appendItemNoteToProductOptions($orderItem, $instruction);
    }

    private function resolveQuoteItem(object $item): ?AbstractItem
    {
        if ($item instanceof QuoteItem) {
            return $item;
        }

        if ($item instanceof AddressItem && $item->getQuoteItem() instanceof QuoteItem) {
            return $item->getQuoteItem();
        }

        return $item instanceof AbstractItem ? $item : null;
    }

    private function appendItemNoteToProductOptions(OrderItem $orderItem, string $instruction): void
    {
        $productOptions = $orderItem->getProductOptions();
        if (!is_array($productOptions)) {
            $productOptions = [];
        }

        $additionalOptions = [];
        if (isset($productOptions['additional_options']) && is_array($productOptions['additional_options'])) {
            $additionalOptions = $productOptions['additional_options'];
        }

        foreach ($additionalOptions as $option) {
            $label = is_array($option) ? (string)($option['label'] ?? '') : '';
            if ($label === self::NOTE_LABEL || $label === self::LEGACY_NOTE_LABEL) {
                $productOptions['additional_options'] = $additionalOptions;
                $orderItem->setProductOptions($productOptions);
                return;
            }
        }

        $additionalOptions[] = [
            'label' => (string)__(self::NOTE_LABEL),
            'value' => $instruction,
        ];
        $productOptions['additional_options'] = $additionalOptions;
        $orderItem->setProductOptions($productOptions);
    }
}
