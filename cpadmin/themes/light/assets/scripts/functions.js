var calc_box_select = 'calc_box1';
var mode_box_users = 1;
var img_select = ''; 

$(document).on('mouseover', '.rotate_img', function(){
    var tc = $(this);
    tc.rotatable({
        handle:tc.children('.rotate.left, .rotate.right')
    });
    return true;
});
$(document).on('mouseover', '.rotate_txt', function(){
    var tc = $(this);
    tc.rotatable({
        handle:tc.children('.rotate.left, .rotate.right')
    });
    return true;
});

$(window).load(function(){
    $.post(baseUrl+"/requests/counter.php",{type: "1"},function(data){
		$("#today_users").html('<span data-counter="counterup" data-value="'+data.tusers+'">'+data.tusers+'</span>');
		$("#today_players").html('<span data-counter="counterup" data-value="'+data.tplayers+'">'+data.tplayers+'</span>');
		$("#active_apps").html('<span data-counter="counterup" data-value="'+data.aapps+'">'+data.aapps+'</span>');
		$("#total_views").html('<span data-counter="counterup" data-value="'+data.tviews+'">'+data.tviews+'</span>');
		$("#total_users").html('<span data-counter="counterup" data-value="'+data.ttusers+'">'+data.ttusers+'</span>');
		$("#total_players").html('<span data-counter="counterup" data-value="'+data.ttplayers+'">'+data.ttplayers+'</span>');
		$("#total_apps").html('<span data-counter="counterup" data-value="'+data.ttapps+'">'+data.ttapps+'</span>');
		$("#total_shares").html('<span data-counter="counterup" data-value="'+data.shares+'">'+data.shares+'</span>');
	}, "json");
});

function load_more(start, type) {
	if(type == 1) {
		holder = 'players';
	} else if(type == 2){
		holder = 'users';
	} else if(type == 3){
		holder = 'apps';
	} else if(type == 4){
		holder = 'library';
	} else if(type == 5){
		holder = 'languages';
	} else if(type == 6){
		holder = 'admins';
	} else if(type == 7){
		holder = 'pages';
	} else if(type == 8){
		holder = 'ads';
	} else{
		holder = 'all';
	}
	$('.more-'+holder).html('<div class="load_more"><div class="preloader preloader-center"></div></div>');
	
	$.ajax({
		type: "POST",
		url: baseUrl+"/requests/load_more.php",
		data: "start="+start+"&type="+type, 
		cache: false,
		success: function(html) {
			$('.more-'+holder).remove();
			
			$('#'+holder).append(html);
		}
	});
}

