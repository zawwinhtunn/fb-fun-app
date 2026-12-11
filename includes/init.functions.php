<?php
function getSettings() {
	$querySettings = "SELECT * from `settings`";
	return $querySettings;
}function loadplugins(){
	return false;
}
function getLanguage() {
	global $DATA, $db;
	
	$lq = "SELECT * FROM `languages` WHERE `status` = '1' LIMIT 0,1";
	$query1 = mysqli_query($db,$lq);
	$language = mysqli_fetch_array($query1);
	$url = $DATA['root_path'].'/'.$language['path'];
	return $url;
}

function update_ref($ref,$id){
	global $DATA, $db, $settings;
	if($id != ''){
	$ip = $_SERVER['REMOTE_ADDR']; 
	$q = "INSERT INTO `refs` (`ref`, `qid`, `created`, `ip`) VALUES ('".$ref."', '".$id."', now(), '".$ip."')";
	$iq = mysqli_query($db, $q);
	}
}

function menu() {
	global $TMPL, $LNG, $DATA, $db, $settings;
	
		$skin = new skin('shared/menu'); $menu = '';
		
		$TMPL_old = $TMPL; $TMPL = array();

		$TMPL['url'] = $DATA['url'];
		$TMPL['theme_url'] = $DATA['theme_url'];
		
	    if(isset($_GET['tab1']) && $_GET['tab1'] == 'home' || $_GET['tab1'] == ''){
			$class1 = ' current-item';
		}
		elseif(isset($_GET['tab1']) && $_GET['tab1'] == 'filter'){
			if($_GET['tab1'] == 'filter' && $_GET['type'] == 'popular-apps'){
			$class2 = ' current-item';
			}
			elseif($_GET['tab1'] == 'filter' && $_GET['type'] == 'random-apps'){
			$class3 = ' current-item';
			}
		}
		else{
			$class1 = '';
			$class2 = '';
			$class3 = '';
		}
	
	    $TMPL['links'] .= '<li><a class="menu-item home'.$class1.'" href="'.$DATA['url'].'/">'.$LNG['home'].'</a></li>';
	    $TMPL['links'] .= '<li><a class="menu-item popular'.$class2.'" href="'.get_smoothLink('index.php?tab1=filter&type=popular-apps').'">'.$LNG['popular_apps'].'</a></li>';
	    $TMPL['links'] .= '<li><a class="menu-item random'.$class3.'" href="'.get_smoothLink('index.php?tab1=filter&type=random-apps').'">'.$LNG['random_apps'].'</a></li>';
		
		$menu = $skin->make();
		
		$TMPL = $TMPL_old; unset($TMPL_old);
		
		return $menu;	
	
	
}

function footermenu() {
	global $TMPL, $LNG, $DATA, $db, $settings;
	
		$skin = new skin('shared/footer_menu'); $menu = '';
		
		$TMPL_old = $TMPL; $TMPL = array();

		$TMPL['url'] = $DATA['url'];
		$TMPL['theme_url'] = $DATA['theme_url'];
		
		$TMPL['links'] .= '<li><a class="menu-item" href="'.$DATA['url'].'/">'.$LNG['home'].'</a></li>';
		
		$q = "SELECT * FROM `pages` WHERE `status` = '1'";
		$query = mysqli_query($db,$q);
		while($row = mysqli_fetch_array($query)){
		 $TMPL['links'] .= '<li><a class="menu-item" href="'.get_smoothLink('index.php?tab1=page&slug='.seoname($row['name']).'').'">'.$row['name'].'</a></li>';	
		}
		
		$menu = $skin->make();
		
		$TMPL = $TMPL_old; unset($TMPL_old);
		return $menu;
	
}

function  defaultThumb(){
	global $DATA,$settings;
	$thumb = $settings['site_url'].'/uploads/no_thumb.png';
	return $thumb;
}
	
function get_adBanner($position) {
	global $db,$LNG;
	$class = '';
	$ad = '';
	if(!empty($position)){
	if($position == 6 || $position == 7){
		$class = ' quiz-container';
	}
	$q = "SELECT * FROM `ads` WHERE `position` = '".$position."' and `status` = '1'";
    $query = mysqli_query($db,$q);
    $data = mysqli_fetch_array($query);
	if(!empty($data['code'])){
    $ad = '<div class="ad-row row">
		       <div class="col-md-12'.$class.'">
					<div class="ad_banner">
						'.$data['code'].'
					</div>
			   </div>
		   </div>';	
	}
	}
	return $ad; 
}

