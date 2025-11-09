// JavaScript Document


var box_num = 0;
var values = [];
var recycle_binPages = [];

$(document).ready(function(){
	//$("ul#groups-controls").click(function(){ alert("What's wrong.."); });
	$("#grp-txt-box input[type=number]").keypress(function(key){
		if(key.charCode > 47 && key.charCode < 58){
			$("#grp-txt-box a").css("display", "inline-block");
		}
	}).keyup(function(){
		if($(this).val() == ""){
			resetOn_tabSwitch();
		}
	});
	
	
	if(window.recycle_binPages.length != 0){
		$('a#remove-grp').css("display", "inline-block");
	}else{
		$('a#remove-grp').css("display", "none");
	}
	$("#grp-txt-box a").click(function(){
		message_div(1);
		$("#new-grp-btn, #add-grp-btn").css("display", "block");
		var num_of_grps = $("#grp-txt-box input[type=number]");
		
		$('#generate-forms input').each(function(i){
			if($(this).val() != ""){
				window.values[i+1] = $(this).val();
			}
		});
		
		if($(this).attr("id") == "add"){ // Add
			window.box_num += Number(num_of_grps.val());
		}
		if($(this).attr("id") == "rem"){ // Remove
			var num = Number(num_of_grps.val());
			if(num > window.box_num){
				window.box_num = 0;
				$("#new-grp-btn, #add-grp-btn").css("display", "none");
			}else{
				window.box_num -= Number(num);
			}
		}
		
		$("#grp-txt-box input[type=hidden]").val(window.box_num);
		if(num_of_grps.val() != ""){
			$('#generate-forms').empty();
			var val_exist = (window.values.length != 0) ? true : false;
			
			var structure = "<ul id=\"wrap-list\" style='width: auto;'>";
			for(var i=1; i<=window.box_num; i++){
				var this_val = (window.values[i] !== undefined) ? window.values[i] : "";
				structure += "<li style='float: left; width: 320px; margin: 0 15px 15px 0;'>";
				var grp_name = "<input type=\"text\" name=\"grp_"+i+"\" value=\"";
				if(val_exist){
					grp_name += this_val;
				}
				grp_name += "\" title=\"Group Name eg. Youth, Group 1 etc..\" placeholder=\"Name this Group...\" class=\"txt-fieldsShort\" oninput=\"this.className = 'txt-fieldsShort'\" />";
				structure += grp_name;
				structure += "</li>";
			}
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			$('#generate-forms').html(structure);
			$('#generate-forms li:nth-child(2n)').css( {marginRight: 0} );
			if($('#generate-forms li').length == 0){
				$("#new-grp-btn, #add-grp-btn").css("display", "none");
			}
			
			// Prevent submission on Key-Enter
			$('#groups-body-2 #generate-forms input, #new-group #generate-forms input').keypress(function(event){
				if(event.which == '13'){
					event.preventDefault();
				}
			});
			
			num_of_grps.val("");
			$("#grp-txt-box a").css("display", "none");
		}else{
			$("#grp-txt-box a").css("display", "none");
		}
		
		return false;
	});
	
	if($("input.grp-label:checked").val() != undefined){
		// A hidden text-input is holding the selected label's id.
		get_table($("input.grp-label:checked").val(), "list_grps");
	}
	$("input.grp-label").change(function(){
		$("article#groups-body-1").css("display", "block");
		$("article#groups-body-2").css("display", "none");
		$("li.link-tabs a").removeClass("sel-tab");
		$("li.link-tabs:first a").addClass("sel-tab");
		resetOn_tabSwitch();
		
		get_table($(this).val(), "list_grps");
	});
	
	// This time we click on li instead of a
	$("article ul#groups-controls li.link-tabs a").click(function(){
		message_div(2);
		window.box_num = 0;
		if($(this).attr("alt") == "available"){
			$('div#list-groups').empty();
			$("#all-content section").css("height", "0px");
			resetOn_tabSwitch();
			
			$("article#groups-body-1").css("display", "block");
			$("article#groups-body-2").css("display", "none");
			get_table($("input.grp-label:checked").val(), "list_grps");
		}
		if($(this).attr("alt") == "add-more"){
			$("article#groups-body-1").css("display", "none");
			$("article#groups-body-2").css("display", "block");
		}
		return false;
	});
	
	
	// Remove Group
	$('a#remove-grp').click(function(){
		if(confirm("Are you sure? This will permanently remove without a trace!")){
			message_div(0);
			var arr = [$("input.grp-label:checked").val(), window.recycle_binPages];
			get_table(arr, "rem_grp");
			
			window.recycle_binPages.length = 0;
			$('a#remove-grp').css("display", "none");
		}else{
			$('div#list-groups li input[type=checkbox]').prop("checked", "");
			window.recycle_binPages.length = 0;
			$('a#remove-grp').css("display", "none");
		}
		return false;
	});
	
	// Remove Label
	$("ul.bottom-controls input#remove-label").click(function(evt){
		message_div(1);
		// This will serve as aubmit btn.
		// The type on the original equal to button
		var remove_req = "<input type='hidden' id='rem-lab' name='rem-lab' />";
		$("form#old-group").append(remove_req);
		
		var mess =  "By Removing this Label, every other associated information will also be lost permanently. Are you sure??";
		prompt_box(mess, "", "form#old-group", true);
	});
});

