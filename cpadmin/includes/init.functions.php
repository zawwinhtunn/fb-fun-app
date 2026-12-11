<?php 
function getSettings() { 
	$querySettings = "SELECT * from `settings`";
	return $querySettings;
}
function loadplugins(){
	return false;
}
function check_install_file_exist(){
global $settings;
	if (file_exists('../install')) {
		$msg = '<b>Urgent:</b> Install folder detected at <b>'.$settings['site_url'].'/install</b>. Remove the install folder for security reasons.';
	}
return $msg;
}

function getLanguage() {
	global $DATA, $db;
	
	$lq = "SELECT * FROM `languages` WHERE `status` = '1' LIMIT 0,1";
	$query1 = mysqli_query($db,$lq);
	$language = mysqli_fetch_array($query1);
	$url = $DATA['root_path'].'/'.$language['path'];
	return $url;
}

function notificationBox($type, $message) {
        return '<div class="col-xs-12">
			<div class="notification-box alert '.$type.' display-show">
				<p>'.$message.'</p>
			</div></div>';
}

function getAppName($id){
	global $DATA,$settings,$db;
	if(!empty($id)){
	$q = "SELECT `name` FROM `qapps` WHERE `id` = '$id'";
	$query = mysqli_query($db,$q);
	$result = mysqli_fetch_assoc($query);
	return $result['name'];
	}
}

function breadcrumb(){
	return false;
}

