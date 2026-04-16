<?php

namespace Akshay\CustomFee\Model\Order\Pdf\Total;

use Magento\Sales\Model\Order\Pdf\Total\DefaultTotal;

class CustomFee extends DefaultTotal
{
    public function getTotalsForDisplay()
    {
        // Get value from invoice (source)
        $amount = $this->getSource()->getData('custom_fee');

        if (!$amount || $amount <= 0) {
            return [];
        }

        return [
            [
                'label' => __('Custom Fee:'),
                'amount' => $this->getOrder()->formatPriceTxt($amount),
                'font_size' => 10,
            ]
        ];
    }
}