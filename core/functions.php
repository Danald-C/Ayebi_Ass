<?php
	//function get_root_path(){
	function get_root_path($ds="", $rp=""){ // $ds=Directory Separator, $rp=Root Path
		// If not defined, param variables must not be empty
		if(defined('LIBRARY_PATH') && defined('DS')){
			$ds = DS;
			$rp = LIBRARY_PATH;
		}
		//$find_path = explode(DS, LIBRARY_PATH);
		$find_path = explode($ds, $rp);
		$index = 0;
		$root_path = array();
		$root_name = "";
		for($i=0; $i<count($find_path); $i++){
			$root_path[] = $find_path[$i];
			if($i == $index && $i > 0){
				break;
			}
			if($find_path[$i] == "htdocs"){
				$index = $i+1;
				$root_name = $find_path[$index];
			}
		}
		//$root_path = implode(DS, $root_path);
		$root_path = implode($ds, $root_path);
		
		return array($root_path, $root_name);
	}
	
	function output_message($message=""){
		if(!empty($message)){
			return "{$message}";
		}else{
			return "";
		}
	}
	
	
	function redirect_to($location = NULL){
		if($location != NULL){
			header("Location: {$location}");
			exit;
		}
	}
	
	
	// __autoload() grabs instantiated class that is missing its corresponding file
	/* function __autoload($class_name){
		// $class_name is the name of the instantiated class on the index page
		// The class name & the file name must correspond together
		$class_name = strtolower($class_name);
		$path = LIBRARY_PATH.DS."{$class_name}.php";
		if(file_exists($path)){
			require_once($path);
		}else{
			die("The file {$class_name}.php could not be found.");
		}
	} */
	spl_autoload_register(function($class_name){
		// $class_name is the name of the instantiated class on the index page
		// The class name & the file name must correspond together
		$class_name = strtolower($class_name);
		$path = LIBRARY_PATH.DS."{$class_name}.php";
		if(is_file($path)){
			require_once($path);
		}else{
			die("The file {$class_name}.php could not be found.");
		}
	});
	
	
	
	
	// $inComing_id = the incoming id
	// $memberID_relation = members_id in the relation table
	//$relationID_members = the relation to the incoming id has info inthe members table grab the id
	// $relationID_relation = the relation to the incoming id in the relation table
	// $family_type = the type of relation between the two in the relation table
	// $mode = action to take when we change the select(insert/update)
	/* function selectForm_relationType($inComing_id, $memberID_relation, $relationID_members, $relationID_relation, $family_type){
		
		// change_relation() a function found on relation_scripts.js
		$ul = "<select onChange=\"change_relation(this.value, {$relationID_members}, {$inComing_id}, {$mode})\" class=\"relation\" name=\"cellGroup\" style=\"cursor: pointer;\">";
				
		$types = array("Husband", "Wife", "Son", "Daughter", "Father", "Mother", "Grandfather", "Grandmother", "Brother", "Sister", "Uncle", "Aunty", "Nephew", "Niece");
		
		//$ul .= "<option>Relationship Type:</option>";
		//if($inComing_id == $memberID_relation && $relationID_members == $relationID_relation){
		if(!empty($family_type)){
			$ul .= "<option value=\"{$family_type}\">".$family_type."</option>";
			$sel_type = $family_type;
		}else{
			$ul .= "<option>Relationship Type:</option>";
		}
		foreach($types as $type){
			if(!empty($sel_type) && $type == $sel_type){
				//$ul .= "<option value=\"\"></option>";
			}else{
				$ul .= "<option value=\"{$type}\">".$type."</option>";
			}
		}
		
		// $ul .= "<option value=\"Husband\">Husband</option>";
		// $ul .= "<option value=\"Wife\">Wife</option>";
		// $ul .= "<option value=\"Son\">Son</option>";
		// $ul .= "<option value=\"Daughter\">Daughter</option>";
		// $ul .= "<option value=\"Father\">Father</option>";
		// $ul .= "<option value=\"Mother\">Mother</option>";
		// $ul .= "<option value=\"Grandfather\">Grandfather</option>";
		// $ul .= "<option value=\"Grandmother\">Grandmother</option>";
		// $ul .= "<option value=\"Uncle\">Uncle</option>";
		// $ul .= "<option value=\"Aunty\">Aunty</option>";
		// $ul .= "<option value=\"Nephew\">Nephew</option>";
		// $ul .= "<option value=\"Niece\">Niece</option>";
		// $ul .= "<option value=\"none\">None</option>";
		$ul .= "</select>";
		
		return $ul;
	} */
	
	function successANDfailed_messages($success="", $failed=""){
		$message = "";
		if(!empty($success)){
			$message .= "<div id=\"message-box\">";
			$message .= "<span id=\"success-icon\"></span>";
			$message .= "<span id=\"success-message\">".$success."</span>";
			$message .= "</div><br style=\"clear: both;\" />";
		}elseif(!empty($failed)){
			$message .= "<div id=\"message-box\">";
			$message .= "<span id=\"failed-icon\"></span>";
			$message .= "<span id=\"failed-message\">".$failed."</span>";
			$message .= "</div><br style=\"clear: both;\" />";
		}
		return $message;
	}
	
	function form_url($url, $locators){
		$new_url = $url;
		$new_url .= "?";
		if(is_array($locators)){
			for($i=0; $i<count($locators); $i++){
				$new_url .= $locators[$i];
				if($i != count($locators)-1){
					$new_url .= "&";
				}
			}
		}else{
			$new_url .= $locators;
		}
		return $new_url;
	}
		
	function get_db_data(){
		
		if(defined('DS')){
			$ds = DS;
		}else{
			$ds = DIRECTORY_SEPARATOR;
		}
		if(defined('ROOT_PATH') && defined('ROOT_NAME')){
			$r_arr = array(ROOT_PATH, ROOT_NAME);
		}else{
			$r_arr = get_root_path($ds, dirname(__FILE__));
		}
		
		$log_children = array("dynamic_grpn", "lvl_data", "attendance", "backups", "mems_list", "notes", "print", "track");
		for($i=0; $i<count($log_children); $i++){
			$log_child = $r_arr[0].$ds.'logs'.$ds.$log_children[$i];
			if(!is_dir($log_child)){
				@mkdir($log_child, 0744, true);
			}
		}
		
		$log_child = $r_arr[0].$ds.'logs'.$ds."v".$ds."engine";
		
		if(!is_dir($log_child)){
			@mkdir($log_child, 0744, true);
		}
		
		if(!file_exists($log_child.$ds."action_state.json")){
			$new_file = json_encode(array(0, 0, 0));
			save_file($new_file, $log_child, "action_state.json");
		}
		
		if(!file_exists($log_child.$ds."db_log.json")){
			$dbn = strtolower($r_arr[1]);
			$content = array("localhost", "root", "", $dbn, 1, "danald", "moonlight4orange");
			$new_file = json_encode($content);
			save_file($new_file, $log_child, "db_log.json");
		}
		
		$content = open_file($log_child, "db_log.json");
		$db_data = json_decode($content[0], true);
		
		return $db_data;
	}
	
	function open_file($dir, $filename){
		$content = array();
		
		$full_dir = $dir.DS.$filename;
		if(file_exists($full_dir) && is_readable($full_dir) && $handle = fopen($full_dir, "r")){ // read
			// While we're not equal to the end of the file
			while(!feof($handle)){
				// Get every information line by line
				$entry = fgets($handle);
				
				// Is there a new line empty with nothing?
				// Then clear it
				if(trim($entry) != ""){
					$content[] = trim(preg_replace('/\s\s+/', '', $entry));
				}
			}
			fclose($handle);
		}
		
		return $content;
	}
	
	function save_file($content, $dir, $filename){
		$full_dir = $dir.DS.$filename;
		if(file_exists($full_dir) || is_dir($full_dir)){
			chmod($full_dir, 0700);
		}
		
		if($handle = fopen($full_dir, "w")){ // Mode of action
			$each_line = "";
			if(is_array($content)){
				foreach($content as $key => $cont){
					$each_line .= $cont."\n";
				}
			}else{
				$each_line .= $content."\n";
			}
			fwrite($handle, $each_line);
			fclose($handle);
			if(file_exists($full_dir) || is_dir($full_dir)){
				chmod($full_dir, 0400);
			}
		}
	}
		
	function action_state($mode, $type=0){
		$log_child = ROOT_PATH.DS.'logs'.DS."v".DS."engine";
		
		$content = open_file($log_child, "action_state.json");
		$db_data = json_decode($content[0], true);
		
		$db_data[$type] = ($mode) ? 1 : 0;
		
		$new_file = json_encode($db_data);
		save_file($new_file, $log_child, "action_state.json");
	}
?>