$(document).ready(function(){
var user_box_select = setInterval(function(){
	        if($(".box_selects").length > 0){
    		    clearInterval(user_box_select); 
	    		console.log("SetInterval Clear");
                $('.box_selects')
			      .resizable({
                    aspectRatio: 16 / 16,
	                containment: ".box-text-edit",
                    minHeight: 50,
                    minWidth: 50,
					handles: 'ne, se, sw, nw'
                  }) 
			      .draggable({
		            cursor: 'move',	
		            containment: ".box-text-edit",
		            scroll: false
				  });
		    }
	    },500);
		
var img_box_select = setInterval(function(){
	        if($(".Imgbox_selects").length > 0){
    		    clearInterval(img_box_select); 
	    		console.log("SetInterval Clear");
                $('.Imgbox_selects')
			      .resizable({
	                containment: ".box-text-edit",
                    minHeight: 50,
                    minWidth: 50,
					handles: 'ne, se, sw, nw'
                  }) 
			      .draggable({
		            cursor: 'move',	
		            containment: ".box-text-edit",
		            scroll: false
				  });
		    }
	    },500);

var calc_box_select = setInterval(function(){
	        if($(".calc_box").length > 0){
    		    clearInterval(calc_box_select); 
	    		console.log("SetInterval Clear");
                $('.calc_box')
			      .resizable({
	                containment: ".box-text-edit",
                    minHeight: 80,
                    minWidth: 80
                  })
			      .draggable({
		            cursor: 'move',	
		            containment: ".box-text-edit",
		            scroll: false
				  });
		    }
	    },500);
		
var name_box_select = setInterval(function(){
	        if($(".name_box").length > 0){
    		    clearInterval(name_box_select); 
	    		console.log("SetInterval Clear");
                $('.name_box')
			      .resizable({
	                containment: ".box-text-edit",
                    minHeight: 20,
                    minWidth: 20,
					handles: 'ne, se, sw, nw'
                  })
			      .draggable({
		            cursor: 'move',	
		            containment: ".box-text-edit",
		            scroll: false
				  });
		    }
	    },500);
		
var txt_box_select = setInterval(function(){
	        if($(".txt_box").length > 0){
    		    clearInterval(txt_box_select); 
	    		console.log("SetInterval Clear");
                $('.txt_box')
			      .resizable({
	                containment: ".box-text-edit",
                    minHeight: 20,
                    minWidth: 20
                  })
			      .draggable({
		            cursor: 'move',	
		            containment: ".box-text-edit",
		            scroll: false
				  });
		    }
	    },500);
		
$("#box_count").change(function() {
	box = $(this).val();
    console.log("box: "+box);
    if(box == 1){
		$("#calc_box1").show();
		$("#calc_box2").hide();
		$("#box_size").show();
		$("#box_family").show();
		$("#box2_size").hide();
		$("#box2_family").hide();
		$("#box_color").show();
		$("#box2_color").hide();
		$('#box_content').show();
	}else if(box == 2){
		$("#calc_box1").show();
		$("#calc_box2").show();
		$("#box_size").show();
		$("#box_family").show();
		$("#box2_family").show();
		$("#box2_size").show();	
		$("#box_color").show();
		$("#box2_color").show();
		$('#box_content').show();	
	}else if(box == 0){
		$("#calc_box2").hide();
		$("#calc_box1").hide();
		$("#box2_family").hide();
		$("#box_family").hide();
		$("#box_size").hide();
		$("#box_content").hide();
		$("#box_color").hide();
		$("#box2_size").hide();
		$("#box2_color").hide();
		$('#box_content').hide();
	} 
});

$("#randType").change(function() {
	$('#randomLimitStart').show();
});

$("#box_count2").change(function() {
	var box = $(this).val();
	console.log("box: "+box);
	var numItems = $('div.content-box.active').length;

	if(box == 0){
		$('.txt_box').hide();
		$('.content-box').hide();
	}
	else if(numItems >= box){
		for (var j = numItems; j > box; j--) {
			$('#txt_box'+j).hide();
			$('#box'+j).hide();
			$('#box'+j).removeClass('active');
		}	
	}
	else{
		for (var i = 1; i <= box; i++) {
			$('#txt_box'+i).show();
			$('#box'+i).show();
			$('#box'+i).addClass('active');
		}	
	}
	$('#box_content').show();
});

$("#show_name_box").change(function() {
	show = $(this).val();
	var type = $(this).attr('data-type');
    console.log("show: "+show);
    console.log("type: "+type);
    if(show == 1){
		$("#name_box1").show();
		if(type == 1 || type == 3){
		$("#name_box2").hide();	
		}
		else{
		$("#name_box2").show();	
		}
		if(type == 6 || type == 7 || type == 8 || type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#name_box2").show();	
			$("#name_box3").show();	
			$("#name_box4").show();	
			$("#name_box5").show();	
			$("#name_box6").show();	
			$("#name_box7").show();	
			$("#name_box8").show();	
			$("#name_box9").show();	
			$("#name_box10").show();	
			$("#name_box11").show();	
		}
		else{
			$("#name_box3").hide();	
			$("#name_box4").hide();	
			$("#name_box5").hide();	
			$("#name_box6").hide();	
			$("#name_box7").show();	
			$("#name_box8").show();	
			$("#name_box9").show();	
			$("#name_box10").show();	
			$("#name_box11").show();	
		}
		$("#name_box_settings").show();
	}else if(show == 0){
		$("#name_box1").hide();
		$("#name_box_settings").hide();
		$("#name_box2").show();	
		$("#name_box3").show();	
		$("#name_box4").show();	
		$("#name_box5").show();	
		$("#name_box6").show();	
		$("#name_box7").show();	
		$("#name_box8").show();	
		$("#name_box9").show();	
		$("#name_box10").show();	
		$("#name_box11").show();	
	}
});

$('#boxfontSize').keyup(function() { 
        var size = $(this).val();
        $("#txt_box1 .calc_txt").css('fontSize',size+'px');
        $("#calc_box1 .calc_txt").css('fontSize',size+'px');
});

$('#appName').keyup(function() { 
        var name = $(this).val();
		str = name.replace(/\s+/g, '-').toLowerCase();
		url = str.replace(/\?/g, '');
		console.log(str); 
        $("#appSlug").val(str);
        $("#appURL").val(document.location.origin+'/apps/'+url+'/');
});

$('#box2fontSize').keyup(function() { 
        var size = $(this).val();
        $("#txt_box2 .calc_txt").css('fontSize',size+'px');
        $("#calc_box2 .calc_txt").css('fontSize',size+'px');
});

$('#boxFontColor').change(function() { 
        var color = $(this).val();
        $("#txt_box1 .calc_txt").css('color','#'+color);
        $("#calc_box1 .calc_txt").css('color','#'+color);
});

$('#box2FontColor').change(function() { 
        var color = $(this).val();
        $("#txt_box2 .calc_txt").css('color','#'+color);
        $("#calc_box2 .calc_txt").css('color','#'+color);
});

$('#namefontSize').keyup(function() { 
        var size = $(this).val();
        $(".name_txt").css('fontSize',size+'px');
});

$('#nameFontColor').change(function() { 
        var color = $(this).val();
        $(".name_txt").css('color','#'+color);
});

$('#boxContentType').change(function() {
	var val = $(this).val();
	if (val == '3') {
		$('#randTypeStats').hide();     
		$('#helpblock').hide();
		$('#helpblock1').hide();
		$('#helpblock12').hide();
		$('#txtbox1').hide();
		$('#boxGender').hide();
	}
	else if (val == '2') {
		$('#randTypeStats').show();     
		$('#helpblock').show();
		$('#helpblock1').show();
		$('#helpblock12').show();
		$('#txtbox1').show();
		$('#boxGender').show();
	}
	else if (val == '4') {
		$('#randTypeStats').hide();     
		$('#helpblock').hide();
		$('#helpblock1').hide();
		$('#helpblock12').hide();
		$('#txtbox1').hide();
		$('#boxGender').hide();
	}
	else if (val == '5') {
		$('#randTypeStats').hide();     
		$('#helpblock').hide();
		$('#helpblock1').hide();
		$('#helpblock12').hide();
		$('#txtbox1').hide();
		$('#boxGender').hide();
	}
	else if (val == '6') {
		$('#randTypeStats').hide();     
		$('#helpblock').hide();
		$('#helpblock1').hide();
		$('#helpblock12').hide();
		$('#txtbox1').hide();
		$('#boxGender').hide();
	}
	else if (val == '7') {
		$('#randTypeStats').hide();     
		$('#helpblock').hide();
		$('#helpblock1').hide();
		$('#helpblock12').hide();
		$('#txtbox1').hide();
		$('#boxGender').hide();
	}
	else if (val == '8') {
		$('#randTypeStats').hide();     
		$('#helpblock').hide();
		$('#helpblock1').hide();
		$('#helpblock12').hide();
		$('#txtbox1').hide();
		$('#boxGender').hide();
	}
	else {
		$('#randTypeStats').hide();  
		$('#helpblock').hide(); 
		$('#helpblock1').hide();
		$('#helpblock12').hide();
		$('#txtbox1').show();
		$('#boxGender').show();
	}
});

$('#box2ContentType').change(function() {
	var val = $(this).val();
	if (val == '3') {
		$('#randTypeStats2').hide();   
		$('#helpblock21').hide();   
		$('#helpblock2').hide();
		$('#helpblock22').hide();
		$('#txtbox2').hide();
		$('#boxGender2').hide();
	}else if (val == '2') {
		$('#randTypeStats2').show();     
		$('#helpblock21').show();
		$('#helpblock2').show();
		$('#helpblock22').show();
		$('#txtbox2').show();
		$('#boxGender2').show();
	}
	else if (val == '4') {
		$('#randTypeStats2').hide();     
		$('#helpblock21').hide();
		$('#helpblock2').hide();
		$('#helpblock22').hide();
		$('#txtbox2').hide();
		$('#boxGender2').hide();
	}
	else if (val == '5') {
		$('#randTypeStats2').hide();     
		$('#helpblock21').hide();
		$('#helpblock2').hide();
		$('#helpblock22').hide();
		$('#txtbox2').hide();
		$('#boxGender2').hide();
	}
	else if (val == '6') {
		$('#randTypeStats2').hide();     
		$('#helpblock21').hide();
		$('#helpblock2').hide();
		$('#helpblock22').hide();
		$('#txtbox2').hide();
		$('#boxGender2').hide();
	}
	else if (val == '7') {
		$('#randTypeStats2').hide();     
		$('#helpblock21').hide();
		$('#helpblock2').hide();
		$('#helpblock22').hide();
		$('#txtbox2').hide();
		$('#boxGender2').hide();
	}
	else if (val == '8') {
		$('#randTypeStats2').hide();     
		$('#helpblock21').hide();
		$('#helpblock2').hide();
		$('#helpblock22').hide();
		$('#txtbox2').hide();
		$('#boxGender2').hide();
	}
	else {
		$('#randTypeStats2').hide();  
		$('#helpblock2').hide(); 
		$('#helpblock21').hide(); 
		$('#helpblock22').hide();
		$('#txtbox2').show();
		$('#boxGender2').show();
	}
});

$('#box3ContentType').change(function() {
	var val = $(this).val();
	if (val == '3') {
		$('#randTypeStats3').hide();     
		$('#helpblock31').hide();
		$('#helpblock3').hide();
		$('#helpblock32').hide();
		$('#txtbox3').hide();
		$('#boxGender3').hide();
	}else if (val == '2') {
		$('#randTypeStats3').show();     
		$('#helpblock3').show();
		$('#helpblock31').show();
		$('#helpblock32').show();
		$('#txtbox3').show();
		$('#boxGender3').show();
	}
	else if (val == '4') {
		$('#randTypeStats3').hide();     
		$('#helpblock31').hide();
		$('#helpblock3').hide();
		$('#helpblock32').hide();
		$('#txtbox3').hide();
		$('#boxGender3').hide();
	}
	else if (val == '5') {
		$('#randTypeStats3').hide();     
		$('#helpblock31').hide();
		$('#helpblock3').hide();
		$('#helpblock32').hide();
		$('#txtbox3').hide();
		$('#boxGender3').hide();
	}
	else if (val == '6') {
		$('#randTypeStats3').hide();     
		$('#helpblock31').hide();
		$('#helpblock3').hide();
		$('#helpblock32').hide();
		$('#txtbox3').hide();
		$('#boxGender3').hide();
	}
	else if (val == '7') {
		$('#randTypeStats3').hide();     
		$('#helpblock31').hide();
		$('#helpblock3').hide();
		$('#helpblock32').hide();
		$('#txtbox3').hide();
		$('#boxGender3').hide();
	}
	else if (val == '8') {
		$('#randTypeStats3').hide();     
		$('#helpblock31').hide();
		$('#helpblock3').hide();
		$('#helpblock32').hide();
		$('#txtbox3').hide();
		$('#boxGender3').hide();
	}
	else {
		$('#randTypeStats3').hide();  
		$('#helpblock3').hide(); 
		$('#helpblock31').hide(); 
		$('#helpblock32').hide();
		$('#txtbox3').show();
		$('#boxGender3').show();
	}
});

$('#box4ContentType').change(function() {
	var val = $(this).val();
	if (val == '3') {
		$('#randTypeStats4').hide();     
		$('#helpblock41').hide();
		$('#helpblock4').hide();
		$('#helpblock42').hide();
		$('#txtbox4').hide();
		$('#boxGender4').hide();
	}else if (val == '2') {
		$('#randTypeStats4').show();     
		$('#helpblock4').show();
		$('#helpblock41').show();
		$('#helpblock42').show();
		$('#txtbox4').show();
		$('#boxGender4').show();
	}
	else if (val == '4') {
		$('#randTypeStats4').hide();     
		$('#helpblock4').hide();
		$('#helpblock41').hide();
		$('#helpblock42').hide();
		$('#txtbox4').hide();
		$('#boxGender4').hide();
	}
	else if (val == '5') {
		$('#randTypeStats4').hide();     
		$('#helpblock4').hide();
		$('#helpblock41').hide();
		$('#helpblock42').hide();
		$('#txtbox4').hide();
		$('#boxGender4').hide();
	}
	else if (val == '6') {
		$('#randTypeStats4').hide();     
		$('#helpblock4').hide();
		$('#helpblock41').hide();
		$('#helpblock42').hide();
		$('#txtbox4').hide();
		$('#boxGender4').hide();
	}
	else if (val == '7') {
		$('#randTypeStats4').hide();     
		$('#helpblock4').hide();
		$('#helpblock41').hide();
		$('#helpblock42').hide();
		$('#txtbox4').hide();
		$('#boxGender4').hide();
	}
	else if (val == '8') {
		$('#randTypeStats4').hide();     
		$('#helpblock4').hide();
		$('#helpblock41').hide();
		$('#helpblock42').hide();
		$('#txtbox4').hide();
		$('#boxGender4').hide();
	}
	else {
		$('#randTypeStats4').hide();  
		$('#helpblock41').hide(); 
		$('#helpblock4').hide(); 
		$('#helpblock42').hide();
		$('#txtbox4').show();
		$('#boxGender4').show();
	}
});

$('#box5ContentType').change(function() {
	var val = $(this).val();
	if (val == '3') {
		$('#randTypeStats5').hide();     
		$('#helpblock51').hide();
		$('#helpblock5').hide();
		$('#helpblock52').hide();
		$('#txtbox5').hide();
		$('#boxGender5').hide();
	}else if (val == '2') {
		$('#randTypeStats5').show();     
		$('#helpblock51').show();
		$('#helpblock5').show();
		$('#helpblock52').show();
		$('#txtbox5').show();
		$('#boxGender5').show();
	}
	else if (val == '4') {
		$('#randTypeStats5').hide();  
		$('#helpblock5').hide(); 
		$('#helpblock51').hide(); 
		$('#helpblock52').hide();
		$('#txtbox5').hide();
		$('#boxGender5').hide();
	}
	else if (val == '5') {
		$('#randTypeStats5').hide();  
		$('#helpblock5').hide(); 
		$('#helpblock51').hide(); 
		$('#helpblock52').hide();
		$('#txtbox5').hide();
		$('#boxGender5').hide();
	}
	else if (val == '6') {
		$('#randTypeStats5').hide();  
		$('#helpblock5').hide(); 
		$('#helpblock51').hide(); 
		$('#helpblock52').hide();
		$('#txtbox5').hide();
		$('#boxGender5').hide();
	}
	else if (val == '7') {
		$('#randTypeStats5').hide();  
		$('#helpblock5').hide(); 
		$('#helpblock51').hide(); 
		$('#helpblock52').hide();
		$('#txtbox5').hide();
		$('#boxGender5').hide();
	}
	else if (val == '8') {
		$('#randTypeStats5').hide();  
		$('#helpblock5').hide(); 
		$('#helpblock51').hide(); 
		$('#helpblock52').hide();
		$('#txtbox5').hide();
		$('#boxGender5').hide();
	}
	else {
		$('#randTypeStats5').hide();  
		$('#helpblock5').hide(); 
		$('#helpblock51').hide(); 
		$('#helpblock52').hide();
		$('#txtbox5').show();
		$('#boxGender5').show();
	}
});

$('#boxGContentType').change(function() {
	var val = $(this).val();
	if (val == '1') {
		$('#genderBox1').hide();
		$('#genderBox2').hide();
		$('#txtbox1').show();
	}
	else {
		$('#genderBox1').show();
		$('#genderBox2').show();
		$('#txtbox1').hide();
	}
});

$('#box2GContentType').change(function() {
	var val = $(this).val();
	if (val == '1') {
		$('#genderBox3').hide();
		$('#genderBox4').hide();
		$('#txtbox2').show();
	}
	else {
		$('#genderBox3').show();
		$('#genderBox4').show();
		$('#txtbox2').hide();
	}
});

$('#box3GContentType').change(function() {
	var val = $(this).val();
	if (val == '1') {
		$('#genderBox5').hide();
		$('#genderBox6').hide();
		$('#txtbox3').show();
	}
	else {
		$('#genderBox5').show();
		$('#genderBox6').show();
		$('#txtbox3').hide();
	}
});

$('#box4GContentType').change(function() {
	var val = $(this).val();
	if (val == '1') {
		$('#genderBox7').hide();
		$('#genderBox8').hide();
		$('#txtbox4').show();
	}
	else {
		$('#genderBox7').show();
		$('#genderBox8').show();
		$('#txtbox4').hide();
	}
});

$('#box5GContentType').change(function() {
	var val = $(this).val();
	if (val == '1') {
		$('#genderBox9').hide();
		$('#genderBox10').hide();
		$('#txtbox5').show();
	}
	else {
		$('#genderBox9').show();
		$('#genderBox10').show();
		$('#txtbox5').hide();
	}
});
});

