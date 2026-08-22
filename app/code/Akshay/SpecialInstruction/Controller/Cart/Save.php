<?php

namespace Akshay\SpecialInstruction\Controller\Cart;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Psr\Log\LoggerInterface;
use Akshay\SpecialInstruction\Model\InstructionManager;

class Save implements HttpPostActionInterface
{
    private $request;
    private $jsonFactory;
    private $formKeyValidator;
    private $checkoutSession;
    private $instructionManager;
    private $logger;

    public function __construct(
        RequestInterface $request,
        JsonFactory $jsonFactory,
        FormKeyValidator $formKeyValidator,
        CheckoutSession $checkoutSession,
        InstructionManager $instructionManager,
        LoggerInterface $logger
    ) {
        $this->request = $request;
        $this->jsonFactory = $jsonFactory;
        $this->formKeyValidator = $formKeyValidator;
        $this->checkoutSession = $checkoutSession;
        $this->instructionManager = $instructionManager;
        $this->logger = $logger;
    }

    public function execute(): Json
    {
        $result = $this->jsonFactory->create();

        if (!$this->formKeyValidator->validate($this->request)) {
            return $result->setHttpResponseCode(403)->setData([
                'success' => false,
                'message' => __('Invalid form key. Please refresh the page.')->render(),
            ]);
        }

        $itemId = (int)$this->request->getParam('item_id');
        $instruction = (string)$this->request->getParam('instruction', '');

        try {
            $this->instructionManager->saveForQuote(
                $this->checkoutSession->getQuote(),
                $itemId,
                $instruction
            );

            return $result->setData(['success' => true]);
        } catch (NoSuchEntityException | LocalizedException $exception) {
            return $result->setHttpResponseCode(400)->setData([
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        } catch (\Exception $exception) {
            $this->logger->error($exception->getMessage());
            return $result->setHttpResponseCode(500)->setData([
                'success' => false,
                'message' => __('Unable to save the special instruction.')->render(),
            ]);
        }
    }
}
