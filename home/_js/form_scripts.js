// JavaScript Document


$(function(){
	$("div.tab").each(function(index){
		$("div#form-steps").append("<span class='step'></span>");
	});	   
	// Validate the email.
	function validate_email(email_val) {
		var postData = {"valid_email": email_val};
		$.ajax({
			url: "../core/ajax/async_request_2.php",
			type: "POST",
			data: postData,
			dataType : "json",
			success: successFn_1,
			error: errorFn_1,
						   
			// code to run regardless of success or failure
			complete: function( xhr, status ) {
				//console.log("The request is complete!");
			}
		});
	}
	
	// Get the current onclick attr status.
	var btn_onclick = $("#nextBtn").attr("onClick");
	
	// When the $.ajax request was successful.
	function successFn_1(result) {
		//console.log(result);
		// If the prop in result was true.
		if(result.resp == true){
			// Show green color & restore the btn's onclick attr.
			$('#validate_email').css(  {color: "green", border: "1px solid green"} );
			$('#email_feedback').text('');
			$("#nextBtn").attr("onClick", btn_onclick);
		}else{
		// Else show the red color & disallow progress by
			$('#email_feedback').text('Enter a valid email adress...');
			$('#validate_email').css(  {color: "red", border: "1px solid red"} );
			// taking off the btn's onclick attr.
			$("#nextBtn").attr("onClick", "");
		}
	}
	// Just be there in-case there was an error.
	function errorFn_1(xhr, status, strErr) {
		//console.log("There was an error!");
	}

	// When the text-box is clicked for the first time.
	$('#validate_email').focus(function(){
		// & the is empty
		if($(this).val() === ''){
			$('#email_feedback').text('Enter a valid email adress...');
		// else, send it's value to the function.
		}else{
			validate_email($(this).val());
		}
	// When the text-box is disselected or outside is clicked.
	}).blur(function(){
		//$('#email_feedback').text('');
	// Every time a key has been pressed on the text-box
	}).keyup(function(){
		// if the value was empty
		if($(this).val() === ''){ // If something was typed, but was deleted
			// set the color & border to be normal
			$(this).css(  {color: "#aaa", border: "1px solid #aaa"} );
			$('#email_feedback').text('');
			// & restore the btn's onclick attr
			$("#nextBtn").attr("onClick", btn_onclick);
		}else{
			// but, still pass the text-box value to the function.
			validate_email($(this).val());
		}
	});
	// Everytime the btn is clicked
	$("#nextBtn").click(function(){
		// re-perform the validation
		if($('#validate_email').val() !== ""){
			validate_email($('#validate_email').val());
		}
		//console.log(window.gender);
	});
	// Everytime the back btn is clicked,
	$("#prevBtn").click(function(){
		// restore the next btn's onclick attr on clicking the prev btn
		// or the next btn might not work from previous
		$("#nextBtn").attr("onClick", btn_onclick);
	});
	
	
	$("#groups-checkbox input").change(function(){
		var this_val = $(this).val();
		var sib_vals = $(this).closest("label").siblings("label").find("input");
		if($(this).prop("checked")){
			if(sib_vals.val() != this_val){
				sib_vals.removeAttr("checked");
				//console.log(this_val);
			}
		}
		//console.log(this_val);
	});
	
	
	// USED FOR OLD SYSTEM
	// The Member Title.
	/*var get_gender = $('input[type=radio].gender:checked').val();
	process_memberTitle(get_gender);
	
	$('input[type=radio].gender').change(function(){
		process_memberTitle($(this).val());
	});
	*/
	
	$("input[type=date]").change(function(){
		var date = new Date($(this).val());
		var now = new Date();
		var newDate = now.getFullYear() - date.getFullYear();
		if($(this).val() == ""){
			$(this).siblings("span.dob").css("display", "none");
			$(this).siblings("span.dobapt").css("display", "none");
		}else{
			var number = (newDate == 1 ? "a" : newDate);
			var suffix = (newDate == 1 ? "year" : "years");
			$(this).siblings("span.dob").css("display", "inline-block");
			$(this).siblings("span.dob").html("&amp; I'm <strong>"+number+"</strong> "+suffix+" old.");
			
			if(newDate !== 0){
				$(this).siblings("span.dobapt").css("display", "inline-block");
			}
			$(this).siblings("span.dobapt").html("<strong>"+number+"</strong> "+suffix+" ago.");
		}
		//console.log(now.getFullYear() - date.getFullYear());
	});
	
	$('.optional').each(function(){
		var checkbox = $('div#custom_checkbox').html();
		var box = $(this).find('input[type=text], input[type=email], input[type=tel]');
		var box_placeH = box.attr('placeholder');
		var default_txt = box.attr('alt');
		if(box_placeH == ""){
			box.attr('placeholder', default_txt);
		}
		
		$(this).hover(
			function(){
				var check_exist = $(this).find('div.group_checkbox').length;
				// Only show when there's info
				if(box_placeH == ""){
				}else{
					// Check if a checkbox is already existing.
					if($(this).find('input:checked').val()){
						// Do nothing
					}else{
						$(this).prepend(checkbox);
					}
					window.box_value = box_placeH;
				}
				
				$(this).find('input[id=change]').change(function(){
					var wrapper = $(this).closest('.optional');
					var this_field = wrapper.find('input[type=text], input[type=email], input[type=tel]');
					var sibling_checkbox = wrapper.find('label.checkbox_container:first');
					
					// $(this).is(":checked");
					// Do this when checked
					if($(this).prop("checked")){
						this_field.val(box_placeH).focus();
						sibling_checkbox.css('display', 'none');
					// Do this when unchecked
					}else{
						this_field.val('');
						sibling_checkbox.css('display', 'block');
					}
				});
				
				
				$(this).find('input[id=delete]').change(function(){
					var wrapper = $(this).closest('.optional');
					var txt_box = wrapper.find('input[type=text], input[type=email], input[type=tel]');
					var sibling_checkbox = wrapper.find('label.checkbox_container:nth-child(2)');
					
					var mem_id = $(this).closest("div#myModal-1").attr("memid");
					var field_name = $(this).closest(".optional").find(".opt-flds");
					
					// Do this when checked
					if($(this).prop("checked")){
						var name_and_val = [field_name.attr("name"), field_name.val()];
						//console.log(field_name.val());
						// There can be multiples of name_and_val array
						// appended to each eg. [name_and_val1, name_and_val2]
						var arr = [mem_id, [name_and_val]];
						mems_controls(arr, "update_mem");
						
						sibling_checkbox.css('display', 'none');
						txt_box.attr('placeholder', default_txt);
						//txt_box.attr('placeholder', window.box_value);
						wrapper.find('input[type=hidden]').val('1');
					// Do this when unchecked
					}else{
						var name_and_val = [field_name.attr("name"), box_placeH];
						var arr = [mem_id, [name_and_val]];
						mems_controls(arr, "update_mem");
						
						sibling_checkbox.css('display', 'block');
						txt_box.attr('placeholder', window.box_value);
						wrapper.find('input[type=hidden]').val('0');
					}
				});
			},
			function(){
				// Don't remove if the user clicked a checkbox
				if($(this).find('input:checked').val()){
					// Do nothing
				}else{
					$(this).find('div.group_checkbox').remove();
				}
			}
		);
	});
});

