<?php include 'header.php'; ?>
<link rel="stylesheet" href="styles.css">
<?php
$donorName = htmlspecialchars($_POST['donor_name'] ?? 'Sample Donor', ENT_QUOTES);
$participantName = htmlspecialchars($_POST['participant_name'] ?? 'Jane Smith', ENT_QUOTES);
$amount = htmlspecialchars($_POST['amount'] ?? '$0.00', ENT_QUOTES);
$message = htmlspecialchars($_POST['message'] ?? 'No message provided.', ENT_QUOTES);
?>

<div class="centered-page">
    <div class="card narrow-card">
        <h1>Thank you for your donation!</h1>
        <h2>Your support makes a difference.</h2>

        <div class="card" style="margin-top: 16px;">
            <h3>Donation Summary</h3>
            <p><strong>Donor:</strong> <?php echo $donorName; ?></p>
            <p><strong>Participant:</strong> <?php echo $participantName; ?></p>
            <p><strong>Amount:</strong> <?php echo $amount; ?></p>
            <p><strong>Message:</strong> <?php echo $message; ?></p>
        </div>

        <div class="form-actions" style="margin-top: 12px;">
            <a class="button-primary" href="index.php" style="width: auto;">Return to Home</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
