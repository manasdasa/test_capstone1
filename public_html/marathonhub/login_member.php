<?php $pageTitle = "Member Login"; include "header.php"; ?>
<h2>Member Login</h2>
<p class="lede">Track your fundraising progress and share your profile with donors.</p>

<div class="card">
    <form method="POST" action="member_dashboard.php" autocomplete="on">
        <label for="member-email">Email</label>
        <input id="member-email" name="email" type="email" required>

        <label for="member-password">Password</label>
        <input id="member-password" name="password" type="password" required>

        <button type="submit">Log In</button>
    </form>
</div>

<div class="card">
    <div class="help-text">Members can preview individual totals and a quick share card for donors.</div>
</div>

<?php include "footer.php"; ?>
