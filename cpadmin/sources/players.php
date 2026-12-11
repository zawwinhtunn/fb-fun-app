<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['manage_app_players'];
		$page_sub_title  = '';
			
		$managePlayers = new managePlayers();
		$managePlayers->db = $db;
		$managePlayers->url = $settings['site_url'];
		$managePlayers->admin_url = $DATA['admin_url'];
		$managePlayers->per_page = 20;
				
		$skin = new skin('users/manage_players'); $page = '';
		$players = $managePlayers->getPlayers(0);		
		$TMPL['app_players']      = $players[0];
		$TMPL['app_players_more'] = $players[1];
				
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
	    $TMPL['admin_url'] = $DATA['admin_url'];
	
	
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