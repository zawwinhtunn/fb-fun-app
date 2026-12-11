<?php 
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedIn, $settings, $plugins, $apps;
	
	$TMPL_old = $TMPL; $TMPL = array();
	
	
	
	$manageApps = new manageApps();
	$manageApps->db = $db;
	$manageApps->per_page = $settings['perpage'];
	
	if($settings['theme'] == 'Royal' || $settings['theme'] == 'PimWily'){
	$skin = new skin('home/slider'); 
	$slider = '';
	$TMPL['slider_title'] = 'New Apps';
	$TMPL['slider_apps'] = $manageApps->getSliderApps(5);
	$slider = $skin->make();
	}
	
	$skin = new skin('home/content'); 
	$page = '';
	
	
	$TMPL['url'] = $settings['site_url'];
	$TMPL['title'] = $LNG['welcome'].' - '.$settings['title'];
	$apps = $manageApps->getApps(0);
	$TMPL['apps'] = $apps[0];
	$TMPL['more_btn'] = $apps[1];
	$TMPL['home_title'] = $LNG['latest_apps'];
	$TMPL['slider'] = $slider;
	$page = $skin->make();
	
	
	if($settings['theme'] !== 'Meow' && $settings['theme'] !== 'Royal' && $settings['theme'] !== 'PimWily'){
	$skin = new skin('shared/sidebar'); 
	$sidebar = '';
	$TMPL['sidebar_class'] = 'sidebar-main';
	$TMPL['sidebar_title'] = $LNG['recommeneded_apps'];
	$TMPL['ad6'] = get_adBanner(6);
	$TMPL['ad7'] = get_adBanner(7);
	$TMPL['sidebar_apps'] = $manageApps->sidebarApps(5);
	$sidebar = $skin->make();
	}
	$TMPL = $TMPL_old; unset($TMPL_old);
	$TMPL['ad8'] = get_adBanner(8);
	$TMPL['ad9'] = get_adBanner(9);
	$TMPL['sidebar'] = $sidebar;
	$TMPL['inner_content'] = $page;	
	$TMPL['url'] = $settings['site_url'];
	$TMPL['title'] = $LNG['welcome'].' - '.$settings['title'];
	if($settings['theme'] !== 'Meow' && $settings['theme'] !== 'Royal' && $settings['theme'] !== 'PimWily'){
	$skin = new skin('content');
	}
	else{
	$skin = new skin('content-full');
	}
	return $skin->make();
}
?>