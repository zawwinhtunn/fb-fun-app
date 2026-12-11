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
		$TMPL['add_language_url'] = get_smoothLink('index.php?tab1=languages&tab2=add');
			
		$page_title  = $LNG['manage_languages']; 
		$page_sub_title  = '';
			
		$manageLanguages = new manageLanguages();
		$manageLanguages->db = $db;
		$manageLanguages->url = $settings['site_url'];
		$manageLanguages->admin_url = $DATA['admin_url'];
		$manageLanguages->per_page = 20;
				
		$skin = new skin('languages/manage'); $page = '';
				
		$languages = $manageLanguages->getLanguages(0);
		$TMPL['languages'] = $languages[0];
		$TMPL['languages_more'] = $languages[1];
				
		if(isset($_GET['delete']) && !empty($_GET['delete'])) {
			$st = $manageLanguages->deleteLanguage($_GET['delete']);
			if($st == 1){
				header("Location: ".get_smoothLink('index.php?tab1=languages&m=d&id='.$_GET['delete']));
			}
			else{
				header("Location: ".get_smoothLink('index.php?tab1=languages'));
			}
		}
		
		if(isset($_GET['status']) && $_GET['status'] == 'enable'){
				$m = $manageLanguages->actionLang($_GET['id'], 1);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=languages&m=p&id='.$_GET['id']));
				}
				else{
					header("Location: ".get_smoothLink('index.php?tab1=languages&m=pn&id='.$_GET['id']));
				}
			}
			if(isset($_GET['status']) && $_GET['status'] == 'disable'){
				$m = $manageLanguages->actionLang($_GET['id'], 0);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=languages&m=df&id='.$_GET['id']));
				}
				else{
					header("Location: ".get_smoothLink('index.php?tab1=languages&m=dfn&id='.$_GET['id']));
				}
			}
				
		if(isset($_GET['m']) && $_GET['m'] == 'un') {
			$TMPL['message'] = notificationBox('alert-error', $LNG['language_not_exist']);
		} elseif(isset($_GET['m']) && $_GET['m'] == 's') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['language_added'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'd') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['language_deleted'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'p') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['language_published'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'pn') {
			$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['language_not_published'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'df') {
			$TMPL['message'] = notificationBox('alert-warning', sprintf($LNG['language_drafted'], $_GET['id']));
		} elseif(isset($_GET['m']) && $_GET['m'] == 'dfn') {
			$TMPL['message'] = notificationBox('alert-warning', sprintf($LNG['language_not_draft'], $_GET['id']));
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
			
		$page_title  = $LNG['add_languages'];
		$TMPL['page_heading']  = $LNG['add_new_language'];
		$page_sub_title  = ' ';
		
		$manageLanguages = new manageLanguages();
		$manageLanguages->db = $db;
		$manageLanguages->url = $settings['site_url'];
		$manageLanguages->admin_url = $DATA['admin_url'];
		
		$TMPL['langfiles'] = $manageLanguages->getFiles(0);
			
		$skin = new skin('languages/add'); $page = '';
	    if(isset($_POST['add_lang'])){
			
			$addLang = new addLang();
			$addLang->db       = $db;
			$addLang->name     = $_POST['name'];
			$addLang->file     = $_POST['lang_file'];
			$addLang->status   = $_POST['status'];
			$message = $addLang->process();
			if($message == 1){
				header('Location: '.get_smoothLink('index.php?tab1=languages&m=s'));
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
			
		$page_title  = $LNG['edit_language'];
		$TMPL['page_heading']  = $LNG['edit_language'];
		$page_sub_title  = ' ';
		
		$manageLanguages = new manageLanguages();
		$manageLanguages->db = $db;
		$manageLanguages->url = $settings['site_url'];
		$manageLanguages->admin_url = $DATA['admin_url'];
		
		$skin = new skin('languages/edit'); $page = '';
		$getLang = $manageLanguages->getLang($_GET['id']);
			if(!$getLang) {
				header("Location: ".get_smoothLink("index.php?tab1=languages&m=un"));
			}
				
			$TMPL['currentTitle']     = $getLang['name'];
			$TMPL['currentFiles']     = $manageLanguages->getFiles($getLang['path']);
			if($getLang['status'] == 1){
				$TMPL['pstatus'] = ' checked="checked"';
			}elseif($getLang['status'] == 0){
				$TMPL['dstatus'] = ' checked="checked"';
			}
			
				if(isset($_POST['edit_lang'])){
				
					$editLang = new editLang();
					$editLang->db       = $db;
					$editLang->name     = $_POST['name'];
					$editLang->file     = $_POST['lang_file'];
					$editLang->status    = $_POST['status'];
					$editLang->id       = $_GET['id'];
					$message = $editLang->process();
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=languages&mode=edit&id='.$_GET['id'].'&m=s'));
					}
					else{
						$TMPL['message'] = $message;
					}
					
					}
					
				if($_GET['m'] == 'un') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['language_not_exist']);
				}elseif($_GET['m'] == 'ue') {
					$TMPL['message'] = notificationBox('alert-warning', $LNG['language_exist']);
				}elseif($_GET['m'] == 'es') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['language_name_enter']);
				}elseif($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['language_updated'], $_GET['id']));
				}
					
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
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
	
		$TMPL['url'] = $settings['site_url'];
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['title'] = $page_title.' - '.$settings['title'];
		$skin = new skin('content');
		return $skin->make();
	}
	else{
		header("Location: ".$settings['site_url']."/".$DATA['admin_url']."/");
	}
}
?>