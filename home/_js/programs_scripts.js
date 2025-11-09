// JavaScript Document


var prog_view_type = "";
var prog_sets = []; // All program sets

// [Indexes: Prog Set, Sel Day, sel Prog, Sel Cell, Sel Occupant], 0/1 'new/change'
var index_levels = [[0, 0, 0, -1, 0], 0];
var e_a = []; // Existing Activities. Proportional Aciivities for all days

// Program: definition[activities_names[], activity_data[], general_data[sms_text[]]], Name
//var compose_prog = [[[],[], [[]]], ""];

// [Program[definition[activities_names[],activity_data[], general_data[sms_text[]]], "Program Name"], All_days[]]
var compose_prog = [[[[], [], [[]]], ""], []];

var day_gen_info = [];
//var selected = [];
var sel_occupants = [[], [], []];
// Constrain 0 Off/1 On, New/Existing 0 New/1 Existing Program
var prog_state = [0, 0];

var main_menu;
var sub_menu;
// Label: ID, Name, Group ID, Name, Page Request: ID, Name eg. view/backsliding
var sel_label = [0, "", 0, "", 0, ""];
var prog_store_data = [];

$(document).ready(function(){
	var def_prog = window.location.href.indexOf("define-prog");
	var prog = window.location.href.indexOf("prog");
	var day = window.location.href.indexOf("day");
	
	window.prog_view_type = url_getReq_value("prog-action");
	//var v_t = url_getReq_value("prog-action");
	
	var first_screen = true;
	if(def_prog !== -1){
		var cookieData = {prog_sel_day:"prog_sel_day"};
		if(make_cookie(cookieData, "check")){
			window.index_levels[0][1] = Number(make_cookie(cookieData.prog_sel_day, "get"));
			
			var tabs_len = $("article#programs div#prog-set div#universal-tabs a").length;
			var sel_tab = window.index_levels[0][1]+1;
			if(sel_tab > tabs_len){
				var cookieData = {prog_sel_day:0};
				make_cookie(cookieData, "set");
				window.index_levels[0][1] = 0;
				sel_tab = window.index_levels[0][1]+1;;
			//console.log("We fell here.."+sel_tab+" "+tabs_len);
			}
			//make_cookie(cookieData, "remove");
		}else{
			var sel_tab = 1;
		}
		
		//var sel_tab = 1;
		$("article#programs div#universal-tabs a").removeClass("selected");
		$("article#programs div#universal-tabs a:nth-child("+sel_tab+")").addClass("selected");
		var sel_data = $("article#programs ul#universal-data li.universal-data:nth-child("+sel_tab+")");
		sel_data.css("display", "block");
		
		$("article#programs div#prog-set li.universal-data div.prog-sections:nth-of-type(5) section ul a.ch-opts").hover(function(){
			$(this).closest("ul").css("background-color", "rgba(242, 255, 205, .4)");
		},
		function(){
			var close_par = $(this).closest("ul");
			var color = (close_par.index() == 1) ? "f2f2f2" : "fff";
			close_par.css("background-color", "#"+color);
		});
	
		window.index_levels[0][0] = Number($("article#programs div#prog-set").attr("pind"));
		
		var this_index = window.index_levels[0][1]+1;
		var sel_day_tab = "article#programs div#prog-set li.universal-data:nth-child("+this_index+") ";
		$(sel_day_tab+"div.prog-sections label:first").addClass("selected").find("input").prop("checked", "checked");
		
		$(sel_day_tab+"div#prog-sections-old ul").each(function(){
			var activity_len = 0;
			$(this).find("div").each(function(){
				activity_len += $(this).width()+22;
			});
			$(this).find("li:nth-child(2)").css("width", activity_len+"px");
		});
		
		programs_controls([window.index_levels[0], 0, 1], "prog_set");
		
		first_screen = false;
	}
	
	if(prog !== -1 && day !== -1 && window.prog_view_type == "data"){
	//if(prog !== -1 && day !== -1 && v_t == "data"){
		var default_select = $(".sel-tab");
		var this_label = $("#list-mode-menu input[type=radio]:checked");
		window.sel_label[0] = this_label.attr("lblid");
		window.sel_label[1] = this_label.attr("lblname");
		window.sel_label[2] = default_select.attr("grpid");
		window.sel_label[3] = default_select.attr("grpname");
		if(window.sel_label[1] == "all"){
			window.sel_label[3] = default_select.attr("lblname");
		}
		
		prog_menu_currState();
		prog_resetOn_tabSwitch();
		group_info(window.sel_label[2], "all");
		
		var index = $('article#programs ul#this-prog').attr("pset");
		var day = $('article#programs ul#this-prog').attr("day");
		var ind = $('article#programs ul#this-prog').attr("ind");
		window.index_levels[0][0] = index;
		window.index_levels[0][1] = day;
		window.index_levels[0][2] = ind;
		//programs_controls([window.index_levels[0], 1], "prog_set");
		// Middle element: 0=Only request data; 1=Program is active + req data
		programs_controls([window.index_levels[0], 0, 1], "prog_set");
		programs_controls([window.index_levels[0], 1, 1], "prog_set");
		//console.log(index+" "+day+" "+ind);
		
	
		$("article#programs  .memList_mode").change(function(){
			window.sel_label[0] = $(this).attr("lblid");
			window.sel_label[1] = $(this).attr("lblname");
			
			// Just the first btn has the 'on' val.
			if($(this).val() != "on"){
				// window.main_menu here is also submenu
				list_type = $("#"+$(this).val()+" a:first").attr("id");
				window.main_menu = window.sel_label[0];
				window.sub_menu = list_type;
				window.sel_label[2] = $("#"+$(this).val()+" a.sel-tab").attr("grpid");
				window.sel_label[3] = $("#"+$(this).val()+" a.sel-tab").attr("grpname");
				group_info(window.sel_label[2], "all");
			}else{
				// The first/All selected menu
				list_type = $(this).attr("id"); // list_type is table
				window.main_menu = window.sel_label[0];
				window.sub_menu = list_type;
				window.sel_label[2] = $(this).attr("grpid");
				// No group for all so use its lblname
				window.sel_label[3] = $(this).attr("lblname");
			}
		
			var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
			make_cookie(cookieData, "remove");
			var cookieData = {main_menu:window.main_menu, sub_menu:window.sub_menu};
			make_cookie(cookieData, "set");
			
			prog_get_downloadedMems_data(window.sub_menu);
		});
		
		$("article#programs .list_members").click(function(){
			window.sel_label[2] = $(this).attr("grpid");
			window.sel_label[3] = $(this).attr("grpname");
			
			window.sub_menu = $(this).attr("id");
			
			var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
			make_cookie(cookieData, "remove");
			var cookieData = {main_menu:window.main_menu, sub_menu:window.sub_menu};
			make_cookie(cookieData, "set");
			
			group_info(window.sel_label[2], "all");
			
			prog_get_downloadedMems_data(window.sub_menu);
		});
		
		//	&&&&	SEARCH CONTROLS		&&&&&&&
		$("article#programs li#list-bind #bind-filter").change(function(){
			$("#list-clear a").css("display", "none");
			if($(this).prop("checked")){
				$("li#list-bind a").css("display", "inline-block");
			}else{
				$("li#list-bind a").css("display", "none");
				$("#list-search").val("");
				$("#age-from").val("");
				$("#age-to").val("");
				$("#list-id #id").val("");
				
				prog_get_downloadedMems_data(window.sub_menu);
			}
		});
	
		$("article#programs li#list-bind a").click(function(){
			//console.log(all_searchVals());
			bind_search(all_searchVals(), false);
			return false;
		});
		
		first_screen = false;
	}
	
	if(prog !== -1 && day !== -1 && window.prog_view_type == "sms"){
	//if(prog !== -1 && day !== -1 && v_t == "sms"){
		var index = $('article#programs ul#this-prog').attr("pset");
		var day = $('article#programs ul#this-prog').attr("day");
		var ind = $('article#programs ul#this-prog').attr("ind");
		window.index_levels[0][0] = index;
		window.index_levels[0][1] = day;
		window.index_levels[0][2] = ind;
		
		window.prog_view_type = "";
		// Middle element: 0=Only request data; 1=Program is active + req data
		programs_controls([window.index_levels[0], 0, 1], "prog_set");
		window.prog_view_type = "sms";
		programs_controls([window.index_levels[0], 0, 0], "prog_set");
		
		first_screen = false;
	}
	
	if(first_screen){
		programs_controls([], "list_1");
	}
	
	$("article#programs div#first-screen-new input[type=button]").click(function(){
		var dates_state = 0;
		$("article#programs div#first-screen-new label input").each(function(){
			if($(this).val() == ""){
				$(this).addClass('invalid');
				dates_state += 1;
			}else{
				$(this).removeClass('invalid');
			}
		});
		
		var prog_subj = $("article#programs div#first-screen-new input#prog-subj");
		var from = $("article#programs div#first-screen-new label input#from");
		var to = $("article#programs div#first-screen-new label input#to");
		var constrain = $("article#programs div#first-screen-new div input");
		constrain_val = (constrain.prop("checked")) ? 1 : 0;
		if(dates_state == 0){
			if(to.val() >= from.val()){
				$("article#programs p#prog-caution").css("display", "none");
				//console.log(constraint_val);
				
				var arr = [[0, prog_subj.val(), constrain_val], [from.val(), to.val()], 0];
				programs_controls(arr, "new");
				
				prog_subj.val("");
				from.val("");
				to.val("");
				constrain.prop("checked", "");
			}else{
				$("article#programs div#first-screen-new label input").each(function(){
					$(this).addClass('invalid');
				});
				var caution = "Your Dates have a problem. Please check your Dates!";
				$("article#programs p#prog-caution").text(caution).css("display", "block");
			}
		}
	});
	
	$("article#programs div#prog-set div#universal-tabs a").click(function(){
		var cookieData = {prog_sel_day:$(this).attr("id")};
		var sel_tab = make_cookie(cookieData, "set");
		
		window.index_levels[0][1] = Number($(this).attr("id"));
		//console.log($(this).attr("id")+" "+$(this).index());
		
		var this_index = window.index_levels[0][1]+1;
		var sel_day_tab = "article#programs div#prog-set li.universal-data:nth-child("+this_index+") ";
		$(sel_day_tab+"div.prog-sections label").removeClass("selected");
		$(sel_day_tab+"div.prog-sections label:first").addClass("selected").find("input").prop("checked", "checked");
		
		$(sel_day_tab+"div#prog-sections-new").css("display", "none");
		$(sel_day_tab+"div#prog-sections-old").css("display", "block");
		
		var ovrall_th = $("article#programs div.all-prog-desc:first");
		var theme_name_1 = ovrall_th.find("span.theme-name");
		var theme_chan_1 = ovrall_th.find("span.theme-change");
		
		var theme_name_2 = $(sel_day_tab+"div#day-theme span.theme-name");
		var theme_chan_2 = $(sel_day_tab+"div#day-theme span.theme-change");
		theme_name_1.css("display", "inline-block");
		theme_chan_1.css("display", "none");
		theme_name_2.css("display", "inline-block");
		theme_chan_2.css("display", "none");
		$(sel_day_tab+"div#day-theme a").css("display", "inline-block");
	
		//reset_vars();
	});
	
	var days_link = "article#programs div#prog-set li.universal-data ";
	//$(sel_day_tab+"div.prog-sections:nth-child(4) input").change(function(){
	$(days_link+"div.prog-sections:nth-child(4) input").change(function(){
		$(this).closest("div.prog-sections").find("label").removeClass("selected");
		$(this).closest("label").addClass("selected");
		
		//console.log(window.compose_prog[1][window.index_levels[0][1]][0]);
		//window.e_a.length = 0;
		if($(this).val() == 1){
			window.prog_state[1] = 1; // Existing program
			$(days_link+"div#prog-sections-new").css("display", "none");
			$(days_link+"div#prog-sections-old").css("display", "block");
			$(days_link+"div.prog-sections div#prog-comp-show").empty();
			window.index_levels[1] = 0;
		}else{
			window.prog_state[1] = 0; // New program
			$(days_link+"div#prog-sections-old").css("display", "none");
			$(days_link+"div#prog-sections-new").css("display", "block");
			$(days_link+"div.prog-sections div#prog-comp-work input:nth-child(2)").focus();
			
			// If constrain is off
			if(window.prog_state[0] == 0){
				window.e_a.length = 0;
			}
			
			// REQUEST DATA FOR SELECTED PRGGRAM SET
			// Middle element: 0=Only request data; 1=Program is active + req data
			programs_controls([window.index_levels[0], 0, 0], "prog_set");
		}
		$(days_link+"div#prog-comp-work input[type=text]").val("");
	});
	
	remove_program($(days_link+"div#prog-sections-old a.rem-prog"));
	
	// CHANGE PROGRAMS ACTIVITIES
	//$(sel_day_tab+"div#prog-sections-old li.change-activity a").click(function(){
	$(days_link+"div#prog-sections-old li.change-activity a").click(function(){
		window.index_levels[0][2] = $(this).attr("id");
		window.index_levels[1] = 1;
		window.prog_state[1] = 1;
		window.e_a.length = 0;
		//console.log("Well, hello..");
		
		// Middle element: 0=Only request data; 1=Program is active + req data
		programs_controls([window.index_levels[0], 0, 1], "prog_set");
		programs_controls([window.index_levels[0], 1, 0], "prog_set");
		
		return false;
	});
	
	var ovrall_th = $("article#programs div.all-prog-desc:first");
	var theme_name_1 = ovrall_th.find("span.theme-name");
	var theme_chan_1 = ovrall_th.find("span.theme-change");
	$(days_link+"div#day-theme a").click(function(){
		var theme_name_2 = $(this).closest("div#day-theme").find("span.theme-name");
		var theme_chan_2 = $(this).closest("div#day-theme").find("span.theme-change");
		
		theme_name_1.css("display", "none");
		theme_chan_1.css("display", "inline-block");
		theme_name_2.css("display", "none");
		theme_chan_2.css("display", "inline-block");
		$(this).css("display", "none");
		theme_chan_2.find("input[type=text]").focus();
		
		return false;
	});
	
	$(days_link+"div#day-theme span.theme-change input[type=button]").click(function(){
		var overall = theme_chan_1.find("input[type=text]").val();
		var day = $(this).closest("span.theme-change").find("input[type=text]").val();
		window.index_levels[1] = 3;
		
		var theme_name_2 = $(this).closest("div#day-theme").find("span.theme-name");
		var theme_chan_2 = $(this).closest("div#day-theme").find("span.theme-change");
		
		theme_name_1.css("display", "inline-block");
		theme_chan_1.css("display", "none");
		theme_name_2.css("display", "inline-block");
		theme_chan_2.css("display", "none");
		$(sel_day_tab+"div#day-theme a").css("display", "inline-block");
		//theme_name_2.find("strong").css("border", "1px solid red");
		//theme_chan_2.css("border", "1px solid red");
		theme_name_1.text(overall);
		//theme_name_2.find("strong").text(day);
		if(day == ""){
			theme_name_2.html("<em>No Theme for this Day</em>");
		}else{
			theme_name_2.html("Daily Theme: <strong>"+day+"</strong>");
		}
		
		//console.log(theme_name_2.html());
		//console.log(day);
		programs_controls([window.index_levels, [overall, day], 1], "new");
	});
	
	$(days_link+"div.prog-sections:nth-of-type(5) section ul:nth-of-type(2) li:nth-child(2) a.occupant").click(function(){
		var prog_set_id = Number($(this).closest("ul#universal-data").attr("pset"));
		var day_id = Number($(this).closest("li.universal-data").attr("id"));
		var prog_id = Number($(this).closest("li").attr("id"));
		var top_id = Number($(this).closest("div").attr("id"));
		var sub_id = Number($(this).attr("id"));
		
		if($(this).hasClass("selected")){
			$(this).removeClass("selected");
			
			var this_i = -1;
			for(var i=0; i<window.sel_occupants[0].length; i++){
				if(window.sel_occupants[2][i][0] == prog_id && window.sel_occupants[2][i][1] == top_id && window.sel_occupants[2][i][2] == sub_id){
					this_i = i;
				}
			}
			var hold_arr = window.sel_occupants;
			var new_set = [[], [], []];
			// An alternate for splice(). splice() was misbehaving
			for(var i=0; i<hold_arr[0].length; i++){
				if(this_i != i){
					new_set[0][new_set[0].length] = hold_arr[0][i];
					new_set[1][new_set[1].length] = hold_arr[1][i];
					new_set[2][new_set[2].length] = hold_arr[2][i];
				}
			}
					
			window.sel_occupants = new_set;
			//console.log(window.sel_occupants[0]);
			
			selected_occuppants();
			//message_div(1);
		}else{
			//window.index_levels[0][0] = prog_set_id;
			//window.index_levels[0][1] = day_id;
			window.index_levels[0][2] = prog_id;
			window.index_levels[0][3] = top_id;
			window.index_levels[0][4] = sub_id;
			
			window.sel_occupants[2][window.sel_occupants[2].length] = [prog_id, top_id, sub_id];
			$(this).addClass("selected");
			//window.prog_view_type = "prog_set_page_action_2";
			// Middle element: 0=Only request data; 1=Program is active + req data
			//programs_controls([window.index_levels[0], 0, 1], "prog_set");
			
			var indexes = window.index_levels[0];
			//var curr_data = window.compose_prog[0];
			var curr_data = window.compose_prog[1][indexes[1]][0][indexes[2]][0];
			window.sel_occupants[0][window.sel_occupants[0].length] = curr_data[1][indexes[3]][indexes[4]];
			window.sel_occupants[1][window.sel_occupants[1].length] = curr_data[2][0][indexes[3]][indexes[4]];
			
			selected_occuppants();
		}
		//console.log(window.sel_occupants);
		
		return false;
	});
	
	// ADD ACTIVITY
	$(days_link+"div.prog-sections div#prog-comp-work input[type=button]").click(function(){
		var activity = $(this).closest("div").find("input:nth-child(2)");
		var caution = "Activity must not be empty..";
		
		if(activity.val() == ""){
			activity.addClass('invalid');
			$("article#programs p#prog-caution").text(caution).css("display", "block");
			//window.prog_state[1] = 0;
		}else{
			activity.removeClass('invalid');
			$("article#programs p#prog-caution").text(caution).css("display", "none");
			
			window.e_a[window.e_a.length] = activity.val();
			
			show_comp_prog();
		}
		activity.val("").focus();
	});
	
	
	// nth-of-type because the div elements with class all-prog-desc aren't the only children, they have siblings
	var all_prog_desc = "article#programs div.all-prog-desc:nth-of-type(2) li:nth-child(2) ul:nth-child(2) ";
	$(all_prog_desc+"li:nth-child(1) input").change(function(){
		var parent_cont = $(this).closest("ul");
		
		// Starting Date
		var start_date = $(this).closest("li#sms-controls").find("ul:nth-child(3)");
		var strt_d_base = start_date.find("li").attr("td");
		var strt_d_sel = start_date.find("input").val();
		if(strt_d_sel < strt_d_base){
			strt_d_sel = strt_d_base;
		}
		
		if($(this).prop("checked")){
			parent_cont.find("li:nth-child(2) input").css("display", "inline-block");
			parent_cont.find("li:nth-child(3) label").css("display", "inline-block");
			start_date.find("label").css("display", "inline-block");
			var auto = 1;
		}else{
			parent_cont.find("li:nth-child(2) input").css("display", "none");
			parent_cont.find("li:nth-child(3) label").css("display", "none");
			start_date.find("label").css("display", "none");
			var auto = 0;
		}
		//alert(auto);
		
		// Interval
		var interval_input = parent_cont.find("li:nth-child(2) input").val();
		
		// Personalized
		var personalized = parent_cont.find("li:nth-child(3) input");
		var personalized = (personalized.prop("checked")) ? 1 : 0;
		
		var arr = [auto, interval_input, personalized, strt_d_sel];
		programs_controls([window.index_levels, arr, 0], "auto_sms");
		
		message_div(1);
	});
	$(all_prog_desc+"li:nth-child(2) input").change(function(){
		var parent_cont = $(this).closest("ul");
		
		// Auto state
		var auto = parent_cont.find("li:nth-child(1) input");
		var auto = (auto.prop("checked")) ? 1 : 0;
		
		// Interval
		var interval_input = $(this).val();
		
		// Personalized
		var personalized = parent_cont.find("li:nth-child(3) input");
		var personalized = (personalized.prop("checked")) ? 1 : 0;
		
		// Starting Date
		var start_date = $(this).closest("li#sms-controls").find("ul:nth-child(3)");
		var strt_d_base = start_date.find("li").attr("td");
		var strt_d_sel = start_date.find("input").val();
		if(strt_d_sel < strt_d_base){
			strt_d_sel = strt_d_base;
		}
		
		var arr = [auto, interval_input, personalized, strt_d_sel];
		programs_controls([window.index_levels, arr, 0], "auto_sms");
		
		message_div(1);
	});
	$(all_prog_desc+"li:nth-child(3) input").change(function(){
		var parent_cont = $(this).closest("ul");
		
		// Auto state
		var auto = parent_cont.find("li:nth-child(1) input");
		var auto = (auto.prop("checked")) ? 1 : 0;
		
		// Interval
		var interval_input = parent_cont.find("li:nth-child(2) input").val();
		
		// Personalized
		var personalized = ($(this).prop("checked")) ? 1 : 0;
		
		// Starting Date
		var start_date = $(this).closest("li#sms-controls").find("ul:nth-child(3)");
		var strt_d_base = start_date.find("li").attr("td");
		var strt_d_sel = start_date.find("input").val();
		if(strt_d_sel < strt_d_base){
			strt_d_sel = strt_d_base;
		}
		
		var arr = [auto, interval_input, personalized, strt_d_sel];
		programs_controls([window.index_levels, arr, 0], "auto_sms");
		
		message_div(1);
	});
	
	$("article#programs div.all-prog-desc:nth-of-type(2) li#sms-controls ul:nth-child(3) input").change(function(){
		var parent_cont = $(this).closest("li#sms-controls").find("ul:nth-child(2)");
		
		// Auto state
		var auto = parent_cont.find("li:nth-child(1) input");
		var auto = (auto.prop("checked")) ? 1 : 0;
		
		// Interval
		var interval_input = parent_cont.find("li:nth-child(2) input").val();
		
		// Personalized
		var personalized = parent_cont.find("li:nth-child(3) input");
		var personalized = (personalized.prop("checked")) ? 1 : 0;
		
		// Starting Date
		var start_date = $(this).closest("li#sms-controls").find("ul:nth-child(3)");
		var strt_d_base = start_date.find("li").attr("td");
		var strt_d_sel = $(this).val();
		if(strt_d_sel < strt_d_base){
			strt_d_sel = strt_d_base;
			$(this).val(strt_d_base);
		}
		//console.log(auto);
		
		var arr = [auto, interval_input, personalized, strt_d_sel];
		programs_controls([window.index_levels, arr, 0], "auto_sms");
		
		message_div(1);
	});

	reset_vars();
});

