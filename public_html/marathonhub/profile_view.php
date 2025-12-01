<?php $pageTitle = "Profile Viewer"; include "header.php"; ?>

<div class="banner">
    <div class="profile-pic"></div>
    <div class="banner-details">
        <div class="banner-name">Taylor Brooks</div>
        <div class="banner-meta">
            <span>Committee Lead</span>
            <span>Morale</span>
            <span>Class of 2025</span>
        </div>
        <button class="donate-btn">DONATE</button>
    </div>
</div>

<div class="progress-wrapper">
    <div class="progress-bar">
        <div class="progress-fill" style="width: 45%;"></div>
    </div>
</div>
<div class="progress-actions">
    <div class="value-btn">$450 Raised</div>
    <div class="value-btn">Goal $1000</div>
</div>

<div class="tabs">
    <div class="tab active">My Story</div>
    <div class="tab">Donations</div>
</div>
<div class="tab-panels">
    <div class="tab-panel">
        <h3>My Story</h3>
        <p>Taylor is coordinating morale captains, building playlists, and encouraging campus outreach to hit the team goal. This view summarizes role, contact info, and key fundraising markers.</p>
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
                <tr><td>Taylor Brooks</td><td>Campus Friend</td><td>$75</td><td>9:10 AM</td></tr>
                <tr><td>Taylor Brooks</td><td>Family Supporter</td><td>$120</td><td>10:45 AM</td></tr>
                <tr><td>Taylor Brooks</td><td>Alumni Sponsor</td><td>$180</td><td>12:05 PM</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include "footer.php"; ?>
