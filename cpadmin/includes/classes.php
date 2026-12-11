<?php 
class logInAdmin {
	public $db;
	public $url;
	public $username;
	public $password;
	public $admin_url;
	public $login_ip;
	public $login_time;
	function in() {
		
		// If an user is found
		if($this->queryLogIn() == 1) {
			// Set session
			$_SESSION['usernameAdmin'] = $this->username;
			$_SESSION['passwordAdmin'] = md5($this->password);
			$query = sprintf("UPDATE `admin` SET `login_ip` = '%s', `last_login` = '%s' WHERE `username` = '%s' AND `password` = '%s'", $this->db->real_escape_string($this->login_ip), $this->db->real_escape_string($this->login_time), $this->db->real_escape_string($this->username), md5($this->db->real_escape_string($this->password)));
		    $result = $this->db->query($query);
			$x = 1;
			return $x;
		} else {
			$this->logOut();
			return notificationBox('alert-danger', 'Invalid username or password.');
		}
	}
	
	function queryLogIn() {
		$query = sprintf("SELECT * FROM `admin` WHERE `username` = '%s' AND `password` = '%s'", $this->db->real_escape_string($this->username), md5($this->db->real_escape_string($this->password)));
		$result = $this->db->query($query);
		
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
	function logOut() {
		unset($_SESSION['usernameAdmin']);
		unset($_SESSION['passwordAdmin']);
	}
}
class manageRecover {
	public $db;
	public $url;
	public $username;
	public $email;
	
