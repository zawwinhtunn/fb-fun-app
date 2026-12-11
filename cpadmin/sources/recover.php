<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
		if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
			$verify = $loggedInAdmin->verify();
			if($verify['username'] == $_SESSION['usernameAdmin']){
				header("Location: ". get_smoothLink('index.php?tab1=dashboard'));
			}
		}
		
		if(isset($_POST['get'])) {
		$manageRecover = new manageRecover();
		$manageRecover->db = $db;
		$manageRecover->url = $settings['site_url'];
		$manageRecover->username = $_POST['username'];
		$manageRecover->email = $_POST['email'];
		
		$TMPL['message'] = $manageRecover->process();
		
		}
		
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['login_url'] = get_smoothLink('index.php?tab1=login');
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['url'] = $settings['site_url'];
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['title'] = $LNG['forget_password'].' - '.$settings['title'];
		$skin = new skin('auth/recover');
		return $skin->make();
	}
?>