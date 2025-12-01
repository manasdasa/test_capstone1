<?php
$pageTitle = "Thank You!";
$member = htmlspecialchars($_POST['member'] ?? 'john-smith', ENT_QUOTES);
$donor = htmlspecialchars($_POST['donor_name'] ?? 'Anonymous', ENT_QUOTES);
$amount = htmlspecialchars($_POST['amount'] ?? '', ENT_QUOTES);
include "header.php";
?>
<h2>Thank You!</h2>
<p class="lede">Your donation has been submitted successfully.</p>

<div class="card">
    <p><strong>Donor:</strong> <?php echo $donor !== '' ? $donor : 'Anonymous'; ?></p>
    <p><strong>Member Supported:</strong> <?php echo ucwords(str_replace('-', ' ', $member)); ?></p>
    <?php if ($amount !== ''): ?>
        <p><strong>Amount:</strong> $<?php echo $amount; ?></p>
    <?php endif; ?>
    <a class="button-link" href="donor_search.php">Back to Search</a>
</div>

<?php include "footer.php"; ?>
