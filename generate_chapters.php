<?php
/**
 * Chapter Generator Script
 * Reads Word document and generates separate HTML files for each chapter
 */

require_once 'config.php';
require_once 'parser.php';

// Configuration
$sourceFile = 'สร้างเว็บไซต์ได้เร็วและสวยด้วย.docx';
$outputDir = BASE_PATH . '/chapters';

// Create output directory
if (!file_exists($outputDir)) {
    mkdir($outputDir, 0755, true);
}

echo "=== Chapter Generator ===\n\n";
echo "Source File: {$sourceFile}\n";
echo "Output Directory: {$outputDir}\n\n";

// Parse the document
$parser = new DocumentParser();

try {
    echo "Parsing document...\n";
    $document = $parser->parseDocument($sourceFile);

    echo "Document parsed successfully!\n";
    echo "Title: {$document['title']}\n";
    echo "Parsed at: {$document['parsed_at']}\n\n";

    // Extract HTML content from all sections
    $fullHTML = '';
    foreach ($document['sections'] as $section) {
        $fullHTML .= $section['html'];
    }

    // Split content by chapters (h3 tags)
    echo "Analyzing chapters...\n";
    $chapters = splitIntoChapters($fullHTML);

    echo "Found " . count($chapters) . " chapters\n\n";

    // Generate HTML files for each chapter
    foreach ($chapters as $index => $chapter) {
        $chapterNum = $index + 1;
        echo "Generating chapter{$chapterNum}.html - {$chapter['title']}\n";

        generateChapterHTML($chapter, $chapterNum, count($chapters), $outputDir);
    }

    // Generate index page
    echo "\nGenerating chapters/index.html\n";
    generateIndexHTML($chapters, $document['title'], $outputDir);

    echo "\n=== Generation Complete! ===\n";
    echo "Files created in: {$outputDir}/\n";
    echo "Open {$outputDir}/index.html to view all chapters\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

/**
 * Split HTML content into chapters based on h3 tags that match chapter patterns
 */
function splitIntoChapters($html)
{
    $chapters = [];

    // Split by h3 tags (main chapter headings)
    $parts = preg_split('/(<h3>.*?<\/h3>)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

    $currentChapter = null;
    $introContent = '';
    $foundFirstChapter = false;

    foreach ($parts as $part) {
        if (empty(trim($part))) {
            continue;
        }

        // Check if this is a chapter heading
        if (preg_match('/<h3>(.*?)<\/h3>/s', $part, $matches)) {
            $headingText = strip_tags($matches[1]);

            // Check if this is a REAL chapter heading (starts with "Chapter" or contains specific patterns)
            $isChapterHeading = preg_match('/^(Chapter\s+\d+|บทที่\s*\d+)/ui', $headingText);

            if ($isChapterHeading) {
                // This is a real chapter heading

                // Save previous chapter if exists
                if ($currentChapter !== null) {
                    $chapters[] = $currentChapter;
                }

                // If we haven't found any chapter yet and there's intro content, save it
                if (!$foundFirstChapter && !empty(trim($introContent))) {
                    array_unshift($chapters, [
                        'title' => 'บทนำ',
                        'content' => $introContent
                    ]);
                }

                $foundFirstChapter = true;

                // Start new chapter with the heading included in content
                $currentChapter = [
                    'title' => $headingText,
                    'content' => $part // Include the h3 tag itself
                ];
            } else {
                // This is a sub-heading, add to current chapter or intro
                if ($currentChapter !== null) {
                    $currentChapter['content'] .= $part;
                } else {
                    $introContent .= $part;
                }
            }
        } else {
            // Add content to current chapter or intro
            if ($currentChapter !== null) {
                $currentChapter['content'] .= $part;
            } else {
                $introContent .= $part;
            }
        }
    }

    // Add last chapter
    if ($currentChapter !== null) {
        $chapters[] = $currentChapter;
    }

    // If no chapters were found but we have intro content
    if (empty($chapters) && !empty(trim($introContent))) {
        $chapters[] = [
            'title' => 'เนื้อหาทั้งหมด',
            'content' => $introContent
        ];
    }

    return $chapters;
}

/**
 * Generate HTML file for a single chapter
 */
function generateChapterHTML($chapter, $chapterNum, $totalChapters, $outputDir)
{
    $title = htmlspecialchars($chapter['title']);
    $content = $chapter['content'];

    // Navigation
    $prevLink = $chapterNum > 1
        ? "<a href=\"chapter" . ($chapterNum - 1) . ".html\" class=\"btn btn-outline-primary\">
            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-arrow-left me-1\" viewBox=\"0 0 16 16\">
                <path fill-rule=\"evenodd\" d=\"M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z\"/>
            </svg>
            บทก่อนหน้า
        </a>"
        : "<button class=\"btn btn-outline-secondary\" disabled>
            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-arrow-left me-1\" viewBox=\"0 0 16 16\">
                <path fill-rule=\"evenodd\" d=\"M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z\"/>
            </svg>
            ไม่มีบทก่อนหน้า
        </button>";

    $nextLink = $chapterNum < $totalChapters
        ? "<a href=\"chapter" . ($chapterNum + 1) . ".html\" class=\"btn btn-primary\">
            บทถัดไป
            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-arrow-right ms-1\" viewBox=\"0 0 16 16\">
                <path fill-rule=\"evenodd\" d=\"M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z\"/>
            </svg>
        </a>"
        : "<button class=\"btn btn-outline-secondary\" disabled>
            ไม่มีบทถัดไป
            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-arrow-right ms-1\" viewBox=\"0 0 16 16\">
                <path fill-rule=\"evenodd\" d=\"M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z\"/>
            </svg>
        </button>";

    $html = <<<HTML
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บทที่ {$chapterNum}: {$title}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">

    <!-- Thai Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-book me-2" viewBox="0 0 16 16">
                    <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                </svg>
                สร้างเว็บไซต์ได้เร็วและสวยด้วย
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list me-1" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
                            </svg>
                            สารบัญ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house me-1" viewBox="0 0 16 16">
                                <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
                            </svg>
                            กลับหน้าแรก
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Chapter Header -->
                <div class="lesson-header mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary">บทที่ {$chapterNum}</span>
                        <span class="text-muted small">บทเรียนที่ {$chapterNum} จากทั้งหมด {$totalChapters} บท</span>
                    </div>
                    <h1 class="display-5 fw-bold mb-4">{$title}</h1>
                </div>

                <!-- Chapter Content -->
                <div class="lesson-content card shadow-sm mb-4">
                    <div class="card-body p-4 p-md-5">
                        {$content}
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        {$prevLink}
                    </div>
                    <div class="col-md-6 text-md-end">
                        {$nextLink}
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 สร้างเว็บไซต์ได้เร็วและสวยด้วย. สร้างด้วย Bootstrap 5 และ PHPWord</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="../assets/js/script.js"></script>

    <script>
        // Chapter navigation with keyboard
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft' && {$chapterNum} > 1) {
                window.location.href = 'chapter' + ({$chapterNum} - 1) + '.html';
            }
            if (e.key === 'ArrowRight' && {$chapterNum} < {$totalChapters}) {
                window.location.href = 'chapter' + ({$chapterNum} + 1) + '.html';
            }
            if (e.key === 'h' || e.key === 'H') {
                if (!e.ctrlKey && !e.metaKey) {
                    window.location.href = 'index.html';
                }
            }
        });
    </script>
