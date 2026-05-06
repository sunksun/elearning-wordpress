<?php

/**
 * E-Learning Course Listing Page
 * Displays all available lessons from Word documents
 */

require_once 'config.php';

// รายการบทเรียนทั้งหมด (เรียงตามลำดับบท)
$lessons = [
    [
        'number' => 1,
        'title' => 'แนะนำและการติดตั้ง WordPress',
        'file' => 'chapters/chapter1.html'
    ],
    [
        'number' => 2,
        'title' => 'สรุปภาพรวมของ WordPress',
        'file' => 'chapters/chapter2.html'
    ],
    [
        'number' => 3,
        'title' => 'การใช้งาน Dashboard',
        'file' => 'chapters/chapter3.html'
    ],
    [
        'number' => 4,
        'title' => 'เขียนเนื้อหา มีเดีย และลิงก์',
        'file' => 'chapters/chapter4.html'
    ],
    [
        'number' => 5,
        'title' => 'ติดตั้งและใช้งานธีม',
        'file' => 'chapters/chapter5.html'
    ],
    [
        'number' => 6,
        'title' => 'เพจ (Page) และเมนู (Menu)',
        'file' => 'chapters/chapter6.html'
    ],
    [
        'number' => 7,
        'title' => 'เพิ่มคุณสมบัติใหม่ ๆ ด้วยปลั๊กอิน',
        'file' => 'chapters/chapter7.html'
    ],
    [
        'number' => 8,
        'title' => 'ตกแต่ง WordPress ด้วยวิดเจ็ต',
        'file' => 'chapters/chapter8.html'
    ],
    [
        'number' => 9,
        'title' => 'ระบบสมาชิก และการแสดงความเห็น',
        'file' => 'chapters/chapter9.html'
    ],
    [
        'number' => 10,
        'title' => 'อัพโหลดและแบ็กอัพเว็บไซต์',
        'file' => 'chapters/chapter10.html'
    ],
];

$totalLessons = count($lessons);

?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="<?php echo BOOTSTRAP_CSS; ?>" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Thai Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-book me-2" viewBox="0 0 16 16">
                    <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z" />
                </svg>
                <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">หน้าแรก</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">บทเรียนทั้งหมด: <?php echo $totalLessons; ?> บท</span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <img src="assets/img/Calendar.jpg" alt="Calendar" class="w-100" style="display: block;">
    </section>

    <!-- Main Content -->
    <main class="container my-5">
        <!-- Lessons Grid -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-4">บทเรียนทั้งหมด</h2>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($lessons as $lesson): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm hover-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="lesson-number me-3">
                                    <?php echo $lesson['number']; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title"><?php echo htmlspecialchars($lesson['title']); ?></h5>
                                </div>
                            </div>

                            <p class="card-text text-muted small">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-book me-1" viewBox="0 0 16 16">
                                    <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z" />
                                </svg>
                                บทที่ <?php echo $lesson['number']; ?>
                            </p>
                        </div>

                        <div class="card-footer bg-transparent border-top-0">
                            <a href="<?php echo $lesson['file']; ?>" class="btn btn-primary w-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle me-1" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z" />
                                </svg>
                                เริ่มเรียน
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">เนื้อหาส่วนนี้เรียบเรียงโดยสรุปจากหนังสือ: ประยุกต์สร้างเว็บไซต์ด้วย WordPress+Themes & Plugin เริ่มต้น โดย จีราวุธ วารินทร์ (2562)</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="<?php echo BOOTSTRAP_JS; ?>"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>

</html>