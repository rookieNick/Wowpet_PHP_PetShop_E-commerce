$(document).ready(function () {
    const $selectAllCheckbox = $('#selectAll');
    const $productCheckboxes = $('.selectProduct');
    const $toggleButton = $('#toggleActivationButton');

    // Initially hide the toggle button
    $toggleButton.hide();

    // Function to check the current activation status
    const getActivationStatus = () => {
        const selectedProducts = $productCheckboxes.filter(':checked');
        const hasActive = selectedProducts.toArray().some(cb => $(cb).data('active') === "Active");
        const hasInactive = selectedProducts.toArray().some(cb => $(cb).data('active') === "Inactive");

        if (hasActive && hasInactive) {
            return null; // Mixed statuses
        } else if (hasActive) {
            return "Deactivate";
        } else if (hasInactive) {
            return "Activate";
        }
    };

    // Show or hide the toggle button based on selection
    const updateToggleButton = () => {
        const selectedProducts = $productCheckboxes.filter(':checked');
        const anyChecked = selectedProducts.length > 0;
        const activationStatus = getActivationStatus();

        // Add class based on activation status
        if (anyChecked && activationStatus) {
            $toggleButton.show().text(activationStatus);
            // Add 'activate' class if there are active products
            if (selectedProducts.toArray().some(cb => $(cb).data('active') === "Active")) {
                $toggleButton.addClass('deactivate');
            } else if (selectedProducts.toArray().some(cb => $(cb).data('active') === "Inactive")) {
                $toggleButton.addClass('activate');
            }
        } else {
            $toggleButton.hide().removeClass('activate'); // Hide button and remove the class
            $toggleButton.hide().removeClass('deactivate'); // Hide button and remove the class
        }
    };

    // Handle "Select All" functionality
    $selectAllCheckbox.on('change', function () {
        const isChecked = $(this).is(':checked');
        $productCheckboxes.prop('checked', isChecked);
        updateToggleButton();
    });

    // Handle individual product checkbox change
    $productCheckboxes.on('change', updateToggleButton);

    // Handle button click
    $toggleButton.on('click', function () {
        const selectedProducts = $productCheckboxes.filter(':checked');

        // Collect all the product IDs (selected or all if you want)
        const productIds = selectedProducts.map(function () {
            return $(this).data('id');
        }).get();

        // Join the product IDs into a single string, separated by commas
        const productIdsString = productIds.join(',');

        const action = $toggleButton.text() === "Activate" ? "activate" : "deactivate";

        // Send the activation/deactivation request via AJAX
        $.ajax({
            url: '/controllers/batchProductStatusActivation.php', // Target your controller URL
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ action, productIds: productIdsString }), // Pass productIds as a string
            success: function (response) {
                // Update UI based on response
                selectedProducts.each(function () {
                    $(this).data('active', action === "activate" ? "Active" : "Inactive");
                });

                alert(`Products successfully ${action}d.`);

                // Refresh the page to reflect any changes
                window.location.reload(); // This will reload the current page
            }
        });
    });
});
