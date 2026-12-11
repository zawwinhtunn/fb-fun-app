<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings, $plugins;
	  
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if(isset($_GET['tab1']) && $_GET['tab2'] == '' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['add_library_url'] = get_smoothLink('index.php?tab1=library&tab2=add');
			
		$page_title  = $LNG['manage_apps_library']; 
		$page_sub_title  = '';
			
		$manageLibrary = new manageLibrary();
		$manageLibrary->db = $db;
		$manageLibrary->url = $settings['site_url'];
		$manageLibrary->admin_url = $DATA['admin_url'];
		$manageLibrary->per_page = 20;
		$plugin_AppData = 0;
		$appSkin = '';
		$page = '';
				
		$apps = $manageLibrary->getLibraries(0);
		$TMPL['apps'] = $apps[0];
		$TMPL['apps_more'] = $apps[1];
				
		if(isset($_GET['delete']) && !empty($_GET['delete'])) {
			$st = $manageLibrary->deleteLibrary($_GET['delete']);
			if($st == 1){
				header("Location: ".get_smoothLink('index.php?tab1=library&m=d&id='.$_GET['delete']));
			}
			else{
				header("Location: ".get_smoothLink('index.php?tab1=library'));
			}
		}
		
				
		if(isset($_GET['m']) && $_GET['m'] == 'un') {
			$TMPL['message'] = notificationBox('alert-error', $LNG['app_not_exist']);
		} elseif(isset($_GET['m']) && $_GET['m'] == 's') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['new_app_added'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'd') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['app_deleted'], $_GET['id']));
		} 
		
		if(is_array($plugins) || is_object($plugins)){
			 foreach($plugins as $plugin){
				if(has_plugin($plugin['slug'])){
					$skinurl = plugin($plugin['slug'], '', 0, 5, '');
					if(!empty($skinurl)){
						$plugin_AppData = 1;	
						include_once($skinurl);
					}
				}
			}
			}
			if($plugin_AppData == 1){
				$skin = new skin($file); 
				$appSkin = $skin->makeOut();
		} 
		else{
		  $skin = new skin('library/manage');
		  $appSkin = $skin->make();
		}	
		$page .= $appSkin;
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
		}
		elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'add' && $_GET['mode'] == ''){
	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['add_app'];
		$TMPL['page_heading']  = $LNG['add_new_app'];
		$page_sub_title  = ' ';
		
		$manageLibrary = new manageLibrary();
		$manageLibrary->db = $db;
		$manageLibrary->url = $settings['site_url'];
		$manageLibrary->admin_url = $DATA['admin_url'];
		$TMPL['appsList'] = $manageLibrary->getApps(0);
			$plugin_AppData = 0;
			$appSkin = '';
			$page = '';
				
	    if(isset($_POST['add_lib'])){
			if(isset($_FILES['image_url'])){
				$img = upload_photo($_FILES['image_url'],1);
			}
			if($img['status'] == true){
			$addLibrary = new addLibrary();
			$addLibrary->db      		= $db;
			$addLibrary->appID    		= $_POST['lib_app'];
			$addLibrary->title          = $_POST['imageTitle'];
			$addLibrary->image          = $img['img'];
			$addLibrary->type           = $_POST['lib_for'];
			$message = $addLibrary->process();
				if($message == 1){
					header('Location: '.get_smoothLink('index.php?tab1=library&m=s'));
				}
				else{
					$TMPL['message'] = $message;
				}
			}
			else{
			 $TMPL['message'] = notificationBox('alert-danger', $LNG['image_required']);
			}	
		}
		
			if(is_array($plugins) || is_object($plugins)){
			 foreach($plugins as $plugin){
				if(has_plugin($plugin['slug'])){
					$skinurl = plugin($plugin['slug'], '', 0, 6, '');
					if(!empty($skinurl)){
						$plugin_AppData = 1;	
						include_once($skinurl);
					}
				}
			}
			}
			if($plugin_AppData == 1){
				$skin = new skin($file); 
				$appSkin = $skin->makeOut();
			} 
			else{
		    $skin = new skin('library/add');
			$appSkin = $skin->make();
			}
		$page .= $appSkin;
	$TMPL = $TMPL_old; 
	unset($TMPL_old);
	$TMPL['inner_content'] = $page;	
	$TMPL['page_title'] = $page_title;	
	$TMPL['admin_url'] = $DATA['admin_url'];
	}
	elseif(isset($_GET['mode']) && $_GET['mode'] == 'edit'){
	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['edit_app'];
		$TMPL['page_heading']  = $LNG['edit_app'];
		$page_sub_title  = ' ';
		
		$manageLibrary = new manageLibrary();
		$manageLibrary->db = $db;
		$manageLibrary->url = $settings['site_url'];
		$manageLibrary->admin_url = $DATA['admin_url'];
		   $plugin_AppData = 0;
			$appSkin = '';
			$page = '';
		$getLibrary = $manageLibrary->getLibrary($_GET['id']);
			if(!$getLibrary) {
				header("Location: ".get_smoothLink("index.php?tab1=library&m=un"));
			}
				
		$TMPL['currentTitle']     = $getLibrary['imgTitle'];
		$TMPL['currentImgUrl']    = $getLibrary['image'];
		if($getLibrary['imgFor'] == 1){
			$TMPL['currentType1'] = ' selected="selected"';
		}
		elseif($getLibrary['imgFor'] == 0){
			$TMPL['currentType0'] = ' selected="selected"';
		}
		
		$TMPL['appsList'] = $manageLibrary->getApps($getLibrary['qid']);
				if(isset($_POST['edit_lib'])){
					if(isset($_FILES['image_url']) && !empty($_FILES['image_url']['name'])){
						$img = upload_photo($_FILES['image_url'],1);
						if($img['status'] == true){
						$image = $img['img'];
						}
						else{
							$TMPL['message'] = notificationBox('alert-danger', $LNG['main_image_error']);
						}
					}
					else{
						$image = $_POST['pimage_url'];
					}
				   
					$editLibrary = new editLibrary();
					$editLibrary->db       = $db;
					$editLibrary->appID    = $_POST['lib_app'];
					$editLibrary->title    = $_POST['imageTitle'];
					$editLibrary->image    = $image;
					$editLibrary->id       = $_GET['id'];
					$editLibrary->type     = $_POST['lib_for'];
					$message = $editLibrary->process();
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=library&mode=edit&id='.$_GET['id'].'&m=s'));
					}
					else{
						$TMPL['message'] = $message;
					}
					
					}
					
				if($_GET['m'] == 'un') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['app_not_exist']);
				}elseif($_GET['m'] == 'ue') {
					$TMPL['message'] = notificationBox('alert-warning', $LNG['app_exist']);
				}elseif($_GET['m'] == 'es') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['app_name_enter']);
				}elseif($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['app_updated'], $_GET['id']));
				}
			
			if(is_array($plugins) || is_object($plugins)){
			 foreach($plugins as $plugin){
				if(has_plugin($plugin['slug'])){
					$skinurl = plugin($plugin['slug'], '', 0, 7, '');
					if(!empty($skinurl)){
						$plugin_AppData = 1;	
						include_once($skinurl);
					}
				}
			}
			}
			if($plugin_AppData == 1){
				$skin = new skin($file); 
				$appSkin = $skin->makeOut();
			} 
			else{
		    $skin = new skin('library/edit');
			$appSkin = $skin->make();
			}		
			$page .= $appSkin;
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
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