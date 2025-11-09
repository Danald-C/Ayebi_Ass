// JavaScript Document


var label_id, rank_id, mem_id;

$(document).ready(function(){
	check_prepend();
	
	window.label_id = $("input.grp-label:checked").val();
	window.rank_id = $("section#grps").attr("rankId");
	window.mem_id = $("section#grps").attr("memId");
	var arr = [window.label_id, window.rank_id, window.mem_id];
	manage_rank(arr, "get_grps");
	//console.log($("#assign-rank-func-all input").attr("class"));
	
	$("#all-content #full-name input").blur(function(){
		check_prepend();
		
		var place_holder = "Short for ";
		place_holder += $(this).val()+"..";
		if($(this).val() != ""){
			$("#all-content #short-name input").attr("placeholder", place_holder);
		}
	});
	
	$("#short-name input, #full-name input").keyup(function(){
		if($(this).val() == ""){
			$("#all-content #ranks-btn").attr("type", "button");
		}else{
			$("#caution").css("display", "none");
			$("#all-content #ranks-btn").attr("type", "submit");
		}
	});
	
	
	$("#prepend input").change(function(){
		$("#all-content #ranks-btn").attr("type", "submit");
		if($(this).val() == 0){
			$("#caution").css("display", "none");
		}else{
			if($("#short-name input").val() == ""){
				$("#all-content #ranks-btn").attr("type", "button");
			}
		}
	});
	
	$("#all-content #ranks-btn").click(function(){
		var prepend = $("#prepend input:checked").val();
		var short = $("#short-name input").val();
		var full = $("#full-name input").val();
		if(prepend == 1 && short == "" || full == ""){
			if(full == "" && short == ""){
				var txt = "Sorry! Two name fields were left empty.";
			}else if(full == ""){
				var txt = "Sorry! You can't add an empty Office name.";
			}else if(short == ""){
				var txt = "With the Prepend checked on Yes, the Short field cannot be left empty.";
			}
			caution(txt);
		}else{
			$("#caution").css("display", "none");
			$(this).closest("form").submit();
		}
	});
	
	
	
	
	if($("#assign-rank-func-all input").prop("checked")){
		$("#assign-rank-func-grps").css("display", "none");
	}
	$("#assign-rank-func-all input").change(function(){
		$("#assign-rank-func-grps").css("display", "block");
		var state = false;
		var proceed = true;
		var action = false;
		if($(this).prop("checked")){
			$("#assign-rank-func-grps").css("display", "none");
			if($(this).attr("class") == "rank-taken"){
				action = true;
				
				if(!confirm("Are you sure? This rank has already been assigned to another member!")){
					message_div(0);
					$(this).prop("checked", "");
					$("#assign-rank-func-grps").css("display", "block");
					proceed = false;
				}
			}
			state = true;
		}
		
		var arr = [state, 0, window.rank_id, window.mem_id, action];
		if(proceed){
			manage_rank(arr, "assign_rank");
		}
	});
	
	$("input.grp-label").change(function(){
		//console.log("Wee where we are.. "+rank_id);
		window.label_id = $(this).val();
		var arr = [window.label_id, rank_id, mem_id];
		manage_rank(arr, "get_grps");
	});
});


// From the Menu Page
function check_prepend(){
	var prepend = $("#prepend input:checked").val();
	var short = $("#short-name input").val();
	var full = $("#full-name input").val();
	if(prepend == 1 && short == "" || full == ""){
		$("#all-content #ranks-btn").attr("type", "button");
	}
}

function caution(txt){
	var txt = "<strong>Caution!</strong> "+txt;
	$("#caution").html(txt).css("display", "block");
}

function assign_methods(){
	$("section#grps input:checkbox").change(function(){
		var state = false;
		var proceed = true;
		var action = false;
		if($(this).prop("checked")){
			if($(this).attr("class") == "rank-taken"){
				//console.log("Ok, this one's already taken..");
				action = true;
				
				if(!confirm("Are you sure? This rank has already been assigned to another member!")){
					message_div(0);
					$(this).prop("checked", "");
					//action = false;
					proceed = false;
				}
			}
			state = true;
		}
		var arr = [state, $(this).val(), window.rank_id, window.mem_id, action];
		if(proceed){
			manage_rank(arr, "assign_rank");
		}
	});
}


function manage_rank(arr, mode){
	message_div(0);
	
	var dataObj = {arr: arr, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_18.php",
		type: "POST",
		data: dataObj,
		dataType : "json",
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(result) {
		message_div(-1);
		//console.log(result.data);
		
		if(result.state == "from_disp"){
			
			var structure = "<ul>";
			$.each(result.data[0], function(i, val){
				structure += "<li style='float: left; margin-right: 40px;'>";
				structure += "<label class='checkboxLarge' style='margin-bottom: 40px;'>";
				structure += "<input type='checkbox' class='";
				if(result.data[2].length >= 1){
					if(val_exist(val.id, result.data[2])){
						structure += "rank-taken";
					}
				}
				structure += "' value="+val.id;
				if(result.data[1].length >= 1){
					if(val_exist(val.id, result.data[1])){
						structure += " checked";
					}
				}
				structure += " />";
				structure += "&nbsp;&nbsp;";
				structure += val.name;
				structure += "<span class='pos_norm'></span>";
				structure += "</label>";
				structure += "</li>";
			});
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			$("section#grps").html(structure);
		}
		
		assign_methods();
	}
		
	function errorFn(xhr, status, strErr) {
		message_div(-1);
		console.log("Look what happened! "+strErr);
	}
}