$(document).ready(function() {
    $("#add_app_settings").click(function() { 
	load_values();
	var id                  = $('input[name="app_id"]').val();
	var type                = $('input[name="app_type"]').val();
	var u_pos_left          = $('input[name="u_pos_left"]').val();
	var u_pos_top           = $('input[name="u_pos_top"]').val();
	var u_img_width         = $('input[name="u_img_width"]').val();
	var f_pos_left          = $('input[name="f_pos_left"]').val();
	var f_pos_top           = $('input[name="f_pos_top"]').val();
	var f_img_width         = $('input[name="f_img_width"]').val();
	var f2_pos_left         = $('input[name="f2_pos_left"]').val();
	var f2_pos_top          = $('input[name="f2_pos_top"]').val();
	var f2_img_width        = $('input[name="f2_img_width"]').val();
	var f3_pos_left         = $('input[name="f3_pos_left"]').val();
	var f3_pos_top          = $('input[name="f3_pos_top"]').val();
	var f3_img_width        = $('input[name="f3_img_width"]').val();
	var f4_pos_left         = $('input[name="f4_pos_left"]').val();
	var f4_pos_top          = $('input[name="f4_pos_top"]').val();
	var f4_img_width        = $('input[name="f4_img_width"]').val();
	var f5_pos_left         = $('input[name="f5_pos_left"]').val();
	var f5_pos_top          = $('input[name="f5_pos_top"]').val();
	var f5_img_width        = $('input[name="f5_img_width"]').val();
	var f6_pos_left         = $('input[name="f6_pos_left"]').val();
	var f6_pos_top          = $('input[name="f6_pos_top"]').val();
	var f6_img_width        = $('input[name="f6_img_width"]').val();
	var f7_pos_left         = $('input[name="f7_pos_left"]').val();
	var f7_pos_top          = $('input[name="f7_pos_top"]').val();
	var f7_img_width        = $('input[name="f7_img_width"]').val();
	var f8_pos_left         = $('input[name="f8_pos_left"]').val();
	var f8_pos_top          = $('input[name="f8_pos_top"]').val();
	var f8_img_width        = $('input[name="f8_img_width"]').val();
	var f9_pos_left         = $('input[name="f9_pos_left"]').val();
	var f9_pos_top          = $('input[name="f9_pos_top"]').val();
	var f9_img_width        = $('input[name="f9_img_width"]').val();
	var f10_pos_left        = $('input[name="f10_pos_left"]').val();
	var f10_pos_top         = $('input[name="f10_pos_top"]').val();
	var f10_img_width       = $('input[name="f10_img_width"]').val();
	var i_pos_left          = $('input[name="i_pos_left"]').val();
	var i_pos_top           = $('input[name="i_pos_top"]').val();
	var i_img_width         = $('input[name="i_img_width"]').val();
	var i_img_height        = $('input[name="i_img_height"]').val();
	var cbox1_pos_left      = $('input[name="cbox1_pos_left"]').val();
	var cbox1_pos_top       = $('input[name="cbox1_pos_top"]').val();
	var cbox2_pos_left      = $('input[name="cbox2_pos_left"]').val();
	var cbox2_pos_top       = $('input[name="cbox2_pos_top"]').val();
	var cbox3_pos_left      = $('input[name="cbox3_pos_left"]').val();
	var cbox3_pos_top       = $('input[name="cbox3_pos_top"]').val();
	var cbox4_pos_left      = $('input[name="cbox4_pos_left"]').val();
	var cbox4_pos_top       = $('input[name="cbox4_pos_top"]').val();
	var cbox5_pos_left      = $('input[name="cbox5_pos_left"]').val();
	var cbox5_pos_top       = $('input[name="cbox5_pos_top"]').val();
	var nbox1_pos_top       = $('input[name="nbox1_pos_top"]').val();
	var nbox1_pos_left      = $('input[name="nbox1_pos_left"]').val();
	var nbox2_pos_top       = $('input[name="nbox2_pos_top"]').val();
	var nbox2_pos_left      = $('input[name="nbox2_pos_left"]').val();
	var nbox3_pos_top       = $('input[name="nbox3_pos_top"]').val();
	var nbox3_pos_left      = $('input[name="nbox3_pos_left"]').val();
	var nbox4_pos_top       = $('input[name="nbox4_pos_top"]').val();
	var nbox4_pos_left      = $('input[name="nbox4_pos_left"]').val();
	var nbox5_pos_top       = $('input[name="nbox5_pos_top"]').val();
	var nbox5_pos_left      = $('input[name="nbox5_pos_left"]').val();
	var nbox6_pos_top       = $('input[name="nbox6_pos_top"]').val();
	var nbox6_pos_left      = $('input[name="nbox6_pos_left"]').val();
	var nbox7_pos_top       = $('input[name="nbox7_pos_top"]').val();
	var nbox7_pos_left      = $('input[name="nbox7_pos_left"]').val();
	var nbox8_pos_top       = $('input[name="nbox8_pos_top"]').val();
	var nbox8_pos_left      = $('input[name="nbox8_pos_left"]').val();
	var nbox9_pos_top       = $('input[name="nbox9_pos_top"]').val();
	var nbox9_pos_left      = $('input[name="nbox9_pos_left"]').val();
	var nbox10_pos_top      = $('input[name="nbox10_pos_top"]').val();
	var nbox10_pos_left     = $('input[name="nbox10_pos_left"]').val();
	var nbox11_pos_top      = $('input[name="nbox11_pos_top"]').val();
	var nbox11_pos_left     = $('input[name="nbox11_pos_left"]').val();
	var boxFontSize         = $('input[name="boxfontSize"]').val();
	var boxFontColor        = $('input[name="boxFontColor"]').val();
	var box2FontSize        = $('input[name="box2fontSize"]').val();
	var box2FontColor       = $('input[name="box2FontColor"]').val();
	var box3FontSize        = $('input[name="box3fontSize"]').val();
	var box3FontColor       = $('input[name="box3FontColor"]').val();
	var box4FontSize        = $('input[name="box4fontSize"]').val();
	var box4FontColor       = $('input[name="box4FontColor"]').val();
	var box5FontSize        = $('input[name="box5fontSize"]').val();
	var box5FontColor       = $('input[name="box5FontColor"]').val();
	var namefontSize        = $('input[name="namefontSize"]').val();
	var nameFontColor       = $('input[name="nameFontColor"]').val();
	var show_name           = $('select[name="show_name_box"]').val();
	var name_type       	= $('select[name="nameType"]').val();
	var box_count           = $('select[name="box_count"]').val();
	var box_count2          = $('select[name="box_count2"]').val();
	var boxGContentType     = $('select[name="boxGContentType"]').val();
	var box2GContentType    = $('select[name="box2GContentType"]').val();
	var box3GContentType    = $('select[name="box3GContentType"]').val();
	var box4GContentType    = $('select[name="box4GContentType"]').val();
	var box5GContentType    = $('select[name="box5GContentType"]').val();
	var boxContentType      = $('select[name="boxContentType"]').val();
	var box2ContentType     = $('select[name="box2ContentType"]').val();
	var box3ContentType     = $('select[name="box3ContentType"]').val();
	var box4ContentType     = $('select[name="box4ContentType"]').val();
	var box5ContentType     = $('select[name="box5ContentType"]').val();
	var cstart              = $('input[name="cstart"]').val();
	var cend                = $('input[name="cend"]').val();
	var calc_type           = $('input[name="calc_type"]:checked').val();
	var randomLimit         = $('input[name="randomLimit"]').val();
	var randomLimit2        = $('input[name="randomLimit2"]').val();
	var randomLimit3        = $('input[name="randomLimit3"]').val();
	var randomLimit4        = $('input[name="randomLimit4"]').val();
	var randomLimit5        = $('input[name="randomLimit5"]').val();
	var app_content         = $('textarea[name="app_content"]').val();
	var app_content2        = $('textarea[name="app_content2"]').val();
	var app_content3        = $('textarea[name="app_content3"]').val();
	var app_content4        = $('textarea[name="app_content4"]').val();
	var app_content5        = $('textarea[name="app_content5"]').val();
	var nfontFamily         = $('select[name="namefontFamily"]').val();
	var bfontFamily         = $('select[name="boxfontFamily"]').val();
	var b2fontFamily        = $('select[name="box2fontFamily"]').val();
	var b3fontFamily        = $('select[name="box3fontFamily"]').val();
	var b4fontFamily        = $('select[name="box4fontFamily"]').val();
	var b5fontFamily        = $('select[name="box5fontFamily"]').val();
	var boxMaleGenderBox    = $('textarea[name="boxMaleGenderBox"]').val();
	var boxFemaleGenderBox  = $('textarea[name="boxFemaleGenderBox"]').val();
	var boxMaleGenderBox2   = $('textarea[name="boxMaleGenderBox2"]').val();
	var boxFemaleGenderBox2 = $('textarea[name="boxFemaleGenderBox2"]').val();
	var boxMaleGenderBox3   = $('textarea[name="boxMaleGenderBox3"]').val();
	var boxFemaleGenderBox3 = $('textarea[name="boxFemaleGenderBox3"]').val();
	var boxMaleGenderBox4   = $('textarea[name="boxMaleGenderBox4"]').val();
	var boxFemaleGenderBox4 = $('textarea[name="boxFemaleGenderBox4"]').val();
	var boxMaleGenderBox5   = $('textarea[name="boxMaleGenderBox5"]').val();
	var boxFemaleGenderBox5 = $('textarea[name="boxFemaleGenderBox5"]').val();
	
    var proceed = true;
      
		if(show_name == 1 && namefontSize == ""){
			$('input[name="namefontSize"]').css('border-color','red');
			$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
            proceed = false;
		}
		
		 if(box_count2 == 1 && (boxContentType == 1 && app_content == "" || boxContentType == 2 && app_content == "")){
			$('textarea[name="app_content"]').css('border-color','red');
			$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
            proceed = false;
		}
		if(box_count2 == 2 && (box2ContentType == 1 && app_content2 == "" || box2ContentType == 2 && app_content2 == "")){
			$('textarea[name="app_content2"]').css('border-color','red');
			$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
            proceed = false;
		}
		if(box_count2 == 3 && (box3ContentType == 1 && app_content3 == "" || box3ContentType == 2 && app_content3 == "")){
			$('textarea[name="app_content3"]').css('border-color','red');
			$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
            proceed = false;
		}
		if(box_count2 == 4 && (box4ContentType == 1 && app_content4 == "" || box4ContentType == 2 && app_content4 == "")){
			$('textarea[name="app_content4"]').css('border-color','red');
			$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
            proceed = false;
		}
		if(box_count2 == 5 && (box5ContentType == 1 && app_content5 == "" || box5ContentType == 2 && app_content5 == "")){
			$('textarea[name="app_content5"]').css('border-color','red');
			$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
            proceed = false;
		}
		
		if(type == 3 || type == 4){
			if(cstart == 0){
				$('input[name="cstart"]').css('border-color','red');
				$("#result").html('<div class="error alert alert-danger">Please add calculation starting value greater than 1.</div>').slideDown();
				proceed = false;
			}
			if(cend == 0){
				$('input[name="cend"]').css('border-color','red');
				$("#result").html('<div class="error alert alert-danger">Please add calculation ending value greater than 1.</div>').slideDown();
				proceed = false;
			}
			if(cstart == ''){
				$('input[name="cstart"]').css('border-color','red');
				$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
				proceed = false;
			}
			if(cend == ''){
				$('input[name="cend"]').css('border-color','red');
				$("#result").html('<div class="error alert alert-danger">All fields are required.</div>').slideDown();
				proceed = false;
			}
		}
		 if(proceed) 
        {
            post_data = {
				'appID':id, 
				'appType':type, 
				'appULeft':u_pos_left, 
				'appUTop':u_pos_top, 
				'appUImgWidth':u_img_width, 
				'appFLeft':f_pos_left, 
				'appFTop':f_pos_top, 
				'appFImgWidth':f_img_width, 
				'appF2Left':f2_pos_left, 
				'appF2Top':f2_pos_top, 
				'appF2ImgWidth':f2_img_width, 
				'appF3Left':f3_pos_left, 
				'appF3Top':f3_pos_top, 
				'appF3ImgWidth':f3_img_width, 
				'appF4Left':f4_pos_left, 
				'appF4Top':f4_pos_top, 
				'appF4ImgWidth':f4_img_width, 
				'appF5Left':f5_pos_left, 
				'appF5Top':f5_pos_top, 
				'appF5ImgWidth':f5_img_width, 
				'appF6Left':f6_pos_left, 
				'appF6Top':f6_pos_top, 
				'appF6ImgWidth':f6_img_width, 
				'appF7Left':f7_pos_left, 
				'appF7Top':f7_pos_top, 
				'appF7ImgWidth':f7_img_width, 
				'appF8Left':f8_pos_left, 
				'appF8Top':f8_pos_top, 
				'appF8ImgWidth':f8_img_width, 
				'appF9Left':f9_pos_left, 
				'appF9Top':f9_pos_top, 
				'appF9ImgWidth':f9_img_width, 
				'appF10Left':f10_pos_left, 
				'appF10Top':f10_pos_top, 
				'appF10ImgWidth':f10_img_width, 
				'appiLeft':i_pos_left, 
				'appiTop':i_pos_top, 
				'appiImgWidth':i_img_width, 
				'appiImgHeight':i_img_height, 
				'appcbox1posleft':cbox1_pos_left, 
				'appcbox1postop':cbox1_pos_top, 
				'appcbox2posleft':cbox2_pos_left, 
				'appcbox2postop':cbox2_pos_top, 
				'appcbox3posleft':cbox3_pos_left, 
				'appcbox3postop':cbox3_pos_top, 
				'appcbox4posleft':cbox4_pos_left, 
				'appcbox4postop':cbox4_pos_top, 
				'appcbox5posleft':cbox5_pos_left, 
				'appcbox5postop':cbox5_pos_top, 
				'appnbox1postop':nbox1_pos_top, 
				'appnbox1posleft':nbox1_pos_left, 
				'appnbox2postop':nbox2_pos_top, 
				'appnbox2posleft':nbox2_pos_left, 
				'appnbox3postop':nbox3_pos_top, 
				'appnbox3posleft':nbox3_pos_left, 
				'appnbox4postop':nbox4_pos_top, 
				'appnbox4posleft':nbox4_pos_left, 
				'appnbox5postop':nbox5_pos_top, 
				'appnbox5posleft':nbox5_pos_left, 
				'appnbox6postop':nbox6_pos_top, 
				'appnbox6posleft':nbox6_pos_left, 
				'appnbox7postop':nbox7_pos_top, 
				'appnbox7posleft':nbox7_pos_left, 
				'appnbox8postop':nbox8_pos_top, 
				'appnbox8posleft':nbox8_pos_left, 
				'appnbox9postop':nbox9_pos_top, 
				'appnbox9posleft':nbox9_pos_left, 
				'appnbox10postop':nbox10_pos_top, 
				'appnbox10posleft':nbox10_pos_left, 
				'appnbox11postop':nbox11_pos_top, 
				'appnbox11posleft':nbox11_pos_left, 
				'appboxFontSize':boxFontSize, 
				'appboxFontColor':boxFontColor, 
				'appbox2FontSize':box2FontSize, 
				'appbox2FontColor':box2FontColor, 
				'appbox3FontSize':box3FontSize, 
				'appbox3FontColor':box3FontColor, 
				'appbox4FontSize':box4FontSize, 
				'appbox4FontColor':box4FontColor, 
				'appbox5FontSize':box5FontSize, 
				'appbox5FontColor':box5FontColor, 
				'appnameFontSize':namefontSize, 
				'appnameFontColor':nameFontColor, 
				'appShowName':show_name, 
				'appBoxCount2':box_count2, 
				'appBoxCount':box_count, 
				'appCStart':cstart, 
				'appCEnd':cend, 
				'appCalcType':calc_type, 
				'appcontent':app_content, 
				'appcontent2':app_content2, 
				'appcontent3':app_content3, 
				'appcontent4':app_content4, 
				'appcontent5':app_content5, 
				'nameFF':nfontFamily, 
				'boxFF':bfontFamily, 
				'box2FF':b2fontFamily, 
				'box3FF':b3fontFamily, 
				'box4FF':b4fontFamily, 
				'box5FF':b5fontFamily, 
				'randType':boxContentType, 
				'randType2':box2ContentType, 
				'randType3':box3ContentType, 
				'randType4':box4ContentType, 
				'randType5':box5ContentType, 
				'genderType':boxGContentType, 
				'genderType2':box2GContentType, 
				'genderType3':box3GContentType, 
				'genderType4':box4GContentType, 
				'genderType5':box5GContentType, 
				'randomLimit':randomLimit,
				'randomLimit2':randomLimit2,
				'randomLimit3':randomLimit3,
				'randomLimit4':randomLimit4,
				'randomLimit5':randomLimit5,
				'showNameType':name_type,
				'boxMaleGenderBox':boxMaleGenderBox,
				'boxFemaleGenderBox':boxFemaleGenderBox,
				'boxMaleGenderBox2':boxMaleGenderBox2,
				'boxFemaleGenderBox2':boxFemaleGenderBox2,
				'boxMaleGenderBox3':boxMaleGenderBox3,
				'boxFemaleGenderBox3':boxFemaleGenderBox3,
				'boxMaleGenderBox4':boxMaleGenderBox4,
				'boxFemaleGenderBox4':boxFemaleGenderBox4,
				'boxMaleGenderBox5':boxMaleGenderBox5,
				'boxFemaleGenderBox5':boxFemaleGenderBox5
				};
				
            $.post(baseUrl+'requests/addAppSettings.php', post_data, function(response){  
  
				if(response.type == 'error')
				{
					output = '<div class="error alert alert-danger">'+response.text+'</div>';
				}else{
				    output = '<div class="success alert alert-success">'+response.text+'</div>';
				}
				$("#result").hide().html(output).slideDown();
            }, 'json');
        }
    });
	
    $("#AddAppSettings input, #AddAppSettings textarea").keyup(function() { 
        $("#result").slideUp();
		$('input').css('border-color','#c2cad8');
    });
	
}); 

