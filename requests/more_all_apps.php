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

if(isset($_POST['start'])) {
	
	if(isset($_POST['start'])) {
		$manageApps = new manageApps();
		$manageApps->db = $db;
		$manageApps->per_page = 20;
		$appdata = $manageApps->getApps($_POST['start']);
		echo $appdata[0];	
		echo $appdata[1];
	}
}
mysqli_close($db);
?>