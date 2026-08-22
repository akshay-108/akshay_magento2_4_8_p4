<?php

namespace Akshay\SpecialInstruction\Plugin\Sales;

use Magento\Sales\Api\Data\OrderItemExtensionFactory;
use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Sales\Api\OrderItemRepositoryInterface;
use Magento\Sales\Api\Data\OrderItemSearchResultInterface;

class OrderItemRepositoryPlugin
{
    private $extensionFactory;

    public function __construct(
        OrderItemExtensionFactory $extensionFactory
    ) {
        $this->extensionFactory = $extensionFactory;
    }

    public function afterGet(OrderItemRepositoryInterface $subject, OrderItemInterface $item): OrderItemInterface
    {
        return $this->attach($item);
    }

    public function afterGetList(
        OrderItemRepositoryInterface $subject,
        OrderItemSearchResultInterface $searchResult
    ): OrderItemSearchResultInterface {
        foreach ($searchResult->getItems() as $item) {
            $this->attach($item);
        }

        return $searchResult;
    }

    private function attach(OrderItemInterface $item): OrderItemInterface
    {
        $extension = $item->getExtensionAttributes() ?: $this->extensionFactory->create();
        $extension->setSpecialInstruction((string)$item->getData('special_instruction'));
        $item->setExtensionAttributes($extension);

        return $item;
    }
}
