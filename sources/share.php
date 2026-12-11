<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedIn, $settings, $plugins; 
	
	if((isset($_GET['slug']) && empty($_GET['slug'])) || (isset($_GET['id']) && empty($_GET['id']))) {
		header("Location: ".$DATA['url']."/");
	}
	 
	$app = new manageApps();
	$app->db = $db;
	$app->url = $DATA['url'];
	$app->id = $_GET['slug'];
	
	$related_apps  = $app->related_apps($_GET['id'],3);
	
	if(isset($_GET['id']) && !$app->getResult($_GET['id'])) {
		header("Location: ".get_smoothLink('index.php?tab1=app&slug='.$_GET['slug']));
	}

	$TMPL_old = $TMPL; $TMPL = array();
	$TMPL['url'] = $settings['site_url']; 
	$appSkin = '';
	$page = '';
			
	$TMPL['url'] = $DATA['url'];
	$resultData = $app->getResult($_GET['id']);
	$appData    = $app->getApp($_GET['slug']);
	if($resultData['share'] == 1){
		header("Location: ".$appData['url']);
	}
	$TMPL['user_name'] 	 = $resultData['name'];
	$TMPL['app_image'] 	 = $appData['image'];
	$TMPL['app_share']   = $resultData['share'];
	$TMPL['result_id']   = $resultData['rid'];
	$TMPL['fb_page_url'] = $settings['fbpageurl'];
	$TMPL['app_id']      = $appData['id'];
	$TMPL['app_title']   = $appData['name'];
	$TMPL['caption']     = $appData['caption'];
	$TMPL['app_url']     = $appData['url'];
	$TMPL['app_plays']   = get_TotalApp_Players($appData['id']);
	$TMPL['result_url']  = get_smoothLink('index.php?tab1=share&slug='.$_GET['slug'].'&id='.$_GET['id']);
	$TMPL['app_slug']    = $appData['slug'];
	if(!empty($appData['caption2'])){
		$TMPL['app_caption'] = $appData['caption2'];
	}
	else{
		$TMPL['app_caption'] = $appData['caption'];
	}
	$TMPL['site_title']  = $settings['title'];
	$title = $appData['name'].' - '.$settings['title'];
	$TMPL['currentSessionUserFBID'] = $SESSION['pfa_user_fb_id'];
	$TMPL['ad1'] = get_adBanner(1);
	$TMPL['ad2'] = get_adBanner(2);
	$TMPL['ad3'] = get_adBanner(3);
	$TMPL['ad4'] = get_adBanner(4);
	$TMPL['ad5'] = get_adBanner(5);
	$TMPL['fb_comments'] = fb_comments($appData['url']);
	$TMPL['related_apps']  = $related_apps;
	$skin = new skin('app/share'); 
	$page .= $skin->make();
	$sidebar = '';
	$TMPL['sidebar_class'] = 'sidebar-main';
	$TMPL['sidebar_title'] = $LNG['recommeneded_apps'];
	$TMPL['ad6'] = get_adBanner(6);
	$TMPL['ad7'] = get_adBanner(7);
	
	$manageApps = new manageApps();
	$manageApps->db = $db;
	$manageApps->per_page = $settings['home_perpage'];
	$TMPL['sidebar_apps'] = $manageApps->sidebarApps(5);
	$skin = new skin('shared/sidebar'); 
	$appSkin = $skin->make();
	$sidebar = $appSkin;
	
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