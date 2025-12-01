<?php $pageTitle = "Executive Login"; include "header.php"; ?>
<h2>Executive Login</h2>
<p class="lede">Access organization-wide metrics and manage committee performance.</p>

<div class="card">
    <form method="POST" action="exec_dashboard.php" autocomplete="on">
        <label for="exec-email">Email</label>
        <input id="exec-email" name="email" type="email" required>

        <label for="exec-password">Password</label>
        <input id="exec-password" name="password" type="password" required>

        <button type="submit">Log In</button>
    </form>
</div>

<div class="card">
    <div class="help-text">Use test credentials to validate the dashboard layout. Authentication wiring will be added later.</div>
</div>

<?php include "footer.php"; ?>
