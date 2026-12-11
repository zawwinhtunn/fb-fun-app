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
		$TMPL['add_page_url'] = get_smoothLink('index.php?tab1=pages&tab2=add');
			
		$page_title  = $LNG['manage_pages']; 
		$page_sub_title  = '';
			
		$managePages = new managePages();
		$managePages->db = $db;
		$managePages->url = $settings['site_url'];
		$managePages->admin_url = $DATA['admin_url'];
		$managePages->per_page = 20;
				
		$skin = new skin('pages/manage'); $page = '';
				
		$pages = $managePages->getPages(0);
		$TMPL['pages'] = $pages[0];
		$TMPL['pages_more'] = $pages[1];
				
		if(isset($_GET['delete']) && $_GET['delete'] != '') {
			$st = $managePages->deletePage($_GET['id']);
			if($st == 1){
				header("Location: ".get_smoothLink('index.php?tab1=pages&m=d&id='.$_GET['delete']));
			}
			else{
				header("Location: ".get_smoothLink('index.php?tab1=pages'));
			}
		}
		
		if(isset($_GET['status']) && $_GET['status'] == 'enable'){
				$m = $managePages->actionPage($_GET['id'], 1);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=pages&m=es&id='.$_GET['id']));
				}
			}
			if(isset($_GET['status']) && $_GET['status'] == 'disable'){
				$m = $managePages->actionPage($_GET['id'], 0);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=pages&m=ed&id='.$_GET['id']));
				}
			}
				
		if(isset($_GET['m']) && $_GET['m'] == 'un') {
			$TMPL['message'] = notificationBox('alert-error', $LNG['page_not_exist']);
		} elseif(isset($_GET['m']) && $_GET['m'] == 's') {
			$TMPL['message'] = notificationBox('alert-success', $LNG['page_added']);
		} elseif(isset($_GET['m']) && $_GET['m'] == 'd') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['page_deleted'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'es') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['page_published'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'ed') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['page_drafted'], $_GET['id']));	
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
			
		$page_title  = $LNG['add_pages'];
		$TMPL['page_heading']  = $LNG['add_new_page'];
		$page_sub_title  = ' ';
		
		$managePages = new managePages();
		$managePages->db = $db;
		$managePages->url = $settings['site_url'];
		$managePages->admin_url = $DATA['admin_url'];
			
		$skin = new skin('pages/add'); $page = '';
	    if(isset($_POST['add_page'])){
			
			$addPage = new addPage();
			$addPage->db       = $db;
			$addPage->name     = $_POST['name'];
			$addPage->content  = $_POST['content'];
			$addPage->status   = $_POST['status'];
			$message = $addPage->process();
			if($message == 1){
				header('Location: '.get_smoothLink('index.php?tab1=pages&m=s'));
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
	$TMPL['admin_url'] = $DATA['admin_url'];
	}
	elseif(isset($_GET['mode']) && $_GET['mode'] == 'edit'){
	
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['edit_page'];
		$TMPL['page_heading']  = $LNG['edit_page'];
		$page_sub_title  = ' ';
		
		$managePages = new managePages();
		$managePages->db = $db;
		$managePages->url = $settings['site_url'];
		$managePages->admin_url = $DATA['admin_url'];
		
		$skin = new skin('pages/edit'); $page = '';
		$getPage = $managePages->getPage($_GET['id']);
			if(!$getPage) {
				header("Location: ".get_smoothLink("index.php?tab1=pages&m=un"));
			}
				
			$TMPL['currentName']     = $getPage['name'];
			$TMPL['currentContent']   = $getPage['content'];
			if($getPage['status'] == 1){
				$TMPL['pstatus'] = ' checked="checked"';
			}elseif($getPage['status'] == 0){
				$TMPL['dstatus'] = ' checked="checked"';
			}
			
				if(isset($_POST['edit_page'])){
				
					$editPage = new editPage();
					$editPage->db       = $db;
					$editPage->name     = $_POST['name'];
					$editPage->content  = $_POST['content'];
					$editPage->status   = $_POST['status'];
					$editPage->id       = $_GET['id'];
					$message = $editPage->process();
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=pages&mode=edit&id='.$_GET['id'].'&m=s'));
					}
					else{
						$TMPL['message'] = $message;
					}
					
					}
					
				if($_GET['m'] == 'un') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['page_not_exist']);
				}elseif($_GET['m'] == 'ue') {
					$TMPL['message'] = notificationBox('alert-warning', $LNG['page_exist']);
				}elseif($_GET['m'] == 'es') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['page_name_enter']);
				}elseif($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['page_updated'], $_GET['id']));
				}
					
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
	        $TMPL['admin_url'] = $DATA['admin_url'];
	}		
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