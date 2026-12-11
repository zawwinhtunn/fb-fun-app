<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $version, $settings;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
	 if(isset($_GET['tab1']) && $_GET['tab2'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url']; 
			
		$page_title  = $LNG['manage_update'];
		$page_sub_title  = ''; 
				
		$skin = new skin('update/update'); $page = '';
				
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		}
	 elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'install'){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['install_update'];
		$page_sub_title  = '';
		$message = '';	
		$skin = new skin('update/install'); $page = '';
			if(isset($_GET['u']))
			{	
				$file = $_GET['u'];
				$ver = $_GET['v'];
			}else{
				header("Location:".get_smoothLink('index.php?tab1=update'));
			}
			if(!is_file($DATA['root_path'].'/upgrade/'.$file.'.zip'))
			{
				header("Location:".get_smoothLink('index.php?tab1=update'));
			}
			$file = $DATA['root_path'].'/upgrade/'.$file.'.zip';
				$zipHandle = zip_open($file);
				$message .= '<li>Downloading Update File</li>';
				$message .= '<li>Installing Update</li>';
				$upgrade = FALSE;
                while ($aF = zip_read($zipHandle)){
                $thisFileName = zip_entry_name($aF);
                $thisFileDir = dirname($thisFileName);
				if ( substr($thisFileName,-1,1) == '/') continue;
					if ( !is_dir ( $DATA['root_path'].'/'.$thisFileDir ) ){
						mkdir ( $DATA['root_path'].'/'.$thisFileDir );
                     } 
					if (!is_dir($DATA['root_path'].'/'.$thisFileDir.'/'.$thisFileName)) {
                        $contents = zip_entry_read($aF, zip_entry_filesize($aF));
                        $contents = str_replace("\\r\\n", "\\n", $contents);
                        $updateThis = '';
							if ( $thisFileName == 'upgrade.php' ){
								$upgradeExec = fopen ($DATA['root_path'].'/'.'upgrade.php','w');
								fwrite($upgradeExec, $contents);
								fclose($upgradeExec);
								$upgrade = TRUE;
								$updated = FALSE;
							}
							else{
								$updateThis = fopen($DATA['root_path'].'/'.$thisFileName, 'w');
								fwrite($updateThis, $contents);
								fclose($updateThis);
								unset($contents);
							}
                    }
                }
              if(unlink($file)){
				$message .= '<li>Update Complete</li>';  
				$updated = TRUE;  
			  }
			 if(isset($_GET['a']) && $_GET['a'] == 'database'){
				 include ($DATA['root_path'].'/'.'upgrade.php');
				 unlink($DATA['root_path'].'/'.'upgrade.php');
			 }
			
			if($upgrade == FALSE  && $updated = TRUE){
				$message .= '<li><span class="success">New version '.$_GET['v'].' Updated Successfully.</span></li>';	
				$message .= '<p><a href="'.get_smoothLink('index.php?tab1=dashboard').'">Back to Home</a><p>';	
			}
			else{ 
				$message .= '<li><span class="success">New version '.$_GET['v'].' Updated Successfully.</span></li>';	
				$message .= '<p>Please do update database <a href="'.get_smoothLink('index.php?tab1=update&tab2=database').'">Click here</a><p>';		
			}
		$TMPL['installer'] = $message;
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		}
	 elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'database'){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['install_update'];
		$page_sub_title  = '';
		$message = '';	
		$skin = new skin('update/install'); $page = '';
			
		include ($DATA['root_path'].'/'.'upgrade.php');
		unlink($DATA['root_path'].'/'.'upgrade.php');
		$message .= '<li><span class="success">Database Updated Successfully.</span></li>';	
			
		$TMPL['installer'] = $message;
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		}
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