function load_values(){	
    var type = $('#box_user').attr('data-type');
	var box_count  = $('select[name="box_count"]').val();
	var box_count2 = $('select[name="box_count2"]').val();
	var show_name  = $('select[name="show_name_box"]').val();
	
    $("#u_pos_left").val(parseInt($('#box_user').css("left")));
    $("#u_pos_top").val(parseInt($('#box_user').css("top")));
	$("#u_img_width").val(parseInt($('#box_user').css("width")));
	
    $("#f_pos_left").val(parseInt($('#box_userFriend').css("left")));
    $("#f_pos_top").val(parseInt($('#box_userFriend').css("top")));
	$("#f_img_width").val(parseInt($('#box_userFriend').css("width")));
	if(type == 3 || type == 4){
		$("#cbox1_pos_left").val(parseInt($('#calc_box1').css("left")));
		$("#cbox1_pos_top").val(parseInt($('#calc_box1').css("top")));
    if(box_count == 2){
		$("#cbox2_pos_left").val(parseInt($('#calc_box2').css("left")));
		$("#cbox2_pos_top").val(parseInt($('#calc_box2').css("top")));
	 }
	}
	if(type == 1 || type == 5 || type == 6 || type == 7 || type == 8 || type == 9 || type == 10 || type == 11 || type == 12 || type == 13 || type == 14 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
		$("#cbox1_pos_left").val(parseInt($('#txt_box1').css("left")));
		$("#cbox1_pos_top").val(parseInt($('#txt_box1').css("top")));
		if(box_count2 > 1){
			for (var k = 2; k <= box_count2; k++) {
				$("#cbox"+k+"_pos_left").val(parseInt($('#txt_box'+k).css("left")));
				$("#cbox"+k+"_pos_top").val(parseInt($('#txt_box'+k).css("top")));
			}		
		}
	}
	if(show_name == 1){
			$("#nbox1_pos_left").val(parseInt($('#name_box1').css("left")));
			$("#nbox1_pos_top").val(parseInt($('#name_box1').css("top")));
		if(type == 2 || type == 5 || type == 4 || type == 6 || type == 7 || type == 8 || type == 9 || type == 11 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#nbox2_pos_left").val(parseInt($('#name_box2').css("left")));
			$("#nbox2_pos_top").val(parseInt($('#name_box2').css("top")));
		}
		if(type == 6 || type == 7 || type == 8 || type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#nbox3_pos_left").val(parseInt($('#name_box3').css("left")));
			$("#nbox3_pos_top").val(parseInt($('#name_box3').css("top")));
		}
		if(type == 7 || type == 8 || type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#nbox4_pos_left").val(parseInt($('#name_box4').css("left")));
			$("#nbox4_pos_top").val(parseInt($('#name_box4').css("top")));
		}
		if(type == 8 || type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#nbox5_pos_left").val(parseInt($('#name_box5').css("left")));
			$("#nbox5_pos_top").val(parseInt($('#name_box5').css("top")));
		}
		if(type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#nbox6_pos_left").val(parseInt($('#name_box6').css("left")));
			$("#nbox6_pos_top").val(parseInt($('#name_box6').css("top")));
		}
		if(type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#nbox7_pos_left").val(parseInt($('#name_box7').css("left")));
			$("#nbox7_pos_top").val(parseInt($('#name_box7').css("top")));
		}
		if(type == 16 || type == 17 || type == 18 || type == 19){
			$("#nbox8_pos_left").val(parseInt($('#name_box8').css("left")));
			$("#nbox8_pos_top").val(parseInt($('#name_box8').css("top")));
		}
		if(type == 17 || type == 18 || type == 19){
			$("#nbox9_pos_left").val(parseInt($('#name_box9').css("left")));
			$("#nbox9_pos_top").val(parseInt($('#name_box9').css("top")));
		}
		if(type == 18 || type == 19){
			$("#nbox10_pos_left").val(parseInt($('#name_box10').css("left")));
			$("#nbox10_pos_top").val(parseInt($('#name_box10').css("top")));
		}
		if(type == 19){
			$("#nbox11_pos_left").val(parseInt($('#name_box11').css("left")));
			$("#nbox11_pos_top").val(parseInt($('#name_box11').css("top")));
		}
	}
	
		if(type == 6 || type == 7 || type == 8 || type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#f2_pos_left").val(parseInt($('#box_userFriend2').css("left")));
			$("#f2_pos_top").val(parseInt($('#box_userFriend2').css("top")));
			$("#f2_img_width").val(parseInt($('#box_userFriend2').css("width")));
		}
		if(type == 7 || type == 8 || type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#f3_pos_left").val(parseInt($('#box_userFriend3').css("left")));
			$("#f3_pos_top").val(parseInt($('#box_userFriend3').css("top")));
			$("#f3_img_width").val(parseInt($('#box_userFriend3').css("width")));
		}
		if(type == 8 || type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#f4_pos_left").val(parseInt($('#box_userFriend4').css("left")));
			$("#f4_pos_top").val(parseInt($('#box_userFriend4').css("top")));
			$("#f4_img_width").val(parseInt($('#box_userFriend4').css("width")));
		}
		if(type == 9 || type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#f5_pos_left").val(parseInt($('#box_userFriend5').css("left")));
			$("#f5_pos_top").val(parseInt($('#box_userFriend5').css("top")));
			$("#f5_img_width").val(parseInt($('#box_userFriend5').css("width")));
		}
		if(type == 15 || type == 16 || type == 17 || type == 18 || type == 19){
			$("#f6_pos_left").val(parseInt($('#box_userFriend6').css("left")));
			$("#f6_pos_top").val(parseInt($('#box_userFriend6').css("top")));
			$("#f6_img_width").val(parseInt($('#box_userFriend6').css("width")));
		}
		if(type == 16 || type == 17 || type == 18 || type == 19){
			$("#f7_pos_left").val(parseInt($('#box_userFriend7').css("left")));
			$("#f7_pos_top").val(parseInt($('#box_userFriend7').css("top")));
			$("#f7_img_width").val(parseInt($('#box_userFriend7').css("width")));
		}
		if(type == 17 || type == 18 || type == 19){
			$("#f8_pos_left").val(parseInt($('#box_userFriend8').css("left")));
			$("#f8_pos_top").val(parseInt($('#box_userFriend8').css("top")));
			$("#f8_img_width").val(parseInt($('#box_userFriend8').css("width")));
		}
		if(type == 18 || type == 19){
			$("#f9_pos_left").val(parseInt($('#box_userFriend9').css("left")));
			$("#f9_pos_top").val(parseInt($('#box_userFriend9').css("top")));
			$("#f9_img_width").val(parseInt($('#box_userFriend9').css("width")));
		}
		if(type == 19){
			$("#f10_pos_left").val(parseInt($('#box_userFriend10').css("left")));
			$("#f10_pos_top").val(parseInt($('#box_userFriend10').css("top")));
			$("#f10_img_width").val(parseInt($('#box_userFriend10').css("width")));
		}
		if(type == 10){
			$("#i_pos_left").val(parseInt($('#box_userImg').css("left")));
			$("#i_pos_top").val(parseInt($('#box_userImg').css("top")));
			$("#i_img_width").val(parseInt($('#box_userImg').css("width")));	
			$("#i_img_height").val(parseInt($('#box_userImg').css("height")));	
		}
}