	function process(){
		global $LNG;
		$arr = $this->validate_values();
		if(empty($arr)) { 
			$new = rand_string(8);
			$update = $this->updatePassword($new);
			if($update == 1){
				$data = array('type'=>'newpassword','username'=>$this->username,'email'=>$this->email,'password'=>$new,'name'=>'','role'=>'');
				send_email($data);
				return notificationBox('alert-success', $LNG['password_email_sent']); 
			}
			else{
				return notificationBox('alert-danger', $LNG['try_again']); 
			}
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function updatePassword($new_password){
		$password = md5($new_password);
		$stmt = $this->db->prepare("UPDATE `admin` SET `password` = '{$this->db->real_escape_string($password)}' WHERE `username` = '{$this->db->real_escape_string($this->username)}' AND `email` = '{$this->db->real_escape_string($this->email)}'");		
			
			// Execute the statement
			$stmt->execute();
			
			// Save the affected rows
			$affected = $stmt->affected_rows;
			
			// Close the statement
			$stmt->close();

			// If there was anything affected return 1
			return ($affected) ? 1 : 0;
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if($this->admin_is_exist() == 0){
			$error[] .= $LNG['user_not_exitst'];
		}
		if(empty($this->username) && empty($this->email)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(filter_var($this->email, FILTER_VALIDATE_EMAIL) === false) {
			$error[] .= $LNG['invalid_email'];
		}
		
		return $error;
	}
	
	function admin_is_exist() {
		$query = sprintf("SELECT * FROM `admin` WHERE `username` = '%s' AND `email` = '%s'", $this->db->real_escape_string($this->username), $this->db->real_escape_string($this->email));
		$result = $this->db->query($query);
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
}

class loggedInAdmin {
	public $db;
	public $url;
	public $username;
	public $password;
	function verify() {
		$query = $this->query();		
		if(!is_int($query)) {
			$result = $query->fetch_assoc();
			return $result;
		}
	}
	function query() {
		$query = sprintf("SELECT * FROM `admin` WHERE `username` = '%s' AND `password` = '%s'", $this->db->real_escape_string($this->username), $this->db->real_escape_string($this->password));

		$result = $this->db->query($query);
		return ($result->num_rows == 0) ? 0 : $result;
	}
	function logOut() {
		unset($_SESSION['usernameAdmin']);
		unset($_SESSION['passwordAdmin']);
	}
}

class manageAdmin {
	public $db;
	public $url;
	public $username;
	public $password;
	public $name;	
	public $email;	

	function query_array() {
		global $LNG;
		if(!empty($this->password) && $this->password != ''){
		$stmt = $this->db->prepare("UPDATE `admin` SET `password` = md5('{$this->db->real_escape_string($this->password)}'), `username` = '{$this->username}', `email` = '{$this->db->real_escape_string($this->email)}' WHERE `username` = '{$this->db->real_escape_string($_SESSION['usernameAdmin'])}'");		
            $_SESSION['passwordAdmin'] = md5($this->password);
		}
		else{
		$stmt = $this->db->prepare("UPDATE `admin` SET `username` = '{$this->db->real_escape_string($this->username)}', `name` = '{$this->db->real_escape_string($this->name)}', `email` = '{$this->db->real_escape_string($this->email)}' WHERE `username` = '{$this->db->real_escape_string($_SESSION['usernameAdmin'])}'");	
		}
			
			$stmt->execute();
			$affected = $stmt->affected_rows;
			$stmt->close();
			return ($affected) ? 1 : 0;
	}
	
	function getAdmin(){
		$query = "SELECT * FROM `admin` WHERE `username` = '{$this->db->real_escape_string($_SESSION['usernameAdmin'])}'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
}

class updateSettings {
	public $db;
	public $title;
	public $site_url;
	public $support_email;
	public $perpage;
	public $tracking_code;
	public $seo_desc; 
	public $seo_keys;
	public $head_code;
	public $foot_code;
	public $fbappid;
	public $fbappsecret;
	public $fbpageurl;
	public $fbcomments;
	public $logo;
	public $fbmeta;

	function update() {
	
			// Prepare the database for specific page
			$stmt = $this->db->prepare("UPDATE `settings` SET `title` = '{$this->db->real_escape_string($this->title)}', `site_url` = '{$this->db->real_escape_string($this->site_url)}', `support_email` = '{$this->db->real_escape_string($this->support_email)}', `perpage` = '{$this->db->real_escape_string($this->perpage)}', `tracking_code` = '{$this->db->real_escape_string($this->tracking_code)}', `seo_desc` = '{$this->db->real_escape_string($this->seo_desc)}', `seo_keys` = '{$this->db->real_escape_string($this->seo_keys)}', `head_code` = '{$this->db->real_escape_string($this->head_code)}', `foot_code` = '{$this->db->real_escape_string($this->foot_code)}', `logo` = '{$this->db->real_escape_string($this->logo)}' WHERE `id` = '1'");		
			
			// Execute the statement
			$stmt->execute();
			
			// Save the affected rows
			$affected = $stmt->affected_rows;
			
			// Close the statement
			$stmt->close();

			// If there was anything affected return 1
			return ($affected) ? 1 : 0;
		}
		
	function updateFB() {
			// Prepare the database for specific page
			$stmt = $this->db->prepare("UPDATE `settings` SET `fbappid` = '{$this->db->real_escape_string($this->fbappid)}', `fbappsecret` = '{$this->db->real_escape_string($this->fbappsecret)}', `fbpageurl` = '{$this->db->real_escape_string($this->fbpageurl)}', `fbcomments` = '{$this->db->real_escape_string($this->fbcomments)}', `fbmeta` = '{$this->db->real_escape_string($this->fbmeta)}' WHERE `id` = '1'");		
			
			// Execute the statement
			$stmt->execute();
			
			// Save the affected rows
			$affected = $stmt->affected_rows;
			
			// Close the statement
			$stmt->close();

			// If there was anything affected return 1
			return ($affected) ? 1 : 0;
	}
		
	function getColumns($table) {
		$query = $this->db->query("SHOW columns FROM `$table`");
		$columns = array();
		
		// Fetch the results set
		while ($row = $query->fetch_array()) {
			// Store the result into array
			$columns[] = $row[0];
		}
		
		// Return the array;
		return array_flip($columns);
	}
} 

class manageThemes {
	public $db;		// Database Property
	public $url;	// Installation URL Property
	
	function getThemes() {
		global $DATA, $LNG, $settings;
		if($handle = opendir($DATA['root_path'].'/'.$DATA['theme_path'].'/')) {
			$allowedThemes = array();
			$output = '';
			// This is the correct way to loop over the directory.
			while(false !== ($theme = readdir($handle))) {
				if($theme != '.' && $theme != '..' && file_exists($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$theme.'/info.php')) {
					$allowedThemes[] = $theme;
					include($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$theme.'/info.php');
					
					if($settings['theme'] == $theme) {
					$state = '<a class="text-blue btn-deactivate">'.$LNG['active'].'</a>';	
					} else {
					$state = '<a class="text-success btn-activate" href="'.get_smoothLink('index.php?tab1=mthemes&theme='.$theme.'&status=activate').'">'.$LNG['activate'].'</a>';
					}
					if(file_exists($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$theme.'/settings.php') && $settings['theme'] == $theme) {
					$state .= '<a class="text-orange btn-settings" href="'.get_smoothLink('index.php?tab1=mthemes&theme='.$theme.'&mode=settings').'">'.$LNG['settings'].'</a>';
					}
				if(file_exists($DATA['root_path'].'/'.$DATA['theme_path'].'/'.$theme.'/icon.png')) {
					$image = $settings['site_url'].'/'.$DATA['theme_path'].'/'.$theme.'/icon.png';
				}  else {
					$image = $settings['site_url'].'/uploads/icon.png';
				}
				if($settings['theme'] != $theme) {
					$btn = '<a class="text-danger  btn-delete" href="'.get_smoothLink('index.php?tab1=mthemes&theme='.$theme).'&status=delete">'.$LNG['delete'].'</a>';
				}
				else{
					$btn = '';
				}
					$output .= '<div class="col-md-4">
						<div class="box-content">
						<div class="mt-widget-2">
							<div class="mt-head" style="background-image:url('.$image.');">
							</div>
							<div class="mt-body">
								<span class="plugin_name">
									<strong><a href="'.$url.'" target="_blank" title="'.$LNG['author_title'].'">'.$name.'</a></strong>
								</span>
								<ul class="mt-body-stats">
									<li>
									'.$LNG['version'].': '.$version.'
									</li>
									<li>
									'.$LNG['author'].': <a href="'.$url.'" target="_blank" title="'.$LNG['author_title'].'">'.$author.'</a>
									</li>
								</ul>
								<div class="mt-body-actions">
									<div class="btn-group btn-group btn-group-justified">
										'.$state.$btn.'
									</div>
								</div>
							</div>
						</div>
						</div>
					</div>';
				}
			}
			closedir($handle);
			return array($output, $allowedThemes);
		}
	}
	
	function updateTheme($theme){
		$query = sprintf("UPDATE `settings` SET `theme` = '%s' WHERE `id` = '1'", $this->db->real_escape_string($theme));
		$result = $this->db->query($query);
	}
	
	function deleteTheme($theme){
		global $DATA, $settings;
		$dir = $DATA['root_path'].'/'.$DATA['theme_path'].'/'.$theme;
			if (is_dir($dir)) { 
			$objects = scandir($dir); 
				foreach ($objects as $object) { 
					if ($object != "." && $object != "..") { 
						if (is_dir($dir."/".$object))
							rrmdir($dir."/".$object);
						else
							unlink($dir."/".$object); 
					} 
				}
				rmdir($dir); 
			} 
	}
}

class managePlugins {
	public $db;	
	public $url;
	
	function getPlugins() {
		global $DATA, $LNG, $settings;
		$output = '';
		$plugins = loadPlugins($this->db);
		if(is_array($plugins)){
		foreach($plugins as $currplugin) {
			$active[] = $currplugin['slug'];
		}
		}
		else{
			$active[] = '';
		}
		$state = '';
		if($handle = opendir($DATA['root_path'].'/'.$DATA['plugin_path'].'/')) {
			$allowedPlugins = array();
			// This is the correct way to loop over the directory.
			while(false !== ($plugin = readdir($handle))) {
				// Exclude ., .., and check whether the info.php file of the plugin exist
				if($plugin != '.' && $plugin != '..' && file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin.'/info.php') && $this->getAllPlugins($plugin) != true) {
					$allowedPlugins[] = $plugin;
					include($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin.'/info.php');
					
					if($this->getAllPlugins($plugin) !== true) {
					$state = '<a class="text-success btn-activate" href="'.get_smoothLink('index.php?tab1=plugins&plugin='.$plugin.'&mode=activate').'">'.$LNG['activate'].'</a>';
					} else {
					$state = '<a class="text-blue btn-deactivate" href="'.get_smoothLink('index.php?tab1=plugins&plugin='.$plugin).'&status=deactivate">'.$LNG['deactivate'].'</a>';
					}
					if(file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin.'/settings.php') && in_array($plugin, $active)) {
					$state .= '<a class="text-orange btn-settings" href="'.get_smoothLink('index.php?tab1=plugin&plugin='.$plugin.'&mode=settings').'">'.$LNG['settings'].'</a>';
					}
				if(file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin.'/icon.png')) {
					$image = $settings['site_url'].'/'.$DATA['plugin_path'].'/'.$plugin.'/icon.png';
				}  else {
					$image = $settings['site_url'].'/uploads/icon.png';
				}
				if($this->getAllPlugins($plugin) != true){
					$btn = '<a class="text-danger btn-delete" href="'.get_smoothLink('index.php?tab1=plugins&plugin='.$plugin).'&status=delete">'.$LNG['delete'].'</a>';
				}
				else{
					$btn = '';
				}
					$output .= '<div class="col-md-4">
					<div class="box-content">
						<div class="mt-widget-2">
							<div class="mt-head" style="background-image:url('.$image.');">
							</div>
							<div class="mt-body">
								<span class="plugin_name">
									<strong><a href="'.$url.'" target="_blank" title="'.$LNG['author_title'].'">'.$name.'</a></strong>
								</span>
								<ul class="mt-body-stats">
									<li>
									'.$LNG['version'].': '.$version.'
									</li>
									<li>
									'.$LNG['author'].': <a href="'.$url.'" target="_blank" title="'.$LNG['author_title'].'">'.$author.'</a>
									</li>
								</ul>
								<div class="mt-body-actions">
									<div class="btn-group btn-group btn-group-justified">
										'.$state.$btn.'
									</div>
								</div>
							</div>
						</div>
							</div>
					</div>';
				}
			}
			closedir($handle);
		}
		
		$query = "SELECT * FROM `plugins` ORDER BY `id` DESC";
		$result = $this->db->query($query);
		
		while($plugin = $result->fetch_array()){
			if(file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin['slug'].'/info.php')) {
				include($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin['slug'].'/info.php');
		
				if($plugin['status'] == 1) {
					$state = '<a class="text-blue btn-deactivate" href="'.get_smoothLink('index.php?tab1=plugins&plugin='.$plugin['slug']).'&status=deactivate">'.$LNG['deactivate'].'</a>';
				} else {
					$state = '<a class="text-success btn-activate" href="'.get_smoothLink('index.php?tab1=plugins&plugin='.$plugin['slug']).'&status=activate">'.$LNG['activate'].'</a>';
					}
				if(file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin['slug'].'/settings.php') && $plugin['status'] == 1) {
					$state .= '<a class="text-orange btn-settings" href="'.get_smoothLink('index.php?tab1=plugin&plugin='.$plugin['slug'].'&mode=settings').'">'.$LNG['settings'].'</a>';
					}
				if(file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin['slug'].'/icon.png')) {
					$image = $settings['site_url'].'/'.$DATA['plugin_path'].'/'.$plugin['slug'].'/icon.png';
				}  else {
					$image = $settings['site_url'].'/uploads/icon.png';
				}
				if($plugin['status'] == 0){	
					$btn = '<a class="text-danger btn-delete" href="'.get_smoothLink('index.php?tab1=plugins&plugin='.$plugin['slug']).'&status=delete">'.$LNG['delete'].'</a>';
				}
				else{
					$btn = '';
				}
					$output .= '<div class="col-md-4">
					<div class="box-content">
						<div class="mt-widget-2">
							<div class="mt-head" style="background-image:url('.$image.');">
							</div>
							<div class="mt-body">
								<span class="plugin_name">
									<strong><a href="'.$url.'" target="_blank" title="'.$LNG['author_title'].'">'.$name.'</a></strong>
								</span>
								<ul class="mt-body-stats">
									<li>
									'.$LNG['version'].': '.$version.'
									</li>
									<li>
									'.$LNG['author'].': <a href="'.$url.'" target="_blank" title="'.$LNG['author_title'].'">'.$author.'</a>
									</li>
								</ul>
								<div class="mt-body-actions">
									<div class="btn-group btn-group btn-group-justified">
										'.$state.$btn.'
									</div>
								</div>
							</div>
						</div>
						</div>
					</div>';
				}
		}
	
