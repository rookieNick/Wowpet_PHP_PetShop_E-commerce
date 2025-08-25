$(document).ready(function () {
    const notificationIcon = $('.notification_wrapper');
    const notificationsContainer = $('.notifications_container');

    notificationsContainer.hide();

    notificationIcon.on('click', function () {
        notificationsContainer.slideToggle(150, function () {
            $(this).toggleClass('show');
        });
    });
});
