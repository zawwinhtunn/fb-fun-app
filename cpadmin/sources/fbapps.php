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
		$TMPL['add_fbapp_url'] = get_smoothLink('index.php?tab1=fbapps&tab2=add');
			
		$page_title  = $LNG['manage_facebook_apps']; 
		$page_sub_title = $LNG['manage_facebook_apps'];
			
		$manageFBApps = new manageFBApps();
		$manageFBApps->db = $db;
		$manageFBApps->url = $settings['site_url'];
		$manageFBApps->admin_url = $DATA['admin_url'];
		$manageFBApps->per_page = 20;
				
		$skin = new skin('fbapps/manage'); $page = '';
				
		$apps = $manageFBApps->getFBApps(0);
		$TMPL['apps'] = $apps[0];
		$TMPL['apps_more'] = $apps[1];
				
		if(isset($_GET['delete']) && $_GET['delete'] != '') {
			$st = $manageFBApps->deleteFBApp($_GET['delete']);
			if($st == 1){
				header("Location: ".get_smoothLink('index.php?tab1=fbapps&m=d&id='.$_GET['delete']));
			}
			else{
				header("Location: ".get_smoothLink('index.php?tab1=fbapps'));
			}
		}
		
		if(isset($_GET['status']) && $_GET['status'] == 'enable'){
				$m = $manageFBApps->actionFBApp($_GET['id'], 1);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=fbapps&m=es&id='.$_GET['id']));
				}
			}
			if(isset($_GET['status']) && $_GET['status'] == 'disable'){
				$m = $manageFBApps->actionFBApp($_GET['id'], 0);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=fbapps&m=ed&id='.$_GET['id']));
				}
			}
				
		if(isset($_GET['m']) && $_GET['m'] == 'un') {
			$TMPL['message'] = notificationBox('alert-error', $LNG['fbapp_not_exist']);
		} elseif(isset($_GET['m']) && $_GET['m'] == 's') {
			$TMPL['message'] = notificationBox('alert-success', $LNG['fbapp_added']);
		} elseif(isset($_GET['m']) && $_GET['m'] == 'd') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['fbapp_deleted'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'es') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['fbapp_published'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'ed') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['fbapp_drafted'], $_GET['id']));	
		}
			
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_heading'] = $page_sub_title;	
		}
		elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'add' && $_GET['mode'] == ''){
	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['add_facebook_apps'];
		$page_sub_title  = $LNG['add_new_facebook_app'];
		
		$manageFBApps = new manageFBApps();
		$manageFBApps->db = $db;
		$manageFBApps->url = $settings['site_url'];
		$manageFBApps->admin_url = $DATA['admin_url'];
			
		$skin = new skin('fbapps/add'); $page = '';
	    if(isset($_POST['add_app'])){
			
			$addFBApp = new addFBApp();
			$addFBApp->db       = $db;
			$addFBApp->name     = $_POST['name'];
			$addFBApp->appID    = $_POST['appID'];
			$addFBApp->secretID = $_POST['appSecretID'];
			$addFBApp->status   = $_POST['status'];
			$message = $addFBApp->process();
			if($message == 1){
				header('Location: '.get_smoothLink('index.php?tab1=fbapps&m=s'));
			}
			else{
				$TMPL['message'] = $message;
			}
		}
		
	$page .= $skin->make();
	$TMPL = $TMPL_old; 
	unset($TMPL_old);
	$TMPL['inner_content'] = $page;	
	$TMPL['page_title'] = $page_title;	
	$TMPL['page_heading'] = $page_sub_title;	
	$TMPL['admin_url'] = $DATA['admin_url'];
	}
	elseif(isset($_GET['mode']) && $_GET['mode'] == 'edit'){
	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['edit_facebook_app'];
		$page_sub_title  = $LNG['edit_facebook_app'];
		
		$manageFBApps = new manageFBApps();
		$manageFBApps->db = $db;
		$manageFBApps->url = $settings['site_url'];
		$manageFBApps->admin_url = $DATA['admin_url'];
		
		$skin = new skin('fbapps/edit'); $page = '';
		$getFBApp = $manageFBApps->getFBApp($_GET['id']);
			if(!$getFBApp) {
				header("Location: ".get_smoothLink("index.php?tab1=fbapps&m=un"));
			}
				
			$TMPL['currentName']     = $getFBApp['name'];
			$TMPL['currentAppID']    = $getFBApp['appID'];
			$TMPL['currentSecretID'] = $getFBApp['appSecretID'];
			if($getFBApp['status'] == 1){
				$TMPL['pstatus'] = ' checked="checked"';
			}elseif($getFBApp['status'] == 0){
				$TMPL['dstatus'] = ' checked="checked"';
			}
			
				if(isset($_POST['edit_app'])){
				
					$editFBApp = new editFBApp();
					$editFBApp->db       = $db;
					$editFBApp->name     = $_POST['name'];
					$editFBApp->appID    = $_POST['appID'];
					$editFBApp->secretID = $_POST['appSecretID'];
					$editFBApp->status   = $_POST['status'];
					$editFBApp->id       = $_GET['id'];
					$message = $editFBApp->process();
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=fbapps&mode=edit&id='.$_GET['id'].'&m=s'));
					}
					else{
						$TMPL['message'] = $message;
					}
					
					}
					
				if($_GET['m'] == 'un') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['fbapp_not_exist']);
				}elseif($_GET['m'] == 'ue') {
					$TMPL['message'] = notificationBox('alert-warning', $LNG['fbapp_exist']);
				}elseif($_GET['m'] == 'es') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['fbapp_name_enter']);
				}elseif($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['fbapp_updated'], $_GET['id']));
				}
					
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_heading'] = $page_sub_title;	
	        $TMPL['admin_url'] = $DATA['admin_url'];
	}		
		$TMPL['url'] = $settings['site_url'];
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['title'] = $page_title.' - '.$settings['title'];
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