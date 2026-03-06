<?php
require 'vendor/autoload.php';  // Load Dompdf

use Dompdf\Dompdf;
use Dompdf\Options;

// Database connection
$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if invoice ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Invoice ID");
}

$invoice_id = $_GET['id'];

// Fetch invoice details
$sql = "SELECT * FROM invoices WHERE invoice_id = '$invoice_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $invoice = $result->fetch_assoc();
    
    // Invoice HTML Content
    $html = "
    <h2>Invoice Details</h2>
    <p><strong>Order ID:</strong> {$invoice['order_id']}</p>
    <p><strong>Payment ID:</strong> {$invoice['payment_id']}</p>
    <p><strong>Total Amount:</strong> ₹{$invoice['amount']}</p>
    <p><strong>Product:</strong> {$invoice['store_name']}</p>
    <p><strong>Quantity:</strong> {$invoice['quantity']}</p>
    ";

    // Initialize Dompdf
    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);

    // Set Paper size and orientation
    $dompdf->setPaper('A4', 'portrait');

    // Render PDF
    $dompdf->render();

    // Send PDF to browser for download
    $dompdf->stream("Invoice_{$invoice_id}.pdf", ["Attachment" => 1]);
} else {
    echo "Invoice Not Found!";
}

$conn->close();
?>
