// JavaScript Document


$(function(){
	$(".register-mode").change(function(){
		$("div#register-by").removeAttr("class");
		$("div#register-by").attr("class", $(this).val());
		$('#show-list').html("");
		// $(this).prop("checked")
	});
	$("div#register-by a").click(function(){
		$(this).closest("div").siblings("#ministries, #groups, #cells").css("display", "none");
		var by_type = $(this).attr("class");
		if(by_type == "ministries"){
			$("#"+by_type).css("display", "block");
		}
		if(by_type == "groups"){
			$("#"+by_type).css("display", "block");
		}
		if(by_type == "cells"){
			$("#"+by_type).css("display", "block");
		}
		$('#show-list').html("");
		return false;
	});
	
	$("#min_children, #min_youth, #min_women, #min_men, #min_evangelism, #group_1, #group_2, #group_3, #group_4").click(function(){
		//console.log("We can receive..");
		
		// These are also applying anywhere-else having an id that reflects here
		// allmembers.js
		$("#min_children, #min_youth, #min_women, #min_men, #min_evangelism, #group_1, #group_2, #group_3, #group_4").removeClass("tab-selected");
		$(this).addClass("tab-selected");
		var tbl_name = $(this).attr("id");
		var mode = $("div#register-by").attr("class");
		$('#show-list').html("");
		
		get_list(tbl_name, mode);
		return false;
	});
	$(".general").click(function(){
		//console.log("We can receive..");
		var tbl_name = $(this).attr("class");
		var mode = $("div#register-by").attr("class");
		
		get_list(tbl_name, mode);
		return false;
	});
});



function get_list(tbl_name, mode){
	var postData = {tbl_name: tbl_name};
	//console.log(tbl_name);
	var path = "../core/ajax/";
	var url = (mode == "view") ? path+"async_request_7.php" : path+"async_request_6.php";
	
	// url: "../core/ajax/async_request_6.php"
	$.ajax({
		url: url,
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
		$('#show-list').html(result.result);
		$(".pop-upReg").click(function(){
			$(this).siblings("div.modal").css("display", "block");
		});
		$(".close").click(function(){
			//alert("Ok");
			$(this).closest(".modal").css("display", "none");
		});
		//console.log(result.result);
	}
		
	function errorFn_1(xhr, status, strErr) {
		console.log("There was an error!");
	}
}