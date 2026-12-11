<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings, $version;
	 
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
	
	$verify = $loggedInAdmin->verify();
		
	$TMPL_old = $TMPL; $TMPL = array();
	$TMPL['url'] = $settings['site_url']; 
	
	$TMPL['activity_feed']   = getActivityFeed();
	
	$TMPL['users_url']     = get_smoothLink('index.php?tab1=users');
	$TMPL['apps_url']      = get_smoothLink('index.php?tab1=apps');
	$TMPL['players_url']   = get_smoothLink('index.php?tab1=players');
	$TMPL['stats_url']     = get_smoothLink('index.php?tab1=stats');
	$TMPL['comments_url']  = get_smoothLink('index.php?tab1=comments');
	
        $feedURL       = 'http://phpfunapps.com/category/news/feed/';

	$feedlist      = new rss($feedURL);

	$TMPL['feed']  = $feedlist->display(5);
	
	if(empty($settings['fbappid']) && empty($settings['fbappsecret'])){
	$TMPL['messages']       .= notificationBox('alert-danger', $LNG['update_fb_settings']);
	}
	if(check_install_file_exist()){
	$TMPL['messages']       .= notificationBox('alert-danger', check_install_file_exist());
	}
	
	$TMPL['url'] = $settings['site_url'];
	$TMPL['theme_url'] = $DATA['theme_url'];
	
	$skin = new skin('dashboard/content'); 
	$page = '';
	$page .= $skin->make();
	$TMPL = $TMPL_old; 
	unset($TMPL_old);
	$TMPL['page_title']      = $LNG['dashboard'];
	$TMPL['page_sub_title']  = '';
	$TMPL['inner_content'] 	 = $page;	

	$manageUpdations = new manageUpdations();
	$manageUpdations->version = $version;
	$serverMessages = $manageUpdations->serverMessages();
	$TMPL['serverMessages'] 	 = $serverMessages;	
	$manageUpdations = new manageUpdations();
	$manageUpdations->version = $version;
	$updation = $manageUpdations->verifyUpdation();
	$messages = $manageUpdations->getMessages();
	$TMPL['updation']        = $updation;
	$TMPL['messages']        = $messages;
	
	$TMPL['url'] = $settings['site_url'];
	$TMPL['theme_url'] = $DATA['theme_url'];
	$TMPL['title'] = $LNG['admin_dashboard'].' - '.$settings['title'];
	$skin = new skin('content');
	return $skin->make();
	}
	else{
		header("Location: ".$settings['site_url']."/".$DATA['admin_url']."/");
	}
}
?>