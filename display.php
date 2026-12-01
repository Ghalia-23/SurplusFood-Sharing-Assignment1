<?php
// Roll No: S3F23UBSCS031 | Name: Ghalia | Assignment 1 - Q2 display page

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = $_POST;
} else {
    $data = $_GET;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation Received</title>
</head>
<body>
    <h1>Donation Received — Thank You!</h1>
    <table border="1" cellpadding="8">
        <tr><th>Field</th><th>Value</th></tr>
        <tr><td>Donor Name</td><td><?php echo htmlspecialchars($data['donorName'] ?? '(missing)'); ?></td></tr>
        <tr><td>Email</td><td><?php echo htmlspecialchars($data['donorEmail'] ?? '(missing)'); ?></td></tr>
        <tr><td>Pickup Date</td><td><?php echo htmlspecialchars($data['pickupDate'] ?? '(missing)'); ?></td></tr>
        <tr><td>Food Category</td><td><?php echo htmlspecialchars($data['foodType'] ?? '(missing)'); ?></td></tr>
        <tr><td>Condition</td><td><?php echo htmlspecialchars($data['condition'] ?? '(missing)'); ?></td></tr>
        <tr><td>Storage</td><td>
            <?php
                $st = $data['storage'] ?? [];
                echo $st ? htmlspecialchars(implode(", ", $st)) : '(none)';
            ?>
        </td></tr>
        <tr><td>Notes</td><td><?php echo nl2br(htmlspecialchars($data['notes'] ?? '(none)')); ?></td></tr>
        <tr><td>Roll Number (hidden)</td><td><?php echo htmlspecialchars($data['rollNumber'] ?? '(missing)'); ?></td></tr>
    </table>
    <p><a href="project_form.html">&larr; Back to form</a></p>
</body>
</html>