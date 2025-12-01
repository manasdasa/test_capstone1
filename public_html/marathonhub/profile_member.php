<?php $pageTitle = "Member Profile"; include "header.php"; ?>

<div class="banner">
    <div class="profile-pic"></div>
    <div class="banner-details">
        <div class="banner-name">Jane Smith</div>
        <div class="banner-meta">
            <span>General Participant</span>
            <span>Marketing</span>
            <span>2025</span>
        </div>
        <button class="donate-btn">DONATE</button>
    </div>
</div>

<div class="progress-wrapper">
    <div class="progress-bar">
        <div class="progress-fill" style="width: 67%;"></div>
    </div>
</div>
<div class="progress-actions">
    <div class="value-btn">$1000 Raised</div>
    <div class="value-btn">Goal $1500</div>
</div>

<div class="tabs">
    <div class="tab active">My Story</div>
    <div class="tab">Donations</div>
</div>
<div class="tab-panels">
    <div class="tab-panel">
        <h3>My Story</h3>
        <p>Hi! I’m Jane, fundraising with the Marketing committee to support MarathonHub. I’m driven by the impact we make for families and love rallying classmates to give. This year I’m focused on sharing weekly updates and matching gifts.</p>
    </div>
    <div class="tab-panel">
        <h3>Donations</h3>
        <table class="donation-table">
            <thead>
                <tr>
                    <th>Participant</th>
                    <th>Donor</th>
                    <th>Donation Amount</th>
                    <th>Donation Time</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Jane M. Smith</td><td>John M. Smith</td><td>$220</td><td>12:21 PM</td></tr>
                <tr><td>Jane M. Smith</td><td>John M. Smith</td><td>$220</td><td>12:21 PM</td></tr>
                <tr><td>Jane M. Smith</td><td>John M. Smith</td><td>$220</td><td>12:21 PM</td></tr>
                <tr><td>Jane M. Smith</td><td>John M. Smith</td><td>$220</td><td>12:21 PM</td></tr>
                <tr><td>Jane M. Smith</td><td>John M. Smith</td><td>$220</td><td>12:21 PM</td></tr>
                <tr><td>Jane M. Smith</td><td>John M. Smith</td><td>$220</td><td>12:21 PM</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include "footer.php"; ?>