function get_table(id, mode){
	message_div(0);
	var postData = {id: id, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_17.php",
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
		//console.log(result.data);
		
		$("input#label-name").attr("placeholder", result.data[0].name);
		
		var strict_mode = $("input#strict-mode");
		if(result.data[0].strict_mode == 1){
			strict_mode.prop('checked', true);
		}else{
			strict_mode.prop('checked', false);
		}
		
		var lab_sel = $("select#label-status");
		if(result.data[0].status == 1){
			lab_sel.children("option:nth-child(1)").prop('selected', true);
		}else{
			lab_sel.children("option:nth-child(2)").prop('selected', true);
		}
		
		var structure = "<ul>";
		$.each(result.data[1], function(key, val){
			structure += "<li style='display: inline-block; margin: 0 15px 15px 0; padding: 0 5px; border: 1px solid #ccc;'>";
			structure += "<div style='display: inline-block; float: left; height: 50px; margin-right: 15px;'>";
			structure += "<label class='checkboxLarge'>";
			structure += "<input type='checkbox' value='"+val.id+"' />";
			structure += "<span class='pos_norm'></span>";
			structure += "</label>";
			structure += "</div>";
			
			structure += "<div style='position: relative; display: inline-block; margin: 3px 0;'>";
			structure += "<input type='text' name=\"grp_"+Number(key+1)+"\" class='txt-fieldsShort' placeholder='";
			structure += val.name;
			structure += "' alt='Name This Table...' />";
			structure += "<input type='hidden' name='id_"+Number(key+1)+"' value='"+val.id+"' />";
			structure += "</div>";
			
			structure += "<div style='display: inline-block; height: 50px;'>";
			structure += "<select name=\"status_"+Number(key+1)+"\">";
			structure += "<option value=1 ";
			if(val.status == 1){
				structure += "selected";
			}
			structure += ">On</option>";
			structure += "<option value=0 ";
			if(val.status == 0){
				structure += "selected";
			}
			structure += ">Off</option>";
			structure += "</select>";
			structure += "</div>";
			structure += "</li>";
		});
		structure += "<br style=\"clear: both;\" />";
		structure += "</ul>";
		//$("li#list-number strong").text(result.data[0].num_groups);
		$('div#list-groups').empty().html(structure).css("display", "block");
		$("li#list-number strong").text($('div#list-groups li').length);
		$('div#list-groups li:nth-child(2n+2)').css("margin-right", "0");
		$("input#num-of-grp").val($('div#list-groups li, div#generate-forms li').length);
		
		$('#all-content section').stop().animate( {'height': $("div#list-groups").height()+"px"}, "slow" );
		
		
		//	&&&	VISIBILITY OF THE BOTTOM CONTROLS	&&	//
		var btn = $("ul.bottom-controls li:nth-child(2) input[type=submit]");
		var cancel = $("ul.bottom-controls li:nth-child(2) span.cancel");
		
		
		$('div#list-groups li input[type=checkbox]').change(function(){
			var grp_num = $('div#list-groups li').length;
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
			
			var txt = "<strong>Caution!</strong> You have selected all the groups. This requires the label to be removed. Kindly click on the button to remove the label.";
			if(grp_num == window.recycle_binPages.length || window.recycle_binPages.length == 0){
				$('a#remove-grp').css("display", "none");
				if(grp_num == window.recycle_binPages.length){
					$("div#caution").html(txt).css("display", "block");
				}else{
					$("div#caution").html(txt).css("display", "none");
				}
				
			}else{
				$('a#remove-grp').css("display", "inline-block");
				if(grp_num != window.recycle_binPages.length){
					$("div#caution").text(txt).css("display", "none");
				}
			}
		});
		
		$('div#list-groups li input[type=text]').focus(function(){
			if($(this).val() != ""){
				btn.css("display", "inline-block");
				cancel.css("display", "inline");
			}else{
				btn.css("display", "none");
				cancel.css("display", "none");
			}
		}).blur(function(){
			if($(this).val() != ""){
				btn.css("display", "inline-block");
				cancel.css("display", "inline");
			}else{
				btn.css("display", "none");
				cancel.css("display", "none");
			}
		});
	
		$('div#list-groups li input[type=text], ul.bottom-controls input[type=text]').keypress(function(){
			btn.css("display", "inline-block");
			cancel.css("display", "inline");
		//console.log($("input#label-id").val());
		});
		$('div#list-groups li select, ul.bottom-controls input[type=checkbox], ul.bottom-controls select').change(function(){
			btn.css("display", "inline-block");
			cancel.css("display", "inline");
		//console.log($("input#label-id").val());
		});
		
		$("ul.bottom-controls li:nth-child(2) span.cancel").click(function(){
			message_div(1);
			$(this).css("display", "none");
			btn.css("display", "none");
		});
	}
	
	function errorFn(xhr, status, strErr){
		message_div(-1);
		console.log("This error happened: "+strErr);
	}
}

function resetOn_tabSwitch(){
	$("#grp-txt-box a").css("display", "none");
	$("#new-grp-btn, #add-grp-btn").css("display", "none");
	$('#generate-forms').empty();
	$("div#caution").css("display", "none");
	window.box_num = 0;
	window.values.length = 0;
	window.recycle_binPages.length = 0;
}