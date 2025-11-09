// JavaScript Document


var att_2_main_menu;
var att_2_sub_menu;

var att_2_store_data;
var extra_data = [[], [], []];
// Label: ID, Name, Group ID, Name, Page Request: ID, Name eg. view/backsliding
var att_2_sel_label = [0, "", 0, "", 0, ""];

$(document).ready(function(){
	var default_select = $(".sel-tab");
	
	//var cookieData = {main_menu:"main_menu", sub_menu:"sub_menu"};
	var tab_data = navOn_pageLoad();
	window.att_2_main_menu = tab_data[0];
	window.att_2_sub_menu = tab_data[1];
	window.att_2_sel_label = tab_data[2];
	//console.log(window.att_2_sel_label);
	
	// DISABLE NAV & TABS
	$("#disable-list-1").css("height", $("#list-mode-menu").height()+20+"px");
	$("#disable-list-2").css( {height: $("#list-mode-submenu").height()+"px", top:  $("#list-mode-menu").height()+"px"} );
	
	var num_mnth = $("article#all-attendance-2 section#one li#one input").val();
	//var num_mnth = 2;
	var year = $("article#all-attendance-2 section#one li#two select#one").val();
	var month = $("article#all-attendance-2 section#one li#two select#two").val();
	
	//att_2_sendAtt_request([[num_mnth, ["2022", "03"], [window.sub_menu, window.att_2_sel_label]], 1], "get_num_months");
	//att_2_sendAtt_request([[num_mnth, [0, 0], [window.att_2_sub_menu, window.att_2_sel_label]], [0, [0, 0]]], "get_num_months");
	if(curr_page("all_attendance_2")){
		att_2_sendAtt_request([[num_mnth, [year, month], [window.att_2_sub_menu, window.att_2_sel_label]], [1, [0, 0]]], "get_num_months");
		var suffix = (num_mnth > 1) ? "s" : "";
		$("article#all-attendance-2 section#one li#one span").text("Month"+suffix);
	}
	
	$("article#all-attendance-2 .memList_mode").change(function(){
		var tab_data = navOn_pageLoad();
		window.att_2_main_menu = tab_data[0];
		window.att_2_sub_menu = tab_data[1];
		window.att_2_sel_label = tab_data[2];
		
		//att_2_get_downloadedMems_data();
		//att_2_sendAtt_request([[num_mnth, [0, 0], [window.att_2_sub_menu, window.att_2_sel_label]], 0], "get_num_months");
		att_2_sendAtt_request([[num_mnth, [0, 0], [window.att_2_sub_menu, window.att_2_sel_label]], [0, [0, 0]]], "get_num_months");
	});
	$("article#all-attendance-2 .list_members").click(function(){
		//window.att_2_sub_menu = $(this).attr("id");
		var tab_data = navOn_pageLoad();
		window.att_2_main_menu = tab_data[0];
		window.att_2_sub_menu = tab_data[1];
		window.att_2_sel_label = tab_data[2];
		
		//att_2_get_downloadedMems_data();
		//att_2_sendAtt_request([[num_mnth, [0, 0], [window.att_2_sub_menu, window.att_2_sel_label]], 0], "get_num_months");
		att_2_sendAtt_request([[num_mnth, [0, 0], [window.att_2_sub_menu, window.att_2_sel_label]], [0, [0, 0]]], "get_num_months");
	});
	
	
	
	$("article#all-attendance-2 h3").click(function(){
		if(!$(this).is(".open")){
			$(this).addClass("open").text("Click to Collapse");
			$("article#all-attendance-2 section#two").show("slow");
			$("article#all-attendance-2 section#one").show("slow");
			$("article#all-attendance-2 section#four ul#general-info").show("slow");
		}else{
			$("article#all-attendance-2 section#two").hide("slow");
			$("article#all-attendance-2 section#four ul#general-info").hide("slow");
			$("article#all-attendance-2 section#one").hide("slow");
			$(this).removeClass("open").text("Click to Expand");
		}
		
		var gen_info_height = 0;
		$("article#all-attendance-2 section#four ul#general-info li").each(function(){
			gen_info_height += $(this).height()-120;
		});
		//$('article#all-attendance-2 section#four ul#general-info').css("display", "block").stop().animate( {'height': gen_info_height+"px"}, "slow" );
		$('article#all-attendance-2 section#four ul#general-info').css("display", "block");
		
		//$("article#all-attendance-2 section#three ul#general-info, article#all-attendance-2 section#one, article#all-attendance-2 section#two, article#all-attendance-2 section#three div.att_first_row").slideToggle("slow");
	});
	
	//$("article#all-attendance-2 section#one li#one input").change(function(){
	$("article#all-attendance-2 section#one li#two a").click(function(){
		var num_mnth = $("article#all-attendance-2 section#one li#one input").val();
		var year = $("article#all-attendance-2 section#one li#two select#one").val();
		var month = $("article#all-attendance-2 section#one li#two select#two").val();
		//att_2_sendAtt_request([[num_mnth, [year, month], [window.att_2_sub_menu, window.att_2_sel_label]], 1], "get_num_months");
		att_2_sendAtt_request([[num_mnth, [year, month], [window.att_2_sub_menu, window.att_2_sel_label]], [1, [0, 0]]], "get_num_months");
		
		var suffix = (num_mnth > 1) ? "s" : "";
		$("article#all-attendance-2 section#one li#one span").text("Month"+suffix);
		
		return false;
	});
});

