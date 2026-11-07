<?php
session_start();
require_once 'db.php';

// التحقق من الجلسة
if (!isset($_SESSION['admin_logged'])) {
    header("Location: login.php");
    exit();
}

// تسجيل الخروج
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}

// حذف مقال
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php?msg=deleted");
    exit();
}

// جلب بيانات المقال في حالة التعديل
$editArticle = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$editId]);
    $editArticle = $stmt->fetch();
}

// حفظ أو تحديث المقال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']);
    $slug    = trim($_POST['slug']);
    $excerpt = trim($_POST['excerpt']);
    $content = trim($_POST['content']);
    $edit_id = isset($_POST['edit_id']) ? (int)$_POST['edit_id'] : 0;

    $imagePath = '';

    // رفع الصورة 
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['image']['tmp_name'];
        $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($_FILES['image']['name']));
        $uploadDir = 'uploads/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($fileTmp, $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    if ($edit_id > 0) {
        // تحديث
        if (empty($imagePath)) {
            $imagePath = $_POST['old_image']; // الاحتفاظ بالصورة القديمة
        }
        $stmt = $pdo->prepare("UPDATE articles SET slug=?, title=?, image=?, excerpt=?, content=? WHERE id=?");
        $stmt->execute([$slug, $title, $imagePath, $excerpt, $content, $edit_id]);
        header("Location: admin.php?msg=updated");
        exit();
    } else {
        // إضافة جديدة
        if (empty($imagePath)) {
            $imagePath = 'images/IMG-20260823-WA0002.jpg'; // صورة افتراضية
        }
        $stmt = $pdo->prepare("INSERT INTO articles (slug, title, image, excerpt, content) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$slug, $title, $imagePath, $excerpt, $content]);
        header("Location: admin.php?msg=added");
        exit();
    }
}

