<?php
ob_start();
session_start();
require_once('../config.php');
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

if(isset($_POST['start']) && isset($_POST['type'])) {
	
		if(isset($_POST['start'])) {
			$manageApps = new manageApps();
			$manageApps->db = $db;
			$manageApps->url = $CONF['url'];
			$manageApps->per_page = $settings['perpage'];
			
			echo $manageApps->getRandomApps($_POST['start']);			
			
		}
}
mysqli_close($db);
?>