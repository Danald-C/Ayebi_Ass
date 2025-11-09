// JavaScript Document


var mems_main_menu;
var mems_sub_menu;
// Label: ID, Name, Group ID, Name, Page Request: ID, Name eg. view/backsliding
var mems_sel_label = [0, "", 0, "", 0, ""];

var mems_total_num;
var page_name = "";
var mems_selection = [];
var mems_selected = [];
// This regulates ids fed to selection on first screen
var list_return_mode = true;
var view_state = true;
//var export_list_set_2 = [];
var high_profile = [];

var mems_store_data = [];
var grp_prompt = false;

//var page_height = 0;
var page_height_mems = [0, 0];

$(document).ready(function(){
	var default_select = $("#all-members .sel-tab");
	var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	//window.mems_main_menu = $("input.memList_mode:checked").attr("lblid");
	//window.mems_sub_menu = default_select.attr("id");
	var tab_data = navOn_pageLoad();
	window.mems_main_menu = tab_data[0];
	window.mems_sub_menu = tab_data[1];
	window.mems_sel_label = tab_data[2];
	$.ajaxSetup({cache: false}); // Clear cache for immediate loading of data
	
	window.page_name = window.location.pathname.split("/").slice(-1)[0];
	//if(window.page_name == "all_members.php"){
	if(curr_page("all_members")){
		/* var this_label = $("#list-mode-menu input[type=radio]:checked");
		window.mems_sel_label[0] = this_label.attr("lblid");
		window.mems_sel_label[1] = this_label.attr("lblname");
		window.mems_sel_label[2] = default_select.attr("grpid");
		window.mems_sel_label[3] = default_select.attr("grpname");
		if(window.mems_sel_label[1] == "all"){
			window.mems_sel_label[3] = default_select.attr("lblname");
		}
		
		mems_menu_currState(); */
		mems_resetOn_tabSwitch();
		group_info(window.mems_sel_label[2], "all");
		mems_get_downloadedMems_data(window.mems_sub_menu);
	}
	
	$("#all-members .memList_mode").change(function(){
		var tab_data = navOn_pageLoad();
		window.mems_main_menu = tab_data[0];
		window.mems_sub_menu = tab_data[1];
		window.mems_sel_label = tab_data[2];
		
		//window.mems_sel_label[0] = $(this).attr("lblid");
		//window.mems_sel_label[1] = $(this).attr("lblname");
		
		if(window.grp_prompt && window.mems_sel_label[0] > 0){
			//alert(window.selected);
			$("#enter-grp").css("display", "inline-block");
			$("#all-members li.user-controls-2").css("display", "none");
		}else{
			$("#exit-grp").css("display", "none");
			mems_resetOn_tabSwitch();
		}
		
		//window.view_state = true;
		
		// Just the first btn has the 'on' val.
		if($(this).val() != "on"){
			// window.mems_main_menu here is also submenu
			//window.mems_main_menu = $("#"+$(this).val()+" a.sel-tab").attr("id");
			//list_type = $("#"+$(this).val()+" a:first").attr("id");
			//window.mems_main_menu = window.mems_sel_label[0];
			//window.mems_sub_menu = list_type;
			//window.grp_id = $("#"+$(this).val()+" a.sel-tab").attr("grpid");
			//window.mems_sel_label[2] = $("#"+$(this).val()+" a.sel-tab").attr("grpid");
			//window.mems_sel_label[3] = $("#"+$(this).val()+" a.sel-tab").attr("grpname");
			group_info(window.mems_sel_label[2], "all");
			//window.grp_prompt = true;
		}else{
			// The first/All selected menu
			//window.mems_main_menu = $(this).attr("id");
			//list_type = $(this).attr("id"); // list_type is table
			//window.mems_main_menu = window.mems_sel_label[0];
			//window.mems_sub_menu = list_type;
			//window.grp_id = $(this).attr("grpid");
			//window.mems_sel_label[2] = $(this).attr("grpid");
			// No group for all so use its lblname
			//window.mems_sel_label[3] = $(this).attr("lblname");
			window.grp_prompt = false;
		}
		
		/* var cookieData = {main_menu:"main_menu", mems_sub_menu:"mems_sub_menu"};
		make_cookie(cookieData, "remove");
		//window.main_menu = $(this).attr("lblid");
		var cookieData = {main_menu:window.main_menu, mems_sub_menu:window.mems_sub_menu};
		make_cookie(cookieData, "set"); */
		
		//if($("#all-members li#clear-tools-3 input").prop("checked")){
		if(!window.grp_prompt){
			mems_get_downloadedMems_data(window.mems_sub_menu); // Was place in the else
		}
	});
	
	$("#all-members .list_members").click(function(){
		var tab_data = navOn_pageLoad();
		window.mems_main_menu = tab_data[0];
		window.mems_sub_menu = tab_data[1];
		window.mems_sel_label = tab_data[2];
		
		//window.mems_sel_label[2] = $(this).attr("grpid");
		//window.mems_sel_label[3] = $(this).attr("grpname");
		if(window.grp_prompt && window.mems_sel_label[0] > 0){
			//alert(window.selected);
			$("#enter-grp").css("display", "inline-block");
			$("#all-members li.user-controls-2").css("display", "none");
		}else{
			mems_resetOn_tabSwitch();
		}
		//window.view_state = true;
		//window.mems_sub_menu = $(this).attr("id");
		//window.grp_id = $(this).attr("grpid");
		
		/* var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
		make_cookie(cookieData, "remove");
		var cookieData = {main_menu:window.main_menu, sub_menu:window.sub_menu};
		make_cookie(cookieData, "set"); */
		
		group_info(window.mems_sel_label[2], "all");
		//if($("#all-members li#clear-tools-3 input").prop("checked")){
		if(!window.grp_prompt){
			mems_get_downloadedMems_data(window.mems_sub_menu); // Was in the else
		}
	});
	
	
	
	
	$(".mem-controls-2 li#tick-mode input").change(function(){
		if($(this).prop("checked")){
			window.view_state = false;
			$("ul.mem-controls-2:nth-child(4) #clear-tools-2").css("display", "inline-block");
			//$("#export-excel").css("display", "none");
			//$("#save-all-profile").css("display", "none");
		}else{
			window.view_state = true;
			mems_resetOn_tabSwitch();
			$("ul.mem-controls-2:nth-child(4) #clear-tools-2").css("display", "none");
			$("#all-members li#clear-tools-3").css("display", "none");
			//$("#export-excel").css("display", "block");
			//$("#save-all-profile").css("display", "block");
		}
		window.mems_selected.length = 0;
		$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
		mems_get_downloadedMems_data(window.mems_sub_menu);
	});
	
	
	
	
	$("#all-members ul.extra-mem-controls li:nth-child(2) a").click(function(){
		$(".myModal-2").css("display", "block");
		$("div.myModal-2 div.modal-content-2").empty();
		
		var sel_data = mems_selected_data(), subject=["members", "To Permanent Members"];
		var uid = $(this).closest("li").attr("uid");
		sms_manager(["members", 0], "get_default", [sel_data, subject, 1, uid]);
		//console.log(default_sms);
		return false;
	});
	
	
	
	
	//	&&&&	SEARCH CONTROLS		&&&&&&&
	$("#all-members li#list-bind #bind-filter").change(function(){
		$("#list-clear a").css("display", "none");
		if($(this).prop("checked")){
			$("li#list-bind a").css("display", "inline-block");
		}else{
			$("li#list-bind a").css("display", "none");
			$("#list-search").val("");
			$("#age-from").val("");
			$("#age-to").val("");
			$("#list-id #id").val("");
			
			mems_get_downloadedMems_data(window.mems_sub_menu);
		}
	});
	
	$("#all-members li#list-bind a").click(function(){
		//console.log(all_searchVals());
		mems_bind_search(all_searchVals(), false);
		return false;
	});
			
	//$("#all-members #list-clear a").click(function(){
	$("#list-clear a").click(function(){
		$("#list-search").val("");
		$("#age-from, #age-to").val("");
		$("#list-id #id").val("");
		
		mems_get_downloadedMems_data(window.mems_sub_menu);
		$(this).css("display", "none");
		
		return false;
	});
	//		&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
	
	
	
	
	$("li.user-controls-2 a").click(function(){
		var filter_selected = [];
		if(window.high_profile.length > 0){
			for(var i=0; i<window.mems_selected.length; i++){
				if(!val_exist(window.mems_selected[i], window.high_profile)){
					filter_selected[filter_selected.length] = window.mems_selected[i];
				}
			}
		}else{
			for(var i=0; i<window.mems_selected.length; i++){
				filter_selected[filter_selected.length] = window.mems_selected[i];
			}
		}
		if($(this).attr("id") == "turn-off-mems"){
			if(confirm("Are you sure? This account will turn off, but can later be restored!")){
				message_div(0);
				if(filter_selected.length > 0){
					mems_controls(filter_selected, "turn_off");
				}else{
					mems_resetOn_tabSwitch();
					mems_get_downloadedMems_data(window.mems_sub_menu);
				}
			}else{
				mems_resetOn_tabSwitch();
				mems_get_downloadedMems_data(window.mems_sub_menu);
			}
		}
		if($(this).attr("id") == "remove-mems"){
			if(confirm("Are you sure? This will permanently remove without a trace!")){
				message_div(0);
				if(filter_selected.length > 0){
					mems_controls(filter_selected, "remove");
				}else{
					mems_resetOn_tabSwitch();
					mems_get_downloadedMems_data(window.mems_sub_menu);
				}
			}else{
				mems_resetOn_tabSwitch();
				mems_get_downloadedMems_data(window.mems_sub_menu);
			}
		}
		
		return false;
	});
	
	// Check or Uncheck All
	$("#all-members li#clear-tools-2 input").change(function(){
		$("#show_members li input").prop("checked", this.checked);
		var labels_len = $("#list-mode-menu input[type=radio]").length;
		var add_to_grp = (labels_len > 1) ? true : false;
		if($(this).prop("checked")){
			if(add_to_grp && window.mems_sel_label[0] == 0){
			//if(add_to_grp){
				$("#all-members li#clear-tools-3").css("display", "inline-block");
			}
			if(window.mems_sel_label[0] > 0){
				$("#all-members #exit-grp").css("display", "inline-block");
			}
			window.mems_selected.length = 0; // Clear all first
			for(var i=0; i<window.mems_selection.length; i++){
				window.mems_selected[window.mems_selected.length] = window.mems_selection[i];
			}
		}else{
			$("li.user-controls-2").css("display", "inline-block");
			//$("#all-members li#clear-tools-3 input").prop("checked", "");
			$("#all-members li#clear-tools-3 #grp-prompt").removeClass("selected");
			$("#all-members li#clear-tools-3").css("display", "none");
			$("#all-members #exit-grp").css("display", "none");
			window.mems_selected.length = 0;
			//window.mems_store_data.length = 0;
		}
		
		if(window.mems_selected.length >= 1){
			//if($("#all-members li#clear-tools-3 input").prop("checked")){
			if(window.grp_prompt){
				$("li.user-controls-2").css("display", "none");
			}else{
				$("li.user-controls-2").css("display", "inline-block");
			//$("#all-members li#clear-tools-2 input").css("display", "inline-block");
			}
		}else{
			$("li.user-controls-2").css("display", "none");
			//$("#all-members li#clear-tools-2 input").css("display", "none");
		}
		
		$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
		mems_call_storedData();
		//$("#list-search").focus();
	});
	// On the button ready to move to a group
	$("#all-members li#clear-tools-3 a#grp-prompt").click(function(){
		//if(!$(this).prop("checked")){
		if(window.grp_prompt){
			window.grp_prompt = false;
			window.view_state = false;
			window.mems_selected.length = 0;
			$("#all-members li#clear-tools-3 #grp-prompt").removeClass("selected");
			$("#all-members li#clear-tools-2 input").prop("checked", "");
			$("#all-members li#clear-tools-3").css("display", "none");
			$("li.user-controls-2").css("display", "none");
			$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
			mems_get_downloadedMems_data(window.mems_sub_menu);
		}else{
			$("#all-members li#clear-tools-3 #grp-prompt").addClass("selected");
			window.grp_prompt = true;
		}
		return false;
	});
	$("#enter-grp").click(function(){
		window.view_state = false;
		$("#all-members li#clear-tools-2 input").prop("checked", "");
		$("#all-members li#clear-tools-3").css("display", "none");
		$("li.user-controls-2").css("display", "none");
		$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
		var arr = [window.mems_selected, window.mems_sel_label[2], 0];
		//console.log(arr);
		//console.log("Group ID: "+window.mems_sel_label[2]);
		mems_controls(arr, "mem_grp_status");
		window.mems_selected.length = 0;
		
		return false;
	});
	$("#exit-grp").click(function(){
		window.view_state = false;
		$("#all-members li#clear-tools-2 input").prop("checked", "");
		$("#all-members li#clear-tools-3").css("display", "none");
		$("li.user-controls-2").css("display", "none");
		$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
		var arr = [window.mems_selected, window.mems_sel_label[2], 1];
		mems_controls(arr, "mem_grp_status");
		window.mems_selected.length = 0;
		
		return false;
	});
	function select_list(){
		$("#show_members li input").change(function(){
			if($(this).prop("checked")){
				window.mems_selected[window.mems_selected.length] = $(this).val();
			}else{
				for(var i=0; i<window.mems_selected.length; i++){
					if($(this).val() == window.mems_selected[i]){
						window.mems_selected.splice(i, 1);
					}
				}
			}
			//$('#debug').text(window.attentees_ids+"	=> "+window.absentees_ids);
			var labels_len = $("#list-mode-menu input[type=radio]").length;
			var add_to_grp = (labels_len > 1) ? true : false;
			if(window.mems_selected.length >= 1){
				if(add_to_grp && window.mems_sel_label[0] == 0){
					$("#all-members li#clear-tools-3").css("display", "inline-block");
				}
				if(window.mems_sel_label[0] > 0){
					$("#all-members #exit-grp").css("display", "inline-block");
				}else{
					$("#all-members #exit-grp").css("display", "none");
				}
				//if($("#all-members li#clear-tools-3 input").prop("checked")){
				if(window.grp_prompt){
					$("li.user-controls-2").css("display", "none");
				}else{
					$("li.user-controls-2").css("display", "inline-block");
				}
			}else{
				//$("#all-members li#clear-tools-3 input").prop("checked", "");
				$("#all-members li#clear-tools-3 #grp-prompt").removeClass("selected");
				$("#all-members li#clear-tools-3").css("display", "none");
				$("#all-members #exit-grp").css("display", "none");
				$("li.user-controls-2").css("display", "none");
			}
			
			mems_check_uncheck_all();
			$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
			//$("#list-search").focus();
		});
	}
	
	// This is also getting list which can be accessed
	// anywhere else by calling it
	function mems_call_storedData(){
		// Search Type, Search Value, Search Mode, Get list returned
		var arr = [window.mems_store_data, "", ""];
		mems_getEvent_data(arr);
	}
	
	function mems_search_events(arr){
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
				mems_getEvent_data(arr);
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
				mems_getEvent_data(arr);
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
				mems_getEvent_data(arr);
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
				mems_getEvent_data(arr);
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
				mems_getEvent_data(arr);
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
				val	= $("#list-title").val();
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
				mems_getEvent_data(arr);
			}
		});
	}
	
	function mems_resetOn_tabSwitch(){
		// On Tab Switch reset
		window.view_state = true;
		window.grp_prompt = false;
		window.mems_selection.length = 0;
		window.mems_selected.length = 0;
		window.mems_store_data.length = 0;
		$("#all-members li#list-bind #bind-filter").prop('checked', '');
		$("#all-members li#clear-tools-2 input").prop('checked', '');
		$("#all-members #tick-mode input").prop('checked', '');
		//$("#all-members #show_members input").prop('checked', '');
		$("#all-members #show_members").empty();
		$("li#list-bind a").css("display", "none");
		//$("#all-members ul.mem-controls-2:nth-child(4)").css("display", "none");
		$("#all-members li#clear-tools-3").css("display", "none");
		$("#enter-grp").css("display", "none");
		//$("#all-members li#clear-tools-3 input").prop('checked', '');
		$("#all-members li#clear-tools-3 #grp-prompt").removeClass('selected');
		$("#all-members li.user-controls-2").css("display", "none");
		$("#all-members li#clear-tools-2").css("display", "none");
		//$("#all-members #list-search").focus();
		//$('div#show_members ul').hide();
		$("#list-search").val("");
		$("#age-from").val("");
		$("#age-to").val("");
		$("#list-id #id").val("");
	}
	
	function mems_check_uncheck_all(){
		var checkAll_box = $("#all-members li#clear-tools-2 input");
		
		// The check-all. When all members are checked
		if(window.mems_selected.length == window.mems_selection.length){
			if(!checkAll_box.prop("checked")){
				checkAll_box.prop('checked', 'checked');
			}
		}
		// The check-all. When not all members are checked
		if(window.mems_selected.length < window.mems_selection.length || window.mems_selected.length == 0){
			if(checkAll_box.prop("checked")){
				checkAll_box.prop("checked", "");
			}
		}
	}



	// direction is: true=database, false=.json
	// When false, param 2 'srch_list' must not be empty
	// or must be in search-mode
	function mems_bind_search(srch_list, direction){
		message_div(0);
		var postData = {tbl_name: window.mems_sub_menu, searchList: srch_list};
		var file_n = (direction) ? "9" : "15";
		var file = "async_request_"+file_n;
		$.ajax({
			url: "../core/ajax/"+file+".php",
			type: "POST",
			data: postData,
			dataType : "json",
			beforeSend: function() {
				//message_div(duration=false);
			},
			success: successFn_1,
			error: errorFn_1,
			
			// code to run regardless of success or failure
			complete: function( xhr, status ) {
				//console.log("The request is complete!");
			}
		});
		
		function successFn_1(result){
			message_div(-1);
			//console.log(result.data);
			window.mems_store_data = result.data;
			
			var arr = [result.data, "", ""];
			mems_getEvent_data(arr);
			
			mems_search_events(arr);
		}
		
		function errorFn_1(xhr, status, strErr){
			message_div(-1);
			//console.log("This error happened: "+strErr);
		}
	}
	
	function mems_controls(action, mode){
		message_div(0);
		var postData = {action: action, mode: mode};
		$.ajax({
			url: "../core/ajax/async_request_5.php",
			type: "POST",
			data: postData,
			dataType : "json",
			beforeSend: function() {
				//message_div(duration=false);
			},
			success: successFn_2,
			error: errorFn_2,
			
			// code to run regardless of success or failure
			complete: function( xhr, status ) {
				//console.log("The request is complete!");
			}
		});
		
		function successFn_2(result){
			message_div(-1);
			//console.log(result);
			
			if(result){ // Returns Boolean
				mems_resetOn_tabSwitch();
				$('div#show_members').empty();
				mems_get_downloadedMems_data(window.mems_sub_menu);
			}
		}
		
		function errorFn_2(xhr, status, strErr){
			message_div(-1);
			console.log("This error happened: "+strErr);
		}
	}
	
	function mems_get_downloadedMems_data(file){
		var path = "../logs/mems_list/", full_path = path+file+".json";
		$.getJSON(full_path, function(data, status){
			//message_div(1);
			window.mems_store_data = data;
			
			var arr = [data, "", ""];
			mems_getEvent_data(arr);
			
			mems_search_events(arr);
		});
	}
	
	
	function mems_getEvent_data(arr){
		//window.export_list_set_2.length = 0;
		if(window.view_state){
			window.mems_selected.length = 0;
		}
		window.mems_selection.length = 0;
		(window.view_state) ? mems_show_list_1(arr) : mems_show_list_2(arr);
		//$('div#show_members').stop().animate( {'height': window.page_height+"px"}, "slow" );
		$('ul#wrap-list').css("height", window.page_height_mems[0]+"px");
		$('ul#wrap-list').stop().animate( {'height': window.page_height_mems[1]}, 500, function(){
			$('div#show_members').css("height", window.page_height_mems[1]+"px");
			window.page_height_mems[0] = window.page_height_mems[1];
		} );
	}
	
	function mems_show_list_1(arr){
		var structure = "<ul id=\"wrap-list\">"; //  style='height: 50px;'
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
			ul_list += "<a class='play-loader-shorter' href='all_members.php?request_disp&on_id="+id+"'>";
				ul_list += val.name_2;
				ul_list += count_down_in_month_guide(birthday);
			ul_list += "</a>";
			ul_list += "</div></li>";
			
			if(arr[1] == "name"){
				var myExp = new RegExp(arr[2], "i");
	
				var firstN = val.fn.search(myExp);
				var otherN = val.on.search(myExp);
				var lastN = val.ln.search(myExp);
				var fullN = val.name_2.search(myExp);
				if(firstN >= 0 || otherN >= 0 || lastN >= 0){
					structure += ul_list;
					//window.export_list_set_2[window.export_list_set_2.length] = id;
					window.mems_selected[window.mems_selected.length] = id;
				}else if(fullN >= 0){
					structure += ul_list;
					//window.export_list_set_2[window.export_list_set_2.length] = id;
					window.mems_selected[window.mems_selected.length] = id;
				}
			}else if(arr[1] == ""){
				structure += ul_list;
				//window.export_list_set_2[window.export_list_set_2.length] = id;
				window.mems_selected[window.mems_selected.length] = id;
			}else{
				if(arr[1] == "id"){
					//structure += (id == arr[2]) ? ul_list : "";
					if(id == arr[2]){
						structure += ul_list;
						//window.export_list_set_2[window.export_list_set_2.length] = id;
						window.mems_selected[window.mems_selected.length] = id;
					}
				}
				if(arr[1] == "age"){
					if(age >= arr[2][0] && age <= arr[2][1]){
						structure += ul_list;
						//window.export_list_set_2[window.export_list_set_2.length] = id;
						window.mems_selected[window.mems_selected.length] = id;
					}
				}
				if(arr[1] == "yJoined"){
					structure += (YJ == arr[2]) ? ul_list : "";
					//window.export_list_set_2[window.export_list_set_2.length] = id;
					window.mems_selected[window.mems_selected.length] = id;
				}
				if(arr[1] == "title"){
					//structure += (val_exist(arr[2], title)) ? ul_list : "";
					if(val_exist(arr[2], title)){
						structure += ul_list;
						//window.export_list_set_2[window.export_list_set_2.length] = id;
						window.mems_selected[window.mems_selected.length] = id;
					}
				}
				if(arr[1] == "gender"){
					//structure += (gender == arr[2]) ? ul_list : "";
					if(gender == arr[2]){
						structure += ul_list;
						//window.export_list_set_2[window.export_list_set_2.length] = id;
						window.mems_selected[window.mems_selected.length] = id;
					}
				}
				if(arr[1] == "none"){
					structure += ul_list;
					//window.export_list_set_2[window.export_list_set_2.length] = id;
					window.mems_selected[window.mems_selected.length] = id;
				}
			}
			window.mems_selection[window.mems_selection.length] = id;
		});
		structure += "<br style=\"clear: both;\" />";
		structure += "</ul>";
		
		$('div#show_members').html(structure);
		
		//window.mems_total_num = $('ul#wrap-list li').length;
		window.mems_total_num = window.mems_selection.length;
		if(window.page_name == "all_members.php"){
			$("li#list-number strong").text(window.mems_total_num);
		}
		$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
		
		$("#export-excel").click(function(){
			var caption = (window.mems_sel_label[1] == "all") ? "The Entire Church" : window.mems_sel_label[1]+": "+window.mems_sel_label[3];
			//var this_content = [window.export_list_set_2, 1, caption];
			var this_content = [window.mems_selected, 1, caption];
			savePrint_content(this_content, "list_mems");
			return false;
		});
		$("#save-all-profile").click(function(){
			savePrint_content(window.mems_selected, "all_mem_data");
			return false;
		});
		//window.page_height = $('ul#wrap-list').height() + 40;
		window.page_height_mems[1] = $('ul#wrap-list').height() + 40;
	}
	function mems_show_list_2(arr){
		var admin_id = $("div#show_members").attr("aid");
		var user_id = $("div#show_members").attr("uid");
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
			var su = val.su;
			var admin = val.admin;
			
			var ul_list = "";
			ul_list += "<li style='background-image: url("+img+");'><div class='profile'>";
				ul_list += "<label class='checkboxLarge'><input type='checkbox' value='"+id+"' ";
				// Check whether id coming has already been selected into array
				// Retain those selected already
				if(Array.isArray(window.mems_selected)){
					for(var i=0; i<window.mems_selected.length; i++){
						if(val.id == window.mems_selected[i]){
							ul_list += "checked";
						}
					}
				}
				ul_list += ">"+val.name_2;
				ul_list += "<span class='pos_norm'></span>";
				ul_list += count_down_in_month_guide(birthday);
				ul_list += "</label>";
			ul_list += "</div></li>";
			
			/*var valid_access = [];
			valid_access[0] = (arr[1] == "name" && user_id != id && admin != 1 || arr[1] == "name" && user_id == 1) ? true : false;
			valid_access[1] = (arr[1] == "id" && user_id != id && admin != 1 || arr[1] == "id" && user_id == 1) ? true : false;
			valid_access[2] = (arr[1] == "age" && user_id != id && admin != 1 || arr[1] == "age" && user_id == 1) ? true : false;
			valid_access[3] = (arr[1] == "yJoined" && user_id != id && admin != 1 || arr[1] == "yJoined" && user_id == 1) ? true : false;
			valid_access[4] = (arr[1] == "title" && user_id != id && admin != 1 || arr[1] == "title" && user_id == 1) ? true : false;
			valid_access[5] = (arr[1] == "gender" && user_id != id && admin != 1 || arr[1] == "gender" && user_id == 1) ? true : false;
			valid_access[6] = (arr[1] == "none" && user_id != id && admin != 1 || arr[1] == "none" && user_id == 1) ? true : false;
			valid_access[7] = (arr[1] == "" && user_id != id && admin != 1 || arr[1] == "" && user_id == 1) ? true : false;*/
			
			var incoming_state = false;
			if(arr[1] == "name" && user_id != id && admin != 1 || arr[1] == "name" && user_id == 1){
				incoming_state = true;
			}else if(arr[1] == "id" && user_id != id && admin != 1 || arr[1] == "id" && user_id == 1){
				incoming_state = true;
			}else if(arr[1] == "age" && user_id != id && admin != 1 || arr[1] == "age" && user_id == 1){
				incoming_state = true;
			}else if(arr[1] == "yJoined" && user_id != id && admin != 1 || arr[1] == "yJoined" && user_id == 1){
				incoming_state = true;
			}else if(arr[1] == "title" && user_id != id && admin != 1 || arr[1] == "title" && user_id == 1){
				incoming_state = true;
			}else if(arr[1] == "gender" && user_id != id && admin != 1 || arr[1] == "gender" && user_id == 1){
				incoming_state = true;
			}else if(arr[1] == "none" && user_id != id && admin != 1 || arr[1] == "none" && user_id == 1){
				incoming_state = true;
			}else if(arr[1] == "" && user_id != id && admin != 1 || arr[1] == "" && user_id == 1){
				incoming_state = true;
			}
			
			if(!incoming_state){
				window.high_profile[window.high_profile.length] = id;
			}
				//console.log(window.valid_access);
			
			//if(valid_access[0]){
			//if(window.valid_access[0][0]){
			if(arr[1] == "name"){
				var myExp = new RegExp(arr[2], "i");
	
				var firstN = val.fn.search(myExp);
				var otherN = val.on.search(myExp);
				var lastN = val.ln.search(myExp);
				var fullN = val.name_2.search(myExp);
				if(firstN >= 0 || otherN >= 0 || lastN >= 0){
					structure += ul_list;
					//window.mems_selected[window.mems_selected.length] = id;
				}else if(fullN >= 0){
					structure += ul_list;
					//window.mems_selected[window.mems_selected.length] = id;
				}
			}else{
				/*if(valid_access[1]){
					structure += (id == arr[2]) ? ul_list : "";
				}else if(valid_access[2]){
					if(age >= arr[2][0] && age <= arr[2][1]){
						structure += ul_list;
					}
				}else if(valid_access[3]){
					structure += (YJ == arr[2]) ? ul_list : "";
				}else if(valid_access[4]){
					structure += (val_exist(arr[2], title)) ? ul_list : "";
				}else if(valid_access[5]){
					structure += (gender == arr[2]) ? ul_list : "";
				}else if(valid_access[6]){
					structure += ul_list;
				}else if(valid_access[7]){
					structure += ul_list;
					window.selection[window.selection.length] = id;
				}*/
				
				if(arr[1] == "none" || arr[1] == ""){
					structure += ul_list;
					//window.mems_selected[window.mems_selected.length] = id;
				}else{
					//structure += (arr[1] == "id" && id == arr[2]) ? ul_list : "";
					if(arr[1] == "id" && id == arr[2]){
						structure += ul_list;
						//window.mems_selected[window.mems_selected.length] = id;
					}
					if(arr[1] == "age"){
						if(age >= arr[2][0] && age <= arr[2][1]){
							structure += ul_list;
							//window.mems_selected[window.mems_selected.length] = id;
						}
					}
					structure += (arr[1] == "yJoined" && YJ == arr[2]) ? ul_list : "";
					structure += (arr[1] == "title" && val_exist(arr[2], title)) ? ul_list : "";
					structure += (arr[1] == "gender" && gender == arr[2]) ? ul_list : "";
					/*if(arr[1] == "yJoined" && YJ == arr[2]){
						structure += ul_list;
						//window.mems_selected[window.mems_selected.length] = id;
					}
					if(arr[1] == "title" && val_exist(arr[2], title)){
						structure += ul_list;
						//window.mems_selected[window.mems_selected.length] = id;
					}
					if(arr[1] == "gender" && gender == arr[2]){
						structure += ul_list;
						//window.mems_selected[window.mems_selected.length] = id;
					}*/
				}
				window.mems_selection[window.mems_selection.length] = id;
			}
		});
		structure += "<br style=\"clear: both;\" />";
		structure += "</ul>";
		
		$('div#show_members').html(structure);
		//window.mems_total_num = $('div#show_members li').length;
		window.mems_total_num = window.mems_selection.length;
		if(window.page_name == "all_members.php"){
			$("li#list-number strong").text(window.mems_total_num);
		}
		//$(".mem-controls-2 .list-number strong").text(window.mems_selected.length);
		
		//window.page_height = $('ul#wrap-list').height() + 40;
		window.page_height_mems[1] = $('ul#wrap-list').height() + 40;
		select_list();
	}
	
	function mems_selected_data(){
		var this_data = [];
		for(var i=0; i<window.mems_selected.length; i++){
			for(var j=0; j<window.mems_store_data.length; j++){
				if(window.mems_selected[i] == window.mems_store_data[j].id){
					this_data[i] = window.mems_store_data[j];
				}
			}
		}
		//console.log(this_data);
		return this_data;
	}
	
	// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	// &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
});