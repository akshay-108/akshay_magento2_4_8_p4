<?php

namespace Akshay\DynamicDiscount\Model;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Model\Quote;

/**
 * Persists the lucky discount percent in checkout session, keyed by quote id.
 */
class DiscountManager
{
    private const SESSION_DATA_KEY = 'akshay_dynamic_discount';
    private const SESSION_REMOVED_KEY = 'akshay_dynamic_discount_removed';

    /**
     * In-request cache so collectTotals (which can run several times) does not
     * re-read session or generate a new percent.
     *
     * @var array<int, int|null>
     */
    private array $requestCache = [];

    private $checkoutSession;
    private $config;

    public function __construct(
        CheckoutSession $checkoutSession,
        Config $config
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->config = $config;
    }

    public function getPercent(Quote $quote): ?int
    {
        $storeId = (int)$quote->getStoreId();
        if (!$this->config->isEnabled($storeId) || !$this->hasVisibleItems($quote)) {
            return null;
        }

        $quoteId = (int)$quote->getId();
        if (array_key_exists($quoteId, $this->requestCache)) {
            return $this->requestCache[$quoteId];
        }

        if ($this->isRemoved($quoteId)) {
            $this->requestCache[$quoteId] = null;
            return null;
        }

        $session = $this->checkoutSession->getData(self::SESSION_DATA_KEY);
        if (is_array($session) && isset($session['percent'])) {
            $sessionQuoteId = (int)($session['quote_id'] ?? 0);
            if ($sessionQuoteId === $quoteId || $sessionQuoteId === 0) {
                $percent = (int)$session['percent'];
                if ($sessionQuoteId === 0 && $quoteId > 0) {
                    $this->persist($quote, $percent);
                }
                $this->requestCache[$quoteId] = $percent;
                return $percent;
            }
        }

        $percent = random_int($this->config->getMinPercent($storeId), $this->config->getMaxPercent($storeId));
        $this->persist($quote, $percent);
        $this->requestCache[$quoteId] = $percent;

        return $percent;
    }

    public function markRemoved(Quote $quote): void
    {
        $quoteId = (int)$quote->getId();
        $this->checkoutSession->unsetData(self::SESSION_DATA_KEY);
        $this->checkoutSession->setData(self::SESSION_REMOVED_KEY, $quoteId);
        $this->requestCache[$quoteId] = null;
    }

    public function reset(?Quote $quote = null): void
    {
        $this->checkoutSession->unsetData(self::SESSION_DATA_KEY);
        $this->checkoutSession->unsetData(self::SESSION_REMOVED_KEY);
        if ($quote !== null) {
            $this->requestCache[(int)$quote->getId()] = null;
        } else {
            $this->requestCache = [];
        }
    }

    private function persist(Quote $quote, int $percent): void
    {
        $this->checkoutSession->setData(self::SESSION_DATA_KEY, [
            'quote_id' => (int)$quote->getId(),
            'percent' => $percent,
        ]);
    }

    private function isRemoved(int $quoteId): bool
    {
        $removedQuoteId = (int)$this->checkoutSession->getData(self::SESSION_REMOVED_KEY);
        return $quoteId > 0 && $removedQuoteId === $quoteId;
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
