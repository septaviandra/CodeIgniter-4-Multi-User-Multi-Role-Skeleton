<?php
// Minimal front controller that checks for Composer + CodeIgniter

$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    echo "Missing vendor/autoload.php. Run `composer install` in project root.\n";
    exit(1);
}

require $autoload;

// Try to load CodeIgniter if available
$ci_bootstrap = __DIR__ . '/../vendor/codeigniter4/framework/system/bootstrap.php';
if (file_exists($ci_bootstrap)) {
    // If CI4 installed, delegate to its public/index.php bootstrap
    // Many CI4 apps expect the framework's public/index.php; this is a minimal bridge.
    require $ci_bootstrap;
    // If full CI app present, it will handle routing
    exit;
}

// Fallback: show simple message and link to sample pages
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>CI Multirole Skeleton</title>
</head>
<body>
<h1>CI Multirole Skeleton</h1>
<p>Framework CodeIgniter tidak terdeteksi. Jalankan <code>composer install</code> untuk menginstal dependensi, termasuk CodeIgniter.</p>
</body>
</html>
