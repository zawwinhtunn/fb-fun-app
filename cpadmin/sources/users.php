<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		if(isset($_GET['tab1']) && $_GET['tab2'] == ''){	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['manage_users'];
		$page_sub_title  = $LNG['manage_users'];
		    
		$manageUsers = new manageUsers();
		$manageUsers->db = $db;
		$manageUsers->url = $settings['site_url'];
		$manageUsers->admin_url = $DATA['admin_url'];
		$manageUsers->per_page = 20;
				
		$skin = new skin('users/manage'); $page = '';
		$users = $manageUsers->getUsers(0);
		$TMPL['users'] = $users[0];
		$TMPL['users_more'] = $users[1];
		
		if(isset($_GET['delete']) && $_GET['delete'] != '') {
			$manageUsers->deleteUser($_GET['delete']);
			header("Location: ".get_smoothLink("index.php?tab1=users&m=d&id=".$_GET['delete']));
		}
				
		if(isset($_GET['m']) && $_GET['m'] == 'd') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['user_deleted'], $_GET['delete']));
		}
				
	    $page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
	    $TMPL['page_heading']  = $page_sub_title;
	    $TMPL['admin_url'] = $DATA['admin_url'];
	    }
		
		$TMPL['url'] = $settings['site_url'];
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['title'] = $LNG['manage_users'].' - '.$settings['title'];
		$skin = new skin('content');
		return $skin->make();
	}
	else{
		$TMPL['message'] = notificationBox('alert-warning', $LNG['no_permission']);
	}
	}
	else{
		header("Location: ".$settings['site_url']."/".$DATA['admin_url']."/");
	}
}
?>