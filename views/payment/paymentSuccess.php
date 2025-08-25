<?php 
$orderID = $_GET['orderId'] ?? ''; 

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="images/dollar.png" type="image/png" sizes="16x16">
    <title>Payment Success</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">
    <link href="../../assets/css/paymentSucess.css" rel="stylesheet">
    <style>

    </style>
</head>

<body>
    <div class="container">
        <div class="printer-top"></div>

        <div class="paper-container">
            <div class="printer-bottom"></div>

            <div class="paper">
                <div class="main-contents">
                    <div class="success-icon">&#10004;</div>
                    <div class="success-title">
                        Payment Successful
                    </div>
                    <div class="success-description">
                        Thank you for completing the payment! Your order will arrive in 2 weeks.
                    </div>
                    <div class="ThankYouNote">
                        <div class="complement" style="padding-bottom: 20px;">Thank You!</div>
                    </div>
                    <a href="/" class="sc-btn">Back To Home Page</a>
                    <!-- Add Print Receipt Button -->
                    <a href="#" class="print-button" id="printReceipt">Print Receipt</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
<script>
    document.getElementById('printReceipt').addEventListener('click', function(e) {
        e.preventDefault();
        // Open the PDF in a small pop-up window
        window.open(
            "../payment/generate_pdf.php?orderId=<?= urlencode($orderID) ?>", 
            "PDFReceipt",
            "width=800,height=600,resizable=yes,scrollbars=yes,status=no"
        );
    });
</script>

