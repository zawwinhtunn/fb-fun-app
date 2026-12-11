<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['statistics']; 
		$page_sub_title  = '';
			
		$manageStatistics = new manageStatistics();
		$manageStatistics->db = $db;
		$manageStatistics->url = $settings['site_url'];
		$manageStatistics->admin_url = $DATA['admin_url'];
				
		$skin = new skin('stats/manage'); $page = '';
		$monthly_return_stats = array();
		$monthly_total_share = array();
		$monthly_new_stats = array();
		$monthly_total_players = array();
		$monthly_total_users = array();
		$monthly_total_apps = array();
		$daily_return_stats = array();
		$daily_total_share = array();
		$daily_new_stats = array();
		$daily_total_players = array();
		$daily_total_users = array();
		$daily_total_apps = array();
		$months = array('01','02','03','04','05','06','07','08','09','10','11','12');
		$days = array('0','1','2','3','4','5','6');
		
		foreach ($months as $value) {
		$monthly_return_stats[] = GetMonthlyRStatics($value);
		}
		$TMPL['monthly_return_stats'] = implode(', ', $monthly_return_stats);
	
		foreach ($months as $value) {
		$monthly_new_stats[] = GetMonthlyNStatics($value);
		}
		$TMPL['monthly_new_stats'] = implode(', ', $monthly_new_stats);
	
		foreach ($months as $value) {
		$monthly_total_share[] = GetMonthlyShare($value);
		}
		$TMPL['monthly_total_share'] = implode(', ', $monthly_total_share);
	
		foreach ($months as $value) {
		$monthly_total_users[] = GetMonthlyUsers($value);
		}
		$TMPL['monthly_total_users'] = implode(', ', $monthly_total_users);
	
		foreach ($months as $value) {
		$monthly_total_players[] = GetMonthlyPlayers($value);
		}
		$TMPL['monthly_total_players'] = implode(', ', $monthly_total_players);
	
		foreach ($months as $value) {
		$monthly_total_apps[] = GetMonthlyApps($value);
		}
		$TMPL['monthly_total_apps'] = implode(', ', $monthly_total_apps);
		
		foreach ($days as $value) {
		$daily_return_stats[] = GetDailyRStatics($value);
		}
		$TMPL['daily_return_stats'] = implode(', ', $daily_return_stats);
	
		foreach ($days as $value) {
		$daily_new_stats[] = GetDailyNStatics($value);
		}
		$TMPL['daily_new_stats'] = implode(', ', $daily_new_stats);
	
		foreach ($days as $value) {
		$daily_total_share[] = GetDailyShare($value);
		}
		$TMPL['daily_total_share'] = implode(', ', $daily_total_share);
	
		foreach ($days as $value) {
		$daily_total_users[] = GetDailyUsers($value);
		}
		$TMPL['daily_total_users'] = implode(', ', $daily_total_users);
	
		foreach ($days as $value) {
		$daily_total_players[] = GetDailyPlayers($value);
		}
		$TMPL['daily_total_players'] = implode(', ', $daily_total_players);
	
		foreach ($days as $value) {
		$daily_total_apps[] = GetDailyApps($value);
		}
		$TMPL['daily_total_apps'] = implode(', ', $daily_total_apps);
				
		$TMPL['visitor_countries'] = getCountriesStats();
		$TMPL['social_visitor'] = getSocialStats();
			
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
	
	
		$TMPL['url'] = $settings['site_url'];
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['title'] = $LNG['statistics'].' - '.$settings['title'];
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