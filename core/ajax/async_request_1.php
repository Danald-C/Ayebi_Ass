<?php require_once("../all_includes.php"); ?>
<?php

	$last_name = @htmlentities($_POST['lastName']);
	if(isset($last_name)){
		echo relatives($last_name);
		//$json = json_encode(array("lastname"=>$last_name));
		//echo $json;
		//echo "Why why why...";
	}


	//$sql = "select * from members where id='14'";
	
	//$result_array = $new_member::find_by_sql($sql);
	//$record = !empty($result_array) ? array_shift($result_array) : false;
	//echo $record->firstname;
	//echo $record->lastname;
	
	//$result_array = $database->all_Queries($sql);
	//$record = $database->get_selectedResults($result_array);
	//echo $record['firstname'];
	//echo $record['lastname'];



	function relatives($last_name){
		global $database;
		//$sql = " select firstname, othernames, lastname from members where lastname like '%".$last_name."%' ";
		$sql = " select * from members where lastname='".$last_name."' ";
		$result_array = $database->all_Queries($sql);
		$ul = "<ul class=\"suggested_lnames\">";
		$nonefound;
		$lastname;
		while($record = $database->get_selectedResults($result_array)){
			//if(!empty($record['lastname']) && $record['id'] != 1 && $record['status'] != 0){
			if(!empty($record['lastname']) && $record['id'] != 1){
				$nonefound = "false";
				$lastname = $record['lastname'];
				$ul .= "<li style=\"float: left; margin-left: 10px;\">{$record['firstname']} {$record['othernames']} {$record['lastname']},</li>";
			}/*else{
				$nonefound = "true";
				$ul .= "<li>Your name is returning empty...</li>";
			}*/
		}
		$ul .= "</ul>";
		$json = json_encode(array("names"=>$ul, "lastname"=>$lastname, "nonefound"=>$nonefound));
		return $json;
	}
?>