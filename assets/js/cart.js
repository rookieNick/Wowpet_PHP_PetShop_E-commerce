document.addEventListener('DOMContentLoaded', function () {
    updateSummary();

    document.querySelectorAll('.decrease-button').forEach(button => {
        button.addEventListener('click', function () {
            const productId = button.getAttribute('data-product-id');
            updateCartQuantity(productId, 'decrease');
        });
    });

    document.querySelectorAll('.increase-button').forEach(button => {
        button.addEventListener('click', function () {
            const productId = button.getAttribute('data-product-id');
            updateCartQuantity(productId, 'increase');
        });
    });

    document.querySelectorAll('.remove-button').forEach(button => {
        button.addEventListener('click', function () {
            const productId = button.getAttribute('data-product-id');
            removeCartItem(productId);
        });
    });
});

function updateSummary() {
    const checkboxes = document.querySelectorAll('input[name="selectedCartLineID[]"]:checked'); // Only checked items
    let totalItems = 0;
    let totalPrice = 0;

    checkboxes.forEach(checkbox => {
        const cartItem = checkbox.closest(".cart-item");
        const unitPrice = parseFloat(cartItem.querySelector("#productUnitPrice").textContent.replace("Unit Price: RM", "").trim());
        const quantity = parseInt(cartItem.querySelector('p[id="cartProductQty"]').textContent);

        totalItems += quantity;
        totalPrice += unitPrice * quantity;
    });

    document.getElementById("totalItems").textContent = totalItems;
    document.getElementById("totalPrice").textContent = totalPrice.toFixed(2);

    // Enable or disable the order button
    disableOrderButton();
}

function disableOrderButton() {
    const checkboxes = document.querySelectorAll('input[name="selectedCartLineID[]"]:checked');
    const orderButton = document.querySelector('button[name="makeOrderBtn"]');
    if (checkboxes.length > 0) {
        orderButton.removeAttribute('disabled'); // Enable the button
    } else {
        orderButton.setAttribute('disabled', 'disabled'); // Disable the button
    }
}

document.addEventListener('DOMContentLoaded', function () {
    updateSummary();

    // Add event listener for checkboxes to update summary and button state
    document.querySelectorAll('input[name="selectedCartLineID[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', updateSummary);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    updateSummary();

    // Add event listeners for quantity controls
    document.querySelectorAll('.decrease-button').forEach(button => {
        button.addEventListener('click', function () {
            const productId = button.getAttribute('data-product-id');
            updateCartQuantity(productId, 'decrease');
        });
    });

    document.querySelectorAll('.increase-button').forEach(button => {
        button.addEventListener('click', function () {
            const productId = button.getAttribute('data-product-id');
            updateCartQuantity(productId, 'increase');
        });
    });

    // Add event listeners for remove buttons
    const removeCartLineButtons = document.querySelectorAll('.remove-button');

    removeCartLineButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault(); // Prevent form submission
            const confirmAction = confirm("Are you sure you want to remove this item from the cart?");
            if (confirmAction) {
                this.closest('form').submit(); // Submit the form only after confirmation
            }
        });
    });
});

// Disable right-click
document.addEventListener("contextmenu", function (e) {
    e.preventDefault();
});

// Disable keyboard shortcuts for DevTools
document.addEventListener('keydown', function (e) {
    if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74))) {
        e.preventDefault();
        alert("Developer tools are disabled.");
    }
});