function att_2_get_downloadedMems_data(){
	var path="../logs/mems_list/", full_path=path+window.att_2_sub_menu+".json";
	$.getJSON(full_path, function(data){
		//message_div(1);
		window.att_2_store_data = data;
		
		// Search Type, Search Value, Search Mode, Get list returned
		var arr = [window.att_2_store_data, "", "", false];
		att_2_getEvent_data_2(arr);
		
		att_2_search_events(arr);
	});
}

function att_2_getEvent_data_2(arr){
	var data = att_2_show_list_1(arr);
	
	$('article#all-attendance-2 section#four').html(data);
	//att_2_search_controls(); // Not yet
	
	// [Row, Column, Sel_Att]
	var inersection = [0, 0, -1];
	
	process_intersection(inersection);
	
	$("article#all-attendance-2 section#four ul#wrap-list li.one aside.one div.att_mem_info p").fadeTo("slow", 0.20);
	$("article#all-attendance-2 section#four ul#wrap-list li.one aside.one div.att_mem_info p.selected").fadeTo("slow", 1);
	
	var this_width_1 = 0, this_width_2 = $("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.two").width();
	//$("article#all-attendance-2 section#three div.att_first_row div.two span.one").each(function(){
	$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one").each(function(){
		//this_width_1 += $(this).width()+50;
		this_width_1 += $(this).width();
	//console.log(this_width_1);
	});
	//$("article#all-attendance-2 section#three div.att_first_row div.two, article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.two").css( {width: this_width_1+"px" } );
	$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two, article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.two").css( {width: (this_width_1+570)+"px" } );
	
	$("article#all-attendance-2 section#four div#att-save-links > div.one span").hover(
		function(){
			$(this).addClass("normal-state");
		},
		function(){
			$(this).removeClass("normal-state");
		}
	).click(function(){
		let type = $(this).closest("div.one").find("select").val();
		//let type = ($(this).closest("div.one").find("select").val() == 1) ? "RECORD SHEET" : "BLANC SHEET";
		let caption = [sel_label_tab(window.att_2_sel_label), "ATTENDANCE REGISTER", type];
		//var dataset = treat_empty_arrs([[window.att_2_store_data, window.extra_data], caption, 1], true);
		let dataset = treat_empty_arrs([[window.att_2_store_data, window.extra_data[0][1]], caption, 1], true);
		//savePrint_content(dataset, "save_att_sheet");
		
		var num_mnth = $("article#all-attendance-2 section#one li#one input").val();
		var year = $("article#all-attendance-2 section#one li#two select#one").val();
		var month = $("article#all-attendance-2 section#one li#two select#two").val();
		let proceed = 1;
		if(type == 0){
			if(window.extra_data[2].length == 0){
				proceed = 0;
			}
		}
		
		//console.log("Okay, this responded.."+type);
		if(proceed == 1){
			att_2_sendAtt_request([[num_mnth, [year, month], [window.att_2_sub_menu, window.att_2_sel_label]], [1, [1, type, window.extra_data[2]]]], "get_num_months");
		}
		
		if(proceed == 1){
			if(type == 0){ // Reset
				$(this).closest("div.one").find("select option:eq(0)").prop("selected", true);
				window.extra_data[2] = [];
				
				process_blanc_sheet();
				
				$("article#all-attendance-2 section#four div#att-save-links div.two").css("display", "none").find("div.one input").val("");
				$("article#all-attendance-2 section#four div#att-save-links div.two div.two").empty();
			}
		}
	});
	$("article#all-attendance-2 section#four div#att-save-links div.one select").change(function(){
		$(this).closest("div#att-save-links").find("div.two").css("display", "none");
		if($(this).val() == 0){
			$(this).closest("div#att-save-links").find("div.two").css("display", "block");
		}
	});
	$("article#all-attendance-2 section#four div#att-save-links div.two span").hover(
		function(){
			let sel_elem = 0;
			$("article#all-attendance-2 section#four div#att-save-links div.two div.two ul li").each(function(){
				if($(this).attr("class") == "selected"){
					sel_elem = 1;
				}
			});
			
			let sel_class = (sel_elem == 1) ? "change-state" : "normal-state";
			$(this).addClass(sel_class);
		},
		function(){
			let sel_class = $(this).attr("class");
			$(this).removeClass(sel_class);
			$(this).addClass("link"); // Reapply original class
		}
	).click(function(){
		let parent_container = $(this).closest("div#att-save-links");
		let get_date = parent_container.find("div.one input[type=date]").val();
		let sess_num = parent_container.find("div.one input[type=number]").val();
		
		if(get_date != ""){
			if(sess_num == ""){
				sess_num = 1;
			}
			
			let sel_elem = [0, 0];
			$("article#all-attendance-2 section#four div#att-save-links div.two div.two ul li").each(function(){
				if($(this).attr("class") == "selected"){
					sel_elem[0] = 1;
					sel_elem[1] = $(this).attr("id");
				}
			});
			
			let sel_index = window.extra_data[2].length;
			if(sel_elem[0] == 1){
				sel_index = sel_elem[1];
			}
			window.extra_data[2][sel_index] = [get_date, sess_num];
			//console.log(sel_elem);
			//console.log(sel_index);
			//console.log(window.extra_data[2]);
			
			process_blanc_sheet();
		}
	});
	
	let process_blanc_sheet = function(){
		let blanc_struct = "<ul>";
		for(let i=0; i<window.extra_data[2].length; i++){
			blanc_struct += "<li id='"+i+"'>";
				blanc_struct += "<span class='one'>";
					blanc_struct += "No. "+(i+1);
					blanc_struct += "; Date: "+window.extra_data[2][i][0];
					blanc_struct += "; Sessions: "+window.extra_data[2][i][1];
				blanc_struct += "</span>";
				blanc_struct += "<span class='two'>&#x2715;</span>";
			blanc_struct += "</li>";
		}
		blanc_struct += "<br style='clear: both;' />";
		blanc_struct += "</ul>";
		
		$("article#all-attendance-2 section#four div#att-save-links div.two div.two").html(blanc_struct);
		$("article#all-attendance-2 section#four div#att-save-links div.one input").val("");
		
		$("article#all-attendance-2 section#four div#att-save-links div.two div.two ul li span").click(function(){
			if($(this).attr("class") == "one"){
				let parent_container = $("article#all-attendance-2 section#four div#att-save-links div.two");
				let get_date = parent_container.find("div.one input[type=date]");
				let sess_num = parent_container.find("div.one input[type=number]");
				if(!$(this).closest("li").is(".selected")){
					$(this).closest("ul").find("li").removeClass("selected");
					$(this).closest("li").addClass("selected");
					
					get_date.val(window.extra_data[2][$(this).closest("li").attr("id")][0]);
					sess_num.val(window.extra_data[2][$(this).closest("li").attr("id")][1]);
				}else{
					$(this).closest("ul").find("li").removeClass("selected");
					
					get_date.val("");
					sess_num.val("");
				}
			}
			
			if($(this).attr("class") == "two"){
				window.extra_data[2].splice($(this).closest("li").attr("id"), 1);
				
				process_blanc_sheet();
			}
		});
	}
	
	// COLUMN SELECTION
	//$("article#all-attendance-2 section#three div.att_first_row div.two span.one p.one strong.day").click(function(){
	$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one p.one strong.day").click(function(){
		var date = $(this).closest("p.one").attr("id"), near_span = $(this).closest("span.one");
		inersection[1] = Number(near_span.attr("id")), state = 1, child_att = near_span.find("ul.one"), inersection[2] = -1;
	
		var att_arr = get_val_inMulti_arr([0, 0], window.extra_data);
		
		//$("article#all-attendance-2 section#three div.att_first_row div.two span.one ul.one").removeClass("active");
		$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one ul.one").removeClass("active");
		//$("article#all-attendance-2 section#three div.att_first_row div.two span.one ul.one li.one").removeClass("activated");
		$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one ul.one li.one").removeClass("activated");
		if(!$(this).closest("span").is(".selected")){
			//$("article#all-attendance-2 section#three div.att_first_row div.two span.one").removeClass("selected");
			//$("article#all-attendance-2 section#three div.att_first_row div.two span.one p.one strong.day").removeClass("selected");
			$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one").removeClass("selected");
			$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one p.one strong.day").removeClass("selected");
			$(this).addClass("selected");
			$(this).closest("span").addClass("selected");
			child_att.addClass("active");
		}else{
			$(this).closest("span").toggleClass("selected");
			$(this).toggleClass("selected");
			
			if(!$(this).closest("span").is(".selected")){
				inersection[1] = 0;
				state = 0;
				
				$("article#all-attendance-2 section#four div#att-links a#two, article#all-attendance-2 section#four div#att-links a#three").css("display", "none");
			}
		}
		
		$("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.two span.column").removeClass("selected");
		$("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows").each(function(){
			$(this).find("aside.two").each(function(){
				$(this).find("span.one").each(function(){
					if($(this).attr("id") == inersection[1]){
						if(state == 0){
							$(this).removeClass("selected");
						}else{
							$(this).addClass("selected");
						}
					}
				});
			});
		});
		
		process_intersection(inersection);
	});
	
	
	// Each Attendance
	//$("article#all-attendance-2 section#three div.att_first_row div.two span.one ul.one li.one").click(function(){
	$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one ul.one li.one").click(function(){
		if($(this).closest("ul.one").is(".active")){
			var near_span = $(this).closest("span.one"), i = near_span.attr("id");
			var att_arr = get_val_inMulti_arr([0, 0], window.extra_data);
			var sel_att_arr = get_val_inMulti_arr([0, 0, (i-1)], window.extra_data);
			
			if($(this).is(".activated")){
				//$("article#all-attendance-2 section#three div.att_first_row div.two span.one ul.one li.one").removeClass("activated");
				$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one ul.one li.one").removeClass("activated");
				
				inersection[2] = -1;
				
				$("article#all-attendance-2 section#four div#att-links a#two").attr("href", "#");
				$("article#all-attendance-2 section#four div#att-links a#three").attr("href", "#");
				
				$("article#all-attendance-2 section#four div#att-links a#two, article#all-attendance-2 section#four div#att-links a#three").css("display", "none");
			}else{
				//$("article#all-attendance-2 section#three div.att_first_row div.two span.one ul.one li.one").removeClass("activated");
				$("article#all-attendance-2 ul#wrap-list li.att_first_row aside.two span.one ul.one li.one").removeClass("activated");
				$(this).addClass("activated");
			
				inersection[2] = Number($(this).attr("id"));
				
				var sel_att_arr = get_val_inMulti_arr([0, 0, (inersection[1]-1)], window.extra_data);
				var sel_att = sel_att_arr[1][inersection[2]];
				var identifiers = sel_att[0][1]+"&type_id="+window.att_2_sel_label[2];
				$("article#all-attendance-2 section#four div#att-links a#two").attr("href", "all_attendance.php?update="+identifiers);
				$("article#all-attendance-2 section#four div#att-links a#three").attr("href", "all_attendance.php?view="+identifiers);
				
				$("article#all-attendance-2 section#four div#att-links a#two, article#all-attendance-2 section#four div#att-links a#three").css("display", "inline-block");
			}
		}
		
		process_intersection(inersection);
	});
	
	// ROW SELECTION
	$("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.one div.att_mem_info span").hover(function(){
		//console.log($(this).closest("ul.one").find("li.two").attr("class"));
		//$(this).closest("ul.one").find("li.two").toggleClass("selected");
	}).click(function(){
		if(!$(this).closest("li.att_body_rows").find("aside.two").is(".selected")){
			$("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.two").removeClass("selected");
			$("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.one div.att_mem_info span").removeClass("selected");
			$(this).addClass("selected");
			$(this).closest("li.att_body_rows").find("aside.two").addClass("selected");
			
			var this_index = Number($(this).closest("li.att_mem_row").attr("id"));
			
			inersection[0] = this_index;
		}else{
			$(this).removeClass("selected");
			$(this).closest("li.one").find("aside.two").removeClass("selected");
			inersection[0] = 0;
		}
		process_intersection(inersection);
	});
}

			
function process_intersection(inersection){
	var sel_cell = (inersection[0] > 0 && inersection[1] > 0) ? 1 : 0; // 1: There is an intersection
	var sel_mem_info = [[1, ["", 0, 0]], [sel_cell, []]];
	$("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows aside.two span.column").removeClass("intersection");
	$("article#all-attendance-2 section#four ul#wrap-list li.att_body_rows").each(function(){
		// When you find the Row that matches selected Row
		// $(this).attr("id") is the row index+1
		if(inersection[0] == $(this).attr("id")){
			var sel_row = get_val_inMulti_arr([inersection[0]-1], window.att_2_store_data); // Selected Member
			//console.log(sel_row.name_1);
			sel_mem_info[0][1][0] = [sel_row.id, sel_row.name_1];
			var row_id = inersection[0];
			// Go in to find all columns
			$(this).find("aside.two span.column").each(function(){
				var mem_att_arr = get_val_inMulti_arr([$(this).attr("id")-1], window.extra_data[0][0]);
				for(var i=0; i<mem_att_arr[1].length; i++){
					if(val_exist(sel_row.id, mem_att_arr[1][i][1][0])){ // Present times
						sel_mem_info[0][1][1] += 1;
					}
					if(val_exist(sel_row.id, mem_att_arr[1][i][2][0])){ // Absent times
						sel_mem_info[0][1][2] += 1;
					}
				}
				
				// When you find the Column that matches selected Column
				if(inersection[1] == $(this).attr("id")){
					//if(inersection[0] > 0 && inersection[1] > 0){
						$(this).addClass("intersection");
					//}
				}
			});
		}
	});

	var att_arr = get_val_inMulti_arr([0, 0], window.extra_data);
	var i = inersection[1];
	var tracked_1 = [0, 0], tracked_2 = [0, 0];
	
	var sel_date = "", no_att = 0;
	if(i > 0){
		var sel_att_arr = get_val_inMulti_arr([0, 0, (i-1)], window.extra_data);
		
		//if(inersection[2] > -1){
			for(var j=0; j<sel_att_arr[1].length; j++){
				if(sel_att_arr[1][j][0][5] == 1){
					tracked_1[0] += 1;
				}else{
					tracked_1[1] += 1;
				}
				
				var this_index = sel_mem_info[1][1].length;
				sel_mem_info[1][1][this_index] = [j+1, 0];
				if(val_exist(sel_mem_info[0][1][0][0], sel_att_arr[1][j][1][0])){ // Present times
					sel_mem_info[1][1][this_index][1] = 1;
				}
				//if(val_exist(sel_mem_info[0][1][0][0], sel_att_arr[1][j][2][0])){ // Absent times
					//sel_mem_info[1][1] += 1;
				//}
			}
			
			sel_date = sel_att_arr[0][1];
			no_att = sel_att_arr[1].length;
		//}
	}
	
	//console.log(inersection);
	// Here for each Attendance selected
	var j = inersection[2], sel_att_data = [];
	if(j > -1){
		var sel_att = sel_att_arr[1][j], att_no = j+1;
		sel_att_data = [att_no, [sel_att[0][5], sel_att[0][6], sel_att[0][7]], sel_att[1][0], sel_att[2][0]];
	}
	
	if(sel_mem_info[0][1][0] == ""){
		sel_mem_info[0][0] = 0;
	}
	var sel_att_data = [att_arr.length, [sel_date, i], no_att, tracked_1, sel_att_data, sel_mem_info];
	attendance_info(sel_att_data);
	
	var gen_info_height = 0;
	$("article#all-attendance-2 section#four ul#general-info li").each(function(){
		gen_info_height += $(this).height()+35;
	});
	$('article#all-attendance-2 section#four ul#general-info').css("display", "block").stop().animate( {'height': gen_info_height+"px"}, "slow" );
	
	var page_height = $('article#all-attendance-2 section#four ul#wrap-list').height();
	//var gen_info = $("article#all-attendance-2 section#three ul#general-info").height()+15;
	//var first_row = $("article#all-attendance-2 section#three div.att_first_row").height()+15;
	$('article#all-attendance-2 section#four').stop().animate( {'height': (page_height+gen_info_height+200)+"px"}, "slow" );
	
	$('article#all-attendance-2 section a').click(function(){
		message_div(0);
	});
}

