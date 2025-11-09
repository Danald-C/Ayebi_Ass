<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$arr = @$_REQUEST['arr'];
	$mode = @$_REQUEST['mode'];
	//$arr = array("true", 0, 1, 6, "true"); // For Debugging
	//$mode = "assign_rank"; // For Debugging
	$arr_res = array();
	
	if(isset($mode)){
		if($mode == "get_grps"){
			// $arr is array('label id for groups', 'rank id', 'mem id')
			get_groups($arr);
			$state = "from_disp";
		}
		if($mode == "assign_rank"){
			// $arr is array(state, group_id, rank_id, mem_id, stctRnk_taken)
			assign_rank($arr);
			$state = "from_disp";
		}
	}
	
	
	function get_groups($arr){
		global $database;
		global $new_group_names;
		global $new_rank;
		global $new_rank_hldr;
		global $arr_res;
		
		$grps = $new_group_names->findMultiple_by_id($arr[0], "label_id");
		$num = $database->get_numOFrows($grps);
		$get_grps = array();
		while($rec = $database->get_associativeResults($grps)){
			$get_grps[] = $rec;
		}
		$arr_res[] = $get_grps;
		
		// In any of the groups this member is existing with this rank
		$holders = $new_rank_hldr->findMultiple_by_id($arr[1], "rank_id");
		$grp_ids = array();
		while($rec = $database->get_associativeResults($holders)){
			if($rec['grp_id'] != 0){
				$grp = $new_group_names->find_by_id($rec['grp_id'], "id");
				if($rec['member_id'] == $arr[2] && $grp->label_id == $arr[0]){
					$grp_ids[] = $grp->id;
				}
			}
		}
		$arr_res[] = $grp_ids;
		
		// Groups where this rank has already been taken by other members
		$rank = $new_rank->find_by_id($arr[1], "id");
		$grp_ids = array();
		if($rank->strict_mode == 1){
			for($i=1; $i<count($get_grps); $i++){
				//echo $get_grps[$i]["id"].", ";
				$holders = $new_rank_hldr->findMultiple_by_id($get_grps[$i]["id"], "grp_id");
				while($rec = $database->get_associativeResults($holders)){
					if($arr[2] != $rec['member_id'] && $arr[1] == $rec['rank_id']){
						$grp_ids[] = $rec['grp_id'];
					}
				}
			}
		}
		$arr_res[] = $grp_ids;
		//print_r($arr_res);
	}
	
	function assign_rank($action){
		global $database;
		global $new_session;
		global $new_member;
		global $new_group_labels;
		global $new_group_names;
		global $new_rank;
		global $new_rank_hldr;
		global $new_register;
		global $misceObjs;
		global $arr_res;
	
		// Get paths to attendance
		//$dir = $new_register->return_log_path();
		if($action[0] == "true"){
			# JavaScript has already checked the strict state of this rank
			// If the rank is strict, drop every rank
			// holder of that particular rank in this group
			if($action[4] == "true"){
				// If it's the entire church, we don't want any group
				// holding this rank
				if($action[1] == 0){
					// The group id must be 0
					$sql = "delete from rank_holders";
					$sql .= " where rank_id=".$action[2];
					$sql .= " and grp_id=0";
					$sql .= " limit 1";
					$database->all_Queries($sql);
				}else{
					$new_rank_hldr->delete($action[1], "grp_id", true, false);
				}
			}
			
			// Make sure the new rank holder exists in the assigned group
			// if not assign
			// If not the entire church
			$grp = $new_group_names->find_by_id($action[1], "id");
			if($action[1] != 0){
				$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
				$sql = "select * from ";
				$sql .= $grp_name." where member_id=".$action[3];
				$query = $database->all_Queries($sql);
				$num = $database->get_numOFrows($query);
				
				// If the member was not found ensure this member is added
				if($num == 0){
					$lbl = $new_group_labels->find_by_id($grp->label_id, "id");
					
					$congreg_file = array("attendance", "congregation.json");
					$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
					// If the label to that group is strict
					if($lbl->strict_mode == 1){
						// then, clear the member from all sibling groups
						$children_grps = children_tables($lbl->id);
						if(count($children_grps[1]) >= 1){
							remove_by_memberID($children_grps[1], $action[3], array());
							
							// Also turn off this member in other groups
							foreach($children_grps[0] as $grp_id){
								$these_grps = $new_group_names->find_by_id($grp_id, "id");
								$grp_name = $misceObjs->group_table_names($these_grps->id, $these_grps->name);
								
								//$arr = array($these_grps->id, $these_grps->created_on, $grp_name);
								
								$congreg_arr = array($these_grps->id, $these_grps->created_on, $grp_name);
								$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
								
								if($misceObjs->val_exist($this_mem->id, $thisCongreg[0][0])){
									$thisCongreg[0][1][$misceObjs->valIn_arr] = 0;
									$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
									$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
								}
							}
							
							// And also clear other strict rank this member
							// may be holding in sibling groups
							foreach($children_grps[0] as $child_grp){
								if($child_grp != $grp->id){
									$get_holder = $new_rank_hldr->findMultiple_by_id($child_grp, "grp_id");
									// While any found
									while($rec = $database->get_associativeResults($get_holder)){
										// and member id is same as in-coming
										if($rec['member_id'] == $action[3]){
											$new_rank_hldr->delete($rec['id'], "id", false, false);
										}
									}
								}
							}
						}
					}
					
					// Turn on groups for the member
					$mem->groups = 1;
					$mem->update("id", false);
					
					// Finally, add member to the group
					$sql = " insert into ".$grp_name." (id, member_id)";
					$sql .= " values('', '".$action[3]."') ";
					$database->all_Queries($sql);
					
					//$arr = array($grp->id, $grp->created_on, $grp_name);
		
					$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
					$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
					if(!$misceObjs->val_exist($action[3], $thisCongreg[0][0])){
						$thisCongreg[0][0][] = $action[3];
						$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
						$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
					}
					if($misceObjs->val_exist($action[3], $thisCongreg[0][0])){
						$thisCongreg[0][1][$misceObjs->valIn_arr] = 1;
						$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
						$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
					}
				}
			}
			
			$new_rank_hldr->rank_id = $action[2];
			$new_rank_hldr->member_id = $action[3];
			$new_rank_hldr->grp_id = $action[1];
			$new_rank_hldr->create(false);
			
			$arr_res = array();
			$log_action = "assigned";
			
			if($action[1] != 0){
				$comp_arr = array($grp->label_id, $action[2], $action[3]);
				get_groups($comp_arr);
			}
		}else{
			//$new_officer->delete($action[0], "office_id", false, false);
			$sql = "delete from rank_holders where rank_id=".$action[2];
			$sql .= " and member_id=".$action[3];
			$sql .= " and grp_id=".$action[1];
			$sql .= " limit 1";
			$database->all_Queries($sql);
			
			$log_action = "unassigned";
		}
		//$arr_res[] = $action;
		
		$U = $new_member->find_by_id($new_session->user_id, "id");
		
		// ***	KEEPING LOG	***	//
		$content = $U->full_name_1()." {$log_action} ";
		$content .= "rank [".$rank->rank."] to ";
		$content .= $mem->full_name_1()." on ";
		$history = $misceObjs->save_userHistory($content, $U->id);
		
		$mess = "This proces was successful.";
		$new_session->message(successANDfailed_messages($mess, ""));
	}
	
	$json = json_encode(array("data"=>$arr_res, "state"=>$state));
	echo $json;
?>