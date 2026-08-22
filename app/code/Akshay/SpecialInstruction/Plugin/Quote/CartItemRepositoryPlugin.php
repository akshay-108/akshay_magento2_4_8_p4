<?php

namespace Akshay\SpecialInstruction\Plugin\Quote;

use Magento\Quote\Api\CartItemRepositoryInterface;
use Magento\Quote\Api\Data\CartItemExtensionFactory;
use Magento\Quote\Api\Data\CartItemInterface;
use Magento\Quote\Model\Quote\Item as QuoteItem;
use Akshay\SpecialInstruction\Model\InstructionManager;

class CartItemRepositoryPlugin
{
    private $extensionFactory;
    private $instructionManager;

    public function __construct(
        CartItemExtensionFactory $extensionFactory,
        InstructionManager $instructionManager
    ) {
        $this->extensionFactory = $extensionFactory;
        $this->instructionManager = $instructionManager;
    }

    /**
     * @param CartItemRepositoryInterface $subject
     * @param CartItemInterface $item
     * @return array{0: CartItemInterface}
     */
    public function beforeSave(CartItemRepositoryInterface $subject, CartItemInterface $item): array
    {
        $extension = $item->getExtensionAttributes();
        if ($extension && $extension->getSpecialInstruction() !== null) {
            $instruction = $this->instructionManager->sanitize((string)$extension->getSpecialInstruction());
            $item->setData('special_instruction', $instruction === '' ? null : $instruction);
            if ($item instanceof QuoteItem) {
                $this->instructionManager->syncAdditionalOptions($item, $instruction);
            }
        }

        return [$item];
    }

    public function afterGet(CartItemRepositoryInterface $subject, CartItemInterface $item): CartItemInterface
    {
        return $this->attach($item);
    }

    /**
     * @param CartItemRepositoryInterface $subject
     * @param CartItemInterface[] $items
     * @return CartItemInterface[]
     */
    public function afterGetList(CartItemRepositoryInterface $subject, array $items): array
    {
        foreach ($items as $item) {
            $this->attach($item);
        }

        return $items;
    }

    public function afterSave(CartItemRepositoryInterface $subject, CartItemInterface $item): CartItemInterface
    {
        return $this->attach($item);
    }

    private function attach(CartItemInterface $item): CartItemInterface
    {
        $extension = $item->getExtensionAttributes() ?: $this->extensionFactory->create();
        $extension->setSpecialInstruction((string)$item->getData('special_instruction'));
        $item->setExtensionAttributes($extension);

        return $item;
    }
}
