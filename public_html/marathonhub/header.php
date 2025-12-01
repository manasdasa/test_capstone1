<?php
$pageTitle = $pageTitle ?? 'MarathonHub Beta';
$currentPage = basename($_SERVER['PHP_SELF']);
$navLinks = [
    ['href' => 'index.php', 'label' => 'Home'],
    ['href' => 'exec_dashboard.php', 'label' => 'Exec'],
    ['href' => 'member_dashboard.php', 'label' => 'Member'],
    ['href' => 'committee_dashboard.php', 'label' => 'Committee'],
    ['href' => 'donor_search.php', 'label' => 'Donor'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="branding">
        <span class="logo-mark">MH</span>
        <div>
            <div class="logo-text">MarathonHub</div>
            <div class="logo-subtitle">Beta Version</div>
        </div>
    </div>
    <nav class="nav">
        <?php foreach ($navLinks as $link): ?>
            <?php $isActive = $currentPage === $link['href']; ?>
            <a class="nav-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $link['href']; ?>">
                <?php echo $link['label']; ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
<main class="content">