function sidebar_menu(){
	global $db,$TMPL,$DATA,$LNG,$settings,$verify;
	if($verify['username'] != ''){
	$plugin_menu = '';
	$plugins = loadPlugins($db);
	
	$skin = new skin('shared/main_sidebar'); $menu = '';
		
	$TMPL_old = $TMPL; $TMPL = array();
	$TMPL['url'] = $settings['site_url'];
	$TMPL['theme_url'] = $DATA['theme_url'];
	if($verify['role'] == 1){
	$sitemenu = array(	
			'tab1=dashboard'	  => array($LNG['admin_menu_dashboard'],'mdi-view-dashboard','','dashboard',''),
			'tab1=apps'		      => array($LNG['admin_menu_apps'],'mdi-puzzle',
										array(''    => $LNG['manage_apps'],					            
											  'add'     => $LNG['add_new']
										 ),
									 'apps', ''),
			'tab1=library'	      => array($LNG['admin_menu_library'],'mdi-folder-multiple-image',
			                              array('' => $LNG['manage_library'],
										        'add' => $LNG['add_new']
										   ),
			                         'library', ''),
			'tab1=players'		  => array($LNG['admin_menu_players'],'mdi-gamepad-variant','','players',''),
			'tab1=pages'	      => array($LNG['admin_menu_pages'],'mdi-library-books',
										array('' => $LNG['manage_pages'], 
											  'add' => $LNG['add_new']
										 ),
									 'pages', $LNG['admin_menu_pages']),					
	);
	$sitemenu2 = array(
			'tab1=mthemes'		  => array($LNG['admin_menu_themes'],'mdi-brush', '', 'mthemes', $LNG['admin_menu_themes_plugins_heading']),
	        'tab1=plugins'	      => array($LNG['admin_menu_plugins'],'mdi-power-plug',
											array(''  => $LNG['manage_plugins'],
										         'add' => $LNG['add_new']
										   ),'plugins', ''),					
	        'tab1=fbapps'	      => array($LNG['admin_menu_fbapps'],'mdi-facebook',
											array(''  => $LNG['manage_facebook_apps'],
										         'add' => $LNG['add_new']
										   ),'fbapps', ''),							   
			'tab1=ads'		      => array($LNG['admin_menu_advertisement'],'mdi-currency-usd ','','ads',$LNG['admin_menu_extra_heading']),
			'tab1=users'		  => array($LNG['admin_menu_users'],'mdi-account-multiple','','users',$LNG['admin_users_heading']),
			'tab1=auths'		  => array($LNG['admin_menu_admins'],'mdi-account-key',
										array(
											'' => $LNG['manage_admins'], 
											'add' => $LNG['add_new']
										)
									,'auths',''),					
			'tab1=backupdb'	      => array($LNG['admin_menu_backupdb'],'mdi-buffer','','backupdb', $LNG['admin_menu_system_tools']),
			'tab1=update'	      => array($LNG['admin_menu_update'],'mdi-cloud-download','','update', ''),
			'tab1=languages'	  => array($LNG['admin_menu_languages'],'mdi-google-translate',
			                              array('' => $LNG['manage_languages'],
										        'add' => $LNG['add_language']
										   ),
			                         'languages', $LNG['admin_menu_settings_heading']),
			'tab1=settings'	      => array($LNG['admin_menu_settings'],'mdi-wrench',
                                           array('general'  => $LNG['general'],
										         'facebook' => $LNG['facebook'],
										         
										   ),			
			                         'settings',''),
			'tab1=help'		      => array($LNG['admin_menu_help'],'mdi-help-circle','','help', $LNG['admin_menu_support_heading']),
			'tab1=support'		  => array($LNG['admin_menu_support'],'mdi-verified','','support',''),
			);
		}elseif($verify['role'] == 2){
			$menu = array(	
			'tab1=dashboard'	  => array($LNG['admin_menu_dashboard'],'mdi-view-dashboard','','dashboard',''),
			'tab1=apps'		      => array($LNG['admin_menu_apps'],'mdi-puzzle',
										array('' => $LNG['manage_apps'], 
											  'add' => $LNG['add_new']
										 ),
									 'apps', $LNG['admin_menu_apps_heading']),
			'tab1=library'	      => array($LNG['admin_menu_library'],'mdi-folder-multiple-image',
			                              array('' => $LNG['manage_library'],
										        'add' => $LNG['add_new']
										   ),
			                         'library', ''),
			'tab1=help'		      => array($LNG['admin_menu_help'],'mdi-help-circle','','help', $LNG['admin_menu_support_heading']),
			'tab1=support'		  => array($LNG['admin_menu_support'],'mdi-verified','','support',''),
			);
		}
	
	$i = 1;
	if(is_array($plugins_menu) || is_object($plugins_menu)){
	foreach($plugins as $plugin){
		if(has_plugin($plugin['slug'])){
			$plugins_menu = plugin($plugin['slug'], '', 1, 0, 'menu');
			if(is_array($plugins_menu) || is_object($plugins_menu)){
			foreach($plugins_menu as $plugin_menu){
			$menu1 = array_filter(array_merge($sitemenu,$plugin_menu));
			$menu2 = array_filter(array_merge($menu1,$sitemenu2));
			}
			$menuOutput = 1;
			}
			else{
			$menuOutput = 0;
			}
		}
		else{
			$menuOutput = 0;
		}
	}
	}
	if($menuOutput == 1){
		$menu = $menu2;
	}
	else{
		if($verify['role'] == 1){
		$menu = array_filter(array_merge($sitemenu,$sitemenu2));
		}
	}
	if($menu){
	foreach($menu as $link => $title) {
		$class = '';
		$submenu = '';
		if($link == 'tab1='.$_GET['tab1'] || $link == $_GET['tab1']) {
			$class = ' class="current active"';
		}
		
		$is_menu    = (is_array($title[2]) ? 1 : 0);
		$is_heading = (!empty($title[4]) ? 1 : 0);
		
		 if($is_menu) {
			$class_inner = ' parent-item js__control';
			$submenu .= '<ul class="sub-menu js__content">';
			
			foreach($title[2] as $sub_url => $sub_title) {
				
				if($sub_url == $_GET['tab1'] && empty($_GET['tab2'])){
					$sclass = 'current';
					$submenu .= '<li class="'.$sclass.'">
							<a href="'.get_smoothLink('index.php?tab1='.$sub_url).'"><span>'.$sub_title.'</span></a>
					</li>';
				}
				elseif($sub_url == $_GET['tab2'] && !empty($_GET['tab2'])) {
					$sclass = 'current';
					$submenu .= '<li class="'.$sclass.'">
						<a href="'.get_smoothLink('index.php?'.$link.'&tab2='.$sub_url).'"><span>'.$sub_title.'</span></a>
					</li>';
				}
				else{
					$sclass = '';
					if(!empty($sub_url)) {
					$submenu .= '<li>
						<a href="'.get_smoothLink('index.php?'.$link.'&tab2='.$sub_url).'"><span>'.$sub_title.'</span></a>
					</li>';
					}
					else{
					$submenu .= '<li>
						<a href="'.get_smoothLink('index.php?'.$link).'"><span>'.$sub_title.'</span></a>
					</li>';
					}
					
				}
				
			}
			$submenu .= '</ul>';
			$link1 = '#';
			$arrow = ' <span class="menu-arrow fa fa-angle-down"></span>';
			$target = '';
		} 
		elseif($link == 'tab1=support'){
		$class_inner = '';
		$target = ' target="_blank"';	
		$link1  = 'https://phpfunapps.com/support/';
		$arrow = '';
		}
		elseif($link == 'tab1=help'){
		$class_inner = '';
		$target = ' target="_blank"';	
		$link1  = 'https://support.phpfunapps.com/';
		$arrow = '';
		}
		else{
			$class_inner = '';
			$arrow = '';
			$target = '';
			$link1 = get_smoothLink('index.php?tab1='.$title[3]);
		}
		$TMPL['menu'] .= '<li'.$class.'>
							 <a class="waves-effect'.$class_inner.'" href="'.$link1.'"'.$target.'><i class="menu-icon mdi '.$title[1].'"></i> <span>'.$title[0].'</span>'.$arrow.'</a>';
                            if($is_menu) {
		$TMPL['menu'] .=	$submenu;	 
						     }
		$TMPL['menu'] .=	'</li>';
	 
		$i++;
	}
	
	$menu = $skin->make();
		
	$TMPL = $TMPL_old; unset($TMPL_old);
	return $menu;
		}
	}
}

