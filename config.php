<?php
/**
 * ========================================
 *  Portfolio Configuration File
 *  Author: Vishal Upadhyay
 *  Description: Central config for dynamic static portfolio
 * ========================================
 */

// --------------------------------------
// 💡 Basic App Info
// --------------------------------------
define('APP_NAME', 'Vishal Upadhyay | Backend Developer');
define('APP_DESCRIPTION', 'Professional backend developer specializing in PHP, Laravel, Node.js, and WordPress.');
define('APP_AUTHOR', 'Vishal Upadhyay');
define('APP_EMAIL', 'vishalupadhyayalld@gmail.com');
define('APP_LINKEDIN', 'https://linkedin.com/in/vishalupadhyay');
define('APP_GITHUB', 'https://github.com/vishalupadhyay');


// --------------------------------------
// 🌐 Base URL Auto Detection
// Works on localhost or live server
// --------------------------------------
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];

// 👇 Change this to your folder name if using localhost
$basePath = '/vishal-portfolio'; // e.g. /portfolio OR leave '' if root

define('APP_URL', $protocol . $host . $basePath);


// --------------------------------------
// 🏷️ Meta Tags
// --------------------------------------
$PAGE_META = [
  'home' => [
    '<meta charset="UTF-8">',
    '<meta name="viewport" content="width=device-width, initial-scale=1.0">',
    '<meta name="description" content="Portfolio of Vishal Upadhyay, Backend Developer specializing in PHP, Laravel, Node.js, and WordPress.">'
  ],
  'about' => [
    '<meta charset="UTF-8">',
    '<meta name="viewport" content="width=device-width, initial-scale=1.0">',
    '<meta name="description" content="About Vishal Upadhyay — backend developer passionate about scalable web applications.">'
  ],
  'projects' => [
    '<meta charset="UTF-8">',
    '<meta name="viewport" content="width=device-width, initial-scale=1.0">',
    '<meta name="description" content="Explore 50+ backend development projects by Vishal Upadhyay.">'
  ],
  'contact' => [
    '<meta charset="UTF-8">',
    '<meta name="viewport" content="width=device-width, initial-scale=1.0">',
    '<meta name="description" content="Get in touch with Vishal Upadhyay for backend development collaborations.">'
  ],
  'default' => [
    '<meta charset="UTF-8">',
    '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
  ]
];


// --------------------------------------
// 🎨 CSS Styles
// --------------------------------------
$GLOBAL_CSS = [
  "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css",
  "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css",
  APP_URL . "/assets/css/style.css"
];


// --------------------------------------
// ⚙️ JavaScript
// --------------------------------------
$GLOBAL_JS = [
  "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js",
  APP_URL . "/assets/js/script.js"
];
// --------------------------------------
// 📄 CV / Resume Settings
// --------------------------------------
define('CV_FILE', APP_URL . '/assets/cv/Vishal-Upadhyay-CV.pdf');
define('CV_FILENAME', 'Vishal-Upadhyay-Resume.pdf');


// --------------------------------------
// 🧩 Utility Functions
// --------------------------------------
function load_meta($page = 'default') {
  global $PAGE_META;
  $tags = $PAGE_META[$page] ?? $PAGE_META['default'];
  foreach ($tags as $tag) {
    echo $tag . "\n";
  }
}

function load_css() {
  global $GLOBAL_CSS;
  foreach ($GLOBAL_CSS as $css) {
    echo "<link rel='stylesheet' href='$css'>\n";
  }
}

function load_js() {
  global $GLOBAL_JS;
  foreach ($GLOBAL_JS as $js) {
    echo "<script src='$js'></script>\n";
  }
}
?>
