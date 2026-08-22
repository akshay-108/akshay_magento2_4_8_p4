<?php

namespace Akshay\SpecialInstruction\Block\Adminhtml\Order\Item;

use Magento\Sales\Block\Adminhtml\Items\Column\DefaultColumn;
use Magento\Sales\Model\Order\Item as OrderItem;

class Note extends DefaultColumn
{
    public function getInstruction(): string
    {
        $item = $this->getItem();
        if ($item instanceof OrderItem) {
            return trim((string)$item->getData('special_instruction'));
        }
        if ($item && method_exists($item, 'getOrderItem') && $item->getOrderItem()) {
            return trim((string)$item->getOrderItem()->getData('special_instruction'));
        }

        return trim((string)($item ? $item->getData('special_instruction') : ''));
    }
}
