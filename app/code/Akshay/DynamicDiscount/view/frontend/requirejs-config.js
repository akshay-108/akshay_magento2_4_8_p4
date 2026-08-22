var config = {
    config: {
        mixins: {
            'Magento_Checkout/js/view/summary/totals': {
                'Akshay_DynamicDiscount/js/view/summary/totals-mixin': true
            },
            'Magento_SalesRule/js/view/summary/discount': {
                'Akshay_DynamicDiscount/js/view/summary/discount-mixin': true
            }
        }
    }
};