function reset_vars(){
	var this_index = window.index_levels[0][1]+1;
	var sel_day_tab = "article#programs div#prog-set li.universal-data:nth-child("+this_index+") ";
}

//function show_comp_prog(){
function show_comp_prog(){
	var this_index = window.index_levels[0][1]+1;
	var sel_day_tab = "article#programs div#prog-set li.universal-data:nth-child("+this_index+") ";
	var indexes = window.index_levels[0];
	
	var structure = "<ul style='margin-bottom: 15px;'>";
	for(var i=0; i<window.e_a.length; i++){
		structure += "<li id="+i+">";
		structure += "<div>"+(i+1)+": "+window.e_a[i]+"</div>";
		structure += "<div><input type='text' class='req' value='"+window.e_a[i]+"' /></div>";
		structure += "<div style='margin-top: 10px;'><a href='#'>Suspend</a>&nbsp;&nbsp;&nbsp;<a href='#'>Save</a></div>";
		structure += "</li>";
	}
	structure += "<br style='clear: both;' />";
	structure += "</ul>";
	if(window.e_a.length > 0){
		structure += "<input type='button' class='nextBtn play-loader-shorter' value='Save Program' />";
	}
	$(sel_day_tab+"div.prog-sections div#prog-comp-show").html(structure);
	
	// ALTER INDIVIDUAL ACTIVITIES
	$(sel_day_tab+"div.prog-sections div#prog-comp-show li div a").click(function(){
		var act_box_cont = $(this).closest("li");
		var act_box = act_box_cont.find("input[type=text]");
		var activity = $(sel_day_tab+"div.prog-sections div#prog-comp-work input:nth-child(2)");
		var index = act_box_cont.attr("id");
		var caution = "Activity must not be empty..";
		var other_mode = 3;
		
		// Remove/Suspend activity
		if($(this).index() == 0){
			other_mode = 2;
		}
		// Edit activity
		if($(this).index() == 1){
			if(act_box.val() == ""){
				//act_box.addClass('invalid');
				$("article#programs p#prog-caution").text(caution).css("display", "block");
			}else{
				$("article#programs p#prog-caution").text(caution).css("display", "none");
				
				for(var i=0; i<window.e_a.length; i++){
					if(i == index){
						window.e_a[i] = act_box.val();
					}
				}
			}
		}
		
		// Index 0: 0='assign empty strings to empty arrays', index 1 must be 0
		// Index 0: 1='splice or remove index', index 1 must be an actual index
		// Index 0: 2='append new index', index 1 must be an actual index
		other_days_prog_set(other_mode, index);
		
		activity.val("").focus();
		show_comp_prog();
		
		return false;
	});
	
		//console.log(window.prog_view_type);
	// SAVE ACTIVITIES AS PROGRAM
	$(sel_day_tab+"div.prog-sections div#prog-comp-show input[type=button].nextBtn").click(function(){
		var indexes = window.index_levels[0];
		//window.compose_prog = compose_prog;
		//window.compose_prog[1][indexes[1]][0][indexes[2]] = compose_prog;
		save_add_prog();
		
		// Program Name eg. Morning Session
		window.compose_prog[1][indexes[1]][0][indexes[2]][1] = $(sel_day_tab+"div.prog-sections div#prog-comp-work input:nth-child(1)").val();
		//console.log(window.compose_prog[1]);
		//console.log("__________________");
			
		// Index 0: 0='assign empty strings to empty arrays', index 1 must be 0
		// Index 0: 1='new prog', index 1 must be 0
		// Index 0: 2='splice or remove index', index 1 must be an actual index
		// Index 0: 3='append new index', index 1 must be an actual index
		//other_days_prog_set(0, 0);
		var this_arr = treat_empty_arrs(window.compose_prog[1], true);
		//console.log(window.index_levels);
		//console.log(window.compose_prog);
		
		window.prog_view_type = "prog_set_page_action_1";
		programs_controls([window.index_levels, window.compose_prog, 1], "new");
	});
}