$(document).ready(function() {
    $("#btnCheckforUpdates").click(function() { 
		$('#btnTxt').html('Checking...');
		setTimeout(function(){checkUpdate()}, 1500);
    });
    $("#btnInstallUpdate").click(function() { 
		$('#btnTxt2').html('Processing...');
		setTimeout(function(){installUpdate()}, 1500);
    });
    $("#searchApps").click(function() { 
		$('#searchform').addClass('active');
    });
});

$(document).ready(function(){
    
    $('#searchApps').focusout(function() {

    });
    $("#searchApps").keyup(function(){
        $("#searchApps").addClass('focus');
		$("#apps").hide();
		$(".searchResult").show();
	    $(".searchResult").html("");
        $(".searchResult").html('<tr><td colspan="10"><div class="load_more"><div class="preloader preloader-center"></div></div></td></tr>');
        searchApps();
    });
	
	$("#apps").show();
	$(".searchResult").hide();
    $(".searchResult").html("");
});

function searchApps(){
    value = $("#searchApps").val();
    if(value == ''){
		$("#searchApps").focus();
		$(".searchResult").html("");
		$(".searchResult").hide();
		$("#apps").show();
		$(".searchResult").removeClass('visible');
		$(".searchResult").addClass('hidden');
    }else{
      $.ajax({
		  type:"post",
          data:"search="+value,
		  dataType:"json",
          url: baseUrl+"/requests/ajax.search.php",
          success: function(res){
                $(".searchResult").html("");
				if(res.type == 1){
                  $(".searchResult").html(res.result);
				}
				else{
                  $(".searchResult").append('<div class="message empty">No Results Found</div>');
				}
				$(".searchResult").removeClass('hidden');
				$(".searchResult").addClass('visible');
          }
      })
    }
}

