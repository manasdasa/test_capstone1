<?php $pageTitle = "Committee Profile"; include "header.php"; ?>

<div class="banner">
    <div class="profile-pic"></div>
    <div class="banner-details">
        <div class="banner-name">Hospitality Committee</div>
        <div class="banner-meta">
            <span>Class of 2025</span>
            <span>18 Members</span>
        </div>
        <button class="donate-btn">DONATE</button>
    </div>
</div>

<div class="progress-wrapper">
    <div class="progress-bar">
        <div class="progress-fill" style="width: 83%;"></div>
    </div>
</div>
<div class="progress-actions">
    <div class="value-btn">$12,450 Raised</div>
    <div class="value-btn">Goal $15,000</div>
</div>

<div class="tabs">
    <div class="tab active">My Story</div>
    <div class="tab">Donations</div>
</div>
<div class="tab-panels">
    <div class="tab-panel">
        <h3>Committee Overview</h3>
        <p>The Hospitality Committee champions participant experience—coordinating snacks, check-ins, and venue flow. We’re focusing on shift coverage, donor appreciation, and delivering an unforgettable event atmosphere.</p>
    </div>
    <div class="tab-panel">
        <h3>Committee Donations</h3>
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
                <tr><td>Hospitality Committee</td><td>Alumni Network</td><td>$500</td><td>10:05 AM</td></tr>
                <tr><td>Hospitality Committee</td><td>Campus Partners</td><td>$320</td><td>11:42 AM</td></tr>
                <tr><td>Hospitality Committee</td><td>Community Donors</td><td>$275</td><td>12:20 PM</td></tr>
                <tr><td>Hospitality Committee</td><td>Local Sponsors</td><td>$800</td><td>1:15 PM</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include "footer.php"; ?>
