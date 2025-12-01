<?php include 'header.php'; ?>
<link rel="stylesheet" href="styles.css">

<div class="centered-page">
    <div class="card narrow-card">
        <h1>Find a Participant</h1>
        <h2>Search for a participant by name.</h2>
        <form action="#" method="get" class="form-stacked">
            <label for="participant_name">Participant Name</label>
            <input type="text" id="participant_name" name="participant_name" placeholder="Enter participant name">
            <div class="form-actions">
                <button type="submit" class="button-primary">Search</button>
            </div>
        </form>
    </div>

    <div class="card narrow-card" style="margin-top: 10px;">
        <h3>Search Results</h3>
        <div class="result-card">
            <div class="info">
                <div style="font-weight: 700;">Jane Smith</div>
                <div style="color: #555;">Marketing • Goal $1500</div>
            </div>
            <a class="button-primary" style="width: auto;" href="donor_donate.php?participant=Jane%20Smith">Donate</a>
        </div>
        <div class="result-card">
            <div class="info">
                <div style="font-weight: 700;">John Doe</div>
                <div style="color: #555;">Operations • Goal $1200</div>
            </div>
            <a class="button-primary" style="width: auto;" href="donor_donate.php?participant=John%20Doe">Donate</a>
        </div>
        <div class="result-card">
            <div class="info">
                <div style="font-weight: 700;">Emily Chen</div>
                <div style="color: #555;">Hospitality • Goal $1800</div>
            </div>
            <a class="button-primary" style="width: auto;" href="donor_donate.php?participant=Emily%20Chen">Donate</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
