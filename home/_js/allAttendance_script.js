// JavaScript Document


var total_num;
var page_name = "";
var new_page = false;

var attendees_ids = [];
var attendees_num = 0;
var absentees_ids = [];
var absentees_num = 0;
var reg_caption = ["", "", ""];

var sms_sel_data = [[], [], [], []];

var main_menu;
var sub_menu;
// Label: ID, Name, Group ID, Name, Page Request: ID, Name eg. view/backsliding
var sel_label = [0, "", 0, "", 0, ""];
// This regulates ids fed to absentees_ids on first screen
var list_return_mode = true;
var export_list_set = [];

var att_store_data;
var view_data_set = [[], [], 0]; // View has multiple data set. Store them.
var view_state = true; // Checkable/Uncheckable or Update/View state
var view_total_num = false; // View-State has its own total number

// 1'link text', 2'href request in array' 3'manually constructed attributes in array'
var special_link = [false, "", [], []];

// Clicked elemnt's: Id, State, Height, Raw HMTL Data
var bs_expansion = [[], [], [], []]; // Expansion of the Backsliding

var page_height = 0;

var note_mode;
var type_name = []; // Type of Note eg. register table
var type_id = []; // Id of the row

$(document).ready(function(){
	$("#attendance-notes div button").css("display", "none");
		
	var request_new = window.location.href.indexOf("new");
	var request_old = window.location.href.indexOf("old");
	var update = window.location.href.indexOf("update");
	var view = window.location.href.indexOf("view");
	var backsliders = window.location.href.indexOf("backsliders");
	var t_id = window.location.href.indexOf("type_id");
	var main_mn = window.location.href.indexOf("main_mn");
	var sub_mn = window.location.href.indexOf("sub_mn");
	var open_book = window.location.href.indexOf("open-book");
	$.ajaxSetup({cache: false}); // Clear cache for immediate loading of data
	
	window.page_name = window.location.pathname.split("/").slice(-1)[0];
	
	//var default_select = $(".sel-tab");
	
	var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	var tab_data = navOn_pageLoad();
	//window.main_menu = $("input.memList_mode:checked").attr("lblid");
	//window.sub_menu = default_select.attr("id");
	window.main_menu = tab_data[0];
	window.sub_menu = tab_data[1];
	
	/* var this_label = $("#list-mode-menu input[type=radio]:checked");
	window.sel_label[0] = this_label.attr("lblid");
	window.sel_label[1] = this_label.attr("lblname");
	window.sel_label[2] = default_select.attr("grpid");
	//window.sel_label[3] = window.sub_menu;
	window.sel_label[3] = default_select.attr("grpname");
	if(window.sel_label[1] == "all"){
		window.sel_label[3] = default_select.attr("lblname");
	} */
	window.sel_label = tab_data[2];
	
	
	if(curr_page("all_attendance")){
		// FIRST SCREEN
		if(request_new !== -1){
			window.new_page = true;
			//$("li#reg-date").css("display", "none");
			//att_menu_currState();
			group_info(window.sel_label[2], "all");
			window.list_return_mode = true;
			att_get_downloadedMems_data();
		}
		
		if(request_old !== -1){
			//att_menu_currState();
			window.type_name[0] = window.sel_label[3];
			window.type_id[0] = window.sel_label[2];
			
			var label = (window.sel_label[1] == "all") ? "The Entire Congregation" : window.sel_label[1];
			var group = (window.sel_label[1] == "all") ? "" : " -> "+window.sel_label[3];
			$("ul#funcs-2 li.page-info:nth-child(2)").text(label+group);
			
			sendAtt_request([], "find_empty_page");
			var arr = [window.sub_menu, 0];
			sendAtt_request(arr, "list_cats");
		}
		
		if(update !== -1 || view !== -1 || backsliders !== -1){
			init_page(update, view, backsliders);
		}
		
		if(open_book !== -1){
			make_cookie(cookieData, "remove");
		}
	}
	
	
	
	
	// EVENT HANDLERS
	$("#all-attendance .memList_mode").change(function(){
		// Clear/empty it before loading new set
		att_resetOn_tabSwitch();
		$('ul#categories').empty();
		
		
		var list_type;
		var list_id;
		var list_name;
		var mode;
		
		window.sel_label[0] = $(this).attr("lblid");
		window.sel_label[1] = $(this).attr("lblname");
			
		// Just the first btn has the 'on' val.
		mode = "list_cats";
		if($(this).val() != "on"){
			//if(request_old !== -1 || request_new !== -1 || backsliders !== -1){
				// list_type is table
				// $(this).val() is the label name which is the id
				// of the group links container
				list_type = $("#"+$(this).val()+" a:first").attr("id");
				list_id = $("#"+$(this).val()+" a:first").attr("grpid");
				list_name = $("#"+$(this).val()+" a.sel-tab").attr("grpname");
				//window.sub_menu = list_type;
				//window.grp_id = list_id;
				window.sel_label[2] = list_id;
				window.sel_label[3] = list_name;
				group_info(window.sel_label[2], "all");
			//}
		}else{
			//if(request_old !== -1 || request_new !== -1 || backsliders !== -1){
				list_type = $(this).attr("id"); // list_type is table
				list_id = $(this).attr("grpid");
				// No group for all so use its lblname
				list_name = $(this).attr("lblname");
				//window.sub_menu = list_type;
				//window.sel_label[2] = list_id;
				window.sel_label[2] = list_id;
				window.sel_label[3] = list_name;
			//}
		}
		var tab_data = navOn_pageLoad();
		window.main_menu = tab_data[0];
		window.sub_menu = tab_data[1];
		
		var trackData = {track:"track"};
		if(make_cookie(trackData, "check")){
			make_cookie(trackData, "remove");
		}
		
		/*var categories = {att_cat_y:"att_cat_y", att_cat_m_all:"att_cat_m_all", att_cat_m_one:"att_cat_m_one"};
		make_cookie(categories, "remove");
		var categories = {att_cat_y:1, att_cat_m_all:1, att_cat_m_one:1};
		make_cookie(categories, "set");*/
		
		//if(request_new !== -1 || update !== -1 || view !== -1 || request_old !== -1){
			// Get the current selected state of the menus
			//var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
			//make_cookie(cookieData, "remove");
			window.main_menu = $(this).attr("lblid");
			//var cookieData = {main_menu:window.main_menu, sub_menu:window.sub_menu};
			//make_cookie(cookieData, "set");
		//}
		
		//if(update !== -1 || request_old !== -1){
		if(request_old !== -1){
			var arr = [list_type, 0];
			if(mode == "list_cats"){
				//sendAtt_request(arr, mode);
				sendAtt_request(arr, mode);
			}else{
				sendAtt_request(list_type, mode);
			}
			var label = (window.sel_label[1] == "all") ? "The Entire Congregation" : window.sel_label[1];
			var group = (window.sel_label[1] == "all") ? "" : " -> "+window.sel_label[3];
			$("ul#funcs-2 li.page-info:nth-child(2)").text(label+group);
		}
		if(request_new !== -1){
		//console.log(window.sel_label[4]);
			window.sel_label[4] = 0;
			$("ul#funcs-2 li#reg-date").html("");
			window.list_return_mode = true;
			att_get_downloadedMems_data();
		}
	
		if(backsliders !== -1){
			//console.log(window.sel_label[4]);
			var arr = [window.sub_menu, window.sel_label[4]];
			sendAtt_request(arr, "backsliding");
		}
	
		if(view !== -1){
			var url_typeID = $('#all-attendance #attendance-members').attr("tpeid");
			var id_set = window.view_data_set[window.view_data_set[2]][1];
			id_set = (id_set.length >= 1) ? id_set : 0;
			var grp_id = parseInt(window.sel_label[2]);
			if(parseInt(url_typeID) !== grp_id){
			//if(view !== -1){
				var arr = [id_set, window.sel_label[2], window.sub_menu];
				sendAtt_request(arr, "mems_in_grp");
			//}
			}else{
				var notes_arr = [window.note_mode, window.type_name[1], window.type_id[1], "", false];
				display_note(notes_arr);
				
				window.view_total_num = false;
				window.att_store_data = window.view_data_set[window.view_data_set[2]][0];
				window.sms_sel_data[2] = window.view_data_set[window.view_data_set[2]][1];
				
				page_info(1);
				
				var arr = [window.att_store_data, "", ""];
				att_getEvent_data_2(arr);
				
				att_search_events(arr);
			}
			/*var id_set = window.view_data_set[window.view_data_set[2]][1];
			var arr = [id_set, window.sel_label[2], window.sub_menu];
			sendAtt_request(arr, "mems_in_grp");*/
		}
	});
	
	$("#all-attendance .list_members").click(function(){
		// Clear/empty it before loading new set
		att_resetOn_tabSwitch();
		$('ul#categories').empty();
		
		var tab_data = navOn_pageLoad();
		window.main_menu = tab_data[0];
		window.sub_menu = tab_data[1];
		//window.sub_menu = $(this).attr("id");
		//window.sel_label[2] = $(this).attr("grpid");
		window.sel_label[2] = $(this).attr("grpid");
		window.sel_label[3] = $(this).attr("grpname");
		//$("div#list-mode-submenu div a").removeClass("sel-tab");
		//$("#"+window.sub_menu).addClass("sel-tab");
		
		var trackData = {track:"track"};
		if(make_cookie(trackData, "check")){
			make_cookie(trackData, "remove");
		}
		
		/* if(request_new !== -1 || update !== -1 || view !== -1 || request_old !== -1){
			var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
			make_cookie(cookieData, "remove");
			var cookieData = {main_menu:window.main_menu, sub_menu:window.sub_menu};
			make_cookie(cookieData, "set");
		} */
		
		if(request_new !== -1){
			window.list_return_mode = true;
			window.sel_label[4] = 0;
			$("ul#funcs-2 li#reg-date").html("");
			group_info(window.sel_label[2], "all");
			att_get_downloadedMems_data();
		}
		
		if(request_old !== -1){
			var arr = [window.sub_menu, 0];
			sendAtt_request(arr, "list_cats");
			
			var label = (window.sel_label[1] == "all") ? "The Entire Congregation" : window.sel_label[1];
			var group = (window.sel_label[1] == "all") ? "" : " -> "+window.sel_label[3];
			$("ul#funcs-2 li.page-info:nth-child(2)").text(label+group);
		}
	
		if(backsliders !== -1){
			var arr = [window.sub_menu, window.sel_label[4]];
			sendAtt_request(arr, "backsliding");
		}
	
		if(view !== -1){
			var url_typeID = $('#all-attendance #attendance-members').attr("tpeid");
			var grp_id = parseInt(window.sel_label[2]);
			if(parseInt(url_typeID) !== grp_id){
				var id_set = window.view_data_set[window.view_data_set[2]][1];
				id_set = (id_set.length >= 1) ? id_set : 0;
				var arr = [id_set, window.sel_label[2], window.sub_menu];
				sendAtt_request(arr, "mems_in_grp");
			}else{
				var notes_arr = [window.note_mode, window.type_name[1], window.type_id[1], "", false];
				display_note(notes_arr);
				
				window.view_total_num = false;
				window.att_store_data = window.view_data_set[window.view_data_set[2]][0];
				window.sms_sel_data[2] = window.view_data_set[window.view_data_set[2]][1];
				
				page_info(1);
				
				var arr = [window.att_store_data, "", ""];
				att_getEvent_data_2(arr);
				
				att_search_events(arr);
			}
			/*var id_set = window.view_data_set[window.view_data_set[2]][1];
			var arr = [id_set, window.sel_label[2], window.sub_menu];
			sendAtt_request(arr, "mems_in_grp");*/
		}
	});
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
	
	
	
	
	
	
	$("article#all-attendance a#controls-btn").click(function(){
		if($(this).is(".selected")){
			$(this).removeClass("selected");
		}else{
			$(this).addClass("selected");
		}
		
		$("article#all-attendance ul#funcs-1").slideToggle();
		
		return false;
	});
	
	$("article#all-attendance ul.extra-mem-controls li:nth-child(2) a").click(function(){
		//console.log(window.view_data_set[2]+", from inside..");
		$(".myModal-2").css("display", "block");
		$("div.myModal-2 div.modal-content-2").empty();
		
		if(window.sms_sel_data[2].length >= 1){
			var sel_data=att_selected_data(window.sms_sel_data[2], window.view_data_set[2]), subject=["attendance", window.sms_sel_data[3][1]];
			var uid = $(this).closest("li").attr("uid");
			sms_manager(["attendance", window.sms_sel_data[3][0]], "get_default", [sel_data, subject, 1, uid]);
		}
	});
	
	
	//$("div#back-links a, ul#prev-next-link a, #all-attendance a, #all-attendance .memList_mode, #all-attendance .list_members").click(function(){
	$("ul#funcs-1 li#close-book a, ul#funcs-1 li#other-pages a, div#back-links a, ul#prev-next-link a, #all-attendance .memList_mode, #all-attendance .list_members").click(function(){
		// Index 0: ['on/off', 'save/apply tmp']
		// Index 1: Register id
		var arr = [[0, 1], 0, []];
		//if($(this).attr("alt") != "clear-search"){
			//console.log($(this).attr("href"));
			sendAtt_request(arr, "tmp_data");
		//}
	});
	
	// WHENEVER WE'RE IN THE VIEW
	$('input.view-state').change(function(){
		message_div(1);
		
		var caption_txt = "Attendance Register on "+window.reg_caption[0];
		if($(this).val() == 1){
			window.view_data_set[2] = 0;
			caption_txt += " For "+window.reg_caption[1];
			caption_txt += ": PRESENTEES";
			window.sms_sel_data[3] = [0, "To Attendance: Presentees"];
		}else{
			window.view_data_set[2] = 1;
			caption_txt += " For "+window.reg_caption[1];
			caption_txt += ": ABSENTEES";
			window.sms_sel_data[3] = [1, "To Attendance: Absentees"];
		}
		window.reg_caption[2] = caption_txt;
		window.att_store_data = window.view_data_set[window.view_data_set[2]][0];
	
		var url_typeID = $('#all-attendance #attendance-members').attr("tpeid");
		var id_set = window.view_data_set[window.view_data_set[2]][1];
		var grp_id = parseInt(window.sel_label[2]);
		window.sms_sel_data[2] = id_set;
		if(parseInt(url_typeID) !== grp_id){
		//if(view !== -1){
			id_set = (id_set.length >= 1) ? id_set : 0;
			var arr = [id_set, window.sel_label[2], window.sub_menu];
			sendAtt_request(arr, "mems_in_grp");
		//}
		}else{
			page_info(1);
			
			window.view_total_num = false;
			var arr = [window.att_store_data, "", ""];
			att_getEvent_data_2(arr);
			
			att_search_events(arr);
		}
	});
	
	// Check or Uncheck All
	$("#all-attendance li#clear-tools-2 input").change(function(){
		var all_members = $('#all-attendance #attendance-members #wrap-list input');
		all_members.prop('checked', this.checked);
		
		var table_id = $(".sel-tab").attr("grpid");
		var table_name = $(".sel-tab").attr("id");
		//var track = $("#all-attendance li#clear-tools-3 input").prop("checked");
		var track = $("#all-attendance li#clear-tools-3 a").attr("state");
		var action = [], clicked_mem = [], state, sel_ids;
		
		if($(this).prop("checked")){
			$("#notes-container").css("display", "block");
			
			for(var i=0; i<window.absentees_ids.length; i++){
				window.attendees_ids[window.attendees_ids.length] = window.absentees_ids[i];
			}
			window.absentees_ids.length = 0;
			
			window.attendees_num = window.attendees_ids.length;
			window.absentees_num = 0;
			
			window.note_mode = (window.sel_label[4] == 0) ? "new" : "update";
			
			//sel_ids = window.attendees_ids;
			//state = 1;
		}else{
			for(var i=0; i<window.attendees_ids.length; i++){
				window.absentees_ids[window.absentees_ids.length] = window.attendees_ids[i];
			}
			window.attendees_ids.length = 0;
			
			window.attendees_num = 0;
			window.absentees_num = window.absentees_ids.length;
		
			window.note_mode = "remove";
			$("#notes-container").css("display", "none");
			$("#notes-container span textarea").val("");
			notes_manager(window.note_mode, window.type_name[1], window.type_id[1], "", "");
			
			//sel_ids = window.absentees_ids;
			//state = 0;
		}
		/*for(var i=0; i<sel_ids.length; i++){
			clicked_mem[i] = sel_ids[i];
		}*/
			
		var cookieData = {main_menu:window.main_menu, sub_menu:window.sub_menu};
		if(!make_cookie(cookieData, "check")){
			make_cookie(cookieData, "set");
		}
		$('#att strong').text(window.attendees_num);
		$('#abs strong').text(window.absentees_num);
		//window.attendees_ids.length = 0;
		//window.absentees_ids.length = 0;
		
		//window.type_name = table_name;
		//window.type_id = table_id;
		
		var in_ids = (window.attendees_ids.length == 0) ? 0 : window.attendees_ids;
		var out_ids = (window.absentees_ids.length == 0) ? 0 : window.absentees_ids;
		action[0] = [in_ids, out_ids];
		// Current Table ID & Name of selected Group
		action[1] = [table_id, table_name];
		action[2] = window.sel_label[4];
		action[3] = track;
		//action[4] = state; // Member checked or unchecked
		sendAtt_request(action, "new_page");
	});
	// Track all absentee
	// Default Look
	if($("#all-attendance li#clear-tools-3 a").attr("state") == 1){
		$("#all-attendance li#clear-tools-3 a").addClass("selected");
	}else{
		$("#all-attendance li#clear-tools-3 a").removeClass("selected");
	}
	$("#all-attendance li#clear-tools-3 a").click(function(){
		if(attendees_ids.length > 0){
			track_mem_att($(this));
		}
		
		return false;
	});
	$("#all-attendance #attendance-subject").blur(function(){
		if(window.attendees_num >= 1){
			var arr = [window.sel_label[4], $(this).val()];
			sendAtt_request(arr, "subject");
		}
	});
	
	
	$("#notes-container span a").click(function(){
		var content = $('#notes-container span textarea').val();
		
		notes_manager(window.note_mode, window.type_name[1], window.type_id[1], content, "");
		window.note_mode = "update";
		
		return false;
	});
});

