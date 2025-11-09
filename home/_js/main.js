// JavaScript Document


var menu_visibility = false;

var prompt_state = false;
var sys_info = [0];

$(function(){
	
	/*$.ajaxSetup({
		async: false
	});*/
	
	var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	validity([], "default");
	// Index 0: mode, 1: index of array, 2: new value to set
	validity([0, 0, 0], "sys_info");
	
	// The middle index of the first must correspond with the second middle
	validity([2, 1, 0], "sys_info");
	validity([4, 1, 0], "sys_info");
	
	pv([0, ""], "change_admin");
	O_S_A();
	//console.log(window.sys_info[0]);
	// The middle index of the first must correspond with the second middle
	validity([3, 2, window.sys_info[0]], "sys_info");
	validity([4, 2, 0], "sys_info");
	
	
	if(make_cookie({auto_subscr:""}, "check")){
		$("div#screen-overlay-2").css("display", "block").find("#loader").css("display", "block");
		$("form#user-form input").css('disable', 'disable');
	}
	if(make_cookie({auto_update:""}, "check")){
		$("div#screen-overlay-2").css("display", "block").find("#loader").css("display", "block");
		$("form#user-form input").css('disable', 'disable');
	}
	
	$(window).scroll(function(){
		if($(this).scrollTop()>500){
			$('.scrollToTop').fadeIn(1000);
		}else{
			$('.scrollToTop').fadeOut(1000);
		}
	});

	$(".play-loader-infinite").click(function(){
		//$("#loader").css("display", "block");
		//$("div#screen-overlay-1").fadeIn(300);
		message_div(0);
	});
	$(".play-loader-shorter").on("click", function(){
		message_div(1);
	});
	$(".play-loader-longer").on("click", function(){
		message_div(2);
	});
	
	$('.scrollToTop').click(function(){
		//$('html, body').scrollTop(0);
		$('html, body').animate({scrollTop: 0}, 1000);
		return false;
	});
	
	// Track whenever the finish link is clicked
	$("#back-links a:nth-child(2)").click(function(){
		if(make_cookie(cookieData, "check")){
			make_cookie(cookieData, "remove");
		}
		var trackData = {track:"track"};
		if(make_cookie(trackData, "check")){
			make_cookie(trackData, "remove");
		}
	});
	
	$("span.password-view").click(function(){
		var pass = $(this).closest(".auth-form").find("input#user-pass");
		if(pass.val() !== ""){
			$(this).toggleClass("selected");
			if(pass.attr("type") == "password"){
				pass.attr("type", "text");
			}else{
				pass.attr("type", "password");
			}
			pass.focus();
		}
	});
	
	
	
	
	
	// THIS IS FOR SYSTEM INFO 1
	$("div#display-info h3").click(function(){
		if($(this).attr("class") == "open"){
			$(this).removeClass("open");
			$(this).closest("div#display-info").stop().animate( {height: "60px"}, 500, function(){
				$(this).css( {overflow: "hidden"} );
			} );
			var mode = 0;
		}else{
			$(this).addClass("open");
			$(this).closest("div#display-info").stop().animate( {height: "400px"}, 500, function(){
				$(this).css( {overflow: "scroll"} );
			} );
			var mode = 1;
		}
		validity([1, 0, mode], "sys_info");
	});
	
	
			
	$("#universal-tabs a").click(function(){
		$("#universal-tabs a").removeClass("selected");
		$(this).addClass("selected");
		
		$("ul#universal-data li.universal-data").css("display", "none");
		var sel_tab = $(this).index()+1;
		var sel_data = $("ul#universal-data li.universal-data:nth-child("+sel_tab+")");
		sel_data.css("display", "block");
		
		return false;
	});
	
	$("#save-profile").click(function(){
		savePrint_content($(this).attr("memid"), "mem_data");
	});
	//$("ul#changeInfo ul.extra-mem-controls li#other li#sms a").click(function(){
	$("ul#changeInfo li.other li#sms a").click(function(){
		$(".myModal-2").css("display", "block");
		$("div.myModal-2 div.modal-content-2").empty();
		
		var mem_id=$(this).closest("li").attr("memid"), subject=["members", "To Permanent Members"];
		var uid = $(this).closest("li").attr("uid");
		var this_data = [];
		var path="../logs/mems_list/0_members.json";
		$.getJSON(path, function(data){
			for(var i=0; i<data.length; i++){
				if(data[i].id == mem_id){
					this_data[0] = data[i];
				}
			}
			//console.log(uid);
			sms_manager(["members", 0], "get_default", [this_data, subject, 1, uid]);
		});
	});
	
	
	$('#exp').attr("href", "../logs/v/ui/tp.php");
	
	
	
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	// &&&	MENU & TABS	&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
	
	
	
	// &&&	RADIO BUTTONS HAVING SPECIFY FIELDS	&&&	//
	$('label.radioLarge, label.radioLarge-2').each(function(){
		var specify_active = $(this).find('input[type=radio].memList_mode:checked, input[type=radio].ordinary:checked');
		// If there are siblings, only display when checkbox is checked
		if(specify_active.val() == 1){
			$(this).siblings("div").css("display", "inline-block");
		}else{
			$(this).siblings("div").css("display", "none");
		}
	});
	$('label.radioLarge, label.radioLarge-2').change(function(){
		var checked_elem = $(this).find('input[type=radio].memList_mode:checked, input[type=radio].ordinary:checked');
		if(checked_elem.val() == 1){
			$(this).siblings("div").css("display", "inline-block");
		}else{
			$(this).siblings("div").css("display", "none");
		}
	});
	
	//	&&&	ONE WITHOUT ANY ACTION	&&&	//
	$("input[type=radio].ordinary:checked").closest("label.radioLarge-2").addClass("sel-label-2");
	$("input[type=radio].ordinary").change(function(){
		$("input[type=radio].ordinary").closest("label.radioLarge-2").removeClass("sel-label-2");
		$(this).closest("label.radioLarge-2").addClass("sel-label-2");
	});
	//	*************************************************************	//
	//	*************************************************************	//
	
	
	
	// keydown is for all including non-printable keys
	// eg. back-space, enter, shift, tab, space-bar etc.
	//$("#list-search, #age-from, #age-to, #id").keydown(function(key){
	$("#list-search, #age-from, #age-to, #id").keypress(function(key){
		if(key.charCode > 47 && key.charCode < 58 || key.charCode > 96 && key.charCode < 123){
			if(!$("#bind-filter").prop("checked")){
				$("#list-clear a").css("display", "block");
			}
		}
	});
	
	
	
	$("nav#tabbed-menus-cont-2 #grp-info").css("height", $("nav#tabbed-menus-cont-2 #menus").height());
	var cookieData = {nav_menu:"nav_menu"};
	if(make_cookie(cookieData, "check")){
		var nav_menu_state = make_cookie(cookieData.nav_menu, "get");
		if(nav_menu_state == 1){
			window.menu_visibility = true;
			$("a.petty-links#control-1").addClass("selected");
			//$("nav#tabbed-menus-cont-2").stop().animate( {"top": 0}, "slow" );
			$("nav#tabbed-menus-cont-2").css("top", 0);
		}else{
			window.menu_visibility = false;
			$("a.petty-links#control-1").removeClass("selected");
			//$("nav#tabbed-menus-cont-2").stop().animate( {"top": -250}, "slow" );
			$("nav#tabbed-menus-cont-2").css("top", -250);
		}
	}
	$("a.petty-links").click(function(){
		// These are taking care of Tabbed-Menu Control links
		if($(this).attr("id") == "control-1"){
			$(this).toggleClass("selected");
			window.menu_visibility = (!window.menu_visibility) ? true : false;
			if(window.menu_visibility){
				var cookieData = {nav_menu:1};
				$("nav#tabbed-menus-cont-2").stop().animate( {"top": 0}, "slow" );
			}else{
				var cookieData = {nav_menu:0};
				$("nav#tabbed-menus-cont-2").stop().animate( {"top": -250}, "slow" );
			}
			make_cookie(cookieData, "set");
			return false;
		}else if($(this).attr("id") == "control-2"){
			$(this).addClass("selected");
			$("#menu-controls a#control-3").removeClass("selected");
			$("#grp-info").css("display", "none");
			$("#menus").css("display", "block");
		}else if($(this).attr("id") == "control-3"){
			$(this).addClass("selected");
			$("#menu-controls a#control-2").removeClass("selected");
			$("#menus").css("display", "none");
			$("#grp-info").css("display", "block");
		}else{
			$(this).addClass("selected");
		}
	});
	
	$("#notes-container").hover(function(){
		$(this).find("span textarea").focus();
		$(this).stop().animate({left:'0px'}, 500);
	}, function(){
		//$("#list-search").focus();
		$(this).stop().animate({left:'-310px'}, 500);
	});
	
	$("#emc-largePic").click(function(){
		$(".myModal-2").css("display", "block");
		$("div.myModal-2 div.modal-content-2").empty();
		$("div.myModal-2 div.modal-content-2").html($("div#profile-pic").html());
		
		return false;
	});
	$(".close-2").click(function(){
		var the_modal = $(this).closest('div.myModal-2');
		if(the_modal.find('textarea').attr("id") == "mem-bio-box"){
			var status = the_modal.find('textarea').attr("status");
			var type_id = the_modal.find('textarea').attr("tpeid");
			var content = the_modal.find('textarea').val();
			var output = $('ul#show-info li#mems-bio div.info');
			if(content != ""){
				notes_manager(status, "members", type_id, content, "");
			}
			notes_manager("view", "members", type_id, content, output);
			//console.log(status);
		}
		$(".myModal-2").css("display", "none");
		
		return false;
	});
	
	$("#emc-bio").click(function(){
		$(".myModal-2").css("display", "block");
		$("div#mem-bio-cont textarea#mem-bio-box").focus();
		$("div.myModal-2 div.modal-content-2").empty();
		$("div.myModal-2 div.modal-content-2").html($("div#mem-bio-cont").html());
		
		return false;
	});
	
	
	
	
	center_cropGuide();
});
	
