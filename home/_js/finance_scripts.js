// JavaScript Document


// [Data[Accounts[], Entries[]], Ids[0'sel_account', 0'sel_entry', 0'sel_year', 0'sel_month'], [0'ajax_action'], [entry_type'0 withdraw/1 deposit', account'has an id', action_type'1 fig / 0 denom'], Auth_U[], 0/1'reset']
var general_data = [[[], [], []], [0, 0, [["", -1], ["", -1]]], [0], [1, 1, 2], [[], [0, 0]], [0, ["", 0]]];
var caution_arr = ["The Date cannot be left empty.", "This Account has no entry. You can add entry below.", "There's something wrong with the amount you entered.", "Account Name cannot be left empty.", "No Account was found. Please click on the Accounts tab to manage accounts.", "Not enough balance to cover this.", "This Entry is empty. Cannot save an empty Entry.", "Sorry, only the Admin is authorized to perform this action."];

// [Entry_Controls[Percentages 0/1'Off/On', Denomination 0/1'Off/On', Figures 0/1'Off/On'], [[Figure[], Denomination[], Percentage[]], [By Members]]]
// Random Entry[Controls[[Sel_Tab, Sel_Entry], Operator], data[]]
// Extra Controls[States[Page[], Transaction[]], "Comment", "Date"]
var entry_mode_data = [[[[0, 0, 0], 0], [[[0, 0], [[], []], []], []]], [[[1, 0], 0], []], [[[], [1, 1, 2]], "", ""]];

var fin_main_menu;
var fin_sub_menu;
// Label: ID, Name, Group ID, Name, Page Request: ID, Name eg. view/backsliding
var fin_sel_label = [0, "", 0, "", 0, ""];

var fin_store_data = [[], []];

var some_global_val = [1, 7, "", 5];

$(document).ready(function(){
	//var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	var tab_data = navOn_pageLoad();
	window.fin_main_menu = tab_data[0];
	window.fin_sub_menu = tab_data[1];
	window.fin_sel_label = tab_data[2];
	window.entry_mode_data[2][0][0] = [0, "all", 0, "all", 0, ""];
	
	fin_get_downloadedMems_data();
	fin_getAll_downloadedMems_data();
	
	$("article#finance li#new-entry section#one h3#one").html(sel_label_tab(window.fin_sel_label));
	$("article#finance .memList_mode").change(function(){
		var tab_data = navOn_pageLoad();
		window.fin_main_menu = tab_data[0];
		window.fin_sel_label = tab_data[2];
		window.fin_sub_menu = tab_data[1];
		
		window.entry_mode_data[0][1][1] = [];
		$("article#finance li#new-entry section#one h3#one").html(sel_label_tab(window.fin_sel_label));
		
		fin_get_downloadedMems_data();
	});
	$("article#finance .list_members").click(function(){
		var tab_data = navOn_pageLoad();
		window.fin_main_menu = tab_data[0];
		window.fin_sub_menu = tab_data[1];
		window.fin_sel_label = tab_data[2];
		
		window.entry_mode_data[0][1][1] = [];
		$("article#finance li#new-entry section#one h3#one").html(sel_label_tab(window.fin_sel_label));
		
		fin_get_downloadedMems_data();
	});
	
	// DEFAULT TAB
	$("article#finance section#universal-tabs a").removeClass("selected");
	var sel_tab_num = 1;
	$("article#finance section#universal-tabs a:nth-child("+sel_tab_num+")").addClass("selected");
	$("article#finance ul#universal-data li.universal-data:nth-child("+sel_tab_num+")").css("display", "block");
	
	//	&&&&&&&&&&&&&	ERROR MESSAGE CHECKER	&&&&&&&&&&&&&	//
	var elem_exist = 0;
	$("article#finance li#new-entry section#two div").find("div").each(function(){
		elem_exist = 1;
	});
	if(elem_exist == 0){
		$("article#finance li#new-entry section#two").css("display", "none");
	}
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
	process_data(["", [0, 0]], "1");
	process_data([[""], 0], "2");
	
	$("article#finance section#universal-tabs a").click(function(){
		
		// Switching of Universal Data or Body corresponding to selected Tab is done in main JS
		
		let account = [false, ""];
		if($(this).index() == 0){
			account[1] = $("article#finance li#new-entry section#one ul#two li#two select");
			account[0] = true;
		}
		if($(this).index() == 1){
			account[1] = $("article#finance li#all-entries section#one div#one select");
			account[0] = true;
			
			window.general_data[1][2][0][1] = Number($("article#finance li#all-entries").find("section#two ul#one li#one a.selected").attr("id")); // Year
			window.general_data[1][2][1][1] = Number($("article#finance li#all-entries").find("section#two ul#one li#two a.selected").attr("id")); // Month
		}
		if(account[0]){
			let sel_acc = account[1].val();
			window.general_data[3][1] = Number(sel_acc);
			window.general_data[1][0] = Number(sel_acc);
		}
		
		if($(this).index() == 0){ // New Entry
			$("article#finance li#new-entry section#five span#two.approvals").css("display", "none");
			
			display_currencies(0, []);
			timeline_processor(1, []);
			
			if(window.general_data[4][0][2][1] > 0 && window.general_data[4][0][2][1] < 3){ // Approval
				window.general_data[4][0][2][1] = 3;
				process_accounts([], 3);
			}
		}
		
		if($(this).index() == 1){ // All Entries
			//window.general_data[3][1] = 0; // Account
			timeline_processor(2, []);
		}
		if(window.general_data[4][0][2][1] > 0 && window.general_data[4][0][2][1] < 3){ // Approval
			window.general_data[4][1][0] = 0;
			window.general_data[4][0][2][1] = 3;
			
			/* //if(window.general_data[5][0] == 1){
				reset_data();
				window.general_data[5][0] = 0;
			//}
			window.general_data[3][1] = 0; // Account
			timeline_processor(1, []); */
			
			process_accounts([], 3);
		}
		
		if($(this).index() == 4){ // All Entries
			stats_processor([]);
		}
	});
	
	
	// &&&&&&&&&&&&&&&	CUSTOM OR RANDOM Entry	&&&&&&&&&&&&&&&	//
	$("article#finance li#new-entry div#sel-entry-type input").change(function(){
		if(window.general_data[5][0] == 1){
			reset_data();
			window.general_data[5][0] = 0;
		}
		if($(this).val() == 1){
			$("article#finance li#new-entry div#custom-entry").css("display", "block");
			$("article#finance li#new-entry div#random-entry").css("display", "none");
		}else{
			$("article#finance li#new-entry div#custom-entry").css("display", "none");
			$("article#finance li#new-entry div#random-entry").css("display", "block");
		}
	});
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
	
	
	var desc_action = $("article#finance li#new-entry section#one ul#one li#two span");
	var entry_type = $("article#finance li#new-entry section#one ul#two li#one select");
	var desc_txt = (entry_type.val() == 1) ? "into" : "from";
	desc_action.text(desc_txt+":");
	window.general_data[3][0] = Number($("article#finance li#new-entry section#one ul#two li#one select").val());
	window.general_data[3][2] = Number($("article#finance li#new-entry section#one ul#two li#three select").val());
	
	
	
	$("article#finance li#new-entry section#four div#one span a").change(function(){
		$("article#finance li#new-entry section#five span#two.approvals").css("display", "none");
		$("article#finance li#new-entry section#five h2").css("display", "none");
	});
	$("article#finance li#new-entry section#one ul#two li select, article#finance li#new-entry section#four div#one span input[type=text]").change(function(){
		$("article#finance li#new-entry section#five span#two.approvals").css("display", "none");
		$("article#finance li#new-entry section#five h2").css("display", "none");
	});
	// Entry Type Selection: Deposit/Withdrawal
	$("article#finance li#new-entry section#one ul#two li#one select").change(function(){
		var desc_txt = ($(this).val() == 1) ? "into" : "from";
		desc_action.text(desc_txt+":");
		
		window.general_data[3][0] = Number($(this).val());
		
		display_currencies(0, []);
		timeline_processor(1, []);
	});
	// Account Selection
	$("article#finance li#new-entry section#one ul#two li#two select").change(function(){
		window.general_data[3][1] = Number($(this).val());
		window.general_data[1][0] = Number($(this).val());
		
		window.entry_mode_data[0][1][0][0] = [0, 0]; // Clear Percentage
		for(var i=0; i<window.entry_mode_data[0][1][0][1][0].length; i++){ // Clear Denomination operand
			window.entry_mode_data[0][1][0][1][1][i] = 0;
		}
		window.entry_mode_data[0][1][0][2] = []; // Clear Figures
		
		if(window.general_data[2][0] == 1){ // When in Change mode
			window.general_data[2][0] = 0;
			window.general_data[4][1][0] = 0;
			window.general_data[4][0][2][1] = 3;
			
			/* //if(window.general_data[5][0] == 1){
				reset_data();
				window.general_data[5][0] = 0;
			//}
			window.general_data[3][1] = 0; // Account */
			
			process_accounts([], 3);
		}else{
			display_currencies(0, []);
			timeline_processor(1, []);
		}
	});
	// Transaction In: Figures/Denomination/Percentage
	$("article#finance li#new-entry section#one ul#two li#three select").change(function(){
		$("article#finance li#new-entry section#four div#one span#one span").css("display", "none");
		if($(this).val() == 2){
			$("article#finance li#new-entry section#four div#one span#one").css("display", "block");
			$("article#finance li#new-entry section#four div#one span#two").css("display", "none");
		}
		if($(this).val() == 1){
			$("article#finance li#new-entry section#four div#one span#one span").css("display", "inline-block");
			$("article#finance li#new-entry section#four div#one span#one").css("display", "block");
			$("article#finance li#new-entry section#four div#one span#two").css("display", "none");
		}
		if($(this).val() == 0){
			$("article#finance li#new-entry section#four div#one span#one").css("display", "none");
			$("article#finance li#new-entry section#four div#one span#two").css("display", "block");
		}
		
		window.general_data[3][2] = Number($(this).val());
		display_currencies(0, []);
		timeline_processor(1, []);
	});
	
	// Date: Checkbox
	$("article#finance li#new-entry section#three div.date-action:nth-child(2) input").change(function(){
		$(this).closest("section#three").find("div.date-action:nth-child(1) span:nth-child(1)").css("display", "block");
		$(this).closest("section#three").find("div.date-action:nth-child(1) span:nth-child(2)").css("display", "none");
		required_box(1, [$("article#finance li#new-entry section#three div.date-action:nth-child(1) span:nth-child(2) input"), $("article#finance li#new-entry section#two")], 0);
		if($(this).prop("checked")){
			$(this).closest("section#three").find("div.date-action:nth-child(1) span:nth-child(1)").css("display", "none");
			$(this).closest("section#three").find("div.date-action:nth-child(1) span:nth-child(2)").css("display", "block");
		}
	});
	// Date: Input
	$("article#finance li#new-entry section#three div.date-action:nth-child(1) span:nth-child(2) input").change(function(){
		if($(this).val() == ""){
			// Caution is on index 0
			required_box(0, [$(this), $("article#finance li#new-entry section#two")], 0);
		}else{
			required_box(1, [$(this), $("article#finance li#new-entry section#two")], 0);
		}
	});
	
	
	//$("article#finance li#new-entry section#four div#one span input[type=text]").keyup(function(event){
	$("article#finance li#new-entry section#four div#one span input").keyup(function(event){
		if(window.general_data[5][0] == 1){
			reset_data();
			window.general_data[5][0] = 0;
		}
		if(event.key == "Enter"){
			let valid_box = ($(this).attr("type") == "text") ? true : false;
			let amount = (valid_box) ? $(this) : $(this).closest("span#two").find("input[type=text]");
			//var entry_options = window.general_data, currency = digit_input_filter($(this));
			var entry_options = window.general_data, currency = digit_input_filter(amount);
			if($(this).closest("span").attr("id") == "one"){
				if(currency[0]){
					if(entry_options[3][2] == 2){ // Figure mode
						// Prepare for display
						var entry_opt_append = window.entry_mode_data[0][1][0][2].length;
						window.entry_mode_data[0][1][0][2][entry_opt_append] = currency[1];
					}
					if(entry_options[3][2] == 1){ // Denomination mode
						// Save New Denomination Preset
						var append = entry_options[0][0][2][0].length;
						window.general_data[0][0][2][0][append] = currency[1];
						
						// Prepare for display
						var entry_opt_append = window.entry_mode_data[0][1][0][1][0].length;
						window.entry_mode_data[0][1][0][1][0][entry_opt_append] = window.general_data[0][0][2][0][append];
						window.entry_mode_data[0][1][0][1][1][entry_opt_append] = 0;
					}
					
					$(this).val("").focus();
					display_currencies(0, []);
					timeline_processor(1, []);
				}
			}else{
				if(currency[0]){
					var percentage = Number($(this).closest("span#two").find("input[type=number]").val());
					if(percentage > 100){
						percentage = 100;
						$(this).closest("span#two").find("input[type=number]").val(percentage);
					}
					
					window.entry_mode_data[0][1][0][0] = [percentage, currency[1]];
					display_currencies(0, []);
					timeline_processor(1, []);
				}
			}
		}
	});
	$("article#finance li#new-entry section#four div#one span a").click(function(){
		var entry_options = window.general_data, currency = digit_input_filter($(this).closest("span").find("input[type=text]"));
		if(window.general_data[5][0] == 1){
			reset_data();
			window.general_data[5][0] = 0;
		}
		if($(this).closest("span").attr("id") == "one"){
			if(currency[0]){
				if(entry_options[3][2] == 2){ // Figure mode
					// Prepare for display
					var entry_opt_append = window.entry_mode_data[0][1][0][2].length;
					window.entry_mode_data[0][1][0][2][entry_opt_append] = currency[1];
				}
				if(entry_options[3][2] == 1){ // Denomination mode
					// Save New Denomination Preset
					var append = entry_options[0][0][2][0].length;
					window.general_data[0][0][2][0][append] = currency[1];
					
					// Prepare for display
					var entry_opt_append = window.entry_mode_data[0][1][0][1][0].length;
					window.entry_mode_data[0][1][0][1][0][entry_opt_append] = window.general_data[0][0][2][0][append];
					window.entry_mode_data[0][1][0][1][1][entry_opt_append] = 0;
				}
				
				$(this).closest("span#one").find("input").val("").focus();
				display_currencies(0, []);
				timeline_processor(1, []);
			}
		}else{
			if(currency[0]){
				var percentage = Number($(this).closest("span#two").find("input[type=number]").val());
				if(percentage > 100){
					percentage = 100;
					$(this).closest("span#two").find("input[type=number]").val(percentage);
				}
				
				window.entry_mode_data[0][1][0][0] = [percentage, currency[1]];
				display_currencies(0, []);
				timeline_processor(1, []);
			}
		}
		
		return false;
	});
	
	// SAVE NEW/CHANGED ENTRY
	$("article#finance li#new-entry section#six span#one input[type=button]").click(function(){
		var selector_init = "article#finance li#new-entry section#three ";
		
		// FOR DATE
		var date = $(selector_init+"div.date-action:nth-child(1) span:nth-child(1)").attr("id");
		// When custom was selected
		if($(selector_init+"div.date-action:nth-child(2) input").prop("checked")){
			// Cannot be left empty
			if($(selector_init+"div.date-action:nth-child(1) span:nth-child(2) input").val() == ""){
				// Caution is on index 0
				required_box(0, [$(selector_init+"div.date-action:nth-child(1) span:nth-child(2) input"), $("article#finance li#new-entry section#two")], 0);
			}else{
				required_box(1, [$(selector_init+"div.date-action:nth-child(1) span:nth-child(2) input"), $("article#finance li#new-entry section#two")], 0);
				date = $(selector_init+"div.date-action:nth-child(1) span:nth-child(2) input").val();
			}
		}
		
		
		var entry_state = [1, 1, 1, 1];
		var group_controls = window.entry_mode_data[0][0][0];
		var indiv_controls = window.entry_mode_data[0][0][1];
		var group_data = window.entry_mode_data[0][1][0];
		var indiv_data = window.entry_mode_data[0][1][1];
		var extra_data = window.entry_mode_data[2];
		var entry_controls = extra_data[0][1];
		if(indiv_controls == 0){ // Individuals
			entry_state[3] = 0;
		}
		if(group_controls[0] == 0){ // Percentage
			entry_state[0] = 0;
		}
		if(group_controls[1] == 0){ // Denominations
			entry_state[1] = 0;
		}
		if(group_controls[2] == 0){ // Figures
			entry_state[2] = 0;
		}
		if(indiv_controls == 0){ // Figures
			entry_state[3] = 0;
		}
		
					//console.log(window.entry_mode_data[2][0][0]);
		window.entry_mode_data[2][0][0] = window.fin_sel_label;
		window.entry_mode_data[2][0][1] = window.general_data[3];
		window.entry_mode_data[2][1] = date;
		window.entry_mode_data[2][2] = $("article#finance li#new-entry section#one textarea").val();
		if(val_exist(1, entry_state)){
			$(this).removeClass("play-loader-shorter").addClass("play-loader-infinite");
			for(let i=0; i<window.entry_mode_data[0][1][1].length; i++){
				if(typeof window.entry_mode_data[0][1][1][i][0] === "object"){
					window.entry_mode_data[0][1][1][i][0] = window.entry_mode_data[0][1][1][i][0][0];
				}
			}
			
			var this_arr = treat_empty_arrs(window.entry_mode_data, true);
			
			var mode = (window.general_data[2][0] == 1) ? 2 : 1; // Change/New mode
			window.general_data[5][1][0] = "article#finance li#new-entry section#five";
			
			process_data([[window.entry_mode_data, [window.general_data[1], window.general_data[3]]], mode], "2");
			var reset_data = [[[[0, 0, 0], 0], [[[0, 0], [[], []], []], []]], [[[1, 0], 0], []], [[[], [1, 1, 2]], "", ""]];
			
			required_box(1, [$("article#finance li#new-entry section#six"), $("article#finance li#new-entry section#two")], 6);
			
			// Turn the reset control on
			window.general_data[5][0] = 1;
			display_currencies(1, reset_data);
			timeline_processor(1, []);
		}else{
			required_box(0, [$("article#finance li#new-entry section#six"), $("article#finance li#new-entry section#two")], 6);
		}
	});
	
	$("article#finance li#new-entry section#six span#two input[type=button]").click(function(){
		window.general_data[4][0][2][1] = 3;
		process_accounts([], 3);
	});
	
	$("article#finance li#new-entry section#six span#three input[type=button]").click(function(){
		if(window.general_data[4][0][2][1] > 0){
			if(window.general_data[4][0][2][1] != 1){
				$(this).removeClass("play-loader-shorter").addClass("play-loader-infinite");
				window.general_data[4][0][2][1] = 1;
			}
			/* window.general_data[4][1][1] += 1;
			if(window.general_data[4][1][1] == 2){
				window.general_data[4][1][1] = 0;
			} */
			if(window.general_data[4][1][0] > 0){
				window.general_data[4][1][0] = 2;
			}
			window.general_data[5][1][1] = 0;
			
			//console.log(window.general_data[4][1][0]);
			window.general_data[5][1][0] = "article#finance li#new-entry section#five";
			
			process_data([[window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]], 3], "2");
			//process_accounts([], 3);
		}
	});
	
	
	
	
	// INDIVIDUAL EXPAND
	$("article#finance li#new-entry section#seven h3#one").click(function(){
		var gen_info_height = 110, mode;
		if(!$(this).is(".open")){
			$(this).addClass("open").html("Transact By Group");
			$(this).closest("section").find("ul").show("slow");
			gen_info_height = $("article#finance li#new-entry section#seven ul").height() + 110;
		}else{
			$(this).removeClass("open").html("Transact By Individual");
		}
		
		/* $("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").each(function(){
			var individual_arr_len = window.entry_mode_data[0][1][1].length;
			
			for(var i=0; i<individual_arr_len; i++){
				if(window.entry_mode_data[0][1][1][i][0] == $(this).attr("id")){
					individual_data($(this).attr("id"), $(this).find("aside.two div.one"));
				}
			}
		}); */
		
		display_currencies(0, []);
		timeline_processor(1, []);
		
		$("article#finance li#new-entry section#seven").stop().animate( {'height': gen_info_height+"px"}, "slow" );
	});
	//	############################################################	//
	
	//	############################################################	//
	$("article#finance li#new-entry div#random-entry a#add-new-coll").click(function(){
		
		if(window.entry_mode_data[1][1].length == 0){
			//window.entry_mode_data[1][1][window.entry_mode_data[1][1].length] = ["Random", [["Area Week", [[[0, 0], 0]]]]];
			window.entry_mode_data[1][1][window.entry_mode_data[1][1].length] = ["", [["", []]]];
		}else{
			//var existing_data = window.entry_mode_data[1][1], new_data = [["", [["", [[[0, 0], 0]]]]]];
			var existing_data = window.entry_mode_data[1][1], new_data = [["", [["", []]]]];
			//window.entry_mode_data[1].length = 0;
			
			for(var i=0; i<existing_data.length; i++){
				new_data[new_data.length] = existing_data[i];
				//console.log(existing_data[i]);
			}
			window.entry_mode_data[1][1] = new_data;
		
		}
		
		var structure = "";
		for(var i=0; i<window.entry_mode_data[1][1].length; i++){
			structure += "<a id='"+(i+1)+"' href='#'>";
			structure += (window.entry_mode_data[1][1][i][0] == "") ? "This Entry" : window.entry_mode_data[1][1][i][0];
			structure += "</a>";
		}
		$("article#finance li#new-entry div#random-entry div#collection-tab").html(structure);
		
		window.entry_mode_data[1][0][0][0] = 1;
		window.entry_mode_data[1][0][1] = 0;
		$("article#finance li#new-entry div#random-entry div#collection-tab a").removeClass("selected");
		$("article#finance li#new-entry div#random-entry div#collection-tab a:nth-child("+window.entry_mode_data[1][0][0][0]+")").addClass("selected");
		
		random_entry();
	
		$("article#finance li#new-entry div#random-entry div#collection-tab a").click(function(){
			$("article#finance li#new-entry div#random-entry div#collection-tab a").removeClass("selected");
			$(this).addClass("selected");
			
			$("article#finance li#new-entry div#random-entry ul#collection-set li.collection").removeClass("selected").css("display", "none");
			$("article#finance li#new-entry div#random-entry ul#collection-set li.collection:nth-child("+$(this).attr("id")+")").addClass("selected").css("display", "block");
			
			window.entry_mode_data[1][0][0][0] = $(this).attr("id");
			
			random_entry();
			
			return false;
		});
		
		return false;
	});
	//	############################################################	//
	
	//	############################################################	//
	//	############################################################	//
	
	
	
	
	// ONLY FOR ACCOUNTS
	var caution_call = $("article#finance li#accounts section:nth-child(2) div#caution");
	
	elem = $("article#finance li#accounts section:nth-child(2) input[type=text]");
	$("article#finance li#accounts section:nth-child(2) input[type=button]").click(function(){
		var account_name = $("article#finance li#accounts section:nth-child(2) input[type=text]");
		// FILTER NAME TO REMOVE SPECIAL CHARACTERS
		if(account_name.val() == ""){
			// Caution is on index 3
			//caution_call.text(caution_arr[3]).css("display", "block");
			//$("article#finance li#accounts section:nth-child(2) input[type=text]").addClass('invalid').focus();
			required_box(0, [elem, caution_call], 3);
		}else{
			if($(this).attr("id") == "new-account"){
				window.general_data[2][0] = 1;
			}
			if($(this).attr("id") == "change-account"){
				window.general_data[2][0] = 2;
			}/* else{ */
				if(window.general_data[2][0] == 1){
					// 1 New
					process_data([account_name.val(), [window.general_data[1][0], window.general_data[2][0]]], "1");
					window.general_data[1][0] = 0;
					window.general_data[2][0] = 0; // Close/Remove
				}
				
				if(window.general_data[2][0] == 2){
					var mess = "By Renaming this Account, it will have a completely new Identity, but information saved to it will be available.";
					mess += "<br /><br />Do you want to proceed??";
					prompt_box(mess, "", "", false);
					
					$(".promt_me").click(function(){
						if(window.prompt_state){
							// 2 change
							process_data([account_name.val(), [window.general_data[1][0], window.general_data[2][0]]], "1");
							window.general_data[1][0] = 0;
							window.general_data[2][0] = 0; // Close/Remove
							
							//$("article#finance li#accounts section:nth-child(2) input[type=text]").removeClass('invalid');
							//required_box(1, [elem, caution_call], 3);
							
							var parent_container = $("article#finance li#accounts section:nth-child(1)");
							parent_container.find("div").css("display", "none");
							parent_container.find("div:nth-child(1)").css("display", "block");
							$("article#finance li#accounts section:nth-child(2) input[type=button]").css("display", "none");
							$("article#finance li#accounts section:nth-child(2) input[type=button]#new-account").css("display", "inline-block");
							$("article#finance li#accounts section:nth-child(2) input[type=text]").val("");
							
							window.prompt_state = false;
						}
					});
				}
					
				required_box(1, [elem, caution_call], 3);
				account_name.val("");
			//}
			//console.log(window.general_data);
		}
	});
	$("article#finance li#accounts section:nth-child(2) input[type=text]").keyup(function(){
		//$(this).removeClass('invalid');
		required_box(1, [$(this), caution_call], 3);
		if($(this).val() == ""){
			// Caution is on index 3
			caution_call.text(caution_arr[3]).css("display", "block");
			//$(this).addClass('invalid');
			required_box(0, [$(this), caution_call], 3);
		}else{
			caution_call.css("display", "none");
		}
	}).blur(function(){
		//caution_call.css("display", "none");
		//$(this).removeClass('invalid');
		required_box(1, [$(this), caution_call], 3);
	});
	
	$("article#finance li#accounts section:nth-child(1) div:nth-child(2) a").click(function(){
		var parent_container = $(this).closest("section");
		parent_container.find("div").css("display", "none");
		parent_container.find("div:nth-child(1)").css("display", "block");
		$("article#finance li#accounts section:nth-child(2) input[type=button]").css("display", "none");
		$("article#finance li#accounts section:nth-child(2) input[type=button]#new-account").css("display", "inline-block");
		$("article#finance li#accounts section:nth-child(2) input[type=text]").val("");
		
		window.general_data[1][0] = 0;
		window.general_data[2][0] = 0;
		
		return false;
	});
});