function get_header(){
	global $TMPL,$DATA,$LNG,$settings,$verify;
	
	    $skin = new skin('shared/user_header'); $header = '';
		
		$TMPL_old = $TMPL; $TMPL = array();
		
		$TMPL['admin_name'] = ucfirst($verify['name']);
	
	    $TMPL['url'] = $settings['site_url'];
	    $TMPL['admin_url'] = $DATA['admin_url'];
	    $TMPL['theme_url'] = $DATA['theme_url'];
		$links = '<li>
                <a href="'.get_smoothLink('index.php?tab1=auths&tab2=profile').'">
					'.$LNG['my_profile'].'
				</a>
            </li>';
        if($verify['role'] != 2){
         $links .= '<li>
                <a href="'.get_smoothLink('index.php?tab1=settings').'">
					'.$LNG['admin_menu_settings'].'
				</a>
           </li>';
			}  
		$TMPL['menu_links'] = $links;
		$TMPL['logout_url'] = get_smoothLink('index.php?tab1=logout');
		
		
		$header = $skin->make();
		
	    $TMPL = $TMPL_old; unset($TMPL_old);
		return $header;
}

function getActivityFeed(){
	global $db,$settings,$DATA;
	$output = '';
	$ex = '';
	$class = '';
	$i = 1;
	$q1 = "SELECT players.id, players.qid, players.fbid, players.created, users.fb_id, users.first_name, users.last_name, qapps.id, qapps.name, qapps.url FROM `players` INNER JOIN `users` ON players.fbid = users.fb_id INNER JOIN `qapps` ON players.qid = qapps.id ORDER BY players.id DESC LIMIT 0,5";
	$query = mysqli_query($db,$q1);
	while($row = mysqli_fetch_array($query)){
	$time = strtotime($row['created']);
	if($i == 1){
		$class = 'orange';
		$ex = '';
	}
	elseif($i == 2){
		$class = 'primary';
		$ex = '';
	}
	elseif($i == 3){
		$class = 'success';
		$ex = '';
	}
	elseif($i == 4){
		$class = 'info';
		$ex = '';
	}
	elseif($i == 5){
		$class = 'danger';
		$ex = '<div class="last-dot bg-'.$class.'"></div>';
	}
	else{
		$class = 'primary';
		$ex = '';
	}
	
	$output .= '
						<div class="activity-item">
							<div class="bar bg-'.$class.'">
								<div class="dot bg-'.$class.'"></div>
								'.$ex.'
								<!-- /.dot -->
							</div>
							<!-- /.bar -->
							<div class="content">
								<div class="date">'.time_stamp($time).' </div>
								<!-- /.date -->
								<div class="text">
									<span class="text-'.$class.'">'.$row['first_name'].'</span> Played <a href="'.$row['url'].'" target="_blank">'.$row['name'].'</a> App
								</div>
								<!-- /.text -->
							</div>
							<!-- /.content -->
						</div>
						<!-- /.activity-item -->';
						$i++;
	}
	return $output;
}

