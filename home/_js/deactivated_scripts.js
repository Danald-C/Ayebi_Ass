// JavaScript Document


var page_name = "";

var deact_selection = [];
var deact_selected = [];
var deact_store_data = [];
var deact_view_state = true;
var mem_state = 1;

$(document).ready(function(){
	window.page_name = window.location.pathname.split("/").slice(-1)[0];
	
	deact_get_downloadedMems_data();
			
	$("#list-clear a").click(function(){
		$("#list-search").val("").focus();
		$("#age-from, #age-to").val("");
		$("#list-id #id").val("");
		
		deact_call_storedData();
		$(this).css("display", "none");
		
		return false;
	});
	
	//$("ul.mem-controls-3 li#tick-mode input").prop('checked', '');
	$("ul.mem-controls-3 li#tick-mode input").prop('checked', '').change(function(){
		if($(this).prop("checked")){
			window.deact_view_state = false;
			window.deact_selected.length = 0;
			//$("#export-excel-3").css("display", "none");
			//$("#save-all-profile-3").css("display", "none");
			$("ul.mem-controls-3:nth-child(3)").css("display", "inline-block");
		}else{
			window.deact_view_state = true;
			window.deact_selected.length = 0;
			//$("#export-excel-3").css("display", "inline-block");
			//$("#save-all-profile-3").css("display", "inline-block");
			$("#all-content li#clear-tools-2 input").prop("checked", "");
			$("ul.mem-controls-3:nth-child(3)").css("display", "none");
		}
		$("ul.mem-controls-3 .list-number strong").text(window.deact_selected.length);
		deact_get_downloadedMems_data();
	});
	
	$("ul.mem-controls-3 li.user-controls a").click(function(){
		if($(this).attr("id") == "turn-on-mems"){
			if(confirm("Are you sure? This account will turn on!")){
				//console.log(window.deact_selected);
				deact_controls(window.deact_selected, "turn_on");
			}else{
				window.deact_view_state = false;
				window.deact_selected.length = 0;
				$("#all-content li#clear-tools-2 input").prop("checked", "");
				deact_get_downloadedMems_data();
			}
		}
		if($(this).attr("id") == "remove-mems"){
			if(confirm("Are you sure? This will permanently remove without a trace!")){
				deact_controls(window.deact_selected, "remove");
			}else{
				window.deact_view_state = false;
				window.deact_selected.length = 0;
				$("#all-content li#clear-tools-2 input").prop("checked", "");
				deact_get_downloadedMems_data();
			}
		}
		
		return false;
	});
	
	function deact_select_list(){
		$("#inactive-members li input").change(function(){
			if($(this).prop("checked")){
				window.deact_selected[window.deact_selected.length] = $(this).val();
			}else{
				for(var i=0; i<window.deact_selected.length; i++){
					if($(this).val() == window.deact_selected[i]){
						window.deact_selected.splice(i, 1);
					}
				}
			}
			
			if(window.deact_selected.length > 0){
				$("ul.mem-controls-3 li.user-controls").css("display", "inline-block");
			}else{
				$("ul.mem-controls-3 li.user-controls").css("display", "none");
			}
			deact_check_uncheck_all();
			$(".mem-controls-3 .list-number strong").text(window.deact_selected.length);
		});
	}
	
	// Check or Uncheck All
	$("#all-content li#clear-tools-2 input").change(function(){
		$("#inactive-members li input").prop("checked", this.checked);
		if($(this).prop("checked")){
			window.deact_selected.length = 0; // Clear all first
			for(var i=0; i<window.deact_selection.length; i++){
				window.deact_selected[window.deact_selected.length] = window.deact_selection[i];
			}
		}else{
			window.deact_selected.length = 0;
		}
		
		if(window.deact_selected.length > 0){
			$("ul.mem-controls-3 li.user-controls").css("display", "inline-block");
		}else{
			$("ul.mem-controls-3 li.user-controls").css("display", "none");
		}
		$("ul.mem-controls-3 .list-number strong").text(window.deact_selected.length);
	});
	
	
	
	
	
	
	$("li.user-controls ul.extra-mem-controls li:nth-child(2) a").click(function(){
		$(".myModal-2").css("display", "block");
		$("div.myModal-2 div.modal-content-2").empty();
		
		var sel_data=deact_selected_data(), subject=["deactivated", "To Non-Existing Members/Backsliders"];
		var uid = $(this).closest("li").attr("uid");
		sms_manager(["deactivated", 0], "get_default", [sel_data, subject, 1, uid]);
	});
	
	$("#export-excel-3").click(function(){
		var caption = "Backsliders/Inactive Members";
		caption += " (Members that no more show up at meetings).";
		var this_content = [window.deact_selected, 0, caption];
		savePrint_content(this_content, "list_mems");
		return false;
	});
	$("#save-all-profile-3").click(function(){
		savePrint_content(window.deact_selected, "all_mem_data");
		return false;
	});
	
	$("ul.mem-controls-3 li#mem-status a").click(function(){
		if($(this).closest("span").attr("class") == "selected"){
			$(this).closest("span").removeClass("selected");
			window.mem_state = 1;
		}else{
			$(this).closest("li").find("span").removeClass("selected");
			$(this).closest("span").addClass("selected");
			window.mem_state = $(this).closest("span").attr("id");
		}
		deact_call_storedData();
		
		return false;
	});
	
	function deact_check_uncheck_all(){
		var checkAll_box = $("#all-content li#clear-tools-2 input");
		
		// The check-all. When all members are checked
		if(window.deact_selected.length == window.deact_selection.length){
			if(!checkAll_box.prop("checked")){
				checkAll_box.prop('checked', 'checked');
			}
		}
		// The check-all. When not all members are checked
		if(window.deact_selected.length < window.deact_selection.length || window.deact_selected.length == 0){
			if(checkAll_box.prop("checked")){
				checkAll_box.prop("checked", "");
			}
		}
	}
	
	function deact_call_storedData(){
		// Search Type, Search Value, Search Mode, Get list returned
		var arr = [window.deact_store_data, "", "", false, false];
		deact_getEvent_data(arr);
	}
	
	function deact_controls(action, mode){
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
				$('div#inactive-members').empty();
				window.deact_selected.length = 0;
				deact_get_downloadedMems_data();
			}
		}
		
		function errorFn_2(xhr, status, strErr){
			message_div(-1);
			console.log("This error happened: "+strErr);
		}
	}
	
	function deact_get_downloadedMems_data(){
		var path="../logs/mems_list/", full_path=path+"offed_mems.json";
		$.getJSON(full_path, function(data){
			//message_div(1);
			window.deact_store_data = data;
			//window.deact_view_state = true;
			
			// Search Type, Search Value, Search Mode, Get list returned
			var arr = [window.deact_store_data, "", "", false, false];
			deact_getEvent_data(arr);
			
			deact_search_events(arr);
		});
	}
	
	function deact_getEvent_data(arr){
		//deact_show_list_1(arr);
		window.deact_selection.length = 0;
		if(window.deact_view_state){
			window.deact_selected.length = 0;
			deact_show_list_1(arr);
		}else{
			deact_show_list_2(arr);
		}
		//(window.deact_view_state) ? deact_show_list_1(arr) : deact_show_list_2(arr);
		
		var total_num = $("#inactive-members li").length;
		if(window.page_name == "activate_members.php"){
			$("li#list-number strong").text(total_num);
		}
		$("ul.mem-controls-3 .list-number strong").text(window.deact_selected.length);
	}
	
	function deact_show_list_1(arr){
		//if(arr[0].length > 0){
		if(Object.keys(arr[0]).length > 0){
			var structure = "";
			structure += "<ul id=\"wrap-list\">";
			
			$.each(arr[0], function(key, val){
				var id = val.id;
				var fullN = val.name_2;
				var YJ = val.yJoined;
				var DJ = val.dJoined;
				var YE = val.yEnded;
				var DE = val.dEnded;
				var img = val.img;
				var status = val.status;
				var age = val.age;
				var yr = val.year;
				var title = val.title;
				var gender = val.gender;
				
				var list = "";
				list += "<li style='background-image: url("+img+");'>";
				list += "<div class='profile' style='border: 2px solid ";
				list += (status == 2) ? "#000" : "orange";
				list += "'><a class='play-loader-shorter' href='activate_members.php?request_disp&on_id="+id+"'>";
				list += fullN;
				list += "</a></div>";
				list += "<div class='user-controls'><span>Date Joined <strong>"+DJ+"</strong></span></div>";
				list += "<div class='user-controls'><span>Date of Exit <strong>"+DE+"</strong></span></div>";
				list += "</li>";
				
				var ul_list = "";
				var get_id = false;
				if(window.mem_state == 1){
					ul_list += list;
					get_id = true;
				}else{
					if(status == window.mem_state){
						ul_list += list;
						get_id = true;
					}else{
						ul_list += "";
					}
				}
				
				if(arr[1] == "name"){
					var myExp = new RegExp(arr[2], "i");
		
					var firstN = val.fn.search(myExp);
					var otherN = val.on.search(myExp);
					var lastN = val.ln.search(myExp);
					var fullN = val.name_2.search(myExp);
					if(firstN >= 0 || otherN >= 0 || lastN >= 0){
						structure += ul_list;
						window.deact_selected[window.deact_selected.length] = id;
					}else if(fullN >= 0){
						structure += ul_list;
						if(get_id){
							window.deact_selected[window.deact_selected.length] = id;
						}
					}
				}else if(arr[1] == ""){
					structure += ul_list;
					if(get_id){
						window.deact_selected[window.deact_selected.length] = id;
					}
				}else{
					if(arr[1] == "id"){
						if(id == arr[2]){
							structure += ul_list;
							if(get_id){
								window.deact_selected[window.deact_selected.length] = id;
							}
						}else{
							structure += "";
						}
					}
					if(arr[1] == "age"){
						if(age >= arr[2][0] && age <= arr[2][1]){
							structure += ul_list;
							if(get_id){
								window.deact_selected[window.deact_selected.length] = id;
							}
						}else{
							structure += "";
						}
					}
					if(arr[1] == "yJoined"){
						if(YJ == arr[2]){
							structure += ul_list;
							if(get_id){
								window.deact_selected[window.deact_selected.length] = id;
							}
						}else{
							structure += "";
						}
					}
					if(arr[1] == "title"){
						if(val_exist(arr[2], title)){
							structure += ul_list;
							if(get_id){
								window.deact_selected[window.deact_selected.length] = id;
							}
						}else{
							structure += "";
						}
					}
					if(arr[1] == "gender"){
						if((gender == arr[2])){
							structure += ul_list;
							if(get_id){
								window.deact_selected[window.deact_selected.length] = id;
							}
						}else{
							structure += "";
						}
					}
					if(arr[1] == "none"){
						structure += ul_list;
						if(get_id){
							window.deact_selected[window.deact_selected.length] = id;
						}
					}
				}
			});
				
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			$('#all-content #inactive-members').html(structure);
			
			/*$(".play-loader-shorter").on("click", function(){
				message_div(duration=false);
			});*/
		}else{
			$("ul.mem-controls-3:nth-child(3)").css("display", "none");
			$(".mem-controls-3 li#tick-mode input").prop("checked", "");
			$("div#all-content ul.mem-controls-3:first").css("display", "none");
			$('#all-content #inactive-members').empty().html("<h2>This List Is Empty..</h2>").css( {margin: "10px", padding: "10px", border: "1px solid #444"} );
		}
	}
	function deact_show_list_2(arr){
		var admin_id = $("div#show_members").attr("aid");
		var user_id = $("div#show_members").attr("uid");
		var structure = "<ul id=\"wrap-list\">";
		//if(arr[0].length > 0){
		if(Object.keys(arr[0]).length > 0){
			$.each(arr[0], function(key, val){
				var id = val.id;
				var age = val.age;
				var yr = val.year;
				var YJ = val.yJoined;
				var DJ = val.dJoined;
				var YE = val.yEnded;
				var DE = val.dEnded;
				var title = val.title;
				var gender = val.gender;
				var img = val.img;
				var status = val.status;
				var su = val.su;
				var admin = val.admin;
				
				var list = "";
				list += "<li style='background-image: url("+img+");'>";
				list += "<div class='profile' style='border: 2px solid ";
				list += (status == 2) ? "#000" : "orange";
					list += "'><label class='checkboxLarge'><input type='checkbox' value='"+id+"' ";
					// Check whether id coming has already been selected into array
					// Retain those selected already
					if(Array.isArray(window.deact_selected)){
						for(var i=0; i<window.deact_selected.length; i++){
							if(val.id == window.deact_selected[i]){
								list += "checked";
							}
						}
					}
					list += ">"+val.name_2;
					list += "<span class='pos_norm'></span>";
					list += "</label>";
				list += "</div>";
				list += "<div class='user-controls'><span>Date Joined <strong>"+DJ+"</strong></span></div>";
				list += "<div class='user-controls'><span>Date of Exit <strong>"+DE+"</strong></span></div>";
				list += "</li>";
				
				var ul_list = "";
				if(window.mem_state == 1){
					ul_list += list;
				}else{
					if(status == window.mem_state){
						ul_list += list;
					}else{
						ul_list += "";
					}
				}
				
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
				}else{
					/* if(arr[1] == "none" || arr[1] == ""){
						structure += ul_list;
						window.deact_selection[window.deact_selection.length] = id;
					}else{
						structure += (id == arr[2]) ? ul_list : "";
						if(age >= arr[2][0] && age <= arr[2][1]){
							structure += ul_list;
						}
						structure += (YJ == arr[2]) ? ul_list : "";
						structure += (val_exist(arr[2], title)) ? ul_list : "";
						structure += (gender == arr[2]) ? ul_list : "";
					} */
					if(arr[1] == "none" || arr[1] == ""){
						structure += ul_list;
						window.deact_selection[window.deact_selection.length] = id;
					}else if((age >= arr[2][0] && age <= arr[2][1]) && arr[1] == "age"){
						structure += ul_list;
					}else if(val_exist(arr[2], title) && arr[1] == "title"){
						structure += ul_list;
					}else{
						let srch_str = ((id == arr[2] && arr[1] == "id") || (YJ == arr[2] && arr[1] == "yJoined") || (gender == arr[2] && arr[1] == "gender")) ? true : false;
						if(srch_str){
							structure += ul_list;
						}
					}
				}
			});
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			
			$('#all-content #inactive-members').html(structure);
			
			//window.page_height = $('ul#wrap-list').height() + 40;
			//window.page_height_mems[1] = $('ul#wrap-list').height() + 40;
			deact_select_list();
		}else{
			$("ul.mem-controls-3:nth-child(3)").css("display", "none");
			$(".mem-controls-3 li#tick-mode input").prop("checked", "");
			$("div#all-content ul.mem-controls-3:first").css("display", "none");
			$('#all-content #inactive-members').empty().html("<h2>This List Is Empty..</h2>").css( {margin: "10px", padding: "10px", border: "1px solid #444"} );
		}
	}
	
	
	function deact_search_events(arr){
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
				deact_getEvent_data(arr);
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
				deact_getEvent_data(arr);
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
				deact_getEvent_data(arr);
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
				deact_getEvent_data(arr);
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
				deact_getEvent_data(arr);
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
				deact_getEvent_data(arr);
			}
		});
	}
	
	function deact_selected_data(){
		var this_data = [];
		for(var i=0; i<window.deact_selected.length; i++){
			for(var j=0; j<window.deact_store_data.length; j++){
				if(window.deact_selected[i] == window.deact_store_data[j].id){
					this_data[i] = window.deact_store_data[j];
				}
			}
		}
		return this_data;
	}
});