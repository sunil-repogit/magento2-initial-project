define([
    'uiComponent',
    'ko'
], function (Component, ko) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Vendor_CustomField/custom-field'
        },
        customNote: ko.observable(''),

        initialize: function () {
            this._super();
            console.log('Custom field loaded');
        }
    });
});