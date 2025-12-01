<?php $pageTitle = "Committee Dashboard"; include "header.php"; ?>
<h2>Committee Dashboard</h2>
<p class="lede">Monitor your committee's totals, roster, and upcoming obligations.</p>

<div class="grid">
    <div class="card">
        <div class="stat-label">Committee Raised</div>
        <div class="stat-value">$12,450</div>
        <div class="help-text">Goal: $15,000</div>
    </div>
    <div class="card">
        <div class="stat-label">Members</div>
        <div class="stat-value">18</div>
        <div class="help-text">2 pending onboarding</div>
    </div>
</div>

<div class="card">
    <h3>Roster Highlights</h3>
    <div class="list-item"><span>John Smith</span><span class="badge">$380</span></div>
    <div class="list-item"><span>Emily Chen</span><span class="badge">$420</span></div>
    <div class="list-item"><span>Miguel Ruiz</span><span class="badge">$260</span></div>
</div>

<div class="card">
    <h3>Next Steps</h3>
    <div class="list-item">
        <span>Confirm volunteer shifts</span>
        <a class="button-link" href="#">Open schedule</a>
    </div>
    <div class="list-item">
        <span>Send donor thank-you emails</span>
        <span class="badge">Draft ready</span>
    </div>
</div>

<?php include "footer.php"; ?>
