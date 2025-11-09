// JavaScript Document


var all_lnamesVal;
$(function(){
	// When an id was sent
	var this_member = $('#on_member').val();
	// When we type
	var get_lname = $('#get_lnameSugg').val();
	
	var suggested = true;
	if(get_lname){
		getAll_lname(get_lname, this_member, suggested);
	}
	
	
	//	%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%
	$('#general_Lname_search').keyup(function(){
		//window.all_lnamesVal = $(this).val();
		var suggested = false;
		if($(this).val() !== ""){
		//console.log($(this).val());
			getAll_lname($(this).val(), this_member, suggested);
		}else{
			$('#general_Lname').html("");
		}
	}).focus(function(){
		var suggested = false;
		if($(this).val() !== ""){
			getAll_lname($(this).val(), this_member, suggested);
		}
		//console.log($(this).val());
	});
	
	if($("#relation").prop("checked")){
		getOnly_related($("#relation").val());
	}
	$("#relation").change(function(){
		var mem_id = $(this).val();
		//alert(mem_id);
		if($(this).prop("checked")){
			getOnly_related(mem_id);
		}else{
			$('#suggested_Lname').html("");
		}
	});
});




//	***	THIS FUNCTION IS CALLED IN async_request_8	***	//
function change_relation(checkedState, member, on_id){
	// checkedState, the checked state
	// member, the master or received id
	// on_id, all ids that were generated due to master id
	
	var checked;
	if(checkedState){
		checked = true;
		//console.log("checked: "+checkedState+"On id: "+on_id +' Member: '+ member);
	}else{
		checked = false;
	}
	//console.log(checked);
	//if(on_id !== "" && member !== ""){
	
		$.post('../core/ajax/async_request_4.php', { member: member, on_id: on_id, checked: checked }, function(data, status){
		}).done(function(data){
			//location.reload();
			window.onload = function(){
				if(!window.location.hash){
					window.location = window.location + '#'+value;
					window.location.reload();
				}
			}
			//console.log(data.message);
		}, "json");
	//}
	/*if(value !== "" && on_id !== "" && member !== ""){
		console.log(value +' '+ on_id +' '+ member +' '+ insert);
	
		$.post('../core/ajax/async_request_4.php', { value: value, on_id: on_id, member: member, insert: insert }, function(data, status){
		}).done(function(data){
			//location.reload();
			window.onload = function(){
				if(!window.location.hash){
					window.location = window.location + '#'+value;
					window.location.reload();
				}
			}
			console.log(data.message);
		}, "json");
	}*/
}



function getAll_lname(keywords, this_member, suggested){
	//console.log(keywords+", "+this_member+", "+suggested);
	var postData = {get_lname: keywords, this_member: this_member};
	$.ajax({
		url: "../core/ajax/async_request_3.php",
		type: "POST",
		data: postData,
		dataType : "json",
		success: successFn_1,
		error: errorFn_1,
					   
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			console.log("The request is complete!");
		}
	});
	
	function successFn_1(result) {
		if(suggested){
			$('#suggested_Lname').html(result.result);
		}else{
			$('#general_Lname').html(result.result);
		}
		//console.log(result);
	}
		
	function errorFn_1(xhr, status, strErr) {
		console.log("There was an error!");
	}
}

function getOnly_related(this_member){
	var postData = {existing_relation: this_member};
	$.ajax({
		url: "../core/ajax/async_request_8.php",
		type: "POST",
		data: postData,
		dataType : "json",
		success: successFn_2,
		error: errorFn_2,
					   
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			console.log("The request is complete!");
		}
	});
	
	function successFn_2(result) {
		$('#suggested_Lname').html(result.existing);
		//console.log(result.result);
	}
		
	function errorFn_2(xhr, status, strErr) {
		//console.log(status.error);
		//console.log("There was an error!");
	}
}