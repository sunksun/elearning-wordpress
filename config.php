<?php

/**
 * E-Learning Configuration File
 */

// Project paths
define('BASE_PATH', __DIR__);
define('DOC_PATH', BASE_PATH . '/doc');
define('DATA_PATH', BASE_PATH . '/data');
define('ASSETS_PATH', BASE_PATH . '/assets');

// Project settings
define('SITE_NAME', 'โครงการยุทธศาสตร์มหาวิทยาลัยราชภัฏเพื่อการพัฒนาท้องถิ่น ประจำปีงบประมาณ พ.ศ. 2569');
define('SITE_DESCRIPTION', 'การสร้างเว็บไซต์สื่อการเรียนการสอนด้วย WordPress 
สำหรับครูกลุ่มสาระภาษาต่างประเทศ <br>โรงเรียนเครือข่าย สพม.เลย หนองบัวลำภู
');

// File settings
define('ALLOWED_EXTENSIONS', ['docx']);
define('CACHE_ENABLED', true);

// Bootstrap CDN
define('BOOTSTRAP_CSS', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
define('BOOTSTRAP_JS', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js');

// Create necessary directories if they don't exist
if (!file_exists(DATA_PATH)) {
    mkdir(DATA_PATH, 0755, true);
}

if (!file_exists(DOC_PATH)) {
    mkdir(DOC_PATH, 0755, true);
}

if (!file_exists(ASSETS_PATH . '/css')) {
    mkdir(ASSETS_PATH . '/css', 0755, true);
}

if (!file_exists(ASSETS_PATH . '/js')) {
    mkdir(ASSETS_PATH . '/js', 0755, true);
}

// Autoload Composer dependencies
require_once BASE_PATH . '/vendor/autoload.php';
