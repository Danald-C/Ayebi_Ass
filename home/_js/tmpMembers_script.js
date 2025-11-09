// JavaScript Document


var clicked_tab = [0, [[], [], []]];
var selected_tmp_mem = [];
var processed_data = [];

$(document).ready(function(){
	if(curr_page("tmp_members")){
		tmp_mem_controls([0, []], "tmp_mems");
	}
	
	$("section#tmp-mem-container button").click(function(){
		var req_num = 0;
		$("section#tmp-mem-container input.req").each(function(){
			if($(this).val() == ""){
				$(this).addClass('invalid');
				req_num += 1;
			}
		}).keyup(function(){
			if($(this).val() != ""){
				$(this).removeClass('invalid');
				req_num -= 1;
			}
		});
		
		if(req_num == 0){
			var fn = $("section#tmp-mem-container #fn");
			var on = $("section#tmp-mem-container #on");
			var ln = $("section#tmp-mem-container #ln");
			var textarea = $("section#tmp-mem-container textarea");
			var gender = $("section#tmp-mem-container select");
			var raw_num = $("section#tmp-mem-container #num");
			var user = $("section#tmp-mem-container div#add-tmp-mem");
			var num = raw_num.val().replace(/\s+/g, '')*1; // Clear all spaces & preceding zeros
			num = num.toString();
			var proceed = true;
			
			//var validate_num = (num != "" && num.length == 10 || num.length == 9) ? true : false ;
			// After preceding zeros cleared from 10 digits received 9 is remained
			var validate_num = (num != "" && num.length == 9) ? true : false ;
			if(!validate_num || isNaN(num)){
				$("section#tmp-mem-container #num").addClass('invalid');
				proceed = false;
			}else{
				//console.log(fn+", "+on+", "+ln+", "+textarea+", "+num);
				$("section#tmp-mem-container #num").removeClass('invalid');
			}
			
			if(proceed){
				window.clicked_tab[0] = 0;
				
				var mode = (user.attr("mode") == 1) ? 2 : 1; // 1 Add, 2 update
				//console.log("Mode: "+mode+", "+user.attr("index"));
				
				var arr = [mode, [fn.val(), on.val(), ln.val(), gender.val(), num, textarea.val(), [user.attr("uid"), user.attr("index"), user.attr("date")]]];
				tmp_mem_controls(arr, "tmp_mems");
				fn.val("");
				on.val("");
				ln.val("");
				textarea.val("");
				raw_num.val("");
			}
		}
	});
});

