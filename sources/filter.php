<?php 
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedIn, $settings, $plugins;
	
	
	if(isset($_GET['type']) && empty($_GET['type']) || !isset($_GET['type'])) {
		header("Location: ".$DATA['url']."/");
	}
	 
	
	$app = new manageApps();
	$app->db = $db;
	$app->url = $DATA['url'];
	$app->per_page = $settings['perpage'];

	

	$TMPL_old = $TMPL; $TMPL = array();
	$TMPL['url'] = $settings['site_url']; 
			
	$skin = new skin('home/filter'); 
	$page = '';
	$TMPL['url'] = $DATA['url'];
	
	if($_GET['type'] == 'popular-apps'){
		$type = 'popular';
		$name = 'Popular Apps';
		$apps = $app->getMostPlayedApps(0);
		$TMPL['apps'] = $apps[0];
		$TMPL['more_btn'] = $apps[1];
	}
	elseif($_GET['type'] == 'random-apps'){
		$type = 'random';
		$name = 'Random Apps';
		$apps = $app->getRandomApps(0);
		$TMPL['apps'] = $apps[0];
	}
	
	$TMPL['name'] = $name;
	$TMPL['type'] = $type;
	$title = $name.' - '.$settings['title'];
	$TMPL['currentSessionUserFBID'] = $SESSION['pfa_user_fb_id'];
	$TMPL['ad8'] = get_adBanner(8);
	$TMPL['ad9'] = get_adBanner(9);
	
	$page = $skin->make();
	
	$TMPL = $TMPL_old; unset($TMPL_old);

	$TMPL['inner_content'] = $page;	
	$TMPL['url'] = $settings['site_url'];
	$TMPL['title'] = $title;
	$skin = new skin('content-full');
	return $skin->make();
}
?>