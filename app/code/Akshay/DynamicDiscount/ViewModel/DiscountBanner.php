<?php

namespace Akshay\DynamicDiscount\ViewModel;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Akshay\DynamicDiscount\Model\DiscountManager;

class DiscountBanner implements ArgumentInterface
{
    private $checkoutSession;
    private $discountManager;
    private $urlBuilder;

    public function __construct(
        CheckoutSession $checkoutSession,
        DiscountManager $discountManager,
        UrlInterface $urlBuilder
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->discountManager = $discountManager;
        $this->urlBuilder = $urlBuilder;
    }

    public function isVisible(): bool
    {
        return $this->getPercent() !== null;
    }

    public function getPercent(): ?int
    {
        try {
            return $this->discountManager->getPercent($this->checkoutSession->getQuote());
        } catch (LocalizedException | NoSuchEntityException) {
            return null;
        }
    }

    public function getRemoveUrl(): string
    {
        return $this->urlBuilder->getUrl('dynamicdiscount/cart/remove');
    }
}