function reset_data(){
	window.entry_mode_data = [[[[0, 0, 0], 0], [[[0, 0], [[], []], []], []]], [[[1, 0], 0], []], [[[], [1, 1, 2]], "", ""]];
	random_entry();  // Random Entry
}

function random_entry(){
	var structure = "";
	for(var i=0; i<window.entry_mode_data[1][1].length; i++){
		structure += "<li id='"+i+"' class='collection'>";
			structure += "<div class='coll-name'>";
				structure += "<input type=='text' class='txt-fieldsShort' style='width: 450px;' placeholder='";
				structure += (window.entry_mode_data[1][1][i][0] == "") ? "Name this Collection Label.. (Optional)" : "Collection Name: "+window.entry_mode_data[1][1][i][0]+". (Change here..)";
				structure += "' />";
				structure += "<a href='#' class='coll-name-save'>Save</a>";
				structure += "<a href='#' class='coll-name-rem'>Remove Collection</a>";
			structure += "</div>";
			structure += "<div class='coll-add-entry'><a href='#'>Add New Entry</a></div>";
			structure += "<div class='coll-operand select-2-container'>";
				structure += "<select>";
					structure += "<option value=0 ";
					structure += (window.entry_mode_data[1][0][1] == 0) ? "selected" : "";
					structure += ">Add (+)</option>";
					structure += "<option value=1 ";
					structure += (window.entry_mode_data[1][0][1] == 1) ? "selected" : "";
					structure += ">Subtract (-)</option>";
					structure += "<option value=2 ";
					structure += (window.entry_mode_data[1][0][1] == 2) ? "selected" : "";
					structure += ">Multiply (x)</option>";
					structure += "<option value=3 ";
					structure += (window.entry_mode_data[1][0][1] == 3) ? "selected" : "";
					structure += ">Divide (/)</option>";
				structure += "</select>";
			structure += "</div>";
			structure += "<ul class='coll-entry'>";
			for(var j=0; j<window.entry_mode_data[1][1][i][1].length; j++){
				structure += "<li id='"+j+"' class='coll-entry-body'>";
					structure += "<div class='coll-entry-name'>";
						structure += "<span class='figure'>"+(j+1)+".</span>";
						structure += "<input type=='text' class='txt-fieldsShort' placeholder='";
						structure += (window.entry_mode_data[1][1][i][1][j][0] == "") ? "Name your Entry.. (Optional)" : "Entry Name: "+window.entry_mode_data[1][1][i][1][j][0]+". (Change here..)";
						structure += "' />";
					structure += "</div>";
					structure += "<div class='coll-entry-name-links'>";
						structure += "<a href='#'>Save Name</a>";
						structure += "<a href='#'>Reset</a>";
						structure += "<a href='#'>Remove Entry</a>";
					structure += "</div>";
					structure += "<div class='coll-apply-action'>";
						structure += "<div class='coll-apply-action-head'>";
							structure += "<span class='number figure'></span>";
							structure += "<span class='operator figure'></span>";
							structure += "<span class='operand'></span>";
							structure += "<span class='perform'><a href='#'>Add</a></span>";
						structure += "</div>";
						structure += "<ul class='coll-apply-action-body'>";
						for(var k=0; k<window.entry_mode_data[1][1][i][1][j][1].length; k++){
							var operator_type = (window.entry_mode_data[1][1][i][1][j][1][k][1] == 0 || window.entry_mode_data[1][1][i][1][j][1][k][1] == 1) ? true : false;
							var operator = window.entry_mode_data[1][1][i][1][j][1][k][1];
							var number = Number(window.entry_mode_data[1][1][i][1][j][1][k][0][0]);
							var operand = Number(window.entry_mode_data[1][1][i][1][j][1][k][0][1]);
							var mode = window.entry_mode_data[1][1][i][1][j][1][k][1];
							structure += "<li id='"+k+"'>";
								structure += "<span class='figure'>"+(k+1)+".</span>";
								structure += "<span class='figure'>"+filter_currency(window.entry_mode_data[1][1][i][1][j][1][k][0][0])+"</span>";
								structure += "<span class='operator figure'>";
								if(mode == 0){
									structure += "+";
								}
								if(mode == 1){
									structure += "-";
								}
								if(mode == 2){
									structure += "x";
								}
								if(mode == 3){
									structure += "/";
								}
								structure += "</span>";
								structure += "<span class='operand figure'>";
								if(operator_type){
									structure += filter_currency(window.entry_mode_data[1][1][i][1][j][1][k][0][1]);
								}else{
									structure += window.entry_mode_data[1][1][i][1][j][1][k][0][1];
								}
								structure += "</span>";
								structure += "<span class='figure'>=</span>";
								structure += "<span class='figure'>"+filter_currency(sum_2([number, operand], operator))+"</span>";
								structure += "<span><a href='#'>X</a></span>";
							structure += "</li>";
						}
						structure += "<br style='clear: both;' />";
						structure += "</ul>";
					structure += "</div>";
					//structure += "<div class='coll-entry-data'></div>";
				structure += "</li>";
			}
			structure += "<br style='clear: both;' />";
			structure += "</ul>";
		structure += "</li>";
	}
	structure += "<br style='clear: both;' />";
	
	var elem_sel_init = "article#finance li#new-entry div#random-entry ul#collection-set";
	$(elem_sel_init).html(structure);
	$(elem_sel_init+" li.collection").removeClass("selected").css("display", "none");
	$(elem_sel_init+" li.collection:nth-child("+window.entry_mode_data[1][0][0][0]+")").addClass("selected").css("display", "block");
		
	$(elem_sel_init+" li.collection.selected div.coll-name a.coll-name-save").click(function(){
		var label = $(this).closest("div.coll-name").find("input").val(), sel_coll = $(this).closest("li.collection"), i = sel_coll.attr("id"), j = sel_coll.find("ul.coll-entry li.coll-entry-body.active").attr("id");
		if(label != ""){
			window.entry_mode_data[1][1][i][0] = label;
			$("article#finance li#new-entry div#random-entry div#collection-tab a:nth-child("+window.entry_mode_data[1][0][0][0]+")").text(label);
		}
		
		random_entry();
		
		return false;
	});
	
	$(elem_sel_init+" li.collection.selected div.coll-name a.coll-name-rem").click(function(){
		var sel_coll = $(this).closest("li.collection"), i = sel_coll.attr("id");
		//console.log(window.entry_mode_data[1][1][i]);
		window.entry_mode_data[1][1].splice(i, 1);
		//console.log("---------------------------");
		//console.log(i);
		//console.log(window.entry_mode_data[1][1][i]);
		
		var structure = "";
		for(var i=0; i<window.entry_mode_data[1][1].length; i++){
			structure += "<a id='"+(i+1)+"' href='#'>";
			structure += (window.entry_mode_data[1][1][i][0] == "") ? "This Entry" : window.entry_mode_data[1][1][i][0];
			structure += "</a>";
		}
		$("article#finance li#new-entry div#random-entry div#collection-tab").html(structure);
		
		window.entry_mode_data[1][0][0][0] = 1;
		window.entry_mode_data[1][0][1] = 0;
		$("article#finance li#new-entry div#random-entry div#collection-tab a").removeClass("selected");
		$("article#finance li#new-entry div#random-entry div#collection-tab a:nth-child("+window.entry_mode_data[1][0][0][0]+")").addClass("selected");
		
		random_entry();
	
		$("article#finance li#new-entry div#random-entry div#collection-tab a").click(function(){
			$("article#finance li#new-entry div#random-entry div#collection-tab a").removeClass("selected");
			$(this).addClass("selected");
			
			$("article#finance li#new-entry div#random-entry ul#collection-set li.collection").removeClass("selected").css("display", "none");
			$("article#finance li#new-entry div#random-entry ul#collection-set li.collection:nth-child("+$(this).attr("id")+")").addClass("selected").css("display", "block");
			
			window.entry_mode_data[1][0][0][0] = $(this).attr("id");
			
			random_entry();
			
			return false;
		});
		
		return false;
	});
	
	$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-entry-name-links a").click(function(){
		var parent = $(this).closest("li.coll-entry-body"), entry_name = parent.find("div.coll-entry-name input").val(), sel_coll = $(this).closest("li.collection"), i = sel_coll.attr("id"), j = parent.attr("id");
		if($(this).index() == 0){
			window.entry_mode_data[1][1][i][1][j][0] = entry_name;
			
			$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body").removeClass("active");
			parent.addClass("active");
			
			window.entry_mode_data[1][0][0][1] = j;
		}
		if($(this).index() == 1){
			window.entry_mode_data[1][1][i][1][j][1].length = 0;
			
			$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body").removeClass("active");
			parent.addClass("active");
			
			window.entry_mode_data[1][0][0][1] = j;
		}
		if($(this).index() == 2){
			//console.log(window.entry_mode_data[1][1]);
			if(window.entry_mode_data[1][1][i][1].length > 1){
				window.entry_mode_data[1][1][i][1].splice(j, 1);
			
				$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body").removeClass("active");
				parent.addClass("active");
				
				window.entry_mode_data[1][0][0][1] = 0;
			}
		}
			
		random_entry();
		
		return false;
	});
	
	var sel_operator = $(elem_sel_init+" li.collection.selected div.coll-operand select").val();
	var operator = "+", amount_html = "<input type='text' class='txt-fieldsShort' style='width: 100px;' placeholder='0.00' />", digit_html = "<input type='number' min='0' style='width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;' placeholder='0' />", sel_html = amount_html;
	if(sel_operator == 1){
		operator = "-";
		sel_html = amount_html;
	}
	if(sel_operator == 2){
		operator = "x";
		sel_html = digit_html;
	}
	if(sel_operator == 3){
		operator = "/";
		sel_html = digit_html;
	}
	$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-apply-action div.coll-apply-action-head span.operator").text(operator);
	$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-apply-action div.coll-apply-action-head span.operand").html(sel_html);
	
	var sel_coll = $(elem_sel_init+" li.collection.selected"), i = sel_coll.attr("id");
	sel_coll.find("ul.coll-entry li.coll-entry-body").each(function(){
		var j = $(this).attr("id");
		var result = 0;
		for(var k=0; k<window.entry_mode_data[1][1][i][1][j][1].length; k++){
			var data = window.entry_mode_data[1][1][i][1][j][1][k][0];
			var sel_operator = window.entry_mode_data[1][1][i][1][j][1][k][1];
			var number = data[0];
			var operand = data[1];
			
			result = sum_2([number, operand], sel_operator);
		}
		
		if(j == window.entry_mode_data[1][0][0][1]){
			$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body").removeClass("active");
			$(this).addClass("active").find("div.coll-apply-action div.coll-apply-action-head span.operand input").focus();
		}
		
		$(this).find("div.coll-apply-action div.coll-apply-action-head span.number").text(filter_currency(result));
	});
	
	$(elem_sel_init+" li.collection.selected div.coll-operand select").change(function(){
		var operator = "+", amount_html = "<input type=='text' class='txt-fieldsShort' style='width: 100px;' placeholder='0.00' />", digit_html = "<input type='number' min='0' style='width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;' placeholder='0' />", sel_html = amount_html;
		if($(this).val() == 1){
			operator = "-";
			sel_html = amount_html;
		}
		if($(this).val() == 2){
			operator = "x";
			sel_html = digit_html;
		}
		if($(this).val() == 3){
			operator = "/";
			sel_html = digit_html;
		}
		window.entry_mode_data[1][0][1] = $(this).val();
		$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-apply-action div.coll-apply-action-head span.operator").text(operator);
		$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-apply-action div.coll-apply-action-head span.operand").html(sel_html);
		
		$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body.active div.coll-apply-action div.coll-apply-action-head span.operand input").focus();
		
		$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-apply-action div.coll-apply-action-head span.operand input").keyup(function(event){
			if(event.key == "Enter"){
				var currency = digit_input_filter($(this));
				var sel_coll = $(this).closest("li.collection"), i = sel_coll.attr("id"), j = sel_coll.find("ul.coll-entry li.coll-entry-body.active").attr("id"), operator = sel_coll.find("div.coll-operand select").val();
				
				if($(this).val() != "0.00" && $(this).val() != "" && $(this).val() != "0"){
					if(currency[0]){
						var k_1 = window.entry_mode_data[1][1][i][1][j][1].length;
						var result_1 = 0;
						for(var k_2=0; k_2<k_1; k_2++){
							var data = window.entry_mode_data[1][1][i][1][j][1][k_2][0];
							var sel_operator = window.entry_mode_data[1][1][i][1][j][1][k_2][1];
							var number = Number(data[0]);
							var operand = Number(data[1]);
							
							result_1 = sum_2([number, operand], sel_operator);
						}
						var new_data = [result_1, currency[1]];
						window.entry_mode_data[1][1][i][1][j][1][k_1] = [new_data, operator];
						
						random_entry();
					}
				}
			}
		});
	});
		
	$(elem_sel_init+" li.collection.selected div.coll-add-entry a").click(function(){
		var i = $(this).closest("li.collection").attr("id");
		window.entry_mode_data[1][1][i][1][window.entry_mode_data[1][1][i][1].length] = ["", []];
		
		random_entry();
		
		return false;
	});
	
	$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-apply-action div.coll-apply-action-head span.perform a").click(function(){
		var operand = $(this).closest("div.coll-apply-action-head").find("span.operand input");
		var currency = digit_input_filter(operand);
		var sel_coll = $(this).closest("li.collection"), i = sel_coll.attr("id"), j = sel_coll.find("ul.coll-entry li.coll-entry-body.active").attr("id"), operator = sel_coll.find("div.coll-operand select").val();
		
		if(operand.val() != "0.00" && operand.val() != "" && operand.val() != "0"){
			if(currency[0]){
				var k_1 = window.entry_mode_data[1][1][i][1][j][1].length;
				var result_1 = 0;
				for(var k_2=0; k_2<k_1; k_2++){
					var data = window.entry_mode_data[1][1][i][1][j][1][k_2][0];
					var sel_operator = window.entry_mode_data[1][1][i][1][j][1][k_2][1];
					var number = Number(data[0]);
					var operand = Number(data[1]);
					
					result_1 = sum_2([number, operand], sel_operator);
				}
				var new_data = [result_1, currency[1]];
				//window.entry_mode_data[1][1][i][1][j][1][k_1][0] = new_data;
				//window.entry_mode_data[1][1][i][1][j][1][k_1][1] = operator;
				window.entry_mode_data[1][1][i][1][j][1][k_1] = [new_data, operator];
				
				random_entry();
			}
		}
		
		return false;
	});
	
	$(elem_sel_init+" li.collection.selected ul.coll-entry li div.coll-apply-action ul.coll-apply-action-body li span a").click(function(){
		var i = $(this).closest("li.collection").attr("id"), j = $(this).closest("li.coll-entry-body").attr("id"), k = $(this).closest("li").attr("id");
		window.entry_mode_data[1][1][i][1][j][1].splice(k, 1);
		
		// Reshuffle
		var k_1 = window.entry_mode_data[1][1][i][1][j][1].length;
		var result_1 = 0;
		for(var k_2=0; k_2<k_1; k_2++){
			var data = window.entry_mode_data[1][1][i][1][j][1][k_2][0];
			var sel_operator = window.entry_mode_data[1][1][i][1][j][1][k_2][1];
			
			result_1 = sum_2([data[0], data[1]], sel_operator);
			if(k_2+1 < k_1){ // Let the next item hold current result
				window.entry_mode_data[1][1][i][1][j][1][k_2+1][0][0] = result_1;
			}
		}
		
		random_entry();
		
		return false;
	});
	
	$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body div.coll-apply-action div.coll-apply-action-head span.operand input").keyup(function(event){
		var parent = $(this).closest("li.coll-entry-body"), j = parent.attr("id");
		if(!parent.is(".active")){
			$(elem_sel_init+" li.collection.selected ul.coll-entry li.coll-entry-body").removeClass("active");
			parent.addClass("active");
			
			window.entry_mode_data[1][0][0][1] = j;
		}
		//console.log("Did you respond from down?");
		if(event.key == "Enter"){
			var currency = digit_input_filter($(this));
			var sel_coll = $(this).closest("li.collection"), i = sel_coll.attr("id"), j = sel_coll.find("ul.coll-entry li.coll-entry-body.active").attr("id"), operator = sel_coll.find("div.coll-operand select").val();
			
			if($(this).val() != "0.00" && $(this).val() != "" && $(this).val() != "0"){
				if(currency[0]){
					var k_1 = window.entry_mode_data[1][1][i][1][j][1].length;
					var result_1 = 0;
					for(var k_2=0; k_2<k_1; k_2++){
						var data = window.entry_mode_data[1][1][i][1][j][1][k_2][0];
						var sel_operator = window.entry_mode_data[1][1][i][1][j][1][k_2][1];
						var number = Number(data[0]);
						var operand = Number(data[1]);
						
						result_1 = sum_2([number, operand], sel_operator);
					}
					var new_data = [result_1, currency[1]];
					window.entry_mode_data[1][1][i][1][j][1][k_1] = [new_data, operator];
					
					random_entry();
				}
			}
		}
	});
}

function fin_get_downloadedMems_data(){
	var path="../logs/mems_list/", full_path=path+window.fin_sub_menu+".json";
	$.getJSON(full_path, function(data){
		//message_div(1);
		window.fin_store_data[0] = data;
		
		// Search Type, Search Value, Search Mode, Get list returned
		var arr = [window.fin_store_data[0], "", "", false];
		fin_getEvent_data_2(arr);
		
		fin_search_events(arr);
	});
}

function fin_getAll_downloadedMems_data(){
	var path="../logs/mems_list/", full_path=path+"0_members.json";
	$.getJSON(full_path, function(data){
		window.fin_store_data[1] = data;
	});
}

function fin_search_events(arr){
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
			fin_getEvent_data_2(arr);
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
			fin_getEvent_data_2(arr);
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
			fin_getEvent_data_2(arr);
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
			fin_getEvent_data_2(arr);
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
			fin_getEvent_data_2(arr);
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
			fin_getEvent_data_2(arr);
		}
	});
}

