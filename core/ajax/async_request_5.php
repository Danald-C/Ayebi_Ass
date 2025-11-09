<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	$action = $_REQUEST['action'];
	$mode = $_REQUEST['mode'];
	
	//$action = array(0, array("David", "Sarfroh", "Danquah", 68684635, "fgsrhjygw", 1));
	//$action = array(array(24), 22, 0);
	//$action = array("13","15","16","17","24","31","33","35","39","40","41","45","46","47","59","60","61","62","63","65","66","69","72","74","77","80","82","87","93","94","95","96","100","102","107","108","116","118","123","124","126","129","130","131","137","144","145","148","152","153","160","164","171","173","174","175","177","178","184","185","188","190","191","194","195","198","211","222","224","227","239","251","254","263");
	//$mode = "turn_on";
	
	$mems;
	
	if(isset($mode)){
		if($mode == "turn_off"){
			deactivate($action); // A set of IDs
			$return_mode = "";
		}
		if($mode == "turn_on"){
			activate($action); // A set of IDs
			$return_mode = "";
		}
		if($mode == "remove"){
			remove($action); // A set of IDs
			$return_mode = "";
		}
		if($mode == "mem_grp_status"){
			add_to_group($action);
			$return_mode = "";
		}
		if($mode == "update_mem"){
			update_mem_rec($action);
			$return_mode = "";
		}
		if($mode == "tmp_mems"){
			tmp_members($action);
			$return_mode = "tmp_mems";
		}
	}
	
	function deactivate($ids){
		global $new_member;
		global $new_session;
		global $misceObjs;
		global $mems;
		
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		
		deactuvate_by_memberID_2($ids, 0); // Take care of the files
		
		$num = count($ids);
		foreach($ids as $id){
			$mem_rec = $new_member->find_by_id($id, "id");			
			
			$mem_rec->status = 0;
			$mem_rec->deregister_date = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
			
			$mem_rec->update("id", false);
			if($mem_rec::$mysql_call){
				$result = true;
			}else{
				$result = false;
			}
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		$suffix = ($num == 1) ? "1 account" : $num." accounts";
		
		if($result){
			$mess = successANDfailed_messages("Your request was successfull.", "");
			
			// ***	KEEPING LOG	***	//
			$logM = "deactivated {$suffix}";
			$content = $thisMem->full_name_1()." {$logM} on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
		}else{
			$mess = successANDfailed_messages("", "Your request has failed.");
		}
			
		$new_session->message($mess);
		$mems = $result;
	}
	
	function activate($ids){
		global $new_session;
		global $new_member;
		global $misceObjs;
		global $mems;
		
		deactuvate_by_memberID_2($ids, 1); // Take care of the files
		
		$num = count($ids);
		$progress = array();
		foreach($ids as $id){
			$change = $new_member->find_by_id($id, "id");
			$change->registered_by = $new_session->user_id;
			$change->register_date = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
			$change->status = 1;
			$change->update("id", false);
			
			if($change::$mysql_call){
				$progress[] = 1;
			}else{
				$progress[] = 0;
			}
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		$suffix = ($num == 1) ? "1 account" : $num." accounts";
		if(!$misceObjs->val_exist(0, $progress)){
			$misceObjs->combine_messages(successANDfailed_messages($suffix." ".($num == 1 ? "has" : "have")." now been activated.", ""));
			$misceObjs->combine_messages(successANDfailed_messages("You can visit the members page to make necessary changes to members account.", ""));
			$mess = $misceObjs->combine_all_messages;
		}else{
			$mess = successANDfailed_messages("", "This process was not successful. Something must have gone wrong!");
		}
		$new_session->message($mess);
		
		// ***	KEEPING LOG	***	//
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		$content = $thisMem->full_name_1()." activated ".$suffix." on ";
		$history = $misceObjs->save_userHistory($content, $thisMem->id);
		$mems = true;
	}
	
	function remove($ids){
		global $database;
		global $img_parent;
		global $new_member;
		global $new_img;
		global $new_rank_hldr;
		global $new_relationship;
		global $new_session;
		global $misceObjs;
		global $mems;
		
		remove_by_memberID_2($ids, 0); // Take care of the files
		
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		$success = array();
		
		$num = count($ids);
		foreach($ids as $id){
			//echo $id;
			$img_rec = $new_img->find_by_id($id, "member_id");
			
			$group_tables = group_tables();
			$results = remove_by_memberID($group_tables[1], $id, array());
			if($misceObjs->val_exist(1, $results)){
				$success[] = 1;
			}
			if($misceObjs->val_exist(0, $results)){
				$success[] = 0;
			}
			
			$new_rank_hldr->delete($id, "member_id", true, false);
			
			$table_array = array("profile_images", "users");
			$img_parent->remove_image("member_id", $img_rec, true);
			//if($storeImg_obj::$mysql_call){
				$results = remove_by_memberID($table_array, $id, array());
				if($misceObjs->val_exist(1, $results)){
					$success[] = 1;
				}
				if($misceObjs->val_exist(0, $results)){
					$success[] = 0;
				}
			//}
			
			$rel = $new_relationship->checkRelation_onBothFields($id);
			if(count($rel[1]) >= 1){
				foreach($rel[1] as $table_id){
					$new_relationship->delete($table_id, "id", false, false);
				}
				if($new_relationship::$mysql_call){
					$success[] = 1;
				}else{
					$success[] = 0;
				}
			}
			
			user_backup($id, "", "", "remove");
		
			// Clear corresponding notes
			removeFileName_byID_1(1, $id);
			
			$new_img->delete($id, "member_id", false, false);
			$new_member->delete($id, "id", false, false);
			if($new_member::$mysql_call){
				$success[] = 1;
			}else{
				$success[] = 0;
			}
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		$suffix = ($num == 1) ? "1 account" : $num." accounts";
		$quant = ($num == 1) ? "was" : "were";
				
		$comp = ($misceObjs->val_exist(1, $success)) ? true : false;
		$incomp = ($misceObjs->val_exist(0, $success)) ? true : false;
		
		if($comp && $incomp){
			$misceObjs->combine_messages(successANDfailed_messages("", "A particular action did not complete."));
			$misceObjs->combine_messages(successANDfailed_messages("{$suffix} {$quant} successfully removed and cannot be traced.", ""));
			$result = true;
		}
		if($incomp && !$comp){
			$misceObjs->combine_messages(successANDfailed_messages("", "Removing {$suffix} went wrong. This process was not successful."));
			$result = true;
		}
		if(!$incomp && $comp){
			$misceObjs->combine_messages(successANDfailed_messages("{$suffix} {$quant} successfully removed and cannot be traced.", ""));
			$result = false;
		}
		
		if($result){
			// ***	KEEPING LOG	***	//
			$logM = "removed {$suffix}";
			$content = $thisMem->full_name_1().$logM." on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
		}
			
		$new_session->message($misceObjs->combine_all_messages);
		$mems = $result;
	}
	
	function add_to_group($action){
		global $database;
		global $new_member;
		global $new_group_labels;
		global $new_group_names;
		global $misceObjs;
		global $mems;
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		
		$grp = member_groupInfo($action[1]);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$congreg_arr_1 = array($grp->id, $grp->created_on, $grp_name);
		$thisCongreg_1 = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr_1);
		
		$this_label = $new_group_labels->find_by_id($grp->label_id, "id");
		$grp_children = children_tables($grp->label_id);
		
		if($action[2] == 0){
			$filtered_ids = array();
			for($i=0; $i<count($action[0]); $i++){
				if(!$misceObjs->val_exist($action[0][$i], $thisCongreg_1[0][0])){
					$filtered_ids[] = $action[0][$i];
				}else{
					$top_index = $misceObjs->valIn_arr;
					// Already exists
					if($thisCongreg_1[0][1][$top_index] == 0){
						if($this_label->strict_mode == 1){
							remove_by_memberID($grp_children[1], $action[0][$i], array());
							
							foreach($grp_children[0] as $grp_id){
								$child_grp = member_groupInfo($grp_id);
								$child_grp_name = $misceObjs->group_table_names($child_grp->id, $child_grp->name);
								
								$congreg_arr_2 = array($child_grp->id, $child_grp->created_on, $child_grp_name);
								$thisCongreg_2 = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr_2);
								if($misceObjs->val_exist($action[0][$i], $thisCongreg_2[0][0])){
									$sub_index = $misceObjs->valIn_arr;
									$thisCongreg_2[0][1][$sub_index] = 0;
									$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_2), $congreg_arr_2);
									$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
								}
							}
						}
						
						$thisCongreg_1[0][1][$top_index] = 1;
						
						$sql = " insert into ".$grp_name." (id, member_id)";
						$sql .= " values('', '".$action[0][$i]."') ";
						$database->all_Queries($sql);
						
						$mem_rec = $new_member->find_by_id($action[0][$i], "id");
						$mem_rec->groups = 1;
						$mem_rec->update("id", false);
					}
					
					$sql = " select * from ".$grp_name;
					$query = $database->all_Queries($sql);
					$existing_rec = array();
					while($rec = $database->get_selectedResults($query)){
						if($rec['member_id'] == $action[0][$i]){
							$existing_rec[] = $rec['member_id'];
						}
					}
					
					$sql = " insert into ".$grp_name." (id, member_id)";
					$sql .= " values('', '".$action[0][$i]."') ";
					if(count($existing_rec) == 0){
						$database->all_Queries($sql);
					}
					
					$mem_rec = $new_member->find_by_id($action[0][$i], "id");
					$mem_rec->groups = 1;
					$mem_rec->update("id", false);
				}
			}
			// Does not exist, add new
			for($i=0; $i<count($filtered_ids); $i++){
				if($this_label->strict_mode == 1){
					remove_by_memberID($grp_children[1], $action[0][$i], array());
					
					foreach($grp_children[0] as $grp_id){
						$child_grp = member_groupInfo($grp_id);
						$child_grp_name = $misceObjs->group_table_names($child_grp->id, $child_grp->name);
						
						$congreg_arr_2 = array($child_grp->id, $child_grp->created_on, $child_grp_name);
						$thisCongreg_2 = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr_2);
						if($misceObjs->val_exist($filtered_ids[$i], $thisCongreg_2[0][0])){
							$sub_index = $misceObjs->valIn_arr;
							$thisCongreg_2[0][1][$sub_index] = 0;
							$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_2), $congreg_arr_2);
							$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
						}
					}
				}
				
				$thisCongreg_1[0][0][] = $filtered_ids[$i];
				$thisCongreg_1[0][1][] = 1;
				$thisCongreg_1[0][2][] = array(array(1, date("Y-m-d"), 0));
				
				$sql = " insert into ".$grp_name." (id, member_id)";
				$sql .= " values('', '".$filtered_ids[$i]."') ";
				$database->all_Queries($sql);
						
				$mem_rec = $new_member->find_by_id($filtered_ids[$i], "id");
				$mem_rec->groups = 1;
				$mem_rec->update("id", false);
			}
			$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_1), $congreg_arr_1);
			$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
			//print_r($filtered_ids);
			
			// New members that do not reflect in old att. reg., fix.
			remove_by_memberID_2($filtered_ids, 1);
		}
		if($action[2] == 1){
			$mem_grp_status = array();
			for($i=0; $i<count($action[0]); $i++){
				$mem_id = $action[0][$i];
				if($misceObjs->val_exist($mem_id, $thisCongreg_1[0][0])){
					$thisCongreg_1[0][1][$misceObjs->valIn_arr] = 0;
					
					$sql = " delete from ".$grp_name;
					$sql .= " where member_id=".$action[0][$i]." limit 1 ";
					$database->all_Queries($sql);
					
					$all_grps = group_tables();
					for($j=0; $j<count($all_grps[1]); $j++){
						$this_grp_name = $all_grps[1][$j];
						
						$sql = " select * from ".$this_grp_name;
						$sql .= " where member_id=".$mem_id." ";
						$query = $database->all_Queries($sql);
						
						$num = $database->get_numOFrows($query);
						if($num > 0){
							$mem_grp_status[] = 1;
						}else{
							$mem_grp_status[] = 0;
						}
					}
					// Before turning member's group status off, first make sure they
					// don't exist in any group.
					if(!$misceObjs->val_exist(1, $mem_grp_status)){
						$mem_rec = $new_member->find_by_id($mem_id, "id");
						$mem_rec->groups = 0;
						$mem_rec->update("id", false);
					}
				}
			}
			$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_1), $congreg_arr_1);
			$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		//print_r($thisCongreg[0]);
		//print_r($filtered_ids);
		//$mems = array($get_root, $id_set);
	}
	
	function update_mem_rec($action){
		global $new_member;
		global $mems;
		
		$mem_rec = $new_member->find_by_id($action[0], "id");
		for($i=0; $i<count($action[1]); $i++){
			if($action[1][$i][0] == "contact_number"){
				$action[1][$i][1] = str_replace(" ", "", $action[1][$i][1]);
				$mem_rec->{$action[1][$i][0]} = preg_replace('/-+/', '', $action[1][$i][1]);
			}else{
				$mem_rec->{$action[1][$i][0]} = $action[1][$i][1];
			}
		}
		$mem_rec->update("id", false);
		
		//$mems = $action[1];
	}
	
	function tmp_members($data){
		global $database;
		global $new_session;
		global $misceObjs;
		global $mems;
		
		$tmp_mems_file = array("attendance", "tmp_members.json");
		$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
		
		if($data[0] == 1){
			$date = date("Y-m-d");
			//$date = "2020-05-07";
			$date_str = $misceObjs->dateTo_string($date)[0];
			$tmp_mems_arr = array(0, $date, "0_members");
			if(!$misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, array()), $tmp_mems_arr, false);
			}
			
			$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
			//$arr = array(array($data[1][0], $data[1][1], $data[1][2]), array($data[1][3], $data[1][4], $data[1][5], array($date, $date_str)), $data[1][6][0], count($thisTmp_mems)+1);
			$arr = array(array($data[1][0], $data[1][1], $data[1][2]), array($data[1][3], $data[1][4], $data[1][5], array($date, $date_str)), $data[1][6][0], 0);
			//$thisTmp_mems[] = $arr;
			array_unshift($thisTmp_mems, $arr);
			for($i=0; $i<count($thisTmp_mems); $i++){
				$thisTmp_mems[$i][3] = $i+1;
			}
			$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
			$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
		}
		if($data[0] == 2){
			$date = $data[1][6][2];
			$tmp_mems_arr = array(0, $date, "0_members");
			if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
				
				for($i=0; $i<count($thisTmp_mems); $i++){
					if($thisTmp_mems[$i][3] == $data[1][6][1]){
						$thisTmp_mems[$i][0][0] = $data[1][0];
						$thisTmp_mems[$i][0][1] = $data[1][1];
						$thisTmp_mems[$i][0][2] = $data[1][2];
						$thisTmp_mems[$i][1][0] = $data[1][3];
						$thisTmp_mems[$i][1][1] = $data[1][4];
						$thisTmp_mems[$i][1][2] = $data[1][5];
						break;
					}
				}
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
				$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
			}
		}
		
		if($data[0] == 3){
			for($i=0; $i<count($data[1]); $i++){
				$date = $data[1][$i][0];
				$tmp_mems_arr = array(0, $date, "0_members");
				
				if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
					$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
					
					for($j=0; $j<count($thisTmp_mems); $j++){
						if($thisTmp_mems[$j][3] == $data[1][$i][1]){
							array_splice($thisTmp_mems, $j, 1);
						}
					}
					
				}
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
			}
			$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
			
			for($i=0; $i<count($data[1]); $i++){
				$date = $data[1][$i][0];
				$tmp_mems_arr = array(0, $date, "0_members");
				
				if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
					$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
					
					if(count($thisTmp_mems) > 0){
						for($j=0; $j<count($thisTmp_mems); $j++){
							$thisTmp_mems[$j][3] = $j+1;
						}
					}
				}
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
			}
			$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
		}
		
		if($data[0] == 4){
			$date = $data[1][0];
			$tmp_mems_arr = array(0, $date, "0_members");
			
			if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
				
				for($j=0; $j<count($thisTmp_mems); $j++){
					if($thisTmp_mems[$j][3] == $data[1][1]){
						$reg_date = strftime("%Y-%m-%d", strtotime($thisTmp_mems[$j][1][3][0]));
						$mem_rec = array(array("firstname"=>$thisTmp_mems[$j][0][0], "othernames"=>$thisTmp_mems[$j][0][1], "lastname"=>$thisTmp_mems[$j][0][2], "gender"=>$thisTmp_mems[$j][1][0], "contact_number"=>$thisTmp_mems[$j][1][1], "register_date"=>$reg_date, "registered_by"=>$thisTmp_mems[$j][2]), array($thisTmp_mems[$j][1][2]));
						mem_data_processor_json($mem_rec);
						tmp_members(array(3, array(array($date, $data[1][1]))));
						
						$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
					}
				}
				$new_session->unset_All_data();
			}
		}
		
		$ret_data = array(array(), array());
		if($data[0] == 5){
			$date = $data[1][0];
			$tmp_mems_arr = array(0, $date, "0_members");
			$ret_data[0] = array(0, $data[1][0], $data[1][1]);
			
			if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
				
				// Find out if this tmp member is not already an active member
				for($j=0; $j<count($thisTmp_mems); $j++){
					if($thisTmp_mems[$j][3] == $data[1][1]){
						//$ret_data = $thisTmp_mems[$j][0];
						$sql = " select * from members where lastname='{$thisTmp_mems[$j][0][2]}' ";
						$query = $database->all_Queries($sql);
						while($rec = $database->get_selectedResults($query)){
							$ret_data[1][] = array($rec["firstname"], $rec["othernames"], $rec["lastname"]);
						}
					}
				}
			}
			if(count($ret_data[1]) > 0){
				$ret_data[0][0] = 1;
			}
		}
		
		
		$years = array_keys($tmp_mems[0]);
		$months = array();
		$contents = array();
		//$contents = $misceObjs->getAllJSON_assocContent($tmp_mems[0]);
		for($i=0; $i<count($years); $i++){
			//$months[] = array_keys($tmp_mems[0][$i]);
			$all_months = array_keys($tmp_mems[0][$years[$i]]);
			$get_month = array();
			$get_content = array();
			//echo $years[$i].":";
			//echo "<br />";
			for($j=0; $j<count($all_months); $j++){
				$get_content[] = array_values($tmp_mems[0][$years[$i]][$all_months[$j]]);
				$this_date = "1990-".$all_months[$j]."-01";
				$this_month = date("F", strtotime($this_date));
				//echo $this_month.", ";
				$get_month[] = $this_month;
			}
			//echo "<br />";
			$months[] = $get_month;
			$contents[] = $get_content;
		}
		//print_r($contents);
		//$mems = array($years, $months, $contents);
		$mems = array($years, $months, $contents, $ret_data);
		//$mems = $data;
	}
	
	$json = json_encode(array("result"=>$mems, "return_mode"=>$return_mode));
	echo $json;
?>