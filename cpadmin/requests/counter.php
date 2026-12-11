<?php
ob_start(); 
session_start();
require_once('../../config.php');
require_once('../includes/skins.php');
include("../includes/classes.php");
include("../includes/init.functions.php");

$db = new mysqli($DATA['host'], $DATA['user'], $DATA['pass'], $DATA['name']);
if ($db->connect_errno) {
    echo "Failed to connect to MySQL: (" . $db->connect_errno . ") " . $db->connect_error;
}
$db->set_charset("utf8");

require_once(getLanguage());
 
$data = array();
$data['tusers'] = get_todayUsers();
$data['ttusers'] = get_totalUsers();
$data['tplayers'] = get_todayPlayers();
$data['ttplayers'] = get_totalPlayers();
$data['aapps'] = get_activeApps();
$data['ttapps'] = get_totalApps();
$data['shares'] = get_totalShares();
$data['tviews'] = get_totalViews();
echo json_encode($data);
mysqli_close($db);
?>