<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	//	***	THIS PAGE IS CONNECTED TO main.js	***	//
	
	$status = @$_REQUEST['status'];
	$type_name = @$_REQUEST['type_name'];
	$type_id = @$_REQUEST['type_id'];
	$content = @$_REQUEST['content'];
	/*$status = "view";
	$type_name = "register";
	$type_id = 322;
	$content = "What Just Happened With You?..";*/
	
	$each_mem = array();
	
	if(isset($status)){
		if($status == "new"){
			new_note($type_name, $type_id, $content);
		}
		if($status == "update"){
			update_note($type_name, $type_id, $content);
		}
		if($status == "view"){
			view_note($type_name, $type_id);
		}
		if($status == "remove"){
			remove_note($type_name, $type_id);
		}
	}
	
	function new_note($type_name, $type_id, $content){
		global $each_mem;
		global $new_note;
		global $misceObjs;
		
		notes_factory(1, array($type_id, $type_name, $content));
		/*$TS = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
		$new_note->type_id = $type_id;
		$new_note->type_name = $type_name;
		$new_note->date = $TS;
		
		$notes_file = array("notes", "notes.json");
		$notes = $misceObjs->openJSON_file("", $notes_file, true);
		
		//$dir = array("notes");
		
		$new_note->create(false);
		if($new_note::$mysql_call){
			$this_id = $new_note::$new_id.$type_id;
			//$thisName = $misceObjs->keeping_filename($this_id, $TS, $type_name, true);
			//$thisName = $misceObjs->compose_name($this_id, $TS, $type_name);
			//$thisName = $misceObjs->keeping_filename($thisName);
			$notes_arr = array($this_id, $TS, $type_name);
			$notes = $misceObjs->getJSON_assocContent($notes, array(1, $content), $notes_arr, false);
			//$misceObjs->log_file("w", $content, $dir, $thisName, true);
			$notes = $misceObjs->openJSON_file($notes, $notes_file, false);
		}*/
		//$each_mem[]["note"] = $type_name." ".$type_id." ".$content;
	}
	
	function update_note($type_name, $type_id, $content){
		global $each_mem;
		global $new_note;
		global $misceObjs;
		global $status;
		
		notes_factory(2, array($type_id, $type_name, $content));
		/*$note = $new_note->find_by_id($type_id, "type_id");
		
		$notes_file = array("notes", "notes.json");
		$notes = $misceObjs->openJSON_file("", $notes_file, true);
		
		//$dir = array("notes");
		
		if(!empty($note->id)){
			$this_id = $note->id.$type_id;
			//$thisName = $misceObjs->compose_name($this_id, $note->date, $type_name);
			//$thisName = $misceObjs->keeping_filename($thisName);
			$notes_arr = array($this_id, $note->date, $type_name);
			$notes = $misceObjs->getJSON_assocContent($notes, array(1, $content), $notes_arr, false);
			//$misceObjs->log_file("w", $content, $dir, $thisName, true);
			$notes = $misceObjs->openJSON_file($notes, $notes_file, false);
		}else{
			new_note($type_name, $type_id, $content);
		}*/
	}
	
	function view_note($type_name, $type_id){
		global $each_mem;
		global $new_note;
		global $misceObjs;
		global $status;
		
		$note_view = notes_factory(3, array($type_id, $type_name, ""));
		//$each_mem[]["note"] = ($note_view != "") ? notes_factory(3, array($type_id, $type_name, "")) : "";
		$each_mem[]["note"] = ($note_view != "") ? $note_view : "";
		/*$note = $new_note->find_by_id($type_id, "type_id");
		
		$notes_file = array("notes", "notes.json");
		$notes = $misceObjs->openJSON_file("", $notes_file, true);
		
		//$dir = array("notes");
		
		if(!empty($note->id)){
			$this_id = $note->id.$type_id;
			//$thisName = $misceObjs->keeping_filename($thisName);
			
			$notes_arr = array($this_id, $note->date, $type_name);
			$thisNote = $misceObjs->getJSON_assocContent($notes, array(2, ""), $notes_arr, false);
			
			//$content = $misceObjs->raw_textLog("r", "notes", "notes.json");
			//$content = json_decode($content, true);
			//$year = date("Y", strtotime($note->date));
			//$month = date("m", strtotime($note->date));
			//$thisName = $misceObjs->compose_name($this_id, $note->date, $type_name);
			//$each_mem[]["note"] = $content[0][$year][$month][$thisName];
			
			$each_mem[]["note"] = $thisNote;
		}*/
		
		//$each_mem[]["note"] = "From the View";
	}
	
	function remove_note($type_name, $type_id){
		global $each_mem;
		global $new_note;
		global $misceObjs;
		//global $status;
		
		//$dir = array();
		//$dir[] = "notes";
		
		notes_factory(4, array($type_id, $type_name, ""));
		/*$notes_file = array("notes", "notes.json");
		$notes = $misceObjs->openJSON_file("", $notes_file, true);
		
		$note = $new_note->find_by_id($type_id, "type_id");
		$this_id = $note->id.$type_id;
		
		//$TS = $note->date;
		//$thisName = $misceObjs->compose_name($this_id, $TS, $type_name);
		//if($misceObjs->fileExists($thisName, $dir)){
			//$misceObjs->remove_file($thisName, $dir);
			//$note->delete($note->id, "id", false, false);
		//}
		$notes_arr = array($this_id, $note->date, $type_name);
		$thisNote = $misceObjs->getJSON_assocContent($notes, array(0, ""), $notes_arr, false);
		//echo "<br />";
		$notes = $misceObjs->openJSON_file($thisNote, $notes_file, false);
		$note->delete($note->id, "id", false, false);*/
		
		//$each_mem[]["note"] = "From the Remove";
	}
	
	$json = json_encode(array("data"=>$each_mem));
	echo $json;
?>