function mems_controls(action, mode){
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
		message_div(1);
	}
	
	function errorFn_2(xhr, status, strErr){
		console.log("This error happened: "+strErr);
	}
}

/*function process_memberTitle(gender){
	
	var title_box = $("input[type=radio].title").closest('p');
	var first_T = title_box.find('label:nth-child(2)');
	var second_T = title_box.find('label:nth-child(3)');
	var third_T = title_box.find('label:nth-child(4)');
	
	first_T.find("span").text("Elder");
	//first_T.find("input[type=radio]").attr("checked", "checked");
	third_T.find("span").text("Member");
	
	// Male gender
	if(gender == "M"){
		first_T.css("display", "inline-block");
		
		// In update existing mode
		if(title_box.attr("alt") != ""){
			second_T.find("input").attr("value", "Deacon");
			second_T.find("span").text("Deacon");
			
			// Perform this only when existing value is the same as input value
			if(title_box.attr("alt") == "Deacon"){
				second_T.find("input").prop("checked", "checked");
			}
			
		// In add new mode
		}else{
			// Check the first radio
			first_T.find("input").prop("checked", "checked");
			
			second_T.find("input").attr("value", "Deacon");
			second_T.find("span").text("Deacon");
			//console.log(second_T.find("input").val());
		}
		
	// Female gender
	}else{
		first_T.css("display", "none");
		
		// In update existing mode
		if(title_box.attr("alt") != ""){
			second_T.find("input").attr("value", "Deaconess");
			second_T.find("span").text("Deaconess");
			
			// Perform this only when existing value is the same as input value
			if(title_box.attr("alt") == "Deaconess"){
				second_T.find("input").prop("checked", "checked");
			}
			
		// In add new mode
		}else{
			// Check the first radio
			second_T.find("input").prop("checked", "checked");
			
			second_T.find("input").attr("value", "Deaconess");
			second_T.find("span").text("Deaconess");
		}
	}
	
	title_box.find("label").removeClass("selected-label");
	title_box.find("input:checked").closest('label').addClass("selected-label");
	
	//first_T.find("span").text(gender.val());
	//console.log(gender.val());
}*/




// WHEN ADDING A NEW MEMBER. THE SUGGESTED LASTNAME
$(function(){
		   
	function relatives(last_name) {
		var postData = {"lastName": last_name};
		$.ajax({
			url: "../core/ajax/async_request_1.php",
			type: "POST",
			data: postData,
			dataType : "json",
			success: successFn_2,
			error: errorFn_2,
						   
			// code to run regardless of success or failure
			complete: function( xhr, status ) {
				//console.log("The request is complete!");
			}
		});
	}
	function successFn_2(result) {
		var structure = "Do you know any of these? <em>This list is showing because of your <strong>Lastname</strong>.</em>";
		structure += "<label class='checkboxLarge'>";
		structure += "<input type='checkbox' name='suggested_lname' value='"+result.lastname+"' />";
		structure += "<span class='pos_norm'></span>";
		structure += "</label>";
		structure += "<span>Yes <em>(Check or Uncheck here!)</em></span>";
		structure += result.names;
		if(result.nonefound !== true){
			$('#relativesBy_lname').siblings("span").html(structure).css("display", "block");
		}else{
			$('#relativesBy_lname').siblings("span").html(structure).css("display", "none");
		}
		//console.log(result.lastname);
	}
	function errorFn_2(xhr, status, strErr) {
		//console.log("There was an error!");
		//console.log("Lastname failing!");
	}
	$('#relativesBy_lname').blur(function(){
		if($(this).val() == ""){
			$(this).siblings("span").css("display", "none");
			$(this).siblings("span").html("");
		}
	}).keyup(function(){
		if($(this).val() !== ""){
			relatives($(this).val());
		}else{
			$(this).siblings("span").css("display", "none");
		}
		//console.log($(this).val());
	});
});