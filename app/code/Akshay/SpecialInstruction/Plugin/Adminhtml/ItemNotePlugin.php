<?php

namespace Akshay\SpecialInstruction\Plugin\Adminhtml;

use Magento\Sales\Block\Adminhtml\Items\Column\DefaultColumn;
use Magento\Sales\Model\Order\Item as OrderItem;

class ItemNotePlugin
{
    /**
     * @param DefaultColumn $subject
     * @param array<int, array<string, mixed>> $result
     * @return array<int, array<string, mixed>>
     */
    public function afterGetOrderOptions(DefaultColumn $subject, array $result): array
    {
        $item = $subject->getItem();
        if ($item instanceof OrderItem) {
            $instruction = trim((string)$item->getData('special_instruction'));
        } else {
            $orderItem = $item && method_exists($item, 'getOrderItem') ? $item->getOrderItem() : null;
            $instruction = $orderItem ? trim((string)$orderItem->getData('special_instruction')) : '';
        }

        if ($instruction === '') {
            return $result;
        }

        foreach ($result as $option) {
            $label = (string)($option['label'] ?? '');
            if ($label === 'Item Note' || $label === 'Special Instruction') {
                return $result;
            }
        }

        $result[] = [
            'label' => (string)__('Item Note'),
            'value' => $instruction,
        ];

        return $result;
    }
}
