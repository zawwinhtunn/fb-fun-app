<?php
function PageMain() { 
	global $TMPL, $LNG, $DATA, $db, $loggedIn, $settings, $plugins;
	
	
	if(isset($_GET['slug']) && empty($_GET['slug'])) {
		header("Location: ".$settings['site_url']);
	}
	
	$managePages = new managePages();
	$managePages->db = $db;
	$managePages->getPage($_GET['slug']);
	
	if(isset($_GET['slug']) && !$managePages->getPage($_GET['slug'])) {
		header("Location: ".$settings['site_url']);
	}

	$TMPL_old = $TMPL; $TMPL = array();
	$TMPL['url'] = $settings['site_url']; 
			
	$skin = new skin('page/content'); 
	$page = '';
	$TMPL['url'] = $DATA['url'];
	$pageData = $managePages->getPage($_GET['slug']);
	
	$managePages->updatePageView($pageData);
	$TMPL['name'] 	     = $pageData['name'];
	$TMPL['content']     = $pageData['content'];
	
	$title = $pageData['name'].' - '.$settings['title'];
	
	$page = $skin->make();
	
	$TMPL = $TMPL_old; unset($TMPL_old);

	$TMPL['inner_content'] = $page;	
	$TMPL['url'] = $settings['site_url'];
	$TMPL['title'] = $title;
	$skin = new skin('content-full');
	return $skin->make();
}
?>