function fin_getEvent_data_2(arr){
	var data = fin_show_list_1(arr);
	
	$('article#finance li#new-entry section#seven ul#wrap-list').html(data);
	
	// Individuals
	$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row aside.two div.two input").keyup(function(event){
		var parent = $(this).closest("li.fin_mem_row");
		if($(this).val() != "0.00" && $(this).val() != "" && $(this).val() != "0"){
			if(!parent.is(".active")){
				$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").removeClass("active");
				$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").each(function(){
					if($(this).attr("id") != parent.attr("id")){
						$(this).find("aside.two div.two input").val("");
					}
				});
				parent.addClass("active");
			}
			
			if(event.key == "Enter"){
				var sel_index = Number($(this).closest("li.fin_mem_row").attr("id")), mem_id = Number($(this).closest("li.fin_mem_row").find("aside.one").attr("id")), individual_arr_len = window.entry_mode_data[0][1][1], individual_added = [], amount = digit_input_filter($(this));
				
				for(let i=0; i<individual_arr_len.length; i++){
					if(typeof individual_arr_len[i][0] === "object"){
						individual_arr_len[i][0] = individual_arr_len[i][0][0];
					}
				}
				
				if(individual_arr_len.length > 0){
					for(var i=0; i<individual_arr_len.length; i++){
						if(individual_arr_len[i][0] == mem_id){
							// sel_individual is the member index
							individual_added[individual_added.length] = mem_id;
						}else{
							individual_added[individual_added.length] = -1;
						}
					}
					
					if(val_exist(mem_id, individual_added)){ // Exists already, just append
						for(var i=0; i<individual_arr_len.length; i++){
							if(individual_arr_len[i][0] == mem_id){
								var ammount_len = individual_arr_len[i][1].length;
								if(amount[0] && amount[1] != 0){
									window.entry_mode_data[0][1][1][i][1][ammount_len] = amount[1];
								}
							}
						}
					}else{ // New when not exist
						if(amount[0] && amount[1] != 0){
							window.entry_mode_data[0][1][1][individual_arr_len.length] = [mem_id, [amount[1]]];
						}
					}
				}else{ // New when not exist
					if(amount[0] && amount[1] != 0){
						window.entry_mode_data[0][1][1][individual_arr_len.length] = [mem_id, [amount[1]]];
					}
				}
				
				individual_data(mem_id, $(this).closest("aside.two").find("div.one"));
				
				$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").each(function(){
					$(this).find("aside.two div.two input").val("");
				});
				$(this).focus();
				$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").removeClass("active");
				
				display_currencies(0, []);
				timeline_processor(1, []);
			}
		}else{
			$(this).val("");
			parent.removeClass("active");
		}
	});
	// Add an individual amount
	$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row aside.two div.two a").click(function(){
		var sel_index = Number($(this).closest("li.fin_mem_row").attr("id")), mem_id = Number($(this).closest("li.fin_mem_row").find("aside.one").attr("id")), individual_arr_len = window.entry_mode_data[0][1][1], individual_added = [], amount = digit_input_filter($(this).closest("div.two").find("input"));
		
		for(let i=0; i<individual_arr_len.length; i++){
			if(typeof individual_arr_len[i][0] === "object"){
				individual_arr_len[i][0] = individual_arr_len[i][0][0];
			}
		}
		
		if(individual_arr_len.length > 0){
			for(var i=0; i<individual_arr_len.length; i++){
				if(individual_arr_len[i][0] == mem_id){
					// sel_individual is the member index
					individual_added[individual_added.length] = mem_id;
				}else{
					individual_added[individual_added.length] = -1;
				}
			}
			
			if(val_exist(mem_id, individual_added)){ // Exists already, just append
				for(var i=0; i<individual_arr_len.length; i++){
					if(individual_arr_len[i][0] == mem_id){
						var ammount_len = individual_arr_len[i][1].length;
						if(amount[0] && amount[1] != 0){
							window.entry_mode_data[0][1][1][i][1][ammount_len] = amount[1];
						}
					}
				}
			}else{ // New when not exist
				if(amount[0] && amount[1] != 0){
					window.entry_mode_data[0][1][1][individual_arr_len.length] = [mem_id, [amount[1]]];
				}
			}
		}else{ // New when not exist
			if(amount[0] && amount[1] != 0){
				window.entry_mode_data[0][1][1][individual_arr_len.length] = [mem_id, [amount[1]]];
			}
		}
		
		//console.log(window.entry_mode_data[0][1][1]);
		individual_data(mem_id, $(this).closest("aside.two").find("div.one"));
		
		$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").each(function(){
			$(this).find("aside.two div.two input").val("");
		});
		$(this).closest("div.two").find("input").focus();
		$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").removeClass("active");
		
		display_currencies(0, []);
		timeline_processor(1, []);
		
		return false;
	});
}

function individual_data(mem_id, elem){
	let indi_data = window.entry_mode_data[0][1][1];
	for(let i=0; i<indi_data.length; i++){
		if(typeof indi_data[i][0] === "object"){
			indi_data[i][0] = indi_data[i][0][0];
		}
	}
	
	var structure = "<ul>";
	for(var i=0; i<indi_data.length; i++){
		for(var j=0; j<indi_data[i][1].length; j++){
			if(indi_data[i][0] == mem_id){
				structure += "<li id='"+j+"' class='amnt-paid'>";
				structure += "<span>";
				structure += filter_currency(indi_data[i][1][j]);
				structure += "</span>";
				structure += "<a href='#'>X</a>";
				structure += "</li>";
			}
		}
	}
	structure += "<br style='clear: both;' />";
	structure += "</ul>";
	
	elem.html(structure);
	
	$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row aside.two div.one li a").click(function(){
		for(var i=0; i<indi_data.length; i++){
			let mem_id = Number($(this).closest("li.fin_mem_row").find("aside.one").attr("id"));
			if(indi_data[i][0] == mem_id){
				window.entry_mode_data[0][1][1][i][1].splice(Number($(this).closest("li").attr("id")), 1);
				individual_data(mem_id, $(this).closest("div.one"));
			}
		}
		
		display_currencies(0, []);
		timeline_processor(1, []);
		
		return false;
	});
}

function mem_display_struct(constrols, type){
	var structure = ["", ""], sel_struct = "";
	structure[0] += "<li id='"+constrols[0]+"' class='fin_mem_row'>";
		structure[0] += "<aside id='"+constrols[1].id+"' class='one'>";
			structure[0] += "<div class='one profile fin_mem_img' style='background-image: url("+constrols[1].img+");'>";
				structure[0] += "<a class='play-loader-shorter' href='finance_manager.php?request_disp&on_id="+constrols[1].id+"'>";
					structure[0] += constrols[1].name_2;
					structure[0] += count_down_in_month_guide(constrols[1].birthday);
				structure[0] += "</a>";
			structure[0] += "</div>";
		structure[0] += "</aside>";
		structure[0] += "<aside class='two'>";
			structure[0] += "<div class='one'>";
			structure[0] += "</div>";
			structure[0] += "<div class='two'>";
				structure[0] += "<input type='text' class='txt-fieldsShort' style='width: 150px;' placeholder='0.00' />";
				structure[0] += "<a href='#'>Add</a>";
			structure[0] += "</div>";
		structure[0] += "</aside>";
	structure[0] += "<br style='clear: both;' />";
	structure[0] += "</li>";
	
	structure[1] += "<li id='"+constrols[0]+"' class='fin_mem_row'>";
		structure[1] += "<aside id='"+constrols[1].id+"' class='one'>";
			structure[1] += "<div class='one profile fin_mem_img' style='background-image: url("+constrols[1].img+");'>";
				structure[1] += "<a class='play-loader-shorter' href='finance_manager.php?request_disp&on_id="+constrols[1].id+"'>";
					structure[1] += constrols[1].name_2;
					structure[1] += count_down_in_month_guide(constrols[1].birthday);
				structure[1] += "</a>";
			structure[1] += "</div>";
		structure[1] += "</aside>";
		structure[1] += "<aside id='"+constrols[1].id+"' class='two'>";
		structure[1] += "<a id='one' href='#'>Add</a>";
		structure[1] += "<a id='two' href='#'>Remove</a>";
		structure[1] += "</aside>";
	structure[1] += "<br style='clear: both;' />";
	structure[1] += "</li>";
	
	switch(type){
		case 1:
			sel_struct = structure[1];
		break;
		default:
			sel_struct = structure[0];
	}
	
	return sel_struct;
}

