<?php include 'header.php'; ?>
<link rel="stylesheet" href="styles.css">

<div class="centered-page">
    <div class="card narrow-card">
        <h1>Participant Dashboard</h1>
        <h2>Track your donations, goals, and activity.</h2>
        <div class="card" style="margin-top: 20px;">
            <h3>Your Fundraising Progress</h3>
            <p style="font-size: 1.2rem; font-weight: 700; margin: 8px 0;">$1,000 of $1,500</p>
            <div class="progress-bar" style="height: 18px; border-color: #1f7aff;">
                <div class="progress-fill" style="background: #1f7aff; width: 67%;"></div>
            </div>
        </div>
        <div class="stacked-buttons" style="margin-top: 20px;">
            <a class="button-primary" href="donor_search.php">View Donors</a>
            <a class="button-primary" href="profile_edit.php">Edit Your Goal</a>
            <a class="button-primary" href="#">Share Your Donation Link</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