function filter_name($app, $id){
	global $db, $settings;
	$appq = $db->query("SELECT * FROM `qapps` WHERE `id` = '$app'");
	$app = $appq->fetch_array();
	$q = $db->query("SELECT * FROM `players` WHERE `id` = '$id'");
	$result = $q->fetch_array();
		$name  = explode(' ',$result['name']);
		$name1 = explode(' ',$result['name2']);
		$name2 = explode(' ',$result['name3']);
		$name3 = explode(' ',$result['name4']);
		$name4 = explode(' ',$result['name5']);
		$name5 = explode(' ',$result['name6']);
		$name7 = explode(' ',$result['name7']);
		$name8 = explode(' ',$result['name8']);
		$name9 = explode(' ',$result['name9']);
		$name10 = explode(' ',$result['name10']);
		$name11 = explode(' ',$result['name11']);
	    $caption = str_replace('{$username}', $result['name'], $app['caption2']);
		$caption = str_replace('{$user_firstname}', $name[0], $caption);
		$caption = str_replace('{$user_lastname}', $name[1], $caption);
		$caption = str_replace('{$friendname}', $result['name2'], $caption);
		$caption = str_replace('{$friend_firstname}', $name1[0], $caption);
		$caption = str_replace('{$friend_lastname}', $name1[1], $caption);
		$caption = str_replace('{$friend2name}', $result['name3'], $caption);
		$caption = str_replace('{$friend2_firstname}', $name2[0], $caption);
		$caption = str_replace('{$friend2_lastname}', $name2[1], $caption);
		$caption = str_replace('{$friend3name}', $result['name4'], $caption);
		$caption = str_replace('{$friend3_firstname}', $name3[0], $caption);
		$caption = str_replace('{$friend3_lastname}', $name3[1], $caption);
		$caption = str_replace('{$friend4name}', $result['name5'], $caption);
		$caption = str_replace('{$friend4_firstname}', $name4[0], $caption);
		$caption = str_replace('{$friend4_lastname}', $name4[1], $caption);
		$caption = str_replace('{$friend5name}', $result['name6'], $caption);
		$caption = str_replace('{$friend5_firstname}', $name5[0], $caption);
		$caption = str_replace('{$friend5_lastname}', $name5[1], $caption);
		$caption =  str_replace('{$friend6name}', $result['name7'], $caption);
		$caption =  str_replace('{$friend6_firstname}', $name6[0], $caption);
		$caption =  str_replace('{$friend6_lastname}', $name6[1], $caption);
		$caption =  str_replace('{$friend7name}', $result['name8'], $caption);
		$caption =  str_replace('{$friend7_firstname}', $name7[0], $caption);
		$caption =  str_replace('{$friend7_lastname}', $name7[1], $caption);
		$caption =  str_replace('{$friend8name}', $result['name9'], $caption);
		$caption =  str_replace('{$friend8_firstname}', $name8[0], $caption);
		$caption =  str_replace('{$friend8_lastname}', $name8[1], $caption);
		$caption =  str_replace('{$friend9name}', $result['name10'], $caption);
		$caption =  str_replace('{$friend9_firstname}', $name9[0], $caption);
		$caption =  str_replace('{$friend9_lastname}', $name9[1], $caption);
		$caption =  str_replace('{$friend10name}', $result['name11'], $caption);
		$caption =  str_replace('{$friend10_firstname}', $name10[0], $caption);
		$caption =  str_replace('{$friend10_lastname}', $name10[1], $caption);
		
		return $caption;
}

