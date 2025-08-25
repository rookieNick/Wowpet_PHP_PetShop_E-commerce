$(document).ready(function () {
    // Handle claim voucher click
    $(document).on('click', '.claim-voucher', function (e) {
        e.preventDefault(); // Prevent the default link action
        const link = $(this).attr('href');
        const userPoints = $(this).data('user-points');
        const pointsRequired = $(this).data('points-required');

        const pointsMessage = `Your balance: ${userPoints} points<br>Points required: ${pointsRequired} points`;

        Swal.fire({
            title: "Are you sure?",
            html: `Do you want to redeem this voucher?<br><br>${pointsMessage}`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, redeem it!",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton: 'confirm-btn',
                cancelButton: 'cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(link, "_self");
            }
        });
    });

    // Handle delete voucher click
    $(document).on('click', '.delete-voucher', function (e) {
        e.preventDefault(); // Prevent the default link action
        const link = $(this).attr('href');

        Swal.fire({
            title: "Are you sure?",
            text: "This action cannot be undone.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton: 'confirm-btn',
                cancelButton: 'cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(link, "_self");
            }
        });
    });
});

// Optional CSS for Swal custom buttons
const style = document.createElement('style');
style.innerHTML = `
    .swal2-confirm.confirm-btn {
        background-color: #17a2b8 !important;
        border-color: #17a2b8 !important;
    }
    .swal2-confirm.confirm-btn:hover {
        background-color: #138496 !important;
        border-color: #138496 !important;
    }
    .swal2-cancel.cancel-btn {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
    }
    .swal2-cancel.cancel-btn:hover {
        background-color: #c82333 !important;
        border-color: #c82333 !important;
    }
`;
document.head.appendChild(style);


document.addEventListener("DOMContentLoaded", function() {
    // Check if the URL contains "success=true" or "removed=true"
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    const removed = urlParams.get('removed');

    if (success === 'true') {
        Swal.fire({
            title: 'Success!',
            text: 'Voucher redeemed successfully.',
            icon: 'success',
            confirmButtonText: 'OK',
            customClass: {
                confirmButton: 'confirm-btn'
            }
        });
    }

    if (removed === 'true') {
        Swal.fire({
            title: 'Success!',
            text: 'Voucher removed successfully.',
            icon: 'success',
            confirmButtonText: 'OK',
            customClass: {
                confirmButton: 'confirm-btn'
            }
        });
    }
});


