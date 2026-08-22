define([
    'Magento_Checkout/js/view/summary/abstract-total',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/totals',
    'mage/translate'
], function (Component, quote, totals, $t) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Akshay_DynamicDiscount/checkout/summary/dynamic-discount'
        },

        /**
         * @return {Boolean}
         */
        isDisplayed: function () {
            return this.getPercent() > 0 && this.getPureValue() !== 0;
        },

        /**
         * @return {Number}
         */
        getPercent: function () {
            var config = window.checkoutConfig && window.checkoutConfig.akshayDynamicDiscount;

            return config && config.percent ? parseInt(config.percent, 10) : 0;
        },

        /**
         * Lucky discount is stored as a positive amount on the quote.
         *
         * @return {Number}
         */
        getPureValue: function () {
            var config = window.checkoutConfig && window.checkoutConfig.AkshayDynamicDiscount,
                segment,
                amount = 0;

            if (config && parseFloat(config.amount) > 0) {
                amount = parseFloat(config.amount);
            }

            segment = totals.getSegment('discount');
            if (!amount && segment) {
                amount = Math.abs(parseFloat(segment.value));
            }

            if (!amount && quote.getTotals()()) {
                amount = Math.abs(parseFloat(quote.getTotals()()['discount_amount'] || 0));
            }

            return amount ? -Math.abs(amount) : 0;
        },

        /**
         * @return {String}
         */
        getValue: function () {
            return this.getFormattedPrice(this.getPureValue());
        },

        /**
         * @return {String}
         */
        getTitle: function () {
            var config = window.checkoutConfig && window.checkoutConfig.akshayDynamicDiscount;

            if (config && config.title) {
                return config.title;
            }

            return this.getPercent()
                ? $t('Lucky Discount (%1%)').replace('%1', this.getPercent())
                : $t('Lucky Discount');
        }
    });
});
