define([
    'jquery',
    'mage/utils/wrapper'
], function ($, wrapper) {
    'use strict';

    return function (placeOrderAction) {

        /**
         * @param {Object} paymentData
         * @param {Object} messageContainer
         * @return {Object}
         */
        return wrapper.wrap(placeOrderAction, function (originalAction, paymentData, messageContainer) {

            var commentsValue = jQuery('[name="additional_data[comments]"]').val();
            if (paymentData['extension_attributes'] === undefined) {
                paymentData['extension_attributes'] = {};
            }
            paymentData['extension_attributes']['comments'] = commentsValue;

            return originalAction(paymentData, messageContainer);
        });
    };
});
