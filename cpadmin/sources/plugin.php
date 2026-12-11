<?php 
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings, $plugins;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		if(isset($_GET['tab1']) && $_GET['tab2'] == '' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['manage_plugins']; 
		$page_sub_title  = '';
			
			$skin = new skin('plugins/content'); $page = '';
			$managePlugins = new managePlugins();
			$managePlugins->db = $db;			
			$plugins = $managePlugins->getPlugins();
			$TMPL['plugins_list'] = $plugins;
		
		if(isset($_GET['status']) && $_GET['status'] == 'activate') {
				$updated = $managePlugins->updatePlugin($_GET['plugin'],1);
				header("Location: ".get_smoothLink('index.php?tab1=plugins&plugin='.$_GET['plugin'].'&status=activated'));
		}
		if(isset($_GET['status']) && $_GET['status'] == 'deactivate') {
				$updated = $managePlugins->updatePlugin($_GET['plugin'],0);
				header("Location: ".get_smoothLink('index.php?tab1=plugins&plugin='.$_GET['plugin'].'&status=deactivated'));
		}
				
		if(isset($_GET['status']) && $_GET['status'] == 'delete') {
			$updated = $managePlugins->deletePlugin($_GET['plugin']);
			header("Location: ".get_smoothLink('index.php?tab1=plugins&plugin='.$_GET['plugin'].'&status=deleted'));
		}
		
		if(isset($_GET['status']) && $_GET['status'] == 'activated'){
		$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['plugin_activated'], $_GET['plugin']));	
		}
		elseif(isset($_GET['status']) && $_GET['status'] == 'deactivated'){
		$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['plugin_deactivated'], $_GET['plugin']));
		}
		elseif(isset($_GET['status']) && $_GET['status'] == 'deleted'){
		$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['plugin_deleted'], $_GET['plugin']));
		}
		elseif(isset($_GET['status']) && $_GET['status'] == 'installed'){
		$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['new_plugin_installed'], $_GET['plugin']));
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
			$skin = new skin('plugins/settings'); $page = '';
			$managePlugins = new managePlugins();
			$managePlugins->db = $db;		
			$plugin = $managePlugins->getPlugin($_GET['plugin']);
			$page_title  = $plugin['name'].' - '.$LNG['plugin_settings']; 
			$TMPL['page_heading']  = $plugin['name'];
			$page_sub_title  = '';
			if(file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin['slug'].'/settings.php')){
				require_once($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin['slug'].'/settings.php');
				$TMPL['plugin_settings'] .= call_user_func('settings');
			}
			
			if(!empty($_POST)) {
				$updated = call_user_func('settings_save', $_POST);
				// If the plugin has successfully saved an action
				if($updated == 1) {
					header("Location: ".get_smoothLink('index.php?tab1=plugin&plugin='.$plugin['slug'].'&mode=settings&m=s'));
				} else {
					header("Location: ".get_smoothLink('index.php?tab1=plugin&plugin='.$plugin['slug'].'&mode=settings&m=i'));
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