function save_add_prog(){
	var indexes = window.index_levels[0];
	var progs_in_day = window.compose_prog[1][indexes[1]][0];
	var new_prog = [[[], [], [[]]], ""];
	
	//console.log(window.compose_prog[1]);
	if(window.prog_state[1] == 0){ // New
		for(var i=0; i<window.e_a.length; i++){
			new_prog[0][0][i] = window.e_a[i];
			new_prog[0][1][i] = [""];
			new_prog[0][2][0][i] = [""];
		}
		window.index_levels[0][2] = progs_in_day.length;
		window.compose_prog[1][indexes[1]][0][window.index_levels[0][2]] = new_prog;
	}else{ // Change
	}
			
	// Index 0: 0='assign empty strings to empty arrays', index 1 must be 0
	// Index 0: 1='new prog', index 1 must be 0
	// Index 0: 2='splice or remove index', index 1 must be an actual index
	// Index 0: 3='append new index', index 1 must be an actual index
	// Index 0: 4='proportionalise all rows', index 1 must be 0
	other_days_prog_set(3, 0);
	
	/*if(window.prog_state[1] == 0){ // New
		window.index_levels[0][2] = progs_in_day.length;
		window.compose_prog[1][indexes[1]][0][window.index_levels[0][2]] = new_prog;
	}*/
}

