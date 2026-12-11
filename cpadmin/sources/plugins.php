<?php 
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings, $plugins;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
		if($verify['role'] == 1){
		if(isset($_GET['tab1']) && $_GET['tab2'] == '' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
		$TMPL['add_plugin_url'] = get_smoothLink('index.php?tab1=plugins&tab2=add');
			
		$page_title  = $LNG['manage_plugins']; 
		$page_sub_title  = '';
			
			$skin = new skin('plugins/manage'); $page = '';
			$managePlugins = new managePlugins();
			$managePlugins->db = $db;			
			$plugins = $managePlugins->getPlugins();
			$TMPL['plugins_list'] = $plugins;
		
		if(isset($_GET['status']) && $_GET['status'] == 'activate') {
				$updated = $managePlugins->updatePlugin($_GET['plugin'],1);
				header("Location: ".get_smoothLink('index.php?tab1=plugins&status=activated'));
		}
		if(isset($_GET['status']) && $_GET['status'] == 'deactivate') {
				$updated = $managePlugins->updatePlugin($_GET['plugin'],0);
				header("Location: ".get_smoothLink('index.php?tab1=plugins&status=deactivated'));
		}
				
		if(isset($_GET['status']) && $_GET['status'] == 'delete') {
			$updated = $managePlugins->deletePlugin($_GET['plugin']);
		    header("Location: ".get_smoothLink('index.php?tab1=plugins&status=deleted'));
		}
		
		if(isset($_GET['status']) && $_GET['status'] == 'activated'){
		$TMPL['message'] = notificationBox('alert-success', $LNG['plugin_activated']);	
		}
		elseif(isset($_GET['status']) && $_GET['status'] == 'deactivated'){
		$TMPL['message'] = notificationBox('alert-success', $LNG['plugin_deactivated']);
		}
		elseif(isset($_GET['status']) && $_GET['status'] == 'deleted'){
		$TMPL['message'] = notificationBox('alert-success', $LNG['plugin_deleted']);
		}
		elseif(isset($_GET['status']) && $_GET['status'] == 'installed'){
		$TMPL['message'] = notificationBox('alert-success', $LNG['new_plugin_installed']);
		}
		
			
		$page .= $skin->make();
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		$TMPL['inner_content'] = $page;	
		$TMPL['page_title'] = $page_title;	
		$TMPL['page_sub_title'] = $page_sub_title;	
		}
		elseif($_GET['tab2'] == 'add' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			$skin = new skin('plugins/add'); $page = '';
			$managePlugins = new managePlugins();
			$managePlugins->db = $db;		
			
			$page_title  = $LNG['add_plugin']; 
			$TMPL['page_heading']  = $plugin['name'];
			$page_sub_title  = '';
			if(isset($_POST['btnUpload']))
			{
				if (!file_exists($DATA['root_path'].'/uploads/temp/')){
					mkdir($DATA['root_path'].'/uploads/temp/', 0750, true);	
				}
				$uploaddir = $DATA['root_path'].'/uploads/temp/';
				if(isset($_FILES["zipfile"]) != ''){
					$filename = explode(".", $_FILES["zipfile"]["name"]);
					$ext = end($filename);
					if($ext == 'pkg')
					{
						$filename = md5(microtime());
						$uploadedfile = $uploaddir.$filename.'.zip';
					if(move_uploaded_file($_FILES['zipfile']['tmp_name'], $uploadedfile))
					{
						header("Location:".get_smoothLink('index.php?tab1=plugins&tab2=install&f='.$filename));
					}else{
						$TMPL['message'] = notificationBox('alert-danger', 'Unknown Error. Try again.');
					}
					}else{
						$TMPL['message'] = notificationBox('alert-danger', 'File uploaded is not a Zip File');
					}
				}
				else{
					$TMPL['message'] = notificationBox('alert-danger', 'Please select your App Zip File');
				}
			}	
			
			
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;		
		}
		elseif($_GET['tab2'] == 'install' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			$skin = new skin('plugins/install'); $page = '';
			$managePlugins = new managePlugins();
			$managePlugins->db = $db;		
			
			$page_title  = $LNG['install_plugin']; 
			$TMPL['page_heading']  = $plugin['name'];
			$page_sub_title  = '';
			
			if(isset($_GET['f']))
			{	
				$file = $_GET['f'];
			}else{
				header("Location:".get_smoothLink('index.php?tab1=plugins'));
			}
			if(!is_file($DATA['root_path'].'/uploads/temp/'.$file.'.zip'))
			{
				header("Location:".get_smoothLink('index.php?tab1=plugins'));
			}
			$file = $DATA['root_path'].'/uploads/temp/'.$file.'.zip';
				$zipHandle = zip_open($file);
				$message .= '<li>Extracting Installation File</li>';
				$message .= '<li>Installing Plugin</li>';
				$install = FALSE;
                while ($aF = zip_read($zipHandle)){
                $thisFileName = zip_entry_name($aF);
                $thisFileDir = dirname($thisFileName);
				if ( substr($thisFileName,-1,1) == '/') continue;
					if ( !is_dir ( $DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$thisFileDir ) ){
						mkdir ( $DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$thisFileDir );
                     } 
					if (!is_dir($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$thisFileDir.'/'.$thisFileName)) {
                        $contents = zip_entry_read($aF, zip_entry_filesize($aF));
                        $contents = str_replace("\\r\\n", "\\n", $contents);
							$installThis = fopen($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$thisFileName, 'w');
							fwrite($installThis, $contents);
							fclose($installThis);
							unset($contents);
							$install = FALSE;
                    }
                }
              if(unlink($file)){
				$message .= '<li>Installation Complete</li>';  
			  }
		
			$message .= '<li><span class="success">Plugin Installed Successfully.</span></li>';	
			$message .= '<p><a href="'.get_smoothLink('index.php?tab1=plugins').'">Back to Plugins</a><p>';	
			
		$TMPL['installer'] = $message;
			
			
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;		
		}
		elseif(isset($_GET['mode']) && $_GET['mode'] == 'activate'){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			$page_title  = $LNG['manage_plugins']; 
			$page_sub_title  = '';
			
			$skin = new skin('plugins/manage'); $page = '';
			$managePlugins = new managePlugins();
			$managePlugins->db = $db;			
			$plugins = $managePlugins->getPlugins();
			$TMPL['plugins_list'] = $plugins;
			$updated = $managePlugins->activatePlugin($_GET['plugin']);
			if($updated == 1){
				header("Location: ".get_smoothLink('index.php?tab1=plugins&status=activated'));
			}
			
			$page .= $skin->make();
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;		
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