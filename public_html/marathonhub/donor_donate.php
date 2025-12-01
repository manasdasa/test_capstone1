<?php 
$member = $_GET['member'] ?? 'john-smith';
$pageTitle = "Donate to " . ucwords(str_replace('-', ' ', $member));
include "header.php"; 
?>
<h2>Donate to Member</h2>
<p class="lede">Complete your secure donation below. Card processing will be wired in a later milestone.</p>

<div class="card">
    <form method="POST" action="donor_confirm.php" autocomplete="on">
        <input type="hidden" name="member" value="<?php echo htmlspecialchars($member, ENT_QUOTES); ?>">

        <label for="donor-name">Your Name (optional)</label>
        <input id="donor-name" name="donor_name" type="text" placeholder="Jane Doe">

        <label for="donation-amount">Amount</label>
        <input id="donation-amount" name="amount" type="number" min="1" step="0.01" required>

        <label for="card-number">Card Number</label>
        <input id="card-number" name="card_number" type="text" inputmode="numeric" autocomplete="cc-number" required>

        <label for="card-expiration">Expiration</label>
        <input id="card-expiration" name="card_expiration" type="text" placeholder="MM/YY" autocomplete="cc-exp" required>

        <label for="card-cvv">CVV</label>
        <input id="card-cvv" name="card_cvv" type="text" inputmode="numeric" autocomplete="cc-csc" required>

        <button type="submit">Donate Now</button>
    </form>
</div>

<?php include "footer.php"; ?>