function modify_sms_text(){
	var indexes = window.index_levels[0];
	var sel_day = window.compose_prog[1][indexes[1]];
	var sel_prog = sel_day[0][indexes[2]];
	var row_acti = sel_prog[0][0];
	var row_data = sel_prog[0][1];
	var row_text = sel_prog[0][2][0];
	
	var structure = "";
	structure += "<li>";
	structure += "<p>Overall Theme: "+window.day_gen_info[0][2]+"</p>";
	structure += "<p>";
	structure += "Day No.: <strong>"+sel_day[2][1]+"</strong>; Day Theme: <strong>"+sel_day[1];
	structure += "</strong>; Day Date: <strong>"+sel_day[2][0][0];
	structure += "</strong></p>";
	structure += "<h3 style='background-color: #cce6ff; padding: 10px;'>Program No.: ";
	structure += (Number(indexes[2])+1)+" [ "+sel_prog[1]+" ] ";
	structure += "</li>";
	for(var i=0; i<row_acti.length; i++){
		structure += "<li id='"+i+"' style='border: 1px solid #ccc; padding: 10px;'>";
		structure += "<p style='margin: 0;'>Activity "+(i+1)+": ";
		structure += row_acti[i].toUpperCase()+" ";
		var suffix = row_data[i].length+" occupants";
		if(row_data[i].length == 1){
			suffix = "1 occupant";
		}
		
		var prog_data_exist = (row_data[i].length == 1 && row_data[i][0] == "") ? false : true;
		structure += "<em>(";
		structure += (!prog_data_exist) ? "Assigned to no one.." : suffix;
		structure += "</em>)";
		structure += "</p>";
		
		if(prog_data_exist){
			for(var j=0; j<row_data[i].length; j++){
				structure += "<div style='display: inline-block;  margin: 0 10px 10px 0; padding: 10px; border: 1px solid #eee;'>";
				structure += "<p style='margin: 0;'>To: "+row_data[i][j][1]+"</p>";
				structure += "<textarea id='"+j+"' style='width: 300px; font-size: 1.1em;'>"+row_text[i][j][1]+"</textarea>";
				structure += "<span style='display: block;'>";
				structure += "<a style='display: inline-block; width: 120px; margin-right: 15px; border: 1px solid green; text-align: center;' href='#'>Reset</a>";
				structure += "<a style='display: inline-block; width: 120px; border: 1px solid green; text-align: center;' href='#'>Save</a>";
				structure += "<span>";
				structure += "</div>";
			}
		}
		structure += "</li>";
	}
	$("article#programs ul#this-prog").html(structure);
	
	$("article#programs ul#this-prog li div a").click(function(){
		if($(this).index() == 0){
			var wrapper = $(this).closest("div");
			var top_id = $(this).closest("li").attr("id");
			var sub_id = wrapper.find("textarea").attr("id");
			var text = wrapper.find("textarea").val();
			var orig_txt = sel_prog[0][2][0][top_id][sub_id][2];
			window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][top_id][sub_id][1] = orig_txt;
			wrapper.find("textarea").val(sel_prog[0][2][0][top_id][sub_id][1]);
		}else{
			//console.log(window.compose_prog[0][2][0][top_id][sub_id]);
			window.index_levels[1] = 1;
			
			// Index 0: 0='assign empty strings to empty arrays', index 1 must be 0
			// Index 0: 1='new prog', index 1 must be 0
			// Index 0: 2='splice or remove index', index 1 must be an actual index
			// Index 0: 3='append new index', index 1 must be an actual index
			//other_days_prog_set(0, 0);
			var this_arr = treat_empty_arrs(window.compose_prog[1], true);
			
			programs_controls([window.index_levels, window.compose_prog, 1], "new");
			// Middle element: 0=Only request data; 1=Program is active + req data
			programs_controls([window.index_levels[0], 0, 1], "prog_set");
		}
		
		return false;
	});
	
	$("article#programs ul#this-prog li div textarea").blur(function(){
		var top_id = $(this).closest("li").attr("id");
		var sub_id = $(this).attr("id");
		var text = $(this).val();
		
		//window.compose_prog[0][2][0][top_id][sub_id][1] = text;
		window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][top_id][sub_id][1] = text;
	});
}

