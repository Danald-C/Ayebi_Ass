// JavaScript Document


//var this_url;

/*function newUser(){
	if(window.this_url !== "" || window.this_url !== undefined){
		//console.log(window.this_url);
		return window.this_url;
	}
}

$(function(){
	
	$('#search-firstname, #search-othernames, #search-lastname').keyup(function(){
		var name = $(this).val();
		newUser();
		
		var search_by;
		if($(this).attr("id") == "search-firstname"){
			search_by = "firstname";
		}
		if($(this).attr("id") == "search-othernames"){
			search_by = "othernames";
		}
		if($(this).attr("id") == "search-lastname"){
			search_by = "lastname";
		}
		if(name !== ""){
			getAll_members(name, search_by, all_names=false, newUser);
			//console.log("Firstname coming through!");
		}
	}).focus(function(){
		var name = $(this).val();
		newUser();
		
		var search_by;
		if($(this).attr("id") == "search-firstname"){
			search_by = "firstname";
		}
		if($(this).attr("id") == "search-othernames"){
			search_by = "othernames";
		}
		if($(this).attr("id") == "search-lastname"){
			search_by = "lastname";
		}
		if(name !== ""){
			getAll_members(name, search_by, all_names=false, newUser);
			//console.log("Firstname coming through!");
		}
	});
	
	
	$("#new-user, #getAll_members").change(function(){
		var all_names;
		if($(this).prop("checked")){
			$(this).closest('div').find('div').hide();
			if($(this).attr("id") == "new-user"){
				$("#getAll_members").removeAttr("checked");
			}
			if($(this).attr("id") == "getAll_members"){
				$("#new-user").removeAttr("checked");
			}
			window.this_url = $(this).val();
			
			getAll_members(keywords="", search_by="", all_names=true, newUser);
		}else{
			$(this).closest('div').find('div').show();
			$('#get_thisMember').empty();
		}
	});
});*/



/*function getAll_members(keywords, search_by, all_names, this_url){
	//var postData = {get_names: keywords, search_by: search_by};
	var postData;
	if(all_names){
		postData = {all_names: all_names, this_url: this_url};
		//console.log(all_names);
	}else{
		postData = {get_names: keywords, search_by: search_by, this_url: this_url};
		//console.log("Work some more!");
	}
	$.ajax({
		// Has been sent to recycle bin to be removed
		url: "../core/ajax/async_request_5.php",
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
		$('#get_thisMember').html(result.result);
		console.log(result.result);
	}
		
	function errorFn_1(xhr, status, strErr) {
		console.log("There was an error!");
	}
}*/