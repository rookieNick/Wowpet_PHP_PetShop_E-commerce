// showPassword.js
$(document).ready(function () {
    $('#showPassword').on('change', function () {
        const passwordFields = $('#newPassword');
        if ($(this).is(':checked')) {
            passwordFields.attr('type', 'text'); // Show passwords
        } else {
            passwordFields.attr('type', 'password'); // Hide passwords
        }
    });
});

