// JavaScript Document


$(function(){
	if($('div#large_image').hasClass('large_image')){
		var imgWidth = $('div.large_image img#select_smallImg').width();
		$('div.large_image').css("width", imgWidth);
		//console.log("Ok, cropping can proceed...");
	}else{
		//console.log("Ok, not yet...");
	}
});


/*$(function(){
	var parent_width = $('#large_image').width();
	var parent_height = $('#large_image').height();
	//console.log(parent_height);
	function center_cropGuide(){

		child_width = $('#large_image span').width();
		child_height = $('#large_image span').height();

		$('#large_image span').css('top', (parent_height / 2) - (child_height / 2)).css('left', (parent_width / 2) - (child_width / 2));
	}

	center_cropGuide();
});*/