function att_2_search_events(arr){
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
			att_2_getEvent_data_2(arr);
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
			att_2_getEvent_data_2(arr);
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
			att_2_getEvent_data_2(arr);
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
			att_2_getEvent_data_2(arr);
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
			att_2_getEvent_data_2(arr);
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
			att_2_getEvent_data_2(arr);
		}
	});
}

function attendance_info(sel_att_data=[0, ["", 0] , 0, [0, 0], [], [[0, []], []]]){
	//console.log(sel_att_data);
	var structure = "";
	structure += "<strong id='one'>ATTENDANCE INFORMATION</strong>";
	structure += "<p id='one'>";
		structure += "Showing: "+sel_att_data[0]+" Dates of Attendance respectively.";
	structure += "</p>";
	structure += "<p id='two'>";
		if(sel_att_data[1][0] != ""){
			structure += "Selected Date: "+sel_att_data[1][0]+"; Day No. "+sel_att_data[1][1];
			structure += "</p>";
			structure += "<p id='three'>";
			structure += " No. of Attendance Sessions: "+sel_att_data[2];
			structure += "</p>";
			structure += "<p id='four'>";
			structure += "No. of Tracked Sessions: "+sel_att_data[3][0];
			structure += "</p>";
			structure += "<p id='five'>";
			structure += "No. of Untracked Sessions: "+sel_att_data[3][1];
		}
	structure += "</p>";
	structure += "<p id='six'>";
		if(sel_att_data[4].length > 0){
			structure += "Selected Session: "+sel_att_data[4][0];
			structure += "</p>";
			structure += "<p id='seven'>";
			structure += "Tracked: ";
			structure += (sel_att_data[4][1][0] == 1) ? "Yes" : "No";
			structure += "</p>";
			structure += "<p id='eight'>";
			structure += "Presentees: "+sel_att_data[4][2].length;
			structure += "</p>";
			structure += "<p id='nine'>";
			structure += "Absentees: "+sel_att_data[4][3].length;
			structure += "</p>";
			structure += "<p id='ten'>";
			structure += "Subject: "+sel_att_data[4][1][1];
			structure += "</p>";
			structure += "<p id='eleven'>";
			structure += "Notes: "+sel_att_data[4][1][2];
			//structure += " <em>(Applies to the very recent/last attendance taken)</em>";
		}
	structure += "</p>";
	
	$("ul#general-info li#three").html(structure);
	
	var structure = "";
	structure += "<strong id='one'>SELECTED MEMBER'S INFORMATION</strong>";
	if(sel_att_data[5][0][0] == 1){
		structure += "<p id='one'>";
		structure += "Member: "+sel_att_data[5][0][1][0][1];
		structure += "</p>";
		structure += "<p id='two'>";
		structure += "Present To Meetings: "+sel_att_data[5][0][1][1]+" Times. <em>(Applies only to all the Dates showing)</em>"
		structure += "</p>";
		structure += "<p id='three'>";
		structure += "Absent To Meetings: "+sel_att_data[5][0][1][2]+" Times. <em>(Applies only to all the Dates showing)</em>";
		structure += "</p>";
	}
	
	$("ul#general-info li#four").html(structure);
	
	var structure = "";
	structure += "<strong id='one'>SELECTED CELL</strong>";
	structure += "<p id='one'>";
		structure += "Member's Appearance Status In Attendance Sessions:";
	structure += "</p>";
	structure += "<p id='two'>";
		if(sel_att_data[5][1][0] == 1){
			for(var i=0; i<sel_att_data[5][1][1].length; i++){
				//console.log(sel_att_data[5][1][i]);
				structure += "Session "+sel_att_data[5][1][1][i][0]+": ";
				structure += (sel_att_data[5][1][1][i][1] == 1) ? "Present <strong>[ &#x2713; ]</strong>" : "Absent <strong>[ &#x2715; ]</strong>;";
				structure += "<br />";
			}
		}
	structure += "</p>";
	
	$("ul#general-info li#five").html(structure);
}