function init_page(update, view, backsliders){
	
		// Disable the tab-key on the keyboard in this session.
		$(":input, a").attr("tabindex", "-1");
		
		// Index 0: ['on/off', 'save/apply tmp']
		// Index 1: Register id
		var arr = [[0, 1], 0, []];
		sendAtt_request(arr, "tmp_data");
		
		//att_menu_currState();
		group_info(window.sel_label[2], "all");
		
		$("#disable-list-1").css("height", $("#list-mode-menu").height()+20+"px");
		
		if(window.main_menu != 0){
			$("#disable-list-2").css( {height: $("#list-mode-submenu").height()+"px", top:  $("#list-mode-menu").height()+"px"} );
		}
		
		var return_request = ["old"];
		return_page("div#back-links a:first", "", return_request, false);
		
		// Page ID is the id of the clicked register.
		window.sel_label[4] = $('#all-attendance #attendance-members').attr("pgeid");
		//window.type_id = $('#all-attendance #attendance-members').attr("tpeid");
		window.type_name[0] = window.sel_label[3];
		window.type_id[0] = $('#all-attendance #attendance-members').attr("tpeid");
		var request;
		var req_data;
		var def = true;
		window.view_state = false;
		if(update !== -1){
			$("#attendance-notes p").css("display", "none");
			$("#attendance-notes div").css("display", "block");
			// If the selected group tab is not equal to request group id
			if(window.sel_label[2] != window.type_id[0]){
				sendAtt_request(window.type_id[0], "grp_req");
				def = false;
			}
			//window.view_state = true;
			window.sel_label[5] = "update";
			request = "get_page_upd";
		}
		if(view !== -1){
			$("#attendance-notes p").css("display", "block");
			$("#attendance-notes div").css("display", "none");
			$("#all-attendance ul#funcs-1 li#clear-tools-2").css("display", "none");
			$("#bottom-funcs a.print-view").css("display", "block");
			window.sel_label[5] = "view";
			//request = "get_page_vw";
			request = "list_members";
		}
	
		if(backsliders !== -1){
			$("#attendance-notes p").css("display", "block");
			$("#attendance-notes div").css("display", "none");
			$("#all-attendance ul#funcs-1 li#clear-tools-2").css("display", "none");
			$("#bottom-funcs a.print-view").css("display", "block");
			window.sel_label[5] = "backsliders";
			request = "backsliding";
		}
		if(update !== -1 || view !== -1){
			req_data = window.sel_label[4];
		}else{
			req_data = [window.sub_menu, window.sel_label[4]];
		}
		if(def){
			window.list_return_mode = true;
			att_get_downloadedMems_data(); // Import members
		}
		sendAtt_request(req_data, request);
}


