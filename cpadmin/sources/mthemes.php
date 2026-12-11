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
		$TMPL['add_theme_url'] = get_smoothLink('index.php?tab1=themes&tab2=add');
			
		$page_title  = $LNG['manage_themes']; 
		$page_sub_title  = '';
			
			$skin = new skin('themes/manage'); $page = '';
			$manageThemes = new manageThemes();
			$manageThemes->db = $db;
				
			$themes = $manageThemes->getThemes();
				
			$TMPL['themes_list'] = $themes[0];
				
		if(isset($_GET['status']) && $_GET['status'] == 'activate') {
			if(in_array($_GET['theme'], $themes[1])) {
				$updated = $manageThemes->updateTheme($_GET['theme']);
				header("Location: ".get_smoothLink('index.php?tab1=mthemes&theme='.$_GET['theme'].'&m=u'));
			}
		}
				
		if(isset($_GET['status']) && $_GET['status'] == 'delete') {
			$updated = $manageThemes->deleteTheme($_GET['theme']);
			header("Location: ".get_smoothLink('index.php?tab1=mthemes&theme='.$_GET['theme'].'&m=d'));
		}
		
		if(isset($_GET['m']) && $_GET['m'] == 'u'){
		$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['new_theme_activated'], $_GET['theme']));	
		}
		elseif(isset($_GET['m']) && $_GET['m'] == 'd'){
		$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['theme_deleted'], $_GET['theme']));
		}
		
			
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
		}
		elseif(isset($_GET['mode']) && $_GET['mode'] == 'settings'){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			$skin = new skin('themes/settings'); $page = '';
			$manageThemes = new manageThemes();
			$manageThemes->db = $db;		
			if(file_exists($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$_GET['theme'].'/info.php')){
				include($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$_GET['theme'].'/info.php');
			}
			else{
			header("Location: ".get_smoothLink('index.php?tab1=mthemes'));	
			}
			$page_title  = $name.' - '.$LNG['theme_settings']; 
			$TMPL['page_heading']  = $name;
			$page_sub_title  = '';
			if(file_exists($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$name.'/settings.php')){
				require_once($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$name.'/settings.php');
				$TMPL['theme_settings'] .= call_user_func('settings', $name);
			}
			
			if(!empty($_POST)) {
				$updated = call_user_func('settings_save', $_POST);
				if($updated == 1) {
					header("Location: ".get_smoothLink('index.php?tab1=mthemes&theme='.$name.'&mode=settings&m=s'));
				} else {
					header("Location: ".get_smoothLink('index.php?tab1=mthemes&theme='.$name.'&mode=settings&m=i'));
				}
			}
			
			if(isset($_GET['m']) && $_GET['m'] == 's'){
				$TMPL['message'] = notificationBox('alert-success', $LNG['settings_saved']);	
			}
			elseif(isset($_GET['m']) && $_GET['m'] == 'i'){
				$TMPL['message'] = notificationBox('alert-warning', $LNG['nothing_changed']);
			}
			
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;		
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