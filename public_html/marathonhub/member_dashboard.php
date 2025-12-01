<?php $pageTitle = "Member Dashboard"; include "header.php"; ?>
<h2>Member Dashboard</h2>
<p class="lede">Keep tabs on your fundraising, committee updates, and donor sharing links.</p>

<div class="grid">
    <div class="card">
        <div class="stat-label">Your Total Raised</div>
        <div class="stat-value">$380</div>
        <div class="help-text">Goal: $750</div>
    </div>
    <div class="card">
        <div class="stat-label">Committee</div>
        <div class="stat-value">Hospitality</div>
        <div class="help-text">Next meeting: Thursday 5pm</div>
    </div>
</div>

<div class="card">
    <h3>Share Your Donation Link</h3>
    <p>Copy this link to send to friends and family.</p>
    <div class="list-item">
        <span>marathonhub.test/donate?member=john-smith</span>
        <button type="button">Copy</button>
    </div>
</div>

<div class="card">
    <h3>Recent Donors</h3>
    <div class="list-item"><span>Sara K.</span><span class="badge">$50</span></div>
    <div class="list-item"><span>Aditya P.</span><span class="badge">$25</span></div>
    <div class="list-item"><span>Anonymous</span><span class="badge">$30</span></div>
</div>

<?php include "footer.php"; ?>