function att_resetOn_tabSwitch(){
	// On Tab Switch reset
	//window.sel_label[4] = 0;
	window.attendees_ids.length = 0;
	window.absentees_ids.length = 0;
	window.attendees_num = window.attendees_ids.length;
	window.absentees_num = window.absentees_ids.length;
	window.recycle_binPages.length = 0;
	$('#notes-container span textarea').val("");
	//$("#notes-container").css("display", "block");
	$("li#clear-tools-2 input").prop('checked', '');
	$("#notes-container").css("display", "none");
	$('label.r-page input').prop('checked', '');
	$('#bottom-funcs a#r-page').css("display", "none");
	//$("#list-search").focus();
	$("li#list-bind #bind-filter").prop('checked', '');
	$("li#list-bind a").css("display", "none");
	$("#list-search").val("");
	$("#age-from").val("");
	$("#age-to").val("");
	$("#list-id #id").val("");
}


function att_menu_currState(){
	var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	//console.log("What're we looking at.."+cookieData.main_menu);
	/* if(make_cookie(cookieData, "check")){
		window.main_menu = make_cookie(cookieData.main_menu, "get");
		window.sub_menu = make_cookie(cookieData.sub_menu, "get");
	} */
	// Show the Sub Menu/Tabs
	/* if($("#all-attendance input.memList_mode:checked").val() != "on"){
		var menu = $("input.memList_mode:checked");
		$("#"+menu.val()).css("display", "block");
		$("div#list-mode-submenu div a").removeClass("sel-tab");
		$("#"+window.sub_menu).addClass("sel-tab");
	} */
}

function att_get_downloadedMems_data(){
	var path="../logs/mems_list/", full_path=path+window.sub_menu+".json";
	$.getJSON(full_path, function(data){
		//message_div(1);
		window.att_store_data = data;
		//window.view_state = true;
		
		if(window.list_return_mode){
			window.absentees_ids.length = 0;
			window.absentees_num = window.absentees_ids.length;
		}
		
		// Search Type, Search Value, Search Mode, Get list returned
		var arr = [window.att_store_data, "", "", false, window.list_return_mode];
		att_getEvent_data_2(arr);
		
		
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
		// GET absentees_ids OPTION 2.	Option 1 is below
		// Only when absentees_ids isn't empty eg. update mode
		/*if(window.attendees_num != 0 && window.list_return_mode){
			var filter_list = [window.attendees_ids, window.absentees_ids];
			window.attendees_ids = check_against(filter_list)[0];
			window.absentees_ids = check_against(filter_list)[1];
			//window.absentees_num = window.absentees_ids.length;
		}*/
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
		
		// Keep the check/Uncheck All box checked when all are selected
		if(window.attendees_num == window.attendees_ids.length && window.absentees_num == 0){
			$("li#clear-tools-2 input").attr("checked", "checked");
		}
		
		att_search_events(arr);
	});
}

function att_getEvent_data_2(arr){
	window.export_list_set.length = 0;
	//(window.view_state) ? att_show_list_1(arr) : att_show_list_1(arr);
	if(window.view_state){
		att_show_list_2(arr);
		att_search_controls();
	}else{
		var data = att_show_list_1(arr);
		var data_elem = "<ul id='wrap-list'>";
		data_elem += data;
		data_elem += "<br style='clear: both;' />";
		data_elem += "</ul>";
		
		$('#all-attendance #attendance-members').html(data_elem);
		att_search_controls();
		var filtered_num = $('ul#wrap-list li').length;
		if(!window.view_total_num){
			window.total_num = filtered_num;
		}
		
		$("#export-excel-1").click(function(){
			var caption = (window.sel_label[1] == "all") ? "The Entire Church" : window.sel_label[1]+": "+window.sel_label[3];
			// window.reg_caption[2] is the Date, Groups & Presence/Absense
			// window.reg_caption[3] is the Subject of the Attendance
			var this_content = [window.export_list_set, 1, window.reg_caption[2], window.reg_caption[3], caption];
			savePrint_content(this_content, "list_mems");
			return false;
		});
		
		window.page_height = $('#all-attendance ul#wrap-list').height()+60;
	}
	att_check_uncheck_all();
	if(page_name == "all_attendance.php"){
		$("li#list-number strong").text(window.total_num);
	}
	
	$('#all-attendance div#attendance-members').stop().animate( {'height': window.page_height+"px"}, "slow" );
}

