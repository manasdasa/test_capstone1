<?php $pageTitle = "Executive Profile"; include "header.php"; ?>

<div class="banner">
    <div class="profile-pic"></div>
    <div class="banner-details">
        <div class="banner-name">Oscar Choi</div>
        <div class="banner-meta">
            <span>Director of Accounting</span>
            <span>Class of 2025</span>
        </div>
        <button class="donate-btn">DONATE</button>
    </div>
</div>

<div class="progress-wrapper">
    <div class="progress-bar">
        <div class="progress-fill" style="width: 71%;"></div>
    </div>
</div>
<div class="progress-actions">
    <div class="value-btn">$213,450 Raised</div>
    <div class="value-btn">Goal $300,000</div>
</div>

<div class="tabs">
    <div class="tab active">My Story</div>
    <div class="tab">Donations</div>
</div>
<div class="tab-panels">
    <div class="tab-panel">
        <h3>Executive Overview</h3>
        <p>Oscar oversees MarathonHub financials—tracking pledges, reconciling gifts, and advising committees on pacing. With a passion for transparency, Oscar shares weekly summaries and highlights committee wins.</p>
        <div class="section-spacer"></div>
        <table class="donation-table">
            <tbody>
                <tr><th>Total Raised</th><td>$213,450</td></tr>
                <tr><th>Committees Managed</th><td>21</td></tr>
                <tr><th>Top Performing Committee</th><td>Hospitality</td></tr>
            </tbody>
        </table>
    </div>
    <div class="tab-panel">
        <h3>Recent Executive Highlights</h3>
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
                <tr><td>Executive Team</td><td>Major Gifts</td><td>$5,000</td><td>9:45 AM</td></tr>
                <tr><td>Executive Team</td><td>Corporate Sponsor</td><td>$7,500</td><td>11:15 AM</td></tr>
                <tr><td>Executive Team</td><td>Matching Fund</td><td>$3,200</td><td>1:40 PM</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include "footer.php"; ?>
