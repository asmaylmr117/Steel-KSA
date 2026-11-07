<?php
require_once 'db.php';

$slug = isset($_GET['id']) ? $_GET['id'] : 'ac';
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? OR id = ?");
$stmt->execute([$slug, $slug]);
$article = $stmt->fetch();

if (!$article) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($article['title']) ?> | ستيل للمعدات التجارية</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        body { background: #f9f9f9; color: #333; overflow-x: hidden; }
        .article-header { background: rgba(1, 25, 59, 1); padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .back-home { background: var(--brand-orange); color: #fff; text-decoration: none; padding: 8px 20px; border-radius: 50px; font-weight: 700; font-size: 14px; }
        .logo-side { color: #fff; font-weight: 900; font-size: 22px; }
        .article-hero { height: 400px; width: 100%; position: relative; overflow: hidden; }
        .article-hero img { width: 100%; height: 100%; object-fit: cover; }
        .article-hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); display: flex; align-items: flex-end; padding: 50px 10%; }
        .article-hero-overlay h1 { color: #fff; font-size: 35px; font-weight: 900; }
        .article-content-wrapper { max-width: 1000px; margin: -50px auto 100px; background: #fff; padding: 60px; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); position: relative; z-index: 10; }
        .article-body h2 { color: var(--brand-blue); margin: 30px 0 20px; font-size: 28px; font-weight: 900; border-right: 5px solid var(--brand-orange); padding-right: 15px; }
        .article-body p { font-size: 18px; line-height: 2.2; color: #555; margin-bottom: 25px; text-align: justify; }
        .article-body ul { margin-bottom: 30px; padding-right: 20px; }
        .article-body li { font-size: 17px; margin-bottom: 15px; color: var(--muted-bg); font-weight: 600; }
        @media (max-width: 768px) {
            .article-hero { height: 250px; }
            .article-hero-overlay h1 { font-size: 20px; }
            .article-content-wrapper { padding: 25px; margin-top: -20px; border-radius: 0; width: 100%; }
            .article-body p { font-size: 11px !important; line-height: 1.8; }
            .article-body h2 { font-size: 16px !important; }
            .article-body li { font-size: 10px !important; }
        }
    </style>
</head>
<body>
    <header class="article-header">
        <a href="index.php" class="back-home">العودة للرئيسية</a>
        <div class="logo-side">ستيل للمعدات</div>
    </header>

    <div id="article-data">
        <div class="article-hero">
            <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>">
            <div class="article-hero-overlay">
                <h1><?= htmlspecialchars($article['title']) ?></h1>
            </div>
        </div>
        <div class="article-content-wrapper">
            <div class="article-body">
                <?= $article['content'] ?>
            </div>
        </div>
    </div>
</body>
</html><?php
require_once 'db.php';

$slug = isset($_GET['id']) ? $_GET['id'] : 'ac';
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? OR id = ?");
$stmt->execute([$slug, $slug]);
$article = $stmt->fetch();

if (!$article) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($article['title']) ?> | ستيل للمعدات التجارية</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        body { background: #f9f9f9; color: #333; overflow-x: hidden; }
        .article-header { background: rgba(1, 25, 59, 1); padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .back-home { background: var(--brand-orange); color: #fff; text-decoration: none; padding: 8px 20px; border-radius: 50px; font-weight: 700; font-size: 14px; }
        .logo-side { color: #fff; font-weight: 900; font-size: 22px; }
        .article-hero { height: 400px; width: 100%; position: relative; overflow: hidden; }
        .article-hero img { width: 100%; height: 100%; object-fit: cover; }
        .article-hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); display: flex; align-items: flex-end; padding: 50px 10%; }
        .article-hero-overlay h1 { color: #fff; font-size: 35px; font-weight: 900; }
        .article-content-wrapper { max-width: 1000px; margin: -50px auto 100px; background: #fff; padding: 60px; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); position: relative; z-index: 10; }
        .article-body h2 { color: var(--brand-blue); margin: 30px 0 20px; font-size: 28px; font-weight: 900; border-right: 5px solid var(--brand-orange); padding-right: 15px; }
        .article-body p { font-size: 18px; line-height: 2.2; color: #555; margin-bottom: 25px; text-align: justify; }
        .article-body ul { margin-bottom: 30px; padding-right: 20px; }
        .article-body li { font-size: 17px; margin-bottom: 15px; color: var(--muted-bg); font-weight: 600; }
        @media (max-width: 768px) {
            .article-hero { height: 250px; }
            .article-hero-overlay h1 { font-size: 20px; }
            .article-content-wrapper { padding: 25px; margin-top: -20px; border-radius: 0; width: 100%; }
            .article-body p { font-size: 11px !important; line-height: 1.8; }
            .article-body h2 { font-size: 16px !important; }
            .article-body li { font-size: 10px !important; }
        }
    </style>
</head>
<body>
    <header class="article-header">
        <a href="index.php" class="back-home">العودة للرئيسية</a>
        <div class="logo-side">ستيل للمعدات</div>
    </header>

    <div id="article-data">
        <div class="article-hero">
            <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>">
            <div class="article-hero-overlay">
                <h1><?= htmlspecialchars($article['title']) ?></h1>
            </div>
        </div>
        <div class="article-content-wrapper">
            <div class="article-body">
                <?= $article['content'] ?>
            </div>
        </div>
    </div>
</body>
</html>