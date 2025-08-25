<?php
session_start();
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');

$userId = $_SESSION['user']['id']; // Assuming user is logged in and ID is stored in session
$wallet = $_SESSION['user']['wallet']; // Assuming user is logged in and ID is stored in session
?>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Top Up </title>
    <link href="../../assets/css/topUp.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/assets/js/blockInspect.js"></script>
    <script>
        function validateForm() {
            var name = document.getElementById("name").value;
            var cardNumber = document.getElementById("card_number").value;
            var cardType = document.getElementById("card_type").value;
            var expDate = document.getElementById("exp_date").value;
            var cvv = document.getElementById("cvv").value;
            var amount = document.getElementById("amount").value;

            // Check if all fields are filled
            if (name == "" || cardNumber == "" || cardType == "" || expDate == "" || cvv == "" || amount == "") {
                Swal.fire({
                    icon: "error",
                    title: "ERROR",
                    text: "Please fill in all fields."
                });
                return false;
            }

            // Check card number length
            if (cardNumber.length != 16) {
                Swal.fire({
                    icon: "error",
                    title: "ERROR",
                    text: "Card number must be 16 digits."
                });
                return false;
            }

            // Check CVV length
            if (cvv.length != 3) {
                Swal.fire({
                    icon: "error",
                    title: "ERROR",
                    text: "CVV must be 3 digits."
                });
                return false;
            }

            // Check if expiry date is in the future
            var today = new Date();
            var expDateObj = new Date(expDate);
            if (expDateObj <= today) {
                Swal.fire({
                    icon: "error",
                    title: "ERROR",
                    text: "Expiry date must be in the future."
                });
                return false;
            }

            // Check if amount is a valid number
            if (amount <= 0) {
                Swal.fire({
                    icon: "error",
                    title: "ERROR",
                    text: "Amount must be a valid number."
                });
                return false;
            }

            // If all validations pass, return true to submit the form
            return true;
        }
    </script>
</head>


<div class="mainscreen">
    <div class="card">
        <div class="leftside">
            <img
                src="../../assets/images/blackcat.jpg"
                class="product"
                alt="cat" />
        </div>
        <div class="rightside">
            <form action="/controllers/topUpController.php" method="post" onsubmit="return validateForm()">
                <h1>Top Up</h1>
                <h2>Payment Information</h2>
                <p>Cardholder Name</p>
                    <?php html_text('name', "class='inputbox' id='name' required"); ?>
                <p>Card Number</p>
                    <?php html_number('card_number', '', '', '', "class='inputbox' id='card_number' required"); ?>


                <p>Card Type</p>
                <select class="inputbox" id="card_type" name="card_type" required>
                    <option value="">--Select a Card Type--</option>
                    <option value="Visa">Visa</option>
                    <option value="MasterCard">MasterCard</option>
                </select>
                <div class="expcvv">
                    <p class="expcvv_text">Expiry</p>
                        <?php html_date('exp_date', "class='inputbox' id='exp_date' required"); ?>
                    <p class="expcvv_text2">CVV</p>
                    <?php html_password('cvv', "class='inputbox' id='cvv' required"); ?>
                </div>


                <p>Amount</p>
                    <?php html_number('amount', '', '', '', "class='inputbox' id='amount' required"); ?>
                <p></p>
                    <?php html_hidden2('id', $userId); ?>
                    <?php html_hidden('wallet', "value='" . htmlspecialchars($wallet) . "'"); ?>

                <button type="submit" class="button">Top Up</button>
            </form>
        </div>
    </div>
</div>