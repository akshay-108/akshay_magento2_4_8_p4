<?php

namespace Akshay\PlatformFee\Model\Quote\Total;

use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Quote\Api\Data\ShippingAssignmentInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;
use Magento\Quote\Model\Quote\Address\Total;
use Magento\Quote\Model\Quote\Address\Total\AbstractTotal;
use Akshay\PlatformFee\Model\Config;

class PlatformFee extends AbstractTotal
{
    private $config;
    private $priceCurrency;

    public function __construct(
        Config $config,
        PriceCurrencyInterface $priceCurrency
    ) {
        $this->priceCurrency = $priceCurrency;
        $this->setCode(Config::CODE);
    }

    /**
     * @inheritDoc
     */
    public function _resetState(): void
    {
        parent::_resetState();
        $this->setCode(Config::CODE);
    }

    /**
     * @inheritDoc
     */
    public function collect(
        Quote $quote,
        ShippingAssignmentInterface $shippingAssignment,
        Total $total
    ) {
        parent::collect($quote, $shippingAssignment, $total);

        $total->setTotalAmount($this->getCode(), 0.0);
        $total->setBaseTotalAmount($this->getCode(), 0.0);
        $total->setPlatformFee(0.0);
        $total->setBasePlatformFee(0.0);

        $items = $shippingAssignment->getItems();
        if ($items === null || $items === [] || !$this->shouldCollect($quote, $shippingAssignment)) {
            return $this;
        }

        $storeId = (int)$quote->getStoreId();
        if (!$this->config->isEnabled($storeId)) {
            $quote->setPlatformFee(0.0);
            $quote->setBasePlatformFee(0.0);
            return $this;
        }

        $baseFee = $this->priceCurrency->round($this->config->getAmount($storeId));
        if ($baseFee <= 0) {
            $quote->setPlatformFee(0.0);
            $quote->setBasePlatformFee(0.0);
            return $this;
        }

        $storeFee = $this->priceCurrency->convertAndRound($baseFee, $quote->getStore());

        $total->setTotalAmount($this->getCode(), $storeFee);
        $total->setBaseTotalAmount($this->getCode(), $baseFee);
        $total->setPlatformFee($storeFee);
        $total->setBasePlatformFee($baseFee);

        $quote->setPlatformFee($storeFee);
        $quote->setBasePlatformFee($baseFee);

        $address = $shippingAssignment->getShipping()->getAddress();
        $address->setPlatformFee($storeFee);
        $address->setBasePlatformFee($baseFee);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function fetch(Quote $quote, Total $total)
    {
        $amount = (float)$total->getPlatformFee();
        if ($amount == 0.0) {
            return null;
        }

        return [
            'code' => $this->getCode(),
            'title' => $this->config->getTitle((int)$quote->getStoreId()),
            'value' => $amount,
        ];
    }

    /**
     * Collect once per quote (shipping address, or billing for virtual quotes).
     */
    private function shouldCollect(Quote $quote, ShippingAssignmentInterface $shippingAssignment): bool
    {
        $address = $shippingAssignment->getShipping()->getAddress();
        if ($quote->isVirtual()) {
            return true;
        }

        if ($address->getAddressType() !== Address::TYPE_SHIPPING) {
            return false;
        }

        if (!$quote->getIsMultiShipping()) {
            return true;
        }

        foreach ($quote->getAllShippingAddresses() as $shippingAddress) {
            if ($shippingAddress->getAllItems()) {
                return (int)$address->getId() === (int)$shippingAddress->getId();
            }
        }

        return true;
    }

    /**
     * @inheritDoc
     */
    public function getLabel()
    {
        return $this->config->getTitle();
    }
}