		return $output;
	}
	
	function activatePlugin($slug) {
		global $db,$DATA,$settings;
			
			if(file_exists($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$slug.'/info.php')) {
				include($DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$slug.'/info.php');
			
			$fp = $DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$slug.'/';
			
			$this->db->query(sprintf("INSERT INTO `plugins` (`name`, `slug`, `type`, `ver`, `created`, `status`) VALUES ('%s', '%s', '%s', '%s', now(), '1')", $this->db->real_escape_string($name), $this->db->real_escape_string($slug), $this->db->real_escape_string($type), $this->db->real_escape_string($version)));
			if(file_exists($fp.'activate.php')) {
				require_once($fp.'activate.php');
				call_user_func('activate');
			}
			return 1;
		}
		else{
			return 0;
		}
	}
	
	function getPlugin($slug){
		$query = "SELECT * FROM `plugins` WHERE `slug` = '".$this->db->real_escape_string($slug)."'";
		$result = $this->db->query($query);
		if($result->num_rows > 0) {
			$row = $result->fetch_array();
			return $row;
		} else {
			return false;
		}
	}
	
	function getAllPlugins($slug){
		$query = "SELECT * FROM `plugins` WHERE `slug` = '".$this->db->real_escape_string($slug)."'";
		$result = $this->db->query($query);
		if($result->num_rows > 0) {
			return true;
		} else {
			return false;
		}
	}
	
	function updatePlugin($plugin,$status){
		$query = sprintf("UPDATE `plugins` SET `status` = '%s' WHERE `slug` = '%s'", $this->db->real_escape_string($status), $this->db->real_escape_string($plugin));
		$result = $this->db->query($query);
	}
	
	function deletePlugin($plugin){
		global $DATA, $settings;
		$dir = $DATA['root_path'].'/'.$DATA['plugin_path'].'/'.$plugin;
			if (is_dir($dir)) { 
			$objects = scandir($dir); 
			$output = '';
				 foreach ($objects as $object) { 
					if ($object != "." && $object != "..") { 
						if (is_dir($dir."/".$object)){
							$objs = scandir($dir."/".$object); 
								foreach ($objs as $obj) { 
									if ($object != "." && $object != ".." && $obj != "." && $obj != "..") { 
										if (is_dir($dir."/".$object."/".$obj)){
											rmdir($dir."/".$object."/".$obj);
										}
										else{
										unlink($dir."/".$object."/".$obj);
										}
									} 
									rmdir($dir."/".$object."/".$obj);
								}
							rmdir($dir."/".$object);
						}
						else{
						unlink($dir."/".$object);
						}
					} 
				}
			rmdir($dir);
			} 
	}
}

class editApp {
	public $db; 					
	public $url; 					
	public $name;				
	public $caption;				
	public $caption2;				
	public $image;					
	public $bgimage;				
	public $type;					
	public $status;						
	public $slug;			
	public $seo_desc;			
	public $seo_keys;	
	public $fbappID;	
	public $id;	
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		
		if(empty($this->name) && empty($this->url) && empty($this->image) && empty($this->slug)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 5) {
			$error[] .= $LNG['name_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		
		$query = sprintf("UPDATE `qapps` SET `name` = '%s', `slug` = '%s', `url` = '%s', `caption` = '%s', `caption2` = '%s', `image` = '%s', `bgimage` = '%s', `fbappID` = '%s', `type` = '%s', `status` = '%s', `seo_desc` = '%s', `seo_keys` = '%s' WHERE `id` = '%s';", $this->db->real_escape_string($this->name), $this->db->real_escape_string($this->slug), $this->db->real_escape_string($this->url), $this->db->real_escape_string($this->caption), $this->db->real_escape_string($this->caption2), $this->db->real_escape_string($this->image), $this->db->real_escape_string($this->bgimage), $this->db->real_escape_string($this->fbappID), $this->db->real_escape_string($this->type), $this->db->real_escape_string($this->status), $this->db->real_escape_string($this->seo_desc), $this->db->real_escape_string($this->seo_keys), $this->db->real_escape_string($this->id));
		$this->db->query($query);
	}
}

class manageApps {
	public $db;
	public $url;
	public $admin_url;
	public $per_page;

	function getApps($start){
		global $LNG,$settings,$TMPL,$DATA;
		if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
	    $query = sprintf("SELECT * FROM `qapps` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$apps = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			if($row['status'] == 1){
			$status = '<span class="status-enable"><a href="'. get_smoothLink('index.php?tab1=apps&status=disable&id='.$row['id']).'"><span class="label label-sm label-success">'.$LNG['published'].'</span></a></span>';	
			}
			else{
			$status = '<span class="status-disable"><a href="'. get_smoothLink('index.php?tab1=apps&status=enable&id='.$row['id']).'"><span class="label label-sm label-danger">'.$LNG['draft'].'</span></a></span>';		
			}
			
		    $apps .= '
            <tr class="'.$class.'">
                <td>
                    <a href="'.get_smoothLink('index.php?tab1=apps&mode=edit&id='.$row['id']).'">'.$row['id'].'</a>
                </td>
                <td>
                    <a href="'.get_smoothLink('index.php?tab1=apps&mode=edit&id='.$row['id']).'">'.$row['name'].'</a>
                </td>
                <td> '. total_Users($row['id']) .' </td>
                <td> '.$row['type'].' </td>
                <td> '.time_stamp($row['created']).' </td>
				<td> '. $row['views'] .' </td>
                <td> '.$status.' </td>
                <td> <a href="'. $settings['site_url'].'/app/'.$row['id'].'&preview=1" class="tooltips text-info" data-original-title="Preview" target="_blank"><i class="fa fa-eye" aria-hidden="true"></i></a> / <a href="'. get_smoothLink('index.php?tab1=apps&mode=settings&id='.$row['id']) .'" class="text-success tooltips" data-original-title="'.$LNG['app_settings'].'"><i class="fa fa-cog" aria-hidden="true"></i></a> / <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_app'].'" href="'. get_smoothLink('index.php?tab1=apps&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_app'].'" href="'. get_smoothLink('index.php?tab1=apps&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a> </td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-apps"><div class="load-container" id="more_apps">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 3)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		}
		else{
			$apps .= '<tr>';
			$apps .= '<td colspan="9" class="center">'.$LNG['no_apps'].'!</td>';
			$apps .= '</tr>';
		}
		
		return array($apps,$more);
	}
	
