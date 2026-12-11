<?php
ob_start(); 
session_start();
require_once('../config.php');
require_once('../includes/skins.php');
include("../includes/classes.php");
include("../includes/init.functions.php");

$db = new mysqli($DATA['host'], $DATA['user'], $DATA['pass'], $DATA['name']);
if ($db->connect_errno) {
    echo "Failed to connect to MySQL: (" . $db->connect_errno . ") " . $db->connect_error;
}
$db->set_charset("utf8");

require_once(getLanguage());
 
$resultSettings = $db->query(getSettings());
if($resultSettings) {
	$settings = $resultSettings->fetch_assoc();
} else {
	echo "Error: ".$db->error;
}
$DATA['theme_name'] = $settings['theme'];

if(isset($_POST['limit']) && isset($_POST['filter'])) {
	$app = new manageApps();
	$app->db = $db;
	$app->url = $CONF['url'];
	$app->per_page = $settings['perpage'];
	if($_POST['filter'] == 'popular'){
		$apps = $app->getMostPlayedApps($_POST['limit']);
		$data = array('type' => 1, 'apps' => $apps[0], 'more' => $apps[1]);
		echo json_encode($data);
	}
	elseif($_POST['filter'] == 'random'){
		$apps = $app->getRandomApps($_POST['limit']);
		$data = array('type' => 1, 'apps' => $apps[0], 'more' => '');
		echo json_encode($data);
	}
	else{
		$apps = $app->getApps($_POST['limit']);
		$data = array('type' => 1, 'apps' => $apps[0], 'more' => $apps[1]);
		echo json_encode($data);
	}
	
}
mysqli_close($db);
?>