function fin_show_list_1(arr, type=0){
	var structure = "";
	//structure += "<ul id='wrap-list'>";
	$.each(arr[0], function(key, val){
		var id = val.id;
		var age = val.age;
		var birthday = val.birthday;
		var yr = val.year;
		var YJ = val.yJoined;
		var title = val.title;
		var gender = val.gender;
		var img = val.img;
		
		var ul_list = mem_display_struct([key, val], type);
		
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
				if(YJ == arr[2]){
					structure += ul_list;
				}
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
	structure += "<br style='clear: both;' />";
	//structure += "</ul>";
	
	return structure;
}





function process_data(action, mode){
	message_div(0);
	//console.log([action, mode]);
	var postData = {action: action, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_22.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			//message_div(duration=false);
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
		
		if(result.state == "1"){
			window.general_data[0][0] = result.data;
			var accounts_data = window.general_data[0][0];
			//console.log(accounts_data);
			
			// Prepare denominations
			if(window.general_data[0][0][2][0].length == 0){
				//console.log("This list is empty..");
			}else{
				prepare_denom_mode();
			}
			//window.general_data[0][0][2][0] = [0.00, 0.5, 2.50];
			
			// For New Entry
			var entry_struct = "", count_acc = 0;
			$.each(accounts_data[0], function(key, val){
				var account_data = val[0];
				var account_ids = val[1];
				//console.log(account_ids);
				
				if(account_ids[0] == 1){
					count_acc ++;
					entry_struct += "<option value='"+account_ids[2]+"' ";
					//entry_struct += (key+1 == 1) ? "selected" : "";
					entry_struct += (count_acc == 1) ? "selected" : "";
					entry_struct += ">"+account_data[0]+"</option>";
				}
			});
			if(count_acc == 0){
				$("article#finance li#new-entry section#three, article#finance li#new-entry section#four, article#finance li#new-entry section#five, article#finance li#new-entry section#six, article#finance li#new-entry section#seven").css("display", "none");
				
				$("article#finance li#new-entry section#one ul#two li#two select").html("<option></option>");
				
				// Caution is on index 4
				required_box(0, [$("article#finance li#new-entry section#three div.date-action:nth-child(1) span:nth-child(2) input"), $("article#finance li#new-entry section#two")], 4);
			}else{
				$("article#finance li#new-entry section#three, article#finance li#new-entry section#four, article#finance li#new-entry section#five, article#finance li#new-entry section#six, article#finance li#new-entry section#seven").css("display", "block");
				
				$("article#finance li#new-entry section#one ul#two li#two select").html(entry_struct);
				
				required_box(1, [$("article#finance li#new-entry section#three div.date-action:nth-child(1) span:nth-child(2) input"), $("article#finance li#new-entry section#two")], 4);
			}
			
			
			
			
			// For All Entries
			var entry_struct = "", count_acc = 0;
			entry_struct += "<option value='0' selected>All Accounts</option>";
			$.each(accounts_data[0], function(key, val){
				var account_data = val[0];
				var account_ids = val[1];
				//console.log(account_ids[2]);
				
				if(account_ids[0] == 1){
					//count_acc ++;
					entry_struct += "<option value='"+account_ids[2]+"'>"+account_data[0]+"</option>";
				}
			});
			$("article#finance li#all-entries section#one div#one select").html(entry_struct);
			
			$("article#finance li#all-entries section#one div#one select").change(function(){
				window.general_data[3][1] = Number($(this).val());
				window.general_data[1][0] = Number($(this).val());
				
				window.general_data[1][2][0][1] = Number($(this).closest("li#all-entries").find("section#two ul#one li#one a.selected").attr("id")); // Year
				window.general_data[1][2][1][1] = Number($(this).closest("li#all-entries").find("section#two ul#one li#two a.selected").attr("id")); // Month
				
				timeline_processor(2, []);
			});
			
			
			
			
			// For Accounts
			accounts_data[0].reverse();
			var structure = "<ul>";
			structure += "<li class='acc-rows-1'>";
				structure += "<div class='one'>";
				structure += "<span>Availabe Accounts: "+accounts_data[0].length+"</span>";
				structure += "</div>";
				structure += "<div class='two'>";
					structure += "<div><span style='background-color: #eafaea; border: 1px solid green;'></span> On/Active</div>";
					structure += "<div><span style='background-color: #ffebe6; border: 1px solid red;'></span> Off/Inactive</div>";
				structure += "</div>";
			structure += "</li>";
			structure += "<li class='acc-rows-2'>";
				structure += "<div>No.</div>";
				structure += "<div>Account Name</div>";
				structure += "<div>Created On</div>";
				structure += "<div></div>";
			structure += "<br style='clear: both;' />";
			structure += "</li>";
			$.each(accounts_data[0], function(key, val){
				var account_data = val[0];
				var account_ids = val[1];
				
				structure += "<li id='"+account_ids[2]+"' class='acc-rows-3' style='background-color: #";
				structure += (account_ids[0] == 1) ? "eafaea" : "ffebe6";
				structure += ";'>";
				structure += "<div>"+(key+1)+"</div>";
				structure += "<div>"+account_data[0]+"</div>"; // Account name
				structure += "<div>"+account_data[1]+"</div>"; // Account date
				structure += "<div><a id='"+account_ids[0]+"' class='1 controls' style='color: ";
				structure += (account_ids[0] == 1) ? "red" : "green";
				structure += ";' href='#'>";
				structure += (account_ids[0] == 1) ? "Off" : "On";
				structure += "</a>";
				structure += "<a class='2 controls' href='#'>Change</a>";
				structure += "<a class='3 controls' href='#'>Close</a></div>";
				structure += "<br style='clear: both;' />";
				structure += "</li>";
			});
			structure += "</ul>";
			
			$("article#finance li#accounts section:nth-child(3)").html(structure);
			required_box(1, [$("article#finance li#accounts section:nth-child(3) a.2"), $("article#finance li#accounts section:nth-child(2) div#caution")], 7);
			required_box(1, [$("article#finance li#accounts section:nth-child(3) a.3"), $("article#finance li#accounts section:nth-child(2) div#caution")], 7);
			
			$("article#finance li#accounts section:nth-child(3) a.1").click(function(){
				//if(window.general_data[4][0][0][1][1] == 1){
					window.general_data[1][0] = $(this).closest("li").attr("id");
					window.general_data[2][0] = 3; // Turn On/Off
		
					var mess = "By Turning ";
					mess += ($(this).attr("id") == 0) ? "On" : "Off";
					if($(this).attr("id") == 0){
						mess += " this Account, every information saved to it will now be Regarded & displayed.";
					}else{
						mess += " this Account, every information saved to it will be Discarded & will no more show.";
					}
					mess += "<br /><br />Do you want to proceed??";
					prompt_box(mess, "", "", false);
					
					$(".promt_me").click(function(){
						if(window.prompt_state){
							window.general_data[4][0][2][1] = 1; // Refresh data on Tab-Switch
							
							process_data(["", [window.general_data[1][0], window.general_data[2][0]]], "1");
							window.general_data[1][0] = 0;
							window.general_data[2][0] = 0; // Turn On/Off
							
							window.prompt_state = false;
						}
					});
				/* }else{
					required_box(0, [$(this), $("article#finance li#accounts section:nth-child(2) div#caution")], 7);
				} */
				
				return false;
			});
			$("article#finance li#accounts section:nth-child(3) a.2").click(function(){
				if(window.general_data[4][0][0][1][1] == 1){
					window.general_data[4][0][2][1] = 1; // Refresh data on Tab-Switch
					
					process_accounts($(this).closest("li").attr("id"), 1); // Change
				}else{
					required_box(0, [$(this), $("article#finance li#accounts section:nth-child(2) div#caution")], 7);
				}
				
				return false;
			});
			$("article#finance li#accounts section:nth-child(3) a.3").click(function(){
				//console.log($(this).closest("li").attr("id"));
				if(window.general_data[4][0][0][1][1] == 1){
					window.general_data[1][0] = $(this).closest("li").attr("id");
					window.general_data[2][0] = 4; // Close/Remove
		
					var mess = "By Closing this Account, it will be Removed Permanently with no trace to it and every information saved to it will be lost.";
					mess += "<br /><br />Do you want to proceed??";
					prompt_box(mess, "", "", false);
					
					$(".promt_me").click(function(){
						if(window.prompt_state){
							window.general_data[4][0][2][1] = 1; // Refresh data on Tab-Switch
							
							process_data(["", [window.general_data[1][0], window.general_data[2][0]]], "1");
							window.general_data[1][0] = 0;
							window.general_data[2][0] = 0; // Close/Remove
							
							window.prompt_state = false;
						}
					});
				}else{
					required_box(0, [$(this), $("article#finance li#accounts section:nth-child(2) div#caution")], 7);
				}
				
				return false;
			});
		}
		
		if(result.state == "2"){
			window.general_data[0][1] = result.data[0];
			window.general_data[4][0] = result.data[1];
			//window.general_data[4][1] = window.general_data[4][0][2][1];
			//console.log(window.general_data[4][0]);
			
			window.general_data[0][2] = result.data[3];
			
			if(window.general_data[4][0][2][1] == 1){ // Approval was requested
				//window.general_data[3][1] = result.data[2][0]; // Acc. id
				window.general_data[1][0] = result.data[2][0]; // Acc. id
				window.general_data[1][1] = result.data[2][1]; // Entry id
				window.general_data[1][2][0][0] = result.data[2][2]; // Incoming Year
				window.general_data[1][2][1][0] = result.data[2][3]; // Incoming Month
			}
			auth_users();
			
			if($("article#finance section#universal-tabs a.selected").index() == 0){
				display_currencies(0, []);
				timeline_processor(1, []);
			}
			//console.log(window.general_data[4][0]);
			if($("article#finance section#universal-tabs a.selected").index() == 1){
				timeline_processor(2, []);
			}
			
			if($("article#finance section#universal-tabs a.selected").index() == 4){
				stats_processor([]);
			}
			
			process_accounts([], 3);
		}
		
		if(result.state == "3"){
			window.general_data[0][1] = result.data[0];
			//window.general_data[4][0] = result.data;
			window.general_data[4][0] = result.data[1];
			//window.general_data[4][1] = window.general_data[4][0][2][1];
			
			window.general_data[4][1][0] = 1;
			
			auth_users();
			if($("article#finance section#universal-tabs a.selected").index() == 1){
				timeline_processor(2, []);
			}
			
			//console.log("Auto 2:");
			process_accounts([], 3);
		}
	}
	
	function errorFn(xhr, status, strErr){
		message_div(-1);
	}
}

function stats_processor(data, type=0){
	if(type == 0){
		let available_yrs = [], accounts_data = window.general_data[0][0], stat_struct = ["", "", "", "", "", ""], table = [], timeline = [0, 0], column_set = [], days = [];
		for(var i=0; i<window.general_data[0][1].length; i++){
			available_yrs[available_yrs.length] = window.general_data[0][1][i][0];
		}
		
		var g_d_container = $("article#finance li#stats div#group-data");
		if(available_yrs.length > 0){
			stat_struct[0] += "<option value='0' selected>All Accounts</option>";
			accounts_data[0].reverse();
			$.each(accounts_data[0], function(key, val){
				var account_data = val[0];
				var account_ids = val[1];
				
				if(account_ids[0] == 1){ // Status
					stat_struct[0] += "<option value='"+account_ids[2]+"'>"+account_data[0]+"</option>";
				}
			});
			g_d_container.find("select#accounts").html(stat_struct[0]);
			
			for(var i=0; i<available_yrs.length; i++){
				stat_struct[1] += "<option value="+available_yrs[i]+">"+available_yrs[i]+"</option>";
			}
			g_d_container.find("select#year").html(stat_struct[1]);
			
			var acc = g_d_container.find("select#accounts").val();
			var year = g_d_container.find("select#year").val();
			var month = Number(g_d_container.find("select#month").val());
			var transaction = g_d_container.find("select#transaction").val();
			var order_by = g_d_container.find("select#order-by").val();
			
			let sel_ids = get_all_account_ids([], acc);
			
			// [table, column_set, [[account, sel_ids], [year, month, day_num, days], column], sel_grps]
			// [0] // Selected Label & Groups
			// [1][0] // Timeline Data
			// [1][1] // Selected Columns
			// [2][2][2] // Transaction
			// [2][2][2][3][0] // Position switch
			// [2][2][2][3][1] // Order By
			// [2][2][2][0] // Selected Group
			// [2][3][0][0] // Selected Row
			// [2][3][0][1] // Selected Col
			// [2][3][1][0] // Selected Row Index
			// [2][3][1][1] // Selected Col Index
			// [3] // Labels & Group Data
			//let returned_data = stats_processor([[[], [[], [[], [], [], []], [[[], []], []]], [[acc, sel_ids], [year, month, 0, [[], []]], [0, 0, transaction, [1, order_by]], [[0, [-1, -1], [[], []]]]], window.general_data[0][2]], 1], 1);
			let returned_data = stats_processor([[[], [[], []], [[acc, sel_ids], [year, month, 0], [0, 0, transaction, [1, order_by]], [[-1, -1], [[], []]]], window.general_data[0][2]], 1], 1);
			table = returned_data[0];
			column_set = returned_data[1];
			let sel_acc = returned_data[2][0];
			let timeline = returned_data[2][1];
			let grp_data = returned_data[2][2];
			let curr_state = returned_data[2][3];
			
			g_d_container.find("select#accounts").change(function(){
				let acc = $(this).val();
				let sel_ids = get_all_account_ids([], acc);
				for(var i=0; i<sel_ids.length; i++){
					sel_ids[i][2] = [0, [0, 0]];
				}
				
				returned_data = stats_processor([[table, column_set, [[acc, sel_ids], timeline, grp_data, curr_state], window.general_data[0][2]], 0], 1);
				table = returned_data[0];
				column_set = returned_data[1];
				sel_acc = returned_data[2][0];
				timeline = returned_data[2][1];
				grp_data = returned_data[2][2];
				curr_state = returned_data[2][3];
			});
			
			g_d_container.find("select#year").change(function(){
				timeline[0] = $(this).val();
				
				returned_data = stats_processor([[table, column_set, [[sel_acc[0], sel_acc[1]], timeline, grp_data, curr_state], window.general_data[0][2]], 0], 1);
				table = returned_data[0];
				column_set = returned_data[1];
				sel_acc = returned_data[2][0];
				timeline = returned_data[2][1];
				grp_data = returned_data[2][2];
				curr_state = returned_data[2][3];
			});
			
			g_d_container.find("select#month").change(function(){
				timeline[1] = Number($(this).val());
				
				returned_data = stats_processor([[table, column_set, [[sel_acc[0], sel_acc[1]], timeline, grp_data, curr_state], window.general_data[0][2]], 0], 1);
				table = returned_data[0];
				column_set = returned_data[1];
				sel_acc = returned_data[2][0];
				timeline = returned_data[2][1];
				grp_data = returned_data[2][2];
				curr_state = returned_data[2][3];
			});
			
			g_d_container.find("select#grp-labels").change(function(){
				returned_data = stats_processor([[[], column_set, [[sel_acc[0], sel_acc[1]], timeline, [$(this).val(), grp_data[1], grp_data[2], [1, order_by]], curr_state], window.general_data[0][2]], 1], 1);
				table = returned_data[0];
				column_set = returned_data[1];
				sel_acc = returned_data[2][0];
				timeline = returned_data[2][1];
				grp_data = returned_data[2][2];
				curr_state = returned_data[2][3];
			});
			
			g_d_container.find("select#transaction").change(function(){
				returned_data = stats_processor([[[], column_set, [[sel_acc[0], sel_acc[1]], timeline, [grp_data[0], grp_data[1], $(this).val(), grp_data[3]], curr_state], window.general_data[0][2]], 1], 1);
				table = returned_data[0];
				column_set = returned_data[1];
				sel_acc = returned_data[2][0];
				timeline = returned_data[2][1];
				grp_data = returned_data[2][2];
				curr_state = returned_data[2][3];
			});
			
			g_d_container.find("select#order-by").change(function(){
				returned_data = stats_processor([[[], column_set, [[sel_acc[0], sel_acc[1]], timeline, [grp_data[0], grp_data[1], grp_data[2], [1, $(this).val()]], curr_state], window.general_data[0][2]], 1], 1);
				table = returned_data[0];
				column_set = returned_data[1];
				sel_acc = returned_data[2][0];
				timeline = returned_data[2][1];
				grp_data = returned_data[2][2];
				curr_state = returned_data[2][3];
			});
		}else{
			$("article#finance li#stats div#group-data select#month").html("display", "none");
		}
	}
	
	if(type == 1){
		var g_d_container = $("article#finance li#stats div#group-data"), timeline = [[0, 0], [0, 0]], stat_struct = ["", "", "", "", "", ""], sel_acc = data[0][2][0][1], get_acc = get_all_account_ids([], 0);
		let sel_r_c = data[0][2][3]; // Sel Row, Col & Intersection
		
		var months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		
		//	$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$
		//	$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$
		let prep_curr_state = function(sel_data){
			let curr_state = [0, 0, 0];
			
			// Account
			for(let i=0; i<data[0][1][0].length; i++){
			//if(val_exist(data[0][2][1][3][0][j][0], data[0][1][1][3])){
				let accout = data[0][1][0][i];
				if(accout[0] == data[0][2][0][0]){
					curr_state[0] = 1;
				}
			}
			if(curr_state[0] == 0){
				let acc_i = data[0][1][0].length;
				data[0][1][0][acc_i] = [data[0][2][0][0], []];
			}
			
			// Year
			for(let i=0; i<data[0][1][0].length; i++){
				let accout = data[0][1][0][i];
				if(accout[0] == data[0][2][0][0]){
					for(let j=0; j<accout[1].length; j++){
						let year = accout[1][j];
						if(year[0] == data[0][2][1][0]){
							curr_state[1] = 1;
						}
					}
					if(curr_state[1] == 0){
						let yr_i = data[0][1][0][i][1].length;
						data[0][1][0][i][1][yr_i] = [data[0][2][1][0], []];
					}
				}
			}
			
			// Month
			for(let i=0; i<data[0][1][0].length; i++){
				let accout = data[0][1][0][i];
				if(accout[0] == data[0][2][0][0]){
					for(let j=0; j<accout[1].length; j++){
						let year = accout[1][j];
						if(year[0] == data[0][2][1][0]){
							for(let k=0; k<year[1].length; k++){
								let month = year[1][k];
								if(month[0] == data[0][2][1][1]){
									curr_state[2] = 1;
								}
							}
							if(curr_state[2] == 0){
								let mnth_i = data[0][1][0][i][1][j][1].length;
								data[0][1][0][i][1][j][1][mnth_i] = [data[0][2][1][1], [], [[], []]];
							}
						}
					}
				}
			}
			
			// Day Dates
			for(let i=0; i<data[0][1][0].length; i++){
				let accout = data[0][1][0][i];
				if(accout[0] == data[0][2][0][0]){
					for(let j=0; j<accout[1].length; j++){
						let year = accout[1][j];
						if(year[0] == data[0][2][1][0]){
							for(let k=0; k<year[1].length; k++){
								let month = year[1][k];
								if(month[0] == data[0][2][1][1]){
									for(var l=0; l<sel_data.length; l++){
										if((accout[0] > 0 && sel_data[l][1] == accout[0]) || accout[0] == 0){
											// Day date for all timelines
											if(!val_exist(sel_data[l][0][1][0][2], month[2][0])){ // If not taken already
												month[2][0][month[2][0].length] = sel_data[l][0][1][0][2]; // Track already taken
												data[0][1][0][i][1][j][1][k][1][month[1].length] = [sel_data[l][0][1][0][2], []];
											}
											for(var m=0; m<month[2][0].length; m++){
												if(sel_data[l][0][1][0][2] == month[2][0][m]){ // On Day date
													// Entry Ids; take when not taken already
													if(!val_exist(sel_data[l][0][1][1], month[2][1])){
														month[2][1][month[2][1].length] = sel_data[l][0][1][1];
														data[0][1][0][i][1][j][1][k][1][m][1][month[1][m][1].length] = sel_data[l];
													}
												}
												data[0][1][0][i][1][j][1][k][1][m][1].reverse(); // Array of Entry
											}
										}
									}
								}
							}
						}
					}
				}
			}
		}
		
		// # selected state display info
		let process_sel_col = function(incoming_data, each_cell, n=[0, 0]){
			if(n[1] < incoming_data.length){
				// First get all existing Acc. name & id
				if(n[0] == 0){
					let curr_cell = incoming_data[n[1]][sel_r_c[0][1]];
					if(each_cell[1].length > 0){
						let already_taken = [[], []];
						for(var i=0; i<each_cell[1].length; i++){
							already_taken[0][already_taken[0].length] = each_cell[1][i][0];
						}
						for(var i=0; i<each_cell[2].length; i++){
							already_taken[1][already_taken[1].length] = each_cell[2][i][0];
						}
						
						for(var i=0; i<curr_cell[2].length; i++){
							if(!val_exist(curr_cell[2][i][0], already_taken[0])){
								each_cell[1][each_cell[1].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
							}
							
							// Intersection
							if(n[1] == sel_r_c[0][0]){
								if(!val_exist(curr_cell[2][i][0], already_taken[1])){
									each_cell[2][each_cell[2].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
								}
							}
						}
					}else{
						for(var i=0; i<curr_cell[2].length; i++){
							each_cell[1][each_cell[1].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
							
							// Intersection
							if(n[1] == sel_r_c[0][0]){
								each_cell[2][each_cell[2].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
							}
						}
					}
				}
				
				// Second, get their associated data
				if(n[0] == 1){
					// Total
					each_cell[0][1][0][0] += incoming_data[n[1]][sel_r_c[0][1]][0];
					each_cell[0][1][0][1][0] += incoming_data[n[1]][sel_r_c[0][1]][1][0][0][2];
					each_cell[0][1][0][1][1] += incoming_data[n[1]][sel_r_c[0][1]][1][0][0][3];
					if(n[1] == sel_r_c[0][0]){
						each_cell[0][1][1][0] += incoming_data[n[1]][sel_r_c[0][1]][0];
						each_cell[0][1][1][1][0] += incoming_data[n[1]][sel_r_c[0][1]][1][0][0][2];
						each_cell[0][1][1][1][1] += incoming_data[n[1]][sel_r_c[0][1]][1][0][0][3];
					}
					for(let i=0; i<each_cell[1].length; i++){
						for(var j=0; j<incoming_data[n[1]][sel_r_c[0][1]][2].length; j++){
							if(each_cell[1][i][0] == incoming_data[n[1]][sel_r_c[0][1]][2][j][0]){
								each_cell[1][i][2][0] += incoming_data[n[1]][sel_r_c[0][1]][2][j][2][0];
								each_cell[1][i][2][1][0] += incoming_data[n[1]][sel_r_c[0][1]][2][j][2][1][0];
								each_cell[1][i][2][1][1] += incoming_data[n[1]][sel_r_c[0][1]][2][j][2][1][1];
								
								// Intersection
								if(n[1] == sel_r_c[0][0] && each_cell[2].length > 0){
									for(var k=0; k<each_cell[2].length; k++){
										if(each_cell[2][k][0] == incoming_data[n[1]][sel_r_c[0][1]][2][j][0]){
											each_cell[2][k][2][0] += incoming_data[n[1]][sel_r_c[0][1]][2][j][2][0];
											each_cell[2][k][2][1][0] += incoming_data[n[1]][sel_r_c[0][1]][2][j][2][1][0];
											each_cell[2][k][2][1][1] += incoming_data[n[1]][sel_r_c[0][1]][2][j][2][1][1];
										}
									}
								}
							}
						}
					}
				}
				
				n[1] += 1;
				if(n[1] == incoming_data.length){
					if(n[0] == 0){
						n[1] = 0;
						n[0] = 1;
					}
				}
				return process_sel_col(incoming_data, each_cell, n);
			}else{
				return each_cell;
			}
		}
		let process_sel_row = function(incoming_data, each_cell, row_i, n=[0, 4]){
			if(n[1] < incoming_data[row_i].length){
				// First get all existing Acc. name & id
				if(n[0] == 0){
					let curr_cell = incoming_data[row_i][n[1]];
					if(each_cell[1].length > 0){
						let already_taken = [[], []];
						for(var i=0; i<each_cell[1].length; i++){
							already_taken[0][already_taken[0].length] = each_cell[1][i][0];
						}
						for(var i=0; i<each_cell[2].length; i++){
							already_taken[1][already_taken[1].length] = each_cell[2][i][0];
						}
						
						for(var i=0; i<curr_cell[2].length; i++){
							if(!val_exist(curr_cell[2][i][0], already_taken[0])){
								each_cell[1][each_cell[1].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
							}
							
							// Intersection
							if(n[1] == sel_r_c[0][1]){
								if(!val_exist(curr_cell[2][i][0], already_taken[1])){
									each_cell[2][each_cell[2].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
								}
							}
						}
					}else{
						for(var i=0; i<curr_cell[2].length; i++){
							each_cell[1][each_cell[1].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
							
							// Intersection
							if(n[1] == sel_r_c[0][1]){
								each_cell[2][each_cell[2].length] = [curr_cell[2][i][0], curr_cell[2][i][1], [0, [0, 0]]];
							}
						}
					}
				}
				
				// Second, get their associated data
				if(n[0] == 1){
					// Total
					each_cell[0][1][0][0] += incoming_data[row_i][n[1]][0];
					each_cell[0][1][0][1][0] += incoming_data[row_i][n[1]][1][0][0][2];
					each_cell[0][1][0][1][1] += incoming_data[row_i][n[1]][1][0][0][3];
					if(n[1] == sel_r_c[0][1]){ // Intersection
						each_cell[0][1][1][0] += incoming_data[row_i][n[1]][0];
						each_cell[0][1][1][1][0] += incoming_data[row_i][n[1]][1][0][0][2];
						each_cell[0][1][1][1][1] += incoming_data[row_i][n[1]][1][0][0][3];
					}
					
					// Segregation/Sub Total
					for(let i=0; i<each_cell[1].length; i++){
						for(var j=0; j<incoming_data[row_i][n[1]][2].length; j++){
							if(each_cell[1][i][0] == incoming_data[row_i][n[1]][2][j][0]){
								each_cell[1][i][2][0] += incoming_data[row_i][n[1]][2][j][2][0];
								each_cell[1][i][2][1][0] += incoming_data[row_i][n[1]][2][j][2][1][0];
								each_cell[1][i][2][1][1] += incoming_data[row_i][n[1]][2][j][2][1][1];
								
								// Intersection/Cell
								if(n[1] == sel_r_c[0][1]){
									for(var k=0; k<each_cell[2].length; k++){
										if(each_cell[2][k][0] == incoming_data[row_i][n[1]][2][j][0]){
											each_cell[2][k][2][0] += incoming_data[row_i][n[1]][2][j][2][0];
											each_cell[2][k][2][1][0] += incoming_data[row_i][n[1]][2][j][2][1][0];
											each_cell[2][k][2][1][1] += incoming_data[row_i][n[1]][2][j][2][1][1];
										}
									}
								}
							}
						}
					}
				}
				
				n[1] += 1;
				if(n[1] == incoming_data[row_i].length){
					if(n[0] == 0){
						n[1] = 4;
						n[0] = 1;
					}
				}
				return process_sel_row(incoming_data, each_cell, row_i, n);
			}else{
				for(let i=0; i<incoming_data.length; i++){ // Collect other row info
					each_cell[0][0][each_cell[0][0].length] = [incoming_data[i][0], incoming_data[i][1], incoming_data[i][2][1]];
				}
				return each_cell;
			}
		}
		
		let get_pos = function(incoming_data, new_data=[[], [], [-1, 0]], n=[[0, 1], [], 0]){
			if(new_data[0].length < incoming_data[0][0].length){
				if(new_data[1].length == 0){ // On the very first call
					for(let i=0; i<incoming_data[0][0].length; i++){
						new_data[1][new_data[1].length] = i; // Collect all indexes
					}
				}
				let this_i_1 = new_data[1][n[0][0]];
				
				let row_each_cell_curr = [[[], [[0, [0, 0]], [0, [0, 0]]]], [], []];
				row_each_cell_curr = process_sel_row(incoming_data[0][0], row_each_cell_curr, this_i_1);
				let curr_amount = row_each_cell_curr[0][1][0][1][incoming_data[0][2][2][2]];
				
				if(n[2] == 0){
					if(new_data[1].length > 1 && n[0][1] < new_data[1].length){
						let this_i_2 = new_data[1][n[0][1]];
						
						let row_each_cell_nxt = [[[], [[0, [0, 0]], [0, [0, 0]]]], [], []];
						row_each_cell_nxt = process_sel_row(incoming_data[0][0], row_each_cell_nxt, this_i_2);
						let nxt_amount = row_each_cell_nxt[0][1][0][1][incoming_data[0][2][2][2]];
						
						if(incoming_data[0][2][2][3][1] == 1){ // Collection: from large to small
							if(curr_amount >= nxt_amount){ // Greater or Equal
								n[0][1] += 1;
								
								if(n[0][1] >= new_data[1].length){
									n[2] = 1;
								}
							}else{ // Less
								n[0][0] = n[0][1];
								n[0][1] = n[0][0]+1;
							}
						}else{ // Collection: from small to large
							if(curr_amount <= nxt_amount){ // Less or Equal
								n[0][1] += 1;
								
								if(n[0][1] >= new_data[1].length){
									n[2] = 1;
								}
							}else{ // Greater
								n[0][0] = n[0][1];
								n[0][1] = n[0][0]+1;
							}
						}
					}else{
						n[2] = 1;
					}
				}
				
				if(n[2] == 1){
					if(new_data[2][0] != curr_amount){
						new_data[2][1] += 1; // Increment Position when not equal with previous value
					}
					incoming_data[0][0][this_i_1][1] = new_data[2][1];
					new_data[0][new_data[0].length] = incoming_data[0][0][this_i_1];
					new_data[1].splice(n[0][0], 1);
					
					new_data[2][0] = curr_amount;
					n[0][0] = 0;
					n[0][1] = 1;
					
					n[2] = 0;
				}
				
				return get_pos(incoming_data, new_data, n);
			}else{
				for(let i=0; i<new_data[0].length; i++){
					new_data[0][i][0] = i+1; // Number rows
				}
				
				incoming_data[0][0] = new_data[0];
				return incoming_data;
			}
		}
		
		let assess_col = function(col_set, sel_col, n=[0, 0]){
			if(n[0] < col_set.length){
				let get_state = [0, 0, 0, 0];
				if(col_set[n[0]][0] == sel_col[0]){
					get_state[0] = 1;
				}
				if(col_set[n[0]][1] == sel_col[1]){
					get_state[1] = 1;
				}
				if(col_set[n[0]][2] == sel_col[2]){
					get_state[2] = 1;
				}
				if(col_set[n[0]][3] == sel_col[3]){
					get_state[3] = 1;
				}
				
				if(!val_exist(0, get_state)){
					n[0] = col_set.length;
					n[1] = 1;
				}else{
					n[0] += 1;
				}
				
				return assess_col(col_set, sel_col, n);
			}else{
				return n[1];
			}
		}
		//	$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$
		//	$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$
		
		
		for(var i=0; i<months.length; i++){
			stat_struct[0] += "<option value="+i+" ";
			stat_struct[0] += (i == data[0][2][1][1]) ? "selected" : "";
			stat_struct[0] += " >"+months[i]+"</option>";
		}
		g_d_container.find("select#month").html(stat_struct[0]);
		
		// # Day Dates
		for(var i=0; i<window.general_data[0][1].length; i++){
			if(data[0][2][1][0] == window.general_data[0][1][i][0]){ // Year
				timeline[0][0] = i;
				timeline[0][1] = 1;
			}
			for(var j=0; j<window.general_data[0][1][i][1].length; j++){ // Months
				if(data[0][2][1][1]+1 == window.general_data[0][1][i][1][j][0]){
					timeline[1][0] = j;
					timeline[1][1] = 1;
				}
			}
		}
		
		// Time line must exist
		// Get all time line data in advance
		if(timeline[0][1] == 1 && timeline[1][1] == 1){
			var sel_data = sel_timeline_data(data[0][2][0][1], [timeline[0][0], timeline[1][0]]);
			
			if(sel_data[0].length > 0){
				sel_data[0].reverse();
				
				let sel_timeline = [];
				for(var i=0; i<sel_data[0].length; i++){
					// Day date only for curr/sel timeline
					if(!val_exist(sel_data[0][i][0][1][0][2], sel_timeline)){ // If not taken already
						sel_timeline[sel_timeline.length] = sel_data[0][i][0][1][0][2];
					}
				}
				prep_curr_state(sel_data[0]);
				
				
				for(var i=0; i<sel_timeline.length; i++){
					// Day dates
					stat_struct[1] += "<a id='"+sel_timeline[i]+"' href='#'>"+sel_timeline[i]+"</a>";
				}
				g_d_container.find("div#days").html(stat_struct[1]);
			}else{
				g_d_container.find("div#days").empty();
			}
		}else{
			g_d_container.find("div#days").empty();
		}
		// # Day Dates
		
		// # Group Labels
		for(var i=0; i<data[0][3].length; i++){
			stat_struct[2] += "<option value="+data[0][3][i][0][0]+" ";
			stat_struct[2] += (data[0][2][2][0] == data[0][3][i][0][0]) ? "selected" : "";
			stat_struct[2] += " >"+data[0][3][i][0][1]+"</option>";;
		}
		g_d_container.find("select#grp-labels").html(stat_struct[2]);
		// # Group Labels
		
		if(data[1] == 1){
			sel_r_c[0][0] = -1; // Reset selected row/group on group change
			
			for(var i=0; i<data[0][3].length; i++){ // All Labels
				if(data[0][2][2][0] == data[0][3][i][0][0]){ // On Sel Label
					for(var j=0; j<data[0][3][i][1].length; j++){ // Get associated Groups
						// S/N, Position, Group Name, Total
						data[0][0][data[0][0].length] = [j+1, 0, data[0][3][i][1][j], []];
					}
				}
			}
			
			g_d_container.find("div#selected-state div#sel-row").empty().css("display", "none");
		}
		
		for(var i=0; i<data[0][0].length; i++){ // Related Groups
			for(let j=0; j<data[0][1][1].length; j++){ // Col Set
				let this_state = data[0][1][1][j];
				
				let this_acc = data[0][1][0][this_state[0]];
				let this_yr = this_acc[1][this_state[1]]
				let this_mnth = this_yr[1][this_state[2]]
				let this_day = this_state[3];
				
				var get_entry_data = [];
				for(var k=0; k<this_mnth[1].length; k++){ // All Dates
					for(var l=0; l<this_mnth[1][k][1].length; l++){ // Entry data set
						let each_entry = this_mnth[1][k][1][l];
						var entry_grp_d = each_entry[0][0][0][2][0][0];
						if(each_entry[0][1][0][2] == this_day){ // On the Day
							if(data[0][0][i][2][0] == entry_grp_d[2]){ // On Sel Groups
								get_entry_data[get_entry_data.length] = each_entry;
							}
						}
					}
				}
				
				var entry_num = 0;
				var grp_info = [];
				var amounts_data_1 = [[[0.00, 0.00, 0.00, 0.00, 0.00], [[0.00, 0.00], 0.00]], [[0, 0], [0, 0]]];
				// Process data for each Cell
				if(get_entry_data.length > 0){ // Could sometimes return empty.
					for(var k=0; k<get_entry_data.length; k++){
						var extra_data = get_entry_data[k][0][0][0][2];
						var entry_controls = extra_data[0][1];
						
						// Each Entry to its acc.
						var amounts_data_2 = [[[0.00, 0.00, 0.00, 0.00, 0.00], [[0.00, 0.00], 0.00]], [[0, 0], [0, 0]]];
						let entry_cnt = (data[0][2][2][2] == entry_controls[0]) ? 1 : 0;
						amounts_data_2 = process_entry(get_entry_data[k], amounts_data_2);
						if(grp_info.length > 0){
							let grp_info_taken = 0;
							for(let l=0; l<grp_info.length; l++){
								if(grp_info[l][0] == get_entry_data[k][1]){ // On Entry Id
									if(data[0][2][2][2] == entry_controls[0]){
										grp_info[l][2][0] += 1;
									}
									grp_info[l][2][1][0] += amounts_data_2[0][0][2];
									grp_info[l][2][1][1] += amounts_data_2[0][0][3];
								
									grp_info_taken = 1;
								}
							}
							
							if(grp_info_taken == 0){
								let acc_data = [0, "", [entry_cnt, [amounts_data_2[0][0][2], amounts_data_2[0][0][3]]]];
								for(let l=0; l<get_acc.length; l++){
									if(get_entry_data[k][1] == get_acc[l][0]){
										acc_data[0] = get_acc[l][0];
										acc_data[1] = get_acc[l][1];
									}
								}
								grp_info[grp_info.length] = acc_data;
							}
						}else{
							let acc_data = [0, "", [entry_cnt, [amounts_data_2[0][0][2], amounts_data_2[0][0][3]]]];
							for(let l=0; l<get_acc.length; l++){
								if(get_entry_data[k][1] == get_acc[l][0]){
									acc_data[0] = get_acc[l][0];
									acc_data[1] = get_acc[l][1];
								}
							}
							grp_info[grp_info.length] = acc_data;
						}
						
						// Combine all Entries
						amounts_data_1 = process_entry(get_entry_data[k], amounts_data_1);
						if(data[0][2][2][2] == entry_controls[0]){ // Deposit/Withdrawal
							entry_num += 1;
						}
					}
				}
				
				data[0][0][i][j+4] = [entry_num, amounts_data_1, grp_info];
			}
		}
		
		if(data[0][2][2][3][0] == 1){ // Position
			data = get_pos(data);
		}
			
		// Table Information Display
		if(sel_r_c[0][0] >= 0 || sel_r_c[0][1] > 0){
			let row_each_cell = [[[], [[0, [0, 0]], [0, [0, 0]]]], [], []];
			let col_each_cell = [[[], [[0, [0, 0]], [0, [0, 0]]]], [], []];
			
			if(sel_r_c[0][0] >= 0){
				row_each_cell = process_sel_row(data[0][0], row_each_cell, sel_r_c[0][0]);
			}
			if(sel_r_c[0][1] > 0){
				col_each_cell = process_sel_col(data[0][0], col_each_cell);
			}
			// intersection_info: [0] Sel Rows Info, [1] Sel Col Info
			// intersection_info[data[2][3][0][0]]: [0] Totals (Both All & Intersection for Entries & Cash), [1] Segregation (All & Intersection)
			// intersection_info[data[2][3][0][0]][0]: [0] Total (All), [1] Total (Intersection)
			// intersection_info[data[2][3][0][0]][1]: [0] Segregated (All), [1] Segregated Intersection
			let intersection_info = [[row_each_cell[0][1], [row_each_cell[1], row_each_cell[2]]], [col_each_cell[0][1], [col_each_cell[1], col_each_cell[2]]]];
			
			let last_sel_state = 0;
			g_d_container.find("ul#columns-appended li div.info").click(function(){
				last_sel_state = 1;
			});
			g_d_container.find("li.grps-body").click(function(){
				last_sel_state = 0;
			});
			let sel_intersection = intersection_info[last_sel_state];
			
			
			let sel_state_disp = function(disp_data, type){
				stat_struct[5] = "<ul>";
				stat_struct[5] += "<li class='sub-info-1'>";
				stat_struct[5] += "<h3>Selected "+type+"</h3>";
				stat_struct[5] += "</li>";
				if(disp_data[1][0].length > 0 && sel_r_c[0][0] >= 0){
					stat_struct[5] += "<li class='sub-info-2'>";
					let grp_info = disp_data[1][0][sel_r_c[0][0]];
					stat_struct[5] += "S/N: "+grp_info[0];
					stat_struct[5] += "; Pos.: "+grp_info[1];
					stat_struct[5] += "; Group: "+grp_info[2];
					stat_struct[5] += "</li>";
				}
				if(disp_data[0].length > 0){
					for(var i=0; i<disp_data[0].length; i++){
						stat_struct[5] += "<li class='sub-info-3'>";
							suffix = (disp_data[0][i][2][0] > 1) ? "ies" : "y";
							stat_struct[5] += (data[0][2][2][2] == 1) ? "To" : "From";
							stat_struct[5] += " <strong>"+disp_data[0][i][1]+"</strong>: "+disp_data[0][i][2][0]+" Entr"+suffix+", ";
							stat_struct[5] += (data[0][2][2][2] == 1) ? filter_currency(disp_data[0][i][2][1][1]) : filter_currency(disp_data[0][i][2][1][0]);
							stat_struct[5] += " ";
							stat_struct[5] += (data[0][2][2][2] == 1) ? "Deposit" : "Withdrawal";
						stat_struct[5] += "</li>";
					}
				}else{
					stat_struct[5] += "<h3>No selected or empty "+type+"</h3>";
				}
				stat_struct[5] += "<li class='sub-info-4'>";
					stat_struct[5] += "<strong>Total: </strong>";
					suffix = (disp_data[1][1][0] > 1) ? "ies" : "y";
					stat_struct[5] += "<span>"+disp_data[1][1][0]+" Entr"+suffix+"</span>";
					stat_struct[5] += "<span>";
					stat_struct[5] += filter_currency(disp_data[1][1][1][data[0][2][2][2]]);
					stat_struct[5] += " ";
					stat_struct[5] += (data[0][2][2][2] == 1) ? "Deposit" : "Withdrawal";
					stat_struct[5] += "</span>";
				stat_struct[5] += "</li>";
				stat_struct[5] += "<br style='clear: both;' />";
				stat_struct[5] += "</ul>";
				
				return stat_struct[5];
			}
			
			// Selected Row
			stat_struct[5] = sel_state_disp([row_each_cell[1], [row_each_cell[0][0], row_each_cell[0][1][0]]], "Row");
			if(sel_r_c[0][0] >= 0){
				g_d_container.find("div#selected-state div#sel-row").empty().html(stat_struct[5]).css("display", "inline-block");
			}
			
			// Selected Column
			stat_struct[5] = sel_state_disp([col_each_cell[1], [col_each_cell[0][0], col_each_cell[0][1][0]]], "Column");
			if(sel_r_c[0][1] > 0){
				g_d_container.find("div#selected-state div#sel-col").empty().html(stat_struct[5]).css("display", "inline-block");
			}
			
			// Selected Cell
			stat_struct[5] = sel_state_disp([sel_intersection[1][1], [[], sel_intersection[0][1]]], "Cell");
			g_d_container.find("div#selected-state div#sel-cell").empty().css("display", "none");
			// Row begins from 0, Column begins from 1
			if(sel_r_c[0][0] >= 0 && sel_r_c[0][1] >= 1){
				g_d_container.find("div#selected-state div#sel-cell").html(stat_struct[5]).css("display", "inline-block");
			}
		}
		
		
		
		for(var i=0; i<data[0][1][1].length; i++){ // Column Set
			let offset = (i+4);
			if(sel_r_c[0][1] == offset){
				data[0][2][3][1][1][i] = 1; // To track each column
			}else{
				data[0][2][3][1][1][i] = 0; // To track each column
			}
			
			let this_state = data[0][1][1][i];
			
			let this_acc = data[0][1][0][this_state[0]];
			let this_yr = this_acc[1][this_state[1]]
			let this_mnth = this_yr[1][this_state[2]]
			let this_day = this_state[3];
			
			var acc_name = "All Accounts";
			if(this_acc[0] > 0){
				for(var j=0; j<get_acc.length; j++){
					if(this_acc[0] == get_acc[j][0]){
						acc_name = get_acc[j][1];
					}
				}
			}
			
			stat_struct[3] += "<li id='"+offset+"' class='column ";
				stat_struct[3] += (sel_r_c[0][1] == offset) ? "selected" : "";
			stat_struct[3] += "'>";
				stat_struct[3] += "<div class='info'>";
					stat_struct[3] += "<div>";
						stat_struct[3] += "<span class='one'>"+(i+1)+".</span>";
						
						stat_struct[3] += "<span id='' class='five'>"+this_day+"</span>";
						stat_struct[3] += "<span class='four'>"+months[this_mnth[0]]+",</span>";
						stat_struct[3] += "<span class='three'>"+this_yr[0]+"</span>";
					stat_struct[3] += "</div>";
					// Separate divs to display in block/independently
					stat_struct[3] += "<div>";
						stat_struct[3] += "<span class='two'>"+acc_name+"</span>";
					stat_struct[3] += "</div>";
				stat_struct[3] += "</div>";
				stat_struct[3] += "<a href='#' class='clear'>&#x2715;</a>";
			stat_struct[3] += "</li>";
		}
		stat_struct[3] += "<br style='clear: both;' />";
		g_d_container.find("ul#columns-appended").html(stat_struct[3]);
		
		
		// # GROUPS
		stat_struct[4] += "<li class='grps-head'>";
		for(var i=0; i<data[0][0][0].length; i++){ // Head Row
			stat_struct[4] += "<div class='";
			if(i < 2){
				stat_struct[4] += "grps-num ";
			}
			if(i == 3){
				stat_struct[4] += "grps-total ";
			}
			if(i == 2){
				stat_struct[4] += "grps-names ";
			}
			if(i > 2){
				stat_struct[4] += "grps-data ";
			}
			stat_struct[4] += (sel_r_c[0][1] == i) ? "selected" : "";
			stat_struct[4] += "'>";
			if(i < 3){
				if(i == 0){
					stat_struct[4] += "<strong>S/N</strong>";
				}
				if(i == 1){
					stat_struct[4] += "<strong>Pos.</strong>";
				}
				if(i == 2){
					stat_struct[4] += "<strong>Group Names</strong>";
				}
				if(i > 2){ // Total column
					stat_struct[4] += "<strong></strong>";
					stat_struct[4] += "<strong></strong>";
				}
			}else{ // Subsequent columns
				stat_struct[4] += "<strong></strong>";
				stat_struct[4] += "<strong></strong>";
			}
			stat_struct[4] += "</div>";
		}
		stat_struct[4] += "</li>";
		
		for(var i=0; i<data[0][0].length; i++){ // Body Rows
			let row_each_cell = [[[], [[0, [0, 0]], [0, [0, 0]]]], [], []];
			row_each_cell = process_sel_row(data[0][0], row_each_cell, i);
			
			data[0][2][3][1][0][data[0][2][3][1][0].length] = 0;
			if(i == sel_r_c[0][0]){
				data[0][2][3][1][0][i] = 1;
			}
			
			stat_struct[4] += "<li class='grps-body ";
			stat_struct[4] += (sel_r_c[0][0] == i) ? "selected" : ""; // +1 excludes the caption row
			stat_struct[4] += "'>";
				for(var j=0; j<data[0][0][i].length; j++){
					stat_struct[4] += "<div id='"+i+"' class='";
					if(j < 2){
						stat_struct[4] += "grps-num ";
					}
					if(j == 2){
						stat_struct[4] += "grps-names ";
					}
					if(j == 3){
						stat_struct[4] += "grps-total ";
					}
					if(j > 2){
						stat_struct[4] += "grps-data ";
					}
					stat_struct[4] += (sel_r_c[0][1] == j) ? "selected " : ""; // For selected column
					if(data[0][2][3][1][0][i] == 1){
						if(sel_r_c[0][1] == j){
							stat_struct[4] += "intersection";
						}
					}
					stat_struct[4] += "' style='";
					stat_struct[4] += "'>";
					if(j < 4){
						if(j < 2){
							stat_struct[4] += data[0][0][i][j];
						}
						stat_struct[4] += (j == 0) ? "." : "";
						if(j == 2){
							stat_struct[4] += data[0][0][i][j][1]; // j is an array of Grp data
						}
						if(j > 2){
							stat_struct[4] += "<span>"+row_each_cell[0][1][0][0]+" </span>";
							stat_struct[4] += "<span>";
							stat_struct[4] += filter_currency(row_each_cell[0][1][0][1][data[0][2][2][2]]);
							stat_struct[4] += "</span>";
						}
					}else{
						stat_struct[4] += "<span>";
						stat_struct[4] += data[0][0][i][j][0]+" ";
						stat_struct[4] += "</span>";
						stat_struct[4] += "<span>";
						let sel_cash = (data[0][2][2][2] == 1) ? 3 : 2;
						stat_struct[4] += filter_currency(data[0][0][i][j][1][0][0][sel_cash]);
						stat_struct[4] += "</span>";
					}
				stat_struct[4] += "</div>";
			}
			stat_struct[4] += "</li>";
		}
		stat_struct[4] += "<br style='clear: both;' />";
		g_d_container.find("ul#groups-table").html(stat_struct[4]);
		
		g_d_container.find("div#days a").hover(
			function(){
				let state = (sel_r_c[0][1] > 0) ? "change-state" : "normal-state";
				$(this).addClass(state);
			},
			function(){
				$(this).attr("class", "");
			}
		).click(function(){
			for(let i=0; i<data[0][1][0].length; i++){
				let acc = data[0][1][0][i];
				if(acc[0] == data[0][2][0][0]){
					for(let j=0; j<acc[1].length; j++){
						let yr = acc[1][j];
						if(yr[0] == data[0][2][1][0]){
							for(let k=0; k<yr[1].length; k++){
								let mnth = yr[1][k];
								if(mnth[0] == data[0][2][1][1]){
									let sel_col = [i, j, k, $(this).attr("id")];
									if(assess_col(data[0][1][1], sel_col) == 0){ // New Append
										if(sel_r_c[0][1] > 0){
											data[0][1][1][sel_r_c[0][1]-4] = sel_col;
										}else{
											data[0][1][1][data[0][1][1].length] = sel_col;
										}
									}
								}
							}
						}
					}
				}
			}
			
			data[0][2][2][3][0] = 1; // Turn On Position
			var returned_data = stats_processor([[[], data[0][1], [[data[0][2][0][0], sel_acc], [data[0][2][1][0], data[0][2][1][1], $(this).attr("id"), data[0][2][1][3]], data[0][2][2], data[0][2][3]], data[0][3]], 1], 1);
			
			return false;
		});
		
		// Remove Column
		g_d_container.find("ul#columns-appended li a").click(function(){
			let col_index = Number($(this).closest("li").attr("id"));
			for(var i=0; i<data[0][0].length; i++){
				data[0][0][i].splice(col_index, 1);
			}
			
			data[0][1][1].splice(col_index-4, 1);
			data[0][2][3][1][1].splice(col_index-4, 1);
			
			// When a column was selected
			if(sel_r_c[0][1] > 4 && col_index > 4){
				if(sel_r_c[0][1] == col_index){
					data[0][2][3][0][1] = -1; // Reset
				}
				if(sel_r_c[0][1] > col_index){
					data[0][2][3][0][1] -= 1; // Shift down
				}
			}else{ // When at the base
				if(sel_r_c[0][1] == 4 && col_index > 4){
				}
				if(sel_r_c[0][1] == 4 && col_index == 4){
					data[0][2][3][0][1] = -1; // Reset
				}
				if(col_index == 4 && sel_r_c[0][1] > 4){
					data[0][2][3][0][1] -= 1; // Shift down
				}
			}
			
			data[0][2][2][3][0] = 1; // Turn On Position
			var returned_data = stats_processor([[data[0][0], data[0][1], [[data[0][2][0][0], sel_acc], [data[0][2][1][0], data[0][2][1][1], data[0][2][1][2], data[0][2][1][3]], data[0][2][2], data[0][2][3]], data[0][3]], 0], 1);
			
			return false;
		});
		
		g_d_container.find("ul#columns-appended li div.info").click(function(){
			var sel_trail = $(this), sel_col = sel_trail.closest("li").index();
			if(!sel_trail.closest("li").is(".selected")){
				// Must include Caption through li
				
				// Offsetted on element above to match Group Cell index
				data[0][2][3][0][1] = Number(sel_trail.closest("li").attr("id"));
				
				// All appended columns, when clicked let us know the one clicked. Helps the Hover state.
				for(var i=0; i<sel_r_c[1][1].length; i++){
					data[0][2][3][1][1][i] = 0;
				}
				data[0][2][3][1][1][sel_col] = 1;
			}else{
				// Must include Caption through li
				data[0][2][3][0][1] = -1;
				data[0][2][3][1][1][sel_col] = 0;
				
				g_d_container.find("div#selected-state div#sel-col").empty().css("display", "none");
				g_d_container.find("div#selected-state div#sel-cell").empty().css("display", "none");
			}
				
			data[0][2][2][3][0] = 0; // Turn Off Position
			var returned_data = stats_processor([[data[0][0], data[0][1], [[data[0][2][0][0], sel_acc], [data[0][2][1][0], data[0][2][1][1], data[0][2][1][2], data[0][2][1][3]], data[0][2][2], data[0][2][3]], data[0][3]], 0], 1);
		});
		
		// Column Hover
		g_d_container.find("ul#columns-appended li.column").hover(
			function(){
				var sel_trail = $(this);
				// Iterate the Groups Table
				g_d_container.find("ul#groups-table li").each(function(){ // Must include Caption through li
					var row = $(this), intersect = (sel_r_c[0][0] >= 0) ? 1 : 0;
					row.find("div.grps-data").each(function(){ // Each Cell
						var cell = $(this), sel_col = Number(sel_trail.attr("id"));
						if(cell.index() == sel_col){
							var cell_index = cell.index()-4;
							if(sel_r_c[1][1][cell_index] == 0){
								cell.addClass("selected");
								if(intersect == 1){
									cell.addClass("intersection");
								}
							}
						}
					});
				});
			},
			function(){
				g_d_container.find("ul#groups-table li").each(function(){ // Must include Caption through li
					$(this).find("div.grps-data").each(function(){ // Each Cell
						var cell = $(this), cell_index = cell.index()-4;
						if(sel_r_c[1][1][cell_index] == 0){
							cell.removeClass("selected").removeClass("intersection");
						}
					});
				});
			}
		);
		
		g_d_container.find("li.grps-body").click(function(){
			var sel_grp = $(this);
			if(!sel_grp.is(".selected")){
				data[0][2][3][0][0] = $(this).index()-1;
				
				// All rows, when clicked let us know the one clicked. Helps the Hover state.
				for(var i=0; i<sel_r_c[1][0].length; i++){
					data[0][2][3][1][0][i] = 0;
				}
				data[0][2][3][1][0][data[0][2][3][0][0]] = 1;
			}else{
				data[0][2][3][0][0] = -1;
				
				g_d_container.find("div#selected-state div#sel-row").empty().css("display", "none");
				g_d_container.find("div#selected-state div#sel-cell").empty().css("display", "none");
			}
			
			data[0][2][2][3][0] = 0; // Turn Off Position
			var returned_data = stats_processor([[data[0][0], data[0][1], [[data[0][2][0][0], sel_acc], [data[0][2][1][0], data[0][2][1][1], data[0][2][1][2], data[0][2][1][3]], data[0][2][2], data[0][2][3]], data[0][3]], 0], 1);
		}).hover(
			function(){
				var row = $(this), row_index = row.index(), intersect = (sel_r_c[0][1] > 0) ? 1 : 0;
				row.find("div.grps-data").each(function(){ // Each Cell
					var cell = $(this);
					if(intersect == 1){
						var cell_index = cell.index();
						if(cell_index == sel_r_c[0][1]){
							cell.addClass("intersection");
						}
					}
				});
			},
			function(){
				var row = $(this), row_index = row.index()-1;
				row.find("div.grps-data").each(function(){ // Each Cell
					var cell = $(this);
					if(sel_r_c[1][0][row_index] == 0){
						cell.removeClass("intersection");
					}
				});
			}
		);
	}
	
	return data[0];
}

function auth_users(){
	// window.general_data[4][0][0]: [0] All S-Us
	// window.general_data[4][0][0][1]: [0] Logged In U, [1] Admin
	// window.general_data[4][0][1] Auth. Us
	// window.general_data[4][0][2]: [0] Login Validation, [1] Login Request
	
	var sel_ids = [[], [], []];
	for(var i=0; i<window.general_data[4][0][0][0].length; i++){
		// Leave out all Auth. Users, they're already taken.
		if(!val_exist(window.general_data[4][0][0][0][i], window.general_data[4][0][1])){
			sel_ids[2][sel_ids[2].length] = window.general_data[4][0][0][0][i]; // Get just S-Us
		}
	}
	
	for(var i=0; i<window.general_data[4][0][1].length; i++){
		if(window.general_data[4][0][1][i] == window.general_data[4][0][0][1][1]){ // Get just the Admin
			sel_ids[0][sel_ids[0].length] = window.general_data[4][0][1][i];
		}else{ // Get all Auth. Users
			sel_ids[1][sel_ids[1].length] = window.general_data[4][0][1][i];
		}
	}
	
	// Admin only
	var user_data = fin_selected_data_2(sel_ids[0]);
	var arr = [user_data, "", "", false];
	var data = fin_show_list_1(arr, 1);
	$("article#finance li#auth-u section#one ul#one").html(data);
	
	// Auth. Users
	var user_data = fin_selected_data_2(sel_ids[1]);
	var arr = [user_data, "", "", false];
	var data = fin_show_list_1(arr, 1);
	$("article#finance li#auth-u section#one ul#two").html(data);
	
	// All Super-Users
	var user_data = fin_selected_data_2(sel_ids[2]);
	var arr = [user_data, "", "", false];
	var data = fin_show_list_1(arr, 1);
	$("article#finance li#auth-u section#two ul").html(data);
	
	if(window.general_data[4][0][0][1][0] != 1 && window.general_data[4][0][0][1][0] != window.general_data[4][0][0][1][1]){
		$("article#finance li#auth-u section#two ul li.fin_mem_row aside.two a, article#finance li#auth-u section#one ul#two li.fin_mem_row aside.two a").css("display", "none");
	}
	
	var new_id_set = window.general_data[4][0][1];
	$("article#finance li#auth-u section#two ul li.fin_mem_row aside.two a#one, article#finance li#auth-u section#one ul#two li.fin_mem_row aside.two a#two").click(function(){
		if($(this).attr("id") == "one"){ // Add
			new_id_set[new_id_set.length] = $(this).closest("aside").attr("id");
		}
		if($(this).attr("id") == "two"){ // Remove
			let mem_id = Number($(this).closest("aside").attr("id"));
		//console.log(new_id_set);
			for(var i=0; i<new_id_set.length; i++){
				if(new_id_set[i] == mem_id){
					new_id_set.splice(i, 1);
				}
			}
		}
		
		process_data([new_id_set, 1], "3");
		
		return false;
	});
}

function sel_account_timeline_data(sel_acc, timeline, amounts_data){
	var sel_month_data = window.general_data[0][1][timeline[0]][1][timeline[1]];
	
	var sel_tab = $("article#finance section#universal-tabs a.selected");
	for(var l=0; l<sel_month_data[1].length; l++){
		var this_data = sel_month_data[1][l];
		var account_id = this_data[1];
		
		if(sel_acc[0] == account_id){ // On Acc. Ids
			amounts_data = process_entry(this_data, amounts_data);
		}
	}
	
	return amounts_data;
}

function process_entry(this_data, amounts_data){
	var sel_tab = $("article#finance section#universal-tabs a.selected");
	// this_data[0][0]: [0] General Data, [1] User/Entry id/Approval
	// this_data[0][0][0]: [0] Custom Data, [1] Random Data, [2] Extra Data
	// this_data[0][1]: [0] Date array
	// this_data[0][1]: [1] Entry id
	var data_1 = this_data[0][0]; // Data
	var data_2 = this_data[0][1]; // Date & Account id
	
	var group_controls = data_1[0][0][0][0];
	var indiv_controls = data_1[0][0][0][1];
	var group_data = data_1[0][0][1][0];
	var indiv_data = data_1[0][0][1][1];
	var extra_data = data_1[0][2];
	var entry_controls = extra_data[0][1];
	
	var action_type = data_1[1][0][0]; // Action Type: 0/1 'Remove/Save'
	var sel_action_type = data_1[1][0][1][action_type];
	
	// In New Entry, do not include selected Entry to be changed to Total Sum
	var exclude = (sel_tab.index() == 0 && window.general_data[1][1] == data_2[1]) ? 1 : 0;
	if(exclude == 0){
		var return_data = figure_structure(data_1[0][0], entry_controls[2]);
		if(sel_action_type[0] == 1){ // If Approved
			if(entry_controls[0] == 1){
				amounts_data[0][0][3] += return_data[0][0]; // Deposited
				amounts_data[1][1][1] += 1; // Approved
			}else{
				amounts_data[0][0][2] += return_data[0][0]; // Withdrawn
				amounts_data[1][1][0] += 1; // Approved
			}
		}else{ // Unapproved
			if(entry_controls[0] == 1){
				amounts_data[0][1][0][1] += return_data[0][0]; // Deposited
				amounts_data[1][0][1] += 1; // Unapproved
			}else{
				amounts_data[0][1][0][0] += return_data[0][0]; // Withdrawn
				amounts_data[1][0][0] += 1; // Unapproved
			}
		}
	}
	
	return amounts_data;
}

function sum_all_entries_in_account(sel_ids){
	var amounts_data = [[[0.00, 0.00, 0.00, 0.00, 0.00], [[0.00, 0.00], 0.00]], [[0, 0], [0, 0]]];
	for(var i=0; i<sel_ids.length; i++){
		for(var j=0; j<window.general_data[0][1].length; j++){ // Year
			for(var k=0; k<window.general_data[0][1][j][1].length; k++){ // Month
				//console.log(amounts_data);
				amounts_data = sel_account_timeline_data(sel_ids[i], [j, k], amounts_data);
			}
		}
	}
	
	// Available Amount with Approved
	// [0][0][0] Inline Withdrawals; [0][0][1] Inline Deposits
	// [0][0][2] All Withdrawals; [0][0][3] All Deposit
	amounts_data[0][0][4] = amounts_data[0][0][3] - amounts_data[0][0][2];
	amounts_data[0][1][1] = amounts_data[0][0][4];
	// Estimated Amount with Unapproved
	amounts_data[0][1][1] -= amounts_data[0][1][0][0]; // Subtract Unapproved Withdrawal
	amounts_data[0][1][1] += amounts_data[0][1][0][1]; // Add Unapproved Deposit
	
	return amounts_data;
}

function get_stats(acc_data, stats=[], n=[1, 0]){
	if(n[0] == 1){
		if(stats[0].length > 0){
			if(stats[0][n[1]][0][1] == acc_data[1]){ // Make changes to existing index
				stats[0][n[1]][2] += 1;
				n[0] = 0;
			}else{
				n[1] += 1;
				if(n[1] >= stats[0].length){ // Could not find a match, append new
					stats[0][n[1]] = [acc_data, [], 1];
					n[0] = 0;
				}
			}
		}else{ // On the very first call when empty.
			stats[0][n[1]] = [acc_data, [], 1];
			n[0] = 0;
		}
		
		return get_stats(acc_data, stats, n);
	}else{
		return stats;
	}
}

function sel_timeline_data(sel_ids, timeline, entry_type=[0, 0]){
	var sel_account = [], sel_entry = [], acc_data = [], stats = [[], 0];
	var this_data = window.general_data[0][1][timeline[0]][1][timeline[1]][1];
	
	for(var i=0; i<sel_ids.length; i++){
		for(var j=0; j<this_data.length; j++){
			var account_id = this_data[j][1];
			if(sel_ids[i][0] == account_id){
				acc_data[acc_data.length] = sel_ids[i];
				sel_account[sel_account.length] = this_data[j]; // Acc. related Entries
			}
		}
	}
	
	for(var i=0; i<acc_data.length; i++){
		stats = get_stats(acc_data[i], stats);
	}
	
	for(var i=0; i<stats[0].length; i++){
		// Index 0: Amounts
		// Index 1: Transaction_info[Unapproved[0'Withdrawn', 0'Deposited'], Approved[0'Withdrawn', 0'Deposited']]
		var amounts_data = [[[0.00, 0.00, 0.00, 0.00, 0.00], [[0.00, 0.00], 0.00]], [[0, 0], [0, 0]]];
		
		amounts_data = sel_account_timeline_data(stats[0][i][0], [timeline[0], timeline[1]], amounts_data);
		
		amounts_data[0][0][4] = amounts_data[0][0][3] - amounts_data[0][0][2];
		amounts_data[0][1][1] = amounts_data[0][0][4];
		amounts_data[0][1][1] -= amounts_data[0][1][0][0]; // Subtract Unapproved Withdrawal
		amounts_data[0][1][1] += amounts_data[0][1][0][1]; // Add Unapproved Deposit
		
		stats[0][i][1] = amounts_data;
		stats[1] += stats[0][i][2];
	}
	

	if(entry_type[0] == 1){ // Controller 0/1
		for(var i=0; i<sel_account.length; i++){
			// sel_account[i][0][0]: [0] General Data, [1] User/Entry id/Approval
			// sel_account[i][0][0][0]: [0] Custom Data, [1] Random Data, [2] Extra Data
			// sel_account[i][0][1]: [0] Date array
			// sel_account[i][0][1]: [1] Entry id
			
			var data_1 = sel_account[i][0][0][0]; // Data
			var data_2 = sel_account[i][0][1]; // Date & Account id
			var group_controls = data_1[0][0][0];
			var indiv_controls = data_1[0][0][1];
			var group_data = data_1[1][0];
			var indiv_data = data_1[1][1];
			var extra_data = sel_account[i][0][0][0][2];
			var entry_controls = extra_data[0][1];
			
			if(sel_account[i][0][1][1] == entry_type[1]){ // Entry id
				sel_entry = sel_account[i];
			}
		}
	}
	
	return [sel_account, sel_entry, stats];
}

function timeline_processor(sel_action, sel_timeline){
	var sel_ids = get_all_account_ids([], window.general_data[3][1]);
	if(sel_action == 1){
		var amounts = sum_all_entries_in_account(sel_ids);
		
		if(window.general_data[5][0] == 1){
			reset_data();
			window.general_data[5][0] = 0;
		}
		
		//console.log(window.entry_mode_data[0]);
		var return_data = figure_structure(window.entry_mode_data[0], window.general_data[3][2]);
		if(window.general_data[3][0] == 0){ // Withdrawal
			amounts[0][1][1] = amounts[0][0][4] - return_data[0][0];
		}else{ // Deposit
			amounts[0][1][1] = amounts[0][0][4] + return_data[0][0];
		}
		
		if(amounts[0][0][4] == 0){
			// Caution is on index 1
			required_box(0, [$("article#finance li#new-entry section#one ul#two li#two select"), $("article#finance li#new-entry section#two")], 1);
		}else{
			required_box(1, [$("article#finance li#new-entry section#one ul#two li#two select"), $("article#finance li#new-entry section#two")], 1);
		}
		
		if(window.general_data[3][0] == 0 && amounts[0][1][1] <= 0.00){ // In withdrawal & not enough funds
			$("article#finance li#new-entry section#six").css("display", "none");
			required_box(0, [$("article#finance li#new-entry section#six"), $("article#finance li#new-entry section#two")], 5);
		}else{
			$("article#finance li#new-entry section#six").css("display", "block");
			required_box(1, [$("article#finance li#new-entry section#six"), $("article#finance li#new-entry section#two")], 5);
		}
		
		$("article#finance li#new-entry section#five span#one div#two h3#two").text(filter_currency(amounts[0][0][4]));
		$("article#finance li#new-entry section#five span#one div#two h3#three").text(filter_currency(amounts[0][1][1]));
	}
	
	if(sel_action == 2){
		var timeline = [[], []], structure = ["", "", ""], months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		
		for(var i=0; i<window.general_data[0][1].length; i++){
			timeline[0][timeline[0].length] = window.general_data[0][1][i][0];
			for(var j=0; j<window.general_data[0][1][i][1].length; j++){
				timeline[1][timeline[1].length] = window.general_data[0][1][i][1][j][0];
			}
		}
		
		for(var i=0; i<timeline[0].length; i++){ // Compose Year
			structure[0] += "<a href='#' id='"+i+"' class='";
			if(window.general_data[1][2][0][1] >= 0){
				structure[0] += (i == window.general_data[1][2][0][1]) ? "selected" : ""; // Year
			}else{
				window.general_data[1][2][0][1] = timeline[0].length-1;
				structure[0] += (i == window.general_data[1][2][0][1]) ? "selected" : "";
			}
			structure[0] += "'>"+timeline[0][i]+"</a>";
		}
		for(var i=0; i<timeline[1].length; i++){ // Compose Month
			structure[1] += "<a href='#' id='"+i+"' class='";
			if(window.general_data[1][2][1][1] >= 0){
				structure[1] += (i == window.general_data[1][2][1][1]) ? "selected" : ""; // Month
			}else{
				window.general_data[1][2][1][1] = timeline[1].length-1;
				structure[1] += (i == window.general_data[1][2][1][1]) ? "selected" : "";
			}
			structure[1] += "'>"+months[Number(timeline[1][i])-1]+"</a>";
		}
		$("article#finance li#all-entries section#two ul#one li#one").html(structure[0]);
		$("article#finance li#all-entries section#two ul#one li#two").html(structure[1]);
		
		var sel_data = sel_timeline_data(sel_ids, [window.general_data[1][2][0][1], window.general_data[1][2][1][1]]); // Only for selected timeline
		var amounts = sum_all_entries_in_account(sel_ids);
		
		sel_data[2][0].reverse();
		sel_data[0].reverse();
		structure[2] += "<ul class='one'>";
		structure[2] += "<li class='first-row'>";
			structure[2] += "<div id='one'><span id='one'>Withdrawn Total: <strong></strong></span><span id='two' class='gen-total-2'>Overall Withdrawn Total: <strong></strong></span></div>";
			structure[2] += "<div id='two'><span id='one'>Deposited Total: <strong></strong></span><span id='two' class='gen-total-2'>Overall Deposited Total: <strong></strong></span></div>";
			structure[2] += "<div id='three'><span id='one' class='gen-total-1'>Available Balance: <strong></strong></span><span id='two' class='gen-total-3'>Estimated Balance: <strong></strong></span></div>";
		structure[2] += "</li>";
		structure[2] += "<li class='second-row'>";
			suffix_1 = (sel_data[2][0].length > 1) ? "s" : "";
			suffix_2 = (sel_data[2][1] > 1) ? "ies" : "y";
			structure[2] += "<h2>"+sel_data[2][0].length+" Account"+suffix_1+"; "+sel_data[2][1]+" Entr"+suffix_2+".</h2>";
			structure[2] += "<div id='acc-data'>";
			for(var i=0; i<sel_data[2][0].length; i++){
				// sel_data[2][0][i]: [1] Amount Data
				// sel_data[2][0][i][1]: [0] Transaction Amount, [1] Transaction Info
				// sel_data[2][0][i][1][1]: [0] Unapproved, [1] Approved
				suffix = (sel_data[2][0][i][2] > 1) ? "ies" : "y";
				var unapp_data = sel_data[2][0][i][1][1][0];
				var app_data = sel_data[2][0][i][1][1][1];
				var unapp_num = unapp_data[0] + unapp_data[1];
				var app_num = app_data[0] + app_data[1];
				
				amounts[0][0][1] += sel_data[2][0][i][1][0][0][3]; // Deposited
				amounts[0][0][0] += sel_data[2][0][i][1][0][0][2]; // Withdrawn
				
				structure[2] += "<div class='accounts' style='padding: 10px; border: 1px solid #ccc;'>";
					structure[2] += "<div>";
						structure[2] += "<span>"+(i+1)+".</span>";
						structure[2] += "<span>"+sel_data[2][0][i][0][1]+": "+sel_data[2][0][i][2]+" Entr"+suffix+"; "+".</span>";
					structure[2] += "</div>";
					structure[2] += "<div>";
						structure[2] += "<span class='unapproved'>";
							structure[2] += "<span class='one'>";
								structure[2] += "Unapproved: "+unapp_num;
							structure[2] += "</span>";
							structure[2] += "<span class='two'>";
								structure[2] += "Withdrawn: "+unapp_data[0];
								structure[2] += ", Amount: <strong>"+filter_currency(sel_data[2][0][i][1][0][1][0][0])+"</strong>";
								structure[2] += "; Deposited: "+unapp_data[1];
								structure[2] += ", Amount: <strong>"+filter_currency(sel_data[2][0][i][1][0][1][0][1])+"</strong>";
								structure[2] += ".";
							structure[2] += "</span>";
						structure[2] += "</span>";
						structure[2] += "<span class='approved'>";
							structure[2] += "<span class='one'>";
								structure[2] += "Approved: "+app_num;
							structure[2] += "</span>";
							structure[2] += "<span class='two'>";
								structure[2] += "Withdrawn: "+app_data[0];
								structure[2] += ", Amount: <strong>"+filter_currency(sel_data[2][0][i][1][0][0][2])+"</strong>";
								structure[2] += "; Deposited: "+app_data[1];
								structure[2] += ", Amount: <strong>"+filter_currency(sel_data[2][0][i][1][0][0][3])+"</strong>";
								structure[2] += ".";
							structure[2] += "</span>";
						structure[2] += "</span>";
						structure[2] += "<span class='acc-totals'>";
							structure[2] += "<span class='one'>";
							structure[2] += "Available Balance: <strong>"+filter_currency(sel_data[2][0][i][1][0][0][4])+"</strong>";
							structure[2] += "</span>";
							structure[2] += "<span class='two'>";
							structure[2] += "Estimated Balance: <strong>"+filter_currency(sel_data[2][0][i][1][0][1][1])+"</strong>";
							structure[2] += "</span>";
						structure[2] += "</span>";
					structure[2] += "</div>";
				structure[2] += "</div>";
			}
			structure[2] += "</div>";
		structure[2] += "</li>";
		for(var i=0; i<sel_data[0].length; i++){
			// sel_data[0][i]: [0] General Data, [1] Account id
			// sel_data[0][i][0][0]: [0] General Data, [1] User/Entry id/Approval
			// sel_data[0][i][0][0][0]: [0] Custom Data, [1] Random Data, [2] Extra Data
			// sel_data[0][i][0][1]: [0] Date array
			// sel_data[0][i][0][1]: [1] Entry id
			// sel_data[0][i][0][1]: [0] Approval Status, [1] Entry Id
			// sel_data[0][i][0][1][0]: [0] Action Type, [1] Approval Container
			// sel_data[0][i][0][1][0][1]: [0] Action Type 'Remove', [1] Action Type 'Save'
			
			var data_1 = sel_data[0][i][0][0][0]; // Data
			var data_2 = sel_data[0][i][0][1]; // Date & Entry id
			var group_controls = data_1[0][0][0];
			var indiv_controls = data_1[0][0][1];
			var group_data = data_1[1][0];
			var indiv_data = data_1[1][1];
			var extra_data = sel_data[0][i][0][0][0][2];
			var entry_controls = extra_data[0][1];
			
			var action_type = sel_data[0][i][0][0][1][0][0]; // Action Type: 0/1 'Remove/Save'
			var sel_action_type = sel_data[0][i][0][0][1][0][1][action_type];
			
			var return_data = figure_structure(data_1[0], entry_controls[2]);
			
			structure[2] += "<li id='"+sel_data[0][i][1]+"' class='one body-rows'>";
				structure[2] += "<div class='layer-one'>";
					structure[2] += "<span class='one'>"+(i+1)+".</span>";
					structure[2] += "<span class='two'>"+data_2[0][2]+"</span>"; // Day
					//structure[2] += "<span class='three'>"+sel_data[0][i][0][1][1]+"</span>"; // Entry Id
					structure[2] += "<span class='three' style='color: #";
					structure[2] += (sel_action_type[0] == 1) ? "33cc33" : "ffcc00";
					structure[2] += "; background-color: ";
					structure[2] += (sel_action_type[0] == 1) ? "rgba(51, 255, 51, .1)" : "rgba(255, 204, 0, .1)";
					structure[2] += "; border: 1px solid #";
					structure[2] += (sel_action_type[0] == 1) ? "33cc33" : "ffcc00";
					structure[2] += ";'>";
					structure[2] += (sel_action_type[0] == 1) ? "&#x2713;" : "&#x2715;"; // Approved/Unapproved
					structure[2] += "</span>";
					structure[2] += "<span class='four'>";
						structure[2] += "<a href='#' class='selected'>Custom Entry</a>";
						structure[2] += "<a href='#'>Random Entry</a>";
					structure[2] += "</span>";
				structure[2] += "</div>";
				structure[2] += "<div class='layer-two'>";
					// Custom Data
					structure[2] += "<div class='custom'>";
						structure[2] += "<div class='one lines'>";
							structure[2] += "<span>Account: ";
							for(var j=0; j<window.general_data[0][0][0].length; j++){
								if(window.general_data[0][0][0][j][1][2] == entry_controls[1]){
									structure[2] += window.general_data[0][0][0][j][0][0];
								}
							}
							structure[2] += ";</span>";
							structure[2] += "<span>";
							structure[2] += sel_label_tab(extra_data[0][0]);
							structure[2] += ";</span>";
						structure[2] += "</div>";
						structure[2] += "<div class='two lines'>";
							structure[2] += "<span>Transaction: ";
							structure[2] += (entry_controls[0] == 1) ? "Deposit" : "Withdrawal";
							structure[2] += "</span>";
						structure[2] += "</div>";
						structure[2] += "<div class='three lines'>Comment: "+extra_data[2]+"</div>";
						structure[2] += "<div class='four lines'>";
							structure[2] += "<div class='one'>";
								if(group_controls[0] == 1){ // Percentage
									structure[2] += "<h3 class='one'>";
										structure[2] += "Percentage";
									structure[2] += "</h3>";
									structure[2] += "<span class='two'>";
										structure[2] += return_data[1][0];
										//structure[2] += filter_currency(return_data[1][0]);
									structure[2] += "</span>";
									structure[2] += "<strong class='one'>";
										//structure[2] += "Total: "+return_data[0][1][0];
										structure[2] += "Total: "+filter_currency(return_data[0][1][0]);
									structure[2] += "</strong>";
								}
							structure[2] += "</div>";
							structure[2] += "<div class='two'>";
								if(group_controls[1] == 1){ // Denomination
									structure[2] += "<h3 class='one'>";
										structure[2] += "Denominations";
									structure[2] += "</h3>";
									structure[2] += "<span class='two'>";
										structure[2] += return_data[1][1];
										//structure[2] += filter_currency(return_data[1][1]);
									structure[2] += "</span>";
									structure[2] += "<strong class='one'>";
										//structure[2] += "Total: "+return_data[0][1][1];
										structure[2] += "Total: "+filter_currency(return_data[0][1][1]);
									structure[2] += "</strong>";
								}
							structure[2] += "</div>";
							structure[2] += "<div class='three'>";
								if(group_controls[2] == 1){ // Figures
									structure[2] += "<h3 class='one'>";
										structure[2] += "Figures";
									structure[2] += "</h3>";
									structure[2] += "<span class='two'>";
										structure[2] += return_data[1][2];
										//structure[2] += filter_currency(return_data[1][2]);
									structure[2] += "</span>";
									structure[2] += "<strong class='one'>";
										//structure[2] += "Total: "+return_data[0][1][2];
										structure[2] += "Total: "+filter_currency(return_data[0][1][2]);
									structure[2] += "</strong>";
								}
							structure[2] += "</div>";
							structure[2] += "<div class='four'>";
								if(indiv_controls == 1){ // Individuals
									structure[2] += "<h3 class='one'>";
										structure[2] += "Individuals/Members";
									structure[2] += "</h3>";
									structure[2] += "<span class='two'>";
										structure[2] += return_data[1][3];
										//structure[2] += filter_currency(return_data[1][3]);
									structure[2] += "</span>";
									structure[2] += "<strong class='one'>";
										//structure[2] += "Total: "+return_data[0][1][3];
										structure[2] += "Total: "+filter_currency(return_data[0][1][3]);
									structure[2] += "</strong>";
								}
							structure[2] += "</div>";
						structure[2] += "</div>";
						structure[2] += "<div class='five lines'>";
							structure[2] += "<h3 class='one'>";
								structure[2] += "Total Sum: ";
								//structure[2] += return_data[0][0];
								structure[2] += filter_currency(return_data[0][0]);
							structure[2] += "</h3>";
						structure[2] += "</div>";
						structure[2] += "<div id='"+data_2[1]+"' class='six lines'>";
							structure[2] += "<a href='#' id='one'>Update</a>";
							// Action Type: 0/1 'Remove/Save'
							structure[2] += (action_type > 0) ? "<a href='#' id='two'>Remove</a>" : "";
							// Status: 0/1 'Unapproved/Approved'
							structure[2] += (sel_action_type[0] == 0) ? "<a href='#' id='three'>Approve This ( &#x2713; )</a>" : "";
						structure[2] += "</div>";
						structure[2] += "<div class='seven lines'></div>";
						structure[2] += "<div class='eight lines'>";
							structure[2] += "<div class='one'>";
								// sel_data[0][i][0][0][1][1][1][0]: Action Type
								var approved_by_U = [[], []], approval_progress = (sel_action_type[1][0][2] == 1) ? 66 : 33;
								
								for(var j=0; j<sel_action_type[1][1].length; j++){
									if(sel_action_type[1][1][j][2] == 1){ // Admin
										approved_by_U[0][approved_by_U[0].length] = sel_action_type[1][1][j];
										approval_progress += 66;
										author = 1;
									}else{ // S-U
										approved_by_U[1][approved_by_U[1].length] = sel_action_type[1][1][j];
										approval_progress += 33;
									}
								}
								if(approval_progress > 99){
									approval_progress = 99;
								}
								
								structure[2] += "<span class='one' style='";
								// Autho/Admin
								structure[2] += (sel_action_type[1][0][2] == 1) ? "border: 1px solid #ee4444;" : "";
								structure[2] += "'>";
									// Entry Author/Keeper
									structure[2] += sel_action_type[1][0][1];
								structure[2] += "</span>";
								if(approved_by_U[0].length > 0){
									structure[2] += "<span class='two'>";
										// Has just a single content but can sometimes be empty.
										structure[2] += approved_by_U[0][0][1];
									structure[2] += "</span>";
								}
							structure[2] += "</div>";
							structure[2] += "<div class='two'>";
								for(var j=0; j<approved_by_U[1].length; j++){
									structure[2] += "<span>";
										structure[2] += approved_by_U[1][j][1];
									structure[2] += "</span>";
								}
							structure[2] += "</div>";
							structure[2] += "<div class='three'>";
								structure[2] += "<span id='"+approval_progress+"'>"+approval_progress+" %</span>";
							structure[2] += "</div>";
							//console.log(sel_action_type[1]);
						structure[2] += "</div>";
					structure[2] += "</div>";
					// Random Data
					structure[2] += "<div class='random'>";
						structure[2] += "<ul>";
						for(var j=0; j<sel_data[0][i][0][0][0][1][1].length; j++){
							var ran_data = sel_data[0][i][0][0][0][1][1][j];
							
							structure[2] += "<li style='padding: 10px; border: 1px solid green;'>";
								structure[2] += "<div>";
								structure[2] += (ran_data[0] == "") ? "Collection "+(j+1) : ran_data[0];
								structure[2] += "</div>";
								structure[2] += "<ul>";
								for(var k=0; k<ran_data[1].length; k++){
									structure[2] += "<li style='margin-bottom: 10px; padding: 10px; border: 1px solid #eee;'>";
										structure[2] += "<div>";
										structure[2] += (ran_data[1][k][0] == "") ? "Entry "+(k+1) : ran_data[1][k][0];
										structure[2] += "</div>";
										structure[2] += "<ul>";
										var ran_ent_total = filter_currency(0.00);
										for(var l=0; l<ran_data[1][k][1].length; l++){
											var operator_type = (ran_data[1][k][1][l][1] == 0 || ran_data[1][k][1][l][1] == 1) ? true : false;
											var operator = ran_data[1][k][1][l][1];
											var number = Number(ran_data[1][k][1][l][0][0]);
											var operand = Number(ran_data[1][k][1][l][0][1]);
											var mode = ran_data[1][k][1][l][1];
											
											structure[2] += "<li>";
												structure[2] += "<span class='figure'>"+(l+1)+".</span>";
												structure[2] += "<span class='figure'>"+filter_currency(ran_data[1][k][1][l][0][0])+"</span>";
												structure[2] += "<span class='operator figure'>";
												if(mode == 0){
													structure[2] += "+";
												}
												if(mode == 1){
													structure[2] += "-";
												}
												if(mode == 2){
													structure[2] += "x";
												}
												if(mode == 3){
													structure[2] += "/";
												}
												structure[2] += "</span>";
												structure[2] += "<span class='operand figure'>";
												if(operator_type){
													structure[2] += filter_currency(ran_data[1][k][1][l][0][1]);
												}else{
													structure[2] += ran_data[1][k][1][l][0][1];
												}
												structure[2] += "</span>";
												structure[2] += "<span class='figure'>=</span>";
												structure[2] += "<span class='figure'>"+filter_currency(sum_2([number, operand], operator))+"</span>";
												if(l == ran_data[1][k][1].length-1){
													ran_ent_total = filter_currency(sum_2([number, operand], operator));
												}
											structure[2] += "</li>";
										}
										structure[2] += "<br style='clear: both'/>";
										structure[2] += "</ul>";
										structure[2] += "<div>";
										structure[2] += "Total: "+ran_ent_total;
										structure[2] += "</div>";
									structure[2] += "</li>";
								}
								structure[2] += "<br style='clear: both'/>";
								structure[2] += "</ul>";
							structure[2] += "</li>";
						}
						structure[2] += "<br style='clear: both'/>";
						structure[2] += "</ul>";
					structure[2] += "</div>";
				structure[2] += "</div>";
			structure[2] += "</li>";
		}
		structure[2] += "<br style='clear: both'/>";
		structure[2] += "</ul>";
		$("article#finance li#all-entries section#two ul#one li#three").empty().html(structure[2]);
		
		// Withdrawals
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.first-row div#one span#one strong").text(filter_currency(amounts[0][0][0]));
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.first-row div#one span#two strong").text(filter_currency(amounts[0][0][2]));
		
		// Deposits
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.first-row div#two span#one strong").text(filter_currency(amounts[0][0][1]));
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.first-row div#two span#two strong").text(filter_currency(amounts[0][0][3]));
		
		// Total Sums
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.first-row div#three span#one strong").text(filter_currency(amounts[0][0][4]));
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.first-row div#three span#two strong").text(filter_currency(amounts[0][1][1]));
		
		$("article#finance li#all-entries section#two ul#one li#three ul li.second-row h2").click(function(){
			var overall_height = 0;
			
			if(!$(this).is(".selected")){
				$(this).addClass("selected");
				$(this).closest("li.second-row").find("div#acc-data div.accounts").each(function(){
					overall_height += $(this).height()+20;
				});
			}else{
				$(this).removeClass("selected");
			}
			
			$(this).closest("li.second-row").find("div#acc-data").animate( {height: overall_height+"px"}, "slow" );
		});
		
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.one div.layer-one span a").click(function(){
			$(this).closest("div.layer-one").find("span a").removeClass("selected");
			$(this).addClass("selected");
			
			$(this).closest("li.one").find("div.layer-two div.custom").css("display", "block");
			$(this).closest("li.one").find("div.layer-two div.random").css("display", "none");
			if($(this).index() == 1){
				$(this).closest("li.one").find("div.layer-two div.custom").css("display", "none");
				$(this).closest("li.one").find("div.layer-two div.random").css("display", "block");
			}
			
			return false;
		});
		
		$("article#finance li#all-entries section#two ul#one li#one a").click(function(){
			$("article#finance li#all-entries section#two ul#one li#one a").removeClass("selected");
			$(this).addClass("selected");
			window.general_data[1][2][0][1] = Number($(this).attr("id")); // Year; takes index
			window.general_data[1][2][1][1] = Number($("article#finance li#all-entries section#two ul#one li#two a.selected").attr("id")); // Month; takes index
			
			timeline_processor(2, []);
			
			return false;
		});
		$("article#finance li#all-entries section#two ul#one li#two a").click(function(){
			$("article#finance li#all-entries section#two ul#one li#two a").removeClass("selected");
			$(this).addClass("selected");
			window.general_data[1][2][0][1] = Number($("article#finance li#all-entries section#two ul#one li#one a.selected").attr("id")); // Year; takes index
			window.general_data[1][2][1][1] = Number($(this).attr("id")); // Month; takes index
			
			timeline_processor(2, []);
			
			return false;
		});
		
		$("article#finance li#all-entries section#two ul#one li#three ul.one li.one div.layer-two div.custom div.six.lines a").click(function(){
			var acc_id = $(this).closest("li.body-rows").attr("id");
			var entry_id = Number($(this).closest("div.six.lines").attr("id"));
			// sel_data: [0] All Entries under selected Account, [1] A Single 'selected' Entry, [2] Extra Info on returned Entries
			//var sel_data = sel_timeline_data([acc_id], [1, entry_id]);
			var sel_data = sel_timeline_data([acc_id], [window.general_data[1][2][0][1], window.general_data[1][2][1][1]], [1, entry_id]);
			let old_entry_id = window.general_data[1][1];
			
			window.entry_mode_data = sel_data[1][0][0][0];
			window.general_data[2][0] = 1;
			window.general_data[1][0] = acc_id;
			window.general_data[1][1] = entry_id;

			if($(this).attr("id") == "two" || $(this).attr("id") == "three"){ // For All Entries
				var index = $(this).closest("li.one.body-rows").index()+1;
				window.general_data[5][1][0] = "article#finance li#all-entries section#two ul#one li#three ul li.one.body-rows:nth-child("+index+") div.layer-two div.custom div.seven.lines";
			}else{ // For New Entry
				// Will be set where New/Save btn is
			}
			window.general_data[5][1][1] = 1; // Don't show extra info
			
			if($(this).attr("id") == "one"){
				let sel_label = [0, 0];
				$("input[type=radio].memList_mode").each(function(){
					//console.log("Okay we got here..");
					$(this).closest("label.radioLarge").removeClass("sel-label");
					if($(this).attr("lblid") == window.entry_mode_data[2][0][0][0]){
						$(this).attr("checked", "checked");
						$(this).closest("label.radioLarge").addClass("sel-label");
						sel_label[0] = $(this).attr("lblid");
						
						if($(this).val() != "on"){ // If not on All
							$("div#"+$(this).val()).css("display", "block");
							$("div#list-mode-submenu div#"+$(this).val()+" a").removeClass("sel-tab");
							$("div#list-mode-submenu div#"+$(this).val()+" a").each(function(){
								if($(this).attr("grpid") == window.entry_mode_data[2][0][0][2]){
									$("a#"+$(this).attr("id")).addClass("sel-tab");
								}
							});
							sel_label[1] = $("div#list-mode-submenu div#"+$(this).val()+" a.sel-tab").attr("id");
						}else{
							sel_label[1] = $(this).attr("id");
							$("div#list-mode-submenu div").css("display", "none");
						}
					}
				});
				var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
				if(make_cookie(cookieData, "check")){
					make_cookie(cookieData, "remove");
				}
				var cookieData = {main_menu:sel_label[0], sub_menu:sel_label[1]};
				make_cookie(cookieData, "set");
				var tab_data = navOn_pageLoad();
				window.fin_main_menu = tab_data[0];
				window.fin_sub_menu = tab_data[1];
				window.fin_sel_label = tab_data[2];
				
				fin_get_downloadedMems_data();
				
				window.general_data[3][1] = acc_id; // Serves Update/Change
				window.general_data[4][0][2][1] = 3;
				
				$("article#finance section#universal-tabs a").removeClass("selected");
				$("article#finance section#universal-tabs a:nth-child(1)").addClass("selected");
				$("article#finance ul#universal-data li.universal-data").css("display", "none");
				$("article#finance ul#universal-data li.universal-data:nth-child(1)").css("display", "block");
				"article#finance li#new-entry section#three ";
				
				$("article#finance li#new-entry section#one h3#one").html(sel_label_tab(window.entry_mode_data[2][0][0]));
				$("article#finance li#new-entry section#one textarea").val(window.entry_mode_data[2][2]);
				// Date
				$("article#finance li#new-entry section#three div.date-action:nth-child(1) span:nth-child(1)").attr("id", window.entry_mode_data[2][1]).find("em").html(sel_data[1][0][1][0][1]);
				
				//console.log(window.entry_mode_data[2]);
				var transact_state = window.entry_mode_data[2][0][1];
				var transact_type = $("article#finance li#new-entry section#one ul#two li#one select");
				transact_type.val(transact_state[0]);
				var desc_action = $("article#finance li#new-entry section#one ul#one li#two span");
				var desc_txt = (transact_type.val() == 1) ? "into" : "from";
				desc_action.text(desc_txt+":");
				
				display_currencies(0, []);
				timeline_processor(1, []);
			}
			
			if($(this).attr("id") == "two"){
				var mess = "";
				mess += "<p>This Entry is Unapproved. Requests to Remove Unapproved Entries does not need further Approvals. When proceeded, this action will take place immediately.";
				mess += "<br /><br />Do you want to proceed??</p>";
				var confirm = mess+"<a href='#'>Yes</a><a href='#'>No</a>";
				
				if(sel_data[1][0][0][1][0][1][1][0] == 0){ // Status
					$(window.general_data[5][1][0]+" .approvals").removeClass("hide").find("div.one.confirm").html(confirm);
					
					$(window.general_data[5][1][0]+" .approvals div.one.confirm a").click(function(event){
						if($(this).index() == 1){ // Proceed; <p> is index() 0
							// 4 in PHP only removes
							process_data([[window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]], 4], "2");
						}else{
							$(window.general_data[5][1][0]+" .approvals div.one.confirm").empty();
							$(window.general_data[5][1][0]+" .approvals").addClass("hide");
						}
						return false;
					});
					/* prompt_box(mess, "", "", false);
					
					$(".promt_me").click(function(){
						if(window.prompt_state){
							
							window.prompt_state = false;
						}
					}); */
				}else{
					// 4 in PHP only removes
					process_data([[window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]], 4], "2");
				}
			}
			
			if($(this).attr("id") == "three"){
				//console.log(window.general_data[4][1][0]);
				
				// Show on 2, collapse otherwise
				if(window.general_data[4][1][1] == 0 || window.general_data[1][1] != old_entry_id){
					window.general_data[4][1][1] = 2;
				}else{
					window.general_data[4][1][1] += 1;
				}
				if(window.general_data[4][1][1] > 2){
					window.general_data[4][1][1] = 1;
				}
				process_data([[window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]], 3], "2");
			}
			
			return false;
		});
		
		$("article#finance li#all-entries section#two ul#one li#three ul li.one.body-rows").each(function(){
			var statuse_progress = $(this).find("div.layer-two div.custom div.eight.lines"), progress_width = 0;
			var this_num = statuse_progress.width() / 3;
			
			if(statuse_progress.find("div.three span").attr("id") == 33){
				progress_width = this_num;
			}else{
				if(statuse_progress.find("div.three span").attr("id") == 66){
					progress_width = this_num * 2;
				}else{
					progress_width = statuse_progress.width();
				}
			}
			statuse_progress.find("div.three span").css( {width: (progress_width-25)+"px"} );
		});
	}
}

function get_all_account_ids(all_account_ids, sel_id){
	//console.log(window.general_data[0][0][0][i][1][0]);
	for(var i=0; i< window.general_data[0][0][0].length; i++){
		var collect = false;
		if(sel_id > 0){
			if(window.general_data[0][0][0][i][1][2] == sel_id){
				if(window.general_data[0][0][0][i][1][0] == 1){ // Acc. status
					collect = true;
				}
			}
		}else{
			if(window.general_data[0][0][0][i][1][0] == 1){ // Acc. status
				collect = true;
			}
		}
		
		if(collect){
			all_account_ids[all_account_ids.length] = [window.general_data[0][0][0][i][1][2], window.general_data[0][0][0][i][0][0]];
		}
	}
	
	return all_account_ids;
}

function prepare_denom_mode(){
	var new_denom_set = [[], []];
	for(var i=0; i<window.general_data[0][0][2][0].length; i++){
		new_denom_set[0][i] = window.general_data[0][0][2][0][i];
		new_denom_set[1][i] = 0;
	}
	
	window.entry_mode_data[0][1][0][1] = new_denom_set;
}

function process_accounts(data, mode){
	var accounts_data = window.general_data[0][0];
	if(mode == 1){ // Request account change
		for(var i=0; i<accounts_data[0].length; i++){
			if(data == accounts_data[0][i][1][2]){ // data is id
				process_accounts(accounts_data[0][i], 2); // Pass account data
			}
		}
	}
	
	if(mode == 2){ // Change account
		$("article#finance li#accounts section:nth-child(2) input[type=text]").val(data[0][0]).focus();
		$("article#finance li#accounts section:nth-child(2) input[type=button], article#finance li#accounts section:nth-child(1) div").css("display", "none");
		$("article#finance li#accounts section:nth-child(1) div:nth-child(2)").css("display", "block");
		$("article#finance li#accounts section:nth-child(2) input[type=button]#change-account").css("display", "inline-block");
		
		//console.log(window.general_data[1][0]);
		window.general_data[1][0] = data[1][2];
		window.general_data[2][0] = 2;
	}
	
	if(mode == 3){ // Approvals
		//console.log(window.general_data[4][0][2][1]+", "+window.general_data[4][1][1]+", "+window.general_data[4][1][0]+", "+window.general_data[5][1][1]);
		if(window.general_data[4][0][2][1] > 0){ // Request Turned On
			if(window.general_data[4][0][2][1] < 3){ // Request Turned On Or Just Refresh
				var sel_data = sel_timeline_data([window.general_data[1][0]], [window.general_data[1][2][0][1], window.general_data[1][2][1][1]], [1, window.general_data[1][1]]);
				//console.log("Look out for this..");
				// sel_data[1][0][0][1]: [0] Approval Status, [1] Entry Id
				// sel_data[1][0][0][1][0]: [0] Action Type, [1] Approval Container
				// sel_data[1][0][0][1][0][1]: [0] Action Type 'Remove', [1] Action Type 'Save'
				var action_type = sel_data[1][0][0][1][0][0]; // Action Type: 0/1 'Remove/Save'
				var sel_action_type = sel_data[1][0][0][1][0][1][action_type];
				
				var approve_struct = "";
				approve_struct += "<div class='one confirm'></div>";
				approve_struct += "<div class='two app-data'>";
				approve_struct += "<div id='action-type'><p>Action to take on this Entry. <em>Approval List will Reset once this is Changed.</em></p><div id='a-t-options'><a href='#'>Save</a><a href='#'>Remove</a></div></div>";
				approve_struct += "<div id='incomplete'><p id='caption'>Approvals: Enter your User Password to Approve this Entry.</p>";
				if(window.general_data[5][1][1] == 0){
					approve_struct += "<p id=''><strong>Note:</strong> This Approval list will always Reset/Restart when the Save Entry button is clicked. Always <strong>Be Sure</strong> your Entry is complete before proceeding with your Approvals &amp; <strong>Do Not</strong> click on the Save Entry button after.</p>";
				}
				approve_struct += "<p id='approve-state'></p><ul id='wrap-list'></ul><span class='auth-form'><span><input type='password' id='user-pass' class='txt-fieldsShort' placeholder='Enter your User password.' /></span><span class='password-view' title='See Password'></span><a href='#'>Approve</a></span></div><h2 id='complete'>Approval has successfully completed.</h2>";
				approve_struct += "</div>";
					
					//console.log("I am here & I am "+window.general_data[4][1][0]);
				if(window.general_data[4][1][0] == 0 || window.general_data[4][1][1] == 2){
					$(window.general_data[5][1][0]).append("<div class='approvals'>"+approve_struct+"</div>");
					window.general_data[4][1][0] = 1;
				}else{
					if(window.general_data[4][1][0] == 2){ // Toggle only on 2
						$(window.general_data[5][1][0]+" .approvals").toggleClass("hide");
					}
				}
				
				// Action Type
				$(window.general_data[5][1][0]+" .approvals div.two.app-data").find("div#action-type div#a-t-options a").each(function(){
					$(window.general_data[5][1][0]+" .approvals div.two.app-data").find("div#action-type div#a-t-options a").removeClass("selected");
					if(action_type == 0){ // Remove
						$(this).closest("div#a-t-options").find("a:nth-child(2)").addClass("selected");
					}
					if(action_type == 1){ // Save
						$(this).closest("div#a-t-options").find("a:nth-child(1)").addClass("selected");
					}
				});
				$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete").css("display", "block");
				$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form span input").focus();

				$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form span.password-view").click(function(){
					view_pass($(this));
				});
				
				if(window.general_data[4][0][2][1] == 1){ // Approval is incomplete
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete p#approve-state").css("display", "none");
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form").css("display", "none");
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form input").val("");
					
					var get_u = [];
					for(var i=0; i<window.general_data[4][0][1].length; i++){ // All Auth. U's
						if(window.general_data[4][0][1][i] != window.general_data[4][0][0][1][0]){ // Check against logged in user
							get_u[get_u.length] = window.general_data[4][0][1][i];
						}
					}
					
					var go_again = false;
					//var year = window.general_data[1][2];
					var year = window.general_data[1][2][0][1];
					//var month = window.general_data[1][3];
					var month = window.general_data[1][2][1][1];
					var account_id = window.general_data[1][0];
					var entry_id = window.general_data[1][1];
					var entry_date = window.entry_mode_data[2][1];
					
					if(window.general_data[4][0][2][0][0] == 1){ // Login was sent
						var state_txt = "", state_box = $(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete p#approve-state");
						
						state_box.css("display", "block");
						if(window.general_data[4][0][2][0][1] == 1){
							state_txt = "This action was Successful..";
							state_box.css( {backgroundColor: "#eafaea", border: "1px solid green"} );
							
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form input").val("").removeClass("invalid");
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list li.fin_mem_row").removeClass("selected");
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form").css("display", "none");
							
							var filter_u = [];
							for(var i=0; i<get_u.length; i++){
								if(get_u[i] != window.general_data[4][0][2][0][2]){
									filter_u[filter_u.length] = get_u[i];
								}
							}
							get_u = filter_u;

							//var account_id = sel_data[1][1];
							// Both points to the Entry id
							//var entry_id = sel_data[1][0][0][1][2];
							//var entry_id = sel_data[1][0][1][1];
						}else{
							state_txt = "This process Failed. Make sure this Member's Account is Active when you're also sure you typed the right password.";
							state_box.css( {backgroundColor: "#ffcccc", border: "1px solid red"} );
							
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form").css("display", "block");
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form input").val("").focus().addClass("invalid");
							
							go_again = true;
						}
						$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete p#approve-state").text(state_txt);
					}
					
					var user_data = fin_selected_data_2(get_u);
					var arr = [user_data, "", "", false];
					var data = fin_show_list_1(arr, 1);
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list").empty().html(data);
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list aside.one a").attr("href", "#");
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list aside.two a").css("display", "none");
					
					// The sent log in was a failed attempt
					if(go_again){
						$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list li.fin_mem_row").each(function(){
							if($(this).find("aside.one").attr("id") == window.general_data[4][0][2][0][2]){
								$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list li.fin_mem_row").removeClass("selected");
								$(this).addClass("selected");
							}
						});
					}
					
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list aside.one a").click(function(){
						if(!$(this).closest("li.fin_mem_row").is(".selected")){
							$(this).closest("ul#wrap-list").find("li.fin_mem_row").removeClass("selected");
							$(this).closest("li.fin_mem_row").addClass("selected");
							
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form").css("display", "block");
						}else{
							$(this).closest("li.fin_mem_row").removeClass("selected");
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form").css("display", "none");
						}
						$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form input").val("").focus().removeClass("invalid");
						
						return false;
					});
					
					// APPROVAL: U Log
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form a").click(function(event){
						var u_p = $(this).closest("span.auth-form").find("span input");
						var mem_id = $(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list li.fin_mem_row.selected aside.one").attr("id");
						
						if(u_p.val() == ""){
							u_p.addClass("invalid").focus();
						}else{
							u_p.removeClass("invalid");
							
							event.preventDefault();
							event.stopImmediatePropagation();
							
							process_data([[u_p.val(), mem_id, [window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]]], 2], "3");
						}
						
						return false;
					});
					
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete span.auth-form span input").keyup(function(event){
						var mem_id = $(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete ul#wrap-list li.fin_mem_row.selected aside.one").attr("id");
						
						if(event.key == "Enter"){
							if($(this).val() == ""){
								$(this).addClass("invalid");
							}else{
								$(this).removeClass("invalid");
								
								event.preventDefault();
								event.stopImmediatePropagation();
								
								process_data([[$(this).val(), mem_id, [window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]]], 2], "3");
							}
						}
					});
					
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#action-type div#a-t-options a").click(function(event){
						var sel_opt = $(this);
						if(sel_opt.index() == 1){ // On Remove
							// Logged in user cannot be same as Keeper/Author
							if(sel_action_type[1][0] != window.general_data[4][0][0][1][0]){
								if(sel_data[1][0][0][1][0][1][1][0] == 0){ // Status
									var mess = "";
									mess += "<p>This Entry is Unapproved. Requests to Remove Unapproved Entries does not need further Approvals. When proceeded, this action will take place immediately.";
									mess += "<br /><br />Do you want to proceed??</p>";
									var confirm = mess+"<a href='#'>Yes</a><a href='#'>No</a>";
									$(window.general_data[5][1][0]+" .approvals div.one.confirm").html(confirm);
									
									// We need further confirmation
									$(window.general_data[5][1][0]+" .approvals div.one.confirm a").click(function(event){
										if($(this).index() == 1){ // Proceed; <p> is index() 0
											$(window.general_data[5][1][0]+" .approvals div.two.app-data div#action-type div#a-t-options a").removeClass("selected");
											sel_opt.addClass("selected");
											
											event.preventDefault();
											event.stopImmediatePropagation();
											
											// 5 in PHP performs both Save & Remove
											process_data([[[window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]], sel_opt.index()], 5], "2");
										}else{
											$(window.general_data[5][1][0]+" .approvals div.one.confirm").empty();
											//$(window.general_data[5][1][0]+" .approvals").addClass("hide");
										}
										return false;
									});
								}else{
									$(window.general_data[5][1][0]+" .approvals div.two.app-data div#action-type div#a-t-options a").removeClass("selected");
									sel_opt.addClass("selected");
									
									event.preventDefault();
									event.stopImmediatePropagation();
									
									// 5 in PHP performs both Save & Remove
									process_data([[[window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]], sel_opt.index()], 5], "2");
								}
							}
						}else{
							$(window.general_data[5][1][0]+" .approvals div.two.app-data div#action-type div#a-t-options a").removeClass("selected");
							sel_opt.addClass("selected");
							
							event.preventDefault();
							event.stopImmediatePropagation();
							
							// 5 in PHP performs both Save & Remove
							process_data([[[window.general_data[1][0], window.general_data[1][1], window.entry_mode_data[2][1]], sel_opt.index()], 5], "2");
						}
						return false;
					});
				}
				if(window.general_data[4][0][2][1] == 2){ // Approval is complete
					$(window.general_data[5][1][0]+" .approvals div.two.app-data div#incomplete").css("display", "none");
					$(window.general_data[5][1][0]+" .approvals div.two.app-data h2#complete").css( {display: "block"} );
					
					//if(window.general_data[5][0] == 1){
						window.general_data[5][0] = 0;
						window.general_data[5][1] = ["", 0];
						window.general_data[2][0] = 0;
						window.general_data[4][0][2][1] = 0;
						
						//window.general_data[1] = [0, 0, [["", -1], ["", -1]]];
						window.general_data[1][0] = 0;
						window.general_data[1][1] = 0;
						
						var sel_tab = $("article#finance section#universal-tabs a.selected");
						var sel_acc = (sel_tab.index() == 0) ? "article#finance li#new-entry section#one ul#two li#two select" : "article#finance li#all-entries section#one div#one select";
						window.general_data[3][1] = Number($(sel_acc).val());
						
						window.general_data[3][2] = $("article#finance li#new-entry section#one ul#two li#three select").val();
						
						window.entry_mode_data[0][1][0][0] = [0, 0]; // Clear Percentage
						$("article#finance li#new-entry section#four div#one span input").val("");
						for(var i=0; i<window.entry_mode_data[0][1][0][1][0].length; i++){ // Clear Denomination operand
							window.entry_mode_data[0][1][0][1][1][i] = 0;
						}
						window.entry_mode_data[0][1][1] = []; // Clear Individuals
						$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").each(function(){
							$(this).find("aside.two div.one").empty(); // Clear Individuals
						});
						$("article#finance li#new-entry section#seven h3#two span").text("0.00");
						
						window.entry_mode_data[0][1][0][2] = []; // Clear Figures
						window.entry_mode_data[0][1][1] = []; // Individuals
						window.entry_mode_data[1] = [[[1, 0], 0], []]; // Random
					//}
					
					if(window.general_data[4][1][0] < 1 && window.general_data[4][1][1] != 2){
					//if(window.general_data[4][1][0] > 0 || window.general_data[4][1][1] != 2){
						$(window.general_data[5][1][0]+" div.approvals").remove();
						window.general_data[4][1][0] = 0;
					}
					
					/* $("article#finance li#new-entry section#one textarea").val("");
					// Date
					let orig_date = $("article#finance li#new-entry section#three div.date-action:nth-child(1)");
					orig_date.find("span:nth-child(1)").attr("id", orig_date.attr("date-1")).find("em").html(orig_date.attr("date-2")); */
					
					//console.log("Complete");
					process_data([[""], 0], "2");
				}
			}else{ // Just Refresh page; Approval Request 3 brings us here..
				window.general_data[5][0] = 0;
				window.general_data[5][1] = ["", 0];
				window.general_data[2][0] = 0;
				window.general_data[4][0][2][1] = 0;
				
				//window.general_data[1] = [0, 0, [["", -1], ["", -1]]];
				window.general_data[1][0] = 0;
				window.general_data[1][1] = 0;
				
				var sel_tab = $("article#finance section#universal-tabs a.selected");
				var sel_acc = (sel_tab.index() == 0) ? "article#finance li#new-entry section#one ul#two li#two select" : "article#finance li#all-entries section#one div#one select";
				window.general_data[3][1] = Number($(sel_acc).val());
				
				window.general_data[3][2] = $("article#finance li#new-entry section#one ul#two li#three select").val();
				
				window.entry_mode_data[0][1][0][0] = [0, 0]; // Clear Percentage
				$("article#finance li#new-entry section#four div#one span input").val("");
				for(var i=0; i<window.entry_mode_data[0][1][0][1][0].length; i++){ // Clear Denomination operand
					window.entry_mode_data[0][1][0][1][1][i] = 0;
				}
				window.entry_mode_data[0][1][1] = []; // Clear Individuals
				$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").each(function(){
					$(this).find("aside.two div.one").empty(); // Clear Individuals
				});
				$("article#finance li#new-entry section#seven h3#two span").text("0.00");
				
				window.entry_mode_data[0][1][0][2] = []; // Clear Figures
				window.entry_mode_data[0][1][1] = []; // Individuals
				window.entry_mode_data[1] = [[[1, 0], 0], []]; // Random
				
				if(window.general_data[4][1][0] < 1 && window.general_data[4][1][1] != 2){
				//if(window.general_data[4][1][0] > 0 || window.general_data[4][1][1] != 2){
					$(window.general_data[5][1][0]+" div.approvals").remove();
					window.general_data[4][1][0] = 0;
				}
				
				/* $("article#finance li#new-entry section#one textarea").val("");
				// Date
				let orig_date = $("article#finance li#new-entry section#three div.date-action:nth-child(1)");
				orig_date.find("span:nth-child(1)").attr("id", orig_date.attr("date-1")).find("em").html(orig_date.attr("date-2")); */
				
				//console.log("Refresh");
				process_data([[""], 0], "2");
			}
		}else{
			//console.log("Approval 0");
			var sel_tab = $("article#finance section#universal-tabs a.selected");
			if(sel_tab.index() == 0){ // In New Entry
				$(window.general_data[5][1][0]+" div.approvals").remove();
				window.general_data[4][1][0] = 0;
				window.general_data[4][1][1] = 0;
				
				$("article#finance li#new-entry section#one textarea").val("");
				// Date
				let orig_date = $("article#finance li#new-entry section#three div.date-action:nth-child(1)");
				orig_date.find("span:nth-child(1)").attr("id", orig_date.attr("date-1")).find("em").html(orig_date.attr("date-2"));
				//window.general_data[4][0][2][1] = 3;
			}
		}
	}
	
	if(mode == 4){
		//process_accounts(amounts, 5);
	}
	
	if(mode == 5){
		
	}
}



