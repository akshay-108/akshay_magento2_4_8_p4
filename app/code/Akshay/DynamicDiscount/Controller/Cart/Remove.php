<?php

namespace Akshay\DynamicDiscount\Controller\Cart;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Message\ManagerInterface as MessageManagerInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Akshay\DynamicDiscount\Model\DiscountManager;

class Remove implements HttpPostActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly RedirectFactory $redirectFactory,
        private readonly FormKeyValidator $formKeyValidator,
        private readonly MessageManagerInterface $messageManager,
        private readonly CheckoutSession $checkoutSession,
        private readonly DiscountManager $discountManager,
        private readonly CartRepositoryInterface $cartRepository
    ) {
    }

    public function execute(): Redirect
    {
        $redirect = $this->redirectFactory->create();
        $redirect->setPath('checkout/cart');

        if (!$this->formKeyValidator->validate($this->request)) {
            $this->messageManager->addErrorMessage(__('Invalid form key. Please refresh the page.'));
            return $redirect;
        }

        $quote = $this->checkoutSession->getQuote();
        $this->discountManager->markRemoved($quote);
        $quote->collectTotals();
        $this->cartRepository->save($quote);

        $this->messageManager->addSuccessMessage(__('The lucky discount has been removed from your cart.'));

        return $redirect;
    }
}
