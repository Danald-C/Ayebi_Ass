<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$sms_data = @$_REQUEST['sms_data'];
	$mode = @$_REQUEST['mode'];
	//$sms_data = array(0, "members", "This is our message!");
	//$sms_data = array(array("Test SMS", "This is just a test sms!", array(3, 9), "", 1, 1, 1));
	//$sms_data = array("1","2");
	//$mode = "get_history";
	
	$arr_res = array();
	
	if(isset($mode)){
		if($mode == "pages"){
			sms_pages($sms_data);
			$state = "pages";
		}
		if($mode == "send"){
			send_sms();
			$state = "send";
		}
		if($mode == "set"){
			set_sms($sms_data);
			$state = "set";
		}
		if($mode == "get_default"){ // Return System Custom SMS for Auto Send
			get_default($sms_data);
			$state = "get_default";
		}
		if($mode == "get_sche"){
			sms_get_schedule();
			$state = "get_sche";
		}
		if($mode == "clear_history"){
			clear_sms_history();
			$state = "clear_history";
		}
		if($mode == "get_history"){
			get_sent_sms_history($sms_data);
			$state = "get_history";
		}
		if($mode == "sms_on_off"){
			sms_on_off($sms_data);
			$state = "sms_on_off";
		}
		if($mode == "sms_res"){
			sms_res();
			$state = "sms_res";
		}
	}
	
	
	function sms_res(){
		global $arr_res;
		
		$arr_res = "Congratulations, sms callback worked..";
	}
	
	function sms_pages($sms_data){
		global $misceObjs;
		global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		//$schedule_date = $factory_sms[0][0][$sms_data[0]][$sms_data[1]][4];
		//$date = ($sms_data[2][0] == 1 && $schedule_date == "") ? date("Y-m-d") : $schedule_date;
		$date = ($sms_data[2][0] == 0) ? "" : $sms_data[2][4];
		// Schedule on/off, interval for sending again, message
		// $sms_data[0] Page, $sms_data[1] index
		$factory_sms[0][0][$sms_data[0]][$sms_data[1]] = array($sms_data[2][0], $sms_data[2][1], $sms_data[2][2], $sms_data[2][3], $date);
		$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		
		//$arr_res[] = $sms_data[2][2]."I'm added";
	}
	
	
	function get_default($sms_data){
		global $misceObjs;
		global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		$arr_res = $factory_sms[0][0][$sms_data[0]][$sms_data[1]];
	}
		
		
	function send_sms(){
		global $new_member;
		global $misceObjs;
		global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		$factory_sys_file = array($dir, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		$now_ts = $misceObjs->nowDt_InUnixTS(time());
		
		for($i=0; $i<count($factory_sms[1]); $i++){
			if($factory_sms[1][$i][6] == 1){
				$contacts = array();
				for($j=0; $j<count($factory_sms[1][$i][2]); $j++){
					// Index 4: 0=raw number, 1=id
					// Index 5: 0=sent by system, 1=sent by user
					if($factory_sms[1][$i][4] == 1 && $factory_sms[1][$i][2][$j] != ""){
						$mem_rec = $new_member->find_by_id($factory_sms[1][$i][2][$j], "id");
						//echo $mem_rec->contact_number;
						//echo ", ";
						// Must not be preceded with 00 or +
						// Digits must be 10 minus the preceding zero equals 9
						if(strlen($mem_rec->contact_number) >= 9){
							$contacts[] = "233".$mem_rec->contact_number;
						}
					}
					if($factory_sms[1][$i][4] == 0){
						$contacts[] = "233".$factory_sms[1][$i][2][$j];
					}
				}
				
				if(count($contacts) >= 1){
					//$contacts = implode(',', $contacts);
					$sender = ($factory_sys[2][1] == "") ? "Nkabom Ye" : $factory_sys[2][1];
					if(strlen($factory_sys[2][1]) >= 11){
						$sender = substr($factory_sys[2][1], 0, 10);
					}
					
					//print_r($contacts);
					//echo "<br />";
					
					// VERSION TWO
					$curl = curl_init();
					curl_setopt_array($curl, [
						CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
						CURLOPT_HTTPHEADER => ['api-key: OkFLYmVtaUI4MmVJM09kejI='],
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST',
						CURLOPT_POSTFIELDS => http_build_query([
							'sender' => $sender,
							'message' => strip_tags($factory_sms[1][$i][1]),
							'recipients' => $contacts,
							//'callback_url' => 'https://google.com'
							'callback_url' => 'http://localhost/COP_AgyemanKataDB/core/ajax/async_request_20.php?sms_data=nothing&mode=sms_res'
						]),
					]);
					
					$response = curl_exec($curl);
					curl_close($curl);
					$response = json_decode($response, true);
					// RESPONSE STRUCTURE:
					// Array ( [data] => Array ( [0] => Array ( [id] => caa005da-3ec8-49ab-ba86-96c85a6ef776 [recipient] => 233558244996 ) [1] => Array ( [id] => a09e525d-d243-446e-a29e-9f1cdf042d5d [recipient] => 233274372161 ) ) [status] => success ) 
					//print_r($response);
					if(isset($response["status"])){
						if($response["status"] == "success"){
							//print_r($response["data"][0]["recipient"]);
							
							// Do not repeat an auto send
							$departments = array_keys($factory_sms[0][0]);
							for($k=0; $k<count($departments); $k++){
								$each_depart = $factory_sms[0][0][$departments[$k]];
								if($departments[$k] == $factory_sms[1][$i][0][0] && $factory_sms[1][$i][5] == 0 && $departments[$k] != "birthdays" && $factory_sms[1][$i][6] == 1){
								//if($departments[$k] == $factory_sms[1][$i][0][0] && $factory_sms[1][$i][5] == 0 && $factory_sms[1][$i][6] == 1){
									for($l=0; $l<count($each_depart); $l++){
										$curr_date = date("Y-m-d", $now_ts);
										if($each_depart[$l][0] == 1 && $curr_date >= $each_depart[$l][4]){
											// Set their next schedule date
											$next_sms = ceil(60*60*24) * $each_depart[$l][1];
											$schedule_date = strtotime($each_depart[$l][4]);
											$schedule_date = $schedule_date + $next_sms;
											$each_depart[$l][4] = date("Y-m-d", $schedule_date);
											$factory_sms[0][0][$departments[$k]][$l][4] = $each_depart[$l][4];
										}
									}
								}
							}
							
							$factory_sms[1][$i][6] = 0;
							$factory_sms[1][$i][3] = date("Y-m-d h:s");
							array_unshift($factory_sms[2], $factory_sms[1][$i]);
							
							// First remove all sent in factory_sms[1]
							$factory_sms[1] = clear_array_index(0, array(6), 0, $factory_sms[1]);
							
							$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
						}else{
							if($response["status"] == "error"){
								if(isset($response["data"])){
									for($i=0; $i<count($response["data"]); $i++){
										$id = $response["data"][$i]["id"];
										$recipient = $response["data"][$i]["recipient"];
									}
								}
							}
						}
					}
					
					// VERSION ONE
					/*$curl = curl_init();
					curl_setopt_array($curl, array(
					CURLOPT_URL => 'https://sms.arkesel.com/sms/api?action=send-sms&api_key=OkFLYmVtaUI4MmVJM09kejI=&to='.$contacts.'&from='.$sender.'&sms='.urlencode($factory_sms[1][$i][1]),
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => '',
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 10,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => 'GET', ));
					$response = curl_exec($curl);
					curl_close($curl);
					
					$response = json_decode($response, true);
					if(isset($response["code"]) && $response["code"] == "ok"){
						$factory_sms[1][$i][6] = 0;
						$factory_sms[1][$i][3] = date("Y-m-d h:s");
						$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
					}*/
				}
			}
		}
		$arr_res[0] = $factory_sms[1];
	}
	
	function set_sms($sms_data){
		global $misceObjs;
		global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		//$factory_sms[1][] = array("Test SMS", "This is just a test sms!", array(3, 9), "", 1, 1, 1);
		for($i=0; $i<count($sms_data); $i++){
			//$factory_sms[1][] = $sms_data[$i];
			array_unshift($factory_sms[1], $sms_data[$i]);
		}
		
		$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		//$arr_res = array($factory_sms[1], $sms_data);
	}
	
	function sms_get_schedule(){
		global $database;
		global $new_member;
		global $new_register;
		global $misceObjs;
		global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		$now_ts = $misceObjs->nowDt_InUnixTS(time());
		
		$data_available = false;
		$all_mems = array();
		$all_offed_mems = array();
		$att_pres = array();
		$att_abse = array();
		$att_back = array();
		if($misceObjs->fileExists("0_members.json", "mems_list")){
			$ret_mems = $misceObjs->openLog_file("r", "mems_list", "0_members.json");
			$ret_mems = json_decode($ret_mems[0], true);
			for($i=0; $i<count($ret_mems); $i++){
				if(strlen($ret_mems[$i]["contnum"]) >= 9){
					$all_mems[] = $ret_mems[$i];
				}
			}
			$data_available = true;
		
			$all_offed_mems = $misceObjs->openLog_file("r", "mems_list", "offed_mems.json");
			$all_offed_mems = json_decode($all_offed_mems[0], true);
			$offed_mems = array();
			for($i=0; $i<count($all_offed_mems); $i++){
				if($all_offed_mems[$i]["status"] == 2 && strlen($all_offed_mems[$i]["contnum"]) >= 9){
					$offed_mems[] = $all_offed_mems[$i];
				}
			}
			
			$sql = " select * from register where type_id=0 order by id desc limit 1 ";
			$query = $database->all_Queries($sql);
			while($rec = $database->get_selectedResults($query)){
				$page = $new_register->find_by_id($rec['id'], "id");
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
				
				if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
					$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
					for($i=0; $i<count($thisKeeping[0]); $i++){
						if($get_state[$i] == 1){
							if($thisKeeping[0][$i] == 1){
								for($j=0; $j<count($all_mems); $j++){
									if($all_mems[$j]["id"] == $get_root[$i] && strlen($all_mems[$j]["contnum"]) >= 9){
										$att_pres[] = $all_mems[$j];
									}
								}
							}
							if($thisKeeping[0][$i] == 0){
								for($j=0; $j<count($all_mems); $j++){
									if($all_mems[$j]["id"] == $get_root[$i] && strlen($all_mems[$j]["contnum"]) >= 9){
										$att_abse[] = $all_mems[$j];
									}
								}
							}
						}
					}
					for($i=0; $i<count($thisKeeping[1]); $i++){
						if($get_state[$i] == 1){
							if($thisKeeping[1][$i] == 1){
								for($j=0; $j<count($all_mems); $j++){
									if($all_mems[$j]["id"] == $get_root[$i] && strlen($all_mems[$j]["contnum"]) >= 9){
										$att_back[] = $all_mems[$j];
									}
								}
							}
						}
					}
				}
			}
		}
		
		$tmp_mems_file = array("attendance", "tmp_members.json");
		$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
		$years = array_keys($tmp_mems[0]);
		$contents = array();
		for($i=0; $i<count($years); $i++){
			$all_months = array_keys($tmp_mems[0][$years[$i]]);
			for($j=0; $j<count($all_months); $j++){
				$each_content = array_values($tmp_mems[0][$years[$i]][$all_months[$j]]);
				for($k=0; $k<count($each_content); $k++){
					foreach($each_content[$k] as $content){
						$contents[] = $content;
					}
				}
			}
		}
			
		$departments = array_keys($factory_sms[0][0]);
		$combine_sms = array();
		for($i=0; $i<count($departments); $i++){
			$each_depart = $factory_sms[0][0][$departments[$i]];
			for($j=0; $j<count($each_depart); $j++){
				if($each_depart[$j][0] == 1){
					$sms_data = array();
					if($departments[$i] == "birthdays"){
						if($data_available){
							$subject = "To ".ucfirst($departments[$i]);
							$subject_arr = array($departments[$i], $subject);
							if($each_depart[$j][2] == 1){ // Personalize
								for($k=0; $k<count($all_mems); $k++){
									$date = $all_mems[$k]["dobnum"];
									$blanc_date = false;
									if(date("Y", strtotime($date)) == "0000" || date("Y", strtotime($date)) < 0){
										$blanc_date = true;
									}
									if(!$blanc_date && $all_mems[$k]["birthday"][0][1] == 2){
										$name = $all_mems[$k]["fn"];
										$name .= ($all_mems[$k]["on"] != "") ? " ".$all_mems[$k]["on"] : "";
										$name .= " ".$all_mems[$k]["ln"];
										
										$message = "Dear ".$name;
										$message .= ", ".$each_depart[$j][3];
										
										$bd_sent = (message_sent_already($factory_sms[1], $departments[$i], $all_mems[$k]["id"]) && message_sent_already($factory_sms[2], $departments[$i], $all_mems[$k]["id"])) ? true : false;
										//if(message_sent_already($factory_sms[1], $departments[$i], $all_mems[$k]["id"])){
										if($bd_sent){
											$sms_data[] = array($subject_arr, $message, array($all_mems[$k]["id"]), "", 1, 0, 1);
										}
									}
								}
							}else{
								$ids = array();
								for($k=0; $k<count($all_mems); $k++){
									if($all_mems[$k]["birthday"][0][1] == 2){
										// Message not sent already
										$bd_sent = (message_sent_already($factory_sms[1], $departments[$i], $all_mems[$k]["id"]) && message_sent_already($factory_sms[2], $departments[$i], $all_mems[$k]["id"])) ? true : false;
										//if(message_sent_already($factory_sms[1], $departments[$i], $all_mems[$k]["id"])){
										if($bd_sent){
											$ids[] = $all_mems[$k]["id"];
										}
									}
								}
								
								if(count($ids) > 0){
									$sms_data[] = array($subject_arr, $each_depart[$j][3], $ids, "", 1, 0, 1);
								}
							}
						}
					}elseif($departments[$i] == "tmp_members"){
						$subject = "To Temporary Members";
						$subject_arr = array($departments[$i], $subject);
						if($each_depart[$j][2] == 1){ // Personalize
							for($k=0; $k<count($contents); $k++){
								$name = $contents[$k][0][0];
								$name .= ($contents[$k][0][1] != "") ? " ".$contents[$k][0][1] : "";
								$name .= " ".$contents[$k][0][2];
								
								$message = "Dear ".$name;
								$message .= ", ".$each_depart[$j][3];
								
								$sms_data[] = array($subject_arr, $message, array($contents[$k][1][1]), "", 0, 0, 1);
							}
						}else{
							$ids = array();
							for($k=0; $k<count($contents); $k++){
								//print_r($all_mems[$k]["id"]);
								$ids[] = $contents[$k][1][1];
							}
							$sms_data[] = array($subject_arr, $each_depart[$j][3], $ids, "", 0, 0, 1);
						}
					}else{
						if($data_available){
							$subject = "To Permanent Members";
							$subject_arr = array($departments[$i], $subject);
							$this_mems = $all_mems;
							if($departments[$i] == "deactivated"){
								$subject = "To Non-Existing Members/Backsliders";
								$subject_arr = array($departments[$i], $subject);
								$this_mems = $all_offed_mems;
							}
							if($departments[$i] == "attendance"){
								if($j == 0){
									$subject = "To Attendance: Presentees";
									$this_mems = $att_pres;
								}
								if($j == 1){
									$subject = "To Attendance: Absentees";
									$this_mems = $att_abse;
								}
								if($j == 2){
									$subject = "To Attendance: Backsliding Members";
									$this_mems = $att_back;
								}
								$subject_arr = array($departments[$i], $subject);
							}
							if($each_depart[$j][2] == 1){
								for($k=0; $k<count($this_mems); $k++){
									$name = $this_mems[$k]["fn"];
									$name .= ($this_mems[$k]["on"] != "") ? " ".$this_mems[$k]["on"] : "";
									$name .= " ".$this_mems[$k]["ln"];
									
									$message = "Dear ".$name;
									$message .= ", ".$each_depart[$j][3];
									$sms_data[] = array($subject_arr, $message, array($this_mems[$k]["id"]), "", 1, 0, 1);
								}
							}else{
								$ids = array();
								for($k=0; $k<count($this_mems); $k++){
									$ids[] = $this_mems[$k]["id"];
								}
								$sms_data[] = array($subject_arr, $each_depart[$j][3], $ids, "", 1, 0, 1);
							}
						}
					}
					
					if($departments[$i] == "birthdays"){
						$combine_sms[] = array($departments[$i], $sms_data);
					}else{
						$curr_date = date("Y-m-d", $now_ts);
						if($curr_date >= $each_depart[$j][4] && i_d_c($departments[$i])){
							$combine_sms[] = array($departments[$i], $sms_data);
						}
					}
					
				}
			}
		}
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		$all_progs = $factory_prog;
		
		if(count($all_progs) > 0){
			$prog_sms = array();
			for($i=0; $i<count($all_progs); $i++){
				$index_0 = $all_progs[$i][0];
				$all_prog_duration = $all_progs[$i][1];
				$end_date = $all_prog_duration[1][1];
				$sms_controls = $all_progs[$i][3][0];
				$interval = $sms_controls[1];
				//echo $interval;
				//echo "<br />";
				
				if($sms_controls[0] == 1){
					// Index 0 is parent array to all the days
					for($j=0; $j<count($index_0); $j++){
						$day_data = $index_0[$j][0];
						if(count($day_data) > 0){
							$day_date = strtotime($index_0[$j][2][0][1]);
							$schedule_date = strtotime($index_0[$j][2][2]);
							$curr_date = date("Y-m-d", $now_ts);
							$next_sms = $schedule_date + (ceil(60*60*24) * $interval);
							$next_sms = date("Y-m-d", $next_sms);
							if($curr_date >= date("Y-m-d", $schedule_date) && $curr_date < date("Y-m-d", $day_date)){
								for($k=0; $k<count($day_data); $k++){
									$data = $day_data[$k][0][1];
									$texts = $day_data[$k][0][2][0];
									$subject = "To Program Occupants";
									$subject_arr = array("programs", $subject);
									if(count($data) > 0){
										for($l=0; $l<count($data); $l++){
											if(count($data[$l]) > 0){
												for($m=0; $m<count($data[$l]); $m++){
													$prog_sms[] = array($subject_arr, $texts[$l][$m][1], array($data[$l][$m][2]), "", 0, 0, 1);
												}
												$factory_prog[$i][0][$j][2][2] = $next_sms;
											}
										}
									}
								}
							}
						}
					}
				}
			}
			if(count($prog_sms) >= 1 && i_d_c("programs")){
				set_sms($prog_sms);
			}
		}
		$factory_prog = $misceObjs->openJSON_file($factory_prog, $factory_prog_file, false);
		
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		$combine_subj = array();
		for($i=0; $i<count($combine_sms); $i++){
			// If it's not birthdays & avoid what'subjects' has already been processed
			if($combine_sms[$i][0] != "birthdays" && !$misceObjs->val_exist($combine_sms[$i][0], $combine_subj)){
				for($j=0; $j<count($factory_sms[0][0][$combine_sms[$i][0]]); $j++){
					// Set their next schedule date
					$next_sms = ceil(60*60*24) * $factory_sms[0][0][$combine_sms[$i][0]][$j][1];
					$schedule_date = strtotime($factory_sms[0][0][$combine_sms[$i][0]][$j][4]);
					$schedule_date = $schedule_date + $next_sms;
					$factory_sms[0][0][$combine_sms[$i][0]][$j][4] = date("Y-m-d", $schedule_date);
					$combine_subj[] = $combine_sms[$i][0];
				}
			}
		}
		$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		
		for($i=0; $i<count($combine_sms); $i++){
			set_sms($combine_sms[$i][1]);
		}
	}
	
	function i_d_c($subject){ // Investigate Delivered Consignment
		global $misceObjs;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		$f_s = array(); // Found subject
		foreach($factory_sms[1] as $sms){
			if($sms[0][0] == $subject && $sms[5] == 0){
				$f_s[] = 1;
			}
		}
		
		return (count($f_s) >= 1) ? false : true;
	}
	
	function clear_sms_history(){
		global $misceObjs;
		//global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		$unprocessed = array();
		for($i=0; $i<count($factory_sms[1]); $i++){
			if($factory_sms[1][$i][6] == 1){
				$unprocessed[] = $factory_sms[1][$i];
			}
		}
		
		$processed_num = count($factory_sms[1]) - count($unprocessed);
		if($processed_num >= 2000){
			$factory_sms[1] = (count($unprocessed) >= 1) ? $unprocessed : array();
			$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		}
	}
	
	function get_sent_sms_history($sms_data){
		global $new_member;
		global $misceObjs;
		global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		//$misceObjs->openJSON_file($sms_data, array("attendance", "save_fin_data.json"), false);
		
		// First remove all sent in factory_sms[1]
		$factory_sms[1] = clear_array_index(0, array(6), 0, $factory_sms[1]);
		$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		
		$processed = array();
		
		$index = ($sms_data[0] * 10) - 10; // Offset
		$cnt = 0;
		for($i=$index; $i<count($factory_sms[$sms_data[1]]); $i++){
			if($factory_sms[$sms_data[1]][$i][0][0] != "developer"){
				if($cnt <= 9){ // Always make sure we're within the count of 10
					$sender = "System";
					if($factory_sms[$sms_data[1]][$i][5] > 0){
						$mem_rec = $new_member->find_by_id("id", $factory_sms[$sms_data[1]][$i][5]);
						$sender = $mem_rec->full_name_1();
					}
					
					$date_time = "";
					if(!empty($factory_sms[$sms_data[1]][$i][3])){
						$date = $misceObjs->dateTo_string($factory_sms[$sms_data[1]][$i][3])[1];
						
						$time = date("h:sa", strtotime($factory_sms[$sms_data[1]][$i][3]));
						$date_time = $date." at ".$time;
					}
					
					$processed[] = array($factory_sms[$sms_data[1]][$i], array($sender, $date_time), $i+1);
				}
				$cnt++;
			}
		}
		$offset = ceil(count($factory_sms[$sms_data[1]]) / 10);
		
		$arr_res = array($processed, $offset, $sms_data);
	}
	
	function sms_on_off($sms_data){
		global $misceObjs;
		global $new_session;
		global $arr_res;
		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		
		if($sms_data[1] == 1){
			$this_sms = $factory_sms[2][$sms_data[0]];
			$this_sms[3] = "";
			$this_sms[5] = $new_session->user_id;
			$this_sms[6] = 1;
			
			array_splice($factory_sms[2], $sms_data[0], 1);
			$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
			
			set_sms(array($this_sms));
		}
		
		if($sms_data[1] == 0){
			$this_sms = $factory_sms[1][$sms_data[0]];
			$this_sms[6] = 0;
			
			array_splice($factory_sms[1], $sms_data[0], 1);
			array_unshift($factory_sms[2], $this_sms);
			$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		}
		
		//$arr_res = $factory_sms[2][$sms_data[0]];
	}
	
	function message_sent_already($arr, $subject, $id){
		global $misceObjs;
		
		$process = array();
		
		if(count($arr) > 0){
			for($i=0; $i<count($arr); $i++){
				if($arr[$i][0][0] == $subject){
					if($misceObjs->val_exist($id, $arr[$i][2])){
						$process[] = 0;
					}else{
						$process[] = 1;
					}
				}
			}
		}
		
		if(count($process) > 0){
			if($misceObjs->val_exist(0, $process)){
				return false;
			}else{
				return true;
			}
		}else{
			return true;
		}
	}
	
	$json = json_encode(array("data"=>$arr_res, "state"=>$state));
	echo $json;
?>