function digit_input_filter(elem){
	var currency = elem.val(), state = false;
	if(m_c_e(".", currency)){ // Check for multiple periods
		// Caution is on index 2
		required_box(0, [elem, $("article#finance li#new-entry section#two")], 2);
	}else{
		currency = filter_currency(elem.val());
		if(currency == "1aN" || currency == "NaN" || currency == undefined){
			// Caution is on index 2
			required_box(0, [elem, $("article#finance li#new-entry section#two")], 2);
		}else{
			required_box(1, [elem, $("article#finance li#new-entry section#two")], 2);
			
			currency = currency.split(".");
			currency[0] = currency[0].replace(/[a-zA-Z`~!@#$%^&*()_|+\-=?;:\|,.<>\{\}\[\]\\\/ ]/gi, '');
			currency = currency[0]+"."+currency[1];
			
			var currency = Number(currency);
			state = true;
		}
	}
	
	return [state, currency];
}
// TAKES ONLY STRINGS
// Returns Boolean
function m_c_e(char, str){ // Multiple Characters Exists
	var cnt_str = 0;
	for(var i=0; i<str.length; i++){
		if(str[i] == char){
			cnt_str++;
		}
	}
	
	return (cnt_str > 1) ? true : false;
}
function required_box(state, element, index=0){
	if(state == 0){
		var elem_exist = 0;
		element[1].find("div").each(function(){
			if($(this).attr("id") == index){
				elem_exist = 1;
			}
		});
		if(elem_exist == 0){
			element[1].append("<div id='"+index+"'>"+caution_arr[index]+"</div>").css("display", "block");
			//element[1].css("display", "block").append("<div id='"+index+"'>"+caution_arr[index]+"</div>");
		}
		element[0].addClass("invalid").css("border", "1px solid red").focus();
	}else{
		element[1].find("div").each(function(){
			if($(this).attr("id") == index){
				$(this).remove();
			}
		}).css("display", "block");
		element[0].removeClass("invalid").css("border", "1px solid #aaaaaa");
	}
	
	var elem_exist = 0;
	element[1].find("div").each(function(){
		elem_exist = 1;
	});
	if(elem_exist == 0){
		element[1].css("display", "none");
	}
}
function filter_currency(num, per, places){
	if(per == undefined){ per = 3; }
	if(places == undefined){ places = 2; }
	
	if(places == 0){ num = Math.round(num); }
	
	var cString = num.toString(), cDot = cString.indexOf("."), cWhole = "", cDec = "";
	if(cDot == -1){
		cWhole = cString;
		cDec = 0;
	}else{
		cWhole = cString.substring(0, cDot);
		cDec = cString.substring(cDot+1);
	}
	
	var aComma = "", count = 0;
	if(cWhole.length > per){
		for(var i=(cWhole.length-1); i>=0; i--){
			aComma = cWhole.charAt(i) + aComma;
			count++;
			if(count == per && i != 0){
				aComma = "," + aComma;
				count = 0;
			}
		}
	}else{
		aComma = cWhole;
	}
	
	if(places == 0){
		cDec = "";
	}else{
		cDec = +("0." + cDec);
		cDec = cDec.toFixed(places).toString().substring(1);
	}
	
	return aComma + cDec;
}

function display_currencies(mode, source){
	if(window.general_data[4][0][2][1] == 1){ // Approval Request
		for(var i=0; i<window.general_data[0][1].length; i++){
			if(window.general_data[1][2][0][0] == window.general_data[0][1][i][0]){
				window.general_data[1][2][0][1] = i; // Year; takes index
			}
			for(var j=0; j<window.general_data[0][1][i][1].length; j++){
				if(window.general_data[1][2][1][0] == window.general_data[0][1][i][1][j][0]){
					window.general_data[1][2][1][1] = j; // Month; takes index
				}
			}
		}
		
		window.general_data[2][0] = 1;
	//}
	
	//if(window.general_data[4][0][2][1] == 1 || window.general_data[2][0] == 1){
		var sel_data = sel_timeline_data([window.general_data[1][0]], [window.general_data[1][2][0][1], window.general_data[1][2][1][1]], [1, window.general_data[1][1]]);
		
		window.entry_mode_data = sel_data[1][0][0][0];
	}
	
	source = (mode == 1) ? source : window.entry_mode_data;
	
	//console.log(source);
	// Here to take care when in Change mode
	var transact_state = source[2][0][1];
	//var transact_type = $("article#finance li#new-entry section#one ul#two li#one select");
	var transact_acc = $("article#finance li#new-entry section#one ul#two li#two select");
	var date = $("article#finance li#new-entry section#three div.date-action:nth-child(1) span:nth-child(1)");
	if(window.general_data[2][0] == 1){ // Change mode
		/* transact_type.val(transact_state[0]);
		var desc_action = $("article#finance li#new-entry section#one ul#one li#two span");
		var desc_txt = (transact_type.val() == 1) ? "into" : "from";
		desc_action.text(desc_txt+":"); */

		if(source[2][2] != ""){
			$("article#finance li#new-entry section#one textarea").val(source[2][2]);
		}
		transact_acc.val(transact_state[1]);

		if(window.general_data[4][0][2][1] == 1){
			date.attr("id", source[2][1]).find("em").html(sel_data[1][0][1][0][1]);
		}
		$("article#finance li#new-entry section#one h3#one").html(sel_label_tab(source[2][0][0]));
		
		$("article#finance li#new-entry section#six span#one input[type=button]").attr("value", "Save This Changed Entry");
	}else{
		$("article#finance li#new-entry section#six span#one input[type=button]").attr("value", "Save This New Entry");
		
		var sel_tab = $("article#finance section#universal-tabs a.selected");
		// Selected Account
		if(sel_tab.index() == 0){ // New Entry
			window.general_data[3][1] = Number($("article#finance li#new-entry section#one ul#two li#two select").val());
			window.general_data[1][0] = Number($("article#finance li#new-entry section#one ul#two li#two select").val());
		}
		if(sel_tab.index() == 1){ // All Entries
			window.general_data[3][1] = Number($("article#finance li#all-entries section#one div#one select").val());
			window.general_data[1][0] = Number($("article#finance li#all-entries section#one div#one select").val());
		}
	}
	
	
	
	var group_controls = source[0][0][0];
	var indiv_controls = source[0][0][1];
	var group_data = source[0][1][0];
	var indiv_data = source[0][1][1];
	
	// Figures
	if(group_data[2].length > 0){
		source[0][0][0][2] = 1;
	}
	// Denominations
	if(group_data[1][0].length > 0){
		source[0][0][0][1] = 1;
	}
	// Percentage
	if(group_data[0][1] > 0){
		source[0][0][0][0] = 1;
	}
	// Individuals
	if(indiv_data.length > 0){
		source[0][0][1] = 1;
	}
	
	
	
	
	
	
	var disp_data = ["", "", ""];
	var return_data = figure_structure(source[0], window.general_data[3][2], true);
	
	// Percentage
	disp_data[0] = (group_data[0][1] == 0) ? "<strong>No Percentage (%) entered..</strong>" : return_data[1][0];
	// Denomination
	disp_data[1] = (group_data[1][0].length == 0 && window.general_data[3][2] != 1) ? "<strong>Your Denomination preset list is empty..</strong>" : return_data[1][1];
	// Figures
	disp_data[2] = (group_data[2].length == 0) ? "<strong>No Amount has been entered..</strong>" : return_data[1][2];
	
	$("article#finance li#new-entry section#four div#two span#figures span#one").html(disp_data[2]); // Html
	$("article#finance li#new-entry section#four div#two span#figures span#two").html("Total: <strong>"+filter_currency(return_data[0][1][2])+"</strong>"); // Amount
	$("article#finance li#new-entry section#four div#two span#denominations span#one").html(disp_data[1]); // Html
	$("article#finance li#new-entry section#four div#two span#denominations span#two").html("Total: <strong>"+filter_currency(return_data[0][1][1])+"</strong>"); // Amount
	$("article#finance li#new-entry section#four div#two span#percentages span#one").html(disp_data[0]); // Html
	$("article#finance li#new-entry section#four div#two span#percentages span#two").html("Total: <strong>"+filter_currency(return_data[0][1][0])+"</strong>"); // Amount
	
	// Total Sum
	$("article#finance li#new-entry section#five span#one div#two h3#one").text(filter_currency(return_data[0][0]));
	
	// Individuals
	$("article#finance li#new-entry section#seven ul#wrap-list li.fin_mem_row").each(function(){
		var individual_arr_len = source[0][1][1].length;
		
		for(var i=0; i<individual_arr_len; i++){
			let mem_id = Number($(this).find("aside.one").attr("id"));
			if(source[0][1][1][i][0] == mem_id){
				individual_data(mem_id, $(this).find("aside.two div.one"));
			}
		}
	});
	$("article#finance li#new-entry section#seven h3#two span").text(filter_currency(return_data[0][1][3]));
	
	
	
	// Figures
	if(return_data[0][1][2] <= 0){
		source[0][0][0][2] = 0;
	}
	// Denominations
	if(return_data[0][1][1] <= 0){
		source[0][0][0][1] = 0;
	}
	// Percentage
	if(return_data[0][1][0] <= 0){
		source[0][0][0][0] = 0;
	}
	// Individuals
	if(return_data[0][1][3] <= 0){
		source[0][0][1] = 0;
	}
	
	
	// For Denomination Operand change
	$("article#finance li#new-entry section#four div#two li span input").change(function(){
		var value = $(this).val().replace(/[a-zA-Z`~!@#$%^&*()_|+\-=?;:\|,.<>\{\}\[\]\\\/ ]/gi, '');
		if(value == ""){
			value = 0;
			$(this).val(value);
		}
		var index = $(this).closest("li").attr("id");
		window.entry_mode_data[0][1][0][1][1][index] = Number(value);
		
		$("article#finance li#new-entry section#five span#two.approvals").css("display", "none");
		$("article#finance li#new-entry section#five h2").css("display", "none");
	
		display_currencies(0, []);
		timeline_processor(1, []);
	});
	
	$("article#finance li#new-entry section#four div#two li a").click(function(){
		var index = $(this).closest("li").attr("id");
		var data_type = $(this).closest("span.amount-data").attr("id");
		//console.log(data_type);
		if(data_type == "figures"){ // Remove: in Figure Mode
			window.entry_mode_data[0][1][0][2].splice(index, 1);
		}
		if(data_type == "denominations"){ // Remove: in Denomination Mode
			window.general_data[0][0][2][0].splice(index, 1);
			window.entry_mode_data[0][1][0][1][0].splice(index, 1);
			window.entry_mode_data[0][1][0][1][1].splice(index, 1);
		}
		
		$("article#finance li#new-entry section#five span#two.approvals").css("display", "none");
		$("article#finance li#new-entry section#five h2").css("display", "none");
		
		display_currencies(0, []);
		timeline_processor(1, []);
		
		return false;
	});
}
function figure_structure(data, mode, edit=false){
	var structure = ["<ul>", "<ul>", "<ul>", "<ul>"], over_all = 0.00, total_sum = [0.00, 0.00, 0.00, 0.00];
	
	var group_controls = data[0][0];
	var indiv_controls = data[0][1];
	var group_data = data[1][0];
	var indiv_data = data[1][1];
	if(group_controls[0] == 1){ // Percentage
		var percentage = group_data[0][0];
		var currency = group_data[0][1];
		total_sum[0] = (currency / 100) * percentage;
		
		structure[0] += "<li>";
			structure[0] += "<span>"+percentage+"</span><span>% of </span><span>"+filter_currency(currency)+"</span>";
		structure[0] += "</li>";
	}
	
	if(group_controls[1] == 1){ // Denomination
		for(i=0; i<group_data[1][0].length; i++){
			var sum_this = sum_1([Number(group_data[1][0][i]), Number(group_data[1][1][i])], 1);
			structure[1] += "<li id='"+i+"'>";
				structure[1] += "<span>";
				structure[1] += filter_currency(group_data[1][0][i]);
				structure[1] += " x ";
				if(edit){
					structure[1] += "<input type='number' style='width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;' value='"+group_data[1][1][i]+"' />";
					structure[1] += " = ";
				}else{
					structure[1] += group_data[1][1][i];
					structure[1] += " = ";
				}
				structure[1] += "<strong class='total-1'>"+filter_currency(sum_this)+"</strong>";
				structure[1] += "</span>";
				if(edit){
					structure[1] += "<a href='#'>X</a>";
				}
			structure[1] += "</li>";
			
			total_sum[1] += sum_this;
		}
	}
	
	if(group_controls[2] == 1){ // Figures
		for(i=0; i<group_data[2].length; i++){
			total_sum[2] = sum_1([total_sum[2], Number(group_data[2][i])], 2);
			structure[2] += "<li id='"+i+"'>";
				structure[2] += "<span>"+filter_currency(group_data[2][i])+"</span>";
				if(edit){
					structure[2] += "<a href='#'>X</a>";
				}
			structure[2] += "</li>";
		}
	}
	
	if(indiv_controls == 1){ // Individuals
		for(var i=0; i<indiv_data.length; i++){
			structure[3] += "<li>";
				structure[3] += "<div>";
				structure[3] += (typeof indiv_data[i][0] === "object") ? indiv_data[i][0][1] : indiv_data[i][0];
				structure[3] += "</div>";
				structure[3] += "<div>";
				for(var j=0; j<indiv_data[i][1].length; j++){
					structure[3] += "<span>"+filter_currency(indiv_data[i][1][j])+"</span>";
					total_sum[3] = sum_1([total_sum[3], Number(indiv_data[i][1][j])], 2);
				}
				structure[3] += "</div>";
			structure[3] += "</li>";
		}
	}
	struct_closing = "<br style='clear: both;' />";
	struct_closing += "</ul>";
	
	structure[0] += struct_closing;
	structure[1] += struct_closing;
	structure[2] += struct_closing;
	structure[3] += struct_closing;
	
	for(var i=0; i<total_sum.length; i++){
		over_all = sum_1([over_all, total_sum[i]], 2);
	}
	
	//var total_sum_arr = [filter_currency(total_sum[0]), filter_currency(total_sum[1]), filter_currency(total_sum[2]), filter_currency(total_sum[3])];
	var total_sum_arr = [total_sum[0], total_sum[1], total_sum[2], total_sum[3]];
	
	//return [[filter_currency(over_all), total_sum_arr], structure];
	return [[over_all, total_sum_arr], structure];
}
function sum_1(data, mode){
	if(mode == 2){
		return data[0] + data[1];
	}
	if(mode == 1){
		return data[0] * data[1];
	}
}
function sum_2(data, mode){
	if(mode == 0){
		return data[0] + data[1];
	}
	if(mode == 1){
		return data[0] - data[1];
	}
	if(mode == 2){
		return data[0] * data[1];
	}
	if(mode == 3){
		return data[0] / data[1];
	}
}
	
function fin_selected_data_1(sel_ids){
	var this_data = [];
	for(var i=0; i<sel_ids.length; i++){
		for(var j=0; j<window.fin_store_data[0].length; j++){
			if(sel_ids[i] == window.fin_store_data[0][j].id){
				this_data[i] = window.fin_store_data[0][j];
			}
		}
	}
	return this_data;
}
function fin_selected_data_2(sel_ids){
	var this_data = [];
	for(var i=0; i<sel_ids.length; i++){
		for(var j=0; j<window.fin_store_data[1].length; j++){
			if(sel_ids[i] == window.fin_store_data[1][j].id){
				this_data[i] = window.fin_store_data[1][j];
			}
		}
	}
	return this_data;
}