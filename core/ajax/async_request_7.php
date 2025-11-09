<?php require_once("../all_includes.php"); ?>
<?php
	$tbl_name = @$_POST['tbl_name'];
	if($tbl_name == "general"){
		echo get_generalList();
	}else{
		echo get_list($tbl_name);
		//$json = json_encode(array("result"=>$tbl_name));
		//echo $json;
	}

	function get_list($tbl_name){
		global $new_register;
		global $misceObjs;
		
		$sql = " select * from register where type='".$tbl_name."' ";
		$query = $database->all_Queries($sql);
		
		$space = "&nbsp;&nbsp;&nbsp;";
		$message = "You're about to remove this permanently. Are you sure?";
		$ul = "<ul class=\"suggested_lnames\">";
		while($records = $database->get_associativeResults($query)){
			//$ul .= "<li>{$records['type']}</li>";
			$ul .= "<li style=\"\">";
			$ul .= "<div class=\"pop-upReg\" style=\"float: left; width: 60%; padding: 10px;\">";
			$ul .= $records['date'];
			
			$ul .= "<span style=\"float: right;\"><em>Attendance:</em>{$space}<strong>{$records['attendance']}</strong></span>";
			$ul .= "</div>";
			$thisURL = $misceObjs->basic_url("register.php?remove_reg={$records['id']}", $custom_path=false);
			$ul .= "<a href=\"#\" onClick=\"prompt_box('$message', '$thisURL')\" style=\"display: inline-block; float: right;\">Remove</a>";
			
			//$thisName = $new_register->compose_name($records['id'], $records['date'], $records['type']);
			$thisName = $misceObjs->compose_name($records['id'], $records['date'], $records['type']);
			$ul .= "<div class=\"modal\">";
			$ul .= "<div id=\"print-reg\" class=\"modal-content\" style=\"overflow: auto;\">";
			$ul .= "<h1>Names of Attendance</h1>";
			$ul .= "<a href=\"#\" onClick=\"printDiv('print-reg', 'footer')\">Print this list</a>";
			$ul .= "<span><strong style=\"margin-left: 15px; font-size: 1.2em;\">";
			$suffix = ($records['attendance'] == 1) ? false : "s";
			$ul .= $records['attendance'];
			$ul .= "</strong> member{$suffix} attended <strong>";
			//$ul .= $new_register->filter_type($records['type']);
			$ul .= $misceObjs->filter_type($records['type']);
			$ul .= "</strong> On:</span>";
			$ul .= $new_register->openLog_file($thisName, $directory="attendees");
			$ul .= "<span id=\"close\" class=\"close\">&times;</span></div>";
			$ul .= "</div>";
			$ul .= "</li>";
		}
		$ul .= "</ul>";
		$json = json_encode(array("result"=>$ul));
		return $json;
	}
	
	function get_generalList(){
		global $new_register;
		global $misceObjs;
		
		//$sql = " select * from members ";
		$sql = " select * from register where type='general' ";
		
		$query = $database->all_Queries($sql);
		
		$space = "&nbsp;&nbsp;&nbsp;";
		$message = "You\'re about to remove this permanently. Are you sure??";
		$ul = "<ul class=\"suggested_lnames\">";
		while($records = $database->get_associativeResults($query)){
			$ul .= "<li style=\"\">";
			$ul .= "<div class=\"pop-upReg\" style=\"float: left; width: 60%; padding: 10px;\">";
			$ul .= $records['date'];
			
			$ul .= "<span style=\"float: right;\"><em>Attendance:</em>{$space}<strong>{$records['attendance']}</strong></span>";
			$ul .= "</div>";
			$thisURL = $misceObjs->basic_url("register.php?remove_reg={$records['id']}", $custom_path=false);
			$ul .= "<a href=\"#\" onClick=\"prompt_box('$message', '{$thisURL}')\" style=\"display: inline-block; float: right;\">Remove</a>";
			
			//$thisName = $new_register->compose_name($records['id'], $records['date'], $records['type']);
			$thisName = $misceObjs->compose_name($records['id'], $records['date'], $records['type']);
			$ul .= "<div class=\"modal\">";
			$ul .= "<div id=\"print-reg\" class=\"modal-content\" style=\"overflow: auto;\">";
			$ul .= "<h1>Names of Attendance</h1>";
			$ul .= "<a href=\"#\" onClick=\"printDiv('print-reg', 'footer')\">Print this list</a>";
			$ul .= "<span><strong style=\"margin-left: 15px; font-size: 1.2em;\">";
			$suffix = ($records['attendance'] == 1) ? false : "s";
			$ul .= $records['attendance'];
			$ul .= "</strong> member{$suffix} attended <strong>";
			//$ul .= $new_register->filter_type($records['type']);
			$ul .= $misceObjs->filter_type($records['type']);
			$ul .= "</strong> On:</span>";
			//$ul .= openLog_file($thisName);
			$ul .= $new_register->openLog_file($thisName);
			$ul .= "<span id=\"close\" class=\"close\">&times;</span></div>";
			$ul .= "</div>";
			$ul .= "</li>";
		}
		$ul .= "</ul>";
		$json = json_encode(array("result"=>$ul));
		return $json;
	}
?>