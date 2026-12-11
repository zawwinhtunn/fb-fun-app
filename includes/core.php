<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Load Database Configuration
$rootPath = dirname(__DIR__);
$configFile = $rootPath . '/config.php';

if (!file_exists($configFile)) {
    die('Configuration file (config.php) not found.');
}
require_once $configFile;

// 2. Establish MySQLi Connection (PHP 8+ compatible)
mysqli_report(MYSQLI_REPORT_OFF);
$db = @new mysqli($CONF['host'], $CONF['user'], $CONF['pass'], $CONF['name']);

if ($db->connect_errno) {
    die('Database connection failed: ' . $db->connect_error);
}
$db->set_charset('utf8mb4');

// 3. Load Core Dependencies
require_once __DIR__ . '/license.php';
require_once __DIR__ . '/init.functions.php';
require_once __DIR__ . '/skins.php';

if (file_exists(__DIR__ . '/classes.php')) {
    require_once __DIR__ . '/classes.php';
}

// 4. Load Site Settings from Database
$settings = [];
$settingsQuery = $db->query(getSettings());
if ($settingsQuery) {
    while ($row = $settingsQuery->fetch_assoc()) {
        if (isset($row['name'], $row['value'])) {
            $settings[$row['name']] = $row['value'];
        } else {
            // Fallback if settings table stores columns directly in a single row
            $settings = array_merge($settings, $row);
        }
    }
}

// 5. Initialize Global $DATA & $TMPL Arrays
$DATA = [
    'root_path'  => $rootPath,
    'url'        => rtrim($settings['site_url'] ?? '', '/'),
    'theme_path' => 'themes',
    'theme_name' => $settings['theme'] ?? 'Meow',
];
$DATA['theme_url'] = $DATA['url'] . '/' . $DATA['theme_path'] . '/' . $DATA['theme_name'];

$TMPL = [];
$plugins = loadplugins();

// 6. Load Active Language File
$LNG = [];
$langFile = getLanguage();
if ($langFile && file_exists($langFile)) {
    require_once $langFile;
}