function programs_controls(action, mode){
	message_div(0);
	var postData = {action: action, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_21.php",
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
		
		var this_index = window.index_levels[0][1]+1;
		var sel_day_tab = "article#programs div#prog-set li.universal-data:nth-child("+this_index+") ";
		
		if(result.state == "list_1"){
			var structure = "<ul>";
			structure += "<li>";
			structure += "<a id='rem-prog-set' class='dotted-link' href=''>Remove Selected</a>";
			structure += "<a id='save-prog-set' class='dotted-link' href=''>Save Selected</a>";
			structure += "</li>";
			$.each(result.data, function(key, val){
				var from_to = val[0][1];
				var gen_theme = val[0][2];
				var state = val[0][5];
				var index = val[0][6];
				//console.log(index);
				
				structure += "<li class='prog-set-list-sects'>";
					structure += "<div style='float: left; padding: 10px; border: 1px solid #444;'>";
					structure += "<label class='checkboxLarge' title='Turn Off / Remove..'>";
					structure += "<input type='checkbox' value='"+index+"' />";
					structure += "<span class='pos_norm'></span>";
					structure += "</label>";
					structure += "</div>";
					structure += "<div style='float: left; padding: 10px; border: 1px solid #444; background: #";
					// Not Yet Time
					if(val[1] == 2){
						structure += "ffe0b3";
					}
					// It's Today / In Programs Days
					if(val[1] == 0){
						structure += "d3fbd7";
					}
					// Tommorow or Yesterday
					if(val[1] == 1){
						structure += "ffffb3";
					}
					// It Ended Long Ago
					if(val[1] == 3){
						structure += "fbd3d3";
					}
					structure += "; width: 450px;'>";
					
					if(gen_theme != ""){
						structure += "<span style='display: block;'>";
						structure += gen_theme;
						structure += "</span>";
					}
					structure += "<span style='display: block;'>";
					if(from_to[2] == 1){
						structure += "<strong>On:</strong> "+from_to[0][0];
					}else{
						structure += "<strong>From:</strong> "+from_to[0][0]+" <br /><strong>To:</strong> "+from_to[1][0];
					}
					structure += "</span>";
					structure += "</div>";
					structure += "<div style='float: left;'>";
					structure += "<a class='dotted-link' href='programs_manager.php?define-prog="+index+"'>Define</a>";
					//structure += "<a class='dotted-link' href='#'>Save</a>";
					structure += "</div>";
					
					structure += "<br style='clear: both;' />";
				structure += "</li>";
			});
			structure += "</ul>";
			
			$("article#programs div#first-screen-old").html(structure);
			$("article#programs div#first-screen-new #prog-subj").focus();
			
			$("article#programs div#first-screen-old input").change(function(){
				if($(this).prop("checked")){
					window.prog_sets[window.prog_sets.length] = $(this).val();
				}else{
					for(var i=0; i<window.prog_sets.length; i++){
						if($(this).val() == window.prog_sets[i]){
							window.prog_sets.splice(i, 1);
						}
					}
				}
				
				if(window.prog_sets.length > 0){
					$("article#programs div#first-screen-old li:nth-child(1) a").css("display", "inline-block");
				}else{
					$("article#programs div#first-screen-old li:nth-child(1) a").css("display", "none");
				}
			});
			
			$("article#programs div#first-screen-old li:nth-child(1) a#rem-prog-set").click(function(){
				if(confirm("Are you sure?")){
					programs_controls([[1, window.prog_sets], [], 0], "new");
					programs_controls([], "list_1");
				}else{
					$("article#programs div#first-screen-old input").prop("checked", "");
				}
				window.prog_sets.length = 0;
				$(this).closest("li").find("a").css("display", "none");
				
				return false;
			});
			
			$("article#programs div#first-screen-old li:nth-child(1) a#save-prog-set").click(function(){
				//savePrint_content(window.index_levels, "list_prog");
				savePrint_content(window.prog_sets, "save_prog_set");
				
				message_div(1);
				$("article#programs div#first-screen-old input").prop("checked", "");
				window.prog_sets[window.prog_sets.length] = 0;
				
				return false;
			});
		}
		
		if(result.state == "list_2"){
			//console.log(result.data);
			
			/*var this_index = window.index_levels[0][1]+1;
			$("article#programs div#prog-set li.universal-data:nth-child("+this_index+") div.prog-sections:first label input").prop("checked", "");
			$("article#programs div#prog-set li.universal-data:nth-child("+this_index+") div.prog-sections:first label:first input").prop("checked", "checked");
			
			$("article#programs div#prog-set li.universal-data:nth-child("+this_index+") div.prog-sections:first label").removeClass("selected");
			$("article#programs div#prog-set li.universal-data:nth-child("+this_index+") div.prog-sections:first label:first").addClass("selected");
			
			$("article#programs div#prog-set li.universal-data:nth-child("+this_index+") div#prog-sections-old").css("display", "block");
			$("article#programs div#prog-set li.universal-data:nth-child("+this_index+") div#prog-sections-new").css("display", "none");*/
		}
		
		if(result.state == "req_data"){
			//console.log(result.data);
			var prog_set = result.data[0];
			
			window.prog_state[0] = prog_set[3][1]; // Constrain
			window.compose_prog[1] = prog_set[0]; // All days data
			window.day_gen_info = [prog_set, result.data[1]];
		}
		
		if(result.state == "prog_set"){
			var indexes = window.index_levels[0];
			var index_0 = result.data[0];
			//var index_0 = result.data[0][0];
			// Index 0: index_0;
			// Day: index_0[indexes[1]]
			// Day Data: index_0[indexes[1]][0]
			// Day Theme: index_0[indexes[1]][1]
			// Sel Prog: index_0[indexes[1]][0][indexes[2]]
			// Sel Prog Data: index_0[indexes[1]][0][indexes[2]][0]
			// Sel Prog Name: index_0[indexes[1]][0][indexes[2]][1]
			// Sel Activity Row: index_0[indexes[1]][0][indexes[2]][0][0]
			// Sel Data Row: index_0[indexes[1]][0][indexes[2]][0][1]
			//console.log(window.e_a);
			
			if(window.prog_state[0] == 1){
				// Find out whether activities exist already in other days
				for(var i=0; i<window.compose_prog[1].length; i++){
					// Each Day: window.compose_prog[1][i]
					// Day Data: window.compose_prog[1][i][0], [1]'day theme', [2]'day dates'
					var day_data = window.compose_prog[1][i][0];
					if(day_data.length > 0){
						for(var j=0; j<day_data.length; j++){
							// Prog Data: day_data[j][0], [1]'name/desc'
							// Activities: day_data[j][0][0], [1]'data', [2][0]'sms'
							for(var k=0; k<day_data[j][0][0].length; k++){
								window.e_a[window.e_a.length] = day_data[j][0][0][k];
							}
							break;
						}
					}
					if(window.e_a.length > 0){
						break;
					}
				}
			}else{
				var this_day = window.compose_prog[1][indexes[1]];
				var day_data = this_day[0][indexes[2]];
				if(this_day[0].length > 0 && window.prog_state[1] == 1){
					if(day_data[0][0].length > 0){
						for(var k=0; k<day_data[0][0].length; k++){
							window.e_a[window.e_a.length] = day_data[0][0][k];
						}
					}
				}
			}
			
			
			$(sel_day_tab+"div.prog-sections label").removeClass("selected");
			$(sel_day_tab+"div.prog-sections label:nth-child(2)").addClass("selected");
			$(sel_day_tab+"div.prog-sections label:nth-child(2) input").prop("checked", "checked");
			$(sel_day_tab+"div#prog-sections-old").css("display", "none");
			$(sel_day_tab+"div#prog-sections-new").css("display", "block");
			$(sel_day_tab+"div.prog-sections div#prog-comp-work input[type=text]").val("");
			
			show_comp_prog();
			if(index_0[indexes[1]][0].length > 0 && window.prog_state[1] == 1){
				$(sel_day_tab+"div.prog-sections div#prog-comp-work input:nth-child(1)").val(index_0[indexes[1]][0][indexes[2]][1]);
			}
			$(sel_day_tab+"div.prog-sections div#prog-comp-work input:nth-child(2)").val("").focus();
		}
		
		if(result.state == "active_prog"){
			//console.log(result.data);
			var prog_set = result.data[0];
			window.compose_prog[1] = prog_set[0];
			window.day_gen_info = [prog_set, result.data[1]];
			data_cell_display();
		}
		
		/*if(result.state == "auto_sms"){
			console.log(result.data);
		}*/
		
		/*if(result.state == "send_text"){
			console.log(result.data);
		}*/
		
		
		
		
		
		
		
		if(window.prog_view_type == "data"){
			var wrapper_index = Number(window.index_levels[0][3])+1;
			if(wrapper_index >= 1){
				var indexes = window.index_levels[0];
				//console.log("Are we actually here?.."+wrapper_index);
				$("article#programs ul#this-prog li#prog-info ul a.activate-cell").removeClass("selected");
				$("article#programs ul#this-prog li#prog-info ul li.wrap-cell:nth-child("+wrapper_index+") a.activate-cell").addClass("selected");
				
				display_cell_info(window.compose_prog[1][indexes[1]][0][indexes[2]][0][0], window.compose_prog[1][indexes[1]][0][indexes[2]][0][1]);
		
				prog_get_downloadedMems_data(window.sub_menu);
			}
		}
		
		if(window.prog_view_type == "sms"){
			//console.log(window.compose_prog[1]);
			modify_sms_text();
		}
		
		if(window.prog_view_type == "prog_set_page_action_1"){
			location.reload();
		}
		if(window.prog_view_type == "prog_set_page_action_2"){
		}
		
		if(window.prog_view_type == "prog_set_page_action_3"){
			//window.prog_view_type = url_getReq_value("prog-action");
			var request = 0;
			var name = "define-prog=";
			if(url_getReq_value("prog-set") != undefined){
				request = url_getReq_value("prog-set");
			}
			if(url_getReq_value("define-prog") != undefined){
				request = url_getReq_value("define-prog");
			}
			//console.log(request);
			window.location.replace("programs_manager.php?"+name+request);
		}
		
		// This calls a click event
		remove_program($("article#programs ul#this-prog li#prog-info a.rem-prog"));
	}
		
	function errorFn_2(xhr, status, strErr){
		message_div(-1);
	}
}

