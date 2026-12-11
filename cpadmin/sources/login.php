<?php 
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $verify, $settings;
	
    if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['username'] == $_SESSION['usernameAdmin']){
			header("Location: ". get_smoothLink('index.php?tab1=dashboard'));
			}
	}

	if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
		$ip = $_SERVER['HTTP_CLIENT_IP'];
	} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
	} else {
		$ip = $_SERVER['REMOTE_ADDR'];
	}
	
	if(isset($_POST['login'])) {
		$logInAdmin = new logInAdmin();
		$logInAdmin->db = $db;
		$logInAdmin->url = $settings['site_url'];
		$logInAdmin->admin_url = $DATA['admin_url'];
		$logInAdmin->username = $_POST['username'];
		$logInAdmin->password = $_POST['password'];
		$logInAdmin->login_ip = $ip;
		$logInAdmin->login_time = time();
		
		$TMPL['message'] = $logInAdmin->in();

	if($TMPL['message'] == 1){
			header("Location: ". get_smoothLink('index.php?tab1=dashboard'));
	}
		}
	$TMPL['forget_url'] = get_smoothLink('index.php?tab1=recover');
	$TMPL['year'] = date('Y');
	$TMPL['admin_url'] = $DATA['admin_url'];
	$TMPL['url'] = $settings['site_url'];
	$TMPL['sitename'] = $settings['title'];
	$TMPL['title'] = $LNG['admin_login'].' - '.$settings['title'];
	
	$skin = new skin('auth/login');
	return $skin->make();
	}
?>