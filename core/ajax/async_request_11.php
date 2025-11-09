<?php
	require_once("../all_includes.php");
	require_once("async_request_12.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$attendance = @$_REQUEST['attendance'];
	$mode = @$_REQUEST['mode'];

	//$attendance = array(array(array(3, 2), array(6, 7, 8, 9)), array("0", "0_members"), 0, 1); // new_page
	//$attendance = array(array(array(3, 2), array(6, 7, 8, 9)), array("0", "0_members"), 34, 1); // new_page
	//$attendance = 183; // get_page()
	//$attendance = array(array(2, 8, 9, 10), 293, "19_1_ntumi"); // mems_in_grp
	//$attendance = array("0_members", 0);
	//$attendance = array(array(), 11, "11_monica_geller"); // remove_page
	//$attendance = array(0, "0", "34", "2");
	//$attendance = array(array(0, 1), 0, array()); // tmp_data
	//$attendance = array(array(3, array("2022", "08"), array("0_members", array(0, "all", 0, "all", 0, ""))), 1);
	//$attendance = array(array(1, array(0, 0), array("14_chandler_bing", array(3, "Friends TV Show", 14, "Chandler Bing", 0, ""))), 0);
	//$attendance = array(array("1",array("2023","6"),array("0_members",array("0","all","0","The Entire Congregation","0",""))),array("1",array("1","0",array(array("2023-06-09","3"),array("2023-06-27","7"),array("2023-06-06","5"),array("2023-06-11","4")))));
	//$attendance = array(array("1",array("2023","1"),array("6_yeboah_3",array("2","Groups","6","Yeboah (3)","0",""))),array("1",array("0","0")));
	//$mode = "get_num_months"; //debug: add, remove, step_back, clear_backsliding, restore_backsliding, get_num_months
	
	$each_mem = array();
	
	if(isset($mode)){
		if($mode == "new_page"){
			// Holds an array()
			save_attendance($attendance);
		}
		if($mode == "tmp_data"){
			tmp_data($attendance);
		}
		if($mode == "list_cats"){
			categories($attendance);
			$return_mode = "categories";
		}
		if($mode == "get_page_upd"){
			// Holds id of a record in register
			get_page($attendance);
			$return_mode = "upd_page";
			//$each_mem[] = $attendance;
		}
		if($mode == "get_page_vw"){
			// Holds id of a record in register
			get_page($attendance);
			//$each_mem[]["info"] = $attendance;
			$return_mode = "vw_page";
		}
		if($mode == "subject"){
			// Holds id of a record in register
			subject($attendance);
			$return_mode = "subject";
		}
		if($mode == "remove_page"){
			// Holds array of ids of records in register
			remove_page($attendance);
			//$return_mode = "remove";
		}
		if($mode == "find_empty_page"){
			// Holds array of ids of records in register
			find_empty_page($attendance);
			$return_mode = "find_empty_page";
		}
		if($mode == "list_members"){
			// Holds array of ids of members
			list_members($attendance);
			$return_mode = "list_mems";
		}
		if($mode == "mems_in_grp"){
			// Holds array of ids of members
			mems_in_grp($attendance);
			$return_mode = "mems_in_grp";
		}
		if($mode == "backsliding"){
			// Holds array of ids of members
			backsliding($attendance);
			$return_mode = "backsliding";
		}
		if($mode == "grp_req"){
			// Holds group id
			requested_group($attendance);
			$return_mode = "grp_req";
		}
		if($mode == "track_abs"){
			// Holds 0, 1 & group id
			track_absentees($attendance);
			//$return_mode = "track_abs";
			//$return_mode = "pages";
		}
		if($mode == "clear_tracked"){
			// Holds 0, 1 & group id
			clear_tracked($attendance);
			//$return_mode = "clear_tracked";
		}
		if($mode == "debug"){
			debug($attendance);
		}
		if($mode == "mems_activeness"){
			mems_activeness();
			$return_mode = "mems_activeness";
		}
		if($mode == "get_num_months"){
			months_data($attendance);
			$return_mode = "get_num_months";
		}
	}
	
	function save_attendance($attendance){
		global $new_register;
		global $new_member;
		global $new_group_names;
		global $new_session;
		global $misceObjs;
		
		global $each_mem;
		global $return_mode;
		
		// Table ID & Name
		$table_id = $attendance[1][0];
		$table_name = $attendance[1][1];
			
		// Current Date
		$timestamp = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
		//$d = "12";
		//$m = "11";
		//$y = "2021";
		//$date = $y."-".$m."-".$d;
		//$timestamp = strftime("%Y-%m-%d", strtotime($date));
		
		$grp = member_groupInfo($table_id);
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
		
		$now = time();
		$U = $new_member->find_by_id($new_session->user_id, "id");
		$user_name = $U->full_name_1()." ";
		
		$new_page = false;
		
		$directory = array("v", "engine");
		$factory_lgt_actn_file = array($directory, "logout_actions.json");
		$factory_lgt_actn = $misceObjs->openJSON_file("", $factory_lgt_actn_file, true);
		
		//if(!isset($_COOKIE['float-funcs'])){
		if($factory_lgt_actn[0] == 0){
			//setcookie("float-funcs", 1, $now + (86400 * 30), "/");
			$factory_lgt_actn[0] = 1;
			$factory_lgt_actn = $misceObjs->openJSON_file($factory_lgt_actn, $factory_lgt_actn_file, false, false);
		}
		
		if($attendance[2] == 0){ // Register Page ID is 0 means NEW
			if(isset($_COOKIE['page-active'])){
				setcookie("page-active", "", $now - 3600, "/");
			}
			
			$new_register->type_id = $table_id;
			$new_register->type_name = $table_name;
			$new_register->date = $timestamp;
			$new_register->state = $attendance[3];
			
			$new_register->create(false);
			if($new_register::$mysql_call){
				$page = $new_register->find_by_id($new_register::$new_id, "id");
				$new_page = true;
			}
			
			// When the page is reloaded, don't reset
			setcookie("page-active", $page->id, $now + (86400 * 30), "/");
			
			// ***	KEEPING LOG	***	//
			$content = $user_name."created a new register for ";
			$content .= "{$grp->name} on ";
				
			$misceObjs->combine_messages(successANDfailed_messages("New Attendance was registered successfully.", ""));
		}else{
			$page = $new_register->find_by_id($attendance[2], "id");
			
			//setcookie("keep-log", "now", $now + (86400 * 30), "/");
			// ***	KEEPING LOG	***	//
			$get_dtStr = $misceObjs->dateTo_string($page->date);
			$content = $user_name."updated {$grp->name}'s ";
			$content .= "register list of ";
			$content .= $get_dtStr[0].", on ";
		}
		$file_id = $page->id.$page->type_id;
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		$keeping_arr = array($file_id, $page->date, $grp_name);
		
		$att_ids_num = (is_array($attendance[0][0])) ? $attendance[0][0] : array();
		$abs_ids_num = (is_array($attendance[0][1])) ? $attendance[0][1] : array();
		$total_num = count($att_ids_num) + count($abs_ids_num);
		$get_dtStr = $misceObjs->dateTo_string($page->date);
		$other_info = array($page->requestTable_name(), $page->id, $get_dtStr[0], $page->type_name, array(count($att_ids_num), count($abs_ids_num)), $total_num);
		$each_mem[0]["other_info"] = $other_info;
		$each_mem[1]["att_ids"] = $att_ids_num;
		$each_mem[2]["abs_ids"] = $abs_ids_num;
		
		$t_vals = array($attendance[3], $page->id, 0);
		$arr = array($t_vals, $congreg_arr);
		$return_mode = "upd_page";
		
		//if(count($attendance[0][0]) >= 1){
		if(count($att_ids_num) == 0){
			if(isset($_COOKIE['page-active'])){
				setcookie("page-active", "", $now - 3600, "/");
			}
				
			$aatt_arr = ($attendance[0][0] == 0) ? array() : $attendance[0][0];
			$keeping_tmp_data = array(array(1, 0), $page->id, array($aatt_arr, $attendance[0][1], array()));
			//$keeping_tmp_data = array(array(0, 0), 0, array(array(), array(), array()));
			tmp_data($keeping_tmp_data);
			
			// Clear corresponding notes
			/* removeFileName_byID_1(1, $page->id);
			
			if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
				$keeping = $misceObjs->getJSON_assocContent($keeping, array(0, ""), $keeping_arr, false);
				$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);
			}
				
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
			//	&&&&&&&&&	PLACED HERE FOR TRACKING	&&&&&&&&&	//
			activity_tracker($arr, array(1, false));
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
			
			$misceObjs->combine_messages(successANDfailed_messages("An Attendance register was taken off. It cannot be traced!.", ""));
			$misceObjs->combine_messages(successANDfailed_messages("Changes to the Attendance register was successful.", ""));
			
			// ***	KEEPING LOG	***	//
			$get_dtStr = $misceObjs->dateTo_string($page->date);
			$content = $user_name."unselected members in {$grp->name}'s list of ";
			$content .= $get_dtStr[0]." until list was empty, ";
			$content .= " (Will exist no more.) on ";
			
			$new_register->delete($page->id, "id", false, false); */
			//$return_mode = "";
		}
		if(count($att_ids_num) >= 1){
			$keeping_exists = false;
			if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
				$keeping_exists = true;
			}
				
			$extra_data = array();
			//$mem_ids = array();
			$mem_states = array();
			for($i=0; $i<count($attendance[0][0]); $i++){
				//$mem_ids[] = $attendance[0][0][$i];
				//$mem_states[] = $attendance[4];
				//$mem_states[] = 1;
				$extra_data[$i] = array(date('h:ia'));
				// The member could already exist, if so, keep their original time
				if($keeping_exists){
					$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
					if($misceObjs->val_exist($attendance[0][0][$i], $get_root)){
						$e_d = $thisKeeping[2][$misceObjs->valIn_arr];
						if(count($thisKeeping[2][$misceObjs->valIn_arr]) >= 1 && $e_d[0] == ""){
							$extra_data[$i] = $e_d;
						}
					}
				}
			}
			
			$abs_arr = ($attendance[0][1] == 0) ? array() : $attendance[0][1];
			$keeping_tmp_data = array(array(1, 0), $page->id, array($attendance[0][0], $abs_arr, $extra_data));
			tmp_data($keeping_tmp_data);
		}
		$new_session->message($misceObjs->combine_all_messages);
		$history = $misceObjs->save_userHistory($content, $U->id);
	}
	
	function tmp_data($attendance){
		global $new_register;
		global $misceObjs;
		global $return_mode;
		global $each_mem;
		
		$tmp_file = array("attendance", "keeping_tmp_data.json");
		$tmp_data = $misceObjs->openJSON_file("", $tmp_file, true);
		
		if($attendance[0][1] == 1){
			//$return_mode = "k_tmp";
			//$each_mem[0] = $attendance;
			
			// If it's On
			if($tmp_data[0][0] == 1){
				$page = $new_register->find_by_id($tmp_data[1], "id");
						
				$grp = member_groupInfo($page->type_id);
				$congreg_file = array("attendance", "congregation.json");
				$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
				$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
				$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
				$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
				
				$file_id = $page->id.$page->type_id;
				$keeping_file = array("attendance", "keeping.json");
				$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
				$keeping_arr = array($file_id, $page->date, $grp_name);
				
				// Just in case a member does not exist in the files but exists on the table
				// Or vice-versa Fix
				remove_by_memberID_1($tmp_data[2][0], $grp->id);
				
				if(!$misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
					// First set a value which is an empty array()
					$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, array()), $keeping_arr, false);
					$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
					// Corresponding file for root in keeping
					// First set each index to 0 'for absent'
					for($i=0; $i<count($get_root); $i++){
						$thisKeeping[0][] = 0;
						$thisKeeping[1][] = 0;
						$thisKeeping[2][] = array();
					}
					$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
				}else{
					/*$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
					for($i=0; $i<count($thisKeeping[0]); $i++){
						$thisKeeping[0][$i] = 0;
						$thisKeeping[2][$i][0] = "";
					}
					$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);*/
				}
				
				if(count($tmp_data[2][0]) >= 1){
					$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
					for($i=0; $i<count($tmp_data[2][0]); $i++){
						if($misceObjs->val_exist($tmp_data[2][0][$i], $get_root)){
							$thisKeeping[0][$misceObjs->valIn_arr] = 1;
							$thisKeeping[1][$misceObjs->valIn_arr] = 0;
							$thisKeeping[2][$misceObjs->valIn_arr][0] = $tmp_data[2][2][$i][0];
						}
					}
					$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
				}
				
				if(count($tmp_data[2][1]) >= 1){
					$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
					for($i=0; $i<count($tmp_data[2][1]); $i++){
						if($misceObjs->val_exist($tmp_data[2][1][$i], $get_root)){
							$thisKeeping[0][$misceObjs->valIn_arr] = 0;
						}
					}
					$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
				}
				
				/*$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
				$all_absentees = 0;
				for($i=0; $i<count($thisKeeping[0]); $i++){
					if($thisKeeping[0][$i] == 0){
						$all_absentees += 1;
						auto_turnOff($page->id, $grp->id, $get_root[$i], 0, false);
					}else{
						auto_turnOff($page->id, $grp->id, $get_root[$i], 1, false);
					}
				}*/
				$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);
						
				$t_vals = array($page->state, $page->id, 0);
				$arr = array($t_vals, $congreg_arr);
				// If $all_absentees is equal to all keeping
				// it means all members were absent
				//if($all_absentees < count($thisKeeping[0])){
					//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
					//	&&&&&&&&&	PLACED HERE FOR TRACKING	&&&&&&&&&	//
					activity_tracker($arr, array(0, false));
					activity_tracker($arr, array(2, false));
					
					if(count($tmp_data[2][0]) >= 1){
						for($i=0; $i<count($tmp_data[2][0]); $i++){
							$t_vals = array($page->state, $page->id, $tmp_data[2][0][$i]);
							$arr = array($t_vals, $congreg_arr);
							if($page->state == 1){
								activity_tracker($arr, array(3, true));
							}else{
								// The member is no more backsliding, clear previous miss
								activity_tracker($arr, array(3, false));
							}
						}
					}
					//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
					//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
							
					$keeping_tmp_data = array(array(0, 0), 0, array(array(), array(), array()));
					tmp_data($keeping_tmp_data);
				//}
			}
		}
		
		if($attendance[0][1] == 0){
			$tmp_data[0][0] = $attendance[0][0];
			$tmp_data[0][1] = $attendance[0][1];
			$tmp_data[1] = $attendance[1];
			
			$tmp_data[2][0] = array();
			$tmp_data[2][1] = array();
			$tmp_data[2][2] = array();
			if($attendance[0][0] == 1){
				if(count($attendance[2][0]) >= 1){
					for($i=0; $i<count($attendance[2][0]); $i++){
						$tmp_data[2][0][] = $attendance[2][0][$i];
						$tmp_data[2][2][] = $attendance[2][2][$i];
					}
				}
				if(count($attendance[2][1]) >= 1){
					for($i=0; $i<count($attendance[2][1]); $i++){
						$tmp_data[2][1][] = $attendance[2][1][$i];
					}
				}
			}
			$tmp_data = $misceObjs->openJSON_file($tmp_data, $tmp_file, false, false);
		}
		
		//$each_mem[0] = $tmp_data;
	}
	
	function categories($attendance){
		global $database;
		global $misceObjs;
		
		global $combine_data;
		global $each_mem;
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		
		$all_combined = array();
		$all_combined[0] = array_keys($keeping[0]);
		
		$get_mnths = array();
		foreach($keeping[0] as $cat_main){
			$mnth_keys = array_keys($cat_main);
			$mnth_set = array();
			for($i=0; $i<count($mnth_keys); $i++){
				// The year don't count, it's just here to complete the date
				// We just need the month
				$this_time = "1998-".$mnth_keys[$i]."-01";
				$mnth_set[] = date("F", strtotime($this_time)); // Month in String
			}
			//$all_combined[1][] = array_keys($cat_main);
			$get_mnths[] = array_keys($cat_main);
			$all_combined[1][] = $mnth_set;
		}
		
		$sql = "select * from register where type_name='".$attendance[0]."' order by id desc";
		$all_list = $database->all_Queries($sql);
		$num_set = $database->get_numOFrows($all_list);
		$each_cat = array();
		if($num_set > 0){
			while($rec = $database->get_associativeResults($all_list)){
				$get_dtStr = $misceObjs->dateTo_string($rec['date']);
				$file_id = $rec['id'].$rec['type_id'];
				$grp = member_groupInfo($rec['type_id']);
				$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
				
				$keeping_arr = array($file_id, $rec['date'], $grp_name);
				if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
					// For the Congregation
					$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
					$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
					$get_state = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][1];
					
					// For Keeping
					$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
					
					for($i=0; $i<count($all_combined[0]); $i++){
						//for($j=0; $j<count($all_combined[1][$i]); $j++){
						for($j=0; $j<count($get_mnths[$i]); $j++){
							$yr = $all_combined[0][$i];
							//$mnth = $all_combined[1][$i][$j];
							$mnth = $get_mnths[$i][$j];
							
							$year = date("Y", strtotime($rec['date']));
							$month = date("m", strtotime($rec['date']));
							$get_data = array();
							if($yr == $year && $mnth == $month){
								$abs_found = false;
								$data_2 = array();
								if(count($thisKeeping) > 0){
									
									//echo $yr.", ".$mnth."<br />";;
									// 0 is don't return any tracked data for any
									// of the register pages
									// $data[1] register holds page ids
									// Default is 0, 0 means no register id
									if($attendance[1] != 0 && $attendance[1] == $rec['id']){
										$combine_data = array();
										for($k=0; $k<count($thisKeeping[1]); $k++){
											if($thisKeeping[1][$k] == 1 && $get_state[$k] == 1){
												$assoc_elem = array("id"=>$get_root[$k]);
												getMember_list_data($k, $attendance[0], $assoc_elem);
											}
										}
										if(count($combine_data) >= 1){
											foreach($combine_data as $dt){
												$data_2[] = $dt;
											}
										}
									}
									
									for($k=0; $k<count($thisKeeping[1]); $k++){
										if($thisKeeping[1][$k] == 1 && $get_state[$k] == 1){
											$abs_found = true;
										}
									}
								}
								$get_data = array(array($rec['id'], $rec['type_id']), $get_dtStr[0], $rec['state'], $data_2, $rec['subject'], $abs_found);
							}
							$each_cat[$i][$j][] = $get_data;
							//$all_combined[2][$i][$j][] = $each_cat;
						}
					}
				}
			}
		}
		$all_combined[2] =  $each_cat;
		//print_r($all_combined[2]);
		
		$each_mem = $all_combined;
	}
	
	function get_page($id){
		global $database;
		global $new_register;
		global $new_member;
		global $misceObjs;
		global $each_mem;
		
		$page = $new_register->find_by_id($id, "id");
		$file_id = $page->id.$page->type_id;
		$grp = member_groupInfo($page->type_id);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		$keeping_arr = array($file_id, $page->date, $grp_name);
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
		$get_state = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][1];
	
		$att_ids = array();
		$att_info = array();
		$abs_ids = array();
		$abs_info = array();
		if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
			$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);

			for($i=0; $i<count($thisKeeping[0]); $i++){
				//$mem = $new_member->find_by_id($get_root[$i], "id");
				//if($mem->status == 0){
					//deactuvate_by_memberID_2(array($mem->id), 0);
				//} 
				if($get_state[$i] == 1){
					if($thisKeeping[0][$i] == 1){
						$att_ids[] = $get_root[$i];
						$att_info[] = $thisKeeping[2][$i];
					}
					if($thisKeeping[0][$i] == 0){
						$abs_ids[] = $get_root[$i];
						$abs_info[] = $thisKeeping[2][$i];
					}
				}
			}
		}

		
		$get_dtStr = $misceObjs->dateTo_string($page->date);
		$total_num = count($att_ids) + count($abs_ids);
		$subject = ($page->subject != "") ? $page->subject : "";
		//echo count($att_ids);
		
		$note_view = notes_factory(3, array($page->id, $page->requestTable_name(), ""));
		$note = ($note_view != "") ? $note_view : "";
		
		$other_info = array($page->requestTable_name(), $page->id, $get_dtStr[0], $page->type_name, array(count($att_ids), count($abs_ids), $total_num), $page->state, $page->subject, $note);
		$each_mem[0]["other_info"] = $other_info;
		$each_mem[1]["att_ids"] = $att_ids;
		$each_mem[2]["abs_ids"] = $abs_ids;
		
		return array($other_info, array($att_ids, $att_info), array($abs_ids, $abs_info));
	}
	
	function subject($attendance){
		global $new_register;
		
		$reg_page = $new_register->find_by_id($attendance[0], "id");
		$reg_page->subject = $attendance[1];
		$reg_page->update("id", false);
	}
	
	function remove_page($attendance){
		global $new_register;
		global $new_member;
		global $new_group_names;
		global $new_session;
		global $misceObjs;
		global $new_note;
		global $each_mem;
		global $return_mode;
		
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		
		$info = array();
		
		// When we logout, perform an action
		$directory = array("v", "engine");
		$factory_lgt_actn_file = array($directory, "logout_actions.json");
		$factory_lgt_actn = $misceObjs->openJSON_file("", $factory_lgt_actn_file, true);
		
		if($factory_lgt_actn[0] == 0){
			$factory_lgt_actn[0] = 1;
			$factory_lgt_actn = $misceObjs->openJSON_file($factory_lgt_actn, $factory_lgt_actn_file, false, false);
		}
		
		foreach($attendance[0] as $id){
			$page = $new_register->find_by_id($id, "id");
			$page_id = $page->id;
			$file_id = $page->id.$page->type_id;
			$grp = member_groupInfo($page->type_id);
			$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
			
			$keeping_arr = array($file_id, $page->date, $grp_name);
			
			
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
			//	&&&&&&&&&	PLACED HERE FOR TRACKING	&&&&&&&&&	//
			if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
				$keeping = $misceObjs->getJSON_assocContent($keeping, array(0, ""), $keeping_arr, false);
				$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);
				// Clear corresponding notes
				removeFileName_byID_1(1, $id);
				
				$info[] = 1;
			}
			
			$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
				
			$t_vals = array($page->state, $page_id, 0);
			$arr = array($t_vals, $congreg_arr);
			activity_tracker($arr, array(1, false));
			activity_tracker($arr, array(2, false));
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
			
			
			$new_register->delete($id, "id", false, false);
		}
		categories(array($attendance[1], 0));
		$return_mode = "categories";
		
		$U = $new_member->find_by_id($new_session->user_id, "id");
		$content = $U->full_name_1()." ";
		
		if(count($info) != 0){
			$suffix;
			if(count($info) == 1){
				$suffix = "1 page";
				$mess_1 = "An Attendance register was taken off. It cannot be traced!.";
			}else{
				$suffix = count($info)." pages";
				$mess_1 = "{$suffix} of the Attendance register were taken off. They cannot be traced!.";
			}
		
			// ***	KEEPING LOG	***	//
			$content .= "removed {$suffix} from the ";
			$content .= "register book on ";
			$history = $misceObjs->save_userHistory($content, $U->id);
		}
		$misceObjs->combine_messages(successANDfailed_messages($mess_1, ""));
		$misceObjs->combine_messages(successANDfailed_messages("This process was successful.", ""));
		$new_session->message($misceObjs->combine_all_messages);
		//$each_mem[]["ids"] = $attendance;
	}
	
	function find_empty_page($attendance){
		global $database;
		global $new_register;
		global $misceObjs;
		
		global $each_mem;
		global $return_mode;
		
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		
		$all_pages = $new_register->find_all();
		
		// When we logout, perform an action
		$directory = array("v", "engine");
		$factory_lgt_actn_file = array($directory, "logout_actions.json");
		$factory_lgt_actn = $misceObjs->openJSON_file("", $factory_lgt_actn_file, true);
		
		if($factory_lgt_actn[0] == 0){
			$factory_lgt_actn[0] = 1;
			$factory_lgt_actn = $misceObjs->openJSON_file($factory_lgt_actn, $factory_lgt_actn_file, false, false);
		}
		
		while($rec = $database->get_selectedResults($all_pages)){
			$file_id = $rec['id'].$rec['type_id'];
			$grp = member_groupInfo($rec['type_id']);
			$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
			
			$keeping_arr = array($file_id, $rec['date'], $grp_name);
			if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
				$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
				$all_absentees = array();
				for($i=0; $i<count($thisKeeping[0]); $i++){
					if($thisKeeping[0][$i] == 1){
						$all_absentees[] = 1;
					}else{
						$all_absentees[] = 0;
					}
				}
				if(!$misceObjs->val_exist(1, $all_absentees)){
					$this_page = array(array($rec['id']), "0_members");
					remove_page($this_page);
				}
			}else{
				$new_register->delete($rec['id'], "id", false, false);
			}
		}
	}
	
	function list_members($page_id){
		global $new_member;
		global $new_register;
		global $each_mem;
		global $combine_data;
		
		$data_set = get_page($page_id);
		$each_mem = array();
		$id_set = array();
		$info_set = array();
		
		$page = $new_register->find_by_id($data_set[0][1], "id");
		for($i=1; $i<count($data_set); $i++){
			/*if(count($data_set[$i]) > 0){
				for($j=0; $j<count($data_set[$i]); $j++){
					$id_set[$i-1][] = $data_set[$i][$j];
					$assoc_elem = array("id"=>$data_set[$i][$j]);
					echo $data_set[$i][$j];
					echo "<br />";
					getMember_list_data($i-1, $page->type_name, $assoc_elem);
				}
			}else{
				$combine_data[] = array();
			}*/
			$mem_data_set = $data_set[$i][0];
			if(count($mem_data_set) > 0){
				for($j=0; $j<count($mem_data_set); $j++){
					$info_set[$i-1][] = $data_set[$i][1][$j]; // Supplementary mem info
					$id_set[$i-1][] = $mem_data_set[$j];
					$assoc_elem = array("id"=>$mem_data_set[$j]);
					getMember_list_data($i-1, $page->type_name, $assoc_elem);
				}
			}else{
				$id_set[$i-1] = array();
				$combine_data[] = array();
			}
		}
		
		
		$rank_dep = ranks_and_deps($page->type_id, false);
		# $data_set[0][4][0], Present number.
		# $data_set[0][4][1], Absent number.
		# $data_set[0][4][2], Total number.
		$other_info = array($data_set[0][0], $data_set[0][1], $data_set[0][2], $data_set[0][3], $data_set[0][4][0], $data_set[0][4][1], $data_set[0][4][2], $rank_dep, $page->subject);
		$each_mem[]["other_info"] = $other_info;
		$each_mem[]["all_recs"] = $combine_data;
		$each_mem[]["id_set"] = $id_set;
		$each_mem[]["info_set"] = $info_set;
		//print_r($combine_data[1]);
		
		//$each_mem[] = $data_set[0][1];
	}
	
	function mems_in_grp($attendance){
		global $misceObjs;
		global $each_mem;
		global $combine_data;
		
		$id_set = array();
		//if(count($attendance[0]) > 0){
		if($attendance[0] != 0){
			if($attendance[1] == 0){
				$id_set = $attendance[0];
			}else{
				$grp_ids = some_list($attendance[2]);
				if(count($grp_ids) > 0){
					$merged = array_merge($attendance[0], $grp_ids);
					$id_set = $misceObjs->compare_contents(array(1, 0), $merged, array());
				}
			}
		}
		
		$combine_data = array();
		if(count($id_set) > 0){
			all_list($id_set, array(), false);
			$combined_data = $combine_data;
		}else{
			$combined_data = array();
		}
		$total_num = count($combined_data);
		
		$each_mem = array($combined_data, $id_set);
		//print_r($each_mem);
	}
	
	function backsliding($attendance){
		global $new_register;
		global $misceObjs;
		global $each_mem;
		global $combine_data;
		
		/* $page = $new_register->find_by_id($attendance[1], "id");
		$file_id = $page->id.$page->type_id;
		$grp = member_groupInfo($page->type_id);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		//$thisTrack = $misceObjs->keeping_filename($file_id, $page->date, $page->type_name, false);
		
		//$get_allTracked = $misceObjs->openLog_file("r", $dir[1], $thisTrack);
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		$keeping_arr = array($file_id, $page->date, $grp_name);
		$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
		$get_state = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][1];
		
		$ids = array();
		for($i=0; $i<count($thisKeeping[1]); $i++){
			if($thisKeeping[1][$i] == 1){ // The member has backslidden
				if($get_state[$i] == 1){ // Is the member an active member
					$ids[] = $get_root[$i];
				}
			}
		}
		
		if($attendance[0] != "0_members" && $attendance[0] != $page->type_name){
			$grp_ids = some_list($attendance[0]);
			if(count($grp_ids) > 0){
				$merged = array_merge($ids, $grp_ids);
				$ids = $misceObjs->compare_contents(array(1, 0), $merged, array());
			}else{
				$ids = array(); // Override contents received at first
			}
		} */
		$data = get_backsliders($attendance);
		
		$combine_data = array();
		if(count($data[0]) > 0){
			all_list($data[0], array(), false);
			$combined_data = $combine_data;
		}else{
			$combined_data = array();
		}
		$total_num = count($combined_data);
		
		
		$get_dtStr = $misceObjs->dateTo_string($data[1]->date);
		
		$other_info = array($data[1]->requestTable_name(), $data[1]->id, $get_dtStr[0], $data[1]->type_name, array(0, $total_num, $total_num));
		$each_mem[]["other_info"] = $other_info;
		$each_mem[]["all_recs"] = array($combined_data, $data[0]);
		
		return $each_mem;
		//$each_mem[] = $attendance[1];
	}
	
	function get_backsliders($data){
		global $database;
		global $new_register;
		global $misceObjs;
		
		$page = $new_register->find_by_id($data[1], "id");
		$file_id = $page->id.$page->type_id;
		$grp = member_groupInfo($page->type_id);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		//$thisTrack = $misceObjs->keeping_filename($file_id, $page->date, $page->type_name, false);
		
		//$get_allTracked = $misceObjs->openLog_file("r", $dir[1], $thisTrack);
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		$keeping_arr = array($file_id, $page->date, $grp_name);
		$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
		$get_state = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][1];
		
		$ids = array();
		for($i=0; $i<count($thisKeeping[1]); $i++){
			if($thisKeeping[1][$i] == 1){ // The member has backslidden
				if($get_state[$i] == 1){ // Is the member an active member
					$ids[] = $get_root[$i];
				}
			}
		}
		
		if($data[0] != "0_members" && $data[0] != $page->type_name){
			$grp_ids = some_list($data[0]);
			if(count($grp_ids) > 0){
				$merged = array_merge($ids, $grp_ids);
				$ids = $misceObjs->compare_contents(array(1, 0), $merged, array());
			}else{
				$ids = array(); // Override contents received at first
			}
		}
		
		return array($ids, $page);
	}
	
	function requested_group($type_id){
		global $misceObjs;
		global $each_mem;
		
		$grp = member_groupInfo($type_id);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		
		$each_mem = array($grp->id, $grp->name, $grp_name);
	}
	
	function track_absentees($attendance){
		global $new_member;
		global $new_group_names;
		global $new_register;
		global $misceObjs;
		global $each_mem;
		global $return_mode;
		
		//print_r($attendance);
		$page = $new_register->find_by_id($attendance[2], "id");
		$page->state = $attendance[0]; // 1 track, 0 don't track
		$page->update("id", false);
		
		//$misceObjs->openJSON_file($attendance, array("attendance", "save_fin_data.json"), false);
		$track_data = perform_tracking_operation($attendance);
		
		if($attendance[0] == 0){ // If tracking turned off.
			$file_id = $page->id.$page->type_id;
			$keeping_file = array("attendance", "keeping.json");
			$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
			$keeping_arr = array($file_id, $page->date, $track_data[0]);
			$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);

		
			$congreg_file = array("attendance", "congregation.json");
			$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
			$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $track_data[1])[0][0];
			$ids = array();
			
			
			if(count($thisKeeping) > 0){ // Att. files may not be ready sometimes (for new)
				// If any absentee was found, reset
				for($i=0; $i<count($thisKeeping[1]); $i++){
					if($thisKeeping[1][$i] == 1){
						$ids[] = $get_root[$i];
					}
				}
			}
			$arr = array($ids, array($page->type_id, $page->id), "false", $attendance[3]);
			if(count($ids) > 0){
				clear_tracked($arr);
			}
		}
		categories(array($page->type_name, 0));
		//print_r("We got here right?..");
		$return_mode = "categories";
	}
	
	function perform_tracking_operation($data){
		global $misceObjs;
		
		$grp = member_groupInfo($data[1]);
		
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		
		$t_vals = array($data[0], $data[2], 0);
		$arr = array($t_vals, $congreg_arr);
		activity_tracker($arr, array(0, false));
		activity_tracker($arr, array(2, false));
		
		return array($grp_name, $congreg_arr);
	}
	
	function clear_tracked($attendance){
		global $new_register;
		global $misceObjs;
		
		global $each_mem;
		global $return_mode;
		global $mode;
		
		$page = $new_register->find_by_id($attendance[1][1], "id");
		$file_id = $page->id.$page->type_id;
		$grp = member_groupInfo($page->type_id);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		$keeping_arr = array($file_id, $page->date, $grp_name);
		$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
		
		$t_vals = array($page->state, $page->id, 0);
		$arr = array($t_vals, $congreg_arr);
		activity_tracker($arr, array(2, false));
		
		foreach($attendance[0] as $id){
			if($misceObjs->val_exist($id, $get_root)){
				if($attendance[2] == "true"){ // Take Off Permanently
					$thisKeeping[1][$misceObjs->valIn_arr] = 3;
				}else{
					$thisKeeping[1][$misceObjs->valIn_arr] = 0;
				}
			}
		}
		
		$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
		$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);
		if($attendance[3] == 1){ // We're on the list-pages
			categories(array($page->type_name, $attendance[1][1]));
			$return_mode = "categories";
		}else{ // We're in the pages eg. update, backsliding etc.
			if($mode == "clear_tracked"){
				$arr = array($page->type_name, $attendance[1][1]);
				backsliding($arr);
				$return_mode = "backsliding";
			}
			
			if($mode == "track_abs"){
				get_page($page->id);
				$return_mode = "upd_page";
			}
		}
		//$each_mem[] = $attendance;
	}
	
	function mems_activeness(){
		global $misceObjs;
		global $each_mem;
		
		// When we logout, perform an action
		$directory = array("v", "engine");
		$factory_lgt_actn_file = array($directory, "logout_actions.json");
		$factory_lgt_actn = $misceObjs->openJSON_file("", $factory_lgt_actn_file, true);
		
		if($factory_lgt_actn[0] == 1){
			find_backsliding();
			auto_turnOff();
			
			$factory_lgt_actn[0] = 0;
			$factory_lgt_actn = $misceObjs->openJSON_file($factory_lgt_actn, $factory_lgt_actn_file, false, false);
		}
		
		//$each_mem = $state;
	}
	
	
	
	
	
	
	
	
	
	function months_data($attendance){
		global $database;
		global $new_register;
		global $misceObjs;
		global $each_mem;
		
		//$misceObjs->openJSON_file($attendance, array("attendance", "save_fin_data.json"), false);
		$all_dates = $new_register->find_all();
		$found_yrs = array();
		while($rec = $database->get_selectedResults($all_dates)){
			$year = date("Y", strtotime($rec["date"]));
			if($misceObjs->val_exist_2(0, $year, $found_yrs)[0] == 0){
				$found_yrs[] = $year;
			}
		}
		if(count($found_yrs) == 0){
			$found_yrs[] = date("Y");
		}
		$selected_yr_mnth = array();
		$selected_yr_mnth[] = date("Y");
		$selected_yr_mnth[] = date("m");
		
		$sel_state = $attendance[0][2][1];
		
		if($attendance[1][0] == 0){
			//print_r($sel_state);
			$ret_mnth_data = get_months_data($attendance[0][0], $sel_state);
			$ret_mnth_data = array_reverse($ret_mnth_data); // Reverse is resetting associative to index
			foreach($ret_mnth_data as $data){
			//for($i=0; $i<count($ret_mnth_data); $i++){
			}
		}
		
		if($attendance[1][0] == 1){
			$selected_yr_mnth = array();
			$year = $attendance[0][1][0];
			$month = $attendance[0][1][1];
			if($year == date("Y") && $month > date("m")){
				$month = sprintf("%02d", date("m")); // Precede single digits with 0 eg. 2=02
			}
			$selected_yr_mnth[] = $year;
			$selected_yr_mnth[] = $month;
			
			$ret_mnth_data = get_months_data($attendance[0][0], $sel_state, array($year, $month));
			$ret_mnth_data = array_reverse($ret_mnth_data); // Reverse is resetting associative to index
		}
		
		$sel_pages = array();
		$all_regs = $new_register->findMultiple_by_id($attendance[0][2][1][2], "type_id");
		$ret_num = $database->get_numOFrows($all_regs);
		if($ret_num > 0){
			while($rec = $database->get_selectedResults($all_regs)){
				$sel_pages[] = $rec;
			}
		}
		
		$backslidden = array(array(array(), array()), array(), 1);
		if(count($sel_pages) > 0){
			$get_last_att = get_last_tracked_att(count($sel_pages)-1, $sel_pages);
			$this_index = $get_last_att[0];
			$curr_regData = $get_last_att[1][$this_index];
			
			// Very last
			$backslidden[1] = get_backsliders(array($curr_regData[2], $curr_regData[0]));
			perform_tracking_operation(array($curr_regData[5], $sel_state[2], $curr_regData[0]));
			
			$curr = array();
			$prev = array();
			if($this_index-1 > -1){
				$get_prev_att = get_last_tracked_att($this_index-1, $sel_pages);
				$this_index = $get_prev_att[0];
				$prev_regData = $get_prev_att[1][$this_index];
				
				$prev = get_page($prev_regData[0]);
			}
			if(count($curr_regData) > 0){
				$curr = get_page($curr_regData[0]);
			}
			$backslidden[0][0] = $prev;
			$backslidden[0][1] = $curr;
		}
		
		$dir = array("v", "engine");
		$factory_trck_file = array($dir, "tracking.json");
		$factory_trck = $misceObjs->openJSON_file("", $factory_trck_file, true);
		$backslidden[2] = $factory_trck[2];
		
		
		if($attendance[1][1][0] == 1){ // Call Sheet Printer
			$type = ($attendance[1][1][1] == 1) ? "RECORD SHEET" : "BLANC SHEET";
			$caption = array(strtoupper(sel_label_tab($sel_state)), "ATTENDANCE REGISTER", $type);
			$content = array(array($ret_mnth_data, $backslidden, $attendance), $caption);
			save_att_sheet($content);
		}
		
		$each_mem = array($ret_mnth_data, array($found_yrs, $selected_yr_mnth), $backslidden);
	}
	
	function get_last_tracked_att($n, $data){
		if($n > -1){
			if($data[$n][5] == 1){
				return array($n, $data, true);
			}else{
				return get_last_tracked_att($n-=1, $data);
			}
		}else{
			return array($n, $data, false);
		}
	}
	
	function get_months_data($num_mnths, $sel_state, $yr_mnth=array("", ""), $composer=array(array(), array(array(), ""))){
		global $database;
		global $new_register;
		global $misceObjs;
		
		if($num_mnths > 0){
			$arr_content = array_keys($composer[1]);
			
			if(count($composer[1][0]) > 0){
			}else{ // On the very first iteration
				if($yr_mnth[1] == ""){
					$yr_mnth[1] = date("m");
					$yr_mnth[0] = date("Y");
				}
			}
			$mnth_names = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
			
			$yr_mnth[1] = sprintf("%02d", $yr_mnth[1]); // Precede single digits with 0 eg. 2=02
			
			//$all_pages = $new_register->find_all();
			//print_r($sel_state);
			$all_pages = $new_register->findMultiple_by_id($sel_state[2], "type_id");
			$corr_dates = array();
			$day_allAtt = array();
			while($rec_1 = $database->get_selectedResults($all_pages)){
				//if($sel_state[2] == $rec_1["type_id"]){
					$this_date = strtotime($rec_1["date"]);
					if(date("Y", $this_date) == $yr_mnth[0] && date("m", $this_date) == $yr_mnth[1]){
						//print_r(date("m", strtotime($rec_1["date"])));
						//echo "<br />";
						$this_day = date("d", strtotime($rec_1["date"]));
						
						$formatted_date = $misceObjs->date_supScript($this_day);
						// Be sure not to take multiple att in a single day
						if($misceObjs->val_exist_2(0, $formatted_date, $corr_dates)[0] == 0){
							$corr_dates[] = $formatted_date;
							
							$all_atts = $new_register->find_all();
							$date_string = $misceObjs->dateTo_string($rec_1["date"])[0]; // Stringify date
							$allAtt = array(array($rec_1["date"], $date_string), array());
							// Collect multiple att in each day
							while($rec_2 = $database->get_selectedResults($all_atts)){
								if($rec_2["date"] == $rec_1["date"]){
									$allAtt[1][] = get_page($rec_2["id"]);
								}
							}
							$day_allAtt[] = $allAtt;
						}
					}
				//}
			}
			array_unshift($composer[1][0], array($yr_mnth[1], $mnth_names[$yr_mnth[1]-1], $corr_dates, $day_allAtt));
			$composer[1][1] = $yr_mnth[0];
			$composer[0][$yr_mnth[0]] = $composer[1];
			
			$yr_mnth[1] -= 1;
			if($yr_mnth[1] == 0){
				$composer[1][0] = array();
				$yr_mnth[0] -= 1;
				$yr_mnth[1] = 12;
			}
			$num_mnths -= 1;
			
			return get_months_data($num_mnths, $sel_state, $yr_mnth, $composer);
		}else{
			return $composer[0];
		}
	}
	
	$json = json_encode(array("data"=>$each_mem, "return_mode"=>$return_mode));
	echo $json;
?>