function selected_occuppants(){
	var this_index = window.index_levels[0][1]+1;
	var sel_day_tab = "article#programs div#prog-set li.universal-data:nth-child("+this_index+") ";
	
	var txt_action = $(sel_day_tab+"div.misc-info:nth-child(3) div:nth-child(1) select").val();
	var suffix = (window.sel_occupants[0].length == 1) ? "" : "s";
	var inscr = "You have selected ";
	inscr += window.sel_occupants[0].length+" occupant"+suffix+" to send ";
	if(txt_action == 1){
		inscr += "WhatsApp";
	}
	if(txt_action == 2){
		inscr += "SMS";
	}
	if(txt_action == 3){
		inscr += "Email"+suffix;
	}
	inscr += " to. ";
	inscr += "<a class='send-sms' href='#'>Send Now</a>";
	
	var occup = "";
	for(var i=0; i<window.sel_occupants[0].length; i++){
		occup += (i+1)+". "+window.sel_occupants[0][i][1]+", ";
	}
	
	$(sel_day_tab+"div.misc-info:nth-child(3) div:nth-child(2) span:nth-child(1)").text(occup);
	$(sel_day_tab+"div.misc-info:nth-child(3) div:nth-child(2) span:nth-child(2)").html(inscr);
	
	if(window.sel_occupants[0].length >= 1){
		$(sel_day_tab+"div.misc-info:nth-child(3) div").css("display", "block");
	}else{
		$(sel_day_tab+"div.misc-info:nth-child(3) div").css("display", "none");
	}
	
	$(sel_day_tab+"div.misc-info:nth-child(3) div:nth-child(2) span:nth-child(2) a.send-sms").click(function(){
		//console.log(window.day_gen_info[0][3][0]);
		var sms_controls = window.day_gen_info[0][3][0];
		var personalize = $(sel_day_tab+"div.misc-info:nth-child(3) div:nth-child(1) section input").prop("checked");
		if(personalize){
			for(var i=0; i<window.sel_occupants[1].length; i++){
				window.sel_occupants[1][1] = "Dear "+window.sel_occupants[1][1]
			}
		}
		
		//programs_controls([window.sel_occupants[1], txt_action], "send_text");
		programs_controls([window.sel_occupants, txt_action], "send_text");
		window.sel_occupants[0].length = 0;
		window.sel_occupants[1].length = 0;
		window.sel_occupants[2].length = 0;
		window.prog_view_type = "";
		$(sel_day_tab+"div.prog-sections:nth-of-type(5) section ul:nth-of-type(2) li:nth-child(2) a.occupant").removeClass("selected");
		selected_occuppants();
		message_div(1);
		
		return false;
	});
}

function prog_menu_currState(){
	var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	if(make_cookie(cookieData, "check")){
		window.main_menu = make_cookie(cookieData.main_menu, "get");
		window.sub_menu = make_cookie(cookieData.sub_menu, "get");
	}
	
	if($("article#programs input.memList_mode:checked").val() != "on"){
		var menu = $("input.memList_mode:checked");
		$("#"+menu.val()).css("display", "block");
		$("div#list-mode-submenu div a").removeClass("sel-tab");
		$("#"+window.sub_menu).addClass("sel-tab");
	}
}
	
function prog_get_downloadedMems_data(file){
	var path = "../logs/mems_list/", full_path = path+file+".json";
	$.getJSON(full_path, function(data, status){
		//message_div(1);
		//console.log(data);
		window.prog_store_data = data;
		
		var arr = [data, "", ""];
		prog_getEvent_data(arr);
		
		search_events(arr);
	});
}

// direction is: true=database, false=.json
// When false, param 2 'srch_list' must not be empty
// or must be in search-mode
function bind_search(srch_list, direction){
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
		window.prog_store_data = result.data;
		
		var arr = [result.data, "", ""];
		prog_getEvent_data(arr);
		
		search_events(arr);
	}
	
	function errorFn_1(xhr, status, strErr){
		message_div(-1);
		//console.log("This error happened: "+strErr);
	}
}

function search_events(arr){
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
			prog_getEvent_data(arr);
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
			prog_getEvent_data(arr);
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
			prog_getEvent_data(arr);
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
			prog_getEvent_data(arr);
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
			prog_getEvent_data(arr);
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
			prog_getEvent_data(arr);
		}
	});
}

function prog_getEvent_data(arr){
	prog_show_list(arr);
}
	
function prog_show_list(arr){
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
		ul_list += "<a id='"+id+"' class='play-loader-shorter' href='#'>";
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
			}else if(fullN >= 0){
				structure += ul_list;
			}
		}else if(arr[1] == ""){
			structure += ul_list;
		}else{
			if(arr[1] == "id"){
				if(id == arr[2]){
					structure += ul_list;
				}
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
				if(val_exist(arr[2], title)){
					structure += ul_list;
				}
			}
			if(arr[1] == "gender"){
				if(gender == arr[2]){
					structure += ul_list;
				}
			}
			if(arr[1] == "none"){
				structure += ul_list;
			}
		}
	});
	structure += "<br style=\"clear: both;\" />";
	structure += "</ul>";
	
	var cell_activated = 0;
	$("article#programs ul#this-prog li#prog-info ul a.activate-cell").each(function(){
		if($(this).hasClass("selected")){
			cell_activated += 1;
		}
	});
	if(cell_activated > 0){
		$("article#programs ul#this-prog li#mem-list").html(structure);
	}
	
	// Here for manual
	var man_id = "<input type='hidden' value='0' />";
	var man_name = "<input type='text' placeholder='Enter Name here..' />";
	var man_cont = "<input type='text' class='req' placeholder='Enter Tel. Num. here..' />";
	
	$("article#programs ul#this-prog li#mem-list a").click(function(){
		// Raw html data
		$("article#programs ul#this-prog li#add-mem-data").html(save_occupants_html());
		var mem_data = find_member($(this).attr("id"));
		
		var id = mem_data.id;
		var name = mem_data.fn;
		name += (mem_data.on != "") ? " "+mem_data.on : "";
		name += " "+mem_data.ln;
		var contact = mem_data.contnum;
		$("article#programs ul#this-prog li#add-mem-data li:nth-child(1) input").val(id);
		$("article#programs ul#this-prog li#add-mem-data li:nth-child(2) input").val(name).focus();
		$("article#programs ul#this-prog li#add-mem-data li:nth-child(3) input").val(contact);
		var elem_id = $("article#programs ul#this-prog li#add-mem-data").attr("id");
		goto_elem(elem_id);
		
		// Manual link when clicked
		$("article#programs ul#this-prog li#add-mem-data li:nth-child(5) a").click(function(){
			$(this).closest("ul").find("li:nth-child(1)").html(man_id);
			$(this).closest("ul").find("li:nth-child(2)").html(man_name);
			$(this).closest("ul").find("li:nth-child(3)").html(man_cont);
			
			//$(this).closest("ul").find("li:nth-child(2) input").focus();
			
			return false;
		});
	
		$("article#programs ul#this-prog li#add-mem-data li:nth-child(4) input").click(function(){
			if($(this).closest("ul").find("li:nth-child(3) input").val() == ""){
				$(this).closest("ul").find("li:nth-child(3) input").addClass('invalid');
			}else{
				$(this).closest("ul").find("li:nth-child(3) input").removeClass('invalid');
				var num_box_val = $(this).closest("ul").find("li:nth-child(3) input").val();
				var num = num_box_val.replace(/\s+/g, '')*1; // Clear all spaces & preceding zeros
				num = num.toString();
				
				var proceed = true;
				
				// After preceding zeros cleared from 10 digits received 9 is remained
				var validate_num = (num != "" && num.length == 9) ? true : false ;
				if(!validate_num || isNaN(num)){
					$(this).closest("ul").find("li:nth-child(3) input").addClass('invalid');
					proceed = false;
				}else{
					$(this).closest("ul").find("li:nth-child(3) input").removeClass('invalid');
				}
				if(proceed){
					var id = $(this).closest("ul").find("li:nth-child(1) input").val();
					var name = $(this).closest("ul").find("li:nth-child(2) input").val();
					//var this_index = window.index_levels[0][3];
					var arr_1 = [id, name, num];
					var indexes = window.index_levels[0];
					//var desc = window.compose_prog[1][indexes[1]][0][indexes[2]][1];
					var sel_day = window.compose_prog[1][indexes[1]];
					var sel_prog = sel_day[0][indexes[2]];
					
					var length = sel_prog[0][1][window.index_levels[0][3]].length;
					var row_data = sel_prog[0][1];
					var prog_data_exist = (row_data[indexes[3]].length == 1 && row_data[indexes[3]][0] == "") ? false : true;
					if(!prog_data_exist){
						window.compose_prog[1][indexes[1]][0][indexes[2]][0][1][indexes[3]][0] = arr_1;
						window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][indexes[3]][0] = [id, "", ""];
					}else{
						window.compose_prog[1][indexes[1]][0][indexes[2]][0][1][indexes[3]][length] = arr_1;
						window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][indexes[3]][length] = [id, "", ""];
					}
					window.index_levels[1] = 1;
					
					data_cell_display();
					display_cell_info(sel_prog[0][0], sel_prog[0][1]);
				}
			}
		});
	
		$("article#programs ul#this-prog li#add-mem-data li:nth-child(6) input").click(function(){
			save_occupants_data();
		});
		
		return false;
	});
}

