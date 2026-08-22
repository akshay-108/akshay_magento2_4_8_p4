define([
    'Akshay_PlatformFee/js/view/checkout/summary/platform-fee'
], function (Component) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Akshay_PlatformFee/cart/totals/platform-fee'
        },

        /**
         * Cart summary is always in full mode.
         *
         * @return {Boolean}
         */
        isDisplayed: function () {
            return this.getPureValue() !== 0;
        }
    });
});