function att_search_events(arr){
	$("#list-search").keyup(function(){
		if(!$("#bind-filter").prop("checked")){
			if($(this).val() == ""){
				$("#list-clear a").css("display", "none");
			}
			arr[1] = "name";
			arr[2] = $(this).val();
			if(window.view_state){
				arr[3] = true;
				arr[4] = false;
			}
			att_getEvent_data_2(arr);
		}
	});
		
	//	&&&	FOR THE SAME ELEMENT BUT ON SEPARATE EVENTS	&&&	//
	$("#age-from, #age-to").keyup(function(){
		if(!$("#bind-filter").prop("checked")){
			arr[1] = "age";
			arr[2] = age_range();
			if(window.view_state){
				arr[3] = true;
				arr[4] = false;
			}
			att_getEvent_data_2(arr);
		}
	}).change(function(){
		if(!$("#bind-filter").prop("checked")){
			$("#list-clear a").css("display", "block");
			arr[1] = "age";
			arr[2] = age_range();
			if(window.view_state){
				arr[3] = true;
				arr[4] = false;
			}
			att_getEvent_data_2(arr);
		}
	});
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		
	//	&&&	FOR THE IDs OF MEMBERS	&&&	//
	$("#list-id #id").keyup(function(){
		if(!$("#bind-filter").prop("checked")){
			$("#list-clear a").css("display", "block");
			arr[1] = "id";
			arr[2] = $(this).val();
			if(window.view_state){
				arr[3] = true;
				arr[4] = false;
			}
			att_getEvent_data_2(arr);
		}
	}).change(function(){
		if(!$("#bind-filter").prop("checked")){
			$("#list-clear a").css("display", "block");
			arr[1] = "id";
			arr[2] = $(this).val();
			if(window.view_state){
				arr[3] = true;
				arr[4] = false;
			}
			att_getEvent_data_2(arr);
		}
	});
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
	$(".select-items").click(function(){
		var id = $(this).closest(".selectOpt").find("select").attr("id");
		var val = $(this).closest(".selectOpt").find(".select-selected").text();
		var search_type = "";
		if(id == "list-year"){
			search_type = (val == "None") ? "none" : "yJoined";
		}else if(id == "list-title"){
			search_type = (val == "None") ? "none" : "title";
		}else if(id == "list-gender"){
			search_type = (val == "None") ? "none" : "gender";
		}
		
		if(!$("#bind-filter").prop("checked")){
			arr[1] = search_type;
			arr[2] = val;
			if(window.view_state){
				arr[3] = true;
				arr[4] = false;
			}
			att_getEvent_data_2(arr);
		}
	});
}

function att_show_list_2(arr){
	var structure = "<ul id=\"wrap-list\">";
	$.each(arr[0], function(key, val){
		var id = val.id;
		var age = val.age;
		var birthday = val.birthday;
		var yr = val.year;
		var YJ = val.yJoined;
		var title = val.title;
		var gender = val.gender;
		var img = val.img;
		
		var ul_list = "";
		ul_list += "<li style='background-image: url("+img+");'><div class='profile'>";
			ul_list += "<label class='checkboxLarge'><input type='checkbox' value='"+id+"' ";
			// Check whether id coming has already been selected into array
			// Retain those selected already
			if(Array.isArray(window.attendees_ids)){
				for(var i=0; i<window.attendees_ids.length; i++){
					if(val.id == window.attendees_ids[i]){
						ul_list += "checked";
					}
				}
			}
			ul_list += ">"+val.name_2;
				ul_list += "<span class='pos_norm'></span>";
				ul_list += count_down_in_month_guide(birthday);
			ul_list += "</label>";
		ul_list += "</div></li>";
		
		if(arr[3]){
			if(arr[1] == "name"){
				var myExp = new RegExp(arr[2], "i");
	
				var firstN = val.fn.search(myExp);
				var otherN = val.on.search(myExp);
				var lastN = val.ln.search(myExp);
				var fullN = val.name_2.search(myExp);
				if(firstN >= 0 || otherN >= 0 || lastN >= 0){
					structure += ul_list;
				}else if(fullN >= 0){
					structure += ul_list;
				}
			}else if(arr[1] == ""){
				structure += ul_list;
			}else{
				if(arr[1] == "id"){
					structure += (id == arr[2]) ? ul_list : "";
				}
				if(arr[1] == "age"){
					if(age >= arr[2][0] && age <= arr[2][1]){
						structure += ul_list;
					}
				}
				if(arr[1] == "yJoined"){
					structure += (YJ == arr[2]) ? ul_list : "";
				}
				if(arr[1] == "title"){
					//structure += (title == arr[2]) ? ul_list : "";
					structure += (val_exist(arr[2], title)) ? ul_list : "";
				}
				if(arr[1] == "gender"){
					structure += (gender == arr[2]) ? ul_list : "";
				}
				if(arr[1] == "none"){
					structure += ul_list;
				}
			}
		}else{
			if(arr[4]){
				window.absentees_ids[window.absentees_ids.length] = val.id;
				//window.absentees_num = window.absentees_ids.length;
				window.absentees_num += 1;
			}
			structure += ul_list;
		}
	});
	structure += "<br style=\"clear: both;\" />";
	structure += "</ul>";
	
	//return structure;
	//$('#all-attendance #attendance-members').html("");
	$('#all-attendance #attendance-members').html(structure);
	window.total_num = window.attendees_num + window.absentees_num;
	if(page_name == "all_attendance.php"){
		$("li#list-number strong").text(window.total_num);
	}
		
	$('#att strong').text(window.attendees_num);
	$('#abs strong').text(window.absentees_num);
	
	window.page_height = $('#all-attendance ul#wrap-list').height()+20;
	
	select_attendees();
}

function att_show_list_1(arr){
	//var structure = "<ul id='wrap-list'>";
	var structure = "";
	$.each(arr[0], function(key, val){
		var id = val.id;
		var age = val.age;
		var birthday = val.birthday;
		var yr = val.year;
		var YJ = val.yJoined;
		var title = val.title;
		var gender = val.gender;
		var img = val.img;
		
		var ul_list = "";
		ul_list += "<li style='background-image: url("+img+");'>";
		ul_list += "<div class='profile'>";
		ul_list += "<a class='play-loader-shorter' href='all_attendance.php?request_disp&on_id="+id;
			if(window.sel_label[5] != ""){
				ul_list += "&"+window.special_link[2][0];
				ul_list += "&"+window.sel_label[5]+"="+window.sel_label[4];
				//ul_list += "&type_id="+window.sel_label[2];
				ul_list += "&type_id="+window.type_id[0];
			}
		ul_list += "'>";
		ul_list += val.name_2;
		ul_list += count_down_in_month_guide(birthday);
		ul_list += "</a>";
		ul_list += "</div>";
		if(window.special_link[0]){
			ul_list += "<a href='#' id="+id+" "+window.special_link[3][0]+" "+window.special_link[3][1]+" "+window.special_link[2][0]+">"+window.special_link[1]+"</a>";
		}
		ul_list += "</li>";
		
		if(arr[1] == "name"){
			var myExp = new RegExp(arr[2], "i");

			var firstN = val.fn.search(myExp);
			var otherN = val.on.search(myExp);
			var lastN = val.ln.search(myExp);
			var fullN = val.name_2.search(myExp);
			if(firstN >= 0 || otherN >= 0 || lastN >= 0){
				structure += ul_list;
				window.export_list_set[window.export_list_set.length] = id;
			}else if(fullN >= 0){
				structure += ul_list;
				window.export_list_set[window.export_list_set.length] = id;
			}
		}else if(arr[1] == ""){
			structure += ul_list;
			window.export_list_set[window.export_list_set.length] = id;
		}else{
			if(arr[1] == "id"){
				if(id == arr[2]){
					structure += ul_list;
					window.export_list_set[window.export_list_set.length] = id;
				}
			}
			if(arr[1] == "age"){
				if(age >= arr[2][0] && age <= arr[2][1]){
					structure += ul_list;
					window.export_list_set[window.export_list_set.length] = id;
				}
			}
			if(arr[1] == "yJoined"){
				if(YJ == arr[2]){
					structure += ul_list;
					window.export_list_set[window.export_list_set.length] = id;
				}
			}
			if(arr[1] == "title"){
				if(val_exist(arr[2], title)){
					structure += ul_list;
					window.export_list_set[window.export_list_set.length] = id;
				}
			}
			if(arr[1] == "gender"){
				if(gender == arr[2]){
					structure += ul_list;
					window.export_list_set[window.export_list_set.length] = id;
				}
			}
			if(arr[1] == "none"){
				structure += ul_list;
				window.export_list_set[window.export_list_set.length] = id;
			}
		}
	});
	//structure += "<br style='clear: both;' />";
	//structure += "</ul>";
	
	return structure;
}

//	&&&&	SEARCH CONTROLS		&&&&&&&
function att_search_controls(){
	$("li#list-bind #bind-filter").change(function(){
		$("#list-clear a").css("display", "none");
		if($(this).prop("checked")){
			$("li#list-bind a").css("display", "inline-block");
			
			window.list_return_mode = true;
		}else{
			$("li#list-bind a").css("display", "none");
			$("#list-search").val("");
			$("#age-from").val("");
			$("#age-to").val("");
			$("#list-id #id").val("");
			
			window.list_return_mode = false;
		}
		att_get_downloadedMems_data();
	});
	
	$("li#list-bind a").click(function(){
		window.list_return_mode = false;
		att_bind_search(all_searchVals(), false);
		return false;
	});
			
	$("#list-clear a").click(function(){
		$("#list-search").val("").focus();
		$("#age-from, #age-to").val("");
		$("#list-id #id").val("");
		
		window.list_return_mode = false;
		//$('#all-attendance #attendance-members').empty();
		att_call_storedData();
		$(this).css("display", "none");
		
		return false;
	});
}
//		&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&