function getUserData_ID($id){
	global $db;
	$q = $db->query("SELECT * FROM `users` WHERE `id` = '$id'");
	if($q->num_rows > 0){
	$result = $q->fetch_array();
	return $result;
	}
	else{
		return 0;
	}
}

function get_totalApps(){
	global $db;
	$q = $db->query("SELECT COUNT(*) AS NUM FROM `qapps`");
	if($q->num_rows > 0){
	$result = $q->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_activeApps(){
	global $db;
	$q = $db->query("SELECT COUNT(*) AS NUM FROM `qapps` WHERE `status` = '1'");
	if($q->num_rows > 0){
	$result = $q->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_totalViews(){
	global $db;
    $q = $db->query("SELECT COUNT(*) AS NUM FROM `stats`");
	if($q->num_rows > 0){
	$result = $q->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_totalComments(){
	global $db;
	
	$count = 0;
	return $count;
}

function get_totalLikes(){
	global $db;
	$count = 0;
	return $count;
} 

function get_totalPlayers(){
	global $db;
	$q = "SELECT COUNT(*) AS NUM FROM `players` WHERE 1 = 1";
	$query = mysqli_query($db,$q);
	if($query->num_rows > 0){
	$result = $query->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_todayPlayers(){
	global $db;
	$q = "SELECT COUNT(*) AS NUM FROM `players` WHERE `created` LIKE '".date('Y-m-d', time())."%'";
	$query = mysqli_query($db,$q);
	if($query->num_rows > 0){
	$result = $query->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_todayUsers(){
	global $db;
	$q = "SELECT COUNT(*) AS NUM FROM `users` WHERE `created` LIKE '".date('Y-m-d', time())."%'";
	$query = mysqli_query($db,$q);
	if($query->num_rows > 0){
	$result = $query->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_totalUsers(){
	global $db;
	$q = "SELECT COUNT(*) AS NUM FROM `users` WHERE 1 = 1";
	$query = mysqli_query($db,$q);
	if($query->num_rows > 0){
	$result = $query->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_totalShares(){
	global $db;
	$q = "SELECT COUNT(share) AS NUM FROM `players` WHERE 1 = 1 AND `share` = '1'";
	$query = mysqli_query($db,$q);
	if($query->num_rows > 0){
	$result = $query->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function get_OnlineUsers(){
	global $db;
	$q = "SELECT COUNT(*) AS NUM FROM `users` WHERE 1 = 1";
	$query = mysqli_query($db,$q);
	if($query->num_rows > 0){
	$result = $query->fetch_array();
	$count = $result['NUM'];
	return $count;
	}
	else{
		return 0;
	}
}

function update($table){
	global $db;
	$s = $db->query("SELECT * FROM `".$table."` ");
	while($sr = $s->fetch_array()){
		$newtime = date('Y-m-d',$sr['created']);
		$u = "UPDATE `".$table."` SET `created` = '".$newtime."'";
		$uq = mysqli_query($db,$u);
		if($uq == true){
			$r = 1;
		}
		else{
			$r = 0;
		}
	}
	return $r;
}

function total_Users($id){
	global $db;
		$q = $db->query("SELECT COUNT(*) AS NUM FROM `players` WHERE `qid` = '$id'");
		if($q->num_rows > 0){
		$result = $q->fetch_array();
		$count = $result['NUM'];
		return $count;
		}
		else{
			return 0;
		}
}

function get_urldomain($url){
  $pieces = parse_url($url);
  $domain = isset($pieces['host']) ? $pieces['host'] : '';
  if (preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs)) {
    return $regs['domain'];
  }
  return false;
}

function GetDailyRStatics($day) {
    global $db;
    $year = date("Y");
    $month = date("m");
    $date = date("d");
	$q = "SELECT COUNT(*) as count FROM `stats` WHERE `fdate` != `date` AND `date` LIKE '{$year}-{$month}-{$date}' AND `day` = '$day'";   
	$result = $db->query($q);
	if($result->num_rows > 0){
	$fetched_data = $result->fetch_array();
	$count = $fetched_data['count'];
	return $count;
	}
	else{
		return 0;
	}
}

function GetDailyNStatics($day) {
    global $db;
    $year = date("Y");
    $month = date("m");
	$q = "SELECT COUNT(*) as count FROM `stats` WHERE `fdate` LIKE '{$year}-{$month}%' AND `fday` = '$day'";   
    $result = $db->query($q);
	if($result->num_rows > 0){
	$fetched_data = $result->fetch_array();
	$count = $fetched_data['count'];
	return $count;
	}
	else{
		return 0;
	}
}

function GetDailyShare($day) {
    global $db;
    $year = date("Y");
    $month = date("m");
	$q = "SELECT COUNT(*) as count FROM `players` WHERE `share` = '1' AND `created` LIKE '{$year}-{$month}-{$day}'";   
	$result = $db->query($q);
	if($result->num_rows > 0){
	$fetched_data = $result->fetch_array();
	$count = $fetched_data['count'];
	return $count;
	}
	else{
		return 0;
	}
}

function GetDailyPlayers($day) {
    global $db;
    $year = date("Y");
    $month = date("m");
	$q = "SELECT COUNT(*) as count FROM `players` WHERE `created` LIKE '{$year}-{$month}-{$day}'";   
   $result = $db->query($q);
	if($result->num_rows > 0){
	$fetched_data = $result->fetch_array();
	$count = $fetched_data['count'];
	return $count;
	}
	else{
		return 0;
	}
}

function GetDailyUsers($day) {
    global $db;
    $year = date("Y");
    $month = date("m");
	$q = "SELECT COUNT(*) as count FROM `users` WHERE `created` LIKE '{$year}-{$month}-{$day}'";   
    $result = $db->query($q);
	if($result->num_rows > 0){
	$fetched_data = $result->fetch_array();
	$count = $fetched_data['count'];
	return $count;
	}
	else{
		return 0;
	}
}

function GetDailyApps($day) {
    global $db;
    $year = date("Y");
    $month = date("m");
	$q = "SELECT COUNT(*) as count FROM `qapps` WHERE `created` LIKE '{$year}-{$month}-{$day}'";   
    $result = $db->query($q);
	if($result->num_rows > 0){
	$fetched_data = $result->fetch_array();
	$count = $fetched_data['count'];
	return $count;
	}
	else{
		return 0;
	}
}

function upload_photo( $__FILE,$type = null ){
		global $db, $DATA, $settings, $verify;
		
		$image_ext = array(
	    'image/png',
	    'image/jpg',			
	    'image/jpeg',
	    'image/gif'
        );
		
		if($verify['username'] != ''){	
			if(in_array($__FILE['type'], $image_ext)){
	            switch($__FILE['type']){
	    	        case "image/gif":
	    		        $__TYPE = 'gif'; 
	    		        break;
	                case "image/jpeg":
	    	        case "image/jpeg":
	    	        case "image/jpg":
	    		        $__TYPE = 'jpg';
	    	        	break;
	                case "image/png":
	    	        case "image/x-png":
	    		        $__TYPE = 'png';
	    	        	break;
  	            }
				$__rand01 = rand(55000, 90000);
				$__rand02 = rand(10000, 50000);
				$year = date('Y');
				$month = date('m');
				$day = date('d');
				$__NEW_NAME = $__rand01.'7'.time().'7'.$__rand02.'.'.$__TYPE;
				if($type == 1){
				if (!file_exists($DATA['root_path'] . '/uploads/media/'. $year  .'/'. $month.'/'. $day)){
					mkdir($DATA['root_path'] . '/uploads/media/'. $year  .'/'. $month.'/'. $day, 0755, true);	
				}
				$dir = $DATA['root_path'] . '/uploads/media/'. $year  .'/'. $month.'/'. $day.'/'.$__NEW_NAME;
				$DIR = '/uploads/media/'. $year  .'/'. $month.'/'. $day.'/'.$__NEW_NAME;
				}
				else{
				if (!file_exists($DATA['root_path'] . '/uploads/'. $year  .'/'. $month.'/'. $day)){
					mkdir($DATA['root_path'] . '/uploads/'. $year  .'/'. $month.'/'. $day, 0755, true);	
				}
				$dir = $DATA['root_path'] . '/uploads/'. $year  .'/'. $month.'/'. $day.'/'.$__NEW_NAME;
				$DIR = '/uploads/'. $year  .'/'. $month.'/'. $day.'/'.$__NEW_NAME;	
				}
			    if(move_uploaded_file($__FILE['tmp_name'], $dir)){					
					    
				    $rtn = array(
				        'status' => true,
						'img' => $DIR
				    );
				}else{
				    $rtn = array(
				        'status' => false,
						'message' => 'MOVE-ERROR'
				    );	
					}
			}else{
			    $rtn = array(
				    'status' => false,
					'message' => 'TYPE-ERROR'
				);	
              }  				
		}else{
			$rtn = array(
			    'status' => false,
			    'message' => 'IDENT-ERROR'
	        );
		}
        return $rtn;		
	} 

function rand_string( $length ) {
$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
return substr(str_shuffle($chars),0,$length);
}

function send_email($data = array()){
	global $settings,$DATA,$LNG;
	$type = $data['type'];
	$to = $data['email'];
	$name = $data['name'];
	$password = $data['password'];
	$role = $data['role'];
	if($role == 1){
		$r = $LNG['master_admin'];
	}
	else{
		$r = $LNG['editor'];
	}
	$username = $data['username'];
	$from = $settings['support_email'];
	$fromname = $settings['title'];
	if($type == 'newpassword'){
	$subject = $settings['title'].' [New Admin Login Password]';
	$message  = 'Hi,'.$username."<br/><br/>";
	$message .= 'Here is your new admin login password.'."<br/><br/>";
	$message .= '<strong>Login Url:</strong> '.$settings['site_url'].'/'.$DATA['admin_url'].'/'."<br/>";
	$message .= '<strong>Username:</strong> '.$username."<br/>";
	$message .= '<strong>Password:</strong> '.$password;
	}
	if($type == 'newadmin'){
	$subject = $settings['title'].' [New Admin Login Details]';
	$message  = 'Hi,'.$name."<br/><br/>";
	$message .= 'Here is your admin login details.'."<br/><br/>";
	$message .= '<strong>Login Url:</strong> '.$settings['site_url'].'/'.$DATA['admin_url'].'/'."<br/>";
	$message .= '<strong>Username:</strong> '.$username."<br/>";
	$message .= '<strong>Password:</strong> '.$password."<br/>";
	$message .= '<strong>Role:</strong> '.$r."<br/><br/>";
	}
	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	$headers .= 'From: '.$fromname.' <'.$from.'>' . "\r\n" .
		'Reply-To: '.$from . "\r\n" .
		'X-Mailer: PHP/' . phpversion();
	return @mail($to, $subject, $message, $headers);
}
	
function get_smoothLink($query='') {
    global $DATA, $settings;
    if ($settings['smooth_links'] == 0) {
        $query = preg_replace(
            array(
                '/^index\.php\?tab1=([^\/]+)&tab2=([^\/]+)$/i',
                '/^index\.php\?tab1=([^\/]+)&mode=([^\/]+)&id=([^\/]+)$/i',
                '/^index\.php\?tab1=installer&type=([^\/]+)&tab2=([^\/]+)&f=([^\/]+)$/i',
				 '/^index\.php\?tab1=installer&type=([^\/]+)&tab2=([^\/]+)$/i',
                '/^index\.php\?tab1=([^\/]+)$/i',
                '/^index\.php\?tab1=login&m=([^\/]+)$/i',
                '/^index\.php\?tab1=recover&m=([^\/]+)$/i'
            ), 
            array(
                $settings['site_url'].'/'. $DATA['admin_url'] . '/$1/$2',
                $settings['site_url'].'/'. $DATA['admin_url'] . '/$1/$2/$3',
                $settings['site_url'].'/'. $DATA['admin_url'] . '/installer/$1/$2/$3',
                $settings['site_url'].'/'. $DATA['admin_url'] . '/installer/$1/$2',
                $settings['site_url'].'/'. $DATA['admin_url'] . '/$1',
                $settings['site_url'].'/'. $DATA['admin_url'] . '/login/m-$1',
                $settings['site_url'].'/'. $DATA['admin_url'] . '/recover/m-$1'
            ),
            $query
        );
    } else {
        $query = $settings['site_url'].'/'. $DATA['admin_url'] . '/' . $query;
    }
    return $query;
}

function doBackup()
{
	global $db, $DATA, $settings;
    $fileName = 'mysqlbackup--' . date('d-m-Y') . '@'.date('h.i.s').'.sql' ; 
		// Set execution time limit
	if(function_exists('max_execution_time')) {
		if( ini_get('max_execution_time') > 0 ) 	set_time_limit(0) ;
	}
		// Check if directory is already created and has the proper permissions
	if (!file_exists($DATA['root_path'].'/'.$DATA['backup_dir'])) mkdir($DATA['root_path'].'/'.$DATA['backup_dir'] , 0700) ;
		if (!is_writable($DATA['root_path'].'/'.$DATA['backup_dir'])) chmod($DATA['root_path'].'/'.$DATA['backup_dir'] , 0700) ; 
	// Create an ".htaccess" file , it will restrict direct accss to the backup-directory . 
	$content = 'Allow from all' ; 
	$file = new SplFileObject($DATA['root_path'].'/'.$DATA['backup_dir'] . '/.htaccess', "w") ;
	$file->fwrite($content) ;
	
	// Introduction information
	$return='';
	$return .= "--\n";
	$return .= "-- A Mysql Backup System \n";
	$return .= "--\n";
	$return .= '-- Export created: ' . date("Y/m/d") . ' on ' . date("h:i") . "\n\n\n";
	$return = "--\n";
	$return .= "-- Database : " . $DATA['name'] . "\n";
	$return .= "--\n";
	$return .= "-- --------------------------------------------------\n";
	$return .= "-- ---------------------------------------------------\n";
	$return .= 'SET AUTOCOMMIT = 0 ;' ."\n" ;
	$return .= 'SET FOREIGN_KEY_CHECKS=0 ;' ."\n" ;
	$tables = array() ; 
	// Exploring what tables this database has
	$result = $db->query('SHOW TABLES' ) ; 
	// Cycle through "$result" and put content into an array
	while ($row = $result->fetch_row()) 
	{
    $tables[] = $row[0] ;
	}
	// Cycle through each  table
	foreach($tables as $table)
	{ 
    // Get content of each table
    $result = $db->query('SELECT * FROM '. $table) ; 
    // Get number of fields (columns) of each table
    $num_fields = $db->field_count  ;
    // Add table information
    $return .= "--\n" ;
    $return .= '-- Tabel structure for table `' . $table . '`' . "\n" ;
    $return .= "--\n" ;
    $return.= 'DROP TABLE  IF EXISTS `'.$table.'`;' . "\n" ; 
    // Get the table-shema
    $shema = $db->query('SHOW CREATE TABLE '.$table) ;
    // Extract table shema 
    $tableshema = $shema->fetch_row() ; 
    // Append table-shema into code
    $return.= $tableshema[1].";" . "\n\n" ; 
    while($rowdata = $result->fetch_row()) 
    { 
        $return .= 'INSERT INTO `'.$table .'`  VALUES ( '  ;
        for($i=0; $i<$num_fields; $i++)
        {   
        $return .= '"'.$db->real_escape_string($rowdata[$i]) . "\"," ;
        }
        $return = substr("$return", 0, -1) ; 
        $return .= ");" ."\n" ;
    } 
	$return .= "\n\n" ; 
	}
	$return .= 'SET FOREIGN_KEY_CHECKS = 1 ; '  . "\n" ; 
	$return .= 'COMMIT ; '  . "\n" ;
	$return .= 'SET AUTOCOMMIT = 1 ; ' . "\n"  ; 
	$zip = new ZipArchive() ;
	$resOpen = $zip->open($DATA['root_path'].'/'.$DATA['backup_dir'] . '/' .$fileName.".zip" , ZIPARCHIVE::CREATE) ;
	if( $resOpen ){
		$zip->addFromString( $fileName , "$return" ) ;
    }
	$zip->close() ;
	$fileSize = get_file_size_unit(filesize($DATA['root_path'].'/'.$DATA['backup_dir'] . "/". $fileName . '.zip')) ; 
	return 1;
}

function get_file_size_unit($file_size){
switch (true) {
    case ($file_size/1024 < 1) :
        return intval($file_size ) ." Bytes" ;
        break;
    case ($file_size/1024 >= 1 && $file_size/(1024*1024) < 1)  :
        return intval($file_size/1024) ." KB" ;
        break;
	default:
	return intval($file_size/(1024*1024)) ." MB" ;
	}
}

function getBackups(){
	global $db, $DATA, $settings;
	$output = '';
	$downloads = getDownloads($DATA['root_path'].'/'.$DATA['backup_dir']);
	$i = 1;
	if(count($downloads) > 0 ){
		foreach ($downloads as $k => $v) {
			if($i%2 == 0){
				$class = 'even';
			}
			else{
				$class = 'odd';
			}
		$output .= '	
			<tr class="'.$class.'">
                <td> '.$i.' </td> 
                <td> '.$v['name'].' </td>
                <td width="200"> '.$v['size'].' </td>
                <td width="200"> <a class="tooltips" href="'.$settings['site_url'].'/'.$DATA['backup_dir'] . "/". $v['name'] .'" target="_blank" data-original-title="Download Backup File"><i class="fa fa-cloud-download" aria-hidden="true"></i> Download</a> / <a onclick="return confirm(\'Are you sure want to remove this file ?\')" class="font-red-sunglo tooltips" href="'.get_smoothLink('index.php?tab1=backupdb&status=delete&file='.$v['name']).'" data-original-title="Delete Backup File"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a></td>
			</tr>'; 
		}
	}
	return $output;
}

function getDownloads($dir){
    if (is_dir($dir)){
    $dh  = opendir($dir);
    $files=array();
    $i=0;
    $xclude=array('.','..','.htaccess');
    while (false !== ($filename = readdir($dh))) {
       if(!in_array($filename, $xclude))
       {
        $files[$i]['name'] = $filename;
        $files[$i]['size'] = get_file_size_unit(filesize($dir.'/'.$filename));
        $i++;
       }
    }
    return $files;
	}
}

function seoname($name) {
	$name = stripslashes($name);
	$name = strtolower($name);
	$name = str_replace("&", "and", $name);
	$name = str_replace(" ", "-", $name);
	$name = str_replace("---", "-", $name);
	$name = str_replace("/", "-", $name);
	$name = str_replace("?", "", $name);
	$name = preg_replace( "/[\.,\";'\:]/", "", $name );
	return $name;
}


function time_stamp($date){ 
	if( empty( $date ) )
    {
        return "No date provided";
    }

    $periods = array("sec", "min", "hour", "day", "week", "month", "year", "decade");

    $lengths = array("60","60","24","7","4.35","12","10");

    $now = time();

    $unix_date = strtotime( $date );

    // check validity of date

    if( empty( $unix_date ) )
    {
        return "Bad date";
    }

    // is it future date or past date

    if( $now > $unix_date )
    {
        $difference = $now - $unix_date;
        $tense = "ago";
    }
    else
    {
        $difference = $unix_date - $now;
        $tense = "ago";
    }

    for( $j = 0; $difference >= $lengths[$j] && $j < count($lengths)-1; $j++ )
    {
        $difference /= $lengths[$j];
    }

    $difference = round( $difference );

    if( $difference != 1 )
    {
        $periods[$j].= "s";
    }

    return "$difference $periods[$j] {$tense}";
} 