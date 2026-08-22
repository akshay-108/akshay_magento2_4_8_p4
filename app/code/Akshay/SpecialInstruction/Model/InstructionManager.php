<?php

namespace Akshay\SpecialInstruction\Model;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Item as QuoteItem;
use Magento\Quote\Model\ResourceModel\Quote\Item as QuoteItemResource;

class InstructionManager
{
    private const OPTION_CODE = 'additional_options';
    private const OPTION_LABEL = 'Item Note';

    private $config;
    private $quoteItemResource;
    private $serializer;

    public function __construct(
        Config $config,
        QuoteItemResource $quoteItemResource,
        SerializerInterface $serializer
    ) {
        $this->config = $config;
        $this->quoteItemResource = $quoteItemResource;
        $this->serializer = $serializer;
    }

    /**
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function saveForQuote(Quote $quote, int $itemId, string $instruction): void
    {
        if (!$this->config->isEnabled((int)$quote->getStoreId())) {
            throw new LocalizedException(__('Special instructions are disabled.'));
        }

        $item = $quote->getItemById($itemId);
        if (!$item instanceof QuoteItem) {
            throw new NoSuchEntityException(__('The cart item does not exist.'));
        }

        $sanitized = $this->sanitize($instruction, (int)$quote->getStoreId());
        $item->setData('special_instruction', $sanitized === '' ? null : $sanitized);
        $this->syncAdditionalOptions($item, $sanitized);
        $this->quoteItemResource->save($item);
        $item->saveItemOptions();
    }

    /**
     * @throws LocalizedException
     */
    public function sanitize(string $instruction, ?int $storeId = null): string
    {
        $instruction = trim(strip_tags($instruction));
        $maxLength = $this->config->getMaxLength($storeId);
        if (mb_strlen($instruction) > $maxLength) {
            throw new LocalizedException(
                __('Special instruction cannot exceed %1 characters.', $maxLength)
            );
        }

        return $instruction;
    }

    public function syncAdditionalOptions(QuoteItem $item, string $instruction): void
    {
        $options = [];
        $existing = $item->getOptionByCode(self::OPTION_CODE);
        if ($existing && $existing->getValue()) {
            try {
                $decoded = $this->serializer->unserialize($existing->getValue());
                $options = is_array($decoded) ? $decoded : [];
            } catch (\InvalidArgumentException) {
                $options = [];
            }
        }

        $options = array_values(array_filter(
            $options,
            static fn (mixed $option): bool => !is_array($option)
                || (string)($option['label'] ?? '') !== self::OPTION_LABEL
        ));

        if ($instruction !== '') {
            $options[] = [
                'label' => (string)__(self::OPTION_LABEL),
                'value' => $instruction,
            ];
        }

        if ($options === []) {
            if ($existing) {
                $item->removeOption(self::OPTION_CODE);
            }
            return;
        }

        $payload = $this->serializer->serialize($options);
        if ($existing) {
            $existing->setValue($payload);
            return;
        }

        $item->addOption([
            'product_id' => $item->getProductId(),
            'code' => self::OPTION_CODE,
            'value' => $payload,
        ]);
    }
}