//	&&&	LIST-DATA REQUESTS	&&&	//
// direction is: true=database, false=.json
// When false, param 1 'srch_list' must not be empty
// or must be in bind-search mode
function att_bind_search(srch_list, direction){
	message_div(0);
	
	var postData = {tbl_name: window.sub_menu, searchList: srch_list};
	var file_n = (direction) ? "9" : "15";
	var file = "async_request_"+file_n;
	$.ajax({
		url: "../core/ajax/"+file+".php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(result){
		message_div(-1);
		//console.log(result.data);
		
		// Search Type, Search Value, Search Mode, Get list returned
		var arr = [result.data, "", "", false, window.list_return_mode];
		att_getEvent_data_2(arr);
	}
	
	function errorFn(){
		message_div(-1);
		console.log("Something must have happened.");
	}
}

// This is also getting list which can be accessed
// anywhere else by calling it
function att_call_storedData(){
	// Search Type, Search Value, Search Mode, Get list returned
	var arr = [window.att_store_data, "", "", false, window.list_return_mode];
	att_getEvent_data_2(arr);
}


function select_attendees(){
	$("#all-attendance #attendance-members li input").change(function(){
		var table_id = $(".sel-tab").attr("grpid");
		var table_name = $(".sel-tab").attr("id");
		var track = $("#all-attendance li#clear-tools-3 a").attr("state");
		
		var action = [], clicked_mem = [], state;
		if($(this).prop("checked")){
			$("#notes-container").css("display", "block");
			
			for(var i=0; i<window.absentees_ids.length; i++){
				if(window.absentees_ids[i] == $(this).val()){
					window.absentees_ids.splice(i, 1);
				}
			}
			window.attendees_ids[window.attendees_ids.length] = $(this).val();
			
			window.attendees_num += 1;
			window.absentees_num -= 1;
				
			//state = 1;
		}else{
			for(var i=0; i<window.attendees_ids.length; i++){
				if(window.attendees_ids[i] == $(this).val()){
					window.attendees_ids.splice(i, 1);
				}
			}
			window.absentees_ids[window.absentees_ids.length] = $(this).val();
			
			window.attendees_num -= 1;
			window.absentees_num += 1;
				
			//state = 0;
		}
		//clicked_mem[0] = $(this).val();
		
		// If in the middle of adding, save tabs location into cookie
		var cookieData = {main_menu:window.main_menu, sub_menu:window.sub_menu};
		if(window.attendees_num >= 1){
			window.note_mode = (window.sel_label[4] == 0) ? "new" : "update";
			
			// Only set if it isn't already set
			if(!make_cookie(cookieData, "check")){
				make_cookie(cookieData, "set");
			}
		}else{
			//window.type_name = table_name;
			//window.type_id = table_id;
			window.note_mode = "remove";
			notes_manager(window.note_mode, window.type_name[1], window.type_id[1], "", "");
			$("#notes-container span textarea").val("");
			$("#notes-container").css("display", "none");
		}
		
		$('#att strong').text(window.attendees_num);
		$('#abs strong').text(window.absentees_num);
		att_check_uncheck_all();
	
		var in_ids = (window.attendees_ids.length == 0) ? 0 : window.attendees_ids;
		var out_ids = (window.absentees_ids.length == 0) ? 0 : window.absentees_ids;
		action[0] = [in_ids, out_ids];
		// Current Table ID & Name of selected Group
		action[1] = [table_id, table_name];
		action[2] = window.sel_label[4];
		action[3] = track;
		//action[4] = state; // Member checked or unchecked
		sendAtt_request(action, "new_page");
		
		//console.log("What's up?.."+window.sel_label[4]);
	});
}

function att_check_uncheck_all(){
	var checkAll_box = $("#all-attendance li#clear-tools-2 input");
	
	// The check-all. When all members are checked
	if(window.absentees_num == 0){
		if(!checkAll_box.prop("checked")){
			checkAll_box.prop('checked', 'checked');
		}
	}
	
	// The check-all. When not all members are checked
	if(window.absentees_num >= 1){
		if(checkAll_box.prop("checked")){
			checkAll_box.prop("checked", "");
		}
	}
}

function sendAtt_request(request, mode){
	//console.log("Are we here?..");
	//console.log(window.sel_label);
	message_div(0);
	var postData = {attendance: request, mode: mode};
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
	//console.log("Are we here?..");
	//console.log(window.sel_label);
		//message_div(1);
		//console.log(data.data);
		
		var result = [data.data, data.return_mode];
		att_getEvent_data_1(result);
	}
	
	function errorFn(xhr, status, strErr) {
		message_div(-1);
		console.log("Send Att Request Broke at Some Point!");
	}
}

function att_getEvent_data_1(result){
	att_show_list_3(result);
}

