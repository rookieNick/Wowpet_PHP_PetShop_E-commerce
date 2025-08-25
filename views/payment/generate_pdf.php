<?php
require '../../vendor/fpdf186/fpdf.php';
require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/productDA.php');

// Validate order ID
$orderID = $_GET['orderId'] ?? '';
if (empty($orderID)) {
    die('Order ID is missing.');
}

// Initialize data access objects
$orderDA = new orderDA();
$orderLineDA = new orderLineDA();
$productDA = new productDA();

// Fetch order details
$orderDetails = $orderDA->getOrdersByOrderId($orderID);
if (!$orderDetails) {
    die('Invalid Order ID.');
}

// Fetch order lines and product details
$orderLines = $orderLineDA->getOrderLineByOrderId($orderID);
$productDetails = [];
foreach ($orderLines as $line) {
    $productInfo = $productDA->getProductById($line['PRODUCTID']);
    $productDetails[] = [
        'productName' => $productInfo['NAME'],
        'quantity' => $line['PRODUCTQTY'],
    ];
}

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
// Add company logo (adjust position and size as needed)
$pdf->Image('../../assets/images/logo4.png', 10, 10, 40);  // Path to the logo, 10mm from the left, 10mm from the top, 30mm wide


$pdf->SetFont('Arial', 'B', 16);

// Add company logo or heading (you can also add a logo image if available)
$pdf->SetXY(10, 10);
$pdf->Cell(0, 10, 'WOWPET - Payment Receipt', 0, 1, 'C');

// Address and contact information
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 10, '170, Gurney Dr, Pulau Tikus, 10250, George Town, Penang', 0, 1, 'C');
$pdf->Cell(0, 10, 'OFFICE PHONE: +60 19-9696 6969', 0, 1, 'C');
$pdf->Ln(10);

// Order details
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Order ID:');
$pdf->Cell(0, 10, $orderDetails['ORDERID'], 0, 1);
$pdf->Cell(40, 10, 'Total Amount:');
$pdf->Cell(0, 10, 'RM ' . number_format($orderDetails['TOTALAMOUNT'], 2), 0, 1);
$pdf->Cell(40, 10, 'Payment Date:');
$pdf->Cell(0, 10, $orderDetails['ORDERDATE'], 0, 1);
$pdf->Cell(40, 10, 'Shipping Address:');
$pdf->MultiCell(0, 10, $orderDetails['SHIPPINGADDRESS']);
$pdf->Ln(5);

// Line separator
$pdf->SetLineWidth(0.5);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->Ln(5);

// Product details
$pdf->Cell(0, 10, 'Products:', 0, 1);
foreach ($productDetails as $product) {
    $pdf->Cell(0, 10, $product['productName'] . ' - Quantity: ' . $product['quantity'], 0, 1);
}
$pdf->Ln(10);


// Move to the bottom of the page for the footer
$pdf->SetY(-45);  // Set 30mm from the bottom of the page

// Thank you note and footer
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 10, 'Thank you for your purchase!', 0, 1, 'C');
$pdf->Cell(0, 10, 'For inquiries, please contact us at: +60 19-9696 6969', 0, 1, 'C');

// Set headers to open in a new tab
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="payment_receipt.pdf"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

// Output PDF
$pdf->Output('I', 'payment_receipt.pdf');
?>
