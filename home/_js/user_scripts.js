// JavaScript Document


$(function(){
	$("form#user-form .nextBtn").attr("type", "button");
	
	/* $("#user-signup span#password-view").click(function(){
		var pass = $("#user-form input#user-pass");
		//console.log(pass);
		if(pass.val() !== ""){
			$(this).toggleClass("selected");
			if(pass.attr("type") == "password"){
				pass.attr("type", "text");
			}else{
				pass.attr("type", "password");
			}
			pass.focus();
		}
	}); */
	
	$("form#user-form .nextBtn").click(function(){
		var uname = $("form#user-form input[type=text]").val();
		var pword = $("form#user-form input[type=password]").val();
		
		if(uname == "" || pword == ""){
			$("form#user-form .nextBtn").attr("type", "button");
			$(this).siblings('span#user-caution').text("No field must be left empty.");
		}else{
			$(this).siblings('span').text("");
			$(this).closest('form').submit();
		}
	});
	$("#user-form input[type=text], #user-form input[type=password]").keyup(function(event){
		var uname = $("#user-form input[type=text]").val();
		var pword = $("#user-form input[type=password]").val();

		if(uname != "" && pword != ""){
			$("form#user-form .nextBtn").attr("type", "submit");
		}
		if(event.keyCode == 13){
			if(uname == "" || pword == ""){
				$("form#user-form .nextBtn").attr("type", "button");
				$("#user-form span#user-caution").text("No field must be left empty.");
			}
		}
	});
});