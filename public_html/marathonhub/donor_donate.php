<?php include 'header.php'; ?>
<link rel="stylesheet" href="styles.css">
<?php
$participantName = isset($_GET['participant']) ? htmlspecialchars($_GET['participant'], ENT_QUOTES) : 'Jane Smith';
?>

<div class="centered-page">
    <div class="card narrow-card">
        <h1>Donate to <?php echo $participantName; ?></h1>
        <h2>Enter your donation details below.</h2>
        <form action="donor_confirm.php" method="post" class="form-stacked">
            <input type="hidden" name="participant_name" value="<?php echo $participantName; ?>">

            <label for="donor_name">Donor Name</label>
            <input type="text" id="donor_name" name="donor_name" placeholder="Your full name" required>

            <label for="donor_email">Email</label>
            <input type="email" id="donor_email" name="donor_email" placeholder="you@example.com" required>

            <label for="amount">Amount</label>
            <input type="number" id="amount" name="amount" placeholder="Enter amount" required>

            <label for="message">Optional Message</label>
            <textarea id="message" name="message" rows="4" placeholder="Leave a note (optional)"></textarea>

            <div class="form-actions">
                <button type="submit" class="button-primary">Submit Donation</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
