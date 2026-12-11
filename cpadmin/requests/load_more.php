<?php
ob_start(); 
session_start();
require_once('../../config.php');
require_once('../includes/skins.php');
require_once('../includes/inc.php');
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
	$start = $_POST['start'];
    $type  = $_POST['type'];
if($type == 1) {
			$managePlayers = new managePlayers();
			$managePlayers->db = $db;
			$managePlayers->url = $CONF['url'];
			$managePlayers->per_page = $settings['perpage'];
			$players = $managePlayers->getPlayers($start);
			echo $players[0];		
			echo $players[1];	
}
if($type == 2) {
			$manageUsers = new manageUsers();
			$manageUsers->db = $db;
			$manageUsers->url = $CONF['url'];
			$manageUsers->per_page = $settings['perpage'];
			$users = $manageUsers->getUsers($start);
			echo $users[0];		
			echo $users[1];		
}
if($type == 3) {
			$manageApps = new manageApps();
			$manageApps->db = $db;
			$manageApps->url = $CONF['url'];
			$manageApps->per_page = $settings['perpage'];
			$apps = $manageApps->getApps($start);
			echo $apps[0];		
			echo $apps[1];		
}
if($type == 4) {
			$manageLibrary = new manageLibrary();
			$manageLibrary->db = $db;
			$manageLibrary->url = $CONF['url'];
			$manageLibrary->per_page = $settings['perpage'];
			$apps = $manageLibrary->getLibraries($start);
			echo $apps[0];		
			echo $apps[1];	
}
if($type == 5) {
			$manageLanguages = new manageLanguages();
			$manageLanguages->db = $db;
			$manageLanguages->url = $CONF['url'];
			$manageLanguages->per_page = $settings['perpage'];
			$languages = $manageLanguages->getLanguages($start);
			echo $languages[0];		
			echo $languages[1];			
}
if($_POST['type'] == 6) {
			$manageAdmins = new manageAdmins();
			$manageAdmins->db = $db;
			$manageAdmins->url = $CONF['url'];
			$manageAdmins->per_page = $settings['perpage'];
			$admins = $manageAdmins->getAdmins($start);
			echo $admins[0];		
			echo $admins[1];	
}
if($type == 7) {
			$managePages = new managePages();
			$managePages->db = $db;
			$managePages->url = $CONF['url'];
			$managePages->per_page = $settings['perpage'];
			$pages = $managePages->getPages($start);
			echo $pages[0];		
			echo $pages[1];	
}
if($type == 8) {
			$manageAds = new manageAds();
			$manageAds->db = $db;
			$manageAds->url = $CONF['url'];
			$manageAds->per_page = $settings['perpage'];
			$ads = $manageAds->getAds($start);
			echo $ads[0];		
			echo $ads[1];	
}
}
mysqli_close($db);
?>