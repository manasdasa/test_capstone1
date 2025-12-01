<?php include 'header.php'; ?>
<link rel="stylesheet" href="styles.css">
<?php
include 'connect.php';
$committeeId = isset($_GET['committee_id']) ? (int) $_GET['committee_id'] : 1;

$committee = [
    'id' => $committeeId,
    'name' => 'Hospitality',
    'goal' => 15000,
    'total_raised' => 12450,
];

$participants = [
    ['name' => 'Jordan Lee', 'raised' => 480],
    ['name' => 'Emily Chen', 'raised' => 640],
    ['name' => 'Miguel Ruiz', 'raised' => 260],
];

$donations = [
    ['donor' => 'Alumni Network', 'amount' => 500, 'time' => '10:05 AM'],
    ['donor' => 'Campus Partners', 'amount' => 320, 'time' => '11:42 AM'],
    ['donor' => 'Community Donors', 'amount' => 275, 'time' => '12:20 PM'],
    ['donor' => 'Local Sponsors', 'amount' => 800, 'time' => '1:15 PM'],
];

// Example placeholder queries (replace with real)
/*
$stmt = $conn->prepare("SELECT name, goal, total_raised FROM committees WHERE id = ?");
$stmt->bind_param("i", $committeeId);
$stmt->execute();
$committee = $stmt->get_result()->fetch_assoc();

$participantStmt = $conn->prepare("SELECT CONCAT(first_name, ' ', last_name) AS name, total_raised FROM participants WHERE committee_id = ?");
$participantStmt->bind_param("i", $committeeId);
$participantStmt->execute();
$participants = $participantStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$donationStmt = $conn->prepare("SELECT donor_name AS donor, amount, timestamp FROM donations WHERE committee_id = ? ORDER BY timestamp DESC");
$donationStmt->bind_param("i", $committeeId);
$donationStmt->execute();
$donations = $donationStmt->get_result()->fetch_all(MYSQLI_ASSOC);
*/

$goal = max(1, (float) $committee['goal']);
$raised = $committee['total_raised'];
$progressPercent = min(100, round(($raised / $goal) * 100));
?>

<div class="card">
    <div class="profile-header">
        <div class="profile-avatar"></div>
        <div class="profile-info">
            <div class="name"><?php echo htmlspecialchars($committee['name'], ENT_QUOTES); ?> Committee</div>
            <div class="meta">
                <span>Total Raised: $<?php echo number_format($raised); ?></span>
                <span>Goal: $<?php echo number_format($goal); ?></span>
            </div>
            <a class="donate-pill" href="donor_donate.php?member=<?php echo urlencode(strtolower($committee['name'])); ?>">DONATE</a>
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

    <div class="tabs" id="committeeTabs">
        <div class="tab active" data-tab="donations">Donations</div>
        <div class="tab" data-tab="participants">Participants</div>
    </div>
    <div class="tab-panels">
        <div class="tab-panel" data-panel="donations">
            <div class="table-card">
                <table class="donation-table">
                    <thead>
                        <tr>
                            <th>Donor</th>
                            <th>Donation Amount</th>
                            <th>Donation Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donations as $d): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($d['donor'], ENT_QUOTES); ?></td>
                                <td>$<?php echo number_format($d['amount']); ?></td>
                                <td><?php echo htmlspecialchars($d['time'], ENT_QUOTES); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-panel" data-panel="participants" style="display:none;">
            <div class="table-card">
                <table class="donation-table">
                    <thead>
                        <tr>
                            <th>Participant</th>
                            <th>Total Raised</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['name'], ENT_QUOTES); ?></td>
                                <td>$<?php echo number_format($p['raised']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
const cTabs = document.querySelectorAll('#committeeTabs .tab');
const cPanels = document.querySelectorAll('.tab-panel');
cTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        cTabs.forEach(t => t.classList.remove('active'));
        cPanels.forEach(p => p.style.display = 'none');
        tab.classList.add('active');
        const panel = document.querySelector(`.tab-panel[data-panel="${tab.dataset.tab}"]`);
        if (panel) panel.style.display = 'block';
    });
});
</script>

<?php include 'footer.php'; ?>