function att_2_show_list_1(arr){
	var structure = "";
	structure += "<ul id='general-info'>";
		structure += "<li id='one'>";
			structure += "Press &amp; Hold <strong>\"Shift\"</strong> on the Keyboard and use <strong>\"Mouse Scroll\"</strong> to navigate Horizontally or show hidden Attendance chart.";
		structure += "</li>";
		structure += "<li id='two'>";
			structure += "<strong id='one'>GROUP INFORMATION</strong>";
			structure += "<p id='one'>";
				structure += "Selected Group: ";
				structure += (window.att_2_sel_label[0] == 0) ? "The Entire Congregation" : window.att_2_sel_label[1];
				if(window.att_2_sel_label[0] != 0){
					structure += " => ";
					structure += window.att_2_sel_label[3];
				}
			structure += "</p>";
			structure += "<p id='two'>";
			structure += "Membership: ";
			//structure += arr[0].length;
			structure += Object.keys(arr[0]).length;
			structure += "</p>";
		structure += "</li>";
		structure += "<li id='three'></li>";
		structure += "<li id='four'></li>";
		structure += "<li id='five'></li>";
	structure += "<br style='clear: both;' />";
	structure += "</ul>";
	
	structure += "<div id='att-links'>";
		structure += "<a id='one' href='all_attendance.php?new'>Start New Session</a>";
		structure += "<a id='two' href='#'>Update selected Session</a>";
		structure += "<a id='three' href='#'>View selected Session</a>";
	structure += "</div>";
	
	structure += "<div id='att-save-links'>";
		structure += "<div class='one select-2-container'>";
			structure += "<select>";
				structure += "<option value=1>Record Sheet</option>";
				structure += "<option value=0>Blanc Sheet</option>";
			structure += "</select>";
			structure += "<span class='link'>Save Data</span>";
		structure += "</div>";
		structure += "<div class='two' style='display: none;'>";
			structure += "<div class='one'>";
				structure += "<input type='date' class='txt-fieldsShort' />";
				structure += "<input type='number' style='width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;' min='1' placeholder='1' />";
				structure += "<span class='link'>Go</span>";
			structure += "</div>";
			structure += "<div class='two'></div>";
		structure += "</div>";
	structure += "</div>";
	
	structure += "<ul id='wrap-list'>";
	structure += "<li class='one att_mem_row att_first_row'>";
		/* structure += "<div class='one'>";
		structure += "</div>"; */
		structure += "<aside class='one'>";
		structure += "</aside>";
		//structure += "<div class='two'>";
		structure += "<aside class='two'>";
			//structure += "<ul class='one'>";
				//structure += "<li class='one'>";
				for(var i=0; i<window.extra_data[0][0].length; i++){
					structure += "<span id='"+(i+1)+"' class='one column'>";
						structure += "<p class='one'>";
							structure += "<strong class='day'>"+window.extra_data[0][0][i][0][0]+"</strong>";
							structure += "<strong class='att-no'>Day: "+(i+1)+"</strong>";
						structure += "</p>";
						structure += "<ul class='one'>";
						for(var j=0; j<window.extra_data[0][0][i][1].length; j++){
							var other_info = window.extra_data[0][0][i][1][j][0];
							structure += "<li id='"+j+"' class='one";
							structure += (other_info[5] == 1) ? " tracked-att" : ""; // If Tracked
							structure += "'";
							structure += ">";
								structure += j+1;
							structure += "</li>";
						}
						structure += "<br style='clear: both;' />";
						structure += "</ul>";
					structure += "</span>";
				}
				//structure += "</li>";
			//structure += "</ul>";
		//structure += "</div>";
		structure += "</aside>";
		structure += "<br style='clear: both;' />";
	structure += "</li>";
	
	//$('article#all-attendance-2 section#three').html(structure);
	
	//var structure = "";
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
		
		var ul_list = "";
		
		ul_list += "<li id='"+(key+1)+"' class='one att_mem_row att_body_rows'>";
			ul_list += "<aside class='one'>";
				ul_list += "<div class='one profile att_mem_img' style='background-image: url("+img+");'>";
					ul_list += "<a class='play-loader-shorter' href='all_attendance_2.php?request_disp&on_id="+id+"'>";
						ul_list += val.name_2;
						ul_list += count_down_in_month_guide(birthday);
					ul_list += "</a>";
				ul_list += "</div>";
				ul_list += "<div class='two att_mem_info'>";
					// window.extra_data[0][1][0]: Current & Previous attendance data
					// window.extra_data[0][1][0][0]: Previous attendance data (Always check size)
					// window.extra_data[0][1][0][0][0]: Previous Other Info
					// window.extra_data[0][1][0][0][1]: Previous Presentees Data
					// window.extra_data[0][1][0][0][1][0]: Previous Presentees Ids
					// window.extra_data[0][1][0][0][1][1]: Previous Presentees Time
					// window.extra_data[0][1][0][0][2]: Previous Absentees
					// window.extra_data[0][1][0][0][2][0]: Previous Absentees Ids
					// window.extra_data[0][1][0][0][2][1]: Previous Absentees Time
					// window.extra_data[0][1][0][1]: Current attendance data (Always check size)
					// window.extra_data[0][1][0][1][0]: Current Other Info
					// window.extra_data[0][1][0][1][1]: Current Presentees Data
					// window.extra_data[0][1][0][1][1][0]: Current Presentees Ids
					// window.extra_data[0][1][0][1][1][1]: Current Presentees Time
					// window.extra_data[0][1][0][1][2]: Current Absentees Data
					// window.extra_data[0][1][0][1][2][0]: Current Absentees Ids
					// window.extra_data[0][1][0][1][2][1]: Current Absentees Time
					// window.extra_data[0][1][1]: Backslider data
					if(window.extra_data[0][1][0][0].length > 0 || window.extra_data[0][1][0][1].length > 0){
						ul_list += "<p class='";
						ul_list += (val_exist(id, window.extra_data[0][1][0][1][1][0])) ? "selected" : "";
						ul_list += "' title='Currently was Present..' style='background-color: green; color: #fff; margin-top: 40px;'>";
						ul_list += "Active 1"; // Regular
						ul_list += "</p>";
						ul_list += "<p class='";
						if(window.extra_data[0][1][0][1].length > 0 && window.extra_data[0][1][0][0] > 0){
							ul_list += (val_exist(id, window.extra_data[0][1][0][1][2][0]) && val_exist(id, window.extra_data[0][1][0][0][1][0])) ? "selected" : "";
						}
						ul_list += "' title='Currently was Absent..' style='background-color: yellow; color: #000;'>";
						ul_list += "Absent 2"; // Not regular
						ul_list += "</p>";
						if(window.extra_data[0][1][2] > 2){ // Only when Tracker is turned On
							ul_list += "<p class='";
							ul_list += (val_exist(id, window.extra_data[0][1][0][1][2][0]) && val_exist(id, window.extra_data[0][1][0][0][2][0]) && !val_exist(id, window.extra_data[0][1][1][0])) ? "selected" : "";
							ul_list += "' title='Constantly missed for some time..' style='background-color: orange; color: #000;'>";
							ul_list += "Near Max Misses 3"; // Nearing max misses
							ul_list += "</p>";
							ul_list += "<p class='";
							ul_list += (val_exist(id, window.extra_data[0][1][1][0])) ? "selected" : "";
							ul_list += "' title='Constantly missed all the times..' style='background-color: red; color: #fff;'>";
							ul_list += "Max Misses Exceeded 4"; // Max misses exceeded
							ul_list += "</p>";
						}
					}
					ul_list += "<span>";
					ul_list += "Highlight";
					ul_list += "</span>";
				ul_list += "</div>";
			ul_list += "</aside>";
			ul_list += "<aside class='two'>";
			for(var i=0; i<window.extra_data[0][0].length; i++){
				ul_list += "<span id='"+(i+1)+"' class='one column'>";
					ul_list += "<p class='one'>";
					//ul_list += "<strong class='day'>"+window.extra_data[0][0][i][0]+"</strong>";
					ul_list += "<strong class='day'>"+window.extra_data[0][0][i][0][0]+"</strong>";
					ul_list += "<strong class='att-no'>Day: "+(i+1)+"</strong>";
					ul_list += "</p>";
					//par_date_struct += "<span id='two'>";
					ul_list += "<ul class='one'>";
					for(var j=0; j<window.extra_data[0][0][i][1].length; j++){
						var other_info = window.extra_data[0][0][i][1][j][0];
						var presentees = window.extra_data[0][0][i][1][j][1];
						var absentees = window.extra_data[0][0][i][1][j][2];
						var presentees_ids = presentees[0];
						var presentees_time = presentees[1];
					//console.log(other_info);
						ul_list += "<li id='"+j+"' class='one";
						ul_list += (other_info[5] == 1) ? " tracked-att" : ""; // If Tracked
						ul_list += "'";
						ul_list += " style='color: ";
						ul_list += (val_exist(id, presentees_ids)) ? "green" : "red";
						ul_list += ";";
						ul_list += "'";
						ul_list += ">";
							ul_list += (val_exist(id, presentees_ids)) ? "&#x2713;" : "&#x2715;";
						ul_list += "</li>";
					}
					ul_list += "<br style='clear: both;' />";
					ul_list += "</ul>";
					//par_date_struct += "</span>";
				ul_list += "</span>";
			}
			ul_list += "</aside>";
		ul_list += "<br style='clear: both;' />";
		ul_list += "</li>";
		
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
	structure += "</ul>";
	
	return structure;
}

