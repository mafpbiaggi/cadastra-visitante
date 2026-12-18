function toggleField(triggerSelector, valuesEnable, targetSelector, disabledValue = '') {
    const trigger = $(triggerSelector);
    const target = $(targetSelector);
    if (trigger.length == 0 || target.length == 0) return;

    const isRadio = trigger.is(':radio');
    const currentValue = isRadio ? trigger.is(':checked') : trigger.val();

    const enable = Array.isArray(valuesEnable)
        ? valuesEnable.includes(currentValue)
        : currentValue == valuesEnable;

    if (enable) {
        target.val('');
        target.prop('disabled', false);
    } else {
        target.val(disabledValue);
        target.prop('disabled', true);
    }
}

$('input[name="referral_source"]').on('change', function () {
    toggleField('#other', true, '#referral_source_other', '');
    toggleField('#social_media', true, '#referral_source_social_media', '');
});
