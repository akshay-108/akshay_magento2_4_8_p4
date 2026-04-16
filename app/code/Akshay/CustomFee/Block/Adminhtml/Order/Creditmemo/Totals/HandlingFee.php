<?php

namespace Akshay\CustomFee\Block\Adminhtml\Order\Creditmemo\Totals;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Sales\Model\Order;
use Akshay\CustomFee\Helper\Data;
use Magento\Framework\DataObject;

class CustomFee extends Template
{
    /**
     * @var Order
     */
    protected $order;

    protected $dataHelper;

    public function __construct(
        Data $dataHelper,
        Context $context,
        array $data = []
    ) {
        $this->dataHelper = $dataHelper;
        parent::__construct($context, $data);
    }

    public function initTotals()
    {
        // Get parent block (creditmemo_totals)
        $parent = $this->getParentBlock();

        if (!$parent) {
            return $this;
        }

        // Get credit memo object
        $creditmemo = $parent->getCreditmemo();

        if (!$creditmemo) {
            return $this;
        }

        // Get fee (from order or creditmemo)
        $fee = $creditmemo->getData('custom_fee');

        // If not set yet (new refund page), take from order
        if (!$fee) {
            $order = $creditmemo->getOrder();
            $fee = $order->getData('custom_fee');
        }

        // Do not show if zero
        if (!$fee || $fee <= 0) {
            return $this;
        }

        // Create total object
        $total = new DataObject([
            'code'  => 'custom_fee',
            'value' => $fee,
            'label' => __('Custom Fee'),
        ]);

        // Add total after subtotal
        $parent->addTotal($total, 'subtotal');

        return $this;
    }
}