function att_show_list_3(result){
	var su = $("ul#categories").attr("su");
	if(result[1] == "categories"){
		//console.log(result[0]);
		
		var cats_elem = "";
		cats_elem += "<li id='cat-main' class='cat'>";
			cats_elem += "<ul>";
				cats_elem += "<li>";
				$.each(result[0][0], function(key, val){
					var index = key+1;
					
					cats_elem += "<a id='"+index+"' class='";
					cats_elem += (key == 0) ? "selected" : "";
					cats_elem += "' href='#'>"+val+"</a>";
				});
				cats_elem += "</li>";
				//cats_elem += "<br style='clear: both;' />";
			cats_elem += "</ul>";
			cats_elem += "<br style='clear: both;' />";
		cats_elem += "</li>";
		
		var index = 0;
		cats_elem += "<li id='cat-sub' class='cat'>";
		$.each(result[0][1], function(key, val){
			cats_elem += "<ul>";
				cats_elem += "<li>";
				for(var i=0; i<val.length; i++){
					index += 1;
					cats_elem += "<a id='"+index+"' class='";
					cats_elem += (i == 0) ? "selected" : "";
					cats_elem += "' href='#'>"+val[i]+"</a>";
				}
				cats_elem += "<li>";
				//cats_elem += "<br style='clear: both;' />";
			cats_elem += "</ul>";
		});
		cats_elem += "<br style='clear: both;' />";
		cats_elem += "</li>";
		
		window.sel_label[5] = "old";
		// 1'link text', 2'href request in array' 3'manually constructed attributes in array'
		window.special_link = [true, "remove", ["bs=1"], ["class='clear-backslider'", "alt='one'"]];
		cats_elem += "<li id='cat-content'>";
		$.each(result[0][2], function(key, each_data_set_1){
			for(var i=0; i<each_data_set_1.length; i++){
			//$.each(each_data_set_1, function(key, each_data_set_2){
				cats_elem += "<ul class='each-att-mnth'>";
				cats_elem += "<li>Total: <strong style='color: #000;'></strong> <div id='path-description'></div></li>";
				for(var k=0; k<each_data_set_1[i].length; k++){
					var val = each_data_set_1[i][k];
					if(val.length > 0){
						cats_elem += "<li title='";
						cats_elem += (val[2] == 1) ? "Tracked.." : "Not tracked!";
						cats_elem += "'>";
						
						cats_elem += "<section class='each-att-page'>";
						cats_elem += "<div style='display: inline-block; margin: 0; padding: 0;'>";
						cats_elem += "<label class='checkboxLarge r-page' title='Remove this page..'>";
						cats_elem += "<input type='checkbox' value='"+val[0][0]+"' />";
						cats_elem += "<span class='pos_norm'></span>";
						cats_elem += "</label>";
						cats_elem += "</div>";
						
						cats_elem += "<div id="+val[0][0]+" tracked=";
						cats_elem += (val[5]) ? 1 : 0;
						cats_elem += " class='reg-page' style='display: inline-block; width: 300px; margin-left: 10px; text-align: center; border: 1px solid blue;'>";
						cats_elem += "<span style='display: block;'>"+val[4]+"</span>";
						cats_elem += "<span style='display: block;'>"+val[1]+"</span>";
						cats_elem += "</div>";
						
						if(su == 1){ // Super User status
							cats_elem += "<a ";
							cats_elem += "href='all_attendance.php?";
							cats_elem += "update="+val[0][0];
							cats_elem += "&type_id="+val[0][1];
							cats_elem += "' ";
							cats_elem += "class='play-loader-shorter dotted-link'>Update</a>";
						}
						
						cats_elem += "<a style='margin-left: 10px;' ";
						cats_elem += "href='all_attendance.php?";
						cats_elem += "view="+val[0][0];
						cats_elem += "&type_id="+val[0][1];
						cats_elem += "' ";
						cats_elem += "class='play-loader-shorter dotted-link'>View</a>";
						
						cats_elem += "<a href='#'";
						cats_elem += " id='"+val[0][0]+"' class='track ";
						cats_elem += (val[2] == 1) ? "selected" : "";
						cats_elem += "' bs=1 state='";
						cats_elem += (val[2] == 1) ? 1 : 0;
						cats_elem += "'>Tracked</a>";
						cats_elem += "<br style=\"clear: both;\" />";
						cats_elem += "</section>";
						
						cats_elem += "<section id="+val[0][0]+" style='border: 1px solid ";
						cats_elem += (val[5]) ? "red" : "green";
						cats_elem += ";'>";
						if(val[5]){
							if(val[3].length >= 1){
								cats_elem += "<a href='all_attendance.php?";
								cats_elem += "backsliders="+val[0][0];
								cats_elem += "&type_id="+val[0][1];
								cats_elem += "'";
								cats_elem += ">BACKSLIDERS</a>";
								
								if(val[3].length > 1){
									cats_elem += "<a href='#' class='clear-backslider' alt='all' bs=1 style='display: block; background-color: red; color: #fff; margin-bottom: 5px; text-decoration: none; padding: 5px 0; text-align: center;'>Remove All</a>";
								}
								
								var structure = "<ul id='wrap-list'>";
								for(var j=0; j<val[3].length; j++){
									window.absentees_ids[j] = val[3][j][0].id;
									var arr = [val[3][j], "", ""];
									var bs_elem = att_show_list_1(arr);
									structure += bs_elem;
								}
								structure += "<br style='clear: both;' />";
								structure += "</ul>";
								
								cats_elem += structure;
								
								if(val[3].length > 1){
									cats_elem += "<a href='#' class='clear-backslider' alt='all' bs=1 style='display: block; background-color: red; color: #fff; margin-top: 5px; text-decoration: none; padding: 5px 0; text-align: center;'>Remove All</a>";
								}
							}
						}
						cats_elem += "</section>";
						cats_elem += "</li>";
					}
				}
				cats_elem += "<li>";
				cats_elem += "<a class='play-loader-infinite dotted-link' href='all_attendance_2.php'>View Sheet</a>";
				cats_elem += "<a class='play-loader-shorter dotted-link' href='all_attendance.php?open-book&sm=true'>Close Book</a>";
				cats_elem += "<a href='#' id='r-page' class='dotted-link r-page'>Remove Selected</a>";
				cats_elem += "</li>";
				cats_elem += "</ul>";
			//});
			}
		});
		cats_elem += "</li>";
		//cats_elem += "<br style='clear: both;' />";
		
		$("#all-attendance ul#categories").html(cats_elem);
		
		var path_desc = $("#all-attendance ul#categories").attr("title");
		$("#all-attendance li#cat-content li div#path-description").text(path_desc);
		$("#all-attendance #cat-content section:nth-child(2) ul#wrap-list").css( {width: "auto"} );
		att_categories_control();
		remove_att_pages();
		clear_backslider();
		
		var main_height = $("#all-attendance #cat-main").height();
		var sub_height = $("#all-attendance #cat-sub").height();
		var content_height = $("#all-attendance #cat-content").height();
		var total_height = main_height+sub_height+content_height+window.page_height;
		if(window.page_height == 0){
			$("ul#categories").css("height", 0);
		}
		$("ul#categories").stop().animate( {'height': total_height}, "slow" );
	}
	
	if(result[1] == "upd_page"){
		window.note_mode = "view";
		window.view_state = true;
		//console.log(result[0]);
	
		window.type_name[1] = result[0][0].other_info[0];
		window.type_id[1] = result[0][0].other_info[1];
		window.sel_label[4] = window.type_id[1];
		$("ul#funcs-2 li#reg-date").html(result[0][0].other_info[2]);
		
		if(window.new_page && result[0][1].att_ids.length == 0){
			window.sel_label[4] = 0;
			$("ul#funcs-2 li#reg-date").html("");
		}
		
		window.attendees_ids.length = 0;
		for(var i=0; i<result[0][1].att_ids.length; i++){
			window.attendees_ids[i] = result[0][1].att_ids[i];
		}
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
		// GET absentees_ids OPTION 1.	Option 2 is above
		// window.list_return_mode must be set to false
		window.absentees_ids.length = 0;
		for(var i=0; i<result[0][2].abs_ids.length; i++){
			window.absentees_ids[i] = result[0][2].abs_ids[i];
		}
		// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
		//console.log("Att Num: "+result[0][0].other_info[4][0]+", Abs Num: "+result[0][0].other_info[4][1]);
		window.attendees_num = result[0][0].other_info[4][0];
		window.absentees_num = result[0][0].other_info[4][1];
		window.list_return_mode = false;
		//att_get_downloadedMems_data();
		att_call_storedData();
		
		var notes_arr = [window.note_mode, window.type_name[1], window.type_id[1], "", true];
		//if(show_note){
		if(result[0][1].att_ids.length >= 1){
			display_note(notes_arr);
		}
			
		window.note_mode = "update"; // Switch immediately after view to update
		
		//console.log(window.type_name+", "+window.type_id+", "+result[0][0].other_info[2]);
	}
	
	/*if(result[1] == "vw_page"){
		// Append the Selected-Tab or Table
		//result[0][0].other_info.push(window.sub_menu);
		
		//var att_and_abs_ids = [];
		//att_and_abs_ids[0] = result[0][0].other_info; // Holds complementary infos
		//att_and_abs_ids[1] = result[0][1].att_ids;
		//att_and_abs_ids[2] = result[0][2].abs_ids;
		
		window.view_data_set[0][0] = [];
		window.view_data_set[0][1] = result[0][1].att_ids;
		window.view_data_set[1][0] = [];
		window.view_data_set[1][1] = result[0][2].abs_ids;
		
		var props = {other_info:"other_info", att_ids:"att_ids", abs_ids:"abs_ids"};
		var thisList = [], n = 0;
		for (var key in props){
			if(result[0][n].hasOwnProperty(key)){
				var obj = result[0][n][key];
				thisList[n] = obj;
				n += 1;
			}
		}
		
		sendAtt_request(thisList, "list_members");
	}*/
	
	if(result[1] == "remove"){
		//console.log(result[0]);
	}
	
	if(result[1] == "list_mems"){
		//console.log(result[0]);
		var url_typeID = window.type_id[0];
		$("input.view-state:checked").closest('label.radioLarge-2').addClass("sel-label-2");
		$("#list-bind").empty(); // Don't allow Bind-Search on view-state
		$("li#reg-date").html(result[0][0].other_info[2]);
		
		window.note_mode = "view";
		window.view_state = false;
		
		// Member data only
		window.view_data_set[0][0] = result[0][1].all_recs[0]; // Attendees
		window.view_data_set[1][0] = result[0][1].all_recs[1]; // Absentees
		var data_set_index = window.view_data_set[2];
		window.att_store_data = window.view_data_set[data_set_index][0]; // Show default 'attendees'
		
		// Member IDs only
		var id_set_att = result[0][2].id_set[0];
		window.view_data_set[0][1] = result[0][2].id_set[0]; // Attendees
		window.view_data_set[1][1] = result[0][2].id_set[1]; // Absentees
		window.sms_sel_data = [window.view_data_set[0][0], window.view_data_set[1][0], window.view_data_set[0][1], [0, "To Attendance: Presentees"]];
		
		// Personal infos about each member
		//result[0][3].info_set[0]; // Attendees
		//result[0][3].info_set[1]; // Absentees
		
		window.attendees_num = result[0][0].other_info[4];
		window.absentees_num = result[0][0].other_info[5];
		
		window.reg_caption[0] = result[0][0].other_info[2]; // Date
		window.reg_caption[1] = result[0][0].other_info[7]; // Group
		var caption_txt = "Attendance Register On "+window.reg_caption[0];
		caption_txt += " For "+window.reg_caption[1];
		caption_txt += ": PRESENTEES";
		window.reg_caption[2] = caption_txt;
		window.reg_caption[3] = result[0][0].other_info[8]; // Subject
		
		window.total_num = result[0][0].other_info[6];
		window.view_total_num = true;
		
		window.type_name[1] = result[0][0].other_info[0];
		window.type_id[1] = result[0][0].other_info[1];
		
		$('#att strong').text(window.attendees_num);
		$('#abs strong').text(window.absentees_num);
		
		page_info(1);
		
		//window.export_note = [true, window.type_name, window.type_id[1]];
		var notes_arr = [window.note_mode, window.type_name[1], window.type_id[1], "", false];
		display_note(notes_arr);
		
		//var arr = [window.att_store_data, "", ""];
		//att_getEvent_data(arr);
		att_call_storedData();
		
		//att_search_events(arr);
		
		// When the page is reloaded in the view & tabs were switched
		var grp_id = parseInt(window.sel_label[2]);
		if(parseInt(url_typeID) !== grp_id){
			var id_set = window.view_data_set[window.view_data_set[2]][1];
			var arr = [id_set, window.sel_label[2], window.sub_menu];
			sendAtt_request(arr, "mems_in_grp");
		}
	}
	
	if(result[1] == "backsliding"){
		//console.log(result[0][1].all_recs);
		
		$("#list-bind").empty(); // Don't allow Bind-Search on view-state
		
		window.attendees_num = result[0][0].other_info[4][0];
		window.absentees_num = result[0][0].other_info[4][1];
		$('#abs strong').text(window.absentees_num);
		$("li#reg-date").html(result[0][0].other_info[2]);
		// 1'link text', 2'href request in array' 3'manually constructed attributes in array'
		window.special_link = [true, "remove", ["bs=2"], ["class='clear-backslider'", "alt='one'"]];
		
		window.view_state = false;
		window.view_total_num = false;
		window.view_data_set[0][0] = result[0][1].all_recs[0];
		window.view_data_set[1][0] = [];
		window.view_data_set[0][1] = result[0][1].all_recs[1];
		window.view_data_set[1][1] = [];
		window.sms_sel_data = [window.view_data_set[0][0], window.view_data_set[1][0], window.view_data_set[0][1], [2, "To Attendance: Backsliding Members"]];
		var data_set_index = window.view_data_set[2];
		window.att_store_data = window.view_data_set[data_set_index][0];
		
		page_info(0);
		
		var arr = [window.att_store_data, "", ""];
		att_getEvent_data_2(arr);
		
		att_search_events(arr);
		clear_backslider();
	}
		
	/*if(result[1] == ""){
		window.sel_label[4] = 0;
		$("ul#funcs-2 li#reg-date").html("");
	}*/
		
	if(result[1] == "mems_in_grp"){
		//console.log(result[0]);
		
		//$("li#list-number strong").text(result[0][1]);
		window.view_total_num = true;
		var notes_arr = [window.note_mode, window.type_name[1], window.type_id[1], "", false];
		display_note(notes_arr);
		
		window.sms_sel_data[2] = result[0][1];
		
		page_info(1);
		
		window.att_store_data = result[0][0];
		var arr = [window.att_store_data, "", ""];
		att_getEvent_data_2(arr);
		
		att_search_events(arr);
	}
		
	if(result[1] == "grp_req"){
		//console.log(result[0][2]);
		window.sub_menu = result[0][2];
		att_get_downloadedMems_data();
	}
}