	function searchApps($term){
		global $LNG,$settings,$TMPL,$DATA;
		$i = 0;
	    $query = "SELECT * FROM `qapps` WHERE `name` LIKE '%".$term."%' ORDER BY `id` DESC";
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		$apps = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			if($row['status'] == 1){
			$status = '<span class="status-enable"><a href="'. get_smoothLink('index.php?tab1=apps&status=disable&id='.$row['id']).'"><span class="label label-sm label-success">'.$LNG['published'].'</span></a></span>';	
			}
			else{
			$status = '<span class="status-disable"><a href="'. get_smoothLink('index.php?tab1=apps&status=enable&id='.$row['id']).'"><span class="label label-sm label-danger">'.$LNG['draft'].'</span></a></span>';		
			}
			
			if($row['style'] == 1){
			$autopost = '<span class="status-enable"><span class="label label-sm label-success">Enable</span></span>';	
			}
			else{
			$autopost = '<span class="status-disable"><span class="label label-sm label-danger">Disable</span></span>';		
			}
			$cq = $this->db->query("SELECT * FROM `cats` WHERE `id` = '".$row['cat']."'");
			$cat = $cq->fetch_assoc();
		    $apps .= '
            <tr class="'.$class.'">
                <td>
                    <a href="'.get_smoothLink('index.php?tab1=apps&mode=edit&id='.$row['id']).'">'.$row['id'].'</a>
                </td>
                <td>
                    <a href="'.get_smoothLink('index.php?tab1=apps&mode=edit&id='.$row['id']).'">'.$row['name'].'</a>
                </td>
                <td> '. total_Users($row['id']) .' </td>
                <td> '.$row['type'].' </td>
                <td> '.time_stamp($row['created']).' </td>
				<td> '. $row['views'] .' </td>
                <td> '.$status.' </td>
                 <td> <a href="'. $settings['site_url'].'/app/'.$row['id'].'&preview=1" class="tooltips text-info" data-original-title="Preview" target="_blank"><i class="fa fa-eye" aria-hidden="true"></i></a> / <a href="'. get_smoothLink('index.php?tab1=apps&mode=settings&id='.$row['id']) .'" class="text-success tooltips" data-original-title="'.$LNG['app_settings'].'"><i class="fa fa-cog" aria-hidden="true"></i></a> / <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_app'].'" href="'. get_smoothLink('index.php?tab1=apps&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_app'].'" href="'. get_smoothLink('index.php?tab1=apps&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a> </td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}
		}
		else{
			$apps .= '<tr>';
			$apps .= '<td colspan="9" class="center">'.$LNG['no_apps'].'!</td>';
			$apps .= '</tr>';
		}
		
