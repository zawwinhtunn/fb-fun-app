<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedIn, $settings, $plugins;
	
	
	if(isset($_GET['slug']) && empty($_GET['slug']) || !isset($_GET['slug'])) {
		header("Location: ".$DATA['url']."/");
	} 
	
	$app = new manageApps();
	$app->db = $db;
	$app->url = $DATA['url'];
	$app->per_page = $settings['home_perpage'];
	$app->id = $_GET['slug'];
	
	$related_apps  = $app->related_apps($_GET['slug'],3);
	if(isset($_GET['preview']) && $_GET['preview'] == 1){
		if(isset($_GET['slug']) && !$app->getPreviewApp($_GET['slug'])) {
			header("Location: ".$DATA['url']."/");
		}
		$appData = $app->getPreviewApp($_GET['slug']);
	}
	else{
		if(isset($_GET['slug']) && !$app->getApp($_GET['slug'])) {
			header("Location: ".$DATA['url']."/");
		}
		$appData = $app->getApp($_GET['slug']);
	}
	$TMPL['app_title'] 	 = $appData['name'];
	$TMPL['app_image'] 	 = $appData['image'];
	$TMPL['app_caption'] = $appData['caption'];
	$TMPL['fb_page_url'] = $settings['fbpageurl'];
	$TMPL['app_id']      = $appData['id'];
	$TMPL['appurl']      = $appData['url'];
	$TMPL['app_slug']    = $appData['slug'];
	$TMPL['site_title']  = $settings['title'];
	$TMPL['app_plays']   = get_TotalApp_Players($appData['id']);
	$TMPL_old = $TMPL; $TMPL = array();
	$TMPL['url'] = $settings['site_url']; 
		$plugin_AppData = 0;
		$page = '';
		if(is_array($plugins) || is_object($plugins)){
			 foreach($plugins as $plugin){
				if(has_plugin($plugin['slug'])){
					$skinurl = plugin($plugin['slug'], '', 0, 13, '');
					if(!empty($skinurl)){
						$plugin_AppData = 1;	
						include_once($skinurl);
					}
				}
			}
		}
	
	if(isset($_GET['ref']) && $_GET['ref'] != ''){
		update_ref($ref,$appData['id']);	
	}
	$app->updateAppView($appData);
	$TMPL['app_title'] 	 = $appData['name'];
	$TMPL['app_image'] 	 = $appData['image'];
	$TMPL['app_caption'] = $appData['caption'];
	$TMPL['fb_page_url'] = $settings['fbpageurl'];
	$TMPL['app_id']      = $appData['id'];
	$TMPL['appurl']      = $appData['url'];
	$TMPL['app_slug']    = $appData['slug'];
	$TMPL['site_title']  = $settings['title'];
	$TMPL['app_plays']   = get_TotalApp_Players($appData['id']);
	$title = $appData['name'].' - '.$settings['title'];
	$TMPL['currentSessionUserFBID'] = $SESSION['pfa_user_fb_id'];
	$TMPL['ad1'] = get_adBanner(1);
	$TMPL['ad2'] = get_adBanner(2);
	$TMPL['ad3'] = get_adBanner(3);
	$TMPL['ad4'] = get_adBanner(4);
	$TMPL['ad5'] = get_adBanner(5);
	$TMPL['theme_url'] = $DATA['theme_path'].'/'.$settings['theme'];
	$TMPL['fb_comments'] = fb_comments($appData['url']);
	$TMPL['related_apps']  = $related_apps;
		if(!empty($skinurl)){
			$skin = new skin($file); 
			$page = $skin->makeOut();
		} 
		else{
				$skin = new skin('app/content'); 
				$page = $skin->make();
		}	
	if(is_array($plugins) || is_object($plugins)){
			 foreach($plugins as $plugin){
				if(has_plugin($plugin['slug'])){
					$skinurl = plugin($plugin['slug'], '', 0, 14, '');
					if(!empty($skinurl)){
						$plugin_AppData = 1;	
						include_once($skinurl);
					}
				}
			}
	}
			
	$sidebar = '';
	$TMPL['sidebar_class'] = 'sidebar-main';
	$TMPL['sidebar_title'] = $LNG['recommeneded_apps'];
	$TMPL['ad6'] = get_adBanner(6);
	$TMPL['ad7'] = get_adBanner(7);
	
	$manageApps = new manageApps();
	$manageApps->db = $db;
	$manageApps->per_page = $settings['home_perpage'];
	$TMPL['sidebar_apps'] = $manageApps->sidebarApps(5);
	if(!empty($skinurl)){
		$skin = new skin($file); 
		$sidebar = $skin->makeOut();
	} 
	else{
		$skin = new skin('shared/sidebar'); 
		$sidebar = $skin->make();
	}
	$TMPL = $TMPL_old; unset($TMPL_old);
	
	$TMPL['ad8'] = get_adBanner(8);
	$TMPL['ad9'] = get_adBanner(9);
	$TMPL['sidebar'] = $sidebar;
	$TMPL['inner_content'] = $page;	
	$TMPL['url'] = $settings['site_url'];
	$TMPL['title'] = $title;
	$skin = new skin('content');
	return $skin->make();
}
?>