//	&&&&	SEARCH CONTROLS		&&&&&&&
function att_2_search_controls(){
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
		att_2_bind_search(all_searchVals(), false);
		return false;
	});
			
	$("#list-clear a").click(function(){
		$("#list-search").val("").focus();
		$("#age-from, #age-to").val("");
		$("#list-id #id").val("");
		
		window.list_return_mode = false;
		//$('#all-attendance #attendance-members').empty();
		att_2_call_storedData();
		$(this).css("display", "none");
		
		return false;
	});
}
//		&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&

//	&&&	LIST-DATA REQUESTS	&&&	//
// direction is: true=database, false=.json
// When false, param 1 'srch_list' must not be empty
// or must be in bind-search mode
function att_2_bind_search(srch_list, direction){
	message_div(0);
	
	var postData = {tbl_name: window.att_2_sub_menu, searchList: srch_list};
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
function att_2_call_storedData(){
	// Search Type, Search Value, Search Mode, Get list returned
	var arr = [window.att_2_store_data, "", "", false, window.list_return_mode];
	att_getEvent_data_2(arr);
}

function att_2_sendAtt_request(request, mode){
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
		//console.log(data.data);
		
		var result = [data.data, data.return_mode];
		att_2_getEvent_data_1(result);
	}
	
	function errorFn(xhr, status, strErr) {
		message_div(-1);
		console.log("Send Att Request Broke at Some Point!");
	}
}

