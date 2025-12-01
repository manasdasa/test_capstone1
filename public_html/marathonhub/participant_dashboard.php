<?php include 'header.php'; ?>
<link rel="stylesheet" href="styles.css">
<?php
include 'connect.php';
$participantId = isset($_GET['participant_id']) ? (int) $_GET['participant_id'] : 1;

// Placeholder participant fetch
$participant = [
    'id' => $participantId,
    'first_name' => 'Jane',
    'last_name' => 'Smith',
    'committee' => 'Marketing',
    'grad_year' => '2025',
    'goal_amount' => 1500,
    'story' => 'Hi! I’m Jane, fundraising with the Marketing committee to support MarathonHub. I’m driven by the impact we make for families and love rallying classmates to give.',
    'raised' => 1035,
];

// Example placeholder query (replace with real)
/*
$stmt = $conn->prepare("SELECT first_name, last_name, committee, grad_year, goal_amount, story FROM participants WHERE id = ?");
$stmt->bind_param("i", $participantId);
$stmt->execute();
$participant = $stmt->get_result()->fetch_assoc();
*/

$raised = $participant['raised'];
$goal = max(1, (float) $participant['goal_amount']);
$progressPercent = min(100, round(($raised / $goal) * 100));
$fullName = $participant['first_name'] . ' ' . $participant['last_name'];
$slug = strtolower(str_replace(' ', '-', $fullName));
?>

<div class="card">
    <div class="profile-header">
        <div class="profile-avatar"></div>
        <div class="profile-info">
            <div class="name"><?php echo htmlspecialchars($fullName, ENT_QUOTES); ?></div>
            <div class="meta">
                <span>General Participant</span>
                <span><?php echo htmlspecialchars($participant['committee'], ENT_QUOTES); ?></span>
                <span><?php echo htmlspecialchars($participant['grad_year'], ENT_QUOTES); ?></span>
            </div>
            <a class="donate-pill" href="donor_donate.php?member=<?php echo urlencode($slug); ?>">DONATE</a>
        </div>
    </div>

    <div class="progress-block">
        <div class="progress-bar thick">
            <div class="progress-fill maroon" style="width: <?php echo $progressPercent; ?>%;"></div>
        </div>
        <div class="pill-row">
            <div class="pill">$<?php echo number_format($raised); ?> Raised</div>
            <div class="pill">Goal $<?php echo number_format($goal); ?></div>
        </div>
    </div>

    <div class="tabs" id="tabs">
        <div class="tab active" data-tab="story">My Story</div>
        <div class="tab" data-tab="donations">Donations</div>
    </div>
    <div class="tab-panels">
        <div class="tab-panel" data-panel="story">
            <p><?php echo htmlspecialchars($participant['story'], ENT_QUOTES); ?></p>
        </div>
        <div class="tab-panel" data-panel="donations" style="display:none;">
            <div class="section-header">
                <h3 style="margin:0;">Latest Donations</h3>
                <button class="refresh-btn" id="refreshBtn">Refresh Data</button>
            </div>
            <div id="donationsTable" class="table-card" style="margin-top:10px;">Loading donations...</div>
        </div>
    </div>
</div>

<script>
const tabs = document.querySelectorAll('#tabs .tab');
const panels = document.querySelectorAll('.tab-panel');
tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        panels.forEach(p => p.style.display = 'none');
        tab.classList.add('active');
        const panel = document.querySelector(`.tab-panel[data-panel="${tab.dataset.tab}"]`);
        if (panel) panel.style.display = 'block';
    });
});

async function loadDonations() {
    const container = document.getElementById('donationsTable');
    try {
        const res = await fetch('participant_donations.php?participant_id=<?php echo $participantId; ?>&format=json');
        const data = await res.json();
        const rows = data.donations.map(d => `
            <tr>
                <td>${d.participant}</td>
                <td>${d.donor}</td>
                <td>$${d.amount}</td>
                <td>${d.time}</td>
            </tr>
        `).join('');
        container.innerHTML = `
            <table class="donation-table">
                <thead>
                    <tr>
                        <th>Participant</th>
                        <th>Donor</th>
                        <th>Donation Amount</th>
                        <th>Donation Time</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        `;
        const raisedPill = document.querySelector('.pill-row .pill');
        if (raisedPill && data.total_raised) {
            raisedPill.textContent = '$' + Number(data.total_raised).toLocaleString() + ' Raised';
            const bar = document.querySelector('.progress-fill.maroon');
            if (bar && data.goal_amount) {
                const pct = Math.min(100, Math.round((data.total_raised / data.goal_amount) * 100));
                bar.style.width = pct + '%';
            }
        }
    } catch (err) {
        container.innerHTML = '<p style="color:#7A1F1F;">Unable to load donations right now.</p>';
    }
}

document.getElementById('refreshBtn').addEventListener('click', loadDonations);
loadDonations();
setInterval(loadDonations, 5000);
</script>

<?php include 'footer.php'; ?>
