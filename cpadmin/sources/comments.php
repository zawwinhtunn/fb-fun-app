<?
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin']) ) {	
		$verify = $loggedInAdmin->verify();
		
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['manage_comments'];
		$page_sub_title  = '';
				
		$skin = new skin('comments/soon'); $page = '';
				
		$TMPL['comments'] = $LNG['coming_soon_comments'];
		
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
	    $TMPL['admin_url'] = $DATA['admin_url'];
	
		
			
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
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['title'] = $LNG['manage_comments'].' - '.$settings['title'];
		$skin = new skin('content');
		return $skin->make();
	}
	else{
		header("Location: ".$settings['site_url']."/".$DATA['admin_url']."/");
	}
}
?>