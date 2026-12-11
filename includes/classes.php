<?php 
class manageLogin{
	public $db;
	public $ip;
	public $fbid;
	public $name;
	public $gender;
	public $uemail;
	public $firstname;
        public $ulocat;
	public $lastname;
	
	function process(){
		global $LNG;
		$user = $this->queryLogIn();
		if($user == 1) {
			session_regenerate_id();
			$_SESSION['pfa_user_fb_id']      = $this->fbid;
			$_SESSION['pfa_user_name']       = $this->name;
			$_SESSION['pfa_user_first_name'] = $this->firstname;
			$_SESSION['pfa_user_last_name']  = $this->lastname;
			$_SESSION['pfa_user_email']      = $this->uemail;
		}
	}
	
	function queryLogIn() {
		$query = sprintf("SELECT * FROM `users` WHERE `fb_id` = '%s'", $this->db->real_escape_string($this->fbid));
		$result = $this->db->query($query);
		if($result->num_rows > 0){
			$time = date('Y-m-d h:s A', time());
			$uc = "UPDATE `users` SET `last_login` = '$time' WHERE `fb_id` = '{$this->db->real_escape_string($this->fbid)}'";
			$result = $this->db->query($uc);
			return 1;
		}
		else{
		$query = sprintf("INSERT INTO `users` (`ip`, `fb_id`, `name`, `useremail`, `gender`, `first_name`, `last_name`, `created`) VALUES ('%s', '%s', '%s', '%s', '%s', '%s', '%s', now())", $this->db->real_escape_string($this->ip), $this->db->real_escape_string($this->fbid), $this->db->real_escape_string($this->name), $this->db->real_escape_string($this->uemail), $this->db->real_escape_string($this->gender), $this->db->real_escape_string($this->firstname), $this->db->real_escape_string($this->lastname));
		$result = $this->db->query($query);
		if($result){
			return 1;
		}
		else{
			return 0;
		}
		}
	}
	
}

class manageApps {
	public $db;
	public $url;
	public $per_page;
	public $id;
	
	function getApps($start) {
		global $LNG,$settings,$TMPL,$DATA;
		if($start == 0) {
			$start = 'WHERE ';
			$skinf = 'Skin';
		} else {
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\' AND ';
			$skinf = 'Skin2';
		}
		if($settings['theme'] == 'Meow' || $settings['theme'] == 'Royal' || $settings['theme'] == 'PimWily'){
			$perpage = $this->per_page - 1;
		}
		else{
			$perpage = $this->per_page;
		}
		$query = sprintf("SELECT * FROM `qapps` %s `status` = '1' ORDER BY `id` DESC LIMIT %s", $start, $this->db->real_escape_string($perpage + 1));
        
		$result = $this->db->query($query);
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($perpage, $rows)) {
			$loadmore = 1;
			
			array_pop($rows);
		}
		