function checkUpdate(){
	var update = 'checkupdate';
	var btn = $("#btnCheckforUpdates");
    var btntxt = $("#btnTxt");
    var updateSection = $("#updateSection");
    var downloadSection = $("#downloadSection");
	btn.attr("disabled", true);
	 post_data = {'handler':update};
	$.post(baseUrl+'requests/update.php', post_data, function(result){  
		if(result.status == 200){
           $("#result").html('<div class="alert alert-'+result.message.type+'">'+result.message.text+'</div>');
			updateSection.slideUp('slow', function(){
				downloadSection.slideDown('slow');
			});
        }else{
        btntxt.html('Check for Updates');
		$('#result').html('<div class="alert alert-'+result.message.type+'">'+result.message.text+'</div>');
		btn.attr("disabled", false);
       }
     }, 'json'); 
}

function getRotationDegrees(obj) {
    var matrix = obj.css("transform");
    if(matrix !== 'none' || matrix !== undefined) {
        var values = matrix.split('(')[1].split(')')[0].split(',');
        var a = values[0];
        var b = values[1];
        var angle = Math.round(Math.atan2(b, a) * (180/Math.PI));
    } else { var angle = 0; }
    return (angle < 0) ? angle += 360 : angle;
}

function installUpdate(){
	var action = 'installupdate';
	var btn = $("#btnInstallUpdate");
	var version = $("#version").html();
    var btntxt = $("#btnTxt2");
	btn.attr("disabled", true);
	 post_data = {'handler':action,'update':version};
	$.post(baseUrl+'requests/update.php', post_data, function(result){  
		if(result.status == 200){
           $(window.document.location).attr('href', result.installurl);
        }else{
        btntxt.html('Download and Install');
		$('#result').html('<div class="alert alert-'+result.message.type+'">'+result.message.text+'</div>');
		btn.attr("disabled", false);
       }
     }, 'json'); 
}