function save_occupants_html(){
	var btn_1 = "<input type='button' class='nextBtn play-loader-shorter' value='Add To Cell' />";
	var btn_2 = "<input type='button' class='nextBtn play-loader-shorter' value='Save All Your Work' style='line-height: 40px; width: auto;' />";
	var get_mem_data_sel = "<ul>";
	get_mem_data_sel += "<li id='data-id'><input type='hidden' disabled /></li>";
	get_mem_data_sel += "<li style='float: left; font-size: 1.5em;'><input type='text' placeholder='Enter Name here..' disabled /></li>";
	get_mem_data_sel += "<li style='float: left; font-size: 1.5em;'><input type='text' class='req' placeholder='Enter Tel. Num. here..' disabled /></li>";
	get_mem_data_sel += "<li style='margin-top: 10px;'>"+btn_1+"</li>";
	get_mem_data_sel += "<li style='margin-top: 10px;'><a href='#'>Manual</a></li>";
	get_mem_data_sel += "<li style='margin-top: 10px;'>";
	get_mem_data_sel += "<span style='background-color: #eed202; padding: 10px;'>Please don't forget to save your work before leaving this page.</span>";
	get_mem_data_sel += btn_2+"</li>";
	get_mem_data_sel += "</ul>";
	
	return get_mem_data_sel;
}

function save_occupants_data(){
	// Index 0: 0='assign empty strings to empty arrays', index 1 must be 0
	// Index 0: 1='new prog', index 1 must be 0
	// Index 0: 2='splice or remove index', index 1 must be an actual index
	// Index 0: 3='append new index', index 1 must be an actual index
	//other_days_prog_set(0, 0);
	var this_arr = treat_empty_arrs(window.compose_prog[1], true);
	other_days_prog_set(3, 0);
	
	programs_controls([window.index_levels, window.compose_prog, 1], "new");
	// Middle element: 0=Only request data; 1=Program is active + req data
	programs_controls([window.index_levels[0], 0, 1], "prog_set");
	programs_controls([window.index_levels[0], 1, 1], "prog_set");
}

function data_cell_display(){
	var indexes = window.index_levels[0];
	
	var prog_data = window.compose_prog[1][indexes[1]][0][indexes[2]][0];
	var prog_name = window.compose_prog[1][indexes[1]][0][indexes[2]][1];
	var row_caption = prog_data[0];
	var row_data = prog_data[1];
	var prog_index = window.index_levels[0][2];
	var prog_num = Number(prog_index)+1;
	var sel_day = window.compose_prog[1][indexes[1]];
	//console.log("Did we get here?..");
	
	var prog_structure = "";
	prog_structure += "<p>Overall Theme: "+window.day_gen_info[0][2]+"</p>";
	prog_structure += "<p>";
	prog_structure += "Day No.: <strong>"+sel_day[2][1]+"</strong>; Day Theme: <strong>"+sel_day[1];
	prog_structure += "</strong>; Day Date: <strong>"+sel_day[2][0][0];
	prog_structure += "</strong></p>";
	prog_structure += "<h3 style='background-color: #cce6ff; padding: 10px;'>";
	prog_structure += "Program No.: "+prog_num;
	prog_structure += " [ "+prog_name;
	prog_structure += " ] <a id='"+prog_index+"' class='rem-prog' href='?#wrap-list'>Remove Program</a></h3>";
	prog_structure += "<ul style='border: 1px solid #ccc;'>";
	for(var i=0; i<row_caption.length; i++){
		prog_structure += "<li class='wrap-cell' style='float: left; width: 346px; padding: 10px; border: 1px solid #444;'>";
		prog_structure += "<div>";
		var cell_num = i+1;
		prog_structure += cell_num+". ";
		prog_structure += row_caption[i].toUpperCase();
		prog_structure += "</div>";
		prog_structure += "<div>";
		prog_structure += "<a id='"+i+"' class='activate-cell";
		prog_structure += (Number(indexes[3]) == i) ? " selected" : "" ;
		prog_structure += "' href='#'></a>";
		prog_structure += "<span>";
		var prog_data_exist = (row_data[i].length == 1 && row_data[i][0] == "") ? false : true;
		if(prog_data_exist){
			for(var j=0; j<row_data[i].length; j++){
				var name = row_data[i][j][1];
				var cont = row_data[i][j][2];
				prog_structure += "<ul class='cell-data'>";
				prog_structure += "<li>"+(j+1)+".&nbsp;</li>";
				prog_structure += "<li>";
				prog_structure += "<p>Name: "+name+"</p>";
				prog_structure += "<p>Contact: 0"+cont+"</p>";
				prog_structure += "<a id='"+j+"' prog='"+i+"' href='#'>Remove</a>";
				prog_structure += "</li>";
				prog_structure += "<br style='clear: both;' />";
				prog_structure += "</ul>";
			}
		}else{
			prog_structure += "Cell is empty..";
		}
		prog_structure += "</span>";
		prog_structure += "<br style='clear: both;' />";
		prog_structure += "</div>";
		prog_structure += "</li>";
	}
	prog_structure += "<br style='clear: both;' />";
	prog_structure += "</ul>";
	
	$("article#programs ul#this-prog li#prog-info").html(prog_structure);
			
	$("article#programs ul#this-prog li#prog-info ul a.activate-cell").click(function(){
		if($(this).hasClass("selected")){
			$("article#programs ul#this-prog li#prog-info ul a.activate-cell").removeClass("selected");
			$("article#programs ul#this-prog li#cell-info").empty();
			$("article#programs ul#this-prog li#mem-list").empty();
			$("article#programs ul#this-prog li#add-mem-data").empty();
			//console.log("Ok, class applied..");
		}else{
			$("article#programs ul#this-prog li#prog-info ul a.activate-cell").removeClass("selected");
			$(this).addClass("selected");
			
			window.index_levels[0][3] = Number($(this).attr("id"));
			display_cell_info(row_caption, row_data);

			prog_get_downloadedMems_data(window.sub_menu);
			
			// Scroll to a particular element on the page
			var elem_id = $("article#programs ul#this-prog li#mem-list").attr("id");
			goto_elem(elem_id);
		}
		
		return false;
	});
			
	// REMOVE NAMES FROM A PROGRAM
	$("article#programs ul#this-prog li#prog-info div span ul.cell-data li:nth-child(2) a").click(function(){
		var program_index = $(this).attr("prog");
		var participant_index = $(this).attr("id");
		var indexes = window.index_levels[0];
		var sel_prog = window.compose_prog[1][indexes[1]][0][indexes[2]];
		
		if(confirm("Are you sure?")){
			// If the value is just one, simply set the 0th index to ""
			if(sel_prog[0][1][program_index].length == 1){
				window.compose_prog[1][indexes[1]][0][indexes[2]][0][1][program_index][0] = "";
				window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][program_index][0] = "";
			}else{
				window.compose_prog[1][indexes[1]][0][indexes[2]][0][1][program_index].splice(participant_index, 1);
				window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][program_index].splice(participant_index, 1);
			}
			
			window.index_levels[0][3] = $(this).attr("prog");
			data_cell_display();
			// Raw html data
			$("article#programs ul#this-prog li#add-mem-data").html(save_occupants_html());
			display_cell_info(row_caption, row_data);

			prog_get_downloadedMems_data(window.sub_menu);
	
			$("article#programs ul#this-prog li#add-mem-data li:nth-child(6) input").click(function(){
				save_occupants_data();
			});
		}
		
		return false;
	});
}

function prog_resetOn_tabSwitch(){
	$("li#list-bind #bind-filter").prop('checked', '');
	$("li#list-bind a").css("display", "none");
	$("#list-search").val("");
	$("#age-from").val("");
	$("#age-to").val("");
	$("#list-id #id").val("");
}
			
function remove_program(selector){
	selector.click(function(){
		//alert("Okay, I got it.."+$(this).attr("id"));
		window.index_levels[0][2] = $(this).attr("id");
		window.index_levels[1] = 2;
		if(confirm("Are you sure..?")){
			window.prog_view_type = "prog_set_page_action_3";
			programs_controls([window.index_levels, [""], 1], "new");
		}
		
		return false;
	});
}