function page_info(mode){
	var label = (window.sel_label[1] == "all") ? "The Entire Congregation" : window.sel_label[1];
	var group = (window.sel_label[1] == "all") ? "" : " -> "+window.sel_label[3];
	var info_num = window.sms_sel_data[2].length;
	var info_mess = "";
	if(info_num == 0){
		info_mess += "None";
	}else{
		var suffix = (info_num == 1) ? "" : "s";
		info_mess += info_num+" Member"+suffix;
	}
	info_mess += " in <strong style='font-size: 1.1em; border: 1px solid #33cc33; color: #33cc33; padding: 5px;'>"+label+group+"</strong>";
	if(mode == 0){
		var suffix = (info_num > 1) ? "are" : "is";
	}else{
		var suffix = (info_num == 1) ? "was" : "were";
	}
	info_mess += " "+suffix;
	if(mode == 0){
		info_mess += " BACKSLIDING";
	}else{
		info_mess += (window.view_data_set[2] == 0) ? " PRESENT" : " ABSENT";
	}
	
	$("li#page-info").html(info_mess);
}

function att_categories_control(){
	var categories = {att_cat_y:"att_cat_y", att_cat_m_all:"att_cat_m_all", att_cat_m_one:"att_cat_m_one"};
	if(make_cookie(categories, "check")){
		var att_cat_y = make_cookie(categories.att_cat_y, "get");
		var att_cat_m_all = make_cookie(categories.att_cat_m_all, "get");
		var att_cat_m_one = make_cookie(categories.att_cat_m_one, "get");
		var yrs_len = $("#all-attendance li#cat-main li a").length;
		if(att_cat_y > yrs_len){
			att_cat_y = yrs_len;
		}
	}else{
		make_cookie(categories, "remove");
		var categories = {att_cat_y:1, att_cat_m_all:1, att_cat_m_one:1};
		make_cookie(categories, "set");
		var categories = {att_cat_y:"att_cat_y", att_cat_m_all:"att_cat_m_all", att_cat_m_one:"att_cat_m_one"};
		var att_cat_y = make_cookie(categories.att_cat_y, "get");
		var att_cat_m_all = make_cookie(categories.att_cat_m_all, "get");
		var att_cat_m_one = make_cookie(categories.att_cat_m_one, "get");
	}
		
	$("#all-attendance li#cat-main li a").removeClass("selected");
	$("#all-attendance li#cat-sub li a").removeClass("selected");
	$("#all-attendance li#cat-main li a:nth-child("+att_cat_y+")").addClass("selected");
	$("#all-attendance li#cat-sub ul:nth-child("+att_cat_y+")").find("a:nth-child("+att_cat_m_one+")").addClass("selected");
	
	$("#all-attendance li#cat-sub ul").css("display", "none");
	$("#all-attendance li#cat-content ul.each-att-mnth").css("display", "none");
	$("#all-attendance li#cat-content ul.each-att-mnth li a.r-page").css("display", "none");
	$("#all-attendance li#cat-sub ul:nth-child("+att_cat_y+")").css("display", "block");
	$("#all-attendance li#cat-content ul:nth-child("+att_cat_m_all+")").css("display", "block");
	
	var num_1 = $("#all-attendance li#cat-content ul:nth-child("+att_cat_m_all+") section.each-att-page").length;
	var index = $("#all-attendance li#cat-main li a.selected").attr("id");
	var num_2 = 0;
	$("#all-attendance li#cat-sub ul:nth-child("+index+")").each(function(){
		$(this).find("a").each(function(){
			var each_mnth = $(this).attr("id");
			num_2 += $("#all-attendance li#cat-content ul:nth-child("+each_mnth+") section.each-att-page").length;
		});
	});
	//var num_2 = $("#all-attendance li#cat-content section.each-att-page").length;
	var suffix=(num_2 == 1) ? "" : "s", text=" Of "+(num_2)+" Page"+suffix;
	$('#cat-content ul:nth-child('+att_cat_m_all+') li:first strong').text(num_1+text);
	$('#bottom-funcs a#r-page').css("border", "1px solid red");
	
	$("#all-attendance li#cat-main li a").click(function(){
		att_resetOn_tabSwitch();
		var main_index = $(this).attr("id");
		var cat_sub = $("#all-attendance li#cat-sub ul:nth-child("+main_index+")");
		
		var categories = {att_cat_y:"att_cat_y", att_cat_m_all:"att_cat_m_all", att_cat_m_one:"att_cat_m_one"};
		make_cookie(categories, "remove");
		var categories = {att_cat_y:main_index, att_cat_m_all:cat_sub.find("a:first").attr("id"), att_cat_m_one:1};
		make_cookie(categories, "set");
		
		$("#all-attendance li#cat-main li a").removeClass("selected");
		$("#all-attendance li#cat-sub li a").removeClass("selected");
		$(this).addClass("selected");
		cat_sub.find("a:first").addClass("selected");
		
		$("#all-attendance li#cat-sub ul").css("display", "none");
		$("#all-attendance li#cat-content ul.each-att-mnth").css("display", "none");
		cat_sub.css("display", "block");
		$("#all-attendance li#cat-content ul:nth-child("+cat_sub.find("a:first").attr("id")+")").css("display", "block");
		
		var num_1 = $("#all-attendance li#cat-content ul:nth-child("+cat_sub.find("a:first").attr("id")+") section.each-att-page").length;
		var num_2 = 0;
		$("#all-attendance li#cat-sub ul:nth-child("+main_index+")").each(function(){
			$(this).find("a").each(function(){
				var each_mnth = $(this).attr("id");
				num_2 += $("#all-attendance li#cat-content ul:nth-child("+each_mnth+") section.each-att-page").length;
			});
		});
		//var num_2 = $("#all-attendance li#cat-content section.each-att-page").length;
		var suffix = (num_2 == 1) ? "" : "s", text=" Of "+(num_2)+" Page"+suffix;
		$('#cat-content li:first strong').text(num_1+text);
		$('#cat-content ul:nth-child('+cat_sub.find("a:first").attr("id")+') li:first strong').text(num_1+text);
		
		var main_height = $("#all-attendance #cat-main").height();
		var sub_height = $("#all-attendance #cat-sub").height();
		var content_height = $("#all-attendance #cat-content").height();
		var total_height = main_height+sub_height+content_height;
		$("ul#categories").stop().animate( {'height': total_height}, "slow" );
		
		return false;
	});
	
	$("#all-attendance li#cat-sub li a").click(function(){
		att_resetOn_tabSwitch();
		var index = $(this).attr("id");
				
		var categories = {att_cat_y:"att_cat_y", att_cat_m_all:"att_cat_m_all", att_cat_m_one:"att_cat_m_one"};
		var att_cat_y = make_cookie(categories.att_cat_y, "get");
		make_cookie(categories, "remove");
		var categories = {att_cat_y:att_cat_y, att_cat_m_all:index, att_cat_m_one:$(this).index()+1};
		make_cookie(categories, "set");
		
		$("#all-attendance li#cat-sub li a").removeClass("selected");
		$(this).addClass("selected");
		$("#all-attendance li#cat-content ul.each-att-mnth").css("display", "none");
		$("#all-attendance li#cat-content ul:nth-child("+index+")").css("display", "block");
		
		var num_1 = $("#all-attendance li#cat-content ul:nth-child("+index+") section.each-att-page").length;
		var main_index = $("#all-attendance li#cat-main li a.selected").attr("id");
		var num_2 = 0;
		$("#all-attendance li#cat-sub ul:nth-child("+main_index+")").each(function(){
			$(this).find("a").each(function(){
				var each_mnth = $(this).attr("id");
				num_2 += $("#all-attendance li#cat-content ul:nth-child("+each_mnth+") section.each-att-page").length;
			});
		});
		//var num_2 = $("#all-attendance li#cat-content section.each-att-page").length;
		var suffix=(num_2 == 1) ? "" : "s", text=" Of "+(num_2)+" Page"+suffix;
		$('#cat-content ul:nth-child('+index+') li:first strong').text(num_1+text);
		
		var main_height = $("#all-attendance #cat-main").height();
		var sub_height = $("#all-attendance #cat-sub").height();
		var content_height = $("#all-attendance #cat-content").height();
		var total_height = main_height+sub_height+content_height;
		$("ul#categories").stop().animate( {'height': total_height}, "slow" );
		
		return false;
	});
	
	$('#cat-content section.each-att-page a.track').click(function(){
		//var table_id = $(".sel-tab").attr("grpid");
		/* var action = [];
		$(this).toggleClass("selected");
		if($(this).attr("state") == 0){
			action[0] = 1;
		}else{
			action[0] = 0;
		}
		action[1] = window.sel_label[2];
		action[2] = $(this).attr("id");
		action[3] = $(this).attr("bs"); // From the page or drop-down
		
		//console.log("Okay, we're here..");
		sendAtt_request(action, "track_abs"); */
		track_mem_att($(this));
		
		return false;
	});
	
	$("#all-attendance li#cat-content ul section:nth-child(2)").each(function(index){
		var reg_id = $(this).attr("id");
		for(var i=0; i<window.bs_expansion[0].length; i++){
			if(window.bs_expansion[0][i] == reg_id){
				$(this).closest("li").find("section.each-att-page").css("background-color", "rgba(232, 240, 186)");
				if(window.bs_expansion[1][i] == 0){
					window.page_height = $(this).height()+75;
					window.bs_expansion[2][i] = window.page_height;
					window.bs_expansion[3][i] = $(this).html();
					$(this).css("height", "0");
					$(this).stop().animate( {height: window.bs_expansion[2][i]}, 500, function(){
						//$('#all-attendance ul#categories').css("height", total_height);
					} );
					window.bs_expansion[1][i] = 1;
				}else{
					//$(this).css("height", window.bs_expansion[2][i]);
					$(this).html(window.bs_expansion[3][i]);
				}
			}
		}
	});
	
	
	$('li div.reg-page').click(function(){
		window.sel_label[4] = $(this).attr("id");
		var over_all_height = $("ul#categories").height();
		
		if(val_exist(window.sel_label[4], window.bs_expansion[0])){
			$(this).closest("li").find("section.each-att-page").css("background-color", "transparent");
			$(this).closest("li").find("section:nth-child(2)").stop().animate( {height: 0}, 500, function(){
				$(this).closest("li").find("section:nth-child(2)").css("overflow", "hidden");
			} );
			var curr_height = 100;
			for(var i=0; i<window.bs_expansion[0].length; i++){
				if(window.sel_label[4] == window.bs_expansion[0][i]){
					curr_height = window.bs_expansion[2][i];
					window.bs_expansion[0].splice(i, 1);
					window.bs_expansion[1].splice(i, 1);
					window.bs_expansion[2].splice(i, 1);
					window.bs_expansion[3].splice(i, 1);
				}
			}
			var total_height = over_all_height - curr_height;
			$("ul#categories").stop().animate( {'height': total_height}, "slow" );
		}else{
			window.bs_expansion[0][window.bs_expansion[0].length] = window.sel_label[4];
			window.bs_expansion[1][window.bs_expansion[1].length] = 0;
			window.bs_expansion[2][window.bs_expansion[2].length] = 100;
			var arr = [window.sub_menu, window.sel_label[4]];
			if($(this).attr("tracked") == 1){ // Only when absented members were found
				sendAtt_request(arr, "list_cats");
			}else{
				$(this).closest("li").find("section:last").stop().animate( {height: 100}, 500, function(){} );
				var total_height = over_all_height+100;
				$("ul#categories").stop().animate( {'height': total_height}, "slow" );
			}
		}
		
		return false;
	});
}