var modal = document.getElementById("myModal-1");
var addMember = document.getElementById("add-member");
addMember.onclick = function(){
	modal.style.display = "block";
	$("#myModal-1 .tab:first p:first input").focus();
}
//var span = document.getElementsByClassName("close")[0];
var span = document.getElementById("close-1");
span.onclick = function(){
	modal.style.display = "none";
}



function navOn_pageLoad(){
	var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	var main_menu, sub_menu;
	// On Page Load - SUBMENU
	/* var selLabel_radio_btn = $("label.sel-label input[type=radio]");
	if(selLabel_radio_btn.val() != "on"){
		$("div#list-mode-submenu div a").removeClass("sel-tab");
		if(make_cookie(cookieData, "check")){
			sub_menu = make_cookie(cookieData.sub_menu, "get");
			main_menu = make_cookie(cookieData.main_menu, "get");
			$("#"+sub_menu).addClass("sel-tab");
		}else{
			$("div#"+selLabel_radio_btn.val()+" a:first").addClass("sel-tab");
		}
		
		$("div#list-mode-submenu div").css("display", "none");
		$("div#list-mode-submenu div#"+selLabel_radio_btn.val()).css("display", "block"); // Only show corresponding
	
	// This falls on both NEW & OLD. It has already been called above.
	}else{
		//console.log("Selected Label: "+main_menu);
		var first_btn = $("input[type=radio].memList_mode:first");
		// first_btn also has class 'list_members'
		$(".list_members").removeClass("sel-tab");
		first_btn.addClass("sel-tab");
	} */
	
	// On page load - LABELS
	var rad_btn = $("input[type=radio].memList_mode");
	if(make_cookie(cookieData, "check")){
		main_menu = make_cookie(cookieData.main_menu, "get");
		sub_menu = make_cookie(cookieData.sub_menu, "get");
		
		rad_btn.each(function(){
			$(this).closest("label.radioLarge").removeClass("sel-label");
			if($(this).attr("lblid") == main_menu){
				$(this).attr("checked", "checked");
				$(this).closest("label.radioLarge").addClass("sel-label");
				
				if($(this).val() != "on"){ // If not on All
					//$("#"+$(this).val()).css("display", "block");
					$("div#"+$(this).val()).css("display", "block");
					$("div#list-mode-submenu div a").removeClass("sel-tab");
					$("a#"+sub_menu).addClass("sel-tab");
				}else{
				}
			}
		});
	
	// This falls on NEW
	}else{
		rad_btn.closest("label.radioLarge").removeClass("sel-label"); // Deselect all labels/menus
		var first_btn = $("input[type=radio].memList_mode:first");
		// first_btn also has class 'list_members'
		$(".list_members").removeClass("sel-tab"); // Deselect all tabs/sub menus
		
		first_btn.closest("label.radioLarge").addClass("sel-label"); // Select just this label 
		first_btn.addClass("sel-tab"); // Apply the selected tab on it
		
		main_menu = first_btn.attr("lblid");
		sub_menu = $(".sel-tab").attr("id");
	}
	
	// On Label Change
	$("input[type=radio].memList_mode").change(function(){
		// This is the original selector for rad_btn
		rad_btn.closest("label.radioLarge").removeClass("sel-label");
		$(this).closest("label.radioLarge").addClass("sel-label");
		
		$("div#list-mode-submenu div").css("display", "none");
		$("div#list-mode-submenu div#"+$(this).val()).css("display", "block"); // Only show corresponding
		
		var sel_label;
		
		// Just the first btn has the 'on' val.
		if($(this).val() != "on"){
			// The All Label sometimes has this class 'sel-tab'
			$(".list_members").removeClass("sel-tab");
			// Apply the select theme
			$("div#"+$(this).val()+" a:first").addClass("sel-tab");
			
			//sel_label = $(this).val();
			sel_label = $("div#"+$(this).val()+" a:first").attr("id");
		}else{
			sel_label = $(this).attr("id");
		}
		//console.log("Look closely over here.."+sel_label);
		
		var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
		if(make_cookie(cookieData, "check")){
			make_cookie(cookieData, "remove");
		}
		//var cookieData = {main_menu:$(this).attr("lblid"), sub_menu:$("div#"+$(this).val()+" a:first").attr("id")};
		var cookieData = {main_menu:$(this).attr("lblid"), sub_menu:sel_label};
		make_cookie(cookieData, "set");
	});
	// On Tab Change
	$(".link-tabs a").click(function(){
		// The All Label also has this class 'list_members'.
		$(".list_members, .link-tabs a").removeClass("sel-tab");
		$(this).addClass("sel-tab");
		
		var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
		if(make_cookie(cookieData, "check")){
			make_cookie(cookieData.sub_menu, "remove");
		}
		var cookieData = {sub_menu:$(this).attr("id")};
		make_cookie(cookieData, "set");
		
		return false;
	});
	
	var default_select = $(".sel-tab");
	var this_label = $("#list-mode-menu input[type=radio]:checked"), sel_label = [0, "", 0, "", 0, ""];
	sel_label[0] = Number(this_label.attr("lblid"));
	sel_label[1] = this_label.attr("lblname");
	if(sel_label[1] == "all"){
		sel_label[3] = default_select.attr("lblname");
		sel_label[3] = "The Entire Congregation";
		sel_label[2] = Number(this_label.attr("grpid"));
	}else{
		sel_label[3] = default_select.attr("grpname");
		sel_label[2] = Number(default_select.attr("grpid"));
	}
	//console.log(sel_label);
	
	return [main_menu, sub_menu, sel_label];
}



