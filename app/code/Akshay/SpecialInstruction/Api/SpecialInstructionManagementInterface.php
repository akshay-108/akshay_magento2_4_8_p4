<?php

namespace Akshay\SpecialInstruction\Api;

/**
 * @api
 */
interface SpecialInstructionManagementInterface
{
    /**
     * Save special instruction for a logged-in customer cart item.
     *
     * @param int $itemId
     * @param string $instruction
     * @return bool
     */
    public function saveForMine(int $itemId, string $instruction): bool;

    /**
     * Save special instruction for a guest cart item.
     *
     * @param string $cartId
     * @param int $itemId
     * @param string $instruction
     * @return bool
     */
    public function saveForGuest(string $cartId, int $itemId, string $instruction): bool;
}