</body>
</html>
HTML;

    file_put_contents($outputDir . '/chapter' . $chapterNum . '.html', $html);
}

/**
 * Generate index page with table of contents
 */
function generateIndexHTML($chapters, $docTitle, $outputDir)
{
    $title = htmlspecialchars($docTitle);
    $totalChapters = count($chapters);

    $chapterList = '';
    foreach ($chapters as $index => $chapter) {
        $chapterNum = $index + 1;
        $chapterTitle = htmlspecialchars($chapter['title']);

        $chapterList .= <<<HTML
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm hover-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="lesson-number me-3">{$chapterNum}</div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title">{$chapterTitle}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <a href="chapter{$chapterNum}.html" class="btn btn-primary w-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle me-1" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                </svg>
                                อ่านบทนี้
                            </a>
                        </div>
                    </div>
                </div>

HTML;
    }

    $html = <<<HTML
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title} - สารบัญ</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">

    <!-- Thai Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-book me-2" viewBox="0 0 16 16">
                    <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                </svg>
                {$title}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house me-1" viewBox="0 0 16 16">
                                <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
                            </svg>
                            กลับหน้าแรก
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">บททั้งหมด: {$totalChapters} บท</span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-3">{$title}</h1>
                    <p class="lead text-muted">เลือกบทที่ต้องการเรียนรู้</p>
                    <div class="mt-4">
                        <span class="badge bg-primary fs-6 px-3 py-2">ทั้งหมด {$totalChapters} บท</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-4">สารบัญ</h2>
            </div>
        </div>

        <div class="row">
{$chapterList}
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 {$title}. สร้างด้วย Bootstrap 5 และ PHPWord</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="../assets/js/script.js"></script>
</body>
</html>
HTML;

    file_put_contents($outputDir . '/index.html', $html);
}
