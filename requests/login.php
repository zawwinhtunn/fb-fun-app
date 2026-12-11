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
 
$resultSettings = $db->query(getSettings());
if($resultSettings) {
	$settings = $resultSettings->fetch_assoc();
} else {
	echo "Error: ".$db->error;
}

if(isset($_POST['id']) && isset($_POST['name'])){
	$time         = time();
	$fbid         = $_POST['id'];
	$name         = $_POST['name'];
	$gender       = $_POST['gender'];
	$useremail    = $_POST['useremail'];
	$first_name   = $_POST['firstname'];
	$last_name    = $_POST['lastname'];
	$ip           = $_SERVER['REMOTE_ADDR'];
	
	$login = new manageLogin();
	$login->db        = $db;
	$login->ip        = $ip;
	$login->fbid      = $fbid;
	$login->name      = $name;
	$login->gender    = $gender;
	$login->uemail    = $useremail;
	$login->firstname = $first_name;
	$login->lastname  = $last_name;
	$login->process();
}