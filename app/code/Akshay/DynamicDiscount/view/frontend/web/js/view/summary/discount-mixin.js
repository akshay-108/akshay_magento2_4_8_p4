define([
    'mage/translate'
], function ($t) {
    'use strict';

    return function (Component) {
        return Component.extend({
            /**
             * Show Magento's Discount row when a coupon exists. Lucky discount is its own line.
             *
             * @return {Boolean}
             */
            isDisplayed: function () {
                var config = window.checkoutConfig && window.checkoutConfig.akshayDynamicDiscount,
                    onlyLucky = config && config.percent && !this.getCouponCode();

                if (onlyLucky) {
                    return false;
                }

                return this.getPureValue() != 0; // eslint-disable-line eqeqeq
            },

            /**
             * @return {String}
             */
            getTitle: function () {
                var config = window.checkoutConfig && window.checkoutConfig.akshayDynamicDiscount,
                    title = this._super();

                if (config && config.percent && this.getCouponCode()) {
                    return title || $t('Discount');
                }

                return title;
            }
        });
    };
});