function att_2_getEvent_data_1(result){
	att_2_show_list_3(result);
}

function att_2_show_list_3(result){
	if(result[1] == "get_num_months"){
		var att_data = result[0][0];
		window.extra_data[1] = result[0][1];
		
		//console.log(window.extra_data[1][1][0]);
		var data_struct = "";
		$.each(window.extra_data[1][0], function(key, val){
			data_struct += "<option value='"+val+"' ";
			data_struct += (window.extra_data[1][1][0] == val) ? "selected" : "";
			data_struct += ">"+val+"</option>";
		});
		$("article#all-attendance-2 section#one li#two select#one").html(data_struct);
		
		// Selects by index based.
		//$("article#all-attendance-2 section#one li#two select#two option").each(function(){
			//console.log("Option: "+$(this).val());
			//console.log("Option: "+$(this).text());
		//});
		// option:contains("Text of Select")
		// :eq() 'equals'
		$("article#all-attendance-2 section#one li#two select#two option:eq("+(window.extra_data[1][1][1]-1)+")").prop("selected", true);
		
		var daily_att = [];
		var par_date_struct = "";
		par_date_struct += "<ul id='one'>";
		$.each(att_data, function(key, val){
			par_date_struct += "<li class='one'>";
				par_date_struct += "<div class='one'>";
					//par_date_struct += window.extra_data[1][0];
					par_date_struct += val[1];
				par_date_struct += "</div>";
				par_date_struct += "<div class='two'>";
					par_date_struct += "<ul class='one'>";
						//if(window.extra_data[1][0] == val[1]){
							for(var i=0; i<val[0].length; i++){
								var each_month = val[0][i][1];
								var each_day = val[0][i][2];
								par_date_struct += "<li class='one'>";
									par_date_struct += "<div class='one'>";
									par_date_struct += each_month;
									par_date_struct += "</div>";
									par_date_struct += "<div class='two'>";
									par_date_struct += "<ul class='one'>";
									for(var j=0; j<each_day.length; j++){
										//console.log(val[0][i][3][j]);
										daily_att[daily_att.length] = val[0][i][3][j];
										par_date_struct += "<li class='one'>"+each_day[j]+"</li>";
									}
									par_date_struct += "<br style='clear: both;' />";
									par_date_struct += "</ul>";
									par_date_struct += "</div>";
								par_date_struct += "</li>";
							}
						//}
					par_date_struct += "<br style='clear: both;' />";
					par_date_struct += "</ul>";
				par_date_struct += "</div>";
			par_date_struct += "</li>";
		});
		par_date_struct += "<br style='clear: both;' />";
		par_date_struct += "</ul>";
		
		// daily_att: Selected daily attendance chart
		// result[0][2]: Current activity data
		window.extra_data[0] = [daily_att, result[0][2]];
		$("article#all-attendance-2 section#two").html(par_date_struct);
	}
	
	att_2_get_downloadedMems_data();
	//console.log(window.att_2_sel_label);
}