define([
    'jquery',
    'mage/translate',
    'mage/cookies'
], function ($, $t) {
    'use strict';

    $.widget('akshay.cartInstruction', {
        options: {
            saveUrl: '',
            itemId: 0
        },

        /**
         * @private
         */
        _create: function () {
            this.$textarea = this.element.find('[data-role="special-instruction"]');
            this.$message = this.element.find('[data-role="message"]');
            this.lastSaved = $.trim(this.$textarea.val());

            this._on(this.element.find('[data-role="save-instruction"]'), {
                click: this._save
            });
            this._on(this.$textarea, {
                blur: this._save
            });
        },

        /**
         * @private
         */
        _save: function () {
            var instruction = $.trim(this.$textarea.val()),
                self = this;

            if (instruction === this.lastSaved) {
                return;
            }

            this.$message.text($t('Saving...'));

            $.ajax({
                url: this.options.saveUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    form_key: $.mage.cookies.get('form_key'),
                    item_id: this.options.itemId,
                    instruction: instruction
                }
            }).done(function (response) {
                if (response && response.success) {
                    self.lastSaved = instruction;
                    self.$message.text($t('Saved'));
                    return;
                }
                self.$message.text(
                    response && response.message
                        ? response.message
                        : $t('Unable to save the special instruction.')
                );
            }).fail(function (jqXHR) {
                var message = $t('Unable to save the special instruction.');

                if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                    message = jqXHR.responseJSON.message;
                }
                self.$message.text(message);
            });
        }
    });

    return $.akshay.cartInstruction;
});