function display_cell_info(row_caption, row_data){
	var cell_info = "<div>Cell No.: ";
	cell_info += Number(window.index_levels[0][3])+1;
	cell_info += "<br />Activity: ";
	cell_info += row_caption[window.index_levels[0][3]].toUpperCase();
	cell_info += "</div>";
	cell_info += "<div>";
	var prog_data_exist = (row_data[window.index_levels[0][3]].length == 1 && row_data[window.index_levels[0][3]][0] == "") ? false : true;
	if(prog_data_exist){
		for(var j=0; j<row_data[window.index_levels[0][3]].length; j++){
			var name = row_data[window.index_levels[0][3]][j][1];
			var cont = row_data[window.index_levels[0][3]][j][2];
			cell_info += "<br />";
			cell_info += "Name: ";
			cell_info += name+", ";
			cell_info += "Contact: 0";
			cell_info += cont;
		}
	}
	cell_info += "</div>";
	$("article#programs ul#this-prog li#cell-info").html(cell_info);
}

function other_days_prog_set(mode, index){
	//var arbitrary = [[["Opening Remarks", "Introduction", "Discussions", "Closing Remarks", "Benediction"], [[""], [""], [""], [""], [""]], [[[""], [""], [""], [""], [""]]]], ""];
	//window.compose_prog[1][0][0][0] = arbitrary;
	
	// ONLY FOR CONSTRAIN, APPLIES ON ALL DAYS SIMOULTANEOSLY
	if(window.compose_prog[1].length > 0){
		//if(window.prog_state[0] == 1){
			for(var i=0; i<window.compose_prog[1].length; i++){
				// Each Day: window.compose_prog[1][i]
				// Day Data: window.compose_prog[1][i][0], [1]'day theme', [2]'day date'
				var each_day = window.compose_prog[1][i];
				var day_data = each_day[0];
				var d_d_exist_1 = (day_data.length > 0) ? true : false;
				var d_d_exist_2 = (day_data.length == 1 && day_data[0] == "") ? false : true;
				if(d_d_exist_1 && d_d_exist_2){
					for(var j=0; j<day_data.length; j++){
						// Each Prog: day_data[j]
						// Prog Data: day_data[j][0], [1]'name/desc'
						// Activities: day_data[j][0][0], [1]'data', [2][0]'sms'
						var this_prog = day_data[j];
						/*if(mode == 0){
							for(var k=0; k<this_prog[0][0].length; k++){
								if(this_prog[0][1][k].length == 0){
									window.compose_prog[1][i][0][j][0][1][k][0] = "";
									window.compose_prog[1][i][0][j][0][2][0][k][0] = "";
								}
							}
						}*/
						// And constrain on
						if(mode == 2 && window.prog_state[0] == 1){
							window.compose_prog[1][i][0][j][0][0].splice(index, 1);
							window.compose_prog[1][i][0][j][0][1].splice(index, 1);
							window.compose_prog[1][i][0][j][0][2][0].splice(index, 1);
						}
						// And constrain on
						if(mode == 3 && window.prog_state[0] == 1){
							if(window.e_a.length != this_prog[0][0].length){
								for(var k=this_prog[0][0].length; k<window.e_a.length; k++){
									window.compose_prog[1][i][0][j][0][0][this_prog[0][0].length] = window.e_a[k];
									window.compose_prog[1][i][0][j][0][1][this_prog[0][1].length] = [""];
									window.compose_prog[1][i][0][j][0][2][0][this_prog[0][2][0].length] = [""];
								}
							}else{
								for(var k=0; k<window.e_a.length; k++){
									window.compose_prog[1][i][0][j][0][0][k] = window.e_a[k];
								}
							}
						}
						if(mode == 4 && window.prog_state[0] == 1){
							var data_count=[[], []], data_content=this_prog[0][1];
							for(var k=0; k<data_content.length; k++){
								if(data_content[k].length == 1 && data_content[k][0] == ""){
									data_count[0][data_count[0].length] = 0;
									data_count[1][data_count[1].length] = k;
								}else{
									data_count[0][data_count[0].length] = 1;
									data_count[1][data_count[1].length] = k;
								}
							}
							
							if(val_exist(1, data_count[0])){
								for(var k=0; k<data_count[0].length; k++){
									if(data_count[0][k] == 1){
										var this_act = this_prog[0][0][data_count[1][k]];
										var this_data = this_prog[0][1][data_count[1][k]];
										var this_date = window.compose_prog[1][i][2][0][0];
										//if(this_data.length > 0){
											for(var l=0; l<this_data.length; l++){
												var name = this_data[l][1];
												
												var text = "Hello "+name;
												text += ", from ";
												text += (window.day_gen_info[1] == "") ? "Nkabom Ye" : window.day_gen_info[1];
												text += "; you have "+this_act.toUpperCase();
												//text += " coming up on "+this_date;
												text += " to do on "+this_date;
												//if(window.day_gen_info[2] != ""){
												if(window.compose_prog[1][i][1] != ""){
													text += "; "+window.compose_prog[1][i][1];
												}
												if(window.compose_prog[1][i][0][j][1] != ""){
													text += "; "+window.compose_prog[1][i][0][j][1];
												}
												text += ".";
												
												
												window.compose_prog[1][i][0][j][0][2][0][data_count[1][k]][l][1] = text;
												window.compose_prog[1][i][0][j][0][2][0][data_count[1][k]][l][2] = text;
											}
										//}
									}
								}
							}
						}
					}
				}/*else{
					window.compose_prog[1][i][0] = [""];
				}*/
			}
		//}
		
		// Constrain off
		if(window.prog_state[0] == 0){
			var indexes = window.index_levels[0];
			var sel_index = window.compose_prog[1][indexes[1]];
			if(sel_index[0].length >= 1 && sel_index[0][0] != ""){
				var this_prog = sel_index[0][indexes[2]];
			//console.log(indexes);
			//console.log(this_prog);
				
				if(mode == 2){
					window.compose_prog[1][indexes[1]][0][indexes[2]][0][0].splice(index, 1);
					window.compose_prog[1][indexes[1]][0][indexes[2]][0][1].splice(index, 1);
					window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0].splice(index, 1);
				}
					
				if(mode == 3){
					if(window.e_a.length != this_prog[0][0].length){
						for(var k=this_prog[0][0].length; k<window.e_a.length; k++){
							window.compose_prog[1][indexes[1]][0][indexes[2]][0][0][this_prog[0][0].length] = window.e_a[k];
							window.compose_prog[1][indexes[1]][0][indexes[2]][0][1][this_prog[0][1].length] = [""];
							window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][this_prog[0][2][0].length] = [""];
						}
					}else{
						for(var k=0; k<window.e_a.length; k++){
							window.compose_prog[1][indexes[1]][0][indexes[2]][0][0][k] = window.e_a[k];
						}
					}
				}
				
				// SMS
				if(mode == 4){
					var data_count=[[], []], data_content=this_prog[0][1];
					for(var k=0; k<data_content.length; k++){
						// If no occupant
						if(data_content[k].length == 1 && data_content[k][0] == ""){
							data_count[0][data_count[0].length] = 0;
							data_count[1][data_count[1].length] = k;
							
						// If occupants are assigned to an activity
						}else{
							data_count[0][data_count[0].length] = 1;
							data_count[1][data_count[1].length] = k;
						}
					}
					
					// Work on found occupants
					if(val_exist(1, data_count[0])){
						for(var k=0; k<data_count[0].length; k++){
							if(data_count[0][k] == 1){
								var this_act = this_prog[0][0][data_count[1][k]];
								var this_data = this_prog[0][1][data_count[1][k]];
								var this_date = window.compose_prog[1][indexes[1]][2][0][0];
								//if(this_data.length > 0){
									for(var l=0; l<this_data.length; l++){
										var name = this_data[l][1];
										
										var text = "Hello "+name;
										text += ", from ";
										text += (window.day_gen_info[1] == "") ? "Nkabom Ye" : window.day_gen_info[1];
										text += "; you have "+this_act.toUpperCase();
										//text += " coming up on "+this_date;
										text += " to do on "+this_date;
										//if(window.day_gen_info[2] != ""){
										if(window.compose_prog[1][indexes[1]][1] != ""){
											text += "; "+window.compose_prog[1][indexes[1]][1];
										}
										if(window.compose_prog[1][indexes[1]][0][indexes[2]][1] != ""){
											text += "; "+window.compose_prog[1][indexes[1]][0][indexes[2]][1];
										}
										text += ".";
										
										
										window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][data_count[1][k]][l][1] = text;
										window.compose_prog[1][indexes[1]][0][indexes[2]][0][2][0][data_count[1][k]][l][2] = text;
									}
								//}
							}
						}
					}
				}
			}
		}
		
		if(mode == 2){
			window.e_a.splice(index, 1);
		}
		if(mode == 3){
			other_days_prog_set(4, 0);
		}
	}
}

function find_member(id){
	var data = [];
	for(var i=0; i<window.prog_store_data.length; i++){
		if(window.prog_store_data[i].id == id){
			data = window.prog_store_data[i];
		}
	}
	
	return data;
}