function remove_att_pages(){
	$('#all-attendance a.r-page').click(function(){
		if(confirm("Are you sure? This will permanently remove without a trace!")){
			message_div(0);
			var arr = [window.recycle_binPages, window.sub_menu];
			sendAtt_request(arr, "remove_page");
			window.recycle_binPages.length = 0;
			$('#bottom-funcs a#r-page').css("display", "none");
		}else{
			window.recycle_binPages.length = 0;
			$('#bottom-funcs a#r-page').css("display", "none");
		}
		
		var arr = [window.sub_menu, 0];
		sendAtt_request(arr, "list_cats");
		
		
		return false;
	});
				
	$('label.r-page input').change(function(){
		if($(this).prop("checked")){
			var length = window.recycle_binPages.length;
			window.recycle_binPages[length] = $(this).val();
		}else{
			for(var i=0; i<window.recycle_binPages.length; i++){
				if($(this).val() == window.recycle_binPages[i]){
					window.recycle_binPages.splice(i, 1);
				}
			}
		}
	
		var categories = {att_cat_y:"att_cat_y", att_cat_m_all:"att_cat_m_all", att_cat_m_one:"att_cat_m_one"};
		var att_cat_y = make_cookie(categories.att_cat_y, "get");
		var att_cat_m_all = make_cookie(categories.att_cat_m_all, "get");
		var att_cat_m_one = make_cookie(categories.att_cat_m_one, "get");
		if(window.recycle_binPages.length != 0){
			
			if($("#all-attendance div#bottom-funcs").attr("uid") == 1 || $("#all-attendance div#bottom-funcs").attr("su") == 1){
				$("#all-attendance li#cat-content ul:nth-child("+att_cat_m_all+").each-att-mnth li a.r-page").css("display", "inline-block");
			}
		}else{
			$("#all-attendance li#cat-content ul:nth-child("+att_cat_m_all+").each-att-mnth li a.r-page").css("display", "none");
		}
	});
}

function clear_backslider(){
	$('a.clear-backslider').click(function(){
		var action = [];
		
		if($(this).attr("alt") == "one"){
			action[0] = [$(this).attr("id")];
		}else{
			action[0] = window.absentees_ids;
		}
		action[1] = [window.sub_menu, window.sel_label[4]];
		action[2] = true; // Turn Off
		action[3] = $(this).attr("bs"); // From the page or drop-down
		
		sendAtt_request(action, "clear_tracked");
		if($(this).attr("bs") == 1){
			// Backsliders in the list page
			var reg_id = $(this).closest("section").attr("id");
			for(var i=0; i<window.bs_expansion[0].length; i++){
				if(window.bs_expansion[0][i] == reg_id){
					window.bs_expansion[1][i] = 0;
					window.bs_expansion[3][i] = "";
				}
			}
			var arr = [window.sub_menu, window.sel_label[4]];
			sendAtt_request(arr, "list_cats");
		}
		return false;
	});
}
	
function att_selected_data(id_set, index){
	var this_data = [];
	
	for(var i=0; i<id_set.length; i++){
		for(var j=0; j<window.sms_sel_data[index].length; j++){
			if(id_set[i] == window.sms_sel_data[index][j].id){
				this_data[i] = window.sms_sel_data[index][j];
			}
		}
	}
	return this_data;
	
}

function track_mem_att(elem){
	var action = [];
	elem.toggleClass("selected");
	if(elem.is(".selected")){
		action[0] = 1;
		elem.attr("state", 1);
	}else{
		action[0] = 0;
		elem.attr("state", 0);
	}
	action[1] = window.sel_label[2];
	
	action[2] = (elem.attr("bs") == 1) ? elem.attr("id") : window.sel_label[4];
	action[3] = elem.attr("bs"); // From the page or drop-down
	
		console.log(action);
	if(elem.attr("bs") == 1){
		sendAtt_request(action, "track_abs");
	}
	if(elem.attr("bs") == 2 && window.attendees_num >= 1){
		sendAtt_request(action, "track_abs");
	}
}