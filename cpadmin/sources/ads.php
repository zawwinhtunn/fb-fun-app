<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		if(isset($_GET['tab1']) && $_GET['tab2'] == '' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['add_ad_url'] = get_smoothLink('index.php?tab1=ads&tab2=add');
			
		$page_title  = $LNG['manage_advertisement']; 
		$page_sub_title  = '';
			
		$manageAds = new manageAds();
		$manageAds->db = $db;
		$manageAds->url = $settings['site_url'];
		$manageAds->per_page = 20;
		$manageAds->admin_url = $DATA['admin_url'];
				
		$skin = new skin('ads/manage'); $page = '';
				
		$ads = $manageAds->getAds(0);
		$TMPL['ads'] = $ads[0];
		$TMPL['ads_more'] = $ads[1];
				
		if(isset($_GET['status']) && $_GET['status'] == 'delete') {
			$manageAds->deleteAds($_GET['id']);
			header("Location: ".get_smoothLink("index.php?tab1=ads&status=deleted&id=".$_GET['id']));
		}
		if(isset($_GET['status']) && $_GET['status'] == 'disable') {
			$m = $manageAds->actionAd($_GET['id'], 0);
			header("Location: ".get_smoothLink("index.php?tab1=ads&m=df&id=".$_GET['id']));
		}
		elseif(isset($_GET['status']) && $_GET['status'] == 'enable') {
			$m = $manageAds->actionAd($_GET['id'], 1);
			header("Location: ".get_smoothLink("index.php?tab1=ads&m=p&id=".$_GET['id']));
		}
				
		if($_GET['m'] == 'un') {
				$TMPL['message'] = notificationBox('alert-danger', $LNG['ad_not_exist']);
			}  elseif($_GET['m'] == 'us') {
				$TMPL['message'] = notificationBox('alert-success', $LNG['ads_updated']);
			} elseif($_GET['m'] == 's') {
				$TMPL['message'] = notificationBox('alert-success', $LNG['new_ad_added']);
			} elseif($_GET['m'] == 'd') {
				$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['ad_deleted'], $_GET['id']));
			} elseif($_GET['m'] == 'p') {
				$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['ad_published'], $_GET['id']));
			}elseif($_GET['m'] == 'df') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['ad_drafted'], $_GET['id']));
			}
			
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
	}
	elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'add' && $_GET['mode'] == ''){
	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['add_ad'];
		$TMPL['page_heading']  = $LNG['add_new_ad'];
		$page_sub_title  = ' ';
		$manageAds = new manageAds();
		$manageAds->db = $db;
		$manageAds->url = $settings['site_url'];
		$manageAds->per_page = $settings['perpage'];
		$manageAds->admin_url = $DATA['admin_url'];
		$ads = $manageAds->getPositions();
		
		foreach($ads as $ad){
			if($ad['position'] == 1){
				$TMPL['currentPosition1'] = ' disabled="disabled"';
			}
			if($ad['position'] == 2){
				$TMPL['currentPosition2'] = ' disabled="disabled"';
			}
			if($ad['position'] == 3){
				$TMPL['currentPosition3'] = ' disabled="disabled"';
			}
			if($ad['position'] == 4){
				$TMPL['currentPosition4'] = ' disabled="disabled"';
			}
			if($ad['position'] == 5){
				$TMPL['currentPosition5'] = ' disabled="disabled"';
			}
			if($ad['position'] == 6){
				$TMPL['currentPosition6'] = ' disabled="disabled"';
			}
			if($ad['position'] == 7){
				$TMPL['currentPosition7'] = ' disabled="disabled"';
			}
			if($ad['position'] == 8){
				$TMPL['currentPosition8'] = ' disabled="disabled"';
			}
			if($ad['position'] == 9){
				$TMPL['currentPosition9'] = ' disabled="disabled"';
			}
		}	
		$skin = new skin('ads/add'); $page = '';
	    if(isset($_POST['add_ad'])){
			
			$addAds           = new addAd();
			$addAds->db       = $db;
			$addAds->position = $_POST['ad_position'];
			$addAds->status   = $_POST['status'];
			$addAds->code     = $_POST['ad_code'];
			
			
			$message = $addAds->process();
			if($message == 1){
				header('Location: '.get_smoothLink('index.php?tab1=ads&m=s'));
			}
			else{
				$TMPL['message'] = $message;
			}
		}
		
	$page .= $skin->make();
	$TMPL = $TMPL_old; 
	unset($TMPL_old);
	$TMPL['inner_content'] = $page;	
	$TMPL['page_title'] = $page_title;	
	$TMPL['page_sub_title'] = $page_sub_title;	
	$TMPL['admin_url'] = $DATA['admin_url'];
	}
	elseif(isset($_GET['mode']) && $_GET['mode'] == 'edit'){
	$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['edit_ad'];
		$TMPL['page_heading']  = $LNG['edit_ad'];
		$page_sub_title  = ' ';
		
		$manageAds = new manageAds();
		$manageAds->db = $db;
		$manageAds->url = $settings['site_url'];
		$manageAds->per_page = $settings['perpage'];
		$manageAds->admin_url = $DATA['admin_url'];
		
		$skin = new skin('ads/edit'); $page = '';
		$getAd = $manageAds->getAd($_GET['id']);
			if(!$getAd) {
				header("Location: ".get_smoothLink("index.php?tab1=ads&m=un"));
			}
				
		$TMPL['currentCode']      = $getAd['code'];
		
			if($getAd['status'] == 1){
				$TMPL['pstatus'] = ' checked="checked"';
			}elseif($getAd['status'] == 0){
				$TMPL['dstatus'] = ' checked="checked"';
			}
			if($getAd['position'] == 1){
				$TMPL['currentPosition1'] = ' selected="selected"';
			}elseif($getAd['position'] == 2){
				$TMPL['currentPosition2'] = ' selected="selected"';
			}elseif($getAd['position'] == 3){
				$TMPL['currentPosition3'] = ' selected="selected"';
			}elseif($getAd['position'] == 4){
				$TMPL['currentPosition4'] = ' selected="selected"';
			}elseif($getAd['position'] == 5){
				$TMPL['currentPosition5'] = ' selected="selected"';
			}elseif($getAd['position'] == 6){
				$TMPL['currentPosition6'] = ' selected="selected"';
			}elseif($getAd['position'] == 7){
				$TMPL['currentPosition7'] = ' selected="selected"';
			}elseif($getAd['position'] == 8){
				$TMPL['currentPosition8'] = ' selected="selected"';
			}elseif($getAd['position'] == 9){
				$TMPL['currentPosition9'] = ' selected="selected"';
			}
				if(isset($_POST['edit_ad'])){
					
					$editAd = new editAd();
					$editAd->db        = $db;
					$editAd->id        = $_GET['id'];
					$editAd->position  = $_POST['ad_position'];
					$editAd->code      = $_POST['ad_code'];
					$editAd->status    = $_POST['status'];
					
					$message = $editAd->process();
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=ads&mode=edit&id='.$_GET['id'].'&m=s'));
					}
					else{
						$TMPL['message'] = $message;
					}
					
					}
					
				if($_GET['m'] == 'un') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['ad_not_exist']);
				}elseif($_GET['m'] == 'ue') {
					$TMPL['message'] = notificationBox('alert-warning', $LNG['ad_exist']);
				}elseif($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['ad_updated'], $_GET['id']));
				}
					
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;	
	        $TMPL['admin_url'] = $DATA['admin_url'];
	}
	}
	else{
		$page_title = $LNG['restricted_area'];
		$TMPL['inner_content'] = notificationBox('alert-warning', $LNG['no_permission']);
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
	    $TMPL['admin_url'] = $DATA['admin_url'];
	  }
	
	$TMPL['page_title']               = $page_title;
	$TMPL['page_sub_title']           = $page_sub_title;
	$TMPL['url']                      = $settings['site_url'];
	$TMPL['admin_url']                = $DATA['admin_url'];
	$TMPL['title'] = $page_title.' - '.$settings['title'];
	$skin = new skin('content');
	return $skin->make();
		
	}
	else{
		header("Location: ".$settings['site_url']."/".$DATA['admin_url']."/");
	}
}
?>