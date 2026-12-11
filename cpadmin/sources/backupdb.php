<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		if(isset($_GET['tab1']) && $_GET['tab2'] == '' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['admin_menu_backupdb'];
		$page_sub_title  = '';
			
		
		$skin = new skin('backup/manage'); $page = '';
		$TMPL['get_db_backup_url'] = get_smoothLink('index.php?tab1=backupdb&start=1');
		if(isset($_GET['start']) && $_GET['start'] == 1){
		$m = doBackup();
        if($m == 1){
			header('Location: '.get_smoothLink('index.php?tab1=backupdb'));
		}		
		}
		$TMPL['backups'] = getBackups();
		
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
	    $TMPL['admin_url'] = $DATA['admin_url'];
		}
			}
	else{
		$page_title = $LNG['restricted_area'];
		$TMPL['inner_content'] = notificationBox('alert-warning', $LNG['no_permission']);
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
	    $TMPL['admin_url'] = $DATA['admin_url'];
	  }
	
		$TMPL['url'] = $settings['site_url'];
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['title'] = $page_title.' - '.$settings['title'];
		$skin = new skin('content');
		return $skin->make();
	}
	else{
		header("Location: ".$settings['site_url']."/".$DATA['admin_url']."/");
	}
}
?>