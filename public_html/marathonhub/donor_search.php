<?php $pageTitle = "Find a Member to Support"; include "header.php"; ?>
<h2>Find a Member to Support</h2>
<p class="lede">Search by name or committee to locate a member and start a donation.</p>

<div class="card">
    <form method="GET" action="donor_search.php">
        <label for="member-query">Search</label>
        <input id="member-query" name="q" type="text" placeholder="Search for a member..." value="<?php echo htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<div class="card">
    <div class="list-item">
        <div>
            <strong>John Smith</strong><br>
            <span class="help-text">Hospitality – Raised $380</span>
        </div>
        <a class="button-link" href="donor_donate.php?member=john-smith">Donate</a>
    </div>
    <div class="list-item">
        <div>
            <strong>Emily Chen</strong><br>
            <span class="help-text">Hospitality – Raised $420</span>
        </div>
        <a class="button-link" href="donor_donate.php?member=emily-chen">Donate</a>
    </div>
</div>

<?php include "footer.php"; ?>
