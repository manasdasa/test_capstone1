<?php $pageTitle = "Member Profile"; include "header.php"; ?>
<h2>Member Profile</h2>
<p class="lede">Snapshot of your personal fundraising and recent activity.</p>

<div class="grid">
    <div class="card">
        <h3>Member Snapshot</h3>
        <div class="list-item"><span>Name</span><strong>Jordan Lee</strong></div>
        <div class="list-item"><span>Email</span><span>jordan.lee@iudm.org</span></div>
        <div class="list-item"><span>Committee</span><span>Hospitality</span></div>
        <a class="button-link" href="profile_edit.php">Edit Profile</a>
    </div>
    <div class="card">
        <h3>Fundraising Progress</h3>
        <div class="stat-value">$480</div>
        <div class="help-text">Goal: $750</div>
        <div style="height: 12px; background: #eef1f7; border: 1px solid var(--border); border-radius: 999px; overflow: hidden;">
            <div style="width: 64%; height: 100%; background: var(--brand-blue);"></div>
        </div>
    </div>
</div>

<div class="card">
    <h3>Recent Donations by Member</h3>
    <div class="list-item"><span>Sara K.</span><span class="badge">$50</span></div>
    <div class="list-item"><span>Alex J.</span><span class="badge">$40</span></div>
    <div class="list-item"><span>Anonymous</span><span class="badge">$25</span></div>
    <div class="list-item"><span>Priya S.</span><span class="badge">$60</span></div>
</div>

<?php include "footer.php"; ?>
