<?php

namespace Akshay\SpecialInstruction\Plugin\Quote;

use Magento\Quote\Model\Quote\Item\ToOrderItem;
use Magento\Sales\Api\Data\OrderItemInterface;
use Akshay\SpecialInstruction\Model\QuoteItemInstructionCopier;

/**
 * Magento 2.4.x converts quote items through ToOrderItem::convert() with no event.
 * Copy special_instruction after that conversion, per quote item.
 */
class ToOrderItemPlugin
{
    private $instructionCopier;

    public function __construct(
        QuoteItemInstructionCopier $instructionCopier
    ) {
        $this->instructionCopier = $instructionCopier;
    }

    /**
     * @param ToOrderItem $subject
     * @param OrderItemInterface $result
     * @param mixed $item
     * @param array<string, mixed> $data
     * @return OrderItemInterface
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterConvert(
        ToOrderItem $subject,
        OrderItemInterface $result,
        $item,
        $data = []
    ): OrderItemInterface {
        $this->instructionCopier->copy($item, $result);

        return $result;
    }
}