function siteMeta(){
	global $DATA,$db,$settings;
	$manageApps = new manageApps();
	$manageApps->db = $db;
	if(isset($_GET['tab1']) && !empty($_GET['tab1'])){
		if($_GET['tab1'] == 'app'){
			$app = $manageApps->getApp($_GET['slug']);
			
			$title  = $app['name'];
			$keys   = $app['seo_keys'];
			if(!empty($app['seo_desc'])){
			$desc   = $app['seo_desc'];	
			}
			else{
			$desc   = $app['caption'];	
			}
			$meta   = $settings['site_url'].'/'.$app['image'];
			$url    = $app['url'];
			$author = $settings['title'];
		}
		elseif($_GET['tab1'] == 'result' || $_GET['tab1'] == 'share'){
			$q = "SELECT * FROM `players` WHERE `id` = '".$_GET['id']."'";
			$result = mysqli_query($db,$q);
			$data = mysqli_fetch_array($result);
			$app = $manageApps->getApp($data['qid']);
			
			
			$keys   = $app['seo_keys'];
			
			if(!empty($app['caption2'])){
			$desc   = filter_name($app['id'], $data['id']);
			}
			elseif(!empty($app['seo_desc'])){
			$desc   = $app['seo_desc'];	
			}
			else{
			$desc   = $app['caption'];	
			}
			$meta   = $settings['site_url'].'/'.$data['image'];
			$title  = $app['name'];
			$url  = get_smoothLink('index.php?tab1=share&slug='.$app['slug'].'&id='.$_GET['id']);
			$author = $data['name'];
		}
		else{
			$title  = $settings['title'];
			$keys   = $settings['seo_keys'];
			$desc   = $settings['seo_desc'];
			$meta   = $settings['site_url'].'/'.$settings['fbmeta'];
			$url    = $settings['site_url'];
			$author = $settings['title'];
			
		}
			$fbid  = $settings['fbappid'];
		
$output = ' 
<link rel="canonical" href="'.$url.'" />
<meta name="keywords" content="'.$keys.'"/>
<meta name="description" content="'.$desc.'">
<meta name="author" content="'.$author.'"/>
<meta property="fb:app_id" content="'.$fbid.'"/>
<meta property="og:site_name" content="'.$settings['title'].'"/>
<meta property="og:title" content="'.$title.'"/>
<meta property="og:description" content="'.$desc.'"/>
<meta property="og:type" content="website"/> 
<meta property="og:url" content="'.$url.'"/>
<meta property="og:image:type" content="image/jpeg"/>
<meta property="og:image:width" content="728"/>
<meta property="og:image:height" content="381"/>
<meta property="og:image" content="'.$meta.'"/>
<meta property="og:locale" content="en_US"/>
<meta name="twitter:domain" content="'.$settings['site_url'].'" />
<meta name="twitter:url" content="'.$url.'" />
<meta name="twitter:description" content="'.$desc.'">
<meta name="twitter:title" content="'.$title.'"/>
<meta name="twitter:card" content="photo">
<meta name="twitter:image" content="'.$meta.'">';	
	}
	else{
		
		$title = $settings['title'];
		$keys  = $settings['seo_keys'];
		$desc  = $settings['seo_desc'];
		$meta  = $settings['site_url'].'/'.$settings['fbmeta'];
		$url   = $settings['site_url'];
		$fbid  = $settings['fbappid'];
		
$output = ' 
<link rel="canonical" href="'.$url.'" />
<meta name="keywords" content="'.$keys.'"/>
<meta name="description" content="'.$desc.'">
<meta property="fb:app_id" content="'.$fbid.'"/>
<meta property="og:site_name" content="'.$settings['title'].'"/>
<meta property="og:title" content="'.$title.'"/>
<meta property="og:description" content="'.$desc.'"/>
<meta property="og:type" content="website"/> 
<meta property="og:url" content="'.$url.'"/>
<meta property="og:image:type" content="image/jpeg"/>
<meta property="og:image:width" content="728"/>
<meta property="og:image:height" content="381"/>
<meta property="og:image" content="'.$meta.'"/>
<meta property="og:locale" content="en_US"/>
<meta name="twitter:domain" content="'.$settings['site_url'].'" />
<meta name="twitter:url" content="'.$url.'" />
<meta name="twitter:description" content="'.$desc.'">
<meta name="twitter:title" content="'.$title.'"/>
<meta name="twitter:card" content="photo">
<meta name="twitter:image" content="'.$meta.'">';	
	}
	return $output;
}

