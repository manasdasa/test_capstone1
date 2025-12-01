<?php $pageTitle = "Executive Dashboard"; include "header.php"; ?>
<h2>Executive Dashboard</h2>
<p class="lede">High-level snapshot of event performance and committee progress.</p>

<div class="grid">
    <div class="card">
        <div class="stat-label">Total Raised</div>
        <div class="stat-value">$213,450</div>
        <div class="help-text">Target: $300,000</div>
    </div>
    <div class="card">
        <div class="stat-label">Active Committees</div>
        <div class="stat-value">21</div>
        <div class="help-text">3 reporting risk flags</div>
    </div>
    <div class="card">
        <div class="stat-label">Top Committee</div>
        <div class="stat-value">Hospitality</div>
        <div class="help-text">$27,900 raised</div>
    </div>
</div>

<div class="card">
    <h3>Immediate Actions</h3>
    <div class="list-item">
        <span>Send weekly recap to donors</span>
        <a class="button-link" href="#">Review draft</a>
    </div>
    <div class="list-item">
        <span>Confirm venue logistics</span>
        <span class="badge">Due Friday</span>
    </div>
    <div class="list-item">
        <span>Verify payment reconciliation</span>
        <a class="button-link" href="#">Open ledger</a>
    </div>
</div>

<?php include "footer.php"; ?>
