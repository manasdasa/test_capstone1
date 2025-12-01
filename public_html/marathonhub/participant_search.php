<?php include 'header.php'; ?>
<link rel="stylesheet" href="styles.css">
<?php
include 'connect.php';
$query = $_GET['q'] ?? '';
$committee = $_GET['committee'] ?? '';

$results = [
    ['id' => 1, 'name' => 'Jane Smith', 'committee' => 'Marketing', 'grad_year' => '2025', 'total_raised' => 1035],
    ['id' => 2, 'name' => 'John Doe', 'committee' => 'Operations', 'grad_year' => '2025', 'total_raised' => 780],
    ['id' => 3, 'name' => 'Emily Chen', 'committee' => 'Hospitality', 'grad_year' => '2024', 'total_raised' => 1200],
];

// Example placeholder query (replace with real)
/*
$stmt = $conn->prepare("
    SELECT id, CONCAT(first_name, ' ', last_name) AS name, committee, grad_year, goal_amount
    FROM participants
    WHERE (CONCAT(first_name, ' ', last_name) LIKE CONCAT('%', ?, '%'))
      AND (committee LIKE CONCAT('%', ?, '%'))
");
$stmt->bind_param("ss", $query, $committee);
$stmt->execute();
$results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
*/
?>

<div class="card">
    <h1>Fundraiser Search</h1>
    <h2>Search for a participant by name.</h2>
    <form method="get" class="form-stacked" style="margin-top: 12px;">
        <div class="search-grid">
            <div>
                <label for="q">Participant Name</label>
                <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($query, ENT_QUOTES); ?>" placeholder="Enter participant name">
            </div>
            <div>
                <label for="committee">Committee</label>
                <input type="text" id="committee" name="committee" value="<?php echo htmlspecialchars($committee, ENT_QUOTES); ?>" placeholder="Enter committee">
            </div>
        </div>
        <div class="form-actions" style="margin-top: 6px;">
            <button type="submit" class="button-primary" style="width:auto;">Search</button>
        </div>
    </form>
</div>

<div class="card table-card">
    <h3 style="margin-top:0;">Results</h3>
    <?php foreach ($results as $r): ?>
        <div class="result-card">
            <div class="info">
                <div style="font-weight:700;"><?php echo htmlspecialchars($r['name'], ENT_QUOTES); ?></div>
                <div style="color:#555;">
                    <?php echo htmlspecialchars($r['committee'], ENT_QUOTES); ?> • Class of <?php echo htmlspecialchars($r['grad_year'], ENT_QUOTES); ?>
                </div>
                <div style="color:#7A1F1F; font-weight:700;">$<?php echo number_format($r['total_raised']); ?> raised</div>
            </div>
            <div style="display:flex; gap:10px;">
                <a class="button-primary" style="width:auto;" href="participant_view.php?id=<?php echo (int) $r['id']; ?>">View Page</a>
                <a class="donate-pill" style="text-decoration:none; display:flex; align-items:center;" href="donor_donate.php?member=<?php echo urlencode(strtolower(str_replace(' ', '-', $r['name']))); ?>">Donate</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