function fb_comments($url){
	global $db,$LNG,$DATA,$settings;
	if($settings['fbcomments'] == 1){
	$html = '
	<div class="col-xs-12 col-sm-12 col-md-12">
		<div class="row quiz-share">
			<div id="quiz-share-container" class="col-xs-12 col-sm-12 col-md-12">
				<div class="quiz-container">
					<div class="heading-box">
						<div class="title">
							<h2>'.$LNG['comments'].'</h2>
						</div>
					</div>
					<div class="comment-box">
						<div class="fb-comments" data-href="'.$url.'" data-width="100%" data-numposts="10"></div>
					</div> 
				</div>
			</div>
		</div>
	</div>';	
	}
	else{
		$html = '';
	}
	return $html;
}

function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function get_urldomain($url){
  $pieces = parse_url($url);
  $domain = isset($pieces['host']) ? $pieces['host'] : '';
  if (preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs)) {
    $domain = explode('.',$regs['domain']);
  }
  else{
	  $domain = 'Direct Traffic';
  }
  return $domain;
}

function time_stamp($session_time){ 
$time_difference = time() - $session_time ; 
$seconds = $time_difference ; 
$minutes = round($time_difference / 60 );
$hours = round($time_difference / 3600 ); 
$days = round($time_difference / 86400 ); 
$weeks = round($time_difference / 604800 ); 
$months = round($time_difference / 2419200 ); 
$years = round($time_difference / 29030400 ); 

if($seconds <= 60)
{
return "$seconds seconds ago"; 
}
else if($minutes <=60)
{
   if($minutes==1)
   {
     return "1 minute ago"; 
    }
   else
   {
   return "$minutes minutes ago"; 
   }
}
else if($hours <=24)
{
   if($hours==1)
   {
   return "1 hour ago";
   }
  else
  {
  return "$hours hours ago";
  }
}
else if($days <=7)
{
  if($days==1)
   {
   return "1 day ago";
   }
  else
  {
  return "$days days ago";
  }
}
else if($weeks <=4)
{
  if($weeks==1)
   {
   return "1 week ago";
   }
  else
  {
  return "$weeks weeks ago";
  }
 }
else if($months <=12)
{
   if($months==1)
   {
   return "1 month ago";
   }
  else
  {
  return "$months months ago";
  }
}

else
{
if($years==1)
   {
   return "1 year ago";
   }
  else
  {
  return "$years years ago";
  }
}
} 