		$i = 1;
		$appData = '';
		foreach($rows as $row) {
			if($_GET['tab1'] == ''){
				$class = 'home';
			}
			else{
				$class = $_GET['tab1'];
			}
		if(empty($row['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['slug']);	
		}
		if(empty($row['image'])){
		$thumb = $settings['site_url'].'/'.defaultThumb();	
		}{
		$thumb = $settings['site_url'].$row['image'];	
		}
		
		$skin = new $skinf('home/apps_item'); 
		//$TMPL_old = $TMPL; $TMPL = array();
		if(strlen($row['caption']) > 100){
			$caption = substr($row['caption'],0,100).'...';	
		}
		else{
			$caption = $row['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $row['id'];
		$TMPL['app_class']   = $class;
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $row['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_comments']= get_TotalApp_Comments($row['url']);	
		$TMPL['app_players'] = get_TotalApp_Players($row['id']);
		$TMPL['app_created'] = time_stamp(strtotime($row['created']));
		$TMPL['app_thumb']   = $thumb;	
		$appData .= $skin->make();
		$last = $row['id'];		
		$i++;
		}
		if($loadmore) {
			$more = '
					<div class="more-quiz-apps"><div class="load-container" id="more_all">
						<div class="load_more"><a class="button full-width" onclick="load_more('.$last.', 1)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div>';
		}
		/* 
		$TMPL = $TMPL_old; 
		unset($TMPL_old); */
		return array($appData, $more);
	}
	
	function related_apps($id,$perpage) {
		global $LNG,$settings,$TMPL,$DATA;
		
		$skinf = 'Skin';
		if(is_numeric($id)){
		$where = 'WHERE `id` != '.$this->db->real_escape_string($id).' AND ';	
		}
		else{	
		$where = 'WHERE `slug` != \''.$this->db->real_escape_string($id).'\' AND ';
		}
	    $query = sprintf("SELECT * FROM `qapps` %s `status` = '1' ORDER BY `id` DESC LIMIT %s", $where, $perpage);
		
        
		$result = $this->db->query($query);
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($perpage, $rows)) {
			array_pop($rows);
		}
		
		$appData = '';
		foreach($rows as $row) {
		$class = $_GET['tab1'];
		if(empty($row['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['slug']);	
		}
		if(empty($row['image'])){
		$thumb = $settings['site_url'].'/'.defaultThumb();	
		}{
		$thumb = $settings['site_url'].$row['image'];	
		}
		
		$skin = new $skinf('shared/apps_item_nocaption');
		$TMPL_old = $TMPL; $TMPL = array();
		if(strlen($row['caption']) > 100){
			$caption = substr($row['caption'],0,100).'...';	
		}
		else{
			$caption = $row['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $row['id'];
		$TMPL['app_class']   = $class;
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $row['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_thumb']   = $thumb;	
		$TMPL['app_comments']= get_TotalApp_Comments($row['url']);	
		$TMPL['app_players'] = get_TotalApp_Players($row['id']);
		$TMPL['app_created'] = time_stamp(strtotime($row['created']));
		$appData .= $skin->make();
		$last = $row['id'];		
		}
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		return $appData;
	}
	
	function sidebarApps($limit) {
		global $LNG,$settings,$TMPL,$DATA;
		
		$query = sprintf("SELECT * FROM `qapps` WHERE `status` = 1 ORDER BY rand() LIMIT 0,$limit");
		$result = $this->db->query($query);
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		$appData = '';
		foreach($rows as $row) {
		$class = '';	
		if(empty($row['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['slug']);	
		}
		if(empty($row['image'])){
		$thumb = $settings['site_url'].'/'.defaultThumb();	
		}{
		$thumb = $settings['site_url'].$row['image'];	
		}
		
		$skin = new skin('shared/sidebar_item'); 
		if(strlen($row['caption']) > 100){
			$caption = substr($row['caption'],0,100).'...';	
		}
		else{
			$caption = $row['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $row['id'];
		$TMPL['app_class']   = $class;
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $row['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_thumb']   = $thumb;	
		$TMPL['app_comments']= get_TotalApp_Comments($row['url']);	
		$TMPL['app_players'] = get_TotalApp_Players($row['id']);
		$TMPL['app_created'] = time_stamp(strtotime($row['created']));
		$appData .= $skin->make();
		$last = $row['id'];		
		}
		return $appData;
	}
	
	function getApp($id) {
		if(is_numeric($id)){
		$query = sprintf("SELECT * FROM `qapps` WHERE `id` = '%s'", $this->db->real_escape_string($id));	
		}
		else{
		$query = sprintf("SELECT * FROM `qapps` WHERE `slug` = '%s'", $this->db->real_escape_string($id));	
		}
		$result = $this->db->query($query);
		if($result->num_rows > 0) {
			
			$row = $result->fetch_assoc();

			return $row;
		} else {
			return false;
		}
	}
	
	function getPreviewApp($id) {
		if(is_numeric($id)){
		$query = sprintf("SELECT * FROM `qapps` WHERE `id` = '%s'", $this->db->real_escape_string($id));	
		}
		else{
		$query = sprintf("SELECT * FROM `qapps` WHERE `slug` = '%s'", $this->db->real_escape_string($id));	
		}
		$result = $this->db->query($query);
		if($result->num_rows > 0) {
			
			$row = $result->fetch_assoc();

			return $row;
		} else {
			return false;
		}
	}
	
	function getPopularApps($start) {
		global $LNG,$TMPL,$DATA,$settings;
		$perpage = $this->per_page - 1;
		if($start == 0) {
			$start = 'WHERE ';
			$skinf = 'Skin';
		} else {
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\' AND ';
			$skinf = 'Skin2';
		}
		
		$query = sprintf("SELECT * FROM `qapps` %s `status` = '1' ORDER BY `views` LIMIT %s", $start, $this->db->real_escape_string($perpage + 1));
		$result = $this->db->query($query);
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($perpage, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		
		$i = 1;
		$appData = '';
		foreach($rows as $row) {
		$class = 'filter';
		if(empty($row['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['slug']);	
		}
		if(empty($row['image'])){
		$thumb = defaultThumb();	
		}{
		$thumb = $settings['site_url'].$row['image'];	
		}
		
		$skin = new $skinf('home/apps_3_item'); 
		$TMPL_old = $TMPL; $TMPL = array();
		if(strlen($row['caption']) > 100){
			$caption = substr($row['caption'],0,100).'...';	
		}
		else{
			$caption = $row['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $row['id'];
		$TMPL['app_class']   = $class;
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $row['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_thumb']   = $thumb;	
		$TMPL['app_comments']= get_TotalApp_Comments($row['url']);	
		$TMPL['app_players'] = get_TotalApp_Players($row['id']);
		$TMPL['app_created'] = time_stamp(strtotime($row['created']));
		$appData .= $skin->make();
		$last = $row['id'];		
		}
		if($loadmore) {
			$more = '
					<div class="more-quiz-apps"><div class="load-container" id="more_popular">
						<div class="load_more"><a class="button full-width" onclick="load_more('.$last.', 2)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div>';
		}
		
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		return array($appData, $more);
	}
	
	function getMostPlayedApps($start) {
		global $LNG,$TMPL,$DATA,$settings;
		$perpage = $this->per_page - 1;
		if($start == 0) {
			$t = $perpage + 1;
			$limit = '0 , '.$t;
			$skinf = 'Skin';
		} else {
			$t = $perpage + 1;
			$limit = $start.','.$t;
			$skinf = 'Skin2';
		}
		
		$query = sprintf("SELECT id, qid FROM players GROUP BY qid ORDER BY COUNT(*) DESC LIMIT %s", $this->db->real_escape_string($limit));
		$result = $this->db->query($query);
		$count = $result->num_rows;
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($perpage, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		
		$i = 1;
		$appData = '';
		foreach($rows as $row) {
		$q = $this->db->query("SELECT * FROM `qapps` WHERE `id` = '".$row['qid']."' AND `status` = '1'");
		$r = $q->fetch_assoc();
		$class = 'filter';
		if(empty($r['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$r['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$r['slug']);	
		}
		if(empty($r['image'])){
		$thumb = defaultThumb();	
		}{
		$thumb = $r['image'];	
		}
		
		$skin = new $skinf('home/apps_3_item'); 
		$TMPL_old = $TMPL; $TMPL = array();
		if(strlen($r['caption']) > 100){
			$caption = substr($r['caption'],0,100).'...';	
		}
		else{
			$caption = $r['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $r['id'];
		$TMPL['app_class']   = $class;
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $r['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_thumb']   = $thumb;	
		$TMPL['app_comments']= get_TotalApp_Comments($r['url']);	
		$TMPL['app_players'] = get_TotalApp_Players($r['id']);
		$TMPL['app_created'] = time_stamp(strtotime($r['created']));
	    $last = $count;		
		if($r['status'] == 1){
		$appData .= $skin->make();
			$status = 1;
		}
		else{
			$status = 0;
		}
		}
		if($loadmore) {
			$more = '
					<div class="more-quiz-apps"><div class="load-container" id="more_popular">
						<div class="load_more"><a class="button full-width" onclick="load_more('.$last.', 2)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div>';
		}
		
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		if($status == 1){
			return array($appData, $more);
		}
		
	}
	
	function getSliderApps($limit) {
		global $LNG,$TMPL,$DATA,$settings;
		
	    $query = "SELECT * FROM `qapps` WHERE `status` = 1 ORDER BY `views` LIMIT 0,$limit";
		$result = $this->db->query($query);
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($this->per_page, $rows)) {
			$loadmore = 1;
			array_pop($rows);
		}
		
		$i = 1;
		$appData = '';
		
		foreach($rows as $row) {
		$class = $_GET['tab1'];
		if($i == 1){
			$active = ' active';
		}
		else{
			$active = '';
		}
		$class .= $active;
		if(empty($row['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['slug']);	
		}
		if(empty($row['image'])){
		$thumb = defaultThumb();	
		}{
		$thumb = $row['image'];	
		}
		$skin = new Skin('home/slider_item'); 
		if(strlen($row['caption']) > 100){
			$caption = substr($row['caption'],0,100).'...';	
		}
		else{
			$caption = $row['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $row['id'];
		$TMPL['app_class']   = $class;
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $row['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_thumb']   = $thumb;	
		$TMPL['app_comments']= get_TotalApp_Comments($row['url']);	
		$TMPL['app_players'] = get_TotalApp_Players($row['id']);
		$TMPL['app_created'] = time_stamp(strtotime($row['created']));
		$appData .= $skin->make();
		$i++;
		}
		
		return $appData;
	}
	
	function getRandomApps($start) {
		global $LNG,$TMPL,$DATA,$settings;
		$perpage = $this->per_page - 1;
		if($start == 0) {
			$start = 'WHERE ';
			$skinf = 'Skin';
		} else {
			$start = 'WHERE `id` < \''.$this->db->real_escape_string($start).'\' AND ';
			$skinf = 'Skin2';
		}
		
		$query = sprintf("SELECT * FROM `qapps` %s `status` = '1' ORDER BY RAND() LIMIT %s", $start, $this->db->real_escape_string($perpage + 1));
		$result = $this->db->query($query);
		$i=1;
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		if(array_key_exists($perpage, $rows)) {
			$loadmore = 1;
			
			array_pop($rows);
		}
		
		$appData = '';
		foreach($rows as $row) {
			if($_GET['tab1'] == ''){
				$class = 'home';
			}
			else{
				$class = 'filter';
			}
		if(empty($row['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['slug']);	
		}
		if(empty($row['image'])){
		$thumb = defaultThumb();	
		}{
		$thumb = $row['image'];	
		}
		
		$skin = new $skinf('home/apps_3_item'); 
		$TMPL_old = $TMPL; $TMPL = array();
		if(strlen($row['caption']) > 100){
			$caption = substr($row['caption'],0,100).'...';	
		}
		else{
			$caption = $row['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $row['id'];
		$TMPL['app_class']   = $class;
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $row['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_thumb']   = $thumb;	
		$TMPL['app_comments']= get_TotalApp_Comments($row['url']);	
		$TMPL['app_players'] = get_TotalApp_Players($row['id']);
		$TMPL['app_created'] = time_stamp(strtotime($row['created']));
		$appData .= $skin->make();
		$last = $row['id'];		
		}
		if($loadmore) {
			$more = '
					<div class="more-quiz-apps"><div class="load-container" id="more_random">
						<div class="load_more"><a class="button full-width" onclick="load_more('.$last.', 3)" id="load-more">'.$LNG['load_more'].'</a></div>
					</div></div>';
		}
		
		$TMPL = $TMPL_old; 
		unset($TMPL_old);
		return array($appData, $more);
	}
	
	function getNextApps($id,$perpage) {
		global $LNG,$settings,$TMPL,$DATA;
		
		$skinf = 'Skin';
		$where = '';
	    $q1 = sprintf("SELECT * FROM `qapps` WHERE `id` > '%s' AND  `status` = '1' ORDER BY `id` DESC LIMIT %s", $this->db->real_escape_string($id), $perpage);
		$r1 = $this->db->query($q1);
		$count = $r1->num_rows;
		if($count == 0){
			$q2 = sprintf("SELECT * FROM `qapps` WHERE `id` < '%s' AND  `status` = '1' ORDER BY `id` DESC LIMIT %s", $this->db->real_escape_string($id), $perpage);
			$result = $this->db->query($q2);
		}
		else{
			$result = $this->db->query($q1);
		}
		
		while($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}
		
		$appData = '';
		foreach($rows as $row) {
		$class = $_GET['tab1'];
		if(empty($row['url'])){
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['id']);	
		}
		else{
		$url = get_smoothLink('index.php?tab1=app&slug='.$row['slug']);	
		}
		if(empty($row['image'])){
		$thumb = defaultThumb();	
		}{
		$thumb = $row['image'];	
		}
		$TMPL_old = $TMPL; $TMPL = array();
		$skin = new Skin('app/discover');
		if(strlen($row['caption']) > 100){
			$caption = substr($row['caption'],0,100).'...';	
		}
		else{
			$caption = $row['caption'];
		}
		$TMPL['url']         = $settings['site_url'];
		$TMPL['theme_url']   = $DATA['theme_url'];
		$TMPL['app_id']      = $row['id'];
		$TMPL['app_url']     = $url;
		$TMPL['app_name']    = $row['name'];
		$TMPL['app_caption'] = $caption;
		$TMPL['app_thumb']   = $thumb;	
		$appData .= $skin->make();
		$TMPL = $TMPL_old; unset($TMPL_old);
		}
		return $appData;
	}
	
	function deleteApp($id) {
		$stmt = $this->db->prepare("DELETE FROM `qapps` WHERE `id` = '{$this->db->real_escape_string($id)}'");
		$stmt->execute();
		$affected = $stmt->affected_rows;
		$stmt->close();
		if($affected) {
			$this->db->query("DELETE FROM `reports` WHERE `by` = '{$this->db->real_escape_string($id)}'");
			return 1;
		} else {
			return 0;
		}
	}
	
	function getResult($id,$slug = null) {
		if(is_numeric($id)){
		$query = sprintf("SELECT * FROM `players` WHERE `id` = '%s'", $this->db->real_escape_string($id));	
		}
		else{
		$query = sprintf("SELECT * FROM `players` WHERE `slug` = '%s'", $this->db->real_escape_string($id));	
		}
		$result = $this->db->query($query);
		if($result->num_rows > 0) {
			
			$row = $result->fetch_assoc();

			return $row;
		} else {
			return false;
		}
	}
	
	function updateAppView($data){
		if($data['views'] == '0'){
		$q = sprintf("UPDATE `qapps` SET `views` = '1' WHERE `id` = '%s'", $this->db->real_escape_string($data['id']));
		$query = $this->db->query($q);
		}
		else{
	    $q = sprintf("UPDATE `qapps` SET `views` = views+1 WHERE `id` = '%s'", $this->db->real_escape_string($data['id']));
		$query = $this->db->query($q);
		}
	}
	
	function updateShare($rid,$share){
	    $q = sprintf("UPDATE `players` SET `share` = '%s' WHERE `rid` = '%s'", $this->db->real_escape_string($share), $this->db->real_escape_string($rid));
		$query = $this->db->query($q);
	}
}

class managePages {
	public $db;
	public $url;
	public $id;
	
	function getPage($id) {
		if(is_numeric($id)){
		$query = sprintf("SELECT `id`, `slug`, `name`, `content` FROM `pages` WHERE `id` = '%s' AND `status` = '1'", $this->db->real_escape_string($id));	
		}
		else{
		$query = sprintf("SELECT `id`, `slug`, `name`, `content` FROM `pages` WHERE `slug` = '%s' AND `status` = '1'", $this->db->real_escape_string($id));	
		}
		$result = $this->db->query($query);
		if($result->num_rows > 0) {
			
			$row = $result->fetch_assoc();

			return $row;
		} else {
			return false;
		}
	}
	
	function updatePageView($data){
		if($data['views'] == '0'){
		$q = sprintf("UPDATE `pages` SET `views` = '1' WHERE `id` = '%s'", $this->db->real_escape_string($data['id']));
		$query = $this->db->query($q);
		}
		else{
	    $q = sprintf("UPDATE `pages` SET `views` = views+1 WHERE `id` = '%s'", $this->db->real_escape_string($data['id']));
		$query = $this->db->query($q);
		}
	}
}

?>