// جلب كل المقالات
$articles = $pdo->query("SELECT * FROM articles ORDER BY id DESC")->fetchAll();
$totalArticles = count($articles);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم الاحترافية | ستيل للمعدات التجارة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-dark: rgba(1, 25, 59, 1);
            --bg-card: rgba(44, 49, 66, 0.85);
            --bg-card-hover: rgba(54, 60, 80, 0.95);
            --primary-orange: rgba(250, 108, 2, 1);
            --primary-orange-glow: rgba(250, 108, 2, 0.35);
            --primary-blue: rgba(62, 142, 184, 1);
            --primary-blue-glow: rgba(62, 142, 184, 0.25);
            --text-light: rgba(245, 245, 245, 1);
            --text-muted: #94a3b8;
            --border-color: rgba(255, 255, 255, 0.12);
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, button, input, textarea, select {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            background-image: 
                linear-gradient(30deg, rgba(1, 25, 59, 0.98) 12%, transparent 12.5%, transparent 87%, rgba(1, 25, 59, 0.98) 87.5%, rgba(1, 25, 59, 0.98)),
                linear-gradient(150deg, rgba(1, 25, 59, 0.98) 12%, transparent 12.5%, transparent 87%, rgba(1, 25, 59, 0.98) 87.5%, rgba(1, 25, 59, 0.98)),
                linear-gradient(30deg, rgba(1, 25, 59, 0.98) 12%, transparent 12.5%, transparent 87%, rgba(1, 25, 59, 0.98) 87.5%, rgba(1, 25, 59, 0.98)),
                linear-gradient(150deg, rgba(1, 25, 59, 0.98) 12%, transparent 12.5%, transparent 87%, rgba(1, 25, 59, 0.98) 87.5%, rgba(1, 25, 59, 0.98)),
                linear-gradient(60deg, rgba(2, 36, 82, 0.8) 25%, transparent 25.5%, transparent 75%, rgba(2, 36, 82, 0.8) 75%, rgba(2, 36, 82, 0.8)),
                linear-gradient(60deg, rgba(2, 36, 82, 0.8) 25%, transparent 25.5%, transparent 75%, rgba(2, 36, 82, 0.8) 75%, rgba(2, 36, 82, 0.8));
            background-size: 80px 140px; 
            background-position: 0 0, 0 0, 40px 70px, 40px 70px, 0 0, 40px 70px;
            background-attachment: fixed;
        }

        /* Scrollbar Customization */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-dark); }
        ::-webkit-scrollbar-thumb { background: var(--primary-blue); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary-orange); }

        /* Sidebar Styling */
        .sidebar {
            width: 270px;
            background: rgba(1, 20, 48, 0.95);
            backdrop-filter: blur(25px);
            border-left: 2px solid var(--primary-orange);
            position: fixed;
            top: 0;
            bottom: 0;
            right: 0;
            display: flex;
            flex-direction: column;
            z-index: 50;
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.5);
        }

        .brand {
            padding: 30px 22px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(0, 0, 0, 0.15);
        }
        .brand-icon-box {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-orange), #d95d02);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 22px;
            box-shadow: 0 6px 18px var(--primary-orange-glow);
            flex-shrink: 0;
        }
        .brand-text h2 { font-size: 19px; font-weight: 900; color: #fff; line-height: 1.2; }
        .brand-text span { font-size: 11px; color: var(--primary-orange); font-weight: 800; letter-spacing: 0.5px; }

        .menu {
            list-style: none;
            padding: 25px 16px;
            flex: 1;
        }
        .menu-title {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 800;
            margin-bottom: 12px;
            padding: 0 10px;
            letter-spacing: 1px;
        }
        .menu li { margin-bottom: 10px; }
        .menu a {
            display: flex; align-items: center; gap: 14px;
            padding: 14px 18px; color: #d0d7de;
            text-decoration: none; border-radius: 12px; font-weight: 700;
            font-size: 14px;
            transition: all 0.3s ease;
            border-right: 3px solid transparent;
        }
        .menu a i { font-size: 17px; width: 22px; text-align: center; color: var(--primary-blue); transition: 0.3s; }
        .menu a:hover, .menu a.active {
            background: rgba(250, 108, 2, 0.12);
            color: var(--primary-orange);
            border-right-color: var(--primary-orange);
        }
        .menu a:hover i, .menu a.active i { color: var(--primary-orange); }

        .logout-box {
            padding: 20px 16px;
            border-top: 1px solid var(--border-color);
            background: rgba(0, 0, 0, 0.1);
        }
        .btn-logout {
            display: flex; justify-content: center; align-items: center; gap: 10px;
            width: 100%; padding: 13px; background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 12px; text-decoration: none; font-weight: 800; font-size: 14px; transition: 0.3s;
        }
        .btn-logout:hover { background-color: var(--danger); color: #fff; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3); }

        /* Main Area Layout */
        .main-content {
            flex: 1;
            margin-right: 270px;
            padding: 35px 45px;
            width: calc(100% - 270px);
            position: relative;
            z-index: 10;
        }

        /* Top Header */
        .header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 35px; flex-wrap: wrap; gap: 20px;
            background: rgba(44, 49, 66, 0.5);
            padding: 24px 32px;
            border-radius: 22px;
            border: 1px solid var(--border-color);
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        .header-title h1 { font-size: 28px; font-weight: 900; letter-spacing: -0.5px; }
        .header-title h1 span { color: var(--primary-orange); }
        .header-title p { color: var(--text-muted); font-size: 13px; font-weight: 700; margin-top: 4px; }
        .header-actions { display: flex; gap: 14px; align-items: center; }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-orange), #e05e00);
            color: #fff; border: none; padding: 13px 26px; border-radius: 12px;
            font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 10px;
            transition: all 0.3s ease; text-decoration: none; font-size: 14px; box-shadow: 0 6px 20px var(--primary-orange-glow);
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 25px var(--primary-orange-glow); }
        
        .btn-secondary {
            background-color: rgba(62, 142, 184, 0.1); color: var(--primary-blue);
            border: 1px solid var(--primary-blue); padding: 12px 22px; border-radius: 12px;
            font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 8px;
            transition: all 0.3s ease; text-decoration: none; font-size: 14px;
        }
        .btn-secondary:hover { background-color: var(--primary-blue); color: #fff; box-shadow: 0 6px 20px var(--primary-blue-glow); }

        /* Stats Section */
        .stats {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px; margin-bottom: 35px;
        }
        .stat-card {
            background-color: var(--bg-card); padding: 26px 28px; border-radius: 20px;
            border: 1px solid var(--border-color); display: flex; align-items: center; gap: 20px;
            backdrop-filter: blur(15px); transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .stat-card:hover { border-color: var(--primary-orange); transform: translateY(-4px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25); }
        .stat-icon {
            width: 62px; height: 62px; border-radius: 16px; display: flex;
            justify-content: center; align-items: center; font-size: 24px; flex-shrink: 0;
        }
        .bg-orange { background: rgba(250, 108, 2, 0.15); color: var(--primary-orange); border: 1px solid rgba(250, 108, 2, 0.3); }
        .bg-blue { background: rgba(62, 142, 184, 0.15); color: var(--primary-blue); border: 1px solid rgba(62, 142, 184, 0.3); }
        .stat-info h3 { font-size: 30px; font-weight: 900; line-height: 1; color: #fff; }
        .stat-info p { font-size: 13px; color: var(--text-muted); font-weight: 700; margin-top: 6px; }

        /* Articles Table Container */
        .table-container {
            background-color: var(--bg-card); border-radius: 22px;
            border: 1px solid var(--border-color); padding: 30px; overflow-x: auto;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            backdrop-filter: blur(20px);
        }
        .table-title { font-size: 20px; font-weight: 900; margin-bottom: 25px; color: var(--text-light); display: flex; align-items: center; gap: 12px; }
        .table-title i { color: var(--primary-orange); font-size: 22px; }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0; text-align: right; }
        th { background-color: rgba(1, 20, 48, 0.85); padding: 18px 16px; color: var(--primary-orange); font-weight: 900; font-size: 14px; border-bottom: 2px solid var(--border-color); }
        th:first-child { border-top-right-radius: 12px; }
        th:last-child { border-top-left-radius: 12px; }
        td { padding: 16px; border-bottom: 1px solid var(--border-color); vertical-align: middle; background: rgba(255,255,255,0.015); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: rgba(250, 108, 2, 0.06); }
        
        .img-thumb { width: 75px; height: 50px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border-color); box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .badge { background: rgba(62, 142, 184, 0.15); color: var(--primary-blue); border: 1px solid rgba(62, 142, 184, 0.4); padding: 5px 12px; border-radius: 8px; font-size: 12px; font-family: monospace; font-weight: bold; }
        
        .btn-edit { background: rgba(245, 158, 11, 0.15); color: var(--warning); padding: 8px 14px; border-radius: 9px; text-decoration: none; font-weight: 800; font-size: 13px; margin-left: 6px; border: 1px solid rgba(245, 158, 11, 0.3); transition: 0.3s; display: inline-flex; align-items: center; gap: 6px;}
        .btn-edit:hover { background: var(--warning); color: #fff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
        .btn-delete { background: rgba(239, 68, 68, 0.15); color: var(--danger); padding: 8px 14px; border-radius: 9px; text-decoration: none; font-weight: 800; font-size: 13px; border: 1px solid rgba(239, 68, 68, 0.3); transition: 0.3s; display: inline-flex; align-items: center; gap: 6px;}
        .btn-delete:hover { background: var(--danger); color: #fff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }

        /* Notification Alerts */
        .alert {
            padding: 18px 24px; border-radius: 16px; margin-bottom: 30px;
            background: rgba(16, 185, 129, 0.12); border: 1px solid var(--success);
            color: var(--success); font-weight: 800; display: flex; align-items: center; gap: 12px; font-size: 15px;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.15);
        }

        /* ===== Modal Styling ===== */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(1, 15, 38, 0.88); backdrop-filter: blur(12px);
            z-index: 9999; display: flex; justify-content: center; align-items: center;
            opacity: 0; pointer-events: none; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            padding: 24px;
        }
        .modal-overlay.active {
            opacity: 1; pointer-events: auto;
        }

        .modal-box {
            background-color: rgba(30, 36, 52, 0.98);
            border: 1.5px solid var(--primary-orange);
            border-radius: 26px;
            width: 100%; max-width: 820px; max-height: 90vh;
            overflow-y: auto; padding: 40px;
            transform: scale(0.92) translateY(20px); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.85);
            position: relative;
        }
        .modal-overlay.active .modal-box {
            transform: scale(1) translateY(0);
        }

        .close-modal {
            position: absolute; top: 25px; left: 25px;
            background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.18); color: #fff;
            width: 42px; height: 42px; border-radius: 50%; cursor: pointer;
            font-size: 18px; display: flex; justify-content: center; align-items: center;
            transition: 0.3s;
        }
        .close-modal:hover { background: var(--danger); border-color: var(--danger); transform: rotate(90deg); }

        .modal-title { font-size: 24px; font-weight: 900; margin-bottom: 30px; color: #fff; display: flex; align-items: center; gap: 12px; }
        .modal-title i { color: var(--primary-orange); font-size: 26px; }

        /* Form Inputs */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 800; color: #e2e8f0; font-size: 14px;}
        .form-control {
            width: 100%; padding: 14px 18px; border-radius: 12px;
            background-color: rgba(1, 20, 48, 0.85); border: 1px solid rgba(255,255,255,0.15);
            color: var(--text-light); outline: none; transition: all 0.3s ease; font-size: 15px; font-family: 'Cairo', sans-serif;
        }
        .form-control:focus { border-color: var(--primary-orange); box-shadow: 0 0 16px rgba(250, 108, 2, 0.25); background-color: rgba(1, 20, 48, 0.95); }
        textarea.form-control { min-height: 190px; resize: vertical; line-height: 1.8; }
        
        .toolbar { display: flex; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; }
        .toolbar button {
            background: rgba(62, 142, 184, 0.15); border: 1px solid var(--primary-blue);
            color: var(--primary-blue); padding: 7px 15px; border-radius: 9px; cursor: pointer; font-weight: 800; font-size: 13px; transition: 0.2s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .toolbar button:hover { background: var(--primary-blue); color: #fff; transform: translateY(-2px); }

        .preview-img { width: 100%; max-height: 220px; object-fit: contain; border-radius: 14px; margin-top: 15px; display: none; border: 1px dashed var(--primary-orange); padding: 8px; background: rgba(0,0,0,0.35);}

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .sidebar { width: 85px; }
            .brand-text, .menu-title, .menu a span, .btn-logout span { display: none; }
            .brand { justify-content: center; padding: 22px 0; }
            .brand-icon-box { width: 44px; height: 44px; font-size: 20px; }
            .menu a { justify-content: center; padding: 16px 0; }
            .main-content { margin-right: 85px; width: calc(100% - 85px); padding: 25px 20px; }
            .form-row { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .header { padding: 20px; flex-direction: column; align-items: flex-start; }
            .header-actions { width: 100%; justify-content: flex-start; }
            table th:nth-child(1), table td:nth-child(1),
            table th:nth-child(4), table td:nth-child(4) { display: none; }
            .modal-box { padding: 25px 20px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon-box">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div class="brand-text">
                <h2>ستيل للمعدات</h2>
                <span>لوحة التحكم الرئيسية</span>
            </div>
        </div>
        
        <ul class="menu">
            <div class="menu-title">إدارة المحتوى</div>
            <li><a href="admin.php" class="active"><i class="fa-solid fa-newspaper"></i> <span>المقالات والمدونة</span></a></li>
            <li><a href="index.php" target="_blank"><i class="fa-solid fa-globe"></i> <span>معاينة الموقع</span></a></li>
        </ul>

        <div class="logout-box">
            <a href="admin.php?action=logout" class="btn-logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>تسجيل خروج</span>
            </a>
        </div>
    </aside>

    <main class="main-content">
        
        <div class="header">
            <div class="header-title">
                <h1>إدارة <span>المدونة والمقالات</span></h1>
                <p>أضف، عدل، واحذف مقالات موقع ستيل بمرونة وسرعة فائقة.</p>
            </div>
            <div class="header-actions">
                <button class="btn-primary" onclick="openModal()"><i class="fa-solid fa-plus"></i> مقال جديد</button>
                <a href="index.php" target="_blank" class="btn-secondary"><i class="fa-solid fa-up-right-from-square"></i> زيارة الموقع</a>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert">
                <i class="fa-solid fa-circle-check"></i>
                <?php
                    if($_GET['msg'] === 'added') echo "تم نشر المقال الجديد بنجاح على الموقع!";
                    if($_GET['msg'] === 'updated') echo "تم حفظ التعديلات على المقال بنجاح!";
                    if($_GET['msg'] === 'deleted') echo "تم حذف المقال نهائياً من قاعدة البيانات!";
                ?>
            </div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon bg-orange"><i class="fa-regular fa-newspaper"></i></div>
                <div class="stat-info">
                    <h3><?= $totalArticles ?></h3>
                    <p>إجمالي المقالات المنشورة</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-blue"><i class="fa-solid fa-user-shield"></i></div>
                <div class="stat-info">
                    <h3 style="font-size: 22px; margin-top:4px;"><?= htmlspecialchars($_SESSION['username']) ?></h3>
                    <p>المسؤول الحالي (أدمن)</p>
                </div>
            </div>
        </div>

        <div class="table-container">
            <h3 class="table-title"><i class="fa-solid fa-list-check"></i> المقالات الحالية في الموقع</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>صورة المقال</th>
                        <th>عنوان المقال</th>
                        <th>الرابط (Slug)</th>
                        <th>الخيارات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($articles)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 40px; font-weight: bold; color: var(--text-muted);">لا توجد مقالات حالياً. اضغط على "مقال جديد" لإضافة محتوى للمدونة.</td></tr>
                    <?php else: ?>
                        <?php foreach($articles as $art): ?>
                        <tr>
                            <td><strong>#<?= $art['id'] ?></strong></td>
                            <td><img src="<?= htmlspecialchars($art['image']) ?>" class="img-thumb" alt="صورة المقال"></td>
                            <td><strong style="color: #fff; font-size: 16px;"><?= htmlspecialchars($art['title']) ?></strong></td>
                            <td><span class="badge"><?= htmlspecialchars($art['slug']) ?></span></td>
                            <td>
                                <a href="admin.php?edit=<?= $art['id'] ?>" class="btn-edit"><i class="fa-solid fa-pen"></i> تعديل</a>
                                <a href="admin.php?delete=<?= $art['id'] ?>" class="btn-delete" onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذا المقال نهائياً من الموقع؟')"><i class="fa-solid fa-trash"></i> حذف</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

    <div class="modal-overlay" id="addEditModal">
        <div class="modal-box">
            <button class="close-modal" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>
            <h2 class="modal-title">
                <i class="<?= $editArticle ? 'fa-solid fa-pen-to-square' : 'fa-solid fa-file-circle-plus' ?>"></i>
                <?= $editArticle ? 'تعديل بيانات المقال' : 'إضافة مقال جديد' ?>
            </h2>

            <form method="POST" enctype="multipart/form-data">
                <?php if($editArticle): ?>
                    <input type="hidden" name="edit_id" value="<?= $editArticle['id'] ?>">
                    <input type="hidden" name="old_image" value="<?= $editArticle['image'] ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>عنوان المقال الأساسي</label>
                        <input type="text" name="title" class="form-control" required placeholder="مثال: دليلك الشامل لشراء المعدات" value="<?= $editArticle ? htmlspecialchars($editArticle['title']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>معرف الرابط (Slug) بالإنجليزية فقط بدون مسافات</label>
                        <input type="text" name="slug" class="form-control" required placeholder="مثال: equipment-guide" value="<?= $editArticle ? htmlspecialchars($editArticle['slug']) : '' ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>صورة المقال الرئيسية (Choose File)</label>
                    <input type="file" name="image" id="imgInp" class="form-control" accept="image/*">
                    <img id="blah" src="<?= $editArticle ? htmlspecialchars($editArticle['image']) : '#' ?>" alt="معاينة" class="preview-img" style="<?= $editArticle ? 'display:block;' : '' ?>" />
                </div>

                <div class="form-group">
                    <label>نبذة مختصرة عن المقال (للعرض في الصفحة الرئيسية)</label>
                    <input type="text" name="excerpt" class="form-control" required placeholder="أدخل وصفاً قصيراً يجذب الزوار..." value="<?= $editArticle ? htmlspecialchars($editArticle['excerpt']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>محتوى المقال بالكامل (يدعم تنسيقات HTML)</label>
                    <div class="toolbar">
                        <button type="button" onclick="insertTag('<h2>', '</h2>')"><i class="fa-solid fa-h"></i> عنوان رئيسي</button>
                        <button type="button" onclick="insertTag('<p>', '</p>')"><i class="fa-solid fa-paragraph"></i> فقرة</button>
                        <button type="button" onclick="insertTag('<strong>', '</strong>')"><i class="fa-solid fa-bold"></i> نص عريض</button>
                        <button type="button" onclick="insertTag('<ul>\n  <li>', '</li>\n</ul>')"><i class="fa-solid fa-list-ul"></i> قائمة عناصر</button>
                    </div>
                    <textarea name="content" id="txtContent" class="form-control" required placeholder="اكتب تفاصيل ومحتوى المقال هنا..."><?= $editArticle ? htmlspecialchars($editArticle['content']) : '' ?></textarea>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; font-size: 17px; margin-top: 15px; padding: 16px;">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <?= $editArticle ? 'حفظ التعديلات' : 'نشر المقال على الموقع' ?>
                </button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('addEditModal');

        // دالة فتح النافذة
        function openModal() {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden'; // منع السكرول للصفحة الخلفية
        }

        // دالة إغلاق النافذة
        function closeModal() {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            // لو كنا في وضع التعديل، نمسح رابط التعديل من الـ URL لنعود للوضع الطبيعي
            <?php if($editArticle): ?>
                window.location.href = 'admin.php';
            <?php endif; ?>
        }

        // إغلاق النافذة عند الضغط خارج المربع
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // فتح النافذة تلقائياً إذا كان هناك طلب تعديل
        <?php if($editArticle): ?>
            openModal();
        <?php endif; ?>

        // معاينة الصورة فوراً عند اختيارها
        imgInp.onchange = evt => {
            const [file] = imgInp.files;
            if (file) {
                blah.src = URL.createObjectURL(file);
                blah.style.display = 'block';
            }
        }

        // إدراج HTML داخل المحتوى
        function insertTag(openTag, closeTag) {
            const textarea = document.getElementById('txtContent');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end);
            const replacement = openTag + selectedText + closeTag;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
            textarea.focus();
        }
    </script>
</body>
</html>