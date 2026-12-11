<?php
function PageMain() {
	global $TMPL, $LNG, $DATA, $db, $loggedInAdmin, $settings, $plugins;
	
	if(isset($_SESSION['usernameAdmin']) && isset($_SESSION['passwordAdmin'])) {	
		$verify = $loggedInAdmin->verify();
	   
		if(isset($_GET['tab1']) && $_GET['tab2'] == '' && $_GET['mode'] == ''){
	  
	    $TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['manage_apps'];
		$page_sub_title  = '';
		
		$manageApps = new manageApps();
		$manageApps->db = $db;
		$manageApps->url = $settings['site_url'];
		$manageApps->admin_url = $DATA['admin_url'];
		$manageApps->per_page = 20;
				
		$plugin_AppData = 0;
		$appSkin = '';
		$page = '';
		$TMPL['add_app_url'] = get_smoothLink('index.php?tab1=apps&tab2=add');
		$apps = $manageApps->getApps(0);
		$TMPL['apps'] = $apps[0];
		$TMPL['apps_more'] = $apps[1];
			if(isset($_GET['delete']) && $_GET['delete'] != '') {
				$st = $manageApps->deleteApp($_GET['delete']);
				if($st == 1){
					header("Location: ".get_smoothLink('index.php?tab1=apps&m=d&id='.$_GET['delete']));
				}
				else{
					header("Location: ".get_smoothLink('index.php?tab1=apps'));
				}
			}
			if(isset($_GET['status']) && $_GET['status'] == 'enable'){
				$m = $manageApps->actionApp($_GET['id'], 1);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=apps&m=p&id='.$_GET['id']));
				}
			}
			if(isset($_GET['status']) && $_GET['status'] == 'disable'){
				$m = $manageApps->actionApp($_GET['id'], 0);
				if($m == 1){
					header("Location: ".get_smoothLink('index.php?tab1=apps&m=sd&id='.$_GET['id']));
				}
			}
			if($_GET['m'] == 'un') {
				$TMPL['message'] = notificationBox('alert-danger', $LNG['app_not_exist']);
			} elseif($_GET['m'] == 'es') {
				$TMPL['message'] = notificationBox('alert-danger', $LNG['app_name_enter']);
			} elseif($_GET['m'] == 'us') {
				$TMPL['message'] = notificationBox('alert-success', $LNG['apps_updated']);
			} elseif($_GET['m'] == 's') {
				$TMPL['message'] = notificationBox('alert-success', $LNG['new_app_added']);
			} elseif($_GET['m'] == 'd') {
				$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['app_deleted'], $_GET['id']));
			} elseif($_GET['m'] == 'p') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['app_published'], $_GET['id']));
			} elseif($_GET['m'] == 'sd') {
					$TMPL['message'] = notificationBox('alert-warning', sprintf($LNG['app_drafted'], $_GET['id']));	
			}
         
			$skin = new skin('apps/manage');
			$appSkin = $skin->make();
			$page .= $appSkin;
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;	
	        $TMPL['admin_url'] = $DATA['admin_url'];
				
	}
	elseif(isset($_GET['tab2']) && $_GET['tab2'] == 'add' && $_GET['mode'] == ''){
		$TMPL_old = $TMPL; $TMPL = array();
		$TMPL['url'] = $settings['site_url']; 
		$TMPL['admin_url'] = $DATA['admin_url'];
			
		$page_title  = $LNG['add_apps'];
		$TMPL['page_heading']  = $LNG['add_new_app'];
		$page_sub_title  = ' ';
		
		$manageApps = new manageApps();
		$manageApps->db = $db;
		$manageApps->url = $settings['site_url'];
		$manageApps->per_page = $settings['perpage'];
		$manageApps->admin_url = $DATA['admin_url'];
		$TMPL['fbapps'] = $manageApps->getFBAppsList(0);
	    if(isset($_POST['add_app'])){
			if(isset($_FILES['image_url'])){
				$img = upload_photo($_FILES['image_url'],1);
			}
			if(isset($_FILES['bgimage_url'])){
				$bgimg = upload_photo($_FILES['bgimage_url'],1);
			}
		if($img['status'] == true && $bgimg['status'] == true){
			$addApp = new addApp();
			$addApp->db       = $db;
			$addApp->name     = $_POST['name'];
			$addApp->caption  = $_POST['caption']; 
			$addApp->caption2 = $_POST['caption2'];
			$addApp->image    = $img['img'];
			$addApp->bgimage  = $bgimg['img'];
			$addApp->type     = $_POST['app_type'];
			$addApp->status   = $_POST['status'];
			$addApp->url      = $settings['site_url'].'/app/'.seoname($_POST['slug']);
			$addApp->slug     = seoname($_POST['slug']);
			$addApp->seo_desc = $_POST['seo_desc'];
			$addApp->seo_keys = $_POST['seo_keys'];
			$addApp->fbappID  = $_POST['fbappID'];
			$message = $addApp->process();
			if($message == 1){
				header('Location: '.get_smoothLink('index.php?tab1=apps&m=s'));
			}
			else{
				$TMPL['message'] = $message;
			}
		}
		elseif($img['status'] == false && $img['message'] == 'MOVE-ERROR'){
			 $TMPL['message'] = notificationBox('alert-danger', $LNG['main_image_error']);
		}	
		elseif($bgimg['status'] == false && $bgimg['message'] == 'MOVE-ERROR'){
			 $TMPL['message'] = notificationBox('alert-danger', $LNG['bg_image_error']);
		}	
		else{
			notificationBox('alert-danger', $LNG['try_again']);
		 }
		}
		
	$skin = new skin('apps/add_app');
	$appSkin = $skin->make();
	$page .= $appSkin;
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
			
		$page_title  = $LNG['edit_app'];
		$TMPL['page_heading']  = $LNG['edit_app'];
		$page_sub_title  = ' ';
		
		$manageApps = new manageApps();
		$manageApps->db = $db;
		$manageApps->url = $settings['site_url'];
		$manageApps->per_page = $settings['perpage'];
		$manageApps->admin_url = $DATA['admin_url'];
		
		$getApp = $manageApps->getApp($_GET['id']);
			if(!$getApp) {
				header("Location: ".get_smoothLink("index.php?tab1=apps&m=un"));
			}
				
		$TMPL['currentTitle']     = $getApp['name'];
		$TMPL['currentSlug']      = $getApp['slug'];
		$TMPL['currentCaption']   = $getApp['caption'];
		$TMPL['currentResultCaption']   = $getApp['caption2'];
		$TMPL['currentURL']       = $getApp['url'];
		$TMPL['currentImgUrl']    = $getApp['image'];
		$TMPL['currentBGUrl']     = $getApp['bgimage'];
		$TMPL['currentSEODesc']   = $getApp['seo_desc'];
		$TMPL['currentSEOKeys']   = $getApp['seo_keys'];
			if($getApp['status'] == 1){
				$TMPL['pstatus'] = ' checked="checked"';
			}elseif($getApp['status'] == 0){
				$TMPL['dstatus'] = ' checked="checked"';
			}
			if($getApp['style'] == 1){
				$TMPL['aPstatus'] = ' checked="checked"';
			}elseif($getApp['style'] == 0){
				$TMPL['aDstatus'] = ' checked="checked"';
			}
			if($getApp['type'] == 1){
				$TMPL['currentType1'] = ' selected="selected"';
			}elseif($getApp['type'] == 2){
				$TMPL['currentType2'] = ' selected="selected"';
			}elseif($getApp['type'] == 3){
				$TMPL['currentType3'] = ' selected="selected"';
			}elseif($getApp['type'] == 4){
				$TMPL['currentType4'] = ' selected="selected"';
			}elseif($getApp['type'] == 5){
				$TMPL['currentType5'] = ' selected="selected"';
			}elseif($getApp['type'] == 6){
				$TMPL['currentType6'] = ' selected="selected"';
			}elseif($getApp['type'] == 7){
				$TMPL['currentType7'] = ' selected="selected"';
			}elseif($getApp['type'] == 8){
				$TMPL['currentType8'] = ' selected="selected"';
			}elseif($getApp['type'] == 9){
				$TMPL['currentType9'] = ' selected="selected"';
			}elseif($getApp['type'] == 10){
				$TMPL['currentType10'] = ' selected="selected"';
			}elseif($getApp['type'] == 11){
				$TMPL['currentType11'] = ' selected="selected"';
			}elseif($getApp['type'] == 12){
				$TMPL['currentType12'] = ' selected="selected"';
			}elseif($getApp['type'] == 13){
				$TMPL['currentType13'] = ' selected="selected"';
			}elseif($getApp['type'] == 14){
				$TMPL['currentType14'] = ' selected="selected"';
			}elseif($getApp['type'] == 15){
				$TMPL['currentType15'] = ' selected="selected"';
			}elseif($getApp['type'] == 16){
				$TMPL['currentType16'] = ' selected="selected"';
			}elseif($getApp['type'] == 17){
				$TMPL['currentType17'] = ' selected="selected"';
			}elseif($getApp['type'] == 18){
				$TMPL['currentType18'] = ' selected="selected"';
			}elseif($getApp['type'] == 19){
				$TMPL['currentType19'] = ' selected="selected"';
			}elseif($getApp['type'] == 20){
				$TMPL['currentType20'] = ' selected="selected"';
			}
		   $TMPL['fbapps'] = $manageApps->getFBAppsList($getApp['fbappID']);
				if(isset($_POST['edit_app'])){
					if(isset($_FILES['image_url']) && !empty($_FILES['image_url']['name'])){
						$img = upload_photo($_FILES['image_url'],1);
						if($img['status'] == true){
						$image = $img['img'];
						}
						else{
							$TMPL['message'] = notificationBox('alert-danger', $LNG['main_image_error']);
						}
					}
					else{
						$image = $_POST['pimage_url'];
					}
				    if(isset($_FILES['bgimage_url']) && !empty($_FILES['bgimage_url']['name'])){
						$bgimg = upload_photo($_FILES['bgimage_url'],1);
						if($bgimg['status'] == true){
						$bgimage = $bgimg['img'];
						}
						else{
							$TMPL['message'] = notificationBox('alert-danger', $LNG['bg_image_error']);
						}
					}
					else{
						$bgimage = $_POST['pbgimage_url'];
					}
					
					$editApp = new editApp();
					$editApp->db       = $db;
					$editApp->name     = $_POST['name'];
					$editApp->caption  = $_POST['caption'];
					$editApp->caption2 = $_POST['caption2'];
					$editApp->image    = $image;
					$editApp->bgimage  = $bgimage;
					$editApp->type     = $_POST['app_type'];
					$editApp->status   = $_POST['status'];
					$editApp->url      = $settings['site_url'].'/app/'.seoname($_POST['slug']);
					$editApp->slug     = seoname($_POST['slug']);
					$editApp->seo_desc = $_POST['seo_desc'];
					$editApp->seo_keys = $_POST['seo_keys'];
					$editApp->fbappID  = $_POST['fbappID'];
					$editApp->id       = $_GET['id'];
					$message = $editApp->process();
					if($message == 1){
						header('Location: '.get_smoothLink('index.php?tab1=apps&mode=edit&id='.$_GET['id'].'&m=s'));
					}
					else{
						$TMPL['message'] = $message;
					}
					
					}
					
				if($_GET['m'] == 'un') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['app_not_exist']);
				}elseif($_GET['m'] == 'ue') {
					$TMPL['message'] = notificationBox('alert-warning', $LNG['app_exist']);
				}elseif($_GET['m'] == 'es') {
					$TMPL['message'] = notificationBox('alert-danger', $LNG['app_name_enter']);
				}elseif($_GET['m'] == 's') {
					$TMPL['message'] = notificationBox('alert-success', sprintf($LNG['app_updated'], $_GET['id']));
				}
		    $skin = new skin('apps/edit_app');
			$appSkin = $skin->make();
			$page .= $appSkin;
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
			$TMPL['page_title'] = $page_title;	
			$TMPL['page_sub_title'] = $page_sub_title;	
	        $TMPL['admin_url'] = $DATA['admin_url'];
		}		
		elseif(isset($_GET['mode']) && $_GET['mode'] == 'settings'){
			$TMPL_old = $TMPL; $TMPL = array();
			$TMPL['url'] = $settings['site_url']; 
			$TMPL['admin_url'] = $DATA['admin_url'];
			
			$page_title  = $LNG['app_settings'];
			$TMPL['page_heading']  = $LNG['app_settings'];
			$page_sub_title  = ' ';
		
			$manageApps = new manageApps();
			$manageApps->db = $db;
			$manageApps->url = $settings['site_url'];
			$manageApps->per_page = $settings['perpage'];
			$manageApps->admin_url = $DATA['admin_url'];
			
			$getAppSettings = $manageApps->getAppSettings($_GET['id']);
			$getApp = $manageApps->getApp($_GET['id']);
			
			$TMPL['cordi_image']      = $getAppSettings['cordi_image'];
			$TMPL['cordi_image2']     = $getAppSettings['cordi_image2'];
			$TMPL['cordi_name']       = $getAppSettings['cordi_name'];
			$TMPL['cordi_name2']      = $getAppSettings['cordi_name2'];
			$TMPL['show_name']        = $getAppSettings['show_name'];
			$TMPL['currentAppType']   = $getApp['type'];
			$TMPL['currentAppID']     = $_GET['id'];
			$TMPL['currentAppBG']     = $settings['site_url'].'/'.$getApp['bgimage'];
			
			$dataUser    = $getAppSettings['dataUser'];
			$dataUser1   = explode(',',$dataUser);
			$dataFriend  = $getAppSettings['dataFriend'];
			$dataImage   = $getAppSettings['cordi_image'];
			$dataImage2  = $getAppSettings['cordi_image2'];
			$dataFriend1 = explode(',',$dataFriend);
			$dataImg     = explode(',',$dataImage);
			$dataImg2    = explode(',',$dataImage2);
			$dataResult  = explode('*',$getAppSettings['dataResult']);
			$count = $getAppSettings['box_count'];
			if($count == 0){
					$TMPL['box_count_0'] = ' selected="selected"';		
					for($j = 1; $j <= 5; $j++){
					    $TMPL['contentbox'.$j.'_show'] = "display:none;";
					}
			}
			else{
				for($i = 1; $i <= $count; $i++){
					$TMPL['box_count_'.$i] = ' selected="selected"';	
					$TMPL['show_content_box'] = ' style="display:block"';
					$TMPL['content'.$i.'_show'] = ' style="display:block"';
					$TMPL['contentbox'.$i.'_show'] = ' display:block';
					}
			}
		
		
			$uImgWidth = str_replace('I1WIDTH:','',$dataImg[0]);
			
			if($uImgWidth == 0){
				$TMPL['uImgWidth'] = '180';
			}else{
				$TMPL['uImgWidth'] = $uImgWidth;
			}
			
			$TMPL['uImgLeft'] = str_replace('I1LEFT:','',$dataImg[1]);
			$TMPL['uImgTop'] = str_replace('I1TOP:','',$dataImg[2]);
			
			$iImgWidth = str_replace('ImgWIDTH:','',$dataImg[3]);
			
			if($iImgWidth == 0){
				$TMPL['iImgWidth'] = '180';
			}else{
				$TMPL['iImgWidth'] = $iImgWidth;
			}
			
			$TMPL['iImgHeight'] = str_replace('ImgHEIGHT:','',$dataImg[4]);
			$TMPL['iImgLeft'] = str_replace('ImgLEFT:','',$dataImg[5]);
			$TMPL['iImgTop'] = str_replace('ImgTOP:','',$dataImg[6]);
			
			$fImgWidth = str_replace('I2WIDTH:','',$dataImg2[0]);
			
			if($fImgWidth == 0){
				$TMPL['fImgWidth'] = '180';
			}else{
				$TMPL['fImgWidth'] = $fImgWidth;
			}
			
			$TMPL['fImgLeft'] = str_replace('I2LEFT:','',$dataImg2[1]);
			$TMPL['fImgTop'] = str_replace('I2TOP:','',$dataImg2[2]);
			
			$f2ImgWidth = str_replace('I3WIDTH:','',$dataImg2[3]);
			
			if($f2ImgWidth == 0){
				$TMPL['f2ImgWidth'] = '180';
			}else{
				$TMPL['f2ImgWidth'] = $f2ImgWidth;
			}
			
			$TMPL['f2ImgLeft'] = str_replace('I3LEFT:','',$dataImg2[4]);
			$TMPL['f2ImgTop'] = str_replace('I3TOP:','',$dataImg2[5]);
			
			$f3ImgWidth = str_replace('I4WIDTH:','',$dataImg2[6]);
			
			if($f3ImgWidth == 0){
				$TMPL['f3ImgWidth'] = '180';
			}else{
				$TMPL['f3ImgWidth'] = $f3ImgWidth;
			}
			
			$TMPL['f3ImgLeft'] = str_replace('I4LEFT:','',$dataImg2[7]);
			$TMPL['f3ImgTop'] = str_replace('I4TOP:','',$dataImg2[8]);
			
			$f4ImgWidth = str_replace('I5WIDTH:','',$dataImg2[9]);
			
			if($f4ImgWidth == 0){
				$TMPL['f4ImgWidth'] = '180';
			}else{
				$TMPL['f4ImgWidth'] = $f4ImgWidth;
			}
			
			$TMPL['f4ImgLeft'] = str_replace('I5LEFT:','',$dataImg2[10]);
			$TMPL['f4ImgTop'] = str_replace('I5TOP:','',$dataImg2[11]);
			
			$f5ImgWidth = str_replace('I6WIDTH:','',$dataImg2[12]);
			
			if($f5ImgWidth == 0){
				$TMPL['f5ImgWidth'] = '180';
			}else{
				$TMPL['f5ImgWidth'] = $f5ImgWidth;
			}
			
			$TMPL['f5ImgLeft'] = str_replace('I6LEFT:','',$dataImg2[13]);
			$TMPL['f5ImgTop'] = str_replace('I6TOP:','',$dataImg2[14]);
			
			$f6ImgWidth = str_replace('I7WIDTH:','',$dataImg2[15]);
			
			if($f6ImgWidth == 0){
				$TMPL['f6ImgWidth'] = '180';
			}else{
				$TMPL['f6ImgWidth'] = $f6ImgWidth;
			}
			
			$TMPL['f6ImgLeft'] = str_replace('I7LEFT:','',$dataImg2[16]);
			$TMPL['f6ImgTop'] = str_replace('I7TOP:','',$dataImg2[17]);
			
			$f7ImgWidth = str_replace('I8WIDTH:','',$dataImg2[18]);
			
			if($f7ImgWidth == 0){
				$TMPL['f7ImgWidth'] = '180';
			}else{
				$TMPL['f7ImgWidth'] = $f7ImgWidth;
			}
			
			$TMPL['f7ImgLeft'] = str_replace('I8LEFT:','',$dataImg2[19]);
			$TMPL['f7ImgTop'] = str_replace('I8TOP:','',$dataImg2[20]);
			
			$f8ImgWidth = str_replace('I9WIDTH:','',$dataImg2[21]);
			
			if($f8ImgWidth == 0){
				$TMPL['f8ImgWidth'] = '180';
			}else{
				$TMPL['f8ImgWidth'] = $f8ImgWidth;
			}
			
			$TMPL['f8ImgLeft'] = str_replace('I9LEFT:','',$dataImg2[22]);
			$TMPL['f8ImgTop'] = str_replace('I9TOP:','',$dataImg2[23]);
			
			$f9ImgWidth = str_replace('I10WIDTH:','',$dataImg2[24]);
			
			if($f9ImgWidth == 0){
				$TMPL['f9ImgWidth'] = '180';
			}else{
				$TMPL['f9ImgWidth'] = $f9ImgWidth;
			}
			
			
			$TMPL['f9ImgLeft'] = str_replace('I10LEFT:','',$dataImg2[25]);
			$TMPL['f9ImgTop'] = str_replace('I10TOP:','',$dataImg2[26]);
			
			$f10ImgWidth = str_replace('I11WIDTH:','',$dataImg2[27]);
			
			if($f10ImgWidth == 0){
				$TMPL['f10ImgWidth'] = '180';
			}else{
				$TMPL['f10ImgWidth'] = $f10ImgWidth;
			}
			
			$TMPL['f10ImgLeft'] = str_replace('I11LEFT:','',$dataImg2[28]);
			$TMPL['f10ImgTop'] = str_replace('I11TOP:','',$dataImg2[29]);
			
			$TMPL['CBoxLeft'] = str_replace('C1LEFT:','',$dataUser1[0]);
			$TMPL['CBoxTop'] = str_replace('C1TOP:','',$dataUser1[1]);
			
			$TMPL['CBox2Left'] = str_replace('C2LEFT:','',$dataUser1[2]);
			$TMPL['CBox2Top'] = str_replace('C2TOP:','',$dataUser1[3]);
			
			$TMPL['CBox3Left'] = str_replace('C3LEFT:','',$dataUser1[4]);
			$TMPL['CBox3Top'] = str_replace('C3TOP:','',$dataUser1[5]);
			
			$TMPL['CBox4Left'] = str_replace('C4LEFT:','',$dataUser1[6]);
			$TMPL['CBox4Top'] = str_replace('C4TOP:','',$dataUser1[7]);
			
			$TMPL['CBox5Left'] = str_replace('C5LEFT:','',$dataUser1[8]);
			$TMPL['CBox5Top'] = str_replace('C5TOP:','',$dataUser1[9]);
			
			$TMPL['nameBoxColor'] = str_replace('NTCOLOR:#','',$dataUser1[10]);
			$TMPL['nameBoxSize'] = str_replace('NTSIZE:','',$dataUser1[11]);
			
			$TMPL['nameBoxLeft'] = str_replace('N1LEFT:','',$dataUser1[25]);
			$TMPL['nameBoxTop'] = str_replace('N1TOP:','',$dataUser1[26]);
			
			$TMPL['nameBox2Left'] = str_replace('N2LEFT:','',$dataFriend1[25]);
			$TMPL['nameBox2Top'] = str_replace('N2TOP:','',$dataFriend1[26]);
			
			$TMPL['nameBox3Left'] = str_replace('N3LEFT:','',$dataFriend1[43]);
			$TMPL['nameBox3Top'] = str_replace('N3TOP:','',$dataFriend1[44]);
			
			$TMPL['nameBox4Left'] = str_replace('N4LEFT:','',$dataFriend1[45]);
			$TMPL['nameBox4Top'] = str_replace('N4TOP:','',$dataFriend1[46]);
			
			$TMPL['nameBox5Left'] = str_replace('N5LEFT:','',$dataFriend1[47]);
			$TMPL['nameBox5Top'] = str_replace('N5TOP:','',$dataFriend1[48]);
			
			$TMPL['nameBox6Left'] = str_replace('N6LEFT:','',$dataFriend1[49]);
			$TMPL['nameBox6Top'] = str_replace('N6TOP:','',$dataFriend1[50]);
			
			$TMPL['nameBox7Left'] = str_replace('N7LEFT:','',$dataFriend1[51]);
			$TMPL['nameBox7Top'] = str_replace('N7TOP:','',$dataFriend1[52]);
			
			$TMPL['nameBox8Left'] = str_replace('N8LEFT:','',$dataFriend1[53]);
			$TMPL['nameBox8Top'] = str_replace('N8TOP:','',$dataFriend1[54]);
			
			$TMPL['nameBox9Left'] = str_replace('N9LEFT:','',$dataFriend1[55]);
			$TMPL['nameBox9Top'] = str_replace('N9TOP:','',$dataFriend1[56]);
			
			$TMPL['nameBox10Left'] = str_replace('N10LEFT:','',$dataFriend1[57]);
			$TMPL['nameBox10Top'] = str_replace('N10TOP:','',$dataFriend1[58]);
			
			$TMPL['nameBox11Left'] = str_replace('N11LEFT:','',$dataFriend1[59]);
			$TMPL['nameBox11Top'] = str_replace('N11TOP:','',$dataFriend1[60]);
			
			$TMPL['CSTART'] = str_replace('CStart:','',$dataUser1[22]);
			$TMPL['CEND'] = str_replace('CEnd:','',$dataUser1[23]);
			
			$TMPL['CBoxColor'] = str_replace('BTCOLOR:#','',$dataUser1[12]);
			$TMPL['CBoxSize'] = str_replace('BTSIZE:','',$dataUser1[13]);
			
			$TMPL['CBox2Size'] = str_replace('BT2SIZE:','',$dataUser1[15]);
			$TMPL['CBox2Color'] = str_replace('BT2COLOR:#','',$dataUser1[14]);
			
			$TMPL['CBox3Size'] = str_replace('BT3SIZE:','',$dataUser1[17]);
			$TMPL['CBox3Color'] = str_replace('BT3COLOR:#','',$dataUser1[16]);
			
			$TMPL['CBox4Size'] = str_replace('BT4SIZE:','',$dataUser1[18]);
			$TMPL['CBox4Color'] = str_replace('BT4COLOR:#','',$dataUser1[19]);
			
			$TMPL['CBox5Size'] = str_replace('BT5SIZE:','',$dataUser1[20]);
			$TMPL['CBox5Color'] = str_replace('BT5COLOR:#','',$dataUser1[21]);
			
			$FFamily1  = str_replace('NBOXFF:','',$dataUser1[27]);
			$FFamily2  = str_replace('CBOXFF:','',$dataUser1[28]);
			$FFamily3  = str_replace('CBOX2FF:','',$dataUser1[29]);
			$FFamily4  = str_replace('CBOX3FF:','',$dataUser1[30]);
			$FFamily5  = str_replace('CBOX4FF:','',$dataUser1[31]);
			$FFamily6  = str_replace('CBOX5FF:','',$dataUser1[32]);
			
			$TMPL['NBOXFonts']= $manageApps->getFonts($FFamily1);	
			$TMPL['CBOXFonts']= $manageApps->getFonts($FFamily2);	
			$TMPL['CBOX2Fonts']= $manageApps->getFonts($FFamily3);	
			$TMPL['CBOX3Fonts']= $manageApps->getFonts($FFamily4);	
			$TMPL['CBOX4Fonts']= $manageApps->getFonts($FFamily5);	
			$TMPL['CBOX5Fonts']= $manageApps->getFonts($FFamily6);	
			
			$calCType = str_replace('CalcType:','',$dataUser1[24]);
			
			$TMPL['randLimit'] = str_replace('rLimit:','',$dataUser1[34]);
			$TMPL['randLimit2'] = str_replace('rLimit2:','',$dataUser1[36]);
			$TMPL['randLimit3'] = str_replace('rLimit3:','',$dataUser1[38]);
			$TMPL['randLimit4'] = str_replace('rLimit4:','',$dataUser1[40]);
			$TMPL['randLimit5'] = str_replace('rLimit5:','',$dataUser1[42]);
			
			
			$appContent = str_replace('Content:','',$dataResult[0]);
			$appContent2 = str_replace('Content2:','',$dataResult[1]);
			$appContent3 = str_replace('Content3:','',$dataResult[2]);
			$appContent4 = str_replace('Content4:','',$dataResult[3]);
			$appContent5 = str_replace('Content5:','',$dataResult[4]);
			
			if($appContent != 0 || $appContent != ''){
			$TMPL['appContent'] = $appContent;	
			}
			if($appContent2 != 0 || $appContent2 != ''){
			$TMPL['appContent2'] = $appContent2;	
			}
			if($appContent3 != 0 || $appContent3 != ''){
			$TMPL['appContent3'] = $appContent3;	
			}
			if($appContent4 != 0 || $appContent4 != ''){
			$TMPL['appContent4'] = $appContent4;	
			}
			if($appContent5 != 0 || $appContent5 != ''){
			$TMPL['appContent5'] = $appContent5;	
			}
			
			if($calCType == 0){
			$TMPL['caltype0'] = ' checked="checked"';	
			}
			elseif($calCType == 1){
			$TMPL['caltype1'] = ' checked="checked"';	
			}
			
			$gType  = str_replace('gType1:','',$dataUser1[44]);
			$gType2 = str_replace('gType2:','',$dataUser1[45]);
			$gType3 = str_replace('gType3:','',$dataUser1[46]);
			$gType4 = str_replace('gType4:','',$dataUser1[47]);
			$gType5 = str_replace('gType5:','',$dataUser1[48]);
			
			if($gType == 1){
				$TMPL['boxGType_1']  = ' selected="selected"';
				$TMPL['box1content'] = ' style="display:block;"';
				$TMPL['genderBox1']  = ' style="display:none"';
				$TMPL['genderBox2']  = ' style="display:none"';
			}
			elseif($gType == 2){
				$TMPL['boxGType_2'] = ' selected="selected"';
				$TMPL['box1content'] = ' style="display:none;"';
				$TMPL['genderBox1']      = ' style="display:block"';
				$TMPL['genderBox2']      = ' style="display:block"';
			}
			
			if($gType2 == 1){
				$TMPL['box2GType_1'] = ' selected="selected"';
				$TMPL['box2content'] = ' style="display:block;"';
				$TMPL['genderBox3']  = ' style="display:none"';
				$TMPL['genderBox4']  = ' style="display:none"';
			}
			elseif($gType2 == 2){
				$TMPL['box2GType_2'] = ' selected="selected"';
				$TMPL['box2content'] = ' style="display:none;"';
				$TMPL['genderBox3']      = ' style="display:block"';
				$TMPL['genderBox4']      = ' style="display:block"';
			}
			
			if($gType3 == 1){
				$TMPL['box3GType_1'] = ' selected="selected"';
				$TMPL['box3content'] = ' style="display:block;"';
				$TMPL['genderBox5']  = ' style="display:none"';
				$TMPL['genderBox6']  = ' style="display:none"';
			}
			elseif($gType3 == 2){
				$TMPL['box3GType_2'] = ' selected="selected"';
				$TMPL['box3content'] = ' style="display:none;"';
				$TMPL['genderBox5']      = ' style="display:block"';
				$TMPL['genderBox6']      = ' style="display:block"';
			}
			
			if($gType4 == 1){
				$TMPL['box4GType_1'] = ' selected="selected"';
				$TMPL['box4content'] = ' style="display:block;"';
				$TMPL['genderBox7']  = ' style="display:none"';
				$TMPL['genderBox8']  = ' style="display:none"';
			}
			elseif($gType4 == 2){
				$TMPL['box4GType_2'] = ' selected="selected"';
				$TMPL['box4content'] = ' style="display:none;"';
				$TMPL['genderBox7']      = ' style="display:block"';
				$TMPL['genderBox8']      = ' style="display:block"';
			}
			
			if($gType5 == 1){
				$TMPL['box5GType_1'] = ' selected="selected"';
				$TMPL['box5content'] = ' style="display:block;"';
				$TMPL['genderBox9']  = ' style="display:none"';
				$TMPL['genderBox10'] = ' style="display:none"';
			}
			elseif($gType5 == 2){
				$TMPL['box5GType_2'] = ' selected="selected"';
				$TMPL['box5content'] = ' style="display:none;"';
				$TMPL['genderBox9']  = ' style="display:block"';
				$TMPL['genderBox10'] = ' style="display:block"';
			}
			
			
			$randType  = str_replace('rType:','',$dataUser1[33]);
			$randType2 = str_replace('rType2:','',$dataUser1[35]);
			$randType3 = str_replace('rType3:','',$dataUser1[37]);
			$randType4 = str_replace('rType4:','',$dataUser1[39]);
			$randType5 = str_replace('rType5:','',$dataUser1[41]);
			$namtype = str_replace('NTYPE:','',$dataUser1[43]);
			$boxMaleGenderBox = str_replace('GMB1:','',$dataResult[5]);
			$boxFemaleGenderBox = str_replace('GFB1:','',$dataResult[6]);
			$boxMaleGenderBox2 = str_replace('GMB2:','',$dataResult[7]);
			$boxFemaleGenderBox2 = str_replace('GFB2:','',$dataResult[8]);
			$boxMaleGenderBox3 = str_replace('GMB3:','',$dataResult[9]);
			$boxFemaleGenderBox3 = str_replace('GFB3:','',$dataResult[10]);
			$boxMaleGenderBox4 = str_replace('GMB4:','',$dataResult[11]);
			$boxFemaleGenderBox4 = str_replace('GFB4:','',$dataResult[12]);
			$boxMaleGenderBox5 = str_replace('GMB5:','',$dataResult[13]);
			$boxFemaleGenderBox5 = str_replace('GFB5:','',$dataResult[14]);
			
			if(!empty($boxMaleGenderBox)){
				$TMPL['boxMaleGenderBox'] = $boxMaleGenderBox;
			}
			else{
				$TMPL['boxMaleGenderBox'] = '';
			}
			if(!empty($boxFemaleGenderBox)){
				$TMPL['boxFemaleGenderBox'] = $boxFemaleGenderBox;
			}
			else{
				$TMPL['boxFemaleGenderBox'] = '';
			}
			
			if(!empty($boxMaleGenderBox2)){
				$TMPL['boxMaleGenderBox2'] = $boxMaleGenderBox2;
			}
			else{
				$TMPL['boxMaleGenderBox2'] = '';
			}
			if(!empty($boxFemaleGenderBox2)){
				$TMPL['boxFemaleGenderBox2'] = $boxFemaleGenderBox2;
			}
			else{
				$TMPL['boxFemaleGenderBox2'] = '';
			}
			
			if(!empty($boxMaleGenderBox3)){
				$TMPL['boxMaleGenderBox3'] = $boxMaleGenderBox3;
			}
			else{
				$TMPL['boxMaleGenderBox3'] = '';
			}
			if(!empty($boxFemaleGenderBox3)){
				$TMPL['boxFemaleGenderBox3'] = $boxFemaleGenderBox3;
			}
			else{
				$TMPL['boxFemaleGenderBox3'] = '';
			}
			
			if(!empty($boxMaleGenderBox4)){
				$TMPL['boxMaleGenderBox4'] = $boxMaleGenderBox4;
			}
			else{
				$TMPL['boxMaleGenderBox4'] = '';
			}
			if(!empty($boxFemaleGenderBox4)){
				$TMPL['boxFemaleGenderBox4'] = $boxFemaleGenderBox4;
			}
			else{
				$TMPL['boxFemaleGenderBox4'] = '';
			}
			
			if(!empty($boxMaleGenderBox5)){
				$TMPL['boxMaleGenderBox5'] = $boxMaleGenderBox5;
			}
			else{
				$TMPL['boxMaleGenderBox5'] = '';
			}
			if(!empty($boxFemaleGenderBox5)){
				$TMPL['boxFemaleGenderBox5'] = $boxFemaleGenderBox5;
			}
			else{
				$TMPL['boxFemaleGenderBox5'] = '';
			}
			
			if($randType == 1){
			$TMPL['boxType_1']       = ' selected="selected"';	
			$TMPL['randTypeStats']   = ' style="display:none"';
			$TMPL['help_block']      = ' style="display:none"';
			$TMPL['help_block12']    = ' style="display:none"';
			}
			elseif($randType == 2){
			$TMPL['boxType_2']       = ' selected="selected"';	
			$TMPL['randTypeStats']   = ' style="display:block"';
			$TMPL['help_block']      = ' style="display:block"';
			$TMPL['help_block12']    = ' style="display:block"';
			}
			elseif($randType == 3){
			$TMPL['boxType_3']       = ' selected="selected"';	
			$TMPL['randTypeStats']   = ' style="display:none"';
			$TMPL['help_block']      = ' style="display:none"';
			$TMPL['help_block12']    = ' style="display:none"';
			$TMPL['box1content']     = ' style="display:none"';
			}
			elseif($randType == 4){
			$TMPL['boxType_4']       = ' selected="selected"';	
			$TMPL['randTypeStats']   = ' style="display:none"';
			$TMPL['help_block']      = ' style="display:none"';
			$TMPL['help_block12']    = ' style="display:none"';
			$TMPL['box1content']     = ' style="display:none"';
			}
			elseif($randType == 5){
			$TMPL['boxType_5']       = ' selected="selected"';	
			$TMPL['randTypeStats']   = ' style="display:none"';
			$TMPL['help_block']      = ' style="display:none"';
			$TMPL['help_block12']    = ' style="display:none"';
			$TMPL['box1content']     = ' style="display:none"';
			}
			elseif($randType == 6){
			$TMPL['boxType_6']       = ' selected="selected"';	
			$TMPL['randTypeStats']   = ' style="display:none"';
			$TMPL['help_block']      = ' style="display:none"';
			$TMPL['help_block12']    = ' style="display:none"';
			$TMPL['box1content']     = ' style="display:none"';
			}
			elseif($randType == 7){
			$TMPL['boxType_7']       = ' selected="selected"';	
			$TMPL['randTypeStats']   = ' style="display:none"';
			$TMPL['help_block']      = ' style="display:none"';
			$TMPL['help_block12']    = ' style="display:none"';
			$TMPL['box1content']     = ' style="display:none"';
			}
			
			if($randType2 == 1){
			$TMPL['box2Type_1']      = ' selected="selected"';	
			$TMPL['randTypeStats2']  = ' style="display:none"';
			$TMPL['help_block2']     = ' style="display:none"';
			$TMPL['help_block22']    = ' style="display:none"';
			}
			elseif($randType2 == 2){
			$TMPL['box2Type_2']      = ' selected="selected"';	
			$TMPL['randTypeStats2']  = ' style="display:block"';
			$TMPL['help_block2']     = ' style="display:block"';
			$TMPL['help_block22']    = ' style="display:block"';
			}
			elseif($randType2 == 3){
			$TMPL['box2Type_3']      = ' selected="selected"';	
			$TMPL['randTypeStats2']  = ' style="display:none"';
			$TMPL['help_block2']     = ' style="display:none"';
			$TMPL['help_block22']    = ' style="display:none"';
			$TMPL['box2content']     = ' style="display:none"';
			}
			elseif($randType2 == 4){
			$TMPL['box2Type_4']      = ' selected="selected"';	
			$TMPL['randTypeStats2']  = ' style="display:none"';
			$TMPL['help_block2']     = ' style="display:none"';
			$TMPL['help_block22']    = ' style="display:none"';
			$TMPL['box2content']     = ' style="display:none"';
			}
			elseif($randType2 == 5){
			$TMPL['box2Type_5']      = ' selected="selected"';	
			$TMPL['randTypeStats2']  = ' style="display:none"';
			$TMPL['help_block2']     = ' style="display:none"';
			$TMPL['help_block22']    = ' style="display:none"';
			$TMPL['box2content']     = ' style="display:none"';
			}
			elseif($randType2 == 6){
			$TMPL['box2Type_6']      = ' selected="selected"';	
			$TMPL['randTypeStats2']  = ' style="display:none"';
			$TMPL['help_block2']     = ' style="display:none"';
			$TMPL['help_block22']    = ' style="display:none"';
			$TMPL['box2content']     = ' style="display:none"';
			}
			elseif($randType2 == 7){
			$TMPL['box2Type_7']      = ' selected="selected"';	
			$TMPL['randTypeStats2']  = ' style="display:none"';
			$TMPL['help_block2']     = ' style="display:none"';
			$TMPL['help_block22']    = ' style="display:none"';
			$TMPL['box2content']     = ' style="display:none"';
			}
			
			if($randType3 == 1){
			$TMPL['box3Type_1']      = ' selected="selected"';	
			$TMPL['randTypeStats3']  = ' style="display:none"';
			$TMPL['help_block3']     = ' style="display:none"';
			$TMPL['help_block32']    = ' style="display:none"';
			}
			elseif($randType3 == 2){
			$TMPL['box3Type_2']      = ' selected="selected"';	
			$TMPL['randTypeStats3']  = ' style="display:block"';
			$TMPL['help_block3']     = ' style="display:block"';
			$TMPL['help_block32']    = ' style="display:block"';
			}
			elseif($randType3 == 3){
			$TMPL['box3Type_3']      = ' selected="selected"';	
			$TMPL['randTypeStats3']  = ' style="display:none"';
			$TMPL['help_block3']     = ' style="display:none"';
			$TMPL['help_block32']    = ' style="display:none"';
			$TMPL['box3content']     = ' style="display:none"';
			}
			elseif($randType3 == 4){
			$TMPL['box3Type_4']      = ' selected="selected"';	
			$TMPL['randTypeStats3']  = ' style="display:none"';
			$TMPL['help_block3']     = ' style="display:none"';
			$TMPL['help_block32']    = ' style="display:none"';
			$TMPL['box3content']     = ' style="display:none"';
			}
			elseif($randType3 == 5){
			$TMPL['box3Type_5']      = ' selected="selected"';	
			$TMPL['randTypeStats3']  = ' style="display:none"';
			$TMPL['help_block3']     = ' style="display:none"';
			$TMPL['help_block32']    = ' style="display:none"';
			$TMPL['box3content']     = ' style="display:none"';
			}
			elseif($randType3 == 6){
			$TMPL['box3Type_6']      = ' selected="selected"';	
			$TMPL['randTypeStats3']  = ' style="display:none"';
			$TMPL['help_block3']     = ' style="display:none"';
			$TMPL['help_block32']    = ' style="display:none"';
			$TMPL['box3content']     = ' style="display:none"';
			}
			elseif($randType3 == 7){
			$TMPL['box3Type_7']      = ' selected="selected"';	
			$TMPL['randTypeStats3']  = ' style="display:none"';
			$TMPL['help_block3']     = ' style="display:none"';
			$TMPL['help_block32']    = ' style="display:none"';
			$TMPL['box3content']     = ' style="display:none"';
			}
			
			if($randType4 == 1){
			$TMPL['box4Type_1']      = ' selected="selected"';	
			$TMPL['randTypeStats4']  = ' style="display:none"';
			$TMPL['help_block4']     = ' style="display:none"';
			$TMPL['help_block42']    = ' style="display:none"';
			}
			elseif($randType4 == 2){
			$TMPL['box4Type_2']      = ' selected="selected"';	
			$TMPL['randTypeStats4']  = ' style="display:block"';
			$TMPL['help_block4']     = ' style="display:block"';
			$TMPL['help_block42']    = ' style="display:block"';
			}
			elseif($randType4 == 3){
			$TMPL['box4Type_3']      = ' selected="selected"';	
			$TMPL['randTypeStats4']  = ' style="display:none"';
			$TMPL['help_block4']     = ' style="display:none"';
			$TMPL['help_block42']    = ' style="display:none"';
			}
			elseif($randType4 == 4){
			$TMPL['box4Type_4']      = ' selected="selected"';	
			$TMPL['randTypeStats4']  = ' style="display:none"';
			$TMPL['help_block4']     = ' style="display:none"';
			$TMPL['help_block42']    = ' style="display:none"';
			$TMPL['box4content']     = ' style="display:none"';
			}
			elseif($randType4 == 5){
			$TMPL['box4Type_5']      = ' selected="selected"';	
			$TMPL['randTypeStats4']  = ' style="display:none"';
			$TMPL['help_block4']     = ' style="display:none"';
			$TMPL['help_block42']    = ' style="display:none"';
			$TMPL['box4content']     = ' style="display:none"';
			}
			elseif($randType4 == 6){
			$TMPL['box4Type_6']      = ' selected="selected"';	
			$TMPL['randTypeStats4']  = ' style="display:none"';
			$TMPL['help_block4']     = ' style="display:none"';
			$TMPL['help_block42']    = ' style="display:none"';
			$TMPL['box4content']     = ' style="display:none"';
			}
			elseif($randType4 == 7){
			$TMPL['box4Type_7']      = ' selected="selected"';	
			$TMPL['randTypeStats4']  = ' style="display:none"';
			$TMPL['help_block4']     = ' style="display:none"';
			$TMPL['help_block42']    = ' style="display:none"';
			$TMPL['box4content']     = ' style="display:none"';
			}
			
			if($randType5 == 1){
			$TMPL['box5Type_1']      = ' selected="selected"';	
			$TMPL['randTypeStats5']  = ' style="display:none"';
			$TMPL['help_block5']     = ' style="display:none"';
			$TMPL['help_block52']    = ' style="display:none"';
			}
			elseif($randType5 == 2){
			$TMPL['box5Type_2']      = ' selected="selected"';	
			$TMPL['randTypeStats5']  = ' style="display:block"';
			$TMPL['help_block5']     = ' style="display:block"';
			$TMPL['help_block52']    = ' style="display:block"';
			}
			elseif($randType5 == 3){
			$TMPL['box5Type_3']      = ' selected="selected"';	
			$TMPL['randTypeStats5']  = ' style="display:none"';
			$TMPL['help_block5']     = ' style="display:none"';
			$TMPL['help_block52']    = ' style="display:none"';
			$TMPL['box5content']     = ' style="display:none"';
			}
			elseif($randType5 == 4){
			$TMPL['box5Type_4']      = ' selected="selected"';	
			$TMPL['randTypeStats5']  = ' style="display:none"';
			$TMPL['help_block5']     = ' style="display:none"';
			$TMPL['help_block52']    = ' style="display:none"';
			$TMPL['box5content']     = ' style="display:none"';
			}
			elseif($randType5 == 5){
			$TMPL['box5Type_5']      = ' selected="selected"';	
			$TMPL['randTypeStats5']  = ' style="display:none"';
			$TMPL['help_block5']     = ' style="display:none"';
			$TMPL['help_block52']    = ' style="display:none"';
			$TMPL['box5content']     = ' style="display:none"';
			}
			elseif($randType5 == 6){
			$TMPL['box5Type_6']      = ' selected="selected"';	
			$TMPL['randTypeStats5']  = ' style="display:none"';
			$TMPL['help_block5']     = ' style="display:none"';
			$TMPL['help_block52']    = ' style="display:none"';
			$TMPL['box5content']     = ' style="display:none"';
			}
			elseif($randType5 == 7){
			$TMPL['box5Type_7']      = ' selected="selected"';	
			$TMPL['randTypeStats5']  = ' style="display:none"';
			$TMPL['help_block5']     = ' style="display:none"';
			$TMPL['help_block52']    = ' style="display:none"';
			$TMPL['box5content']     = ' style="display:none"';
			}
			
			if($namtype == 0){
			$TMPL['ntype0']      = ' selected="selected"';	
			}
			elseif($namtype == 1){
			$TMPL['ntype1']      = ' selected="selected"';	
			}
			elseif($namtype == 2){
			$TMPL['ntype2']      = ' selected="selected"';	
			}
			
			if($getAppSettings['show_name'] == 1){
				$TMPL['show1'] = ' selected="selected"';
				$TMPL['box_show1'] = '';
				if($getApp['type'] == 2 || $getApp['type'] == 4 || $getApp['type'] == 6){
				$TMPL['box_show2'] = ' style="display:block"';
				$TMPL['namebox_show2'] = 'display:block';
				}
				else{
				$TMPL['box_show2'] = ' style="display:none"';
				$TMPL['namebox_show2'] = 'display:none';
				}
			}
			else{
				$TMPL['show0'] = ' selected="selected"';
				$TMPL['box_show1'] = ' style="display:none"';
				$TMPL['namebox_show1'] = 'display:none';
			}
			if($getApp['type'] != 0 || $getApp['type'] != ''){
		    $skin = new skin('apps/app_'.$getApp['type'].'_settings'); 
			$appSkin = $skin->make();
			}
			else{
		    $skin = new skin('apps/app_settings');
			$appSkin = $skin->make();
			}
			$page .= $appSkin;
			$TMPL = $TMPL_old; 
			unset($TMPL_old);
			$TMPL['inner_content'] = $page;	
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