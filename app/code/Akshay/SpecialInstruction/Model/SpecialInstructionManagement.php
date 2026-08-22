<?php

namespace Akshay\SpecialInstruction\Model;

use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;
use Magento\Authorization\Model\UserContextInterface;
use Akshay\SpecialInstruction\Api\SpecialInstructionManagementInterface;

class SpecialInstructionManagement implements SpecialInstructionManagementInterface
{
    private $userContext;
    private $cartRepository;
    private $maskedQuoteIdToQuoteId;
    private $instructionManager;

    public function __construct(
        UserContextInterface $userContext,
        CartRepositoryInterface $cartRepository,
        MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId,
        InstructionManager $instructionManager
    ) {
        $this->userContext = $userContext;
        $this->cartRepository = $cartRepository;
        $this->maskedQuoteIdToQuoteId = $maskedQuoteIdToQuoteId;
        $this->instructionManager = $instructionManager;
    }

    /**
     * @inheritDoc
     */
    public function saveForMine(int $itemId, string $instruction): bool
    {
        $customerId = (int)$this->userContext->getUserId();
        if ($customerId <= 0) {
            throw new LocalizedException(__('The customer is not authorized.'));
        }

        $quote = $this->cartRepository->getActiveForCustomer($customerId);
        $this->instructionManager->saveForQuote($quote, $itemId, $instruction);

        return true;
    }

    /**
     * @inheritDoc
     */
    public function saveForGuest(string $cartId, int $itemId, string $instruction): bool
    {
        $quoteId = $this->maskedQuoteIdToQuoteId->execute($cartId);
        $quote = $this->cartRepository->get($quoteId);
        if (!$quote->getId()) {
            throw new LocalizedException(__('The cart does not exist.'));
        }
        $this->instructionManager->saveForQuote($quote, $itemId, $instruction);

        return true;
    }
}
