<?php
ob_start(); 
session_start();
require_once('../config.php');
include("../includes/classes.php");
include("../includes/init.functions.php");
include("../includes/functions.php");
include("../includes/core.php");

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

if(isset($_POST['appID']) && isset($_POST['appSlug']) && isset($_POST['appName']) && isset($_POST['siteName'])){

	$temp_folder = $DATA['root_path'].'/'.'temp/';
	$nid = mt_rand(1,1000);
	$newname = generateRandomString(50);
    $image =   $newname .'.png'; 
	
	$year = date('Y');
	$month = date('m'); 
	$day = date('d'); 
	

	
    $path =   'uploads/'. $year . '/'. $month. '/'. $day. '/'.$image;
	
	$appID        =  $_POST['appID'];
	$appSlug      =  $_POST['appSlug'];
	$appName      =  $_POST['appName'];
	$siteName     =  $_POST['siteName'];
	$userID       =  $_POST['userID'];
	$userGender   =  $_POST['userGender'];
	$userEmail    =  $_POST['userEmail'];
	$tpost        =  $_POST['tPost'];
	
	$fids = explode(',',$_POST['friendIDs']);
	$friendID0 = $fids[0];
	$friendID1 = $fids[1];
	$friendID2 = $fids[2];
	$friendID3 = $fids[3];
	$friendID4 = $fids[4];
	$friendID5 = $fids[5];
	$friendID6 = $fids[6];
	$friendID7 = $fids[7];
	$friendID8 = $fids[8];
	$friendID9 = $fids[9];
	$friendID10 = $fids[10];
	
	
	$fNames = explode(',',$_POST['friendNames']);
	$friendName0 = $fNames[0];
	$friendName1 = $fNames[1];
	$friendName2 = $fNames[2];
	$friendName3 = $fNames[3];
	$friendName4 = $fNames[4];
	$friendName5 = $fNames[5];
	$friendName6 = $fNames[6];
	$friendName7 = $fNames[7];
	$friendName8 = $fNames[8];
	$friendName9 = $fNames[9];
	$friendName10 = $fNames[10];
	
	
	$newResult = new manageResults();
	$newResult->db                = $db;
	$newResult->path              = $path; 
	$newResult->main_bg           = $DATA['root_path'].'/includes/main_bg.png';
	$newResult->temp_dir          = $temp_folder;
	$newResult->rid               = $nid;
	$newResult->app_slug          = $appSlug;
	$newResult->app_id            = $appID;
	$newResult->app_name          = $appName;
	$newResult->user_id           = $userID;
	$newResult->user_gender       = $userGender;
	$newResult->user_email        = $userEmail;
	$newResult->friend_id         = $friendID;
	$newResult->friend2_id        = $friendID2;
	$newResult->friend3_id        = $friendID3;
	$newResult->friend4_id        = $friendID4;
	$newResult->friend5_id        = $friendID5;
	$newResult->friend6_id        = $friendID6;
	$newResult->friend7_id        = $friendID7;
	$newResult->friend8_id        = $friendID8;
	$newResult->friend9_id        = $friendID9;
	$newResult->friend10_id       = $friendID10;
	$newResult->user_name         = $userName;
	$newResult->user_firstname    = $userFName;
	$newResult->user_lastname     = $userLName;
	$newResult->friend_name       = $friendName;
	$newResult->friend2_name      = $friendName2;
	$newResult->friend3_name      = $friendName3;
	$newResult->friend4_name      = $friendName4;
	$newResult->friend5_name      = $friendName5;
	$newResult->friend6_name      = $friendName6;
	$newResult->friend7_name      = $friendName7;
	$newResult->friend8_name      = $friendName8;
	$newResult->friend9_name      = $friendName9;
	$newResult->friend10_name     = $friendName10;
	$newResult->post              = $tpost;
	 $get = $newResult->process();
	  if($get != 0){
		$q = $db->query("INSERT INTO `players` (`rid`, `name`, `fbid`, `name2`, `fbid2`, `name3`, `fbid3`, `name4`, `fbid4`, `name5`, `fbid5`, `name6`, `fbid6`, `name7`, `fbid7`, `name8`, `fbid8`, `name9`, `fbid9`, `name10`, `fbid10`, `name11`, `fbid11`, `qid`, `image`, `created`) VALUES ('{$db->real_escape_string($nid)}', '{$db->real_escape_string($userName)}', '{$db->real_escape_string($userID)}', '{$db->real_escape_string($friendName)}', '{$db->real_escape_string($friendID)}', '{$db->real_escape_string($friendName2)}', '{$db->real_escape_string($friendID2)}', '{$db->real_escape_string($friendName3)}', '{$db->real_escape_string($friendID3)}', '{$db->real_escape_string($friendName4)}', '{$db->real_escape_string($friendID4)}', '{$db->real_escape_string($friendName5)}', '{$db->real_escape_string($friendID5)}', '{$db->real_escape_string($friendName6)}', '{$db->real_escape_string($friendID6)}', '{$db->real_escape_string($friendName7)}', '{$db->real_escape_string($friendID7)}', '{$db->real_escape_string($friendName8)}', '{$db->real_escape_string($friendID8)}', '{$db->real_escape_string($friendName9)}', '{$db->real_escape_string($friendID9)}', '{$db->real_escape_string($friendName10)}', '{$db->real_escape_string($friendID10)}', '{$db->real_escape_string($appID)}', '{$db->real_escape_string($path)}', now())"); 
		$lid = mysqli_insert_id($db);
		$output = json_encode(array('type'=>'result', 'id' => $lid, 'path' => get_smoothLink('index.php?tab1=result&slug='.$appSlug.'&id='.$lid)));
		die($output); 
	}else{
		$output = json_encode(array('type'=>'error', 'text' => 'Try Again!'));
		die($output);
	}   
}
else{
	$output = json_encode(array('type'=>'error', 'text' => 'Try Again!'));
	die($output);
}