		return $apps;
	}
	
	function deleteApp($id) {
		global $DATA;
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `qapps` WHERE `id` = '{$this->db->real_escape_string($id)}'");
 
		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			$this->db->query("DELETE FROM `qapp_settings` WHERE `qid` = '{$this->db->real_escape_string($id)}'");
			validate_apps(1);
			return 1;
		} else {
			return 0;
		}
	}
	
	function actionApp($id,$status) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("UPDATE `qapps` SET `status` = '$status' WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function getApp($id) {
		
		$query = "SELECT * FROM `qapps` WHERE `id` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
	
	function getAppSettings($id) {
		
		$query = "SELECT * FROM `qapp_settings` WHERE `qid` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
	
	function getFonts($currentfont = null){
			global $DATA, $LNG, $settings;
		if($handle = opendir($DATA['root_path'].'/'.$DATA['fonts_path'].'/')) {
			
			$allowedFonts = array();
			$output = '';
			while(false !== ($font = readdir($handle))) {
				// Exclude ., ..,
				if($font != '.' && $font != '..') {
					
					$family = str_replace('.ttf','',$font);
					
					if($currentfont == $family) {
						$state = ' selected="selected"';
					} else {
						$state = '';
					}
					$name1 = str_replace('-',' ',$font);
					$name = str_replace('.ttf','',$name1);
									
					
					$output .= '<option value="'.$family.'"'.$state.'>'.$name .'</option>';
				}
			}

			closedir($handle);
			return $output;
		}
	}
	
	function getFBAppsList($selected){
		global $settings;
		$output = '';
		$output .= '<option value="'.$settings['fbappid'].'">Default App</option>';
		$q = "SELECT * FROM `fbapps` WHERE `status` = '1' ORDER BY `id` ASC";
		$r = $this->db->query($q);
		while($row = $r->fetch_array()){
			$q1 = $this->db->query("SELECT COUNT(*) AS TOTAL FROM `qapps` WHERE `fbappID` = '".$row['appID']."'");
			$r1 = $q1->fetch_assoc();
			$output .= '<option value="'.$row['appID'].'" data-id="'.$row['id'].'"';
			if($selected == $row['appID']){
				$output .= 'selected="selected"';
			}
			$output .= '>'.$row['name'].' ('.$r1['TOTAL'].')</option>';
		}
		return $output;
	}
	
}

class AppSettings {
	public $db; 					
	public $id;						
	public $type; 					
	public $cordi_image;				
	public $cordi_image2;				
	public $cordi_result;						
	public $show_name;				
	public $box_count;				
	public $data_user;				
	public $data_userFriend;		
	public $dataResult;		
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
		} else { 
			foreach($arr as $err) {
				$x = $err; 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if(empty($this->id) && empty($this->type)) {
			$error[] .= $LNG['all_fields_required'];
		}
		return $error;
	}
	
	function query() {
		$verify = $this->verifySettings($this->id);
		if($verify == 1){
		$query = sprintf("UPDATE `qapp_settings` SET `cordi_image` = '%s', `cordi_image2` = '%s', `dataUser` = '%s', `dataFriend` = '%s', `cordi_result` = '%s', `dataResult` = '%s', `show_name` = '%s', `box_count` = '%s' WHERE `qid` = '%s';", $this->db->real_escape_string($this->cordi_image), $this->db->real_escape_string($this->cordi_image2), $this->db->real_escape_string($this->data_user), $this->db->real_escape_string($this->data_userFriend), $this->db->real_escape_string($this->cordi_result), $this->db->real_escape_string($this->dataResult), $this->db->real_escape_string($this->show_name), $this->db->real_escape_string($this->box_count), $this->db->real_escape_string($this->id));
		$this->db->query($query);
		}
		else{
		$query = sprintf("INSERT INTO `qapp_settings` (`qid`, `cordi_image`, `cordi_image2`, `dataUser`, `dataFriend`, `created`, `cordi_result`, `show_name`, `dataResult`, `status`, `box_count`) VALUES ('%s', '%s', '%s', '%s', '%s', now(), '%s', '%s', '%s', '1', '%s');", $this->db->real_escape_string($this->id), $this->db->real_escape_string($this->cordi_image), $this->db->real_escape_string($this->cordi_image2), $this->db->real_escape_string($this->data_user), $this->db->real_escape_string($this->data_userFriend), $this->db->real_escape_string($this->cordi_result), $this->db->real_escape_string($this->show_name), $this->db->real_escape_string($this->dataResult), $this->db->real_escape_string($this->box_count));
		$this->db->query($query);	
		}
	} 
	
	function verifySettings($id){
		$query = "SELECT * FROM `qapp_settings` WHERE `qid` = '".$this->db->real_escape_string($id)."'";
		$result = $this->db->query($query);
		if($result->num_rows > 0) {
			return 1;
		} else {
			return 0;
		}
	}
}

class managePlayers {
	public $db;
	public $url;
	public $admin_url;
	public $per_page;
	
	function getPlayers($start) {
		global $LNG,$settings,$TMPL,$DATA;
		if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
		$query = sprintf("SELECT * FROM `players` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$apps = '';
		
		foreach($rows as $row) {
			if($i%2 == 0){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
		    $apps .= '
            <tr class="'.$class.'">
                <td>
                   '.$row['id'].'
                </td>
                <td>
                    '.$row['name'].'
                </td>
                <td> <a href="https://www.facebook.com/'. $row['fbid'] .'" target="_blank">'. $row['fbid'] .'</a></td>
                <td> '.getAppName($row['qid']).' </td>
                <td> '.date('d/M/Y h:s A', strtotime($row['created'])).' </td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}
		if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-players"><div class="load-container" id="more_players">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 1)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		}
		else{
			$apps .= '<tr>';
			$apps .= '<td colspan="9" class="center">'.$LNG['no_players'].'!</td>';
			$apps .= '</tr>';
		}
		// Return the array set
		return array($apps,$more);
	}
	
	function deletePlayer($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `players` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
}

class manageUsers {
	public $db;	
	public $url;
	public $admin_url;
	public $per_page;
	
	function getUsers($start) {
		global $LNG,$settings,$TMPL,$DATA;
			if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
		$query = sprintf("SELECT * FROM `users` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$users = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			if($row['suspended'] == 1){
			$status = '<span class="status-enable"><span class="label label-sm label-danger">'.$LNG['suspended'].'</span></span>';	
			}
			else{
			$status = '<span class="status-disable"><span class="label label-sm label-success">'.$LNG['active'].'</span></span>';		
			}
		    
		    $users .= '
            <tr class="'.$class.'">
                <td> '. $row['id'] .' </td>
                <td> '.$row['name'].'  </td>
                <td> <a href="https://www.facebook.com/'. $row['fb_id'] .'" target="_blank">'. $row['fb_id'] .'</a></td>
               
                <td> '.ucfirst($row['gender']).' </td>
                <td> <a href="mailto:'.$row['useremail'].'">'.$row['useremail'].'</a></td>
                <td> '.date('d/M/Y h:s A', strtotime($row['created'])).' </td>
                <td> '.$status.' </td>
                <td class="center"><a class="text-danger tooltips" data-original-title="'.$LNG['delete_user'].'" href="'. get_smoothLink('index.php?tab1=users&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a> </td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}
		if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-users"><div class="load-container" id="more_users">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 2)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		
		}
		else{
			$users .= '<tr>';
			$users .= '<td colspan="9" class="center">'.$LNG['no_users'].'!</td>';
			$users .= '</tr>';
		}
		
		return array($users,$more);
	}
	
	function deleteUser($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `users` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
}

class manageAdmins {
	public $db;	
	public $url;
	public $per_page;
	
	function getAdmins() {
		global $LNG,$settings,$TMPL,$DATA;
			if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
		$query = sprintf("SELECT * FROM `admin` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$admins = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			if($row['role'] == 1){
				$role = $LNG['master_admin'];
			}
			else{
				$role = $LNG['editor'];
			}
			$actions = ' <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_admin'].'" href="'. get_smoothLink('index.php?tab1=auths&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_admin'].'" href="'. get_smoothLink('index.php?tab1=auths&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a>';
		    $admins .= '
            <tr class="'.$class.'">
                <td> '. $row['id'] .' </td>
                <td> '.$row['name'].'  </td>
                <td> '.$role.'  </td>
                <td> '.$row['email'].'  </td>
                <td> '.date('d/M/Y h:s A', $row['last_login']).'  </td>
                <td> '.$row['login_ip'].' </td>
                <td> '.date('d/M/Y h:s A', strtotime($row['created'])).' </td>
                <td class="center">'.$actions.'</td>
            </tr>';
			$last = $row['id'];
			++$i;
		}
		if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-admins"><div class="load-container" id="more_admins">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 6)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		
		}
		else{
			$admins .= '<tr>';
			$admins .= '<td colspan="9" class="center">'.$LNG['no_admins'].'!</td>';
			$admins .= '</tr>';
		}
		
		return array($admins,$more);
	}
	
	function deleteAdmin($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `admin` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function getAdmin($id) {
		
		$query = "SELECT * FROM `admin` WHERE `id` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
}

class addAdmin {
	public $db;
	public $name;
	public $username; 
	public $email;
	public $password;
	public $role;
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$data = array('type'=>'newadmin','username'=>$this->username,'email'=>$this->email,'password'=>$this->password,'name'=>$this->name,'role'=>$this->role);
			send_email($data);
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function verify_if_email_exist() {
		$query = sprintf("SELECT `email` FROM `admin` WHERE `email` = '%s'", $this->db->real_escape_string(strtolower($this->email)));
		$result = $this->db->query($query);
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
	function verify_if_username_exist() {
		$query = sprintf("SELECT `username` FROM `admin` WHERE `username` = '%s'", $this->db->real_escape_string($this->username));
		$result = $this->db->query($query);
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if($this->verify_if_username_exist() !== 0){
			$error[] .= $LNG['admin_username_exist'];
		}
		if($this->verify_if_email_exist() !== 0){
			$error[] .= $LNG['admin_email_exist'];
		}
		if(empty($this->name) && empty($this->username) && empty($this->email) && empty($this->password)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 3 || strlen($this->username) <= 3) {
			$error[] .= $LNG['name_too_short'];
		}
		return $error;
	}
	
	function query() {
		$query = sprintf("INSERT INTO `admin` (`name`, `username`, `password`, `email`, `role`, `created`, `status`) VALUES ('%s', '%s', '%s', '%s', '%s', now(), '1');", $this->db->real_escape_string($this->name), $this->db->real_escape_string(strtolower($this->username)), $this->db->real_escape_string(md5($this->password)), $this->db->real_escape_string(strtolower($this->email)), $this->db->real_escape_string($this->role));
		$this->db->query($query);
	}
}

class editAdmin {
	public $db;
	public $id;
	public $name;
	public $username;
	public $email;
	public $role;
	public $password;
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			if($this->query() == 1){
				$x = 1;
			}
			else{
				return notificationBox('alert-danger', $LNG['try_again']); 
			}
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if(empty($this->name) && empty($this->username) && empty($this->email) && empty($this->password)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 3 || strlen($this->username) <= 3) {
			$error[] .= $LNG['name_too_short'];
		}
		return $error;
	}
	
	function query() {
		if(!empty($this->password) && $this->password != ''){
		$stmt = $this->db->prepare("UPDATE `admin` SET `password` = '{$this->db->real_escape_string(md5($this->password))}' WHERE `id` = '{$this->db->real_escape_string($this->id)}'");	
		}
		else{
		$stmt = $this->db->prepare("UPDATE `admin` SET `name` = '{$this->db->real_escape_string($this->name)}', `username` = '{$this->db->real_escape_string(strtolower($this->username))}', `email` = '{$this->db->real_escape_string(strtolower($this->email))}', `role` = '{$this->db->real_escape_string($this->role)}' WHERE `id` = '{$this->db->real_escape_string($this->id)}'");	
		}
			
		$stmt->execute();
		$affected = $stmt->affected_rows;
		$stmt->close();
		return ($affected) ? 1 : 0;
	}
}

class manageFBApps {
	public $db;	
	public $url;
	public $admin_url;
	public $per_page;
	
	function getFBApps($start) {
		global $LNG,$settings,$TMPL,$DATA;
			if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
		$query = sprintf("SELECT * FROM `fbapps` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$fbapps = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			if($row['status'] == 1){
			$status = '<span class="status-enable"><a href="'. get_smoothLink('index.php?tab1=fbapps&status=disable&id='.$row['id']).'"><span class="label label-sm label-success">'.$LNG['published'].'</span></a></span>';	
			}
			else{
			$status = '<span class="status-disable"><a href="'. get_smoothLink('index.php?tab1=fbapps&status=enable&id='.$row['id']).'"><span class="label label-sm label-danger">'.$LNG['draft'].'</span></a></span>';		
			}
			$q1 = $this->db->query("SELECT COUNT(*) AS TOTAL FROM `qapps` WHERE `fbappID` = '".$row['appID']."'");
			$qr = $q1->fetch_assoc();
		    $fbapps .= '
            <tr class="'.$class.'">
                <td> '. $row['id'] .' </td>
                <td> <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_facebook_app'].'" href="'. get_smoothLink('index.php?tab1=fbapps&mode=edit&id='.$row['id']) .'">'.$row['name'].'</a>  </td>
                <td> '.$row['appID'].'  </td>
                <td> '.$qr['TOTAL'].'  </td>
                <td> '.date('d/M/Y h:s A', strtotime($row['created'])).' </td>
                <td> '.$status.' </td>
                <td> <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_facebook_app'].'" href="'. get_smoothLink('index.php?tab1=fbapps&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_facebook_app'].'" href="'. get_smoothLink('index.php?tab1=fbapps&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a> </td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}
		if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-fbapps"><div class="load-container" id="more_fbapps">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 8)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		}
		else{
			$fbapps .= '<td colspan="9" class="center">'.$LNG['no_apps'].'!</td>';
		}
		
		return array($fbapps,$more);
	}
	
	function deleteFBApp($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `fbapps` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function getFBApp($id) {
		
		$query = "SELECT * FROM `fbapps` WHERE `id` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
	
	function actionFBApp($id,$status) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("UPDATE `fbapps` SET `status` = '$status' WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
}

class addFBApp {
	public $db; 					
	public $url; 					
	public $name;				
	public $appID;						
	public $secretID;						
	public $status;					
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function verify_if_quiz_exist() {
		$query = sprintf("SELECT `name` FROM `fbapps` WHERE `name` = '%s'", $this->db->real_escape_string($this->name));
		$result = $this->db->query($query);
		
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if($this->verify_if_quiz_exist() !== 0) {
			$error[] .= $LNG['fbapp_exist'];
		}
		if(empty($this->name) && empty($this->appID) && empty($this->appSecretID)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 5) {
			$error[] .= $LNG['name_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		$query = sprintf("INSERT INTO `fbapps` (`name`, `appID`, `appSecretID`, `created`, `status`) VALUES ('%s', '%s', '%s', now(), '%s');", $this->db->real_escape_string($this->name), $this->db->real_escape_string($this->appID), $this->db->real_escape_string($this->secretID), $this->db->real_escape_string($this->status));
		$this->db->query($query);
	}
}

class editFBApp {
	public $db; 					
	public $url; 					
	public $name;				
	public $appID;					
	public $secretID;					
	public $status;		
	public $id;	
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		
		if(empty($this->name) && empty($this->appID) && empty($this->secretID)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 5) {
			$error[] .= $LNG['name_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		$query = sprintf("UPDATE `fbapps` SET `name` = '%s', `appID` = '%s', `appSecretID` = '%s', `status` = '%s' WHERE `id` = '%s';", $this->db->real_escape_string($this->name), $this->db->real_escape_string($this->appID), $this->db->real_escape_string($this->secretID), $this->db->real_escape_string($this->status), $this->db->real_escape_string($this->id));
		$this->db->query($query);
	}
}

class managePages {
	public $db;	
	public $url;
	public $admin_url;
	public $per_page;
	
	function getPages() {
		global $LNG,$settings,$TMPL,$DATA;
			if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
		$query = sprintf("SELECT * FROM `pages` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$pages = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			if($row['status'] == 1){
			$status = '<span class="status-enable"><a href="'. get_smoothLink('index.php?tab1=pages&status=disable&id='.$row['id']).'"><span class="label label-sm label-success">'.$LNG['published'].'</span></a></span>';	
			}
			else{
			$status = '<span class="status-disable"><a href="'. get_smoothLink('index.php?tab1=pages&status=enable&id='.$row['id']).'"><span class="label label-sm label-danger">'.$LNG['draft'].'</span></a></span>';		
			}
		    $pages .= '
            <tr class="'.$class.'">
                <td> '. $row['id'] .' </td>
                <td> '.$row['name'].'  </td>
                <td> '.date('d/M/Y h:s A', strtotime($row['created'])).' </td>
                <td> '.$status.' </td>
                <td> <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_page'].'" href="'. get_smoothLink('index.php?tab1=pages&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_page'].'" href="'. get_smoothLink('index.php?tab1=pages&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a> </td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}
		if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-pages"><div class="load-container" id="more_pages">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 7)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		}
		else{
			$pages .= '<td colspan="9" class="center">'.$LNG['no_pages'].'!</td>';
		}
		
		return array($pages,$more);
	}
	
	function deletePage($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `pages` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function getPage($id) {
		
		$query = "SELECT * FROM `pages` WHERE `id` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
	
	function actionPage($id,$status) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("UPDATE `pages` SET `status` = '$status' WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
}

class addPage {
	public $db; 					
	public $url; 					
	public $name;				
	public $content;						
	public $status;					
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function verify_if_quiz_exist() {
		$query = sprintf("SELECT `name` FROM `pages` WHERE `name` = '%s'", $this->db->real_escape_string(strtolower($this->name)));
		$result = $this->db->query($query);
		
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if($this->verify_if_quiz_exist() !== 0) {
			$error[] .= $LNG['page_exist'];
		}
		if(empty($this->name) && empty($this->content)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 5) {
			$error[] .= $LNG['name_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		$slug = seoname($this->name);
		$query = sprintf("INSERT INTO `pages` (`name`, `slug`, `content`, `views`, `created`, `status`) VALUES ('%s', '%s', '%s', '0', now(), '%s');", $this->db->real_escape_string($this->name), $this->db->real_escape_string($slug), $this->db->real_escape_string($this->content), $this->db->real_escape_string($this->status));
		$this->db->query($query);
	}
}

class editPage {
	public $db; 					
	public $url; 					
	public $name;				
	public $content;					
	public $status;		
	public $id;	
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		
		if(empty($this->name) && empty($this->url) && empty($this->image) && empty($this->slug)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 5) {
			$error[] .= $LNG['name_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		$slug = seoname($this->name);
		$query = sprintf("UPDATE `pages` SET `name` = '%s', `slug` = '%s', `content` = '%s', `status` = '%s' WHERE `id` = '%s';", $this->db->real_escape_string($this->name), $this->db->real_escape_string($slug), $this->db->real_escape_string($this->content), $this->db->real_escape_string($this->status), $this->db->real_escape_string($this->id));
		$this->db->query($query);
	}
}

class manageLanguages {
	public $db;			
	public $url;		
	public $admin_url;
	public $per_page;
	
	function getLanguages($start) {
		global $LNG,$settings,$TMPL,$DATA;
			if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
		$query = sprintf("SELECT * FROM `languages` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$languages = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			$user = getUserData_ID($row['uid']);
			
			if($row['status'] == 1){
			$status = '<span class="status-enable"><a href="'. get_smoothLink('index.php?tab1=languages&status=disable&id='.$row['id']).'"><span class="label label-sm label-success">'.$LNG['active'].'</span></a></span>';	
			}
			else{
			$status = '<span class="status-disable"><a href="'. get_smoothLink('index.php?tab1=languages&status=enable&id='.$row['id']) .'"><span class="label label-sm label-danger">'.$LNG['activate'].'</span></a></span>';		
			}
		    $languages .= '
            <tr class="odd gradeX">
                <td> '.$row['id'].' </td>
                <td> '.$row['name'].' </td>
                <td> '.date('d/M/Y h:s A', strtotime($row['created'])).' </td>
                <td> '.$status.' </td>
                <td>
                    <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_language'].'" href="'. get_smoothLink('index.php?tab1=languages&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_language'].'" href="'. get_smoothLink('index.php?tab1=languages&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a>
				</td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-languages"><div class="load-container" id="more_languages">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 5)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		
		}
		else{
			$languages .= '<tr>';
			$languages .= '<td colspan="9" class="center">'.$LNG['no_languages'].'!</td>';
			$languages .= '</tr>';
		}
		
		// Return the array set
		return array($languages,$more);
	}
	
	
	function getLang($id) {
		
		$query = "SELECT * FROM `languages` WHERE `id` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
	
	function update($id){
		$query = sprintf("SELECT * FROM `languages` WHERE `id` != '%s'", $this->db->real_escape_string($id));
		$result = $this->db->query($query);
		while($row = $result->fetch_array()){
			$q = "UPDATE `languages` SET `status` = '0' WHERE `id` != '{$this->db->real_escape_string($id)}'";
			$qq = $this->db->query($q);
		}
	}
	
	function actionLang($id,$status) {
		$this->update($id);
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("UPDATE `languages` SET `status` = '$status' WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function deleteLanguage($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `languages` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function getFiles($currentlang = null){
			global $DATA, $LNG, $settings;
		if($handle = opendir($DATA['root_path'].'/languages/')) {
			
			$output = '';
			while(false !== ($lang = readdir($handle))) {
				// Exclude ., ..,
				if($lang != '.' && $lang != '..') {
					
					$name = str_replace('.php','',$lang);
					
					if($currentlang == 'languages/'.$lang) {
						$state = ' selected="selected"';
					} else {
						$state = '';
					}
									
					
					$output .= '<option value="languages/'.$lang.'"'.$state.'>'.ucfirst($name) .'</option>';
				}
			}

			closedir($handle);
			return $output;
		}
	}
	
}

class addLang {
	public $db; 					
	public $url; 					
	public $name;				
	public $file;				
	public $status;		
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$this->update();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $LNG[$err]); 
			}
		}
		return $x;		
	}
	
	function verify_if_quiz_exist() {
		$query = sprintf("SELECT `name` FROM `languages` WHERE `name` = '%s'", $this->db->real_escape_string(strtolower($this->name)));
		$result = $this->db->query($query);
		
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if($this->verify_if_quiz_exist() !== 0) {
			$error[] .= 'language_exist';
		}
		if(empty($this->name)) {
			$error[] .= 'fields_required';
		}
		if(strlen($this->name) <= 3) {
			$error[] .= 'name_too_short';
		}
		
		return $error;
	}
	
	function query() {
		$query = sprintf("INSERT INTO `languages` (`name`, `path`, `status`, `created`) VALUES ('%s', '%s', '%s', now());", $this->db->real_escape_string($this->name), $this->db->real_escape_string($this->file), $this->db->real_escape_string($this->status));
		$this->db->query($query);
	}
	
	function update(){
		$query = sprintf("SELECT * FROM `languages` WHERE `name` != '%s'", $this->db->real_escape_string($this->name));
		$result = $this->db->query($query);
		while($row = $result->fetch_array()){
			$q = "UPDATE `languages` SET `status` = '0' WHERE `name` != '{$this->db->real_escape_string($this->name)}'";
			$qq = $this->db->query($q);
		}
	}
}

class editLang {
	public $db; 					
	public $url; 					
	public $name;				
	public $file;				
	public $status;	
	public $id;	
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$this->update();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		
		if(empty($this->name)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->name) <= 5) {
			$error[] .= $LNG['name_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		$query = sprintf("UPDATE `languages` SET `name` = '%s', `path` = '%s', `status` = '%s' WHERE `id` = '%s';", $this->db->real_escape_string($this->name), $this->db->real_escape_string($this->file), $this->db->real_escape_string($this->status), $this->db->real_escape_string($this->id));
		$this->db->query($query);
	}
	
	function update(){
		$query = sprintf("SELECT * FROM `languages` WHERE `name` != '%s'", $this->db->real_escape_string($this->name));
		$result = $this->db->query($query);
		while($row = $result->fetch_array()){
			$q = "UPDATE `languages` SET `status` = '0' WHERE `name` != '{$this->db->real_escape_string($this->name)}'";
			$qq = $this->db->query($q);
		}
	}
}

class manageLibrary {
	public $db;			
	public $url;		
	public $admin_url;
	public $per_page;
	
	function getLibraries($start) {
		global $LNG,$settings,$TMPL,$DATA;
		if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
	    $query = sprintf("SELECT * FROM `multImgs` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$apps = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			$qs = $this->db->query("SELECT * FROM `multImgs` WHERE `qid` = '".$row['qid']."' GROUP BY `image` ORDER BY `id` DESC");
			$images = $qs->num_rows;
			$qa = $this->db->query("SELECT `name` FROM `qapps` WHERE `id` = '".$row['qid']."'");
			$qapp = $qa->fetch_assoc();
			if($row['imgFor'] == 1){
				$type = $LNG['as_background'];
			}
			else{
				$type = $LNG['as_image'];
			}
			if($row['imgData'] == 1){
				$gender = 'Female';
			}
			else{
				$gender = 'Male';
			}
		    $apps .= '
            <tr class="'.$class.'">
                <td> '.$row['id'].' </td>
                <td> '.$qapp['name'].' </td>
                <td> '.$type.' </td>
                <td> '.date('d/M/Y h:s A', strtotime($row['created'])).' </td>
                <td class="center">
                    <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_app'].'" href="'. get_smoothLink('index.php?tab1=library&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_app'].'" href="'. get_smoothLink('index.php?tab1=library&delete='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a>
				</td>
            </tr>';
			$last = $row['id'];
			++$i;
		}
		if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-library"><div class="load-container" id="more_library">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 4)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		
		}
		else{
			$apps .= '<tr>';
			$apps .= '<td colspan="9" class="center">'.$LNG['no_apps'].'!</td>';
			$apps .= '</tr>';
		}
		
		// Return the array set
		return array($apps,$more);
	}
		
	function getLibrary($id) {
		
		$query = "SELECT * FROM `multImgs` WHERE `id` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
		
	function getApps($id) {
		$selected = '';
		$output = '';
		$query = "SELECT * FROM `qapps` WHERE `status` = '1' ORDER BY `id` DESC ";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			while($app = $result->fetch_array()){
				if($app['id'] == $id){
					$selected = ' selected="selected"';
				}
				else{
				$selected = '';	
				}
				$output .= '<option'.$selected;	
				$output  .= ' value="'.$app['id'].'">';
				$output .= $app['name'];
				$output .= '</option>';
			}

			return $output;
		} else {
			return false;
		}
	}
	
	function deleteLibrary($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `multImgs` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
}

class addLibrary {
	public $db; 					
	public $url; 					
	public $appID;				
	public $title;			
	public $image;			
	public $type;			
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) {  
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $LNG[$err]); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if(empty($this->title)) {
			$error[] .= 'fields_required';
		}
		
		return $error;
	}
	
	function query() {
		$query = sprintf("INSERT INTO `multImgs` (`qid`, `image`, `imgFor`, `imgTitle`, `created`) VALUES ('%s', '%s', '%s', '%s', now());", $this->db->real_escape_string($this->appID), $this->db->real_escape_string($this->image), $this->db->real_escape_string($this->type), $this->db->real_escape_string($this->title));
		$this->db->query($query);
	}
	
}

class editLibrary {
	public $db; 					
	public $url; 					
	public $appID;				
	public $title;			
	public $image;	
	public $id;	
	public $type;	
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		
		if(empty($this->title)) {
			$error[] .= $LNG['all_fields_required'];
		}
		
		return $error;
	}
	
	function query() {
		$query = sprintf("UPDATE `multImgs` SET `imgTitle` = '%s', `imgFor` = '%s', `image` = '%s', `qid` = '%s' WHERE `id` = '%s';", $this->db->real_escape_string($this->title), $this->db->real_escape_string($this->type), $this->db->real_escape_string($this->image), $this->db->real_escape_string($this->appID), $this->db->real_escape_string($this->id));
		$this->db->query($query);
	}
	
}

class manageAds {
	public $db;	
	public $url;
	public $admin_url;
	public $per_page;
	
	function getAds($start) {
		global $LNG,$settings,$TMPL,$DATA;
		if($start == 0) {
			$start = '';
			$i = 0;
		} else {
			$i = 1;
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\'';
		}
	    $query = sprintf("SELECT * FROM `ads` %s ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($this->per_page + 1));
	
		$result = $this->db->query($query);
		$count = $result->num_rows;
		if($count > 0){
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		$ads = '';
		
		foreach($rows as $row) {
			if($i%2 == 1){
			 $class = 'odd';
			}
			else{
			 $class = 'even';
			}
			
			$user = getUserData_ID($row['uid']);
			
			if($row['status'] == 1){
			$status = '<span class="status-enable"><a href="'. get_smoothLink('index.php?tab1=ads&status=disable&id='.$row['id']).'"><span class="label label-sm label-success">'.$LNG['active'].'</span></a></span>';	
			}
			else{
			$status = '<span class="status-disable"><a href="'. get_smoothLink('index.php?tab1=ads&status=enable&id='.$row['id']) .'"><span class="label label-sm label-danger">'.$LNG['activate'].'</span></a></span>';		
			}
			if($row['position'] == 1){
			$position = $LNG['ad_above_app_title'];
			}
			elseif($row['position'] == 2){
			$position = $LNG['ad_below_app_title'];
			}
			elseif($row['position'] == 3){
			$position = $LNG['ad_above_app_share_box'];
			}
			elseif($row['position'] == 4){
			$position = $LNG['ad_above_app_comment_box'];
			}
			elseif($row['position'] == 5){
			$position = $LNG['ad_below_app_comment_box'];
			}
			elseif($row['position'] == 6){
			$position = $LNG['ad_sidebar_top'];
			}
			elseif($row['position'] == 7){
			$position = $LNG['ad_sidebar_bottom'];
			}
			elseif($row['position'] == 8){
			$position = $LNG['ad_in_header'];
			}
			elseif($row['position'] == 9){
			$position = $LNG['ad_in_footer'];
			}
		    $ads .= '
            <tr class="'.$class.'">
                <td> '.$row['id'].' </td>
                <td> '.$position.' </td>
                <td> '.$status.' </td>
                <td>
                    <a class="font-blue-chambray tooltips" data-original-title="'.$LNG['edit_ad'].'" href="'. get_smoothLink('index.php?tab1=ads&mode=edit&id='.$row['id']) .'"><i class="fa fa-pencil" aria-hidden="true"></i></a> / <a class="text-danger tooltips" data-original-title="'.$LNG['delete_ad'].'" href="'. get_smoothLink('index.php?tab1=ads&status=delete&id='.$row['id']) .'"><i class="fa fa-trash" aria-hidden="true"></i></a>
				</td>
            </tr>';
			
			$last = $row['id'];
			++$i;
		}
		if($loadmore) {
			$more  = '<tr class="load_more">
						<td colspan="9" align="center">
					<div class="more-ads"><div class="load-container" id="more_ads">
						<div class="load_more"><a class="btn btn-info btn-sm waves-effect waves-light" onclick="load_more('.$last.', 8)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div></td></tr>';
		}
		
		}
		else{
			$ads .= '<tr>';
			$ads .= '<td colspan="9" class="center">'.$LNG['no_advertisements'].'!</td>';
			$ads .= '</tr>';
		}
		
		// Return the array set
		return array($ads,$more);
	}
	
	function deleteAds($id) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("DELETE FROM `ads` WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function actionAd($id,$status) {
		// Prepare the statement to delete the user from the database
		$stmt = $this->db->prepare("UPDATE `ads` SET `status` = '$status' WHERE `id` = '{$this->db->real_escape_string($id)}'");

		// Execute the statement
		$stmt->execute();
		
		// Save the affected rows
		$affected = $stmt->affected_rows;
		
		// Close the statement
		$stmt->close();
		
		// If the user was returned
		if($affected) {
			return 1;
		} else {
			return 0;
		}
	}
	
	function getAd($id) {
		
		$query = "SELECT * FROM `ads` WHERE `id` = '".$this->db->real_escape_string($id)."'";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
			$row = $result->fetch_array();

			return $row;
		} else {
			return false;
		}
	}
	
	function getPositions(){
		$query = "SELECT `position` FROM `ads` ORDER BY `position` ASC";
		
		$result = $this->db->query($query);

		if($result->num_rows > 0) {
			
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
				return $rows;
			
		} else {
			return false;
		}
	}
}

class addAd{
	public $db; 					
	public $url; 					
	public $code;				
	public $status;				
	public $position;		
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function verify_if_quiz_exist() {
		$query = sprintf("SELECT `position` FROM `qapps` WHERE `position` = '%s'", $this->db->real_escape_string(strtolower($this->position)));
		$result = $this->db->query($query);
		
		return ($result->num_rows == 0) ? 0 : 1;
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		if($this->verify_if_quiz_exist() !== 0) {
			$error[] .= $LNG['ad_exist'];
		}
		if(empty($this->code) && empty($this->position) && empty($this->status)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->code) <= 5) {
			$error[] .= $LNG['code_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		$query = sprintf("INSERT INTO `ads` (`code`, `position`, `status`) VALUES ('%s', '%s', '%s');", $this->db->real_escape_string($this->code), $this->db->real_escape_string($this->position), $this->db->real_escape_string($this->status));
		$this->db->query($query);
	}
}

class editAd {
	public $db; 					
	public $url; 	
	public $id;					
	public $code;				
	public $position;					
	public $status;		
	
	function process() {
		global $LNG;

		$arr = $this->validate_values();
		if(empty($arr)) { 
			$this->query();
			$x = 1;
			
		} else { 
			foreach($arr as $err) {
				return notificationBox('alert-danger', $err); 
			}
		}
		return $x;		
	}
	
	function validate_values() {
		global $LNG;
		$error = array();
		
		
		if(empty($this->code) && empty($this->position) && empty($this->status)) {
			$error[] .= $LNG['all_fields_required'];
		}
		if(strlen($this->code) <= 5) {
			$error[] .= $LNG['code_too_short'];
		}
		
		return $error;
	}
	
	function query() {
		
		$query = sprintf("UPDATE `ads` SET `position` = '%s', `code` = '%s', `status` = '%s' WHERE `id` = '%s';", $this->db->real_escape_string($this->position), $this->db->real_escape_string($this->code), $this->db->real_escape_string($this->status), $this->db->real_escape_string($this->id));
		$this->db->query($query);
	}
}

class rss {
	var $feed;
	
	function rss($feed) 
	{
		$this->feed = $feed;
	}
  function parse() 
  {
    $rss = simplexml_load_file($this->feed); 
	
    $rss_split = array();
    foreach ($rss->channel->item as $item) {
      $title = (string) $item->title;
      $link   = 'https://www.phpfunaps.com';
   	  $description = (string) $item->description;
   	  $time = (string) $item->pubDate;
			
      $rss_split[] = '
								<li>
                                    <div class="col1">
                                        <div class="cont">
                                            <div class="cont-col1">
                                                <div class="label label-sm label-success">
                                                    <i class="fa fa-bell-o"></i>
                                                </div>
                                            </div>
                                            <div class="cont-col2">
                                                <div class="desc"> '.$title.' </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col2">
                                        <div class="date"> '.date('d M,Y',strtotime($time)).' </div> 
                                    </div>
                                </li>';
    }

    return $rss_split;
  }
  
  function display($numrows) 
  {
    $rss_split = $this->parse();
    $i = 0;
    while ( $i < $numrows ) 
	{
      $rss_data .= $rss_split[$i];
      $i++;
    }
    $trim = str_replace('', '',$this->feed);
    $user = str_replace('&lang=en-us&format=rss_200','',$trim);
    return $rss_data;
  }
}
?>