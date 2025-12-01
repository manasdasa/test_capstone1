<?php $pageTitle = "Committee Head Login"; include "header.php"; ?>
<h2>Committee Head Login</h2>
<p class="lede">Coordinate your committee's fundraising activity and assignments.</p>

<div class="card">
    <form method="POST" action="committee_dashboard.php" autocomplete="on">
        <label for="committee-email">Email</label>
        <input id="committee-email" name="email" type="email" required>

        <label for="committee-password">Password</label>
        <input id="committee-password" name="password" type="password" required>

        <button type="submit">Log In</button>
    </form>
</div>

<div class="card">
    <div class="help-text">Committee heads can preview team totals, rosters, and quick donor links.</div>
</div>

<?php include "footer.php"; ?>
