<?php 
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		if(isset($_GET['tab1']) && $_GET['tab2'] == ''){
			header('Location: '.get_smoothLink('index.php?tab1=settings&tab2=general'));
		}
		if(isset($_GET['tab2']) && $_GET['tab2'] == 'general'){
		$updateSettings = new updateSettings();
		$updateSettings->db = $db;	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
		
		$page_title  = $LNG['general_settings'];  
		$page_sub_title  = '';
			
		$skin = new skin('settings/general'); 
		$page = '';
				
		$TMPL['currentTitle']   = $settings['title']; 
		$TMPL['currentUrl']     = $settings['site_url']; 
		$TMPL['supportEmail']   = $settings['support_email']; 
		$TMPL['tracking_code']  = $settings['tracking_code']; 
		$TMPL['seo_desc'] 		= $settings['seo_desc']; 
		$TMPL['seo_keys']       = $settings['seo_keys']; 
		$TMPL['header_code']    = $settings['head_code']; 
		$TMPL['footer_code']    = $settings['foot_code']; 
		$TMPL['page_heading']   = $page_title;
		
		$TMPL['currentLogo']    = $settings['logo'];
		
		if($settings['perpage'] == 10){
			$TMPL['current10'] = ' selected="selected"';
		}
		elseif($settings['perpage'] == 20){
			$TMPL['current20'] = ' selected="selected"';
		}
		elseif($settings['perpage'] == 30){
			$TMPL['current30'] = ' selected="selected"';
		}
		elseif($settings['perpage'] == 40){
			$TMPL['current40'] = ' selected="selected"';
		}
		elseif($settings['perpage'] == 50){
			$TMPL['current50'] = ' selected="selected"';
		}
				
		if(isset($_POST['save_settings'])) {
			
		if(isset($_FILES['logo_url'])){
			$logoimg = upload_photo($_FILES['logo_url'],1);
			$logo = $logoimg['img'];
		}
		else{
			$logo = $_POST['logo_img'];
		}
		
		$updateSettings->title         = $_POST['title'];
		$updateSettings->site_url      = $_POST['site_url'];
		$updateSettings->support_email = $_POST['support_email'];
		$updateSettings->perpage       = $_POST['perpage'];
		$updateSettings->tracking_code = $_POST['tracking_code'];
		$updateSettings->seo_desc      = $_POST['seo_desc'];
		$updateSettings->seo_keys      = $_POST['seo_keys'];
		$updateSettings->head_code     = $_POST['head_code'];
		$updateSettings->foot_code     = $_POST['foot_code'];
		$updateSettings->logo          = $logo;
		$updated = $updateSettings->update();
			
			if($updated == 1) {
				header('Location: '.get_smoothLink('index.php?tab1=settings&tab2=general&m=s'));
			} else {
				header('Location: '.get_smoothLink('index.php?tab1=settings&tab2=general&m=i'));
				}
			}
			
			if(isset($_GET['m']) && $_GET['m'] == 's'){
				$TMPL['message'] = notificationBox('alert-success', $LNG['settings_saved']);
			}
			if(isset($_GET['m']) && $_GET['m'] == 'i'){
				$TMPL['message'] = notificationBox('alert-warning', $LNG['nothing_changed']);
			}
				
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
		$setting = $page_title;
		}
		elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'facebook'){
		$updateSettings = new updateSettings();
		$updateSettings->db = $db;	
			
		$TMPL_old = $TMPL; $TMPL = array();
			
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
		
		$page_title  = $LNG['facebook_settings']; 
		$page_sub_title  = '';
			
		$skin = new skin('settings/facebook'); $page = '';
				
		$TMPL['facebook_app_id']     = $settings['fbappid']; 
		$TMPL['facebook_app_secret'] = $settings['fbappsecret']; 
		$TMPL['facebook_page_url']   = $settings['fbpageurl']; 
		$TMPL['currentMeta']         = $settings['fbmeta']; 
		if($settings['fbcomments'] == 1){
		$TMPL['fbcomments1'] = 	' checked="checked"';
		}
		else{
		$TMPL['fbcomments0'] = 	' checked="checked"';
		}
		$TMPL['page_heading'] = $page_title;
				
			if(isset($_POST['save_settings'])) {
			if(isset($_FILES['fbmeta_url'])){
				$fbmeta = upload_photo($_FILES['fbmeta_url']);
				$meta = $fbmeta['img'];
			}
			else{
				$meta = $_POST['fbmeta_img'];
			}
			
			$updateSettings->fbappid     = $_POST['fbappid'];
			$updateSettings->fbappsecret = $_POST['fbappsecret'];
			$updateSettings->fbpageurl   = $_POST['fbpageurl'];
			$updateSettings->fbcomments  = $_POST['fbcomments'];
			$updateSettings->fbmeta      = $meta;
			
			if(isset($_FILES['fbmeta_url'])){
				$fbmetaimg = upload_photo($_FILES['fbmeta_url']);
			}
			if($fbmetaimg['status'] == true){
				$updated = $updateSettings->update_image('settings', $fbmetaimg['img'], 'meta');      	
		    }
			else{
				$updated = $updateSettings->updateFB();
			}
				if($updated == 1) {
					header('Location: '.get_smoothLink('index.php?tab1=settings&tab2=facebook&m=s'));
				} else {
					header('Location: '.get_smoothLink('index.php?tab1=settings&tab2=facebook&m=i'));
				}
			}
			
			if(isset($_GET['m']) && $_GET['m'] == 's'){
				$TMPL['message'] = notificationBox('alert-success', $LNG['settings_saved']);
			}
			if(isset($_GET['m']) && $_GET['m'] == 'i'){
				$TMPL['message'] = notificationBox('alert-warning', $LNG['nothing_changed']);
			}
			
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
		$setting = $page_title;	
		}
		elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'license'){
			
		$TMPL_old = $TMPL; $TMPL = array();
			
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
		
		$serverData = new manageUpdations();
		$serverData->version = $version;
		$clientData = $serverData->getclientData();
		
		$page_title  = $LNG['manage_license']; 
		$page_sub_title  = '';
			
		$skin = new skin('settings/license'); $page = '';
	
		$TMPL['license_key']        = $clientData['data']['licensekey']; 	
		$TMPL['license_host']       = $clientData['data']['host']; 	
		$TMPL['license_package']    = $clientData['data']['package'].' Package'; 	
		$TMPL['license_expirydate'] = date('d F,Y',$clientData['data']['expiry_date']); 
		$TMPL['license_issuedate'] = date('d F,Y',$clientData['data']['issue_date']); 
		if($clientData['status'] == 200){
			$TMPL['class'] = 'text-success';
		}elseif($clientData['status'] == 301){
			$TMPL['class'] = 'text-danger';
		}
		else{
			$TMPL['class'] = '';
		}
		$TMPL['license_message']    = $clientData['message']; 	
		
		$TMPL['page_heading'] = $LNG['license_details'];
		
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
		$setting = $LNG['license'];	
		}
		
		
	    $TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['url'] = $settings['site_url'];
		$TMPL['title'] = $LNG['manage'].' '.$setting.' - '.$settings['title'];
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