function saniscape($value) {
	return htmlspecialchars(addslashes($value), ENT_QUOTES, 'UTF-8');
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

function get_smoothLink($query='') {
    global $DATA, $settings;
    if ($settings['smooth_links'] == 0) {
        $query = preg_replace(
            array(
                '/^index\.php\?tab1=([^\/]+)&tab2=([^\/]+)$/i',
                '/^index\.php\?tab1=app&slug=([^\/]+)$/i',
                '/^index\.php\?tab1=result&slug=([^\/]+)&id=([^\/]+)$/i',
                '/^index\.php\?tab1=share&slug=([^\/]+)&id=([^\/]+)$/i',
                '/^index\.php\?tab1=page&slug=([^\/]+)$/i',
                '/^index\.php\?tab1=filter&type=([^\/]+)$/i',
                '/^index\.php\?tab1=([^\/]+)$/i'
            ), 
            array(
                $settings['site_url'] . '/$1/$2/',
                $settings['site_url'] . '/app/$1/',
                $settings['site_url'] . '/result/$1/$2/',
                $settings['site_url'] . '/share/$1/$2/',
                $settings['site_url'] . '/page/$1/',
                $settings['site_url'] . '/category/$1/',
                $settings['site_url'] . '/$1/'
            ),
            $query
        );
    } else {
        $query = $settings['site_url'] . '/' . $query;
    }
    return $query;
}

function getUserPhoto($userid){
	global $DATA,$settings;
	if(!empty($userid) && $userid !== 'undefined'){
	$img =  "https://graph.facebook.com/".$userid."/picture?width=500&height=500";
	$img01 = explode('https://', $img);
	$img02 = 'http://'.$img01[1];
	}
	else{
	$img02 = $DATA['root_path'].'/includes/default.jpg';	
	}
	return $img02;
}

function get_TotalApp_Players($id){
	global $db;
	$q = $db->query("SELECT COUNT(*) AS TOTAL FROM `players` WHERE `qid` = '$id'");
	$count = $q->fetch_array();
	return $count['TOTAL'];
}

function get_TotalApp_Comments($url){
	global $db;
	$comments = '<span class="fb-comments-count" data-href="'.$url.'">0</span>';
	return $comments;
}

class ResizeImage
{
	private $ext;
	private $image;
	private $newImage;
	private $origWidth;
	private $origHeight;
	private $resizeWidth;
	private $resizeHeight;
	public function __construct( $filename )
	{
		if(file_exists($filename))
		{
			$this->setImage( $filename );
		} else {
			throw new Exception('Image ' . $filename . ' can not be found, try another image.');
		}
	}
	private function setImage( $filename )
	{
		$size = getimagesize($filename);
		$this->ext = $size['mime'];

		switch($this->ext)
	    {
	    	// Image is a JPG
	        case 'image/jpg':
	        case 'image/jpeg':
	        	// create a jpeg extension
	            $this->image = imagecreatefromjpeg($filename);
	            break;

	        // Image is a GIF
	        case 'image/gif':
	            $this->image = @imagecreatefromgif($filename);
	            break;

	        // Image is a PNG
	        case 'image/png':
	            $this->image = @imagecreatefrompng($filename);
	            break;

	        // Mime type not found
	        default:
	            throw new Exception("File is not an image, please use another file type.", 1);
	    }

	    $this->origWidth = imagesx($this->image);
	    $this->origHeight = imagesy($this->image);
	}
	public function saveImage($savePath, $imageQuality="100", $download = false)
	{
	    switch($this->ext)
	    {
	        case 'image/jpg':
	        case 'image/jpeg':
	        	// Check PHP supports this file type
	            if (imagetypes() & IMG_JPG) {
	                imagejpeg($this->newImage, $savePath, $imageQuality);
	            }
	            break;

	        case 'image/gif':
	        	// Check PHP supports this file type
	            if (imagetypes() & IMG_GIF) {
	                imagegif($this->newImage, $savePath);
	            }
	            break;

	        case 'image/png':
	            $invertScaleQuality = 9 - round(($imageQuality/100) * 9);

	            // Check PHP supports this file type
	            if (imagetypes() & IMG_PNG) {
	                imagepng($this->newImage, $savePath, $invertScaleQuality);
	            }
	            break;
	    }

	    if($download)
	    {
	    	header('Content-Description: File Transfer');
			header("Content-type: application/octet-stream");
			header("Content-disposition: attachment; filename= ".$savePath."");
			readfile($savePath);
	    }

	    imagedestroy($this->newImage);
	}
	public function resizeTo( $width, $height, $resizeOption = 'default' )
	{
		switch(strtolower($resizeOption))
		{
			case 'exact':
				$this->resizeWidth = $width;
				$this->resizeHeight = $height;
			break;

			case 'maxwidth':
				$this->resizeWidth  = $width;
				$this->resizeHeight = $this->resizeHeightByWidth($width);
			break;

			case 'maxheight':
				$this->resizeWidth  = $this->resizeWidthByHeight($height);
				$this->resizeHeight = $height;
			break;

			default:
				if($this->origWidth > $width || $this->origHeight > $height)
				{
					if ( $this->origWidth > $this->origHeight ) {
				    	 $this->resizeHeight = $this->resizeHeightByWidth($width);
			  			 $this->resizeWidth  = $width;
					} else if( $this->origWidth < $this->origHeight ) {
						$this->resizeWidth  = $this->resizeWidthByHeight($height);
						$this->resizeHeight = $height;
					}  else {
						$this->resizeWidth = $width;
						$this->resizeHeight = $height;	
					}
				} else {
		            $this->resizeWidth = $width;
		            $this->resizeHeight = $height;
		        }
			break;
		}

		$this->newImage = imagecreatetruecolor($this->resizeWidth, $this->resizeHeight);
    	imagecopyresampled($this->newImage, $this->image, 0, 0, 0, 0, $this->resizeWidth, $this->resizeHeight, $this->origWidth, $this->origHeight);
	}
	private function resizeHeightByWidth($width)
	{
		return floor(($this->origHeight/$this->origWidth)*$width);
	}
	private function resizeWidthByHeight($height)
	{
		return floor(($this->origWidth/$this->origHeight)*$height);
	}
}