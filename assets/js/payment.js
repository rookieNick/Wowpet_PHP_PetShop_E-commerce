function selectPaymentMethod(method) {
    console.log("Selected payment method:", method); // Debugging log
    document.getElementById('card-payment').style.display = 'none';
    document.getElementById('bank-payment').style.display = 'none';
    document.getElementById('ewallet-payment').style.display = 'none';
    document.getElementById('pwallet-payment').style.display = 'none';

    if (method === 'card') {
        document.getElementById('card-payment').style.display = 'block';
        document.getElementById('card-tab').style.backgroundColor = '#f0f0f0';
    } else if (method === 'bank') {
        document.getElementById('bank-payment').style.display = 'block';
        document.getElementById('bank-tab').style.backgroundColor = '#f0f0f0';
    } else if (method === 'ewallet') {
        document.getElementById('ewallet-payment').style.display = 'block';
        document.getElementById('ewallet-tab').style.backgroundColor = '#f0f0f0';
    } else if (method === 'pwallet') {
        document.getElementById('pwallet-payment').style.display = 'block';
        document.getElementById('pwallet-tab').style.backgroundColor = '#f0f0f0';
    }
}


document.addEventListener("DOMContentLoaded", () => {
    // Card Payment Validation
    const cardForm = document.querySelector("#card-payment form");
    if (cardForm) {
        cardForm.addEventListener("submit", (event) => {
            const cardNumber = document.querySelector("#number").value.trim();
            const expiryDate = document.querySelector("#e-date").value.trim();
            const cvv = document.querySelector("#cvv").value.trim();
            const email = document.querySelector("#email").value.trim();

            const cardRegex = /^\d{13,19}$/; // General card number format
            const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/; // MM/YY format
            const cvvRegex = /^\d{3,4}$/; // 3-4 digits CVV
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            let isValid = true;

            if (!cardRegex.test(cardNumber)) {
                alert("Invalid card number. Must be 13-19 digits.");
                isValid = false;
            } else if (!expiryRegex.test(expiryDate) || !validateExpiryDate(expiryDate)) {
                alert("Invalid or expired expiry date. Use MM/YY format.");
                isValid = false;
            } else if (!cvvRegex.test(cvv)) {
                alert("Invalid CVV. Must be 3-4 digits.");
                isValid = false;
            } else if (!emailRegex.test(email)) {
                alert("Invalid email address.");
                isValid = false;
            }

            if (!isValid) event.preventDefault(); // Prevent form submission if validation fails
        });
    }

    // Function to check if expiry date is in the future
    function validateExpiryDate(date) {
        const [month, year] = date.split("/").map(Number);
        const expiry = new Date(`20${year}`, month - 1); // Convert to Date object
        return expiry > new Date(); // Check if expiry date is in the future
    }

    // Other forms (banking, e-wallet) follow the same pattern
    // Example for Bank Form
    const bankForm = document.querySelector("#bank-payment form");
    if (bankForm) {
        bankForm.addEventListener("submit", (event) => {
            const bankAcc = document.querySelector("#bankAcc").value.trim();
            const bankPass = document.querySelector("#bankPass").value.trim();

            if (bankAcc.length !== 12 || isNaN(bankAcc)) {
                alert("Invalid account number. Must be 12 digits.");
                event.preventDefault();
            } else if (bankPass.length !== 6 || isNaN(bankPass)) {
                alert("Invalid password. Must be 6 digits.");
                event.preventDefault();
            }
        });
    }

    // E-wallet Form Validation
    const ewalletForm = document.querySelector("#ewallet-payment form");
    if (ewalletForm) {
        ewalletForm.addEventListener("submit", (event) => {
            const phoneNumber = document.querySelector("#phone-number").value.trim();
            const tngPass = document.querySelector("#tng-pass").value.trim();

            const phoneRegex = /^\d{3}-\d{7,8}$/;
            if (!phoneRegex.test(phoneNumber)) {
                alert("Invalid phone number. Must be in the format XXX-XXXXXXXX.");
                event.preventDefault();
            } else if (tngPass.length !== 6 || isNaN(tngPass)) {
                alert("Invalid password. Must be 6 digits.");
                event.preventDefault();
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", () => {
    // Default selection for WoW Wallet
    selectPaymentMethod('pwallet'); 

    // Add event listeners for other tabs
    document.getElementById('card-tab').addEventListener('click', () => selectPaymentMethod('card'));
    document.getElementById('bank-tab').addEventListener('click', () => selectPaymentMethod('bank'));
    document.getElementById('ewallet-tab').addEventListener('click', () => selectPaymentMethod('ewallet'));
    document.getElementById('pwallet-tab').addEventListener('click', () => selectPaymentMethod('pwallet'));
});


function selectPaymentMethod(method) {
    console.log("Selected payment method:", method); // Debugging log
    document.getElementById('card-payment').style.display = 'none';
    document.getElementById('bank-payment').style.display = 'none';
    document.getElementById('ewallet-payment').style.display = 'none';
    document.getElementById('pwallet-payment').style.display = 'none';

    if (method === 'card') {
        document.getElementById('card-payment').style.display = 'block';
    } else if (method === 'bank') {
        document.getElementById('bank-payment').style.display = 'block';
    } else if (method === 'ewallet') {
        document.getElementById('ewallet-payment').style.display = 'block';
    } else if (method === 'pwallet') {
        document.getElementById('pwallet-payment').style.display = 'block';
    }
}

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


  