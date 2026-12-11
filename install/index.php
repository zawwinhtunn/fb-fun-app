<?php
//ini_set('display_errors', 'on');
//error_reporting(E_ALL);

// Prevents other pages from being loaded directly
define( 'LSS_LOADED', true );

$base_path = str_replace('\\', '/', realpath(dirname(__FILE__))).'/';
$virtual_path = str_replace('\\', '/', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF'])).'/';
define('BASE_PATH', $base_path);
define('VIRTUAL_PATH', $virtual_path);

include BASE_PATH . 'includes/core/wizard.php';
include BASE_PATH . 'includes/wizard.php';

$wizard = new phpSetupWizard();

$wizard->run();
