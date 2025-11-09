<?php require_once("../all_includes.php"); ?>
<?php require_once("mixed_obj_funcs.php"); ?>
<?php
	//	***	THIS PAGE IS CONNECTED TO allUsers_scripts.js	***	//
	
	$tbl_name = @$_REQUEST['tbl_name'];
	$su_mode = @$_REQUEST['su_mode'];
	$controls = @$_REQUEST['controls']; // $controls applies to changing su-modes

	//$tbl_name = "users";
	//$su_mode = "a";
	//$controls = array("admin","2");
	
	// User Log
	// $log_request is getting log files of all users
	$log_request = @$_REQUEST['log_request'];
	
	$mode = @$_REQUEST['mode'];
	$action = @$_REQUEST['action'];
	//$mode = "clear_history";
	//$action = array(1, 0);
	
	$arr_list = array();
	$combine_data = array();
	
	if(isset($tbl_name)){
		//$json = json_encode(array("data"=>$tbl_name));
		//echo $json;
		if(isset($controls)){
			if(is_array($controls)){
				update_superUser($controls);
			}else{
				if(count(user_some_list($tbl_name, $su_mode)) > 0){
					$combine_data = array();
					all_list(user_some_list($tbl_name, $su_mode), array(), false);
					
					$directory = array("v", "engine");
					$directory = array($directory, "pv.json");
					$pv = $misceObjs->openJSON_file("", $directory, true);
					//$arr_list = $pv;
					
					$this_su = $new_user->find_by_id(1, "admin");
					$arr_list = array($pv, array(array($this_su->admin, $this_su->member_id), array($new_session->admin, $new_session->user_id)));
				}
			}
		}
	}
	
	
	if(isset($mode)){
		if($mode == "change_admin"){
			change_admin($action);
		}
		if($mode == "clear_history"){
			user_history($action);
		}
	}
	
	function change_admin($action){
		global $database;
		global $new_member;
		global $new_user;
		global $misceObjs;
		global $combine_data;
		//global $all_sus_data;
		
		$directory = array("v", "engine");
		$directory = array($directory, "pv.json");
		$pv = $misceObjs->openJSON_file("", $directory, true);
		
		$all_sus_data = array();
		if($action[0] == 0){
			$start_date = new DateTime(date('Y-m-d H:i:s', strtotime($pv["date"])));
			$now = new DateTime('now');
			$end_date = $misceObjs->date_difference($now->getTimestamp(), $start_date->getTimestamp());
			
			$all_sus_data = change_admin(array(3, ""));
			//change_admin(array(3, ""));
			if($pv["state"] == 1){
				if($end_date[1] == 0){
					//if($result >= $su_votes && $pv["result"] == 0){
					if($all_sus_data[2] && $pv["result"] == 0){
						$pv["result"] = 1;
						$pv = $misceObjs->openJSON_file($pv, $directory, false, false);
					}
				}else{
					change_admin(array(1, ""));
				}
			}
		}
		
		if($action[0] == 1){ // Start/Stop voting
			if($pv["state"] == 0){
				$pv["state"] = 1;
				$pv["type"] = "admin";
				$pv["date"] = date("Y-m-d", $misceObjs->nowDt_InUnixTS(time()));
			}else{
				$pv["state"] = 0;
				$pv["type"] = "";
				$pv["votes"] = array();
				$pv["date"] = "0000-00-00";
				$pv["result"] = 0;
			}
			$pv = $misceObjs->openJSON_file($pv, $directory, false, false);
			$all_sus_data = change_admin(array(3, ""));
		}
		if($action[0] == 2){ // Vote
			if($misceObjs->val_exist($action[1], $pv["votes"])){
				array_splice($pv["votes"], $misceObjs->valIn_arr, 1);
			}else{
				$pv["votes"][] = $action[1];
			}
			$pv = $misceObjs->openJSON_file($pv, $directory, false, false);
			$all_sus_data = change_admin(array(3, ""));
			
			$pv["result"] = ($all_sus_data[2]) ? 1 : 0;
			$pv = $misceObjs->openJSON_file($pv, $directory, false, false);
			$all_sus_data = change_admin(array(3, ""));
		}
		if($action[0] == 3){
			$all_sus = array();
			
			$su = $new_user->findMultiple_by_id(1, "su");
			while($rec = $database->get_associativeResults($su)){
				if($rec["member_id"] != 1 && $rec["admin"] == 0){
					$mem_rec = $new_member->find_by_id($rec["member_id"], "id");
					if($mem_rec->status == 1){
						$all_sus[] = $rec["member_id"];
					}
				}
			}
			
			$su_total = count($all_sus);
			$su_votes = count($pv["votes"]);
			$result = ceil($su_total / 2);
			
			$target_reached = false;
			// $result*2 after ceiling must go up
			if($result*2 > $su_total){
				if($su_votes >= $result){
					$target_reached = true;
				}
			}else{
				$result = floor($su_total / 3);
				$result = $misceObjs->sum_values($su_total, $result, "-");
				if($su_votes >= $result){
					$target_reached = true;
				}
			}
			
			//$all_sus_data = array($all_sus, array($su_total, $result, $su_votes));
			return array($all_sus, array($su_total, $result, $su_votes), $target_reached);
		}
		$combine_data[] = $all_sus_data;
		$combine_data[] = $pv;
	}
	
	
	function update_superUser($controls){
		global $new_user;
		global $tbl_name;
		global $su_mode;
		global $new_member;
		global $new_session;
		global $misceObjs;
		global $database;
		global $combine_data;
		global $arr_list;
		
		$U = $new_member->find_by_id($new_session->user_id, "id");
		$Mem = $new_member->find_by_id($controls[1], "id");
		//$misceObjs->openJSON_file($controls, array("attendance", "save_fin_data.json"), false);
		
		$this_su = $new_user->find_by_id($controls[1], "member_id");
			
		// r_su 'remove super-user', a_su 'add super-user'
		if($controls[0] == "r_su" || $controls[0] == "a_su"){
			$this_su->su = ($controls[0] == "r_su") ? 0 : 1;
			$this_su->update("id", false);
			if($this_su::$mysql_call){
				
				// ***	KEEPING LOG	***	//
				$content = $U->full_name_1()." ";
				$content .= $controls[0] == "r_su" ? "removed" : "added";
				$content .= " Super-User privileges to ";
				$content .= $Mem->full_name_1()."'s User account on ";
				$history = $misceObjs->save_userHistory($content, $U->id);
				
				$combine_data = array();
				all_list(user_some_list($tbl_name, $su_mode), array(), false);
			}
		}elseif($controls[0] == "admin"){
			$sql = " update users set admin=0 ";
			# Take-off whoever is admin to make room for a new one
			if($database->all_Queries($sql)){
				$this_su->su = 1;
				$this_su->admin = 1;
				$this_su->update("id", false);
				
				if($this_su->admin == 1){
					$dir = array("v", "engine");
					$factory_sms_file = array($dir, "sms.json");
					$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
					
					$factory_sys_file = array($dir, "system.json");
					$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
					
					$mem_name = $Mem->firstname." ";
					$mem_name .= ($Mem->othernames != "") ? $Mem->othernames." " : "";
					$mem_name .= $Mem->lastname;
					
					$injection_1 = ($factory_sys[2][0] != "") ? " for ".$factory_sys[2][0] : "";
					$suffix_1 = ($factory_sys[2][0] != "") ? ", " : " for ";
					$injection_2 = ($factory_sys[2][1] != "") ? $suffix_1.$factory_sys[2][1] : "";
					$message_1 = "Congratulations ".$mem_name.". You're now the new Admin of ".$factory_sys[1][0]." Software".$injection_1.$injection_2.". On ".$misceObjs->dateTo_string(date("Y-m-d"))[0].".";
					$message_2 = "This Software is FREE, do not pay any amount to purchase except installation & Technical Support fees & subscription renewal fees. Call 0558244996, email kwadjodanq@gmail.com for info. Thank You!";
					array_unshift($factory_sms[1], array(array("developer", "New Admin"), $message_1, array($this_su->member_id), "", 1, 0, 1));
					array_unshift($factory_sms[1], array(array("developer", "New Admin"), $message_2, array($this_su->member_id), "", 1, 0, 1));
					
					$factory_sms[1][] = array(array("developer", "New Admin"), $factory_sys[1][0].", Client: ".$factory_sys[1][1]." - New Admin Name: ".$mem_name."; Contact: ".$Mem->contact_number.";", array("558244996"), "", 0, 0, 1);
					$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
				}
				
				change_admin(array(1, ""));
			}

			$combine_data = array();
			all_list(user_some_list($tbl_name, $su_mode), array(), false);
		}elseif($controls[0] == "r_u"){
			$new_user->delete($controls[1], "member_id", false, false);
			if($this_su::$mysql_call){
				if($misceObjs->fileExists("{$Mem->id}.txt", "track")){
					$misceObjs->remove_file("{$Mem->id}.txt", "track");
				}
				
				// Modes - add. update & remove
				user_backup($this_su->member_id, "", "", "remove");
				
				// ***	KEEPING LOG	***	//
				$content = $U->full_name_1()." suspended ";
				$content .= $Mem->full_name_1()."'s User account on ";
				$history = $misceObjs->save_userHistory($content, $U->id);
				
				$combine_data = array();
				all_list(user_some_list($tbl_name, $su_mode), array(), false);
			}
		}
		
		$directory = array("v", "engine");
		$directory = array($directory, "pv.json");
		$pv = $misceObjs->openJSON_file("", $directory, true);
		//$arr_list = $pv;
		$arr_list = array($pv, array(array($this_su->admin, $this_su->member_id), array($new_session->admin, $new_session->user_id)));
	}
	
	function user_some_list($tbl_name, $su_mode){
		global $database;
		
		$sql = " select * from ".$tbl_name." ";
		if($su_mode == "y"){
			$sql .= "where su = 1 ";
		}
		if($su_mode == "n"){
			$sql .= "where su = 0 ";
		}
		
		$query = $database->all_Queries($sql);
		$num = $database->get_numOFrows($query);
		
		$ran_ids = array();
		//if($num > 1){
			while($rec = $database->get_associativeResults($query)){
				if($rec['member_id'] != 1){
					$ran_ids[] = $rec['member_id'];
				}
			}
		//}
		
		return $ran_ids;
	}
	
	function user_history($action){
		global $misceObjs;
		global $combine_data;
		global $arr_list;
		
		$directory = array("v", "engine");
		$directory = array($directory, "user_history.json");
		$history = $misceObjs->openJSON_file("", $directory, true);
		for($i=0; $i<count($action); $i++){
			for($j=0; $j<count($history); $j++){
				if($action[$i] == $history[$j][2]){
					array_splice($history, $j, 1);
					//print_r($history[$j][2]);
					//echo $j."<br />";
				}
			}
		}
		$history = $misceObjs->openJSON_file($history, $directory, false, false);
		
		// Send the id separately
		//$arr_list = array($action, $history);
	}
	
	$json = json_encode(array("data"=>$combine_data, "id"=>$arr_list));
	echo $json;
?>