define([
    'Magento_Checkout/js/view/summary/abstract-total',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/totals',
    'mage/translate'
], function (Component, quote, totals, $t) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Akshay_PlatformFee/checkout/summary/platform-fee'
        },

        /**
         * @return {Boolean}
         */
        isDisplayed: function () {
            return this.getPureValue() !== 0;
        },

        /**
         * @return {Number}
         */
        getPureValue: function () {
            var segment = totals.getSegment('platform_fee'),
                config = window.checkoutConfig && window.checkoutConfig.akshayPlatformFee,
                amount = 0;

            if (segment) {
                amount = parseFloat(segment.value);
            } else if (config && config.amount) {
                amount = parseFloat(config.amount);
            }

            return amount || 0;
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
            var title = window.checkoutConfig &&
                window.checkoutConfig.akshayPlatformFee &&
                window.checkoutConfig.akshayPlatformFee.title;

            return title || $t('Platform Fee');
        }
    });
});
