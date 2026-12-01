<?php
// Roll No: S3F23UBSCS031 | Name: Ghalia | Assignment 1 - Q3 quotation page

$lastTwoDigits = 31;
$bookingCharge = $lastTwoDigits * 25;

$breadLoaves  = 20;  $rateBread   = 12.50;
$cookedTrays  = 10;  $rateCooked  = 15.00;
$fruitCrates  = 5;   $rateFruit   = 40.00;

$breadCost  = $breadLoaves * $rateBread;
$cookedCost = $cookedTrays * $rateCooked;
$fruitCost  = $fruitCrates * $rateFruit;

$subtotal   = $breadCost + $cookedCost + $fruitCost;
$grandTotal = $subtotal + $bookingCharge;

$today = date("l, d F Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Surplus Food Sharing — Quotation</title>
</head>
<body>
    <h1>Surplus Food Sharing — Donation Estimate</h1>
    <p><strong>Quote generated on:</strong> <?php echo $today; ?></p>

    <table border="1" cellpadding="8">
        <thead>
            <tr><th>Item</th><th>Qty</th><th>Rate (Rs.)</th><th>Amount (Rs.)</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>Bread Loaves</td>
                <td><?php echo $breadLoaves; ?> packs</td>
                <td><?php echo number_format($rateBread, 2); ?></td>
                <td><?php echo number_format($breadCost, 2); ?></td>
            </tr>
            <tr>
                <td>Cooked Meal Trays</td>
                <td><?php echo $cookedTrays; ?> trays</td>
                <td><?php echo number_format($rateCooked, 2); ?></td>
                <td><?php echo number_format($cookedCost, 2); ?></td>
            </tr>
            <tr>
                <td>Fruit Crates</td>
                <td><?php echo $fruitCrates; ?> crates</td>
                <td><?php echo number_format($rateFruit, 2); ?></td>
                <td><?php echo number_format($fruitCost, 2); ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Sub-total</strong></td>
                <td><strong><?php echo number_format($subtotal, 2); ?></strong></td>
            </tr>
            <tr>
                <td colspan="3"><strong>Booking Charge (<?php echo $lastTwoDigits; ?> &times; Rs. 25)</strong></td>
                <td><strong><?php echo number_format($bookingCharge, 2); ?></strong></td>
            </tr>
            <tr>
                <td colspan="3"><strong>Grand Total</strong></td>
                <td><strong><?php echo number_format($grandTotal, 2); ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <p>&copy; <?php echo date("Y"); ?> Surplus Food Sharing</p>
</body>
</html>