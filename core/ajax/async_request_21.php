<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$action = @$_REQUEST['action'];
	$mode = @$_REQUEST['mode'];
	//$action = array("", array("2021-11-28", "2021-11-29"), 0);
	//$action = array(array(array(0, 2, 0, -1, 0), 1), array(array(array(),array(), array(array())), ""), 1);
	//$action = array(array(0, 0, 0, -1, 0), 0, 1);
	//$mode = "prog_set";
	
	$arr_res = array();
	
	if(isset($mode)){
		if($mode == "new"){
			new_program($action);
			//$state = "list";
		}
		if($mode == "list_1"){
			list_program($action);
			$state = "list_1";
		}
		if($mode == "prog_set"){
			program_set($action);
			//$state = "prog_set";
		}
		if($mode == "auto_sms"){
			auto_sms($action);
			$state = "auto_sms";
		}
		if($mode == "send_text"){
			send_text($action);
			$state = "send_text";
		}
	}
	
	
	
	function new_program($action){
		global $misceObjs;
		global $arr_res;
		global $state;
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		
		if($action[2] == 0){
			// New Overall Program Set
			if($action[0][0] == 0){
				$from_date = strtotime($action[1][0]);
				$to_date = strtotime($action[1][1]);
				$days = $misceObjs->date_difference($from_date, $to_date)[2]+1;
				
				$all_days = array();
				for($i=0; $i<$days; $i++){
					$day_num = ceil(60*60*24) * $i;
					$day_date = $from_date+$day_num;
					$day_date = date("Y-m-d", $day_date);
					$day_date_str = $misceObjs->dateTo_string($day_date)[1];
					$schedule_date = $misceObjs->date_add_minus_days(1, "+");
					// Last date: auto sms schedule date
					$all_days[] = array(array(), "", array(array($day_date_str, $day_date), ($i+1), $schedule_date));
				}
				
				$F_d_str = $misceObjs->dateTo_string($action[1][0])[1];
				$T_d_str = $misceObjs->dateTo_string($action[1][1])[1];
				$d_started_str = $misceObjs->dateTo_string(date("Y-m-d"))[1];
				$state = ($action[1][0] >= date("Y-m-d")) ? 1 : 0;
				
				// $action[0][1] Over-All Theme, $action[0][2]: Constrain
				// Auto-SMS[on/off, schedule, personlize], array(0, "3", 0)
				$program = array($all_days, array(array($F_d_str, $action[1][0]), array($T_d_str, $action[1][1]), $days), $action[0][1], array(array(0, "3", 0), $action[0][2]), array($d_started_str, date("Y-m-d")), $state, 0);
				
				
				array_unshift($factory_prog, $program);
				for($i=0; $i<count($factory_prog); $i++){
					$factory_prog[$i][6] = $i;
				}
				
				$factory_prog = $misceObjs->openJSON_file($factory_prog, $factory_prog_file, false);
			}
			
			// Remove Overall Program Set
			if($action[0][0] == 1){
				for($i=0; $i<count($action[0][1]); $i++){
					for($j=0; $j<count($factory_prog); $j++){
						if($action[0][1][$i] == $factory_prog[$j][6]){
							array_splice($factory_prog, $j, 1);
						}
					}
				}
				for($i=0; $i<count($factory_prog); $i++){
					$factory_prog[$i][6] = $i;
				}
				$factory_prog = $misceObjs->openJSON_file($factory_prog, $factory_prog_file, false);
			
			}
			$arr_res = processFor_output();
			
			$state = "list_1";
		}
		
		if($action[2] == 1){
			$indexes = $action[0][0];
			// Program Set: $factory_prog[$indexes[0]]
			// Index 0: $factory_prog[$indexes[0]][0]
			// Day: $factory_prog[$indexes[0]][0][$indexes[1]]
			// Day Data: $factory_prog[$indexes[0]][0][$indexes[1]][0]
			// Day Theme: $factory_prog[$indexes[0]][0][$indexes[1]][1]
			// Sel Prog: $factory_prog[$indexes[0]][0][$indexes[1]][0][$indexes[2]]
			// Sel Prog Data: $factory_prog[$indexes[0]][0][$indexes[1]][0][$indexes[2]][0]
			// Sel Prog Name: $factory_prog[$indexes[0]][0][$indexes[1]][0][$indexes[2]][1]
			// Sel Activity Row: $factory_prog[$indexes[0]][0][$indexes[1]][0][$indexes[2]][0][0]
			// Sel Data Row: $factory_prog[$indexes[0]][0][$indexes[1]][0][$indexes[2]][0][1]
			
				$inspect = array();
			// Save New Day Program
			if($action[0][1] == 0){
				$data = $action[1][0];
				// For new programs, activity data is an empty array
				// JavaScript does not deliver empty arrays
				// So Fix.
				// Activity & Data counts to 2
				// Less than 2 means activity data is missing
				
				//if($factory_prog[$indexes[0]][3][1] == 1){
					for($i=0; $i<count($action[1][1]); $i++){
						// Each Day: $action[1][1][$i]
						// Day Data: $action[1][1][$i][0]
						if(count($action[1][1][$i][0]) == 1 && $action[1][1][$i][0][0] == ""){
							$action[1][1][$i][0] = array();
						}else{
							for($j=0; $j<count($action[1][1][$i][0]); $j++){
								// Each Prog: $action[1][1][$i][0][$j]
								// Prog Data: $action[1][1][$i][0][$j][0], [1]'name/desc'
								for($k=0; $k<count($action[1][1][$i][0][$j][0][0]); $k++){
									$act_len = $action[1][1][$i][0][$j][0][1][$k];
									if(count($act_len) == 1 && $act_len[0] == ""){
										$action[1][1][$i][0][$j][0][1][$k] = array();
										$action[1][1][$i][0][$j][0][2][0][$k] = array();
									}
								}
							}
						}
					}
					$factory_prog[$indexes[0]][0] = $action[1][1];
				//}
			}
			
			// Change Existing Day Program
			if($action[0][1] == 1){
				$data = $action[1][0];
				/*for($i=0; $i<count($data[0][0]); $i++){
					// JavaScript occupies empty arrays with empty strings
					// Clear the empty strings
					//if(count($action[1][0][1][$i]) == 1 && $action[1][0][1][$i][0] == ""){
					if(count($data[0][1][$i]) == 1 && $data[0][1][$i][0] == ""){
						$data[0][1][$i] = array(); // Data
						$data[0][2][0][$i] = array(); // SMS Texts
					}
				}*/
				
				//if($factory_prog[$indexes[0]][3][1] == 1){
					for($i=0; $i<count($action[1][1]); $i++){
						// Each Day: $action[1][1][$i]
						// Day Data: $action[1][1][$i][0]
						if(count($action[1][1][$i][0]) == 1 && $action[1][1][$i][0][0] == ""){
							$action[1][1][$i][0] = array();
						}else{
							for($j=0; $j<count($action[1][1][$i][0]); $j++){
								// Each Prog: $action[1][1][$i][0][$j]
								// Prog Data: $action[1][1][$i][0][$j][0], [1]'name/desc'
								for($k=0; $k<count($action[1][1][$i][0][$j][0][0]); $k++){
									$act_len = $action[1][1][$i][0][$j][0][1][$k];
									if(count($act_len) == 1 && $act_len[0] == ""){
										$action[1][1][$i][0][$j][0][1][$k] = array();
										$action[1][1][$i][0][$j][0][2][0][$k] = array();
									}
								}
							}
						}
					}
					$factory_prog[$indexes[0]][0] = $action[1][1];
				//}
			}
			// Remove Existing Day Program
			if($action[0][1] == 2){
				array_splice($factory_prog[$indexes[0]][0][$indexes[1]][0], $indexes[2], 1);
			}
			// Change Overall & Day Theme
			if($action[0][1] == 3){
				$factory_prog[$indexes[0]][2] = $action[1][0];
				$factory_prog[$indexes[0]][0][$indexes[1]][1] = $action[1][1];
			}
			$factory_prog = $misceObjs->openJSON_file($factory_prog, $factory_prog_file, false);
			
			//$arr_res = $factory_prog[$indexes[0]][0];
			//$arr_res = array($factory_prog[$indexes[0]][0], $inspect);
			//$state = "list_2";
		}
	}
	
	function list_program($action){
		global $arr_res;
		
		//$arr_res = $factory_prog[0];
		$arr_res = processFor_output();
	}
	
	function program_set($action){
		global $misceObjs;
		global $arr_res;
		global $state;
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		//$all_progs = $factory_prog[0];
		$all_progs = $factory_prog;
		//$sms_controls = $factory_prog[1];
		
		$indexes = $action[0];
		if($action[2] == 0){
			$arr_res = $all_progs[$indexes[0]];
			//$arr_res = array($all_progs[$indexes[0]], $collect_all_days);
			$state = "prog_set";
		}
		
		if($action[2] == 1){
			$arr_res = get_sel_gen_info($indexes);
			$state = ($action[1] == 1) ? "active_prog" : "req_data";
		}
		//print_r($arr_res[0][0][1]);
	}
	
	function get_sel_gen_info($indexes){
		global $misceObjs;
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		$all_progs = $factory_prog;
		
		$directory = array("v", "engine");
		$factory_sys_file = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		//$overall_theme = $all_progs[$indexes[0]][2];
		//$gen_controls = $all_progs[$indexes[0]][3];
		//$arr_res = $all_progs[$indexes[0]][0][$indexes[1]][0][$indexes[2]];
		//$day_theme = $all_progs[$indexes[0]][0][$indexes[1]][1];
		//$day_and_date = $all_progs[$indexes[0]][0][$indexes[1]][2];
		//$day = $all_progs[$indexes[0]][0][$indexes[1]][2][1];
		$date = strip_tags($all_progs[$indexes[0]][0][$indexes[1]][2][0][0]);
		$all_progs[$indexes[0]][0][$indexes[1]][2][0][0] = $date;
		//$day_and_date = array($date, $day);
		//$day_prog = $all_progs[$indexes[0]][0][$indexes[1]][0][$indexes[2]];
		$prog_set = $all_progs[$indexes[0]];
		
		//return array(array($overall_theme, $gen_controls), array($day_theme, $day_and_date, $day_prog, $factory_sys[2][1]));
		return array($prog_set, $factory_sys[2][1]);
	}
	
	function processFor_output(){
		global $misceObjs;
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		//$all_progs = $factory_prog[0];
		$all_progs = $factory_prog;
		
		$now = $misceObjs->nowDt_InUnixTS(time());
		
		// Past 3, Upcoming 2, Tomorrow/Yesterday 1, Today 0
		$data = array();
		for($i=0; $i<count($all_progs); $i++){
			$now_state = 0;
			$start_time = strtotime($all_progs[$i][1][0][1]);
			$end_time = strtotime($all_progs[$i][1][1][1]);
			$up_one = ceil(60*60*24) * 1;
			//print_r(date("Y-m-d", $start_time+$up_one));
			
			// Are the Start & the End the same?
			//if(date("Y-m-d", $start_time) == date("Y-m-d", $end_time)){
			//}else{
				if(date("Y-m-d", $now+$up_one) < date("Y-m-d", $start_time)){
					$now_state = 2;
				}
				if(date("Y-m-d", $now+$up_one) == date("Y-m-d", $start_time)){
					$now_state = 1;
				}
				if(date("Y-m-d", $now-$up_one) == date("Y-m-d", $end_time)){
					$now_state = 1;
				}
				if(date("Y-m-d", $now-$up_one) > date("Y-m-d", $end_time)){
					$now_state = 3;
				}
			//}
			$data[] = array($all_progs[$i], $now_state);
		}
		
		return $data;
	}
	
	// Auto SMS Controls
	function auto_sms($action){
		global $misceObjs;
		global $arr_res;
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		
		$indexes = $action[0][0];
		
		//$factory_prog[$indexes[0]][3][0] = $action[1];
		$factory_prog[$indexes[0]][3][0] = array($action[1][0], $action[1][1], $action[1][2]);
		$get_dates = array();
		for($i=0; $i<count($factory_prog[$indexes[0]][0]); $i++){
			$get_dates[] = $factory_prog[$indexes[0]][0][$i][2][2];
			$factory_prog[$indexes[0]][0][$i][2][2] = $action[1][3];
		}
		$factory_prog = $misceObjs->openJSON_file($factory_prog, $factory_prog_file, false);
		
		//$arr_res = $get_dates;
	}
	
	function send_text($action){
		global $new_session;
		global $misceObjs;
		global $arr_res;
		
		if($action[1] == 1){
			
		}
			//$col_data = array();
		if($action[1] == 2){
			$dir = array("v", "engine");
			$factory_sms_file = array($dir, "sms.json");
			$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
			
			for($i=0; $i<count($action[0][0]); $i++){
				//$col_data[] = $action[0][1][$i];
				$set_sms = array(array("programs", "To Program Occupants"), $action[0][1][$i][1], array($action[0][0][$i][2]), "", 0, $new_session->user_id, 1);
				array_unshift($factory_sms[1], $set_sms);
			}
			$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		}
		if($action[1] == 3){
			
		}
		//$arr_res = $col_data;
	}
	
	$json = json_encode(array("data"=>$arr_res, "state"=>$state));
	echo $json;
?>