function tmp_mem_controls(action, mode){
	message_div(0);
	
	var postData = {action: action, mode: mode};
	var page_name = window.location.pathname.split("/").slice(-1)[0];
	var async_url = (page_name == "devs_page.php") ? "../../" : "../";
	$.ajax({
		//url: "../core/ajax/async_request_5.php",
		url: async_url+"core/ajax/async_request_5.php",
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
		//console.log(result.result);
		
		window.selected_tmp_mem.length = 0;
		if(result.return_mode == "tmp_mems"){
			var data = result.result;
			//console.log(data);
			
			var cats_elem = "";
			if(window.clicked_tab[0] == 0){
				window.clicked_tab[1][0] = data[0].length;
			}
			cats_elem += "<li id='cat-main' class='cat'>";
				cats_elem += "<ul>";
					cats_elem += "<li>";
					for(var i=0; i<data[0].length; i++){
					//$.each(data[0], function(key, val){
						var index = i+1;
						
						cats_elem += "<a id='"+index+"' href='#'>"+data[0][i]+"</a>";
					//});
					}
					cats_elem += "<li>";
				cats_elem += "</ul>";
				cats_elem += "<br style='clear: both;' />";
			cats_elem += "</li>";
			
			cats_elem += "<li id='cat-sub' class='cat'>";
			for(var i=0; i<data[1].length; i++){
			//$.each(data[1], function(key, val){
				var index = 0;
				if(window.clicked_tab[0] == 0){
					window.clicked_tab[1][1][i] = data[1][i].length;
				}
				cats_elem += "<ul>";
					cats_elem += "<li>";
					for(var j=0; j<data[1][i].length; j++){
						index += 1;

						cats_elem += "<a id='"+index+"' href='#'>"+data[1][i][j]+"</a>";
					}
					cats_elem += "<li>";
				cats_elem += "</ul>";
			//});
			}
			cats_elem += "<br style='clear: both;' />";
			cats_elem += "</li>";
			
			cats_elem += "<li id='cat-content' class='cat'>";
			for(var i=0; i<data[2].length; i++){
			//$.each(data[2], function(key, val){
				cats_elem += "<ul class='each-yr'>";
				cats_elem += "<li>";
				for(var j=0; j<data[2][i].length; j++){
					cats_elem += "<ul class='all-mnths'>";
					cats_elem += "<li id='mem-tmp-info'>Total: <strong></strong>";
					cats_elem += "</li>";
					cats_elem += "<li>";
					for(var k=0; k<data[2][i][j].length; k++){
						cats_elem += "<ul class='each-mnth'>";
						cats_elem += "<li>";
						for(var l=0; l<data[2][i][j][k].length; l++){
							var fn = data[2][i][j][k][l][0][0];
							var on = data[2][i][j][k][l][0][1];
							var ln = data[2][i][j][k][l][0][2];
							var name = fn;
							name += (on != "") ? " "+on : "";
							name += " "+ln;
							var contact = data[2][i][j][k][l][1][1];
							var note = data[2][i][j][k][l][1][2];
							var date_0 = data[2][i][j][k][l][1][3][0];
							var date_1 = data[2][i][j][k][l][1][3][1];
							var index = data[2][i][j][k][l][3];
							//window.processed_data[window.processed_data.length] = {"id": contact, "fn": fn, "on": on, "ln": ln, "contnum": contact};
							window.processed_data[window.processed_data.length] = [[date_0, index], {"id": contact, "fn": fn, "on": on, "ln": ln, "contnum": contact}];
							
							cats_elem += "<ul class='cont-div-parent'>";
							cats_elem += "<li class='cont-div'>";
							//cats_elem += "<li>";
								//cats_elem += "<div class='cont-div'>";
									cats_elem += "<label class='checkboxLarge' title='Remove this member..'>";
									cats_elem += "<input type='checkbox' date='"+date_0+"' index='"+index+"' />";
									cats_elem += "<span class='pos_norm'></span>";
									cats_elem += "</label>";
								//cats_elem += "</div>";
							cats_elem += "</li>";
							cats_elem += "<li class='cont-div'>";
								//cats_elem += "<div class='cont-div'>";
									cats_elem += "<ul>";
										cats_elem += "<li>";
											cats_elem += "<span>"+name+"</span>";
											cats_elem += "<span>0"+contact+"</span>";
											cats_elem += "<span>"+date_1+"</span>";
										cats_elem += "</li>";
										cats_elem += "<li>"+note+"</li>";
										cats_elem += "<li>";
											cats_elem += "<a href='tmp_members.php?update-tmp-mem&date="+date_0+"&i="+index+"' class='track selected'>Change/Update</a>";
											cats_elem += "<a href='#' class='track selected'>Make Permanent</a>";
										cats_elem += "</li>";
									cats_elem += "</ul>";
								//cats_elem += "</div>";
							cats_elem += "</li>";
							cats_elem += "</ul>";
						}
						cats_elem += "</li>";
						cats_elem += "</ul>";
					}
					cats_elem += "</li>";
					cats_elem += "</ul>";
				}
				cats_elem += "</li>";
				cats_elem += "<li>";
				cats_elem += "<a href='#' id='save-tmp-mems' class='dotted-link' style='color: blue; float: left;'>Save This List</a>";
				cats_elem += "<a href='#' id='r-tmp-mem' class='dotted-link r-tmp-mem' style='float: left; color: blue; display: none;'>Remove Selected</a>";
				cats_elem += "</li>";
				cats_elem += "</ul>";
			//});
			}
			cats_elem += "<br style='clear: both;' />";
			cats_elem += "</li>";
			//cats_elem += "<br style='clear: both;' />";
			
			$("section#tmp-mem-container ul#categories").html(cats_elem);
			$("section#tmp-mem-container ul#interactivity").css("display", "none");
			
	
			$("#tmp-mem-container ul.extra-mem-controls li:nth-child(2) a").click(function(){
				$(".myModal-2").css("display", "block");
				$("div.myModal-2 div.modal-content-2").empty();
				
				var sel_data=processed_data(), subject=["tmp_members", "To Temporary Members"];
				var uid = $(this).closest("li").attr("uid");
				sms_manager(["tmp_members", 0], "get_default", [sel_data, subject, 0, uid]);
			});
			
			var main_cat = 1;
			var sub_cat = 1;
			var cookieData = {tmp_mem_main:"tmp_mem_main", tmp_mem_sub:"tmp_mem_sub"};
			if(make_cookie(cookieData, "check")){
				main_cat = make_cookie(cookieData.tmp_mem_main, "get");
				sub_cat = make_cookie(cookieData.tmp_mem_sub, "get");
				//main_cat = 1;
				//sub_cat = 1;
				
				//var cookieData = {tmp_mem_main:main_cat, tmp_mem_sub:sub_cat};
				//make_cookie(cookieData, "set");
				//if(typeof main_cat === 'undefined'){
				if(!main_cat){
					main_cat = window.clicked_tab[1][0];
					var cookieData = {tmp_mem_main:main_cat};
					make_cookie(cookieData, "set");
				}
				//if(typeof sub_cat === 'undefined'){
				if(!sub_cat){
					sub_cat = window.clicked_tab[1][1][0];
					var cookieData = {tmp_mem_sub:sub_cat};
					make_cookie(cookieData, "set");
				}
			}else{
				main_cat = window.clicked_tab[1][0];
				sub_cat = window.clicked_tab[1][1][0];
				
				var cookieData = {tmp_mem_main:main_cat, tmp_mem_sub:sub_cat};
				make_cookie(cookieData, "set");
			}
			$("section#tmp-mem-container li#cat-main a").removeClass("selected");
			$("section#tmp-mem-container li#cat-main a:nth-child("+main_cat+")").addClass("selected");
			
			$("section#tmp-mem-container li#cat-sub ul").css("display", "none");
			$("section#tmp-mem-container li#cat-sub ul:nth-child("+main_cat+")").css("display", "block");
			$("section#tmp-mem-container li#cat-sub ul a").removeClass("selected");
			$("section#tmp-mem-container li#cat-sub ul:nth-child("+main_cat+") a:nth-child("+sub_cat+")").addClass("selected");
			
			$("section#tmp-mem-container li#cat-content ul.each-yr").css("display", "none");
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+main_cat+")").css("display", "block");
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+main_cat+") ul.all-mnths").css("display", "none");
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+main_cat+") ul.all-mnths:nth-child("+sub_cat+")").css("display", "block");
			
			var num_yr = 0;
			var num_mnth = 0;
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+main_cat+") ul.all-mnths ul.each-mnth").each(function(){
				num_yr += $(this).find("ul.cont-div-parent").length;
			});
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+main_cat+") ul.all-mnths:nth-child("+sub_cat+")").each(function(){
				num_mnth += $(this).find("ul.cont-div-parent").length;
			});
			//console.log(num_yr+", "+num_mnth);
			
			$("section#tmp-mem-container li#cat-content ul:nth-child("+main_cat+") ul.all-mnths li#mem-tmp-info strong").text(num_mnth+" Of "+num_yr+" Members");
			
			$("section#tmp-mem-container li#cat-main a").click(function(){
				$("section#tmp-mem-container li#cat-content li.cont-div:nth-child(1) input").prop("checked", "");
				window.selected_tmp_mem.length = 0;
				$("section#tmp-mem-container li#cat-main a").removeClass("selected");
				$(this).addClass("selected");				
		
				var cookieData = {tmp_mem_main:"tmp_mem_main", tmp_mem_sub:"tmp_mem_sub"};
				if(make_cookie(cookieData, "check")){
					make_cookie(cookieData, "remove");
				}
				
				$("section#tmp-mem-container li#cat-sub ul").css("display", "none");
				$("section#tmp-mem-container li#cat-sub ul:nth-child("+$(this).attr("id")+")").css("display", "block");
				$("section#tmp-mem-container li#cat-sub ul:nth-child("+$(this).attr("id")+") li a").removeClass("selected");
				$("section#tmp-mem-container li#cat-sub ul:nth-child("+$(this).attr("id")+") li a:first").addClass("selected");
				var cat_sub = $("section#tmp-mem-container li#cat-sub ul:nth-child("+$(this).attr("id")+") li a.selected").attr("id");
				
				var cookieData = {tmp_mem_main:$(this).attr("id"), tmp_mem_sub:cat_sub};
				make_cookie(cookieData, "set");
				
				$("section#tmp-mem-container li#cat-content ul.each-yr").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+")").css("display", "block");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths:first").css("display", "block");
				
				var num_yr = 0;
				var num_mnth = 0;
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths ul.each-mnth").each(function(){
					num_yr += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths:first").each(function(){
					num_mnth += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul:nth-child("+$(this).attr("id")+") ul.all-mnths li#mem-tmp-info strong").text(num_mnth+" Of "+num_yr+" Members");
					
				return false;
			});
			$("section#tmp-mem-container li#cat-sub a").click(function(){
				$("section#tmp-mem-container li#cat-content li.cont-div:nth-child(1) input").prop("checked", "");
				window.selected_tmp_mem.length = 0;
				$("section#tmp-mem-container li#cat-sub a").removeClass("selected");
				$(this).addClass("selected");		
		
				var cookieData = {tmp_mem_sub:"tmp_mem_sub"};
				if(make_cookie(cookieData, "check")){
					make_cookie(cookieData, "remove");
				}
				
				var cookieData = {tmp_mem_sub:$(this).attr("id")};
				make_cookie(cookieData, "set");
				
				var cat_sub_index = $("section#tmp-mem-container li#cat-main a.selected").attr("id");
				
				$("section#tmp-mem-container li#cat-content ul.each-yr").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+")").css("display", "block");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths:nth-child("+$(this).attr("id")+")").css("display", "block");
				
				var num_yr = 0;
				var num_mnth = 0;
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths ul.each-mnth").each(function(){
					num_yr += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths:nth-child("+$(this).attr("id")+")").each(function(){
					num_mnth += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul:nth-child("+cat_sub_index+") ul.all-mnths li#mem-tmp-info strong").text(num_mnth+" Of "+num_yr+" Members");
				
				return false;
			});
			
			$("section#tmp-mem-container li#cat-content li.cont-div:nth-child(1) input").change(function(){
				if($(this).prop("checked")){
					window.selected_tmp_mem[window.selected_tmp_mem.length] = [$(this).attr("date"), $(this).attr("index")];
				}else{
					for(var i=0; i<window.selected_tmp_mem.length; i++){
						if(window.selected_tmp_mem[i][0] == $(this).attr("date") && window.selected_tmp_mem[i][1] == $(this).attr("index")){
							window.selected_tmp_mem.splice(i, 1);
						}
					}
				}
				//console.log(window.selected_tmp_mem);
				
				$("section#tmp-mem-container li#cat-content a#r-tmp-mem").css("display", "block");
				$("section#tmp-mem-container ul#interactivity").css("display", "block");
				if(window.selected_tmp_mem.length == 0){
					$("section#tmp-mem-container li#cat-content a#r-tmp-mem").css("display", "none");
					$("section#tmp-mem-container ul#interactivity").css("display", "none");
				}
			});
			
			$("section#tmp-mem-container li#cat-content a#r-tmp-mem").click(function(event){
				if(confirm("Are you really sure?")){
					event.preventDefault();
					event.stopImmediatePropagation();
					
					var arr = [3, window.selected_tmp_mem];
					tmp_mem_controls(arr, "tmp_mems");
				}
				
				$("section#tmp-mem-container li#cat-content li.cont-div:nth-child(1) input").prop("checked", "");
				window.selected_tmp_mem.length = 0;
				$(this).css("display", "none");
				
				return false;
			});
			
			if(data[3][0][0] == 1){
				var list_data = "";
				list_data += "<li></li>";
				for(var i=0; i<data[3][1].length; i++){
					var name = data[3][1][i][0];
					name += (data[3][1][i][1] != "") ? " "+data[3][1][i][1] : "";
					name += " "+data[3][1][i][2];
					list_data += "<li>"+(i+1)+". "+name+"</li>";
				}
				//console.log(list_data);
				list_data += "<br style='clear: both;' />";
				$("section#tmp-mem-exist").css("display", "block");
				$("section#tmp-mem-exist ul").html(list_data);
				
				var num_list = $("section#tmp-mem-exist ul li").length-1;
				var caption = "<h3>";
				if(num_list > 1){
					caption += "These names were";
				}else{
					caption += "This name was";
				}
				caption += " found. Is your name in the list?</h3>";
				caption += "<p>Your name may already exist. If Yes, simply do a remove. If No, proceed to add.</p>";
				$("section#tmp-mem-exist ul li:first").html(caption);
			}else{
				tmp_mem_controls([4, [data[3][0][1], data[3][0][2]]], "tmp_mems");
			}
			$("section#tmp-mem-container li.cont-div:nth-child(2) li:nth-child(3) a:nth-child(2)").click(function(){
				var date = $(this).closest("li.cont-div").prev("li.cont-div").find("input");
				if(confirm("Are you sure?..")){
					tmp_mem_controls([5, [date.attr("date"), date.attr("index")]], "tmp_mems");
				}
				
				return false;
			});
			$("section#tmp-mem-exist div a").click(function(event){
				if($(this).index() == 0){
					$("section#tmp-mem-exist").css("display", "none");
				}else{
				//alert(data[3][0][1]);
					event.preventDefault();
					event.stopImmediatePropagation();
					
					tmp_mem_controls([4, [data[3][0][1], data[3][0][2]]], "tmp_mems");
					$("section#tmp-mem-exist").css("display", "none");
				}
				
				return false;
			});
			
			$("section#tmp-mem-container li#cat-content a#save-tmp-mems").click(function(){
				var caption = "Temporary Members";
				var this_content = [caption];
				savePrint_content(this_content, "all_mem_tmp_data");
				
				message_div(1);
				return false;
			});
		}
	}
	
	function errorFn_2(xhr, status, strErr){
		message_div(-1);
		console.log("This error happened: "+strErr);
	}
	
	function processed_data(){
		var sel_data = [];
		for(var i=0; i<window.selected_tmp_mem.length; i++){
			for(var j=0; j<window.processed_data.length; j++){
				if(window.selected_tmp_mem[i][0] == window.processed_data[j][0][0] && window.selected_tmp_mem[i][1] == window.processed_data[j][0][1]){
					sel_data[i] = window.processed_data[j][1];
				}
			}
		}
		//console.log(sel_data);
		
		return sel_data;
	}
}