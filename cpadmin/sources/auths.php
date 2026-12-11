<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
	if(isset($_GET['tab1']) && $_GET['tab2'] == '' && $_GET['mode'] == ''){	
		$page_title  = $LNG['manage_admins'];
		$page_sub_title  = '';
		$manageAdmins = new manageAdmins();
		$manageAdmins->db = $db;
		$manageAdmins->url = $settings['site_url'];
		$manageAdmins->admin_url = $DATA['admin_url'];
		$manageAdmins->per_page = 20;
				
		$skin = new skin('admins/manage'); $page = '';
		$admins = $manageAdmins->getAdmins(0);
		$TMPL['admins'] = $admins[0];
		$TMPL['admins_more'] = $admins[1];
		$TMPL['add_admin_url'] = get_smoothLink('index.php?tab1=auths&tab2=add');
		if(isset($_GET['delete']) && $_GET['delete'] != '') {
			$manageAdmins->deleteAdmin($_GET['delete']);
			header("Location: ".get_smoothLink("index.php?tab1=auths&m=d&id=".$_GET['delete']));
		}
				
		if(isset($_GET['m']) && $_GET['m'] == 'd') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['admin_deleted'], $_GET['delete']));
		}if(isset($_GET['m']) && $_GET['m'] == 's') {
			$TMPL['message'] = notificationBox('alert-success', $LNG['admin_added']);
		}
				
	    $page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
	    $TMPL['admin_url'] = $DATA['admin_url'];
	    }
		elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'add' && $_GET['mode'] == ''){
			$page_title  = $LNG['add_new_admin'];
			$TMPL['page_heading']  = $LNG['add_new_admin'];
			$page_sub_title  = ' ';
			$skin = new skin('admins/add'); $page = '';
			if(isset($_POST['add_admin'])){
			
		
			$addAdmin = new addAdmin();
			$addAdmin->db       = $db;
			$addAdmin->name     = $_POST['name'];
			$addAdmin->username = $_POST['username']; 
			$addAdmin->email    = $_POST['email'];
			$addAdmin->password = $_POST['password'];
			$addAdmin->role     = $_POST['role'];
			$message = $addAdmin->process();
			if($message == 1){
				header('Location: '.get_smoothLink('index.php?tab1=auths&m=s'));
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
		$TMPL['page_sub_title'] = $page_sub_title;	
		$TMPL['admin_url'] = $DATA['admin_url'];
		}
		elseif(isset($_GET['mode']) && $_GET['mode'] == 'edit'){
		$page_title  = $LNG['edit_admin'];
		$TMPL['page_heading']  = $LNG['edit_admin'];
		$page_sub_title  = ' ';
		
		$manageAdmins = new manageAdmins();
		$manageAdmins->db = $db;
		$manageAdmins->url = $settings['site_url'];
		
		$skin = new skin('admins/edit'); $page = '';
		$getAdmin = $manageAdmins->getAdmin($_GET['id']);
			if(!$getAdmin) {
				header("Location: ".get_smoothLink("index.php?tab1=auths&m=un"));
			}
				
			$TMPL['currentName']      	= $getAdmin['name'];
			$TMPL['currentEmail']       = $getAdmin['email'];
			$TMPL['currentUsername']    = $getAdmin['username'];
		
			if($getAdmin['role'] == 1){
				$TMPL['currentRole1'] = ' selected="selected"';
			}elseif($getAdmin['role'] == 2){
				$TMPL['currentRole2'] = ' selected="selected"';
			}
				if(isset($_POST['edit_admin'])){
					
					$editAdmin = new editAdmin();
					$editAdmin->db        = $db;
					$editAdmin->id        = $_GET['id'];
					$editAdmin->name      = $_POST['name'];
					$editAdmin->username  = $_POST['username'];
					$editAdmin->email     = $_POST['email'];
					$editAdmin->role      = $_POST['role'];
					$editAdmin->password  = $_POST['password'];
					
					$message = $editAdmin->process();
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=auths&mode=edit&id='.$_GET['id'].'&m=s'));
					}
					else{
						$TMPL['message'] = $message;
					}
					
					}
					
				if($_GET['m'] == 'un') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['admin_not_exist']);
				}elseif($_GET['m'] == 'ue') {
					$TMPL['message'] = notificationBox('alert-warning', $LNG['admin_exist']);
				}elseif($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['admin_updated'], $_GET['id']));
				}
					
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;	
	        $TMPL['admin_url'] = $DATA['admin_url'];
		}
		elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'profile' && $_GET['mode'] == ''){
		$page_title  = $LNG['manage_admin_profile'];
		$page_sub_title  = '';
		$TMPL['page_heading'] = $LNG['manage_admin_profile'];
		    
			$updateAdmin = new manageAdmin();
			$updateAdmin->db = $db;
			$admin = $updateAdmin->getAdmin(); 
			$TMPL['currentUsername'] = $admin['username'];
			$TMPL['currentEmail'] = $admin['email'];
			$TMPL['currentName'] = $admin['name'];
			$skin = new skin('admins/profile'); $page = '';
				if(isset($_POST['update'])){
					if(!empty($_POST)) {
						$updateAdmin->password = $_POST['password'];
						$updateAdmin->username = $_POST['username'];
						$updateAdmin->name = $_POST['name'];
						$updateAdmin->email    = $_POST['email'];
						$message = $updateAdmin->query_array();
						
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=auths&tab2=profile&m=s'));
					}
					else{
						header('Location: '.get_smoothLink('index.php?tab1=auths&tab2=profile&m=e'));
					}
						}
					}
					
				if($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', $LNG['profile_updated']);
				}
				elseif($_GET['m'] == 'e') {
					$TMPL['message'] = notificationBox('alert-success', $LNG['profile_not_updated']);
				}
				
	    $page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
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