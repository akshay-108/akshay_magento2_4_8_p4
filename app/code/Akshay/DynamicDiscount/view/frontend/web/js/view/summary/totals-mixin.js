define(function () {
    'use strict';

    return function (Component) {
        return Component.extend({
            /**
             * Keep order summary totals visible on shipping and payment steps.
             *
             * @return {Boolean}
             */
            isDisplayed: function () {
                return !!this.getTotals();
            }
        });
    };
});
