// JavaScript Document


var h_selected = [];
var history_num = 9;

$(document).ready(function(){
	//$(".userList_mode:first").addClass("selected");
	//var table = "users", mode = $(".userList_mode:checked").val();
	var table = "users", mode = $(".userList_mode").attr("id");
	
	// controls param is there for super-user, 'adding/removing' privileges
	// su_mode y='yes', n='no' & a='all'
	if(mode == "su"){
		get_list(table, "y", "");
	}else if(mode == "non_su"){
		get_list(table, "n", "");
	}else{
		get_list(table, "a", "");
		get_user_history();
	}
	
	//$(".userList_mode").change(function(){
	$("div#all-content div#user-manager label input").click(function(){
		//console.log($(this).val());
		var table = "users";
		if($(this).val() == "su"){
			get_list(table, "y", "");
		}else if($(this).val() == "non_su"){
			get_list(table, "n", "");
		}else{
			get_list(table, "a", ""); // "a" for all
		}
	});
	
	
	// USER HISTORY
	$("#all-content div#view-type input").change(function(){
		if($(this).val() == 1){
			$('div#all-content section').css( {display: "block"} );
			$('div#all-content div#view-as-text').css( {display: "none"} );
		}else{
			$('div#all-content section').css( {display: "none"} );
			$('div#all-content div#view-as-text').css( {display: "block"} );
		}
	});
	
	$("#all-content div#log-funcs .clear-all-history input").change(function(){
		var state = false;
		$("div#all-content div#log-funcs #clear-log").css("display", "none");
		if($(this).prop("checked")){
			var state = true;
			$("div#all-content div#log-funcs #clear-log").css("display", "inline-block");
		}
		window.h_selected.length = 0;
		$("div#user-history li").each(function(){
			if(state){
				window.h_selected[window.h_selected.length] = $(this).find("input").val();
				$(this).find("input").prop("checked", "checked");
			}else{
				window.h_selected.length = 0;
				$(this).find("input").prop("checked", "");
			}
		});
		//console.log(window.h_selected);
	});
	
	$("div#all-content div#log-funcs #clear-log").click(function(){
		//console.log(window.h_selected);
		if(confirm("Are you sure about this?")){
			//console.log(window.h_selected);
			user_history(window.h_selected, "clear_history");
		}else{
			get_user_history();
		}
		window.h_selected.length = 0;
		$("#all-content div#log-funcs .clear-all-history input").prop("checked", "");
		
		return false;
	});
	
	
	
	function u_check_uncheck_all(){
		var checkAll_box = $("#all-content .clear-all-history input");
		
		//console.log(window.h_selected.length+" => "+window.history_num);
		// The check-all. When all members are checked
		if(window.h_selected.length == window.history_num){
			if(!checkAll_box.prop("checked")){
				checkAll_box.prop('checked', 'checked');
			}
		}
		
		// The check-all. When not all members are checked
		if(window.h_selected.length < window.history_num || window.h_selected.length == 0){
			if(checkAll_box.prop("checked")){
				checkAll_box.prop("checked", "");
			}
		}
	}
	
	function selectText(){
		$('div#all-content a#select-text').click(function(){
			var sel, range;
			//var el = document.getElementById(id);
			var el = $("div#all-content div#view-as-text")[0];
			
			if(window.getSelection && document.createRange){
				sel = window.getSelection();
				if(sel.toString() == ''){
					window.setTimeout(function(){
						range = document.createRange();
						range.selectNodeContents(el);
						sel.removeAllRanges();
						sel.addRange(range);
					}, 1);
				}
			}else if(document.selection){ // Older IEs
				sel = document.selection.createRange();
				if(sel.text == ''){
					range = document.body.createTextRange();
					range.moveToElementText(el);
					range.select();
				}
			}
			return false;
		});
	}
	



	// Param 1: must be a table name
	// Param 2: string 'y' gets all those with super-user privileges, string 'n' will not
	// Param 3: an array() of string commands to perform actions on: r_su // Unmake Super-User, a_su // Make Super-User, r_u // Remove User, admin // Make Admin. Note: array takes 2 elements, command 'just 1 of the above' & action 'number value'
	function get_list(tbl_name, su_mode, controls){
		var dataObj = {tbl_name: tbl_name, su_mode: su_mode, controls: controls};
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
		
		function successFn_1(result) {
			//console.log(result.id.result);
			
			var structure = "";
			structure += "<ul id=\"wrap-list\">";
			
			$.each(result.data, function(key, val){
				var id = val.id;
				var firstN = val.fn;
				var otherN = val.on;
				var lastN = val.ln;
				var fullN = val.name_2;
				var img = val.img;
				var age = val.age;
				var birthday = val.birthday;
				var yr = val.year;
				var YJ = val.yJoined;
				var title = val.title;
				var gender = val.gender;
				var su = val.su;
				var admin = val.admin;
				
				var uid = $('#show-users').attr("uid"); // Logged-in id
				var aId = $('#show-users').attr("aId"); // Admin id
				var suId = $('#show-users').attr("suId"); // Super-User id
				
				var style = "style='color: #ccc;'";
				
				var ul_list = "";
				ul_list += "<li class='user' style='background-image: url("+img+"); background-repeat: no-repeat;'>";
					ul_list += "<div class='profile ";
					ul_list += (su == 1) ? "img-border2" : "img-border3";
					ul_list += "'><a class='user-name' href='user_manager.php?request_disp&on_id="+id+"'>";
						ul_list += fullN;
						ul_list += count_down_in_month_guide(birthday);
					ul_list += "</a></div>";
					
					
					// uControls CLASS IS CONNECTED TO CLICK-EVENTS
					// user-controls IS ASSOCIATED TO STYLE RULES
					// If log-in is the developer or Admin
					// and does not relate with a records id
					ul_list += "<a id='"+id+"' class='";
					ul_list += (uid == 1 || aId == 1 && uid != id) ? "uControls " : "";
					ul_list += "user-controls' href='javascript:' ";
					ul_list += (uid == 1 || aId == 1 && aId != admin) ? "" : style;
					ul_list += " alt='";
					// If the particular user has su permissions.
					ul_list += (su == 1) ? "remove_su" : "add_su";
					ul_list += "'>";
					ul_list += (su == 1) ? "Remove " : "Add ";
					ul_list += "SU permissions";
					ul_list += "</a>";
					
					
					ul_list += "<a id='"+id+"' class='";
					// If the logged-in user is not equal to the id we're getting here
					// and super-user mode here is off
					if(uid == 1 || aId == 1 && aId != admin || uid != id && su == 0 && admin == 0){
						ul_list += "uControls ";
					}
					ul_list += "user-controls' href='javascript:' ";
					ul_list += (uid == 1 || aId == 1 && aId != admin || su == 0) ? "" : style;
					ul_list += " alt='remove_u'>Remove User";
					ul_list += "</a>";
					
					
					ul_list += "<a class='user-controls' href='";
					if(su != 1 || uid == 1 || aId == 1){
						ul_list += "user_manager.php?request-change&on_id="+id;
					}else{
						ul_list += "javascript:";
					}
					ul_list += "' ";
					ul_list += (uid == 1 || aId == 1 || su == 0) ? "" : style;
					ul_list += ">Change Login Info</a>";
					
					var ch_admin = false;
					if(result.id[1][1][1] == 1){
						ch_admin = true;
					}else{
						// Non Polls
						//if(result.id[0].result == 0 && aId == 1){
						if(result.id[0].result == 0 && result.id[1][0][0] == 1 && result.id[1][0][1] == result.id[1][1][1]){
							ch_admin = true;
						}
						// Polls
						//if(result.id[0].result == 1 && aId == 1 && admin == 0 && su == 1 && uid != id){
						if(result.id[0].result == 1 && result.id[1][0][0] == 0 && admin == 0 && su == 1 && result.id[1][0][1] != id){
							ch_admin = true;
						}
					}
					
					// Before displaying, developer must be logged-in
					// and don't show for all except super-users
					var sub_struct = "";
					if(ch_admin){
						sub_struct += "<div class='user-controls' alt='"+admin+"'>";
						sub_struct += "<a href='#' id='"+id+"' class='track userList_mode' alt='admin'>Admin</a>";
						sub_struct += "</div>";
						ul_list += sub_struct;
					}else{
						if(admin == 1){
							ul_list += "<div class='user-controls'>";
							ul_list += "Admin";
							ul_list += "</div>";
						}
					}
				ul_list += key+1+"</li>";
			//console.log(sub_struct);
				
				structure += ul_list;
			});
				
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			$('#show-users').html(structure);
			
			var newPanelHeight = $('ul#wrap-list').height() + 40;
			$('#show-users').animate( {'height': newPanelHeight}, "slow" );
			
			
			// EVENTS SECTION
			//$(".uControls, label.uManager input").click(function(){
			$(".uControls, .userList_mode").click(function(){
				//var table = "users", mode = $(".userList_mode:checked").val(), controls = [];
				var table = "users", mode = $(".userList_mode").attr("id"), controls = [];
				
				if($(this).attr("alt") == "remove_su"){
					controls[0] = "r_su"; // Remove Super-User
				}else if($(this).attr("alt") == "add_su"){
					controls[0] = "a_su"; // Add Super-User
				}else if($(this).attr("alt") == "remove_u"){
					controls[0] = "r_u"; // Remove User
				}else if($(this).attr("alt") == "admin"){
					controls[0] = "admin"; // Set Admin
				}
				
				if($(this).attr("alt") == "admin"){
					//controls[1] = $(this).val();
					controls[1] = $(this).attr("id");
				}else{
					controls[1] = $(this).attr("id");
				}
				
				if(confirm("Are you sure?")){
					if(mode == "su"){
						// Is the mode super-user?
						get_list(table, "y", controls);
					}else if(mode == "non_su"){
						// Is the mode a non super-user?
						get_list(table, "n", controls);
					}else{
						// Return all combined
						//console.log([table, "a", controls])
						get_list(table, "a", controls);
					}
				}else{
					if($(this).attr("alt") != 1){		
						//$("label.uManager").each(function(){
						$(".userList_mode").each(function(){
							//if($(this).attr("alt") == 1){
							if($(this).closest("div.user-controls").attr("alt") == 1){
								//$("label.uManager").removeClass("selected-label");
								$(".userList_mode").removeClass("selected");
								$(this).addClass("selected");
							}
						});
					}
				}
				return false;
			});
			
			//	&&&	DEFAULT & CLICK STATE FOR ADMIN CHECKBOX	&&&	//
			//$("label.uManager").each(function(){
			$(".userList_mode").each(function(){
				//console.log($(this).closest("div.user-controls").attr("alt"));
				//if($(this).attr("alt") == 1){
				if($(this).closest("div.user-controls").attr("alt") == 1){
					//$("label.uManager").removeClass("selected-label");
					$(".userList_mode").removeClass("selected");
					$(this).addClass("selected");
				}
			});
		
			/* $("label.uManager").click(function(){
				$("label.uManager").removeClass("selected-label");
				$(this).addClass("selected-label");
			}); */
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		}
			
		function errorFn_1(xhr, status, strErr) {
			message_div(-1);
			console.log("There was an error!");
		}
	}
	
	function get_user_history(){
		var path = "../logs/v/engine/user_history.json";
		$.getJSON(path, function(data, status){
			//console.log(data);
			//message_div(1);
			
			window.history_num = 0;
			window.h_selected.length = 0;
			if(Object.keys(data).length > 1){
				$(".clear-all-history").css("display", "inline-block");
			}else{
				$(".clear-all-history").css("display", "none");
			}
			
			var construct_text = "User Activity History. You can <a href='#' id='select-text' class='dotted-link'>Select All</a> to copy &amp; paste into any word processing document.<ol>";
			var structure = "<ul>";
			if(Object.keys(data).length > 0){
				$.each(data, function(key, val){
					//console.log("Value: "+key);
					construct_text += "<li type='1'>";
					construct_text += val[0];
					construct_text += "</li>";
					
					window.history_num += 1;
					structure += "<li>";
					structure += "<div style=''><label class='checkboxLarge clear-history' title='Remove this record..'>";
					structure += "<input type='checkbox' value='"+val[2]+"' />";
					structure += "<span class='pos_norm'></span>";
					structure += "</label></div>";
					structure += "<div style='display: block;'>";
					structure += "<strong style='float: left; margin: 5px 15px 5px 0; padding: 10px 5px; border: 1px solid #000;'>No: "+(key+1)+"</strong>";
					structure += "<span>"+val[0]+"</span>";
					structure += "</div>";
					structure += "<br style=\"clear: both;\" />";
					structure += "</li>";
				});
			}else{
				structure += "<li>";
				structure += "<h2>";
				structure += "No User History to Display..";
				structure += "</h2>";
				structure += "</li>";
			}
			construct_text += "</ul>";
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			$('div#all-content div#user-history').html(structure);
			$('div#all-content div#view-as-text').html(construct_text);
			selectText();
			$("div#all-content div#log-funcs #clear-log").css("display", "none");
			
			$("div#all-content #user-history input").change(function(){
			//console.log($(this).val());
				if($(this).prop("checked")){
					window.h_selected[window.h_selected.length] = $(this).val();
				}else{
					for(var i=0; i<window.h_selected.length; i++){
						if($(this).val() == window.h_selected[i]){
							window.h_selected.splice(i, 1);
						}
					}
				}
				//console.log(window.h_selected);
				if(window.h_selected.length >= 1){
					$("div#all-content div#log-funcs #clear-log").css("display", "inline-block");
				}else{
					$("div#all-content div#log-funcs #clear-log").css("display", "none");
				}
				
				u_check_uncheck_all();
			});
		});
	}
	
	function user_history(action, mode){
		message_div(0);
		var postData = {action: action, mode: mode};
		$.ajax({
			url: "../core/ajax/async_request_10.php",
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
			//console.log(result.id);
			
			
			get_user_history();
		}
		
		function errorFn_1(xhr, status, strErr){
			message_div(-1);
			//console.log("This error happened: "+strErr);
		}
	}
});