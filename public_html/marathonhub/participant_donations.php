<?php
include 'connect.php';
$participantId = isset($_GET['participant_id']) ? (int) $_GET['participant_id'] : 1;
$format = $_GET['format'] ?? 'html';

// Placeholder donations data
$donations = [
    ['participant' => 'Jane M. Smith', 'donor' => 'John M. Smith', 'amount' => 220, 'time' => '12:21 PM'],
    ['participant' => 'Jane M. Smith', 'donor' => 'Emily C.', 'amount' => 75, 'time' => '1:10 PM'],
    ['participant' => 'Jane M. Smith', 'donor' => 'Alumni Sponsor', 'amount' => 310, 'time' => '2:05 PM'],
];
$totalRaised = array_sum(array_column($donations, 'amount'));
$goalAmount = 1500;

// Example placeholder query (replace with real)
/*
$stmt = $conn->prepare("SELECT donor_name, amount, timestamp FROM donations WHERE participant_id = ? ORDER BY timestamp DESC");
$stmt->bind_param("i", $participantId);
$stmt->execute();
$result = $stmt->get_result();
$donations = [];
while ($row = $result->fetch_assoc()) {
    $donations[] = [
        'participant' => 'Participant Name', // replace with actual join
        'donor' => $row['donor_name'],
        'amount' => $row['amount'],
        'time' => date('g:i A', strtotime($row['timestamp']))
    ];
}

$stmtTotals = $conn->prepare("SELECT goal_amount FROM participants WHERE id = ?");
$stmtTotals->bind_param("i", $participantId);
$stmtTotals->execute();
$goalAmount = $stmtTotals->get_result()->fetch_assoc()['goal_amount'] ?? $goalAmount;
$totalRaised = array_sum(array_column($donations, 'amount'));
*/

if ($format === 'json') {
    header('Content-Type: application/json');
    echo json_encode([
        'participant_id' => $participantId,
        'total_raised' => $totalRaised,
        'goal_amount' => $goalAmount,
        'donations' => array_map(function ($d) {
            return [
                'participant' => $d['participant'],
                'donor' => $d['donor'],
                'amount' => number_format($d['amount'], 0),
                'time' => $d['time'],
            ];
        }, $donations),
    ]);
    exit;
}
?>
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
        <?php foreach ($donations as $donation): ?>
            <tr>
                <td><?php echo htmlspecialchars($donation['participant'], ENT_QUOTES); ?></td>
                <td><?php echo htmlspecialchars($donation['donor'], ENT_QUOTES); ?></td>
                <td>$<?php echo number_format($donation['amount'], 0); ?></td>
                <td><?php echo htmlspecialchars($donation['time'], ENT_QUOTES); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
