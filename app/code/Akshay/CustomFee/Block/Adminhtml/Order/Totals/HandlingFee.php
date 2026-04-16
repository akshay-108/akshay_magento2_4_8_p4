<?php

namespace Akshay\CustomFee\Block\Adminhtml\Order\Totals;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Sales\Model\Order;
use Akshay\CustomFee\Helper\Data;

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
        $parent = $this->getParentBlock();
        $order = $parent->getOrder();
        $fee = $order->getData('custom_fee');

        if ($fee) {
            $total = new \Magento\Framework\DataObject([
                'code'  => 'custom_fee',
                'value' => $fee,
                'label' => __('Custom Fee'),
            ]);

            // Add before grand total
            $parent->addTotalBefore($total, 'grand_total');
        }

        return $this;
    }
}