function system_texts(element, value, index, status){
	//console.log("Bring your attention here...");
	var postData = {element: element, value: value, index: index, status: status};
	$.ajax({
		url: "../core/ajax/async_request_16.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			//$(".ajaxLoading").show();
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(factory){
		//console.log(factory.data);
		
		$("div#system-logo div#show-logo img").attr("src", "_systemImages/"+factory.data[7][factory.data[7][0]]);
		if(factory.data[7][3] == 1){
			$("div#system-logo div#show-logo span").css("display", "inline-block");
		}else{
			$("div#system-logo div#show-logo span").css("display", "none");
		}
		
		$("#system-info ul li:nth-child(6)").html("<strong>Organization:</strong> "+factory.data[2][0]);
		$("#system-info ul li:nth-child(7)").html("<strong>Department/Division:</strong> "+factory.data[2][1]);
		
		$("#info-1 span").text(factory.data[2][1]);
		$("#info-2 h2").text(factory.data[2][2]);
	}
	
	function errorFn(){
		message_div(-1);
		//console.log("An error happened!");
	} 
}



function printDiv(div_id, footer){
	//alert("Hey! careful...");
	var printHeader = "<h1>The C.O.P, Dobro District.</h1>";
	printHeader += "<h2>Ayebi Assembly</h2>";
	var printContents = document.getElementById(div_id).innerHTML;
	var printFooter = document.getElementById(footer).innerHTML;
	var originalContents = document.body.innerHTML;

	document.body.innerHTML = printHeader+printContents+printFooter;
	window.print();
	document.body.innerHTML = originalContents
}


/* function prompt_box(message, url, element, form){
	var show_prompt = "<span></span>";
	show_prompt += "<span>"+message+"</span>";
	//show_prompt += "<a href='javascript;' class='promt_me'>No</a><a href='"+url+"' class='promt_me'>Yes</a>";
	show_prompt += "<a href='javascript;' class='promt_me'>No</a><a href='";
	show_prompt += (url != "") ? url : "#";
	show_prompt += "' class='promt_me play-loader-infinite'>Yes</a>";
	$("div.prompt_box").css("display", "block").html(show_prompt);
	
	var action;
	$(".promt_me").click(function(){
		if($(this).text() == "No"){
			//alert("OK! Let's see...");
			$("div.prompt_box").css("display", "none");
			message_div(1);
			//return false;
			action = false;
		}
		if($(this).text() == "Yes"){
			$("div.prompt_box").css("display", "none");
			//return true;
			action = true;
		}
		
		// This is here for Forms but the submit type must be replaced
		// with something else eg. button because the submit() is triggered here
		if(form){
			if(action){
				$(element).submit();
			}else{
				return action;
			}
		}else{
			return action;
		}
		
		//return false;
	});
} */
function prompt_box(message, url, element, form){
	var show_prompt = "<span></span>";
	show_prompt += "<span>"+message+"</span>";
	show_prompt += "<a href='#' class='promt_me'>No</a><a href='";
	show_prompt += (url != "") ? url : "#";
	show_prompt += "' class='promt_me play-loader-infinite'>Yes</a>";
	$("div.prompt_box").css("display", "block").html(show_prompt);
	
	
	var action = false;
	$(".promt_me").click(function(){
		message_div(1);
		if($(this).text() == "No"){
			$("div.prompt_box").css("display", "none");
			action = false;
		}
		if($(this).text() == "Yes"){
			$("div.prompt_box").css("display", "none");
			action = true;
		}
		
		// This is here for Forms but the submit type must be replaced
		// with something else eg. button because the submit() is triggered here
		if(form){
			if(action){
				$(element).submit();
			}else{
				window.prompt_state = false;
			}
		}else{
			window.prompt_state = (action) ? true : false;
		}
		
		return false;
	});
}
function center_cropGuide(){
	var body_width = $(window).width();
	var body_height = $(window).height();
	var child_width = $('div.prompt_box').width();
	var child_height = $('div.prompt_box').height();

	$('div.prompt_box').css('top', (body_height / 2) - (child_height / 2)).css('left', (body_width / 2) - (child_width / 2));
	//$('div.prompt_box').css('top', "200px").css('left', "400px");
}
	

function message_div(duration){
	clearTimeout(message_div);
	if(duration >= 0){
		$("div#screen-overlay-1").fadeIn(300);
		$(":input, a").attr("tabindex", "-1");
		//$("#loader").css("display", "block");
	}else{
		$("div#screen-overlay-1").fadeOut(500);
		$(":input, a").attr("tabindex", "1");
	}
	
	if(duration == 1){
		setTimeout(function(){
			//$("#loader").css("display", "none");
			$("div#screen-overlay-1").fadeOut(500);
			$(":input, a").attr("tabindex", "1");
		}, 500);
	}
	
	if(duration == 2){
		setTimeout(function(){
			//$("#loader").css("display", "none");
			$("div#screen-overlay-1").fadeOut(500);
			$(":input, a").attr("tabindex", "1");
		}, 4000);
	}
}



function make_cookie(cookie_set, mode){	
	var thisDate = new Date();
	var thisCookie = document.cookie.split("; ");
	
	if(mode == "set"){
		thisDate.setMonth(thisDate.getMonth()+1);
		for (var key in cookie_set){
			if(cookie_set.hasOwnProperty(key)){
				var saveCookie = key+"=" + cookie_set[key] + ";";
				saveCookie += "path=/;";
				saveCookie += "expires=" + thisDate.toGMTString() + ";";
				saveCookie += "expires=SameSite=None; Secure";
				document.cookie = saveCookie;
			}
		}
	}
	
	if(mode == "check"){
		//var outMsg = "";
		var matched = [];
		for(var i=0; i<thisCookie.length; i++){
			for (var key in cookie_set){
				if(cookie_set.hasOwnProperty(key)){
					if(thisCookie[i].split("=")[0] == key){
						//outMsg += "Cookie name is '";
						//outMsg += thisCookie[i].split("=")[0];
						//outMsg += "', and the value is '" + thisCookie[i].split("=")[1] + "'<br />";
						matched[i] = thisCookie[i].split("=")[0];
					}
				}
			}
		}
		return (matched.length != 0) ? true : false;
	}
	
	if(mode == "get"){
		for (var i=0; i<thisCookie.length; i++) {
			if (cookie_set == thisCookie[i].split("=")[0]) {
				return thisCookie[i].split("=")[1];
			}
		}
	}
	
	if(mode == "remove"){
		cookieCount = thisCookie.length;
		thisDate.setDate(thisDate.getDate()-1);
		for(var i=0; i<cookieCount; i++){
			for (var key in cookie_set){
				if(cookie_set.hasOwnProperty(key)){
					if(thisCookie[i].split("=")[0] == key){
						var cookieName = thisCookie[i].split("=")[0];
						document.cookie = cookieName + "=;path=/;expires=" + thisDate.toGMTString();
					}
				}
			}
		}
	}
}



function age_range(){
	var from = $("#age-from").val(), to = $("#age-to").val(), arr=[];
	if( (from != 0 && to != 0) || from != "" && to != "" ){
		arr[0] = from;
		arr[1] = to;
	}
	return arr;
}

// HERE FOR COMBINED SEARCH PURPOSES
function all_searchVals(){
	var arr		= [];
	
	var id		= $("#list-id #id").val();
	var name	= $("#list-search").val();
	var title	= $("#list-title").val();
	var gender	= $("#list-gender").val();
	var year	= $("#list-year").val();
	
	// Find first/default texts of the select fields
	var reg_exp	= /Title|Gender|Year|None/;
	
	if(id != ""){
		arr.push({id: id});
	}
	if(name != ""){
		arr.push({name_2: name});
	}
	if(!age_range().length == 0){
		arr.push({age: age_range()});
	}
	if(!reg_exp.test(title)){
		arr.push({title: title});
	}
	if(!reg_exp.test(gender)){
		arr.push({gender: gender});
	}
	if(!reg_exp.test(year)){
		arr.push({yJoined: year});
	}
	
	return arr;
}
// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&



function count_down_in_month_guide(arr){
	var html = "";
	if(arr[0][0] == 1){
		// Background Color
		html += "<section style='width: 15px; height: 15px; background-color: #";
		if(arr[0][1] == 1){
			html += (arr[arr[0][1]][0] == 1) ? "ffffb3" : "fbd3d3";
		}
		if(arr[0][1] == 2){
			html += "d3fbd7";
		}
		if(arr[0][1] == 3){
			html += (arr[arr[0][1]][0] == 1) ? "ffffb3" : "ffe0b3";
		}
		
		// Border Color
		html += "; border: 1px solid #";
		if(arr[0][1] == 1){
			html += (arr[arr[0][1]][0] == 1) ? "808000" : "dd0000";
		}
		if(arr[0][1] == 2){
			html += "00990f";
		}
		if(arr[0][1] == 3){
			html += (arr[arr[0][1]][0] == 1) ? "808000" : "995c00";
		}
		html += "; border-radius: 50%;'></section>";
	}
	
	return html;
}



function return_page(elem, page, href_requests, orig_req){
	$(elem).click(function(){
		var start = $(this).attr("href");
		var page_name;
		if(page != ""){
			page_name = page;
		}else{
			var parts = window.location.pathname.split( '/' );
			page_name = parts[parts.length-1]; // Return last index's value 
		}
		
		// Get position of characters in the string
		var get_list=[], list=[], n_1=0;
		if(orig_req){ // If existing request should be maintained.
			for(var i=0; i<start.length; i++){
				if(start[i] == "?"){
					get_list[n_1] = i+1;
					n_1 += 1;
				}
				if(start[i] == "&"){
					get_list[n_1] = i;
					n_1 += 1;
				}
			}
			
			// Get parts of string by their character position
			for(var j=0; j<get_list.length; j++){
				var namesHere = start.slice(get_list[j], get_list[j+1]);
				var strParts = namesHere.split("?");
				var strParts = namesHere.split("&");
				list[j] = strParts[strParts.length-1];
			}
		}
		
		// Append in-coming array elements to list array
		var all_length = list.length + href_requests.length, n_2=0;
		for(var k=list.length; k<all_length; k++){
			list[k] = href_requests[n_2];
			n_2 += 1;
		}
		
		// Recompose the list array into a string
		var compose_str = page_name;
		for(var l=0; l<list.length; l++){
			if(l == 0){
				compose_str += "?"+list[l];
			}else{
				compose_str += "&"+list[l];
			}
		}
		
		$(this).attr("href", "");
		$(this).attr("href", compose_str);
		
		//return false;
	});
}



function validity(action, mode){
	//message_div(0);
	var postData = {action: action, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_13.php",
		type: "POST",
		async: false,
		data: postData,
		dataType : "json",
		beforeSend: function() {
			// Show loading here & hide loading in success function(){}
			//$(".ajaxLoading").show();
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(result){
		//console.log(result.sp);
		
		if(result.return_mode == "default"){
			var r_start = result.sp[2][0];
			var r_end = result.sp[2][1] / 4;
			var e_start = result.sp[2][2];
			var e_end = result.sp[2][3];
			
			var years = result.sp[3][0];
			var months = result.sp[3][1];
			var days = result.sp[3][2];
			
			var y = years, m = months, d = days;
			if(years == 0){
				y = "";
			}else if(years > 1){
				y += " years ";
			}else{
				y += " year ";
			}
			
			if(months == 0){
				m = "";
			}else if(months > 1){
				m += " months ";
			}else{
				m += " month ";
			}
			
			if(days == 0){
				d = "";
			}else if(days > 1){
				d += " days";
			}else{
				d += " day";
			}
			
			var content = "<p ";
			if(r_start <= r_end){
				content += "class='subsc-succ'>";
				content += "Congratulations, your recent subscription to this software was successful..";
			}
			if(e_start >= 1 && e_start <= e_end){
				content += "class='subsc-warning'>";
				content += "Your subscription to this software since "+result.sp[1][2][1];
				content += " will expire in ";
		
				if(years == 0 && months == 0 && days == 0){
					content += " under 24 hours";
				}else{
					content += y + m + d;
				}
				content += ". Contact the software admin to report this!";
			}
			if(e_start > e_end){
				content += "class='subsc-warning'>";
				content += "Sorry, your subscription has expired. ";
				content += "Kindly contact the software administrator to resolve this.";
			}
			content += "</p>";
			$("#sp-mess-container").html(content);
		}
		
		if(result.return_mode == "sp_info"){
			//console.log(result.sp[0]+", "+result.sp[1]+", "+result.sp[2]);
			
			var content = "<ul>";
			content += "<li>Software Name: <strong>"+result.sp[0][0]+"</strong> by DC Soft.</li>";
			content += "<li>Product/Client ID: "+result.sp[0][1]+"</li>";
			content += "<li>This Product was Registered on: "+result.sp[0][2]+"</li>";
			var update_dates=result.sp[0][5][0][0], update_ids=result.sp[0][5][0][1];
			//console.log(update_dates);
			content += "<li>Last Update on this Software was on: ";
			content += (update_dates.length > 0) ? update_dates[update_dates.length-1] : " ";
			content += ", with Update Id: ";
			content += (update_ids.length > 0) ? update_ids[update_ids.length-1] : " ";
			content += "</li>";
			content += "<li>Made For:</li>";
			content += "<li><strong>Organization:</strong> "+result.sp[0][3]+"</li>";
			content += "<li><strong>Department/Division:</strong> "+result.sp[0][4]+"</li>";
			content += "<li style='background-color: #fbd3d3; font-size: 1.2em; margin: 15px; padding: 10px;'>"+result.sp[0][6]+"</li>";
			content += "<li style='background-color: #cce6ff; font-size: 1.2em; margin: 0 0 20px 0; padding: 10px; border: 1px solid #3399ff;'>"+result.sp[1][1]+"</li>";
			content += "<br style='clear: both;' />";
			content += "</ul>";
			content += "<p>"+result.sp[1][0]+"</p>";
			$("#system-info").html(content);
			
			var elem_1 = document.getElementById("curr-subsc-progress-1");
			var elem_2 = document.getElementById("curr-subsc-progress-2");
			
			var overall_width_1 = result.sp[2][0]/result.sp[2][1];
			overall_width_1 = Math.ceil(overall_width_1*100);
			
			var overall_width_2 = result.sp[2][2]/result.sp[2][3];
			overall_width_2 = Math.ceil(overall_width_2*100);
			
			if(overall_width_1 > 100){
				overall_width_1 = 100;
			}
			if(overall_width_2 > 100){
				overall_width_2 = 100;
			}
			elem_1.style.width = overall_width_1 + '%'; // Green: more time
			elem_2.style.width = overall_width_2 + '%'; // Red: Danger
		}
		
		if(result.return_mode == "sys_info"){
			if(result.sp.length > 0){
				//console.log(result.sp);
				if(result.sp[0][1] == 0){
					if(result.sp[3]){
						$("div#display-info").css( {display: "block"} );
					}
				}
				
				//if(result.sp[0][0] == 4){
					$("div#bottom-disp-info p").css("display", "none");
					// Index & State
					if(result.sp[0][1] == 1 && result.sp[1][1][0] == 1){
					//console.log("Number 1");
						$("div#bottom-disp-info p#info-1").css("display", "inline-block");
					}
					//console.log(result.sp);
					if(result.sp[0][1] == 2){
						if(result.sp[1][2][0] == 1){
							$("div#bottom-disp-info p#info-2").css("display", "inline-block");
						}
						if(result.sp[1][1][0] == 1){
							$("div#bottom-disp-info p#info-1").css("display", "inline-block");
						}
					}
				//}
			}
		}
	}
	
	function errorFn(){
		message_div(-1);
		//console.log("TP Section error!");
	}
	
	function daysTill(month, date) {
		var now = new Date();
		//console.log(month);
		var inDate = new Date(now.getFullYear(), month, date);

		if (inDate.getTime() < now.getTime()) {
			inDate.setYear(now.getFullYear()+1);
		}

		return (Math.ceil(dayToDays(inDate) - dayToDays(now)));
	}

	function dayToDays(inTime) {
		return(inTime.getTime() / (1000 * 60 * 60 * 24));
	}
}


function pv(data_set, mode){ // Poll Vote
	var dataObj = {mode: mode, action: data_set};
	$.ajax({
		url: "../core/ajax/async_request_10.php",
		type: "POST",
		data: dataObj,
		dataType : "json",
		success: successFn_1,
		error: errorFn_1,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn_1(result){
		//console.log(result.data);
		
		if(result.data[0][1][0] >= 3){
			$("input#change-admin").closest("label").css("display", "block");
			if(result.data[1].state == 1){
				$("input#vote-admin").closest("label").css("display", "block");
				
				var pv_progress = result.data[0][1][2] / result.data[0][1][0];
				pv_progress = Math.ceil(pv_progress*100);
				if(pv_progress > 100){
					pv_progress = 100;
				}
				var p_output = "";
				//if(result.data[0][1][2] > result.data[0][1][1]){
				if(result.data[0][2]){
					$("#pv-mess-container .subsc-succ").css("display", "block");
					$("#pv-mess-container .subsc-warning").css("display", "none");
					p_output += "Target has been reached. ";
					if(result.data[0][1][2] < result.data[0][1][0]){
						p_output += "Election for new Admin still in progress. ";
					}else{
						p_output += "All have voted. ";
					}
				}else{
					$("#pv-mess-container .subsc-succ").css("display", "none");
					$("#pv-mess-container .subsc-warning").css("display", "block");
					if(result.data[0][1][2] == 0){
						p_output += "Election for a new admin has been started. Voting can begin. ";
					}else{
						p_output += "Target has not been reached. ";
					}
				}
				p_output += pv_progress+"% votes have been received.";
				$("#pv-mess-container p").text("");
				$("#pv-mess-container p").text(p_output);
			}else{
				$("input#vote-admin").closest("label").css("display", "none");
				$("section#admin-polls #subsc-succ").css("display", "none");
				$("section#admin-polls #subsc-warning").css("display", "none");
				$("#pv-mess-container p").text("");
				$("#pv-mess-container p").css("display", "none");
			}
		}else{
			$("input#change-admin").closest("label").css("display", "none");
			$("#pv-mess-container p").text("");
			$("#pv-mess-container p").css("display", "none");
		}
	}
	
	function errorFn_1(xhr, status, strErr){
		message_div(-1);
		console.log("Something happened with change admin");
	}
}



// online_state_actions
function O_S_A(){
	// Confirm Connection Exist
	C_C_E();
	function C_C_E() {
		var xhr = new XMLHttpRequest();
		// some site which can be changed to a much preferred one later
		var file = "https://jsonplaceholder.typicode.com/posts";
		var randomNum = Math.round(Math.random() * 10000);
		
		xhr.open('HEAD', file + "?rand=" + randomNum, true);
		//xhr.open('HEAD', file, true);
		xhr.send();
		 
		xhr.addEventListener("readystatechange", processRequest, false);
		
		function processRequest(e) {
			var sms_action;
			var conn_state = 0;
			
			if (xhr.readyState == 4) {
			//console.log("David, check over here.."+xhr.status);
				//if (xhr.status >= 200 && xhr.status < 304) {
				if (xhr.status == 200) {
					sms_action = "send";
					message_div(0);
					//sms_manager([], "send", [[], "", 0, 0]);
					
					conn_state = 1;
				}else{
					sms_action = "clear_history";
					message_div(1);
					
					conn_state = 0;
				}
			}
			message_div(-1);
			
			allowed_funcs();
			//sms_manager([], "clear_history", [[], "", 0, 0]);
			sms_manager([], sms_action, [[], "", 0, 0]);
			
			// The middle index of the first must correspond with the second middle
			//validity([3, 2, conn_state], "sys_info");
			//validity([4, 2, 0], "sys_info");
			window.sys_info[0] = conn_state;
		}
	}
}
function sms_manager(sms_data, mode, mem_data){
	message_div(0);
	var postData = {sms_data: sms_data, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_20.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			// Show loading here & hide loading in success function(){}
			//$(".ajaxLoading").show();
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log(status);
		}
	});
	
	function successFn(result){
		//console.log(result.data);
		message_div(-1);
		
		if(result.state == "sms_res"){
			//console.log(result.data);
		}
		
		if(mem_data[0].length > 0){
			var sms_general = "";
			sms_general += "<ul style='padding: 0 20px; border: 2px solid red;'>";
			sms_general += "<li id='sms-controls-1' style=' border: 2px solid #ccc;'>";
			sms_general += "<div style='float: left; width: 200px; border: 1px solid #eee;'>";
			sms_general += "<label class='radioLarge-2 sel-label-2'>";
				sms_general += "<input type='radio' class='ordinary' name='sms-status' value=0 checked /> DEFAULT";
			sms_general += "</label>";
			sms_general += "<label class='radioLarge-2'>";
				sms_general += "<input type='radio' class='ordinary' name='sms-status' value=1 /> CUSTOM";
			sms_general += "</label>";
			sms_general += "</div>";
			sms_general += "<div style='float: left; width: 350px; margin-right: 10px; padding-right: 15px; border: 1px solid #eee;'>";
			sms_general += "<textarea style='font-size: 1.5em; height: 60px;' placeholder='Type your message here..'></textarea>";
			sms_general += "</div>";
			sms_general += "<div style='float: left;'>";
			sms_general += "<a class='track selected' href='#' style='line-height: 80px;'>Apply</a>";
			sms_general += "</div>";
			sms_general += "<br style='clear: both;' />";
			sms_general += "</li>";
			
			sms_general += "<li id='sms-controls-2' style='border: 1px solid #ccc;'>";
			sms_general += "<label class='radioLarge-2'>";
				sms_general += "<input type='radio' class='ordinary' name='mems-sms' value=0 /> PERSONALIZED";
			sms_general += "</label>";
			sms_general += "<label class='radioLarge-2 sel-label-2'>";
				sms_general += "<input type='radio' class='ordinary' name='mems-sms' value=1 checked /> GENERAL";
			sms_general += "</label>";
			sms_general += "</li>";
			sms_general += "<li id='sms-box' style='height: 245px; border: 1px solid #ccc; overflow: scroll;'>";
			sms_general += "</li>";
			sms_general += "<li id='sms-send'>";
			sms_general += "<a class='track selected' href='#'>SEND SMS</a>";
			sms_general += "</li>";
			sms_general += "</ul>";
			
			$("div.myModal-2 div.modal-content-2").html(sms_general);
			
			var message = result.data[3];
			
			$("div.myModal-2 div.modal-content-2 li#sms-controls-1 textarea").val(message);
			$("div.myModal-2 div.modal-content-2 li#sms-box").html("<textarea style=' font-size: 1.5em;'>"+message+"</textarea>");
			
			$("div.myModal-2 div.modal-content-2 li#sms-controls-1 input").change(function(){
				$("div.myModal-2 div.modal-content-2 li#sms-controls-1 label").removeClass("sel-label-2");
				$(this).closest("label.radioLarge-2").addClass("sel-label-2");
				
				if($(this).val() == 0){
					$("div.myModal-2 div.modal-content-2 li#sms-controls-1 textarea").val(result.data[3]);
				}else{
					$("div.myModal-2 div.modal-content-2 li#sms-controls-1 textarea").val("");
				}
				$("div.myModal-2 div.modal-content-2 li#sms-controls-1 textarea").focus();
			});
			$("div.myModal-2 div.modal-content-2 li#sms-controls-1 a").click(function(){
				var sel_control = $("div.myModal-2 div.modal-content-2 li#sms-controls-1 input[type=radio]:checked");
				/*if(sel_control.val() == 0){
					message = result.data[3];
				}else{
					message = $("div.myModal-2 div.modal-content-2 li#sms-controls-1 textarea").val();
				}*/
				message = $("div.myModal-2 div.modal-content-2 li#sms-controls-1 textarea").val();
				
				var checked_mode = $("div.myModal-2 div.modal-content-2 li#sms-controls-2 input[type=radio]:checked").val();
				var content = compose_sms_html(checked_mode, message, result.data, mem_data[0]);
				$("div.myModal-2 div.modal-content-2 li#sms-box").empty().html(content);
				return false;
			});
			
			$("div.myModal-2 div.modal-content-2 li#sms-controls-2 input").change(function(){
				$("div.myModal-2 div.modal-content-2 li#sms-controls-2 label").removeClass("sel-label-2");
				$(this).closest("label.radioLarge-2").addClass("sel-label-2");
				
				var content = compose_sms_html(1, message, result.data, mem_data[0]);
				if($(this).val() == 0){
					content = compose_sms_html(0, message, result.data, mem_data[0]);
				}
				$(this).closest("div.modal-content-2").find("li#sms-box").empty().html(content);
			});
			
			$("div.myModal-2 div.modal-content-2 li#sms-send a.track").click(function(){
				var set_sms_data = [];
				var checked_mode = $("div.myModal-2 div.modal-content-2 li#sms-controls-2 input[type=radio]:checked");
				
				if(checked_mode.val() == 0){
					var index = 0;
					$("div.myModal-2 div.modal-content-2 li#sms-box textarea").each(function(){
						var comp_mess = $(this).val();
						if(mem_data[0][index].contnum >= 9){
							set_sms_data[set_sms_data.length] = [mem_data[1], comp_mess, [mem_data[0][index].id], "", mem_data[2], mem_data[3], 1];
						}
						index += 1;
					});
				}else{
					var mess_controls = [];
					var comp_mess = $("div.myModal-2 div.modal-content-2 li#sms-box textarea").val();
					
					var ids = [];
					for(var i=0; i<mem_data[0].length; i++){
						if(mem_data[0][i].contnum >= 9){
							var id = mem_data[0][i].id;
							ids[i] = id;
						}
					}
					mess_controls[0] = mem_data[1];
					mess_controls[1] = comp_mess;
					mess_controls[2] = ids;
					mess_controls[3] = "";
					mess_controls[4] = mem_data[2];
					mess_controls[5] = mem_data[3];
					mess_controls[6] = 1;
					
					set_sms_data = [mess_controls];
				}
				sms_manager(set_sms_data, "set", [[], "", 0, 0]);
				sms_manager(sms_data, mode, [mem_data[0], mem_data[1], mem_data[2], mem_data[3]]);
				
				$(".myModal-2").fadeOut("slow");
				
				message_div(1);
				
				return false;
			});
		}
	}
	
	function errorFn(){
		message_div(-1);
		//console.log("An error happened!");
	}
}
function compose_sms_html(mode, message, result_data, mem_data){
	var comp_mess = "";
	if(mode == 0){
		//var comp_mess = "<ul>";
		for(var i=0; i<mem_data.length; i++){
			var name = "Dear ";
			name += mem_data[i].fn;
			name += (mem_data[i].on != "") ? " "+mem_data[i].on : "";
			name += " "+mem_data[i].ln;
			//name += ", "+result_data[3];
			name += ", ";
			var this_message = (message == "") ? result_data[3] : message;
			name += this_message;
			
			//comp_mess += "<li><textarea style=' font-size: 1.5em;'>";
			//comp_mess += name;
			//comp_mess += "</textarea></li>";
			comp_mess += "<textarea style='font-size: 1.5em;'>";
			comp_mess += name;
			comp_mess += "</textarea>";
		}
		//comp_mess += "</ul>";
	}else{
		var this_message = (message == "") ? result_data[3] : message;
		comp_mess += "<textarea style=' font-size: 1.5em;'>"+this_message+"</textarea>";
	}
	return comp_mess;
}



function allowed_funcs(){
	var u_a_s = $("body").attr("sess");
	if(u_a_s == 1){
		sms_manager([], "get_sche", [[], "", 0, 0]);
	}else{
		check_mems_activenes();
	}
	
	setTimeout(function(){
		if(u_a_s == 0){
			location.reload();
		}else{
			clearTimeout(allowed_funcs);
		}
	}, 7200000);
}



function check_mems_activenes(state){
	message_div(0);
	var postData = {attendance: state, mode: "mems_activeness"};
	$.ajax({
		url: "../core/ajax/async_request_11.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			//$("#all-attendance #message").text("Loading Wait..");
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(data){
		message_div(-1);
		//console.log(data.data);
	}
	
	function errorFn(xhr, status, strErr) {
		message_div(-1);
		console.log("");
	}
}



function group_info(grp, mode){
	var postData = {grp: grp, mode: mode};
	//console.log(grp+", "+mode);
	$.ajax({
		url: "../core/ajax/async_request_19.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			// Show loading here & hide loading in success function(){}
			//$(".ajaxLoading").show();
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(result){
		//console.log(result.data);
		
		if(result.state == "all"){
			var structure = "<ul class='suggested_lnames'>";
			structure += "<li>";
			structure += result.data[0].grp_name;
			structure += "</li>";
			structure += "<li>";
			structure += "<strong>Created By:</strong> "+result.data[0].crt_by;
			structure += "</li>";
			structure += "<li>";
			structure += "<strong>Date Created:</strong> "+result.data[0].crt_dt;
			structure += "</li>";
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			
			structure += "<ul class='suggested_lnames' style='border: 1px solid #444;'>";
			$.each(result.data[1], function(k, val){
				structure += "<li style='float: left; width: 500px;'>"+val+"</li>";
			});
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			
			$("nav#tabbed-menus-cont-2 #grp-info").html(structure);
		}
	}
	
	function errorFn(){
		message_div(-1);
		//console.log("An error happened!");
	}
}



//function savePrint_content(div_content, caption, cap_allowed){
function savePrint_content(content, mode){
	
	if(mode == "mem_page"){
		//var printContents = document.getElementById(content[0]).innerHTML;
		content.push(document.getElementById(content[0]).innerHTML);
	}
	//console.log(cap_allowed);
	//var postData = {content: printContents, caption: caption, cap_allowed: cap_allowed};
	var postData = {content: content, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_12.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			// Show loading here & hide loading in success function(){}
			//$(".ajaxLoading").show();
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(result){
		//console.log(result.data);
	}
	
	function errorFn(){
		//console.log("An error happened!");
	}
	
	return false;
}



function notes_manager(status, type_name, type_id, content, output){
	//console.log(status+" "+type_name+" "+type_id+" "+content);
	var postData = {status: status, type_name: type_name, type_id: type_id, content: content};
	$.ajax({
		url: "../core/ajax/async_request_14.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			// Show loading here & hide loading in success function(){}
			//$(".ajaxLoading").show();
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(result){
		//console.log(result);
		
		if(status == "update" || status == "view" && result.data[0] != undefined){
			output.text(result.data[0].note);
		}
	}
	
	function errorFn(){
		console.log("The note has failed!");
	}
}
function display_note(notes_arr){
	var notes_container = $("#notes-container");
	notes_container.css("display", "block");
	var notes_output;
	if(notes_arr[4]){
		notes_output = notes_container.find("span textarea");
		notes_container.find("p").css("display", "none");
	}else{
		notes_container.find("div#notes-book div").css("display", "none");
		notes_container.find("p").css("display", "block");
		notes_output = notes_container.find("p");
	}
	notes_manager(notes_arr[0], notes_arr[1], notes_arr[2], notes_arr[3], notes_output);
}


// ***	In use at allAttendance.php	***	//
function check_against(filter_list){
	var i, j;
	for(i=0; i<filter_list[0].length; i++){
		for(j=0; j<filter_list[1].length; j++){
			if(filter_list[1][j] == filter_list[0][i]){
				filter_list[1].splice(j, 1);
			}
		}
	}
	
	return filter_list;
}



function goto_elem(elem_id){
	$('html, body').animate( {'scrollTop': $('#'+elem_id).position().top} );
}



function val_exist(var_1, var_2){
	for(var i=0; i<var_2.length; i++){
		if(var_1 == var_2[i]){
			return true;
		}
	}
	return false;
}
function val_exist_2(var_1, var_2){
	for(var i=0; i<var_2.length; i++){
		if(var_1 == var_2[i]){
			return [1, i];
		}
	}
	return [0, 0];
}



// Return the values of GET Requests in URLs
function url_getReq_value(req_name){
	if(req_name=(new RegExp('[?&]'+encodeURIComponent(req_name)+'=([^&]*)')).exec(location.search)){
		return decodeURIComponent(req_name[1]);
	}
}





function treat_empty_arrs(in_arr, mode){
	if(mode){
		if(in_arr.length == 0){
			in_arr[in_arr.length] = "";
		}else{
			for(var i=0; i<in_arr.length; i++){
				if(typeof in_arr[i] === "object"){
					if(in_arr[i].length == 0){
						in_arr[i][in_arr[i].length] = "";
					}else{
						treat_empty_arrs(in_arr[i], mode);
					}
				}
			}
		
			//return in_arr;
		}
	}else{
		if(in_arr.length == 1 && in_arr[0] == ""){
			in_arr = [];
		}else{
			for(var i=0; i<in_arr.length; i++){
				if(typeof in_arr[i] === "object"){
					if(in_arr[i].length == 1 && in_arr[i][0] == ""){
						in_arr[i] = [];
					}else{
						treat_empty_arrs(in_arr[i], mode);
					}
				}
			}
		
			//return in_arr;
		}
	}
		
	return in_arr;
}





function get_val_inMulti_arr(indexes, arr, n=0){
	if(n < indexes.length){
		//console.log(indexes);
		arr = arr[indexes[n]];
		//console.log(arr);
		n += 1;
		return get_val_inMulti_arr(indexes, arr, n);
	}else{
		return arr;
	}
}






function sel_label_tab(selected_tab){
	var display_info = "Under: ";
	display_info += (selected_tab[0] == 0) ? "The Entire Congregation" : selected_tab[1]+" => "+selected_tab[3];
	
	return display_info;
}





function view_pass(elem){
	var pass = elem.closest(".auth-form").find("input#user-pass");
	if(pass.val() !== ""){
		elem.toggleClass("selected");
		if(pass.attr("type") == "password"){
			pass.attr("type", "text");
		}else{
			pass.attr("type", "password");
		}
		pass.focus();
	}
}



function curr_page(str){
	//var get_url = window.location.href.split("?")[1], state = false;
	var get_url = window.location.href.split("?")[0], state = false;
	
	if(get_url != ""){
		let page_name_1 = get_url.split(".")[0].split("/")[get_url.split(".")[0].split("/").length-1];
		let page_name_2 = get_url.split("/")[get_url.split(".")[0].split("/").length-1];
		//console.log(page_name_2);
		
		//if(get_url.split("&")[1].indexOf(str) > -1){
		if(page_name_1 == str || page_name_2 == str){
			state = true;
		}
	}
	
	return state;
}