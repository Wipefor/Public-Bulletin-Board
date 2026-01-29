<?php
/** @var PDO $pdo */
require_once 'config.php';

$selected_category = $_GET['category'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = trim($_POST['description'] ?? '');

    if ($description !== '') {
        $stmt = $pdo->prepare(
            "INSERT INTO PublicBulletinBoard (category, description) VALUES (?, ?)"
        );
        $stmt->execute([$selected_category, $description]);
    }
    header('Location: bord.php?category=' . urlencode($selected_category));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM PublicBulletinBoard WHERE category = ? ORDER BY created_at DESC");
$stmt->execute([$selected_category]);
$ads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Public Bulletin Board</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
</head>
<body>

<div class="container">

    <h2>Public Bulletin Board</h2>

    <h4> You can pick other category any time </h4>

    <h3>Select category</h3>
    <form action="bord.php" method="GET" class="add-form">
        <div class="categories">
            <span class="categories-title">Category:</span>
            <button type="submit" name="category" value="Jobs">Jobs</button>
            <button type="submit" name="category" value="Services">Services</button>
            <button type="submit" name="category" value="Buy-Sell">Buy-Sell</button>
            <button type="submit" name="category" value="Real-Estate">Real-Estate</button>
            <button type="submit" name="category" value="Misc">Misc</button>
        </div>

    </form>
    <h3>Category: <?= htmlspecialchars($selected_category) ?></h3>
    <div class="ads-list">
        <?php if (empty($ads)): ?>
            <p>No ads in this category yet... add one</p>
        <?php else: ?>
            <?php foreach ($ads as $ad): ?>
                <div class="ad-item">
                    <span class="text"><?= nl2br(htmlspecialchars($ad['description'])) ?></span>
                    <span class="date">[<?= date('d.m.Y H:i', strtotime($ad['created_at'])) ?>]</span>
                </div>
                <div class="ad-separator"></div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <h3>Add new Ad</h3>
    <form action="bord.php?category=<?= urlencode($selected_category) ?>" method="POST" class="add-form">
        <button type="submit">Post Ad</button>
        <textarea
                name="description"
                rows="4"
                placeholder="Describe your ad (contacts, details, price, etc.)"
                required
                class="fixed-textarea"
        ></textarea>
    </form>
</div>
</body>
</html>