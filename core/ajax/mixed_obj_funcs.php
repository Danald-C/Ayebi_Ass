<?php
	# user_backup() method.
	# Backup of user log-in details
	function user_backup($id, $uname="", $pass="", $mode){
		global $misceObjs;
		
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$name = "{$uname} => {$pass}";
		
		if($mode == "add"){
			$factory[6][0][] = $id;
			$factory[6][1][] = $name;
		}
		if($mode == "update"){
			if($misceObjs->val_exist($id, $factory[6][0])){
				$factory[6][1][$misceObjs->valIn_arr] = $name;
			}
		}
		if($mode == "remove"){
			if($misceObjs->val_exist($id, $factory[6][0])){
				array_splice($factory[6][0], $misceObjs->valIn_arr, 1);
				array_splice($factory[6][1], $misceObjs->valIn_arr, 1);
			}
		}
		$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);
	}
	
	function prep_page($mode, $data=array()){
		global $new_session;
		
		if($mode == 1){
			if(!$new_session->is_logged_in()){
				$new_session->unset_loggedInUser();
				redirect_to("user.php");
			}else{
				if(daily_data_onSess()){
					$new_session->message(successANDfailed_messages("A new Session has been established & new Environment prepared for work.", ""));
					redirect_to($_SERVER["PHP_SELF"]."?sm=true");
				}
			}
		}
		
		if($mode == 2){
			if($new_session->su == 0 && $new_session->user_id != 1){
				redirect_to("index.php");
			}
		}
		
		if($mode == 3){
			# SOFTWARE ENGINES
			auto_sr_engine();
			auto_update_engine(0);
		}
		
		if($mode == 4){ // For finance
			$u_found = 0;
			for($i=0; $i<count($data); $i++){
				if($data[$i] == $new_session->user_id){
					$u_found = 1;
				}
			}
			
			if($u_found == 0 && $new_session->user_id != 1){
				redirect_to("index.php");
			}
		}
	}
	
	function daily_data_onSess(){
		global $misceObjs;
		
		$dir = array("v", "engine");
		$factory_sys_file = array($dir, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		$state = false;
		if(date("d") > date("d", $factory_sys[3][0])){
			all_fs_backup(0);
			all_fs_backup(1);
			
			saveMember_list_data(false);
			offedMember_list_data(false);
			
			saveMember_list_data(true);
			offedMember_list_data(true);
			
			$factory_sys[3][0] = $misceObjs->nowDt_InUnixTS(time());
			$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
			$state = true;
		}
		
		return $state;
	}
	
	function system_root($this_root){
		global $misceObjs;
		
		$dir = array("v", "engine");
		$factory_file = array($dir, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		if($factory[0] == "" || $factory[0] != $this_root){
			//print_r($factory[0]);
			$factory[0] = $this_root;
			$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);
		}
		
		return $this_root;
	}
	
	# $n must be declared 0
	# $indexes can be array(3, 3, 2)
	# Each number is an index in $arr eg. $arr[$n][3][3][2] NB: index can be an array/int
	# When a value is found on the last index (2), compare it with $val
	# When values are the same, delete it's parent array $arr[$n]
	function clear_array_index($n, $indexes, $val, $arr){
		if($n < count($arr)){
			//for($i=0; $i<count($arr); $i++){
				/*echo $n;
				echo "<br />";
				echo count($arr);
				echo "<br />";
				echo "<br />";*/
				$arr_val = build_indexes(0, $indexes, $val, $arr[$n]);
				if($arr_val == $val){
					array_splice($arr, $n, 1);
					$n = 0;
					//break;
				}else{
					$n += 1;
				}
			//}
			return clear_array_index($n, $indexes, $val, $arr);
		}else{
			return $arr;
		}
	}
	function build_indexes($n, $indexes, $val, $arr){
		if($n < count($indexes)){
			//print_r($arr);
			//echo "<br />";
			//echo $indexes[$n];
			if(is_array($indexes[$n])){
				$new_indexes = array();
				for($i=$n+1; $i<count($indexes); $i++){
					$new_indexes[] = $indexes[$i];
				}
				for($i=0; $i<count($indexes[$n]); $i++){
					clear_array_index(0, $new_indexes, $val, $arr[$indexes[$n][$i]]);
				}
			}else{
				$new_arr = $arr[$indexes[$n]];
			}
			
			return build_indexes($n+=1, $indexes, $val, $new_arr);
		}else{
			return $arr;
		}
	}
	
	function restore_db(){
		global $database;
		global $misceObjs;
		
		$misceObjs->request_dir("backups");
		
		$factory_sys = $misceObjs->openJSON_file("", array($directory, "system.json"), true);
		// Get sql file name
		$index = count($factory_sys[8][2][1])-1;
		$full_dir = $misceObjs->get_dir_1.DS.$factory_sys[8][2][1][$index];
		
		$entry = "";
		$lines = file($full_dir);
		foreach($lines as $line){
			if(substr($line, 0, 2) == '--' || $line == ''){
				continue;
			}
			$entry .= $line;
			if(substr(trim($line), -1, 1) == ';'){
				$database->request_conn()->query($entry);
				$entry = '';
			}
		}
	}
	
	function installation_s_default(){
		$start_date = new DateTime('now');
		$end_date = clone $start_date;
		$renewed_date = clone $start_date;
		$prompt_date = clone $start_date;
		$duration = "3M";
		
		$interval = new DateInterval('P'.$duration);
		
		$end_date = clone $start_date;
		$end_date->add($interval);
		
		$prompt_period = $start_date->diff($end_date);
		$all_days = $prompt_period->format('%R%a days');
		$all_days = intval($all_days);
		$prompt_period = $all_days;
		
		$all_days = ceil(intval($prompt_period)/2);
		$renewed_period = ceil($prompt_period/4);
		
		$renewed_period = $prompt_period."D";
		$interval = new DateInterval('P'.$renewed_period);
		$renewed_date->add($interval);
		
		$prompt_period = $all_days."D";
		$interval = new DateInterval('P'.$prompt_period);
		$prompt_date->add($interval);
		
		$data_set = v_processor(0);
		$s_d = array($start_date->getTimestamp(), $renewed_date->getTimestamp(), $prompt_date->getTimestamp(), $end_date->getTimestamp(), 0, array($data_set[0], $data_set[1], $data_set[2], $data_set[3], $data_set[4]));
		
		return $s_d;
	}
	
	function set_up(){
		global $database;
		global $new_session;
		global $new_member;
		global $new_img;
		global $new_user;
		global $misceObjs;
		
		$mem = $new_member->find_by_id(1, "id");
		$all_rec = $new_member->find_all();
		if(!isset($mem->id) || $database->get_numOFrows($all_rec) == 0){
		//if(!isset($mem->id)){
			$sql = "ALTER TABLE `members` DROP id";
			$database->all_Queries($sql);
			$sql = "ALTER TABLE `members` ADD `id` INT NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`)";
			$database->all_Queries($sql);
			
			$new_member->firstname = "David";
			$new_member->lastname = "Danquah";
			$new_member->create(false);
			
			$get_data = get_db_data();
			$new_img->member_id = $get_data[4];
			$new_img->create(false);
			
			$new_user->member_id = $get_data[4];
			$new_user->username = $get_data[5];
			$new_user->password = sha1($get_data[6]);
			$new_user->su = $get_data[4];
			$new_user->create(false);
		}
		
		
		$profile_pic_dir = ROOT_PATH.DS."home".DS."_profileImages";
		if(!$misceObjs->dirExists($profile_pic_dir, false)){
			mkdir($profile_pic_dir, 0744, true);
			mkdir($profile_pic_dir.DS."cropped", 0744, true);
			mkdir($profile_pic_dir.DS."original", 0744, true);
		}
		
		if(!$misceObjs->dirExists(PLUGINS_FOLDER, false)){
			//echo "Ok, dir not found!!";
			mkdir($misceObjs->plugins_path(), 0744, true);
		}
		$plug_children = array("_profileImages", "attendance", "backups", "membership_data", "notes", "subscription", "updates", "basic_info", "versions_bu");
		for($i=0; $i<count($plug_children); $i++){
			if(!$misceObjs->dirExists(PLUGINS_FOLDER.DS.$plug_children[$i], false)){
				if($plug_children[$i] == "_profileImages"){
					mkdir(PLUGINS_FOLDER.DS.$plug_children[$i].DS."cropped", 0744, true);
					mkdir(PLUGINS_FOLDER.DS.$plug_children[$i].DS."original", 0744, true);
				}else{
					mkdir(PLUGINS_FOLDER.DS.$plug_children[$i], 0744, true);
				}
			}
		}
		
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		//	&&&&&&&&&&&&&&&	MANAGE SYSTEM INFO FILE	&&&&&&&&&&&&&&&&	//
		$directory = array("v", "engine");
		$misceObjs->request_dir($directory);
		$full_path = $misceObjs->get_dir_1.DS;
		
		if(!$misceObjs->fileExists("system.json", $directory)){
			
			// THIS IS THE SYSTEM FILE STRUCTURE
			
			# Existing names for each index
			// array(0=>"root_f", 1=>soft_info["soft_name", "client_name", "registered_date"], 2=>sys_text["org_name", "div_name", "bottom_b_text"], 3=>track_logout&db_backup[0'track_logout', 0'db_backup'], 4=>sys_pic_info["file_name", 0'file_size', "file_type", "large_i_n", "small_i_n", 0'img_av'], 5=>"subscription", 6=>users_backup[ids[], unames[]], 7=>system-logo[0'active-i', "original", "default", 0'visible'], 8=>auto_funcs_details[updates[dates[], update_ids[]], subscriptions[dates[], subsc_ids[]], backups[dates[], backup_ids[]]])
			
			$sys_file = array("", array("Nkabom Ye", "", date("Y-m-d h:ia"), 1), array("", "", ""), array(0, 0), array("", 0, "", "", "", 0), installation_s_default(), array(array(), array()), array(2, "logo-original.png", "logo-default.png", 1), array(array(array(date("Y-m-d h:ia")), array("Nkb-Ye-23-5-0627")), array(array(), array()), array(array(), array())));
			
			$sys_file = json_encode($sys_file);
			$misceObjs->log_file("w", $sys_file, $directory, "bu_system.json");
			$misceObjs->log_file("w", $sys_file, $directory, "system.json");
		}else{
			$factory_sys_file = array($directory, "system.json");
			$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
			//if(!isset($get_content[0])){
			if(!isset($factory_sys[0])){
				$from = $full_path."bu_system.json";
				$to = $full_path."system.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
		}
		
		$now = $misceObjs->nowDt_InUnixTS(time());
		$arr = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $arr, true);
		if($factory_sys[1][1] == ""){
			$factory_sys[1][1] = $now;
			$factory_sys = $misceObjs->openJSON_file($factory_sys, $arr, false, false);
		}
		
		if(!$misceObjs->fileExists("tracking.json", $directory)){
			$sys_file = json_encode(array(0, "", 2, 1));
			$misceObjs->log_file("w", $sys_file, $directory, "bu_tracking.json");
			$misceObjs->log_file("w", $sys_file, $directory, "tracking.json");
		}else{
			$factory_trk_file = array($directory, "tracking.json");
			$factory_trk = $misceObjs->openJSON_file("", $factory_trk_file, true);
			//if(!isset($get_content[0])){
			if(!isset($factory_trk[0])){
				$from = $full_path."bu_tracking.json";
				$to = $full_path."tracking.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
		}
		
		$arr = array($directory, "action_state.json");
		$action_state = $misceObjs->openJSON_file("", $arr, true);
		$backup_state = false;
		$log_backed_up = array();
		//if($action_state[1] == 1 && $action_state[2] == 0){
			$plug_dirs = array("attendance", "notes");
			for($i=0; $i<count($plug_dirs); $i++){
				$comp_dirs = $misceObjs->composePath_dirContents(0, $plug_dirs[$i]);
				if(count($comp_dirs) >= 1){
					for($j=0; $j<count($comp_dirs[1]); $j++){
						$from = $comp_dirs[2][$j];
						$to = $misceObjs->get_dir_1.DS.$comp_dirs[1][$j];
						
						$this_file = $misceObjs->openLog_file("r", $misceObjs->get_dir_1, $comp_dirs[1][$j], false);
						if(!isset($this_file[0]) && $misceObjs->fileExists($comp_dirs[1][$j], $misceObjs->get_dir_2, false)){
							//copy($from, $to);
							$misceObjs->do_copy_f($from, $to);
							$backup_state = true;
						}else{
							// THE FILE EXIST BUT DATA CANNOT BE READ
							$this_file = json_decode($this_file[0], true);
							if($misceObjs->fileExists($comp_dirs[1][$j], $misceObjs->get_dir_1, false) && $misceObjs->fileExists($comp_dirs[1][$j], $misceObjs->get_dir_2, false) && !isset($this_file)){
								//copy($from, $to);
								$misceObjs->do_copy_f($from, $to);
								$backup_state = true;
							}
						}
					}
				}
			}
			//$misceObjs->action_state(false, 1);
			
			if($backup_state){
				restore_db();
				$new_session->message(successANDfailed_messages("System has restored itself to a previous working state due to an error that occurred.", ""));
				redirect_to($_SERVER['PHP_SELF']."?sm=true");
			}
		//}
		if($action_state[0] == 1){
			restore_db();
			$misceObjs->action_state(false);
			
			$new_session->message(successANDfailed_messages("System has restored itself to a previous working state due to an error that occurred.", ""));
			redirect_to($_SERVER['PHP_SELF']."?sm=true");
		}
		
		
		/////////////////////////////////////////////////////////////
		//	SMS
		if(!$misceObjs->fileExists("sms.json", $directory)){
			$sys_file = json_encode(array(array(array()),array(),array()));
			$misceObjs->log_file("w", $sys_file, $directory, "bu_sms.json");
			$misceObjs->log_file("w", $sys_file, $directory, "sms.json");
		}else{
			$factory_sms_file = array($directory, "sms.json");
			$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
			//if(!isset($get_content[0])){
			if(!isset($factory_sms[0])){
				$from = $full_path."bu_sms.json";
				$to = $full_path."sms.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
		}
		$factory_sms_file = array($directory, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		/*if(!isset($factory_sms[0][0])){
			$factory_sms[0][] = array();
		}*/
		$mem_def_sms = "G";
		$tmp_mem_def_sms = "W";
		$att_present_def_sms = "I";
		$att_absent_def_sms = "W";
		$att_bs_def_sms = "Y";
		$birthday_def_sms = "H";
		$deactivated_def_sms = "W";
		if($factory_sys[2][1] != ""){
			$mem_def_sms = "From ".$factory_sys[2][1]."; g";
			$tmp_mem_def_sms = "From ".$factory_sys[2][1]."; w";
			$att_present_def_sms = "From ".$factory_sys[2][1]."; i";
			$att_absent_def_sms = "From ".$factory_sys[2][1]."; w";
			$att_bs_def_sms = "From ".$factory_sys[2][1]."; y";
			$birthday_def_sms = "From ".$factory_sys[2][1]."; h";
			$deactivated_def_sms = "From ".$factory_sys[2][1]."; w";
		}
		$mem_def_sms .= "reetings to you. We hope you're in good health...";
		$tmp_mem_def_sms .= "e were very happy to see you & would love to see you in our next meeting...";
		$att_present_def_sms .= "t was nice seeing you at our last gathering, we'd be happy to see you again...";
		$att_absent_def_sms .= "e missed you at our last gathering, we hope you're in good health & would love to see you next time...";
		$att_bs_def_sms .= "ou have been absent in a number of meetings, we hope you're in good health & would love to see you next time...";
		$birthday_def_sms .= "appy BIRTHDAY to you, may you live to see many more of today. HURRAY! AMEN!...";
		$deactivated_def_sms .= "e haven't seen you in a very very long time, but would love to see you soon...";
		
		// STEP 1
		$duration = 7;
		if(!isset($factory_sms[0][0]["members"])){
			$all_keys = array_keys($factory_sms[0][0]);
			$offset = $misceObjs->inbetween_index(0, "members", $all_keys);
			$factory_sms[0][0] = $misceObjs->splice_assoc_array_insert($factory_sms[0][0], array("members" => array(array(1, $duration, 1, "", ""))), $offset);
		}
		if(!isset($factory_sms[0][0]["tmp_members"])){
			$all_keys = array_keys($factory_sms[0][0]);
			$offset = $misceObjs->inbetween_index(0, "tmp_members", $all_keys);
			$factory_sms[0][0] = $misceObjs->splice_assoc_array_insert($factory_sms[0][0], array("tmp_members" => array(array(0, 7, 0, "", ""))), $offset);
		}
		if(!isset($factory_sms[0][0]["attendance"])){
			$all_keys = array_keys($factory_sms[0][0]);
			$offset = $misceObjs->inbetween_index(0, "attendance", $all_keys);
			$factory_sms[0][0] = $misceObjs->splice_assoc_array_insert($factory_sms[0][0], array("attendance" => array(array(0, 7, 0, "", ""), array(0, 1, 0, "", ""), array(0, 1, 0, "", ""))), $offset);
		}
		if(!isset($factory_sms[0][0]["birthdays"])){
			$all_keys = array_keys($factory_sms[0][0]);
			$offset = $misceObjs->inbetween_index(0, "birthdays", $all_keys);
			$factory_sms[0][0] = $misceObjs->splice_assoc_array_insert($factory_sms[0][0], array("birthdays" => array(array(1, 7, 1, "", ""))), $offset);
		}
		if(!isset($factory_sms[0][0]["deactivated"])){
			$all_keys = array_keys($factory_sms[0][0]);
			$offset = $misceObjs->inbetween_index(0, "deactivated", $all_keys);
			$factory_sms[0][0] = $misceObjs->splice_assoc_array_insert($factory_sms[0][0], array("deactivated" => array(array(0, 7, 0, "", ""))), $offset);
		}
		
		if($factory_sms[0][0]["members"][0][3] == ""){
			$factory_sms[0][0]["members"][0][3] = $mem_def_sms;
		}
		if($factory_sms[0][0]["tmp_members"][0][3] == ""){
			$factory_sms[0][0]["tmp_members"][0][3] = $tmp_mem_def_sms;
		}
		if($factory_sms[0][0]["attendance"][0][3] == ""){
			$factory_sms[0][0]["attendance"][0][3] = $att_present_def_sms;
		}
		if($factory_sms[0][0]["attendance"][1][3] == ""){
			$factory_sms[0][0]["attendance"][1][3] = $att_absent_def_sms;
		}
		if($factory_sms[0][0]["attendance"][2][3] == ""){
			$factory_sms[0][0]["attendance"][2][3] = $att_bs_def_sms;
		}
		if($factory_sms[0][0]["birthdays"][0][3] == ""){
			$factory_sms[0][0]["birthdays"][0][3] = $birthday_def_sms;
		}
		if($factory_sms[0][0]["deactivated"][0][3] == ""){
			$factory_sms[0][0]["deactivated"][0][3] = $deactivated_def_sms;
		}
		
		//$factory_sms[0][0]["assoc_name_here"][] = array(0, 1, ""); // To add more
		$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		
		//$due_date = ceil(60*60*24) * $duration;
		$due_date = ceil(60*60*24) * 1;
		if($factory_sms[0][0]["members"][0][4] == ""){
			$factory_sms[0][0]["members"][0][4] = date("Y-m-d", time()+$due_date);
			$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		}
		//////////////////////////////////////////////////////////////////////
		
		
		if(!$misceObjs->fileExists("user_history.json", $directory)){
			$sys_file = json_encode(array());
			$misceObjs->log_file("w", $sys_file, $directory, "bu_user_history.json");
			$misceObjs->log_file("w", $sys_file, $directory, "user_history.json");
		}else{
			$factory_uhsty_file = array($directory, "user_history.json");
			$factory_uhsty = $misceObjs->openJSON_file("", $factory_uhsty_file, true);
			//if(!isset($get_content[0])){
			if(!isset($factory_uhsty[0])){
				$from = $full_path."bu_user_history.json";
				$to = $full_path."user_history.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
		}
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		
		
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		//	&&&&&&	CREATE A FILE FOR TRACKING OF MEMBERS ONLY	&&&&&&	//
		// Get paths to attendance
		$all_rec = $new_member->find_all();
		$get_mems = array();
		$set_state = array();
		$set_extra_data = array();
		while($rec = $database->get_associativeResults($all_rec)){
			if($rec['id'] != 1){
				$get_mems[] = $rec['id'];
				$set_state[] = $rec['status'];
				$set_extra_data[] = array(1, date("Y-m-d"), 0);
			}
		}
		
		$grp = $new_member->default_info();
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		
	
		// Save
		$this_name = $misceObjs->compose_name($grp->id, $grp->created_on, $grp_name);
		$file_groups = array();
		if(!$misceObjs->fileExists("congregation.json", "attendance")){
			$file_groups[$this_name][0][] = $get_mems;
			$file_groups[$this_name][0][] = $set_state;
			$file_groups[$this_name][0][] = array($set_extra_data);
			$file_groups[$this_name][1] = array(array(), array());
			
			$arr = array("attendance", "congregation.json");
			$add_body = (count($file_groups) > 0) ? true : false;
			if($add_body){
				$congregation = $misceObjs->openJSON_file(array($file_groups), $arr, false);
			}else{
				$congregation = $misceObjs->openJSON_file($file_groups, $arr, false);
			}
		}
		// Save
		if(!$misceObjs->fileExists("keeping.json", "attendance")){
			$arr = array("attendance", "keeping.json");
			$keeping = $misceObjs->openJSON_file(array(), $arr, false);
		}
		if(!$misceObjs->fileExists("keeping_tmp_data.json", "attendance")){
			$arr = array("attendance", "keeping_tmp_data.json");
			$k_t_data = array(array(0, 0), 0, array());
			$k_t_data = $misceObjs->openJSON_file($k_t_data, $arr, false, false);
		}
		if(!$misceObjs->fileExists("tmp_members.json", "attendance")){
			$arr = array("attendance", "tmp_members.json");
			$tmp_mems = $misceObjs->openJSON_file(array(array()), $arr, false);
		}
		if(!$misceObjs->fileExists("programs.json", "attendance")){
			$arr = array("attendance", "programs.json");
			$programs = $misceObjs->openJSON_file(array(), $arr, false);
		}
		
		$arr = $misceObjs->get_enc_fn("attendance", "finance");
		if(!$misceObjs->fileExists($arr[1], $arr[0])){ // Finance
			# Index 0: (type_data, type_count[0'count', id_set[]], type_extra_info[denomination_preset[]])
			# Index 1: ({Main Data; Categorized in Year, Month, Day})
			# Index 2: (Temporary data to be added to Main Data)/(Extra Info Set)
			# Index 0 - 2 - 0: (Denominations preset)
			# Index 1 - 0: Assoc container
			# Index 2 - 0: Main_Data_Identifier_Info[0'count', id_set[]]
			# Index 2 - 1: Users
			$data = array(array(array(), array(0, array()), array(array())), array(array()), array(array(0, array()), array()));
			$finance = $misceObjs->openJSON_file($data, $arr, false);
		}else{
			$finance = $misceObjs->openJSON_file("", $arr, true);
		}
		filter_auth_u($finance, $arr);
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		
		
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		//	&&&&&&	CREATE A FILE FOR POLL VOTES	&&&&&&	//
		if(!$misceObjs->fileExists("pv.json", $directory)){
			$arr_1 = array($directory, "bu_pv.json");
			$arr_2 = array($directory, "pv.json");
			$pv_content = array("state"=>0, "type"=>"", "votes"=>array(), "date"=>"0000-00-00", "result"=>0);
			$keeping = $misceObjs->openJSON_file($pv_content, $arr_1, false, false);
			$keeping = $misceObjs->openJSON_file($pv_content, $arr_2, false, false);
		}else{
			$factory_pv_file = array($directory, "pv.json");
			$factory_pv = $misceObjs->openJSON_file("", $factory_pv_file, true);
			//if(!isset($get_content[0])){
			if(!isset($factory_pv["state"])){
				$from = $full_path."bu_pv.json";
				$to = $full_path."pv.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
		}
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		
		if(!$misceObjs->fileExists("logout_actions.json", $directory)){
			$arr = array($directory, "logout_actions.json");
			$lgt_acts = $misceObjs->openJSON_file(array(), $arr, false, false);
		}
		
		$path = PLUGINS_FOLDER.DS."basic_info";
		if(!$misceObjs->fileExists("sri.json", $path, false)){
			// System Related Info
			$this_data = json_encode(array(array(), array(), array()));
			$misceObjs->log_file("w", $this_data, $path, "sri.json", false);
		}
		if(!$misceObjs->fileExists("CURRENT_VERSION.txt", PLUGINS_FOLDER, false)){
			$content = "";
			$misceObjs->log_file("w", $content, PLUGINS_FOLDER, "CURRENT_VERSION.txt", false);
		}
		
		// Every Information that needs to be displayed
		if(!$misceObjs->fileExists("sys_info.json", $directory)){
			$arr_1 = array($directory, "bu_sys_info.json");
			$arr_2 = array($directory, "sys_info.json");
			// Index 0: purchase warning, 1: actions that requires internet, 2: internet state 'turn-off'
			$sys_info = array(array(0, ""), array(0, ""), array(0, ""));
			$keeping = $misceObjs->openJSON_file($sys_info, $arr_1, false, false);
			$keeping = $misceObjs->openJSON_file($sys_info, $arr_2, false, false);
		}else{
			$factory_sysin_file = array($directory, "sys_info.json");
			$factory_sysin = $misceObjs->openJSON_file("", $factory_sysin_file, true);
			//if(!isset($get_content[0])){
			if(!isset($factory_sysin[0])){
				$from = $full_path."bu_sys_info.json";
				$to = $full_path."sys_info.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
		}
		if(!$misceObjs->checkSys_date($misceObjs->nowDt_InUnixTS(time()), $factory_sys[3][0])){
			//endAll_sessions();
			//redirect_to("index.php?sm=true");
		}
		
		if(is_dir(ROOT_PATH)){
			$misceObjs->d_f_perms(ROOT_PATH, $factory_sys[1][3]);
		}
		if(is_dir(PLUGINS_FOLDER)){
			$misceObjs->d_f_perms(PLUGINS_FOLDER, $factory_sys[1][3]);
		}
		
		fix_files(1);
		
		//clearstatcache(clear_realpath_cache, filename); // Both args are optional
		clearstatcache();
	}
	
	function fix_files($type){ // Fix files with lost data
		global $misceObjs;
		
		if($type == 1){
			$all_files = get_allFiles_for_allGroups();
			$congreg_file = array("attendance", "congregation.json");
			$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
			
			foreach($all_files as $each_root){
				if(!$misceObjs->getJSON_assocContent($congregation, array(3, ""), $each_root[1])){
					$congregation = fix_grps($congregation, $each_root);
				}
				$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $each_root[1]);
				if(count($thisCongreg) == 0){
					$congregation = fix_grps(array($congregation, $congreg_file), $each_root);
					$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $each_root[1]);
				}
			}
		}
	}
	
	function filter_auth_u($arr_data, $arr){ // Finance
		global $database;
		global $new_user;
		global $misceObjs;
		
		$all_user = $new_user->find_all();
		if($database->get_numOFrows($all_user) > 1){
			$this_mem = $new_user->find_by_id(1, "admin");
			$save = 0;
			if(count($arr_data[2][1]) == 0){
				$arr_data[2][1][] = $this_mem->member_id;
				$save = 1;
			}else{
				$admin_exist = 0;
				$ord_u = array(array(), array());
				for($i=0; $i<count($arr_data[2][1]); $i++){
					$all_user = $new_user->find_by_id($arr_data[2][1][$i], "member_id");
					if($all_user->admin == 1){
						$admin_exist = 1;
					}
					if($all_user->su == 0){
						$ord_u[0][] = $all_user->member_id;
					}
				}
				if($admin_exist == 0){
					$arr_data[2][1][] = $this_mem->member_id;
					$save = 1;
				}
				
				for($i=0; $i<count($arr_data[2][1]); $i++){
					// If a Super-User has become an ordinary user
					if($misceObjs->val_exist_2(0, $arr_data[2][1][$i], $ord_u[0])[0] == 1){
						$save = 1;
					}
				} // This and what's below are the same but gives different results
			}
			
			if($save == 1){
				$ord_u[1] = $arr_data[2][1];
				$arr_data[2][1] = array();
				for($i=0; $i<count($ord_u[1]); $i++){ // Clear all ordinary users
					if($misceObjs->val_exist_2(0, $ord_u[1][$i], $ord_u[0])[0] == 0){
						$arr_data[2][1][] = $ord_u[1][$i];
					}
				}
				
				$arr_data = $misceObjs->openJSON_file($arr_data, $arr, false);
			}
		}
	}
	
	function sys_mess_preset($mode, $injection=array("")){
		$mess_set = array();
		$mess_set[0] = array("The username you provided already exists. Please change it!", "Your system date is behind. Set it right &amp; try again!", "Sorry, this software version has expired.", "Welcome MASTER, I'm ready for your command.", "You are logged in MASTER.", "You have logged in as {$injection[0]}.", "Your log in was successful.", "Sorry, this login was terminated.", "The account associated with this user is no more. Login another user", "The details you provided isn't recognized as an existing user. Try again.", "The Super User feature was turned on for new user.", "This user seems to already exist. A user can only exist once.", "This process was successful.", $injection[0].", is now a user.", "You can now login with this username [{$injection[0]}].", "The Super User feature was {$injection[0]} for user.", "Sorry! This process has failed.");
		
		return $mess_set[$mode[0]][$mode[1]];
	}
	
	function all_fs_backup($type){
		global $misceObjs;
		
		if($type == 0){
			$directory = array("v", "engine");
			$misceObjs->request_dir($directory);
			$full_path = $misceObjs->get_dir_1.DS;
			
			$factory_sys_file = array($directory, "system.json");
			$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
			if(isset($factory_sys[0])){
				$from = $full_path."system.json";
				$to = $full_path."bu_system.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
			
			$factory_trk_file = array($directory, "tracking.json");
			$factory_trk = $misceObjs->openJSON_file("", $factory_trk_file, true);
			if(isset($factory_trk[0])){
				$from = $full_path."tracking.json";
				$to = $full_path."bu_tracking.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
			
			$factory_sms_file = array($directory, "sms.json");
			$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
			if(isset($factory_sms[0])){
				$from = $full_path."sms.json";
				$to = $full_path."bu_sms.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
			
			$factory_uhsty_file = array($directory, "user_history.json");
			$factory_uhsty = $misceObjs->openJSON_file("", $factory_uhsty_file, true);
			if(isset($factory_uhsty[0])){
				$from = $full_path."user_history.json";
				$to = $full_path."bu_user_history.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
			
			$factory_pv_file = array($directory, "pv.json");
			$factory_pv = $misceObjs->openJSON_file("", $factory_pv_file, true);
			if(isset($factory_pv["state"])){
				$from = $full_path."pv.json";
				$to = $full_path."bu_pv.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
			
			$factory_sysin_file = array($directory, "sys_info.json");
			$factory_sysin = $misceObjs->openJSON_file("", $factory_sysin_file, true);
			if(isset($factory_sysin[0])){
				$from = $full_path."sys_info.json";
				$to = $full_path."bu_sys_info.json";
				//copy($from, $to);
				$misceObjs->do_copy_f($from, $to);
			}
		}
		
		
		if($type == 1){
			$plug_dirs = array("attendance", "notes");
			for($i=0; $i<count($plug_dirs); $i++){
				$comp_dirs = $misceObjs->composePath_dirContents(1, $plug_dirs[$i]);
				if(count($comp_dirs) >= 1){
					for($j=0; $j<count($comp_dirs[1]); $j++){
						$filenames = array("notes.json", "congregation.json", "keeping.json", "keeping_tmp_data.json", "programs.json", "tmp_members.json", "6_9_14_1_14_3_5.json");
						$file_arr = $misceObjs->val_exist_2(0, $comp_dirs[1][$j], $filenames);
						$from = $misceObjs->get_dir_1.DS.$comp_dirs[1][$j]; // System
						$to = $comp_dirs[2][$j]; // Plugins
						
						//echo file_get_contents($misceObjs->get_dir_1.DS.$comp_dirs[1][$j]);
						if($file_arr[0] == 1){
							//copy($from, $to);
							$misceObjs->do_copy_f($from, $to);
						}
					}
				}
			}
		}
	}
	
	# THIS IS THE AUTO UPDATE ENGINE FUNCTION
	function auto_update_engine($update_count=0){
		global $database;
		global $new_session;
		global $misceObjs;
		
		// index 0 controls, index 1 definition
		// [[power, [curr_index, curr_subindex], client/product id, update_id],[[def_state,def_type,[def_path/s],[def_file/s]]]]
		
		
		$misceObjs->request_dir("updates");
		$path = $misceObjs->get_dir_2;
		$dir = array("v", "engine");
		$factory_sys_file = array($dir, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		$now = $misceObjs->nowDt_InUnixTS(time());
		
		if($misceObjs->fileExists("config.json", $path, false)){
			$file = $misceObjs->openLog_file("r", $path, "config.json", false);
			$file_content = json_decode($file[0], true);
			$action = false;
			if($file_content[0][0] == 1){
				$this_index = count($factory_sys[8][0][1])-1;
				$new_str_1 = explode("-", $file_content[0][3]);
				$new_str_2 = explode("-", $factory_sys[8][0][1][$this_index]);
				//if(count($file_content[0]) == 4 && $file_content[0][2] == $factory_sys[1][1] && !$misceObjs->val_exist($file_content[0][3], $factory_sys[8][0][1])){
				if(count($file_content[0]) == 4 && $file_content[0][2] == $factory_sys[1][1] && $new_str_2[3]+1 == $new_str_1[3] && !$misceObjs->val_exist($file_content[0][3], $factory_sys[8][0][1])){
					if(!isset($_COOKIE['auto_update'])){
						setcookie("auto_update", 1, $now + (86400 * 30), "/");
						redirect_to(form_url($_SERVER['PHP_SELF'], ""), false, $factory_sys[0]);
					}
					$curr_def = $file_content[0][1][0];
					$curr_def_state = $file_content[1][$curr_def][0]; // Don't touch
					$curr_def_type = $file_content[1][$curr_def][1]; // Don't touch
					$curr_def_path = $file_content[1][$curr_def][2];
					$curr_def_files = $file_content[1][$curr_def][3];
					if($curr_def_state == 1){
						$path_2 = $misceObjs->get_subDirs($curr_def_path);
						$path_2 = ROOT_PATH.DS.$path_2;
						if($curr_def_type == 1){ // Move Files from update to root
							for($i=0; $i<count($curr_def_files); $i++){
								//copy($path.DS.$curr_def_files[$i], $path_2.DS.$curr_def_files[$i]);
								$misceObjs->do_copy_f($path.DS.$curr_def_files[$i], $path_2.DS.$curr_def_files[$i]);
								chmod($path.DS.$curr_def_files[$i], 0700);
								unlink($path.DS.$curr_def_files[$i]);
							}
							$file_content[1][$curr_def][0] = 0;
							$action = true;
						}
						if($curr_def_type == 2){
							// Copy Or Remove an entire directory & it's content
							$from = $file_content[1][$curr_def][2]; // From
							$to = $file_content[1][$curr_def][3]; // To
							$path_from = $path.DS.$misceObjs->get_subDirs($from);
							$path_to = ROOT_PATH.DS.$misceObjs->get_subDirs($to);
							
							$c_r_action = 2; // Remove 'default'
							$res_arr = array();
							$proceed = true;
							if(count($from) >= 1){ // We're copying
								$c_r_action = 1;
								if(!$misceObjs->dirExists($path_to, false)){
									mkdir($path_to, 0700, true);
								}
								$res_arr[] = $path_from;
								$res_arr[] = $path_to;
							}else{
								if(!$misceObjs->dirExists($path_to, false)){
									$proceed = false;
								}
								$res_arr[] = $path_to;
								$res_arr[] = "";
							}
							
							if(count($to) >= 1){ // To must never be empty
								if($proceed){
									$misceObjs->rem_copy_dir($c_r_action, $res_arr);
								}
								
								if($c_r_action == 2){
									if($proceed){
										chmod($path_to, 0700);
										@rmdir($path_to);
									}
								}else{
									$misceObjs->rem_copy_dir(2, array($path_from, ""));
									chmod($path_from, 0700);
									@rmdir($path_from);
								}
							}
							
							$file_content[1][$curr_def][0] = 0;
							$action = true;
						}
						if($curr_def_type == 3){
							// Run file
							// First copy, second redirect to it, third run & after redirect back, fourth remove it
							// Function type: database related queries, restructuring of data in files, update of update engine files [user.php & this file] etc.
							
							
							// Index 4 works only for type 3 'run.php'
							$requests = $file_content[1][$curr_def][4];
							//redirect_to($misceObjs->basic_url($curr_def_files[0], false, $factory_sys[0]));
							redirect_to($misceObjs->basic_url(form_url($curr_def_files[0], $requests), false, $factory_sys[0]));
							
						}
						if($curr_def_type == 4){
							// Remove a file/s in roots
							// Usually used on run.php
							for($i=0; $i<count($curr_def_files); $i++){
								chmod($path_2.DS.$curr_def_files[$i], 0700);
								unlink($path_2.DS.$curr_def_files[$i]);
							}
							
							$file_content[1][$curr_def][0] = 0;
							$action = true;
						}
						if($curr_def_type == 5){ // Backup curr root
							$next_backup = ceil(60*60*24) * 3;
							$backupfile_1 = DATABASE . "_".date("Y-m-d") . '.sql.zip';
							$backupfile_2 = DATABASE . "_".date("Y-m-d") . '.sql';
							if($database->backup_db_2(true, array($backupfile_1, $backupfile_2))){
								$this_date = date("Y-m-d h:i");
								$factory_sys[3][1] = $now + ($next_backup);
								$factory_sys[8][2][0][] = $this_date;
								$factory_sys[8][2][1][] = $backupfile_2;
								$misceObjs->basic_info(2, array($this_date, $backupfile_2));
								$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
							}
							
							$misceObjs->request_dir("versions_bu");
							$update_i = count($factory_sys[8][0][1])-1;
							$folder_name = $factory_sys[8][0][1][$update_i];
							$from_dir = get_root_path()[0];
							// $misceObjs->get_dir_2 is already pointing
							// to 'versions_bu' folder
							$to_dir = $misceObjs->get_dir_2.DS.$folder_name;
							mkdir($to_dir, 0744, true);
							$misceObjs->rem_copy_dir(1, array($from_dir, $to_dir));
							
							$file_content[1][$curr_def][0] = 0;
							$action = true;
						}
					}else{
						$file_content[0][1][0] += 1;
						if($file_content[0][1][0] < count($file_content[1])){
							$action = true;
						}else{
							$file_content[0][0] = 0;
							$action = true;
						}
					}
				}
				if($action){
					$file_content = json_encode($file_content);
					$misceObjs->log_file("w", $file_content, $path, "config.json", false);
					return auto_update_engine($update_count+=1);
				}
			}else{
				$mess = "Some Updates were installed successfully.";
				if($update_count > 0){
					$new_session->message(successANDfailed_messages($mess, ""));
					$content = "An Update for this software with ID: ";
					$content .= $file_content[0][3]." was ";
					$content .= "successfully installed on ";
					$history = $misceObjs->save_userHistory($content, 0);
					
					$this_date = date("Y-m-d h:ia");
					$factory_sys[8][0][0][] = $this_date;
					$factory_sys[8][0][1][] = $file_content[0][3];
					
					$misceObjs->basic_info(0, array($this_date, $file_content[0][3]));
					$content = "Your current ".$factory_sys[1][0]." version";
					$content .= " is ".$file_content[0][3].".";
					$misceObjs->log_file("w", $content, PLUGINS_FOLDER, "CURRENT_VERSION.txt", false);
					
					$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
					if(isset($_COOKIE['auto_update'])){
						setcookie("auto_update", "", $now - 3600, "/");
					}
					clearstatcache();
					redirect_to("user.php?sm=true");
				}
			}
		}
	}
	
	function auto_sr_engine(){
		global $new_session;
		global $misceObjs;
		
		$misceObjs->request_dir("subscription");
		$filename = $misceObjs->get_dir_2.DS."subscriptions.txt";
		$extra = $misceObjs->get_dir_2.DS."extra.json";
		
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$now = $misceObjs->nowDt_InUnixTS(time()); // Unix timestamp is in 1970
		$date_now = date('Y-m-d H:i:s', $now);
		
		if(file_exists($extra) && is_readable($extra) && $handle_3 = fopen($extra, "r")){
			$extra_data = fgets($handle_3);
			$extra_data = json_decode($extra_data, true);
			
			if(count($extra_data) == 3 && !$misceObjs->val_exist($extra_data[1], $factory[8][1][1])){
				if(!isset($_COOKIE['auto_subscr'])){
					setcookie("auto_subscr", 1, $now + (86400 * 30), "/");
					redirect_to(form_url($_SERVER['PHP_SELF'], ""), false, $factory[0]);
				}
				if(file_exists($filename) && is_readable($filename) && $handle_1 = fopen($filename, "r")){
					$token = fgets($handle_1);
					$token = trim($token);
					
					// Does it contain any character?
					$regexp = preg_match('/[@_!#$%^&*()<>?|}{~:=+-]/', $token);
					
					if(intval($extra_data[0]) == strlen($token) && $regexp){
						$S = $token;
						//list($token, $client_len) = explode('-', $token);
						list($token, $s_n_len, $c_len) = preg_split('/[\s,-]+/', $token);
						
						$index = strlen($token)-intval($s_n_len);
						list($token, $s_n) = str_split($token, $index);
						
						$index = strlen($token)-4;
						list($token, $controls) = str_split($token, $index);
						
						$index = strlen($token)-intval($c_len);
						list($token, $client_name_1) = str_split($token, $index);
						
						$client_name = "DC-Soft-Pro-".str_replace(" ", "", $factory[1][0]);
						$client_name = strtolower($client_name);
						$client_name_2 = str_split($client_name);
						$new_c_n = $misceObjs->compose_id(0, $client_name_2, array());
						//$c_n_length = count(str_split($factory[1][1]));
						$c_n_length = count(str_split($client_name_1));
						
						$action_mode = true;
						$this_c_n = ($action_mode) ? $new_c_n : $client_name_2;
						$c_data = array($this_c_n, array($s_n, $client_name_1), array($s_n_len, $c_n_length));
						$ret_data = $misceObjs->enc_dec_id($c_data, $controls, $action_mode);
						
						if(intval($ret_data) == intval($S)){
							if($factory[1][1] == $client_name_1){
								$controls = str_split($controls);
								if($controls[1] == 1){
									if(count($factory[5]) == 0){
										$factory[5] = array($now, $now, $now, $now, "-");
										$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);
									}
									// First make sure the subscription file exist.
									if(count($factory[5]) > 0){
										$start_date = new DateTime('now');
										$end_date = clone $start_date;
										$renewed_date = clone $start_date;
										$prompt_date = clone $start_date;
										
										$duration = $controls[2];
										$duration .= ($controls[0] == 1) ? "Y" : "M";
										
										if($s_n == $factory[5][4]){ // In the changing mode
											$start_date = new DateTime(date('Y-m-d H:i:s', $factory[5][0]));
											
											$interval = new DateInterval('P'.$duration);
											$end_date = clone $start_date;
											$end_date->add($interval);
											
											$prompt_period = $start_date->diff($end_date);
											$all_days = $prompt_period->format('%R%a days');
											$all_days = intval($all_days);
											$prompt_period = $all_days;
											if($controls[2] == 1){ // Duration
												$all_days = ceil(intval($prompt_period)/2);
												$renewed_period = ceil($prompt_period/4);
											}else{
												$prompt_period = ceil(intval($prompt_period)/4);
												$all_days = ceil(intval($all_days)) - $prompt_period;
												$renewed_period = ceil($prompt_period);
											}
											$renewed_period = $prompt_period."D";
											$interval = new DateInterval('P'.$renewed_period);
											$renewed_date->add($interval);
											
											$prompt_period = $all_days."D";
											$interval = new DateInterval('P'.$prompt_period);
											//$prompt_date = clone $start_date;
											$prompt_date->add($interval);
										}else{
											if($controls[3] == 1){ // Addition mode
												// Has not expired mode
												if($factory[5][3] > $now){
													// GET REMAINING TIME
													$end_date = new DateTime(date('Y-m-d H:i:s', $factory[5][3]));
													$remaining_period = $start_date->diff($end_date);
													$remaining_period = $remaining_period->format('%R%a days');
													$remaining_period = ceil(intval($remaining_period));
													
													// ADD REMAINING TO NEW SUBSCRIPTION
													$remaining_period = $remaining_period."D";
													$interval = new DateInterval('P'.$duration.$remaining_period);
												}else{
													$interval = new DateInterval('P'.$duration);
												}
												
												$end_date = clone $start_date;
												$end_date->add($interval);
												
												$prompt_period = $start_date->diff($end_date);
												$all_days = $prompt_period->format('%R%a days');
												$all_days = intval($all_days);
												$prompt_period = $all_days;
												if($controls[2] == 1){ // Duration
													$all_days = ceil(intval($prompt_period)/2);
													$renewed_period = ceil($prompt_period/4);
												}else{
													$prompt_period = ceil(intval($prompt_period)/4);
													$all_days = ceil(intval($all_days)) - $prompt_period;
													$renewed_period = ceil($prompt_period);
												}
												$renewed_period = $prompt_period."D";
												$interval = new DateInterval('P'.$renewed_period);
												$renewed_date->add($interval);
												
												$prompt_period = $all_days."D";
												$interval = new DateInterval('P'.$prompt_period);
												//$prompt_date = clone $start_date;
												$prompt_date->add($interval);
											}else{ // Subtraction mode
												// REMOVE ONLY WHEN THERE'S ENOUGH
												// SUBSCRIBED TIME REMAINING
												// Has not expired mode
												if($factory[5][3] > $now){
													$end_date = new DateTime(date('Y-m-d H:i:s', $factory[5][3]));
													$interval = new DateInterval('P'.$duration);
													$end_date->sub($interval);
													
													$start_date = clone $end_date;
													$renewed_date = clone $end_date;
													$prompt_date = clone $end_date;
												}
											}
										}
										$controls[1] = 0;
										$action_mode = true;
										$this_c_n = ($action_mode) ? $new_c_n : $client_name_2;
										$c_data = array($this_c_n, array($s_n, $client_name_1), array($s_n_len, $c_n_length));
										$ret_data = $misceObjs->enc_dec_id($c_data, $controls, $action_mode);
										
										$handle_2 = fopen($filename, "w");
										$success = (fwrite($handle_2, $ret_data)) ? true : false;
										if($success){
											$mess = "Subscription to this software was successfully renewed.";
											$factory[5][0] = $start_date->getTimestamp();
											$factory[5][1] = $renewed_date->getTimestamp();
											$factory[5][2] = $prompt_date->getTimestamp();
											$factory[5][3] = $end_date->getTimestamp();
											$factory[5][4] = $s_n;
											
											/*$p = str_split($extra_data[2]);
											$n_p = $misceObjs->d_p(0, $p, array());
											$n_p = str_replace("!", ",", $n_p);
											$n_p = str_replace("@", ".", $n_p);
											$factory[5][5] = $n_p;*/
											//$factory[5][5] = $extra_data[2];
											
											
											$new_session->message(successANDfailed_messages($mess, ""));
											$content = "Subscription to this";
											$content .= " software was ";
											$content .= "successfully renewed on ";
											$history = $misceObjs->save_userHistory($content, 0);
											
											$this_date = date("Y-m-d h:ia");
											$factory[8][1][0][] = $this_date;
											$factory[8][1][1][] = $extra_data[1];
											$misceObjs->basic_info(1, array($this_date, $extra_data[1]));
											$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);
											
										}
										fclose($handle_2);
										fclose($handle_1);
									}
								}
							}
						}
					}
				}
				fclose($handle_3);
			}
		}
		if(isset($_COOKIE['auto_subscr'])){
			chmod($filename, 0700);
			unlink($filename);
			chmod($extra, 0700);
			unlink($extra);
			setcookie("auto_subscr", "", $now - 3600, "/");
			redirect_to("user.php?sm=true");
		}
	}
	function v_processor($mode){
		global $database;
		global $new_member;
		global $misceObjs;
		
		//$p_p_p = 0.025;
		$p_p_p = 0.05; // SMS
		$p_p_a_m = $p_p_p + ($p_p_p/100) * 60; // 60 is Usage for Actives
		$p_p_i_m = $p_p_p + ($p_p_p/100) * 20; // 20 is Usage for Inactives
		$per_actives = 1 * $p_p_a_m;
		$per_inactives = 1 * $p_p_i_m;
		
		$directory = array("v", "engine");
		$factory_sys_file = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		$sel_data = array(array(0, 0.00), array(0, 0.00), 0.00);
		
		if($mode == 0){
			$all_data = $new_member->find_all();
			while($rec = $database->get_selectedResults($all_data)){
				if($rec['status'] == 0 || $rec['status'] == 2){
					$sel_data[1][0] += 1; // Inactive
				}
				if($rec['status'] == 1){
					$sel_data[0][0] += 1; // Active
				}
			}
			$sel_data[1][0] = $sel_data[1][0] - 1;
			//$sel_data[0][0] = 150;
			//$sel_data[1][0] = 310;
			/*if($sel_data[1][0] > 1){
				$sel_data[1][0]--;
			}*/
			$sel_data[0][1] = $sel_data[0][0] * $p_p_a_m; // Active P
			// Subtract Dev
			//$sel_data[1][1] = ($sel_data[1][0]-1) * ($p_p_a_m/2); // Inactive P
			$sel_data[1][1] = $sel_data[1][0] * $p_p_i_m; // Inactive P
			$sel_data[2] = $sel_data[0][1] + $sel_data[1][1]; // Add Active to Inactive
			if(@!strpos($sel_data[2], ".")){
				$sel_data[2] = $sel_data[2].".00";
			}else{
				$pieces = explode(".", $sel_data[2]);
				$decimal = $pieces[count($pieces)-1];
				if(strlen($decimal) == 1){
					$sel_data[2] = $sel_data[2]."0";
				}
			}
			
			//return array(refine_p(1, $sel_data[2]), refine_p(1, $sel_data[0][0]), refine_p(1, $sel_data[1][0]), refine_p(1, $p_p_a_m));
			return array(refine_p(1, $sel_data[2]), refine_p(1, $sel_data[0][0]), refine_p(1, $sel_data[1][0]), refine_p(1, $per_actives), refine_p(1, $per_inactives));
		}
		
		if($mode == 1){
			if(count($factory_sys[5][5]) < 4){
				/*$data_set = v_processor(0);
				$sel_data[0][0] = $data_set[0];
				$sel_data[0][1] = $data_set[1]; // Quant of Actives
				// Inactives
				$sel_data[1][0] = $data_set[2]; // Quant of Inactives
				$sel_data[1][1] = $data_set[3];
				$sel_data[2] = refine_p(1, $sel_data[0][0]);*/
				
				$data_set = v_processor(0);
				$sel_data[0][0] = refine_p(1, $data_set[1]); // Quant of Actives
				$sel_data[0][1] = refine_p(1, ($data_set[3] * $p_p_a_m));
				// Inactives
				$sel_data[1][0] = refine_p(1, $data_set[2]); // Quant of Inactives
				$sel_data[1][1] = refine_p(1, ($data_set[4] * $p_p_i_m));
				$sel_data[2] = refine_p(1, ($sel_data[0][1] + $sel_data[1][1]));
			}else{
				// Actives
				$sel_data[0][0] = refine_p(1, $factory_sys[5][5][1]);
				//$sel_data[0][1] = refine_p(1, $p_p_a_m);
				$sel_data[0][1] = refine_p(1, $per_actives);
				// Inactives
				$sel_data[1][0] = refine_p(1, $factory_sys[5][5][2]);
				//$sel_data[1][1] = refine_p(1, $p_p_a_m);
				$sel_data[1][1] = refine_p(1, $per_inactives);
				
				$sel_data[2] = refine_p(1, $factory_sys[5][5][0]);
			}
		
			return $sel_data;
		}
		
		if($mode == 2){
			$data_set = v_processor(0);
			$factory_sys[5][5][0] = $data_set[0];
			$factory_sys[5][5][1] = $data_set[1];
			$factory_sys[5][5][2] = $data_set[2];
			$factory_sys[5][5][3] = $data_set[3];
			$factory_sys[5][5][4] = $data_set[4];
			
			$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
		
			return $sel_data;
		}
	}
	function refine_p($mode, $data){
		global $misceObjs;
		
		$data = str_split($data);
		if($mode == 0){
			$new_data = $misceObjs->d_p(0, $data, array()); // False
			$new_data = str_replace("!", ",", $new_data);
			$new_data = str_replace("@", ".", $new_data);
		}
		
		if($mode == 1){
			$new_data = $misceObjs->d_p(0, $data, array(), true); // True
			$new_data = str_replace(",", "!", $new_data);
			$new_data = str_replace(".", "@", $new_data);
		}
		
		return $new_data;
	}
	# $bk: breakpoint
	function enc_dec_data($data, $bk="", $mode=true){
		global $misceObjs;
		
		if(is_array($data)){
			echo "Data passed isn't a proper string.";
		}else{
			$data = strtolower($data);
			$data = ($bk == "") ? str_split($data) : explode($bk, $data);
			$new_data = $misceObjs->enc_dec($data);
			if($mode){
				$new_data = str_replace("!", ",", $new_data);
				$new_data = str_replace("@", ".", $new_data);
			}else{
				$new_data = str_replace(",", "!", $new_data);
				$new_data = str_replace(".", "@", $new_data);
			}
			
			return $new_data;
		}
	}
	# activity_tracker() method.
	function activity_tracker($arr, $action){
		global $new_register;
		global $new_tracking;
		global $misceObjs;
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $arr[1]);
		
		if($action[0] == 0){
			// An empty file
			if(count($thisCongreg[1][1]) == 0){
				$thisCongreg[1][1][] = $arr[0][1];
				$thisCongreg[1][0][] = $arr[0][0];
				$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $arr[1]);
				$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
			}else{
				if($misceObjs->val_exist($arr[0][1], $thisCongreg[1][1])){
					$thisCongreg[1][0][$misceObjs->valIn_arr] = $arr[0][0];
					if(count($thisCongreg[1][0]) > 0){
						$new_pos = $new_tracking->aT_count_stepBack(array(0, array(0, array())), $thisCongreg[1][0], true);
						$thisCongreg[1][0] = $new_pos[1];
					}
					$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $arr[1]);
					$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
				}else{
					// If it's a new one
					if($arr[0][1] > $thisCongreg[1][1][count($thisCongreg[1][1])-1]){
						$n = count($thisCongreg[1][0])-1;
						$curr_num = $thisCongreg[1][0][$n];
						if($arr[0][0] == 1){
							// If the last value is 0
							// reverse till find number
							if($curr_num == 0){
								if($n >= 0){
									$new_pos = $new_tracking->aT_count_stepBack(array($n, $n), $thisCongreg[1][0], false);
								}
								
								// get the index of the landed
								// number & increment
								$thisCongreg[1][0][$new_pos] += $arr[0][0];
								$next_num = $thisCongreg[1][0][$new_pos];
							}else{
								$curr_num += $arr[0][0];
								$next_num = $curr_num;
							}
						}else{
							$next_num = 0;
						}
						$thisCongreg[1][1][] = $arr[0][1];
						$thisCongreg[1][0][] = $next_num;
					
					// If it's older than the first one that's already been saved
					}elseif($arr[0][1] < $thisCongreg[1][1][0]){
						// Place it at the 0th index
						array_unshift($thisCongreg[1][1], $arr[0][1]);
						array_unshift($thisCongreg[1][0], $arr[0][0]);
						
						if(count($thisCongreg[1][0]) > 0){
							$new_pos = $new_tracking->aT_count_stepBack(array(0, array(0, array())), $thisCongreg[1][0], true);
							$reg_pos = $new_pos[1];
						}
						
					// In-Between
					}else{
						$i = $misceObjs->inbetween_index(1, $arr[0][1], $thisCongreg[1][1]);
						array_splice($thisCongreg[1][1], $i, 0, $arr[0][1]);
						array_splice($thisCongreg[1][0], $i, 0, $arr[0][0]);
						if(count($thisCongreg[1][0]) > 0){
							$new_pos = $new_tracking->aT_count_stepBack(array(0, array(0, array())), $thisCongreg[1][0], true);
							$thisCongreg[1][0] = $new_pos[1];
						}
						
					}
					$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $arr[1]);
					$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
				}
			}
		}
		if($action[0] == 1){
			if($misceObjs->val_exist($arr[0][1], $thisCongreg[1][1])){
				array_splice($thisCongreg[1][1], $misceObjs->valIn_arr, 1);
				array_splice($thisCongreg[1][0], $misceObjs->valIn_arr, 1);
				
				
				if(count($thisCongreg[1][0]) > 0){
					$new_pos = $new_tracking->aT_count_stepBack(array(0, array(0, array())), $thisCongreg[1][0], true);
					$thisCongreg[1][0] = $new_pos[1];
				}
				$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $arr[1]);
				$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
				
				return $misceObjs->getJSON_assocContent($congregation, array(2, ""), $arr[1]);
			}
		}
		if($action[0] == 2){
			$dir = array("v", "engine");
			$factory_file = array($dir, "tracking.json");
			$factory = $misceObjs->openJSON_file("", $factory_file, true);
			if(count($thisCongreg[1][1]) > 0){
				if($misceObjs->val_exist($arr[0][1], $thisCongreg[1][1])){
					if($thisCongreg[1][0][$misceObjs->valIn_arr] != 0){
						$positions = array();
						$i = $misceObjs->valIn_arr;
						// Index begins from 0, so we add +1
						if($i+1 >= $factory[2]){
							$new_tracking->positions = array();
							$new_tracking->stepBack_trackedReg(1, $factory[2], $thisCongreg[1][0], $i);
							$positions = $new_tracking->positions;
							
							// There's a probability a 0 might return when
							// stepped back from starting point, decrements and
							// lands on the first & still finds
							// 0, it'll return it
							if($misceObjs->val_exist(0, $positions)){
								$i = $misceObjs->valIn_arr;
								array_splice($positions, $i, 1);
							}
						}
						
						if(count($positions) == $factory[2]){
							$each_reg = array();
							for($i=0; $i<count($positions); $i++){
								if($misceObjs->val_exist($positions[$i], $thisCongreg[1][0])){
									$index = $misceObjs->valIn_arr;
									
									// A Register Id may not exist in the database, so clear from files
									$reg = $new_register->find_by_id($thisCongreg[1][1][$index], "id");
									if(!isset($reg->id)){
										//$init = array(array($arr[0][0], $arr[0][1], $arr[0][2]), $arr[1]);
										$init = array(array($arr[0][0], $thisCongreg[1][1][$index], $arr[0][2]), $arr[1]);
										$thisCongreg = activity_tracker($init, array(1, false));
										//activity_tracker($init, array(1, false));
									}
									
									$each_keeping = get_trackedReg_data($thisCongreg[1][1], $index);
									
									// Keeping coming can sometimes be less in length
									// than $thisCongreg[0]. Always detect & fix
									if(count($each_keeping) < count($thisCongreg[0][0])){
										// New members that do not reflect in old att. reg., fix.
										remove_by_memberID_2($thisCongreg[0][0], 1);
									}
									$each_reg[] = $each_keeping;
								}
							}
							$columns_data = $misceObjs->getColumns_fromRows(0, $each_reg, array());
							
							$mem_track = array();
							$mem_nontrack = array();
							
							for($i=0; $i<count($columns_data); $i++){
								// $columns_data[$i]: Curr member attendance status for each reg
								if(!$misceObjs->val_exist(1, $columns_data[$i])){ // Completely absent for specified time
									if($thisCongreg[0][1][$i] == 1){ // The member is active
										$mem_track[] = $i;
									}
								}else{
									if($thisCongreg[0][1][$i] == 1){ // The member is active
										$mem_nontrack[] = $i;
									}
								}
							}
							//print_r($mem_nontrack);
							$page = $new_register->find_by_id($arr[0][1], "id");
							$file_id = $page->id.$page->type_id;
							$grp = member_groupInfo($page->type_id);
							$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
							$keeping_file = array("attendance", "keeping.json");
							$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
							$keeping_arr = array($file_id, $page->date, $grp_name);
							$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
							for($i=0; $i<count($mem_track); $i++){
								if($thisKeeping[1][$mem_track[$i]] == 0){
									$thisKeeping[1][$mem_track[$i]] = 1;
								}
							}
							for($i=0; $i<count($mem_nontrack); $i++){
								if($thisKeeping[1][$mem_nontrack[$i]] == 1){
									$thisKeeping[1][$mem_nontrack[$i]] = 0;
								}
							}
							$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
							$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);
						}
					}
				}
			}
		}
		if($action[0] == 3){
			if($misceObjs->val_exist($arr[0][1], $thisCongreg[1][1])){
				$i = $misceObjs->valIn_arr;
				$prev_pos = $new_tracking->getAll_previous_tracked(0, $i, $thisCongreg[1][0], array());
				
				$congreg_file = array("attendance", "congregation.json");
				$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
				$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $arr[1])[0][0];
				
				$mem_found = false;
				if($misceObjs->val_exist($arr[0][2], $get_root)){ // We need the index of the member
					$mem_index = $misceObjs->valIn_arr;
					$mem_found = true;
				}
				
				if($mem_found){
					$keeping_file = array("attendance", "keeping.json");
					$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
					for($i=0; $i<count($prev_pos); $i++){
						$index = $prev_pos[$i];
						$page = $new_register->find_by_id($thisCongreg[1][1][$index], "id");
						if(!isset($page->id)){
							$init = array(array($arr[0][0], $arr[0][1], $arr[0][2]), $arr[1]);
							activity_tracker($init, array(1, false));
						}else{
							$file_id = $page->id.$page->type_id;
							$grp = member_groupInfo($page->type_id);
							$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
							$keeping_arr = array($file_id, $page->date, $grp_name);
							$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
							
							if($action[1]){
								if($thisKeeping[1][$mem_index] == 1 && $get_root[$mem_index] == $arr[0][2]){
									$thisKeeping[1][$mem_index] = 2;
								}
							}else{
								if($thisKeeping[1][$mem_index] == 2 && $get_root[$mem_index] == $arr[0][2]){
									$thisKeeping[1][$mem_index] = 1;
								}
							}
							$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
						}
					}
					$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);
				}
			}
		}
		if($action[0] == 5){
			find_backsliding();
		}
		if($action[0] == 6){ // To clear only specified tracked
			
		}
	}
	
	function auto_turnOff(){
		global $database;
		global $new_session;
		global $new_member;
		global $new_user;
		global $new_register;
		global $misceObjs;
		
		$all_register = $new_register->findMultiple_by_id(0, "type_id");
		$get_all_ids = array();
		while($rec = $database->get_selectedResults($all_register)){
			$get_all_ids[] = $rec["id"];
		}
		
		if(count($get_all_ids) >= 1){
			$index = count($get_all_ids)-1;
			$top_id = $get_all_ids[$index];
			
			$dir = array("v", "engine");
			$factory_trk_file = array($dir, "tracking.json");
			$factory_trk = $misceObjs->openJSON_file("", $factory_trk_file, true);
			$num_mnths = $factory_trk[3];
			
			$len_set = inactive_len($index, array($top_id, $get_all_ids, $num_mnths), array());
			//print_r($len_set);
			
			$all_mems = $new_member->find_all();
			$mem_set = array();
			while($rec = $database->get_selectedResults($all_mems)){
				if($rec["id"] > 1){
					if($rec["status"] == 1 && $rec["auto_off"] == 1){
						$mem_set[] = $rec["id"];
					}
				}
			}
			
			for($i=0; $i<count($mem_set); $i++){
				ATO_engine(0, $mem_set[$i], $len_set, array());
			}
		}
	}
	function inactive_len($n, $len, $arr){
		global $new_register;
		global $misceObjs;
		
		if($n > -1){
			$curr_reg_date = $new_register->find_by_id($len[0], "id");
			$page = $new_register->find_by_id($len[1][$n], "id");
			
			$num_len = $misceObjs->date_difference(strtotime($curr_reg_date->date), strtotime($page->date))[1];
			
			$arr[] = $len[1][$n];
			$n -= 1;
			if($num_len-1 >= $len[2]){
				$n = -1;
			}
			
			return inactive_len($n, $len, $arr);
		}else{
			return $arr;
		}
	}
	function ATO_engine($n, $mem_id, $all_ids, $active){
		global $new_session;
		global $new_member;
		global $new_user;
		global $new_register;
		global $misceObjs;
		
		if($n < count($all_ids)){
			$page = $new_register->find_by_id($all_ids[$n], "id");
			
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
			
			$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
			
			$active[0] = 0;
			$active[1] = $mem_id;
			$n += 1;
			if($misceObjs->val_exist($mem_id, $get_root)){
				if($thisKeeping[0][$misceObjs->valIn_arr] == 1){
					$active[0] = 1;
					$n = count($all_ids);
				}
			}
			
			return ATO_engine($n, $mem_id, $all_ids, $active);
		}else{
			if($active[0] == 0){
				$mem_rec = $new_member->find_by_id($active[1], "id");
				$user = $new_user->find_by_id($mem_rec->id, "member_id");
				
				$mem_rec->status = 2;
				$now = $misceObjs->nowDt_InUnixTS(time());
				$mem_rec->deregister_date = strftime("%Y-%m-%d", $now);
				$proceed = true;
				if(isset($user->member_id)){
					if($user->su == 1){
						$proceed = false;
					}
				}
				
				if($proceed){
					$mem_rec->update("id", false);
				
					deactuvate_by_memberID_2(array($mem_rec->id), 0);
					$misceObjs->combine_messages(successANDfailed_messages("", "Some member's account were automatically Turned-Off due to inactivity in a while.."));
					$new_session->message($misceObjs->combine_all_messages);
				}
			}
		}
	}
	
	function find_backsliding(){
		global $database;
		global $new_member;
		global $new_register;
		global $misceObjs;
		
		$all_groups = group_tables();
		
		$all_set = array();
		$all_state = array();
		$all_filename = array();
		
		$each_set = array();
		$each_state = array();
		$grp = $new_member->default_info();
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		
		$all_mems = $new_register->findMultiple_by_id(0, "type_id");
		$ret_num = $database->get_numOFrows($all_mems);
		if($ret_num > 0){
			$all_filename[] = array($grp->id, $grp->created_on, $grp_name);
			while($rec = $database->get_associativeResults($all_mems)){
				$each_set[] = $rec['id'];
				$each_state[] = $rec['state'];
			}
			$all_set[] = $each_set;
			$all_state[] = $each_state;
		}
		
		for($i=0; $i<count($all_groups[0]); $i++){
			$each_set = array();
			$each_state = array();
			
			$grps = $new_register->findMultiple_by_id($all_groups[0][$i], "type_id");
			$ret_num = $database->get_numOFrows($grps);
			if($ret_num > 0){
				$all_filename[] = array($all_groups[0][$i], $all_groups[2][$i][1], $all_groups[1][$i]);
				
				while($rec = $database->get_associativeResults($grps)){
					$each_set[] = $rec['id'];
					$each_state[] = $rec['state'];
				}
				$all_set[] = $each_set;
				$all_state[] = $each_state;
			}
		}
		$combine_all = array($all_set, $all_state, $all_filename);
		
		
		//$ret = remove_empty_abs_set(0, $all_set, $all_state, $all_filename);
		if(count($all_set) > 0){
			$columns_data = $misceObjs->getColumns_fromRows(0, $combine_all, array());
			process_backsliding(0, $columns_data);
		}
	}
	function remove_empty_abs_set($n, $id_set, $state_set, $filename_set){
		if(count($id_set[$n]) == 0){
			array_splice($id_set, $n, 1);
			array_splice($state_set, $n, 1);
			array_splice($filename_set, $n, 1);
			$n = 0;
		}else{
			$n += 1;
		}
		
		if($n < count($id_set)){
			return remove_empty_abs_set($n, $id_set, $state_set, $filename_set);
		}else{
			return array($id_set, $state_set, $filename_set);
		}
	}
	function process_backsliding($n, $all_set){
		global $new_register;
		
		if($n < count($all_set)){
			$id_set = $all_set[$n][0];
			$state_set = $all_set[$n][1];
			$filename_set = $all_set[$n][2];
			
			for($j=0; $j<count($id_set); $j++){
				$t_vals = array($state_set[$j], $id_set[$j], 0);
				$arr = array($t_vals, $filename_set);
				activity_tracker($arr, array(2, false));
			}
			
			process_backsliding($n+=1, $all_set);
		}
	}
	function get_trackedReg_data($reg_ids, $i){
		global $new_register;
		global $misceObjs;
		
		$reg = $new_register->find_by_id($reg_ids[$i], "id");
		$file_id = $reg->id.$reg->type_id;
		$grp = member_groupInfo($reg->type_id);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		$keeping_arr = array($file_id, $reg->date, $grp_name);
		
		$keeping_data = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
		//print_r($keeping_data);
		return (count($keeping_data) > 0) ? $keeping_data[0] : $keeping_data;
	}
	
	function sel_label_tab($selected_tab){
		$display_info = "Under: ";
		$display_info .= ($selected_tab[0] == 0) ? "The Entire Congregation" : $selected_tab[1]." => ".$selected_tab[3];
		
		return $display_info;
	}
	
	function general_display_info($type=0, $index, $data=array()){
		global $misceObjs;
		
		$dir = array("v", "engine");
		$factory_sys_file = array($dir, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		$caution = "<strong>Caution!!</strong> This Software is FREE, do not pay any amount to purchase except Installation/Technical Support & Subscription Renewal Fees. Call: +233 (55) 8244 996, Email: kwadjodanq@gmail.com for info. Thank You!";
		
		$sobscr_info_1 = "";
		$sobscr_info_2 = "";
		$sobscr_info_3 = "";
		$sobscr_info_4 = "";
		$sobscr_info_5 = "";
		if($index[0] == 1){
			$sobscr_info_1 = "<strong>Your Subscription Covers The Period Between:</strong><br />".$data[0]." to ".$data[1];
		}
		
		if($index[0] == 2){
			$n_p = refine_p(0, $data[0][0]);
			if($index[1] == 0){
				//$factory_sys[5][5] = $n_p;
				$sobscr_info_2 = "<strong>{$factory_sys[1][0]}</strong><br />Monthly Subscription Fee:<br /><strong>Gh&#162; <span>".$n_p."</span>p</strong>";
			}else{
				$sobscr_info_2 = "<ul><li>Active Members: ".refine_p(0, $data[0][1]);
				$sobscr_info_2 .= " => Gh&#162;".refine_p(0, $data[0][3])."p each per/month";
				$sobscr_info_2 .= "</li><li>Inactive Members: ".refine_p(0, $data[0][2]);
				$sobscr_info_2 .= " => Gh&#162;".refine_p(0, $data[0][4])."p each per/month</li>";
				$sobscr_info_2 .= "<li><strong>{$factory_sys[1][0]}</strong><br />Monthly Subscription Fee:<br /><strong>Gh&#162; <span>".$n_p."</span></strong></li></ul>";
			}
		}
		
		if($index[0] == 3){
			$head = "Thanks for choosing ".$factory_sys[1][0];
			$body = "Please know that this software is not to be sold. No money is to be paid to anyone except fees (such as installation fees, technical support fees, orientation fees etc.) which depends entirely between the technician & the client. The company will have absolutely no part in this agreement except monthly subscriptions which goes directly to the company. For info: 0558244996, kwadjodanq@gmail.com";
			$foot = "Thank You.";
			$sobscr_info_3 = array($head, $body, $foot);
		}
		
		if($index[0] == 4){
			$these_info = array("Some pending actions detected requires the internet to perform. <strong style='color: #F00000;'>Please connect your internet!!</strong>", "Internet connection interferes with system performance. <strong style='color: #F00000;'>Please disconnect your internet!!</strong>");
			$sobscr_info_4 = $these_info[$data];
		}
		
		if($index[0] == 5){
			//$p_id = "<strong>[ ".$factory_sys[1][1]."_".$factory_sys[5][5][0]."_".$factory_sys[5][5][1]."_".$factory_sys[5][5][2]."_".$factory_sys[5][5][3]." ]</strong>";
			$p_id = "<strong>[ ".$factory_sys[1][1]."_".implode("_",$factory_sys[5][5])." ]</strong>";
			$sobscr_info_5 = $p_id;
		}
		
		
		$misc = array();
		$sys = array($caution, $sobscr_info_1, $sobscr_info_2, $sobscr_info_3, $sobscr_info_4, $sobscr_info_5);
		$general = array($misc, $sys);
		
		return $general[$type][$index[0]];
	}
	
	# member_groupInfo() method.
	function member_groupInfo($id){
		global $new_member;
		global $new_group_names;
		
		
		if($id == 0){ // 0 is the entire members
			$grp = $new_member->default_info();
		}else{
			$grp = $new_group_names->find_by_id($id, "id");
		}
		
		return $grp;
	}
	
	# some_list() method.
	function some_list($tbl_name){
		global $database;
		global $new_session;
		
		$sql = " select * from ".$tbl_name." ";
		
		$query = $database->all_Queries($sql);
		$ret_num = $database->get_numOFrows($query);
		
		$ran_ids = array();
		if($ret_num >= 1){
			while($rec = $database->get_associativeResults($query)){
				if($rec['member_id'] != 1){
					$ran_ids[] = $rec['member_id'];
				}
			}
		}
		return $ran_ids;
	}
	
	# all_list() method.
	# Param 1: id's of members
	# Param 2: an associative array of items to search eg. key'id' => val'2'
	# Param 3: true returns an array list, false saves results into combine_data()
	function all_list($some_list, $srch_List, $OL_return_mode=false){
		global $database;
		global $new_session;
		global $new_member;
		
		$ret_list = array();
		
		if(is_array($some_list)){
			for($i=0; $i<count($some_list); $i++){
				$mem_rec = $new_member->find_by_id($some_list[$i], "id");
				if($mem_rec->id != 1 && $mem_rec->status == 1){
					if($OL_return_mode){
						$ret_list[] = organize_list($mem_rec, $i, array(), $OL_return_mode);
					}else{
						organize_list($mem_rec, $i, $srch_List, $OL_return_mode);
					}
				}
			}
			return ($OL_return_mode) ? $ret_list : false;
		}else{
			// Get all
			//$all_mems = memberFactory::find_all();
			$all_mems = $new_member->find_all();
			
			$cnt = 0;
			while($rec = $database->get_objectResults($all_mems)){
				if($rec->id != 1 && $rec->status == 1){
					$cnt++;
					// Get them one-by-one
					$mem_rec = $new_member->find_by_id($rec->id, "id");
					if($OL_return_mode){
						$ret_list[] = organize_list($mem_rec, $cnt, array(), $OL_return_mode);
					}else{
						organize_list($mem_rec, $cnt, $srch_List, $OL_return_mode);
					}
				}
			}
			return ($OL_return_mode) ? $ret_list : false;
		}
	}
	function all_offed_list($some_list, $srch_List, $OL_return_mode=false){
		global $database;
		global $new_session;
		global $new_member;
		
		$ret_list = array();
		
		if(is_array($some_list)){
			for($i=0; $i<count($some_list); $i++){
				$mem_rec = $new_member->find_by_id($some_list[$i], "id");
				if($mem_rec->id != 1 && $mem_rec->status == 0 ||  $mem_rec->status == 2){
					if($OL_return_mode){
						$ret_list[] = organize_list($mem_rec, $i, array(), $OL_return_mode);
					}else{
						organize_list($mem_rec, $i, $srch_List, $OL_return_mode);
					}
				}
			}
			return ($OL_return_mode) ? $ret_list : false;
		}else{
			// Get all
			//$all_mems = memberFactory::find_all();
			$all_mems = $new_member->find_all();
			
			$cnt = 0;
			while($rec = $database->get_objectResults($all_mems)){
				if($rec->id != 1 && $rec->status == 0 ||  $mem_rec->status == 2){
					$cnt++;
					// Get them one-by-one
					$mem_rec = $new_member->find_by_id($rec->id, "id");
					if($OL_return_mode){
						$ret_list[] = organize_list($mem_rec, $cnt, array(), $OL_return_mode);
					}else{
						organize_list($mem_rec, $cnt, $srch_List, $OL_return_mode);
					}
				}
			}
			return ($OL_return_mode) ? $ret_list : false;
		}
	}
	
	function db_mems_grp($id_set=array(), $type=1){
		global $database;
		global $new_member;
		
		$arr = array();
		
		if(count($id_set) > 0){ // It's a group
			for($i=0; $i<count($id_set); $i++){
				$mem_rec = $new_member->find_by_id($id_set[$i], "id");
				$f_and_v = fields_and_values($mem_rec);
				if($type == 1){ // Actives
					if($mem_rec->id != 1 && $mem_rec->status == 1){
						for($j=0; $j<count($f_and_v[0]); $j++){
							$arr[$i][$f_and_v[0][$j]] = $f_and_v[1][$j];
						}
					}
				}else{ // In-actives
					if($mem_rec->id != 1 && $mem_rec->status == 0 ||  $mem_rec->status == 2){
						//$f_and_v = fields_and_values($mem_rec);
						for($j=0; $j<count($f_and_v[0]); $j++){
							$arr[$i][$f_and_v[0][$j]] = $f_and_v[1][$j];
						}
					}
				}
			}
		}else{ // It's all
			$all_mems = $new_member->find_all();
			
			$cnt = 0;
			while($rec = $database->get_objectResults($all_mems)){
				$mem_rec = $new_member->find_by_id($rec->id, "id");
				$f_and_v = fields_and_values($mem_rec);
				if($type == 1){ // Actives
					if($mem_rec->id != 1 && $mem_rec->status == 1){
						for($j=0; $j<count($f_and_v[0]); $j++){
							$arr[$cnt][$f_and_v[0][$j]] = $f_and_v[1][$j];
						}
						
						$cnt ++;
					}
				}else{ // In-actives
					if($mem_rec->id != 1 && $mem_rec->status == 0 ||  $mem_rec->status == 2){
						//$f_and_v = fields_and_values($mem_rec);
						for($j=0; $j<count($f_and_v[0]); $j++){
							$arr[$cnt][$f_and_v[0][$j]] = $f_and_v[1][$j];
						}
						
						$cnt ++;
					}
				}
			}
		}
		
		return $arr;
	}
	
	# saveMember_list_data() method.
	function saveMember_list_data($download=true){
		global $database;
		global $new_group_names;
		global $misceObjs;
		
		$all_tables = group_tables();
		
		$all_tables[1][] = "0_members";
		if($download){
			foreach($all_tables[1] as $table){
				$f = $table.".json";
				
				$process = 0;
				if($table == "0_members"){
					$get_group = array();
					$process = 1;
				}else{
					$get_group = some_list($table);
					if(count($get_group) > 0){
						$process = 1;
					}
				}
				
				if($process == 1){
					//$this_list = ($table == "0_members") ? "" : some_list($table);
					//$list = all_list($get_group, array(), true);
					//$list = (count($list) != 0) ? $list : array();
				}
				$list = ($process == 1) ? db_mems_grp($get_group) : array();
				$json = json_encode($list);
				$misceObjs->log_file("w", $json, "mems_list", $f);
			}
		}else{
			foreach($all_tables[1] as $table){
				$f = $table.".json";
				if($misceObjs->fileExists($f, "mems_list")){
					$misceObjs->remove_file($f, "mems_list");
				}
			}
		}
	}
	function offedMember_list_data($download=true){
		global $database;
		global $new_member;
		global $misceObjs;
		
		if($download){
			$id_set = array();
			//$offed_mems = $new_member->findMultiple_by_id(0, "status");
			$sql = " select * from members where status=0 or status=2 ";
			$offed_mems = $database->all_Queries($sql);
			while($rec = $database->get_selectedResults($offed_mems)){
				$id_set[] = $rec["id"];
			}
			
			//$list = all_offed_list($id_set, array(), true);
			//$list = (count($list) != 0) ? $list : array();
			$list = (count($id_set) > 0) ? db_mems_grp($id_set, 0) : array();
			
			$json = json_encode($list);
			$misceObjs->log_file("w", $json, "mems_list", "offed_mems.json");
		}else{
			if($misceObjs->fileExists("offed_mems.json", "mems_list")){
				$misceObjs->remove_file("offed_mems.json", "mems_list");
			}
		}
	}
	#getMember_list_data() method.
	# $type: false=search single, true=search multiple
	function getMember_list_data($set, $filename, $srch_List){
		global $misceObjs;
		global $combine_data;
		
		$srch_keys = array_keys($srch_List);
		$srch_vals = array_values($srch_List);
		
		$all_data_file = array("mems_list", $filename.".json");
		$all_data = $misceObjs->openJSON_file("", $all_data_file, true);
		
		for($i=0; $i<count($all_data); $i++){
			$all_key_set[] = array_keys($all_data[$i]);
			$all_val_set[] = array_values($all_data[$i]);
		}
		
		organize_data($set, 0, $srch_keys, $srch_vals, $all_key_set, $all_val_set);
	}
		
	function endAll_sessions(){
		global $new_session;
		
		$new_session->unset_messages();
		$new_session->unsetCurr_id();
		$new_session->unsetNew_randomNum();
		$new_session->unset_lastname();
		$new_session->unset_imgManager();
		$new_session->unset_All_data();
		$new_session->unset_relationshipManager();
		$new_session->unset_displayMemberManager();
		$new_session->unset_ranksManager();
		$new_session->unset_returnPage();
		$new_session->unset_multipleVals();
		$new_session->unset_loggedInUser();
	}
	
	# compose_assocArr_toInline() method.
	# Compose Associative Arrays into Inline-Array eg.
	# From
	# "title": "Elder"
	# "gender": "Male"
	# To
	# "title": "Elder", "gender": "Male"
	function compose_assocArr_toInline($n, $keys, $vals){
		global $inline_arr;
		
		if($n < count($keys)){
			$inline_arr[$keys[$n][0]] = $vals[$n][0];
			compose_assocArr_toInline($n+=1, $keys, $vals);
		}
	}
	
	# fields_and_values() method.
	//	&&&&&&&&&&&&	LIST OF MEMBERS		&&&&&&&&&&&&&&&
	function fields_and_values($mem_rec){
		global $database;
		global $new_img;
		global $new_user;
		global $new_rank;
		global $new_rank_hldr;
		global $misceObjs;
		
		//$values = "";
		
		$fields = array("id", "name_1", "name_2", "fn", "on", "ln", "dobstring", "dobnum", "age", "year", "month", "date", "birthday", "yJoined", "dJoined", "yEnded", "dEnded", "title", "gender", "occupation", "address", "hse_num", "contnum", "maritalstat", "numchildren", "img", "status");
		
		for($i=0; $i<count($fields); $i++){
			if($i == 17){ // title
				$values[$i] = array();
			}else{
				$values[$i] = "";
			}
		}
		
		if(!empty($mem_rec)){
			//	***	PROFILE PIC **	//
			$storeImg_obj	= $new_img->find_by_id($mem_rec->id, "member_id");
			
			$img_path;
			if(@$storeImg_obj->img_available == 1){
				$img_path = "_profileImages/cropped/{$storeImg_obj->small_image_name}";
			}else{
				$img_path = "_profileImages/cropped/0_system_small.jpg";
			}
			//	*******************	//
			
			
			
			// Date of Birth
			$date_string = ($mem_rec->dob != "0000-00-00") ? $misceObjs->dateTo_string($mem_rec->dob) : "0000-00-00";
			$age = ($mem_rec->dob != "0000-00-00") ? $misceObjs->ageFrom_dob($mem_rec->dob) : "0000-00-00";
			$y = date("Y", strtotime($mem_rec->dob));
			$m = date("F", strtotime($mem_rec->dob));
			$d = date("d", strtotime($mem_rec->dob));
			
			//$dob = ($mem_rec->dob == "0000-00-00") ? "0000-00-00" : $mem_rec->dob;
			$date_num = date("d/m/Y", strtotime($mem_rec->dob));
			$birthday = $misceObjs->count_down_in_month($mem_rec->dob);
			
			// Year Joined
			$YJ = date("Y", strtotime($mem_rec->register_date));
			$dateJ = $misceObjs->dateTo_string($mem_rec->register_date)[0];
			
			// Year of Deactivation
			$YE = date("Y", strtotime($mem_rec->deregister_date));
			$dateE = $misceObjs->dateTo_string($mem_rec->deregister_date)[0];
			
			$gender = ($mem_rec->gender == "F") ? "Female" : "Male";
			$occupation = $mem_rec->occupation;
			$address = $mem_rec->residence;
			$hse_num = $mem_rec->house_number;
			$cont_num = ($mem_rec->contact_number == 0) ? "" : "0".$mem_rec->contact_number;
			$marital_stat = $mem_rec->marital_stat;
			$num_children = ($mem_rec->have_child == 0) ? "" : $mem_rec->have_child;
			
			$ranks = array();
			$holder = $new_rank_hldr->findMultiple_by_id($mem_rec->id, "member_id");
			while($rec = $database->get_associativeResults($holder)){
				$rank = $new_rank->find_by_id($rec['rank_id'], "id");
				if(!$misceObjs->val_exist($rank->rank, $ranks)){
					$ranks[] = $rank->rank;
				}
			}
			
			$values = array($mem_rec->id, $mem_rec->full_name_1(), $mem_rec->full_name_2(), $mem_rec->firstname, $mem_rec->othernames, $mem_rec->lastname, $date_string, $date_num, $age, $y, $m, $d, $birthday, $YJ, $dateJ, $YE, $dateE, $ranks, $gender, $occupation, $address, $hse_num, $cont_num, $marital_stat, $num_children, $img_path, $mem_rec->status);
			
			if($u = $new_user->find_by_id($mem_rec->id, "member_id")){
				$fields[] = "su";
				$fields[] = "admin";
				$values[] = $u->su;
				$values[] = $u->admin;
			}
		}
		
		//$fields_and_values[] = $fields;
		//$fields_and_values[] = $values;
		
		//return $fields_and_values;
		return array($fields, $values);
	}
	# organize_list() method.
	function organize_list($mem_rec, $index, $srch_List, $return=false){
		global $new_img;
		global $new_user;
		global $misceObjs;
		global $combine_data;
		global $srch_pass; // Declared in requested_srch()
		
		$f_and_v = fields_and_values($mem_rec);
		
		$start_srch = false;
		if(count($srch_List) > 0){
			$srch_keys = array_keys($srch_List);
			$srch_vals = array_values($srch_List);
			$start_srch = true;
		}
	
		$arr = array();
		// Begin multiple search
		if($start_srch){
			organize_data($index, 0, $srch_keys, $srch_vals, $f_and_v[0], $f_and_v[1]);
		}else{
			if($return){
				for($j=0; $j<count($f_and_v[0]); $j++){
					$arr[$f_and_v[0][$j]] = $f_and_v[1][$j];
				}
			}else{
				for($k=0; $k<count($f_and_v[0]); $k++){
					$combine_data[$index][$f_and_v[0][$k]] = $f_and_v[1][$k];
				}
			}
		}
		if($return){
			return $arr;
		}
	}
	# organize_data() method.
	function organize_data($set, $n_1, $srch_keys, $srch_vals, $fields, $values){
		global $misceObjs;
		global $combine_data;
		global $bind_state;
		global $srch_pass; // Declared in requested_srch()
		
		//global $check_val; Debug
		if($n_1 < count($fields)){
			if(is_array($srch_keys)){
				$bind_state = array();
				bind_srch(0, $srch_keys, $srch_vals, $fields[$n_1], $values[$n_1]);
				if(!$misceObjs->val_exist(0, $bind_state)){
					$combine_data[$set][] = pair_srch_set($fields[$n_1], $values[$n_1]);
				}
			}
			organize_data($set, $n_1+=1, $srch_keys, $srch_vals, $fields, $values);
		}
		
	}
	# pair_srch_set() method.
	function pair_srch_set($fields, $values){
		global $misceObjs;
		global $srch_pass;
		
		$list_set = array();
		for($j=0; $j<count($fields); $j++){
			$list_set[$fields[$j]] = $values[$j];
		}
		return $list_set;
	}
	# single_srch() method.
	function single_srch($srch_key, $fields){
		for($i=0; $i<count($fields); $i++){
			if($srch_key == $fields[$i]){
				$index = $i;
				break;
			}
		}
		return $index;
	}
	# bind_srch() method.
	function bind_srch($n, $srch_keys, $srch_vals, $fields, $values){
		global $misceObjs;
		global $bind_state;
		global $combine_data;
		
		if($n < count($srch_keys)){
			$index = single_srch($srch_keys[$n], $fields);
			if($srch_keys[$n] == "age"){
				if($values[$index] >= $srch_vals[$n][0] && $values[$index] <= $srch_vals[$n][1]){
					$bind_state[] = 1;
				}else{
					$bind_state[] = 0;
				}
			}elseif($srch_keys[$n] == "title"){
				if(count($values[$index]) >= 1){
					if($misceObjs->val_exist($srch_vals[$n], $values[$index])){
						$bind_state[] = 1;
					}else{
						$bind_state[] = 0;
					}
				}else{
					$bind_state[] = 0;
				}
			}elseif($srch_keys[$n] == "name_2"){
				$srch_inits = $srch_vals[$n];
				// Start from 1'name' through to 4 (fn, on, ln)
				if(regExp_init(1, $srch_inits, $values)){
					$bind_state[] = 1;
				}else{
					$bind_state[] = 0;
				}
			}else{
				if($values[$index] == $srch_vals[$n]){
					$bind_state[] = 1;
				}else{
					$bind_state[] = 0;
				}
			}
			bind_srch($n+=1, $srch_keys, $srch_vals, $fields, $values);
		}
	}
	# regExp_init() method.
	function regExp_init($ini_n, $srch_term, $value){
		// If the term is at the start/middle/end
		$srch_match = "^{$srch_term}|{$srch_term}|{$srch_term}$";
		
		if($ini_n < 5){ // 5 is above 'ln' from 1 'name'
			if($value[$ini_n] != ""){
				if(@eregi($srch_match, $value[$ini_n])){
					return true;
				}else{
					$ini_n+=1;
				}
			}else{
				$ini_n+=1;
			}
		}else{
			return false;
		}
		regExp_init($ini_n, $srch_term, $value);
	}
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
	
	
	# mem_data_processor() method.
	function mem_data_processor($state){
		global $database;
		global $new_session;
		global $new_user;
		global $new_group_labels;
		global $new_group_names;
		global $new_member;
		global $new_register;
		global $mem_rec;
		global $misceObjs;
		
		$this_mem = (!$state) ? $mem_rec : $new_member;
		
		$getCheck_names = array();
		$getCheck_vals = array();
		$getGroups = array();
		$unix_time = $misceObjs->nowDt_InUnixTS(time());
	
		// Get paths to attendance
		$dir = $new_register->return_log_path();
		
		//var_export($post, true);
		$all_labels = $new_group_labels->find_all();
		while($rec = $database->get_objectResults($all_labels)){
			$no_space = $misceObjs->take_off_spaces($rec->name);
			
			// $getCheck_names are the names on the form
			// and are not table names
			$getCheck_names[] = strtolower($no_space);
			
			$getGroups[] = children_tables($rec->id);
		}
		
		foreach($_POST as $key_1 => $val_1){
			if(is_array($val_1)){
				foreach($val_1 as $val_2){
					// Find non-strict member groups.
					// Multiple selection allowed
					if($misceObjs->val_exist($key_1, $getCheck_names)){
						$getCheck_vals[] = $val_2;
					}else{
						if($val_1[0] == 1){ // If check-val not 0 but 1
							// Update State
							if(!$state){
								if(!empty($val_1[1])){
									if($key_1 == "auto_off"){
										$this_mem->$key_1 = 1; // Specified
									}else{
										$this_mem->$key_1 = $val_1[1]; // Specified
									}
								}
								
							// New State
							}else{
								if($key_1 == "auto_off"){
									$this_mem->$key_1 = 1; // Specified
								}else{
									$this_mem->$key_1 = $val_1[1]; // Specified
								}
							}
						}else{
							//$this_mem->$key_1 = $val_1[0]; // Original
							if($key_1 == "auto_off"){
								$this_mem->$key_1 = 0; // Specified
							}else{
								$this_mem->$key_1 = $val_1[0]; // Specified
							}
						}
					}
				}
			}else{
				// Check strict member groups.
				// Only single selection.
				if($misceObjs->val_exist($key_1, $getCheck_names)){
					$getCheck_vals[] = $val_1;
				}else{
					// Update State
					if(!$state){
						if(!empty($val_1)){
							if($key_1 == "contact_number"){
								$val_1 = str_replace(" ", "", $val_1);
								$this_mem->$key_1 = preg_replace('/-+/', '', $val_1);
							}else{
								$this_mem->$key_1 = $val_1;
							}
						}
								
					// New State
					}else{
						if($key_1 == "contact_number"){
							$val_1 = str_replace(" ", "", $val_1);
							$this_mem->$key_1 = preg_replace('/-+/', '', $val_1);
						}else{
							$this_mem->$key_1 = $val_1;
						}
					}
				}
			}
		}
		
		$this_mem->groups = (count($getCheck_vals) == 0) ? 0 : 1;
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		if($state){
			$this_mem->registered_by = $new_session->user_id;
			$this_mem->register_date = strftime("%Y-%m-%d", $unix_time);
			$this_mem->status = 1;
			if($this_mem->add_member()){
				$new_id = $this_mem->inserted_memberID;
				foreach($getCheck_vals as $grp_id){
				//print_r($getCheck_vals);
					$grp = $new_group_names->find_by_id($grp_id, "id");
					$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
					
					$sql = " insert into ".$grp_name." (id, member_id)";
					$sql .= " values('', '".$new_id."') ";
					$database->all_Queries($sql);
					
					// Add to selected groups
					$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
					$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
					$thisCongreg[0][0][] = $new_id;
					$thisCongreg[0][1][] = 1;
					$thisCongreg[0][2][] = array(array(1, date("Y-m-d"), 0));
					$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
					$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
				}
					
				// Also add to the entire church
				$grp = $this_mem->default_info();
				$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
				$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
				$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
				$thisCongreg[0][0][] = $new_id;
				$thisCongreg[0][1][] = 1;
				$thisCongreg[0][2][] = array(array(1, date("Y-m-d"), 0));
				$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
				$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
				
				// New members that do not reflect in old att. reg., fix.
				remove_by_memberID_2(array($new_id), 1);
					
				if($this_mem::$mysql_call){
					return true;
				}
			}
			return false;
		}else{
			// Groups available
			if($this_mem->groups == 1){
				$checkedGrp_names = array();
				$checkedGrp_dc = array(); // Date Created
				foreach($getCheck_vals as $grp_id){
					$grp = $new_group_names->find_by_id($grp_id, "id");
					$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
					$checkedGrp_names[] = $grp_name;
					$checkedGrp_dc[] = $grp->created_on;
				}
				
				foreach($getGroups as $grps){
					remove_by_memberID($grps[1], $this_mem->id, $checkedGrp_names);
					
					foreach($grps[0] as $grp_id){
						$grp = $new_group_names->find_by_id($grp_id, "id");
						$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
						
						$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
						$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
						if($misceObjs->val_exist($this_mem->id, $thisCongreg[0][0])){
							$thisCongreg[0][1][$misceObjs->valIn_arr] = 0;
						}
						$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
						$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
					}
				}
				for($i=0; $i<count($checkedGrp_names); $i++){
					$grp_id = $getCheck_vals[$i];
					$grp_name = $checkedGrp_names[$i];
					$grp_dc = $checkedGrp_dc[$i];
					
					$sql = " select * from ".$grp_name;
					$sql .= " where member_id=".$this_mem->id." ";
					$query = $database->all_Queries($sql);
					
					// If the id does not already exist
					$num = $database->get_numOFrows($query);
					if(!$num >= 1){
						$sql = " insert into ".$grp_name." (id, member_id)";
						$sql .= " values('', '".$this_mem->id."') ";
						$database->all_Queries($sql);
					}
					
					$congreg_arr = array($grp_id, $grp_dc, $grp_name);
					$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
					if(!$misceObjs->val_exist($this_mem->id, $thisCongreg[0][0])){
						$thisCongreg[0][0][] = $this_mem->id;
						$thisCongreg[0][1][] = 1;
						$thisCongreg[0][2][] = array(array(1, date("Y-m-d"), 0));
					}
					if($misceObjs->val_exist($this_mem->id, $thisCongreg[0][0])){
						$thisCongreg[0][1][$misceObjs->valIn_arr] = 1;
					}
					$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
					$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
				}
				
				// New members that do not reflect in old att. reg., fix.
				remove_by_memberID_2(array($this_mem->id), 1);
				
				$this_mem->update("id", true);
				
				$user = $new_user->find_by_id($this_mem->id, "member_id");
				if($user->admin == 1){
					$dir = array("v", "engine");
					$factory_sms_file = array($dir, "sms.json");
					$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
					$message_1 = "This Software is FREE, do not pay any amount to purchase except installation & Technical Support fees & subscription renewal fees. Call 0558244996, email kwadjodanq@gmail.com for info. Thank You!";
					$factory_sms[1][] = array(array("developer", "Admin User"), $message_1, array($this_mem->id), "", 1, 0, 1);
					$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
				}
				return true;
			
			// If group not available
			}else{
				foreach($getGroups as $grps){
					remove_by_memberID($grps[1], $this_mem->id, array());
					
					foreach($grps[0] as $grp_id){
						$grp = $new_group_names->find_by_id($grp_id, "id");
						$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
						
						$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
						$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
						if($misceObjs->val_exist($this_mem->id, $thisCongreg[0][0])){
							$thisCongreg[0][1][$misceObjs->valIn_arr] = 0;
							$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
							$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
						}
					}
				}
				
				// New members that do not reflect in old att. reg., fix.
				remove_by_memberID_2(array($this_mem->id), 1);
				
				$this_mem->update("id", true);
				
				$user = $new_user->find_by_id($this_mem->id, "member_id");
				if($user->admin == 1){
					$dir = array("v", "engine");
					$factory_sms_file = array($dir, "sms.json");
					$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
					$message_1 = "This Software is FREE, do not pay any amount to purchase except installation & Technical Support fees & subscription renewal fees. Call 0558244996, email kwadjodanq@gmail.com for info. Thank You!";
					$factory_sms[1][] = array(array("developer", "Admin User"), $message_1, array($this_mem->id), "", 1, 0, 1);
					$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
				}
				if($this_mem::$mysql_call){
					return true;
				}
			}
			return false;
			
		}
	}
	
	function mem_data_processor_json($data){
		global $database;
		global $new_session;
		global $new_member;
		global $new_user;
		global $misceObjs;
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		
		//$unix_time = $misceObjs->nowDt_InUnixTS(time());
		
		foreach($data[0] as $key => $val){
			$new_member->$key = $val;
		}
		$new_member->status = 1;
		$new_member->auto_off = 1;
		
		if($new_member->add_member()){
			$new_id = $new_member->inserted_memberID;
			
		
			$all_rec = $new_member->find_all();
			if($database->get_numOFrows($all_rec) == 2){
				$dir = array("v", "engine");
				$factory_sys_file = array($dir, "system.json");
				$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
				
				$fname = $data[0]["firstname"];
				$oname = $data[0]["othernames"];
				$lname = $data[0]["lastname"];
				$fullname = $fname;
				$fullname .= ($oname != "") ? " ".$oname : "";
				$fullname .= " ".$lname;
				
				$uname = @trim(strtolower($fname));
				$pass = @trim(strtolower($fname));
				$enc_pass = sha1($pass);
				
				$message_1 = "Dear ".$fullname.", your new account on ";
				$message_1 .= $factory_sys[1][0];
				$message_1 .= " software was successfully created.";
				$message_1 .= " You're now the Admin User";
				$message_1 .= " with Username: ".$uname;
				$message_1 .= " and Password: ".$uname;
				$message_1 .= ". All in small letters, you can change these when you log in.";
				$message_2 = "This Software is FREE, do not pay any amount to purchase except installation & Technical Support fees & subscription renewal fees. Call 0558244996, email kwadjodanq@gmail.com for info. Thank You!";
				
				$new_user->member_id = $new_id;
				$new_user->username = $uname;
				$new_user->password = $enc_pass;
				$new_user->su = 1;
				$new_user->admin = 1;
				$new_user->create(false);
				// Modes - add. update & remove
				user_backup($new_id, $uname, $pass, "add");
				
				$factory_sms_file = array($dir, "sms.json");
				$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
				$factory_sms[1][] = array(array("developer", "First Account"), $message_1, array($new_id), "", 1, 0, 1);
				$factory_sms[1][] = array(array("developer", "First Account"), $message_2, array($new_id), "", 1, 0, 1);
				$factory_sms[1][] = array(array("developer", "New Client"), $factory_sys[1][0].", Client: ".$factory_sys[1][1]." - ".$data[0]["contact_number"].", Date: ".$factory_sys[1][2], array("558244996"), "", 0, 0, 1);
				$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		
		
				// System information or Notice to the client by displaying
				$now = $misceObjs->nowDt_InUnixTS(time());
				$end_date = ceil(60*60*24) * 7;
				$dir = array("v", "engine");
				$factory_sys_info_file = array($dir, "sys_info.json");
				$factory_sys_info = $misceObjs->openJSON_file("", $factory_sys_info_file, true);
				$factory_sys_info[0][0] = 1;
				$factory_sys_info[0][1] = $now + $end_date;
				$factory_sys_info = $misceObjs->openJSON_file($factory_sys_info, $factory_sys_info_file, false, false);
			}	
				
			// Also add to the entire church
			$grp = $new_member->default_info();
			$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
			$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
			$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
			$thisCongreg[0][0][] = $new_id;
			$thisCongreg[0][1][] = 1;
			$thisCongreg[0][2][] = array(array(1, date("Y-m-d"), 0));
			$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
			$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
			
			// New members that do not reflect in old att. reg., fix.
			remove_by_memberID_2(array($new_id), 1);
			
			notes_factory(1, array($new_id, "members", $data[1][0]));
		}
	}
	
	function notes_factory($mode, $arr){
		global $new_note;
		global $misceObjs;
		
		$notes_file = array("notes", "notes.json");
		$notes = $misceObjs->openJSON_file("", $notes_file, true);
		
		if($mode == 1){ // New
			$TS = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
			$new_note->type_id = $arr[0];
			$new_note->type_name = $arr[1];
			$new_note->date = $TS;
			
			$new_note->create(false);
			if($new_note::$mysql_call){
				$this_id = $new_note::$new_id.$arr[0];
				
				$notes_arr = array($this_id, $TS, $arr[1]);
				$notes = $misceObjs->getJSON_assocContent($notes, array(1, $arr[2]), $notes_arr, false);
				//$misceObjs->log_file("w", $content, $dir, $thisName, true);
				$notes = $misceObjs->openJSON_file($notes, $notes_file, false);
			}
		}
		
		if($mode == 2){ // Update
			$note = $new_note->find_by_id($arr[0], "type_id");
		
			if(!empty($note->id)){
				$this_id = $note->id.$arr[0];
				//$thisName = $misceObjs->compose_name($this_id, $note->date, $type_name);
				//$thisName = $misceObjs->keeping_filename($thisName);
				$notes_arr = array($this_id, $note->date, $arr[1]);
				$notes = $misceObjs->getJSON_assocContent($notes, array(1, $arr[2]), $notes_arr, false);
				//$misceObjs->log_file("w", $content, $dir, $thisName, true);
				$notes = $misceObjs->openJSON_file($notes, $notes_file, false);
			}else{
				notes_factory(1, $arr);
			}
		}
		
		if($mode == 3){ // View
			$note = $new_note->find_by_id($arr[0], "type_id");
			
			if(!empty($note->id)){
				$this_id = $note->id.$arr[0];
				
				$notes_arr = array($this_id, $note->date, $arr[1]);
				$thisNote = $misceObjs->getJSON_assocContent($notes, array(2, ""), $notes_arr, false);
				
				return $thisNote;
			}
		}
		
		if($mode == 4){ // Remove
			$note = $new_note->find_by_id($arr[0], "type_id");
			$this_id = $note->id.$arr[0];
			$notes_arr = array($this_id, $note->date, $arr[1]);
			$thisNote = $misceObjs->getJSON_assocContent($notes, array(0, ""), $notes_arr, false);
			$notes = $misceObjs->openJSON_file($thisNote, $notes_file, false);
			$note->delete($note->id, "id", false, false);
		}
	}
	
	# remove_by_memberID() method.
	// This is only removing from group tables
	function remove_by_memberID($table_array, $this_id, $checkAgainst){
		global $database;
		global $misceObjs;
		
		$CA_size = (count($checkAgainst) >= 1) ? true : false;
		if(is_array($table_array)){
			$succ = array();
			if($CA_size){
				$opposite_name = array();
				for($j=0; $j<count($table_array); $j++){
					// Get all list that does not reflect in $checkAgainst
					if(!$misceObjs->val_exist($table_array[$j], $checkAgainst)){
						$opposite_name[] = $table_array[$j];
					}
				}
			}
			
			$these_names = ($CA_size) ? $opposite_name : $table_array;
			foreach($these_names as $table){
				$sql_1 = "select * from ".$table;
				$sql_1 .= " where member_id=".$this_id;
				$query_1 = $database->all_Queries($sql_1);
				$num = $database->get_numOFrows($query_1);
				if($num >= 1){
					$sql = " delete from ".$table;
					$sql .= " where member_id=".$this_id." limit 1 ";
					$database->all_Queries($sql);
					
					if($database->confirm_affectedRow()){
						$succ[] = 1;
					}else{
						$succ[] = 0;
					}
				}
			}
			
			return $succ;
		}
	}
	
	function get_allFiles_for_allGroups(){
		global $new_member;
		global $misceObjs;
		
		$all_tables = group_tables();
		
		$mem_info = $new_member->default_info();
		$all_tables[0][] = $mem_info->id;
		$grp_name = $misceObjs->group_table_names($mem_info->id, $mem_info->name);
		$all_tables[1][] = $grp_name;
		$all_tables[2][] = array($mem_info->created_by, $mem_info->created_on, $mem_info->status);
		
		$all_rootsFN = array();
		$columns_data = $misceObjs->getColumns_fromRows(0, $all_tables, array());
		for($i=0; $i<count($columns_data); $i++){
			$grp_id = $columns_data[$i][0];
			$dc = $columns_data[$i][2][1];
			$grp_name = $columns_data[$i][1];
			
			// Get the file names & id for each group
			$congreg_arr = array($grp_id, $dc, $grp_name);
			$all_rootsFN[] = array($grp_id, $congreg_arr);
		}
		
		return $all_rootsFN;
	}
	
	function remove_by_memberID_1($id_set, $table_id){
		global $database;
		global $new_member;
		global $new_img;
		global $new_register;
		global $misceObjs;
		
		$grp = member_groupInfo($table_id);
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
		
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		foreach($id_set as $mem_id){
			$mem_rec = $new_member->find_by_id($mem_id, "id");
			$mode = false;
			if(isset($mem_rec->id)){
				$mode = true;
			}
			if($mode){
				$img_rec = $new_img->find_by_id($mem_id, "member_id");
				if(!isset($img_rec->id)){
					$new_img->member_id = $mem_id;
					$new_img->img_available = 0;
					//$new_img->update(false);
					$new_img->create(false);
				}
			}
			
			// Exists in the files
			if($misceObjs->val_exist($mem_id, $thisCongreg[0][0])){
				if(!$mode){ // But not on the table
					$i = $misceObjs->valIn_arr;
					
					// Remove from files
					array_splice($thisCongreg[0][0], $i, 1);
					array_splice($thisCongreg[0][1], $i, 1);
					
					$get_all = $new_register->findMultiple_by_id($grp->id, "type_id");
					$ret_num = $database->get_numOFrows($get_all);
					if($ret_num > 0){
						while($rec = $database->get_associativeResults($get_all)){
							$file_id = $rec["id"].$rec["type_id"];
							$grp = member_groupInfo($rec["type_id"]);
							$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
							$keeping_arr = array($file_id, $rec["date"], $grp_name);
							if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
								$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
								array_splice($thisKeeping[0], $i, 1);
								array_splice($thisKeeping[1], $i, 1);
								array_splice($thisKeeping[2], $i, 1);
								$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
							}
						}
					}
				}
				
			// Does not exist in the files
			}else{
				if($mode){ // But exists on the table
					$i = $misceObjs->inbetween_index(0, $mem_id, $thisCongreg[0][0]);
					
					// Put them in the files
					array_splice($thisCongreg[0][0], $i, 0, $mem_id);
					array_splice($thisCongreg[0][1], $i, 0, 1);
					
					$get_all = $new_register->findMultiple_by_id($grp->id, "type_id");
					$ret_num = $database->get_numOFrows($get_all);
					if($ret_num > 0){
						while($rec = $database->get_associativeResults($get_all)){
							$file_id = $rec["id"].$rec["type_id"];
							$grp = member_groupInfo($rec["type_id"]);
							$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
							$keeping_arr = array($file_id, $rec["date"], $grp_name);
							if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
								$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
								array_splice($thisKeeping[0], $i, 0, 0);
								array_splice($thisKeeping[1], $i, 0, 0);
								array_splice($thisKeeping[2], $i, 0, array(array()));
								$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
							}
						}
					}
				}
			}
		}
		$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);
		
		$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
		$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
	}
	
	// This removes the member from the files
	function remove_by_memberID_2($id_set, $mode){
		global $database;
		global $new_register;
		global $misceObjs;
		
		$all_files = get_allFiles_for_allGroups();
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		if($mode == 0 || $mode == 1){
			foreach($id_set as $mem_id){
				foreach($all_files as $each_root){
					//if(count($each_root) > 0){
					$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $each_root[1]);

					//if(count($thisCongreg[0][0]) > 0){
					if(count($thisCongreg) > 0 && count($thisCongreg[0][0]) > 0){
						if($misceObjs->val_exist($mem_id, $thisCongreg[0][0])){
							$all_reg = $new_register->findMultiple_by_id($each_root[0], "type_id");
							$ret_num = $database->get_numOFrows($all_reg);
							if($ret_num > 0){
								while($rec = $database->get_selectedResults($all_reg)){
									$file_id = $rec["id"].$rec["type_id"];
									$grp = member_groupInfo($rec["type_id"]);
									$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
									$keeping_arr = array($file_id, $rec["date"], $grp_name);
									//echo "remove_by_memberID_2<br />";
									if($misceObjs->getJSON_assocContent($keeping, array(3, ""), $keeping_arr, false)){
										$thisKeeping = $misceObjs->getJSON_assocContent($keeping, array(2, ""), $keeping_arr, false);
										
										$save = false;
										if($mode == 0){
											array_splice($thisKeeping[0], $misceObjs->valIn_arr, 1);
											array_splice($thisKeeping[1], $misceObjs->valIn_arr, 1);
											array_splice($thisKeeping[2], $misceObjs->valIn_arr, 1);
											$save = true;
										}
										
										// New Ids should reflect in already existing keeping files
										if($mode == 1){
											if(!isset($thisKeeping[0][$misceObjs->valIn_arr])){
												$thisKeeping[0][$misceObjs->valIn_arr] = 0;
												$thisKeeping[1][$misceObjs->valIn_arr] = 0;
												$thisKeeping[2][$misceObjs->valIn_arr] = array();
												$save = true;
											}
										}
										if($save){
											$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr, false);
											$keeping = $misceObjs->openJSON_file($keeping, $keeping_file, false);

										}
									}
								}
							}
							if($mode == 0){
								array_splice($thisCongreg[0][0], $misceObjs->valIn_arr, 1);
								array_splice($thisCongreg[0][1], $misceObjs->valIn_arr, 1);
								array_splice($thisCongreg[0][2], $misceObjs->valIn_arr, 1);
								$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $each_root[1]);
								$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);

							}
						}
					}
				}
			}
		}
	}
	function deactuvate_by_memberID_2($id_set, $mode){
		global $database;
		global $new_member;
		global $new_group_names;
		global $new_register;
		global $misceObjs;
		
		$all_files = get_allFiles_for_allGroups();
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		
		foreach($id_set as $mem_id){
			foreach($all_files as $each_root){
				if(!$misceObjs->getJSON_assocContent($congregation, array(3, ""), $each_root[1])){
					$congregation = fix_grps($congregation, $each_root);
				}
				$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $each_root[1]);
				if(count($thisCongreg) == 0){
					$congregation = fix_grps(array($congregation, $congreg_file), $each_root);
					$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $each_root[1]);
				}

				if(count($thisCongreg[0][0]) > 0){
					if($misceObjs->val_exist($mem_id, $thisCongreg[0][0])){
						$switch = false;
						if($mode == 0){
							$thisCongreg[0][1][$misceObjs->valIn_arr] = 0;
							$switch = true;
						}
						if($mode == 1){
							$thisCongreg[0][1][$misceObjs->valIn_arr] = 1;
							$switch = true;
						}
						if($switch){
							$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $each_root[1]);
							$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);

						}
					}
				}
			}
		}
	}
	# Handle Non-existing/Empty group data in file
	function fix_grps($file_data, $each_root){
		global $database;
		global $new_member;
		global $new_group_names;
		global $new_register;
		global $misceObjs;
		
		$this_group = $new_group_names->find_by_id($each_root[1][0], "id");
		$grp_name = $misceObjs->group_table_names($this_group->id, $this_group->name);
		$congreg_arr = array($this_group->id, $this_group->created_on, $grp_name);
		
		$sql = " select * from ".$grp_name;
		$grp_data = $database->all_Queries($sql);
		$this_set = array(array(), array(), array());
		if($database->get_numOFrows($grp_data) > 0){
			while($rec = $database->get_selectedResults($grp_data)){
				$mem_rec = $new_member->find_by_id($rec['member_id'], "id");
				$this_set[0][] = $mem_rec->id;
				$this_set[1][] = ($mem_rec->status == 1) ? 1 : 0;
				$this_set[2][] = array(array(0, "", 0));
			}
		}
		
		$att_data = $new_register->findMultiple_by_id($this_group->id, "type_id");
		$att_set = array(array(), array());
		if($database->get_numOFrows($att_data) > 0){
			$cnt = 1;
			while($rec = $database->get_selectedResults($att_data)){
				$att_set[1][] = $rec['id'];
				if($rec['state'] == 1){
					$att_set[0][] = $cnt;
					$cnt ++;
				}else{
					$att_set[0][] = 0;
				}
			}
		}
		$content = array($this_set, $att_set);
		$file_data[0] = $misceObjs->getJSON_assocContent($file_data[0], array(1, $content), $congreg_arr);
		$file_data[0] = $misceObjs->openJSON_file($file_data[0], $file_data[1], false);
		
		return $file_data[0];
	}
	
	# changeFileName_byID() method.
	function changeFileName_byID($on, $id, $name=""){
		global $database;
		global $new_group_names;
		global $new_register;
		global $new_note;
		global $misceObjs;
		
		// We get these as tables
		$this_class = array($new_register, $new_note);
		// We get these as paths
		// Each index is the path to same index of table above
		$dir_paths_1 = array($new_register->return_log_path(), "notes");
		
		$attendance = array(array("attendance", "congregation.json"), array("attendance", "keeping.json"));
		$notes_file = array(array("notes", "notes.json"));
		$dir_paths_2 = array($attendance, $notes_file);
		
		$all_rec = $this_class[$on]->findMultiple_by_id($id, "type_id");
		$num = $database->get_numOFrows($all_rec);
		if($num >= 1){
			while($rec = $database->get_associativeResults($all_rec)){
				$file_id = $rec['id'].$rec['type_id'];
				$old_name = $misceObjs->compose_name($file_id, $rec['date'], $rec['type_name']);
				$new_name = $misceObjs->compose_name($file_id, $rec['date'], $name);
				$old_name = $misceObjs->keeping_filename($old_name, false);
				$new_name = $misceObjs->keeping_filename($new_name, false);
				
				$old_path_arr = array($file_id, $rec['date'], $rec['type_name']);
				$new_path_arr = array($file_id, $rec['date'], $rec['type_name']);
				
				$this_rec = $this_class[$on]->find_by_id($rec['id'], "id");
				$this_rec->type_name = $name;
				$this_rec->update("id", false);
				
				if(is_array($dir_paths_2[$on])){
					for($i=0; $i<count($dir_paths_2[$on]); $i++){
						$open_dir = $misceObjs->openJSON_file("", $dir_paths_2[$on][$i], true);
						if($misceObjs->getJSON_assocContent($open_dir, array(3, ""), $old_path_arr)){
							$this_name = $misceObjs->getJSON_assocContent($open_dir, array(4, $new_path_arr), $old_path_arr);
							$this_data = $misceObjs->openJSON_file($this_name, $dir_paths_2[$on][$i], false);
						}
					}
				}else{
					$open_dir = $misceObjs->openJSON_file("", $dir_paths_2[$on], true);
					if($misceObjs->getJSON_assocContent($open_dir, array(3, ""), $old_path_arr)){
						$this_name = $misceObjs->getJSON_assocContent($open_dir, array(4, $new_path_arr), $old_path_arr);
						$this_data = $misceObjs->openJSON_file($this_name, $dir_paths_2[$on], false);
					}
				}
			}
		}
	}
	
	# removeFileName_byID_1() method.
	function removeFileName_byID_1($on, $id){
		global $database;
		global $new_register;
		global $new_note;
		global $misceObjs;
		
		// We get these as tables
		$this_class = array($new_register, $new_note);
		// We get these as paths
		// Each index is the path to same index of table above
		
		$attendance = array(array("attendance", "congregation.json"), array("attendance", "keeping.json"));
		$notes_file = array(array("notes", "notes.json"));
		$dir_paths_2 = array($attendance, $notes_file);
		
		if($on < count($this_class)){
			$all_rec = $this_class[$on]->findMultiple_by_id($id, "type_id");
			$num = $database->get_numOFrows($all_rec);
			if($num >= 1){
				while($rec = $database->get_associativeResults($all_rec)){
					$file_id = $rec['id'].$rec['type_id'];
					if($on == 1){ // For the notes. Type name isn't composed.
						$grp_name = $rec["type_name"];
					}else{
						$grp = member_groupInfo($rec["type_id"]);
						$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
					}
					$path_arr = array($file_id, $rec['date'], $grp_name);
					if(is_array($dir_paths_2[$on])){
						for($i=0; $i<count($dir_paths_2[$on]); $i++){
							$open_dir = $misceObjs->openJSON_file("", $dir_paths_2[$on][$i], true);
							if($misceObjs->getJSON_assocContent($open_dir, array(3, ""), $path_arr, false)){
								$open_dir = $misceObjs->getJSON_assocContent($open_dir, array(0, ""), $path_arr, false);
								$open_dir = $misceObjs->openJSON_file($open_dir, $dir_paths_2[$on][$i], false);
							}
						}
					}else{
						$open_dir = $misceObjs->openJSON_file("", $dir_paths_2[$on], true);
						if($misceObjs->getJSON_assocContent($open_dir, array(3, ""), $path_arr, false)){
							$open_dir = $misceObjs->getJSON_assocContent($open_dir, array(0, ""), $path_arr, false);
							$open_dir = $misceObjs->openJSON_file($open_dir, $dir_paths[$on], false);
						}
					}
					$this_class[$on]->delete($rec['id'], "id", false, false);
					
					removeFileName_byID_1($on+=1, $rec['id']);
				}
			}
		}
	}
	
	# removeFileName_byID_2() method.
	// Only for Attendance
	// Modify to function for multiple dirs
	function removeFileName_byID_2($group_obj, $grp_name, $dir){
		global $misceObjs;
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$congreg_arr = array($group_obj->id, $group_obj->created_on, $grp_name);
		if($misceObjs->getJSON_assocContent($congregation, array(3, ""), $congreg_arr)){
			$congregation = $misceObjs->getJSON_assocContent($congregation, array(0, ""), $congreg_arr);
			$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
		}
	}
	
	# group_tables() method.
	function group_tables(){
		global $database;
		global $misceObjs;
		global $new_group_labels;
		global $new_group_names;
		
		$getTable_ids = array();
		$getTable_names = array();
		$getTable_others = array();
		
		$all_labels = $new_group_labels->find_all();
		while($rec_1 = $database->get_objectResults($all_labels)){
			$grp_tables = $new_group_names->findMultiple_by_id($rec_1->id, "label_id");
			if($rec_1->status == 1){
				while($rec_2 = $database->get_objectResults($grp_tables)){
					$getTable_ids[] = $rec_2->id;
					$grp_name = $misceObjs->group_table_names($rec_2->id, $rec_2->name);
					$getTable_names[] = $grp_name;
					$getTable_others[] = array($rec_2->created_by, $rec_2->created_on, $rec_2->status);
				}
			}
		}
		
		$arr = array($getTable_ids, $getTable_names, $getTable_others);
		return $arr;
	}
	# children_tables() method.
	function children_tables($label_id){
		global $database;
		global $misceObjs;
		global $new_group_labels;
		global $new_group_names;
		
		// Here to check status
		$label = $new_group_labels->find_by_id($label_id, "id");
		$grp_tables = $new_group_names->findMultiple_by_id($label_id, "label_id");
		
		$getTable_ids = array();
		$getTable_names = array();
		
		if($label->status == 1){
			while($rec = $database->get_objectResults($grp_tables)){
				$getTable_ids[] = $rec->id;
				$grp_name = $misceObjs->group_table_names($rec->id, $rec->name);
				$getTable_names[] = $grp_name;
			}
		}
		
		$arr = array($getTable_ids, $getTable_names);
		return $arr;
	}
	
	# ranks_and_deps() method.
	// Ranks & the departments/Groups their assigned
	function ranks_and_deps($grp_id, $allow_truncate=true){
		global $new_group_labels;
		global $new_group_names;
		
		$grp_name = "";
		if($grp_id != 0){
			$grp = $new_group_names->find_by_id($grp_id, "id");
			$lbl = $new_group_labels->find_by_id($grp->label_id, "id");
			$lbl_name = $lbl->name;
			$grp_name = $grp->name;
		}else{
			$lbl_name = "The Entire Church";
		}
		
		$trnc_lblName = ($allow_truncate) ? truncate_name($lbl_name) : $lbl_name;
		
		$trnc_grpName = ($allow_truncate) ? truncate_name($grp_name) : $grp_name;
		
		$rank_dep = "[ ".$trnc_lblName;
		$rank_dep .= (!empty($trnc_grpName)) ? " => ".$trnc_grpName : "";
		$rank_dep .= " ]";
		
		return $rank_dep;
	}
	
	function truncate_name($name){
		$trnc_grpName = $name;
		$truncate = substr($name, 0, 5)."..";
		if(strlen($name) > 5){
			if(strlen($truncate) < strlen($name)){
				$trnc_grpName = $truncate;
			}
		}
		
		return $trnc_grpName;
	}
	
	function u_processor($applications, $mode=0){
		global $new_session;
		global $misceObjs;
		global $new_member;
		global $new_img;
		global $new_user;
		
		if($mode == 0){
			$user_exists = array();
			$on_id = 0;
			$mem_rec = array();
			$return_page = "";
			$su_on = false;
			$dir = array("v", "engine");
			$u_h_dir = array($dir, "user_history.json"); // User History
			
			$action_type = -1;
			if(isset($applications[1]['grant-login'])){ // To an existing U
				$action_type = 1;
			}elseif(isset($applications[1]['grant-add'])){ // Add new U
				$action_type = 2;
			}elseif(isset($applications[1]['grant-change'])){ // Change U
				$action_type = 3;
			}elseif(isset($applications[1]['follow-return'])){
				$action_type = 0;
			}
			
			prep_page(3);
			
			if($action_type >= 1){
			}
			if(isset($applications[1]['on_id'])){
				$on_id = $applications[1]['on_id'];
				
				// Everytime an id comes in
				$page_name = "index.php?sm=true";
				if($new_session->page_name[0] != ""){
					$page_name = $new_session->page_name[0];
				}
				if(isset($applications[1]['return-page'])){
					$page_name = $applications[1]['return-page'];
				}
				$return_page = $page_name;
				
				$user_exists = $new_user->find_by_id($on_id, "member_id");
				$mem_rec = $new_member->find_by_id($on_id, "id");
				
				$su_on = (isset($applications[1]['request-change']) && $user_exists->su == 1 ? "&request-change": false);
			}
			
			if($action_type >= 1){
				$uname = trim($applications[1]['username']);
				$pass = sha1(trim($applications[1]['password']));
				
				$login_user = $new_user::authenticate($uname, $pass);
			}
			
			if($action_type == 1){
				if($login_user[1] == 1){
					if(!$misceObjs->checkSys_date($misceObjs->nowDt_InUnixTS(time()), $applications[0][3][0]) && $login_user[0]->member_id != 1){
						$new_session->message(successANDfailed_messages("", sys_mess_preset(array(0, 1))));
						redirect_to($_SERVER['PHP_SELF']."?sm=true");
					}else{
						if(!$misceObjs->get_spInfo($login_user[0]->member_id)){
							$failed_mess = "Sorry, this software version has expired.";
							$new_session->message(successANDfailed_messages("", sys_mess_preset(array(0, 2))));
							redirect_to($_SERVER['PHP_SELF']."?sm=true");
						}else{
							if($new_user->isActivated($login_user[0]->member_id)){
								$new_session->user_login($login_user[0]);
								
								if($login_user[0]->member_id == 1){
									$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 3)), ""));
									$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 4)), ""));
								}else{
									$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 5), array($login_user[0]->username)), ""));
								}
								$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 6)), ""));
								
								// ***	KEEPING LOG	***	//
								$thisMem = $new_member->find_by_id($login_user[0]->member_id, "id");
								$content = $thisMem->full_name_1()." logged-in on ";
								$history = $misceObjs->save_userHistory($content, $thisMem->id);
								
								$new_session->message($misceObjs->combine_all_messages);
								all_fs_backup(0);
								all_fs_backup(1);
								
								$applications[0][3][0] = $misceObjs->nowDt_InUnixTS(time());
								$applications[0] = $misceObjs->openJSON_file($applications[0], $factory_sys_file, false, false);
								
								v_processor(2);
								$new_session->unset_All_data();
							
								redirect_to("index.php?sm=true");
							}else{
								$misceObjs->combine_messages(successANDfailed_messages("", sys_mess_preset(array(0, 7))));
								$misceObjs->combine_messages(successANDfailed_messages("", sys_mess_preset(array(0, 8))));
								$new_session->message($misceObjs->combine_all_messages);
								redirect_to($_SERVER['PHP_SELF']."?sm=true");
							}
						}
					}
				}else{
					$failed_mess = "The details you provided isn't recognized as an existing user. Try again.";
					$new_session->message(successANDfailed_messages("", sys_mess_preset(array(0, 9))));
					redirect_to($_SERVER['PHP_SELF']."?sm=true");
				}
			}
			if($action_type == 2){
				$new_user->member_id = $on_id;
				$new_user->username = $uname;
				$new_user->password = $pass;
				
				// If the details received can log-in to an existing user.
				// (both uname & pass)
				if($login_user[1] == 1){
					$new_session->message(successANDfailed_messages("", sys_mess_preset(array(0, 0))));
					redirect_to($_SERVER['PHP_SELF']."?request-add&return-page={$return_page}&on_id={$on_id}{$su_on}&sm=true");
				}else{
					if(isset($applications[1]['su'])){
						$new_user->su = 1;
						$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 10)), ""));
					}
					
					// Does this id or user exist already?
					if(isset($user_exists->id)){
						$failed_mess = "This user seems to already exist. A user can only exist once.";
						$new_session->message(successANDfailed_messages("", sys_mess_preset(array(0, 11))));
						redirect_to($_SERVER['PHP_SELF']."?request-add&return-page={$return_page}&on_id={$on_id}&sm=true");
					}else{
						if($new_user->create(false)){
							// Modes - add. update & remove
							user_backup($mem_rec->id, $uname, $pass, "add");
							
							// ***	KEEPING LOG	***	//
							$User = $new_member->find_by_id($new_session->user_id, "id");
							$newMem = $new_member->find_by_id($new_user->member_id, "id");
							$content = $User->full_name_1()." added ";
							$content .= $newMem->full_name_1()." as a new user on ";
							$history = $misceObjs->save_userHistory($content, $User->id);
							
							$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 12)), ""));
							$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 13), array($mem_rec->full_name_1())), ""));
							$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 14), array($uname)), ""));
							
							$new_session->message($misceObjs->combine_all_messages);
							redirect_to($_SERVER['PHP_SELF']."?follow-return={$return_page}&on_id={$on_id}");
						}
					}
				}
			}
			if($action_type == 3){
				// Although, the id cannot change, the provided username can conflict
				// with another user's username, so first check
				if($login_user[1] == 1){
					$new_session->message(successANDfailed_messages("", sys_mess_preset(array(0, 0))));
					redirect_to($_SERVER['PHP_SELF']."?request-change&return-page={$return_page}&on_id={$on_id}{$su_on}&sm=true");
				}else{
					if(!empty($uname)){
						$user_exists->username = $uname;
					}
					if(!empty($pass)){
						$user_exists->password = $pass;
					}
					
					$su;
					if(isset($applications[1]['su'])){
						$su = 1;
					}else{
						$su = 0;
					}
					
					$feature_stat = "";
					if($user_exists->su == 1 && $su == 0){
						$feature_stat = "turned OFF";
					}elseif($user_exists->su == 0 && $su == 1){
						$feature_stat = "turned ON";
					}else{
						$feature_stat = "not changed";
					}
					$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 15), array($feature_stat)), ""));
					
					$user_exists->su = $su;
					$user_exists->update("id", false);
					if($user_exists::$mysql_call){
						// Modes - add. update & remove
						user_backup($user_exists->id, $user_exists->username, $pass, "update");
						
						// ***	KEEPING LOG	***	//
						$User = $new_member->find_by_id($new_session->user_id, "id");
						$newMem = $new_member->find_by_id($user_exists->member_id, "id");
						$content = $User->full_name_1()." made changes to ";
						$content .= $newMem->full_name_1()."'s User account & super-user status: {$feature_stat}, on ";
						$history = $misceObjs->save_userHistory($content, $User->id);
						
						$misceObjs->combine_messages(successANDfailed_messages(sys_mess_preset(array(0, 12)), ""));
						$new_session->message($misceObjs->combine_all_messages);
						redirect_to($_SERVER['PHP_SELF']."?follow-return={$return_page}&on_id={$on_id}");
					}else{
						$new_session->message(successANDfailed_messages("", sys_mess_preset(array(0, 16))));
						redirect_to($_SERVER['PHP_SELF']."?request-change&return-page={$return_page}&on_id={$on_id}&sm=true");
					}
				}
			}
			
			if($action_type == 0){
				if($applications[1]['follow-return'] == "display_member"){
					$new_session->access_displayMemberManager();
					$new_session->return_page(array("all_members.php", ""));
				}
				//$new_session->unset_returnPage();
				redirect_to($applications[1]['follow-return'].".php?on_id={$on_id}&sm=true");
			}
			
			$this_data = array($su_on, $return_page, $user_exists, array($on_id, $mem_rec, $action_type));
		}
		
		if($mode == 1){
			$this_data = "";
			if(isset($applications[0]['request-change'])){
				$this_data .= "<h3>Change this user's log-in info:</h3><p><a class='play-loader-shorter' href='user_manager.php'>&laquo; Go back</a></p>";
			}
			if(isset($applications[0]['request-add'])){
				$this_data .= "<h3>Signup a new User:</h3><p>Make this member <strong>".$applications[1][3][1]->full_name_1()."</strong> a user.</p><p><a class='play-loader-shorter' href='".$_SERVER['PHP_SELF']."?follow-return={$applications[1][1]}&on_id={$applications[1][3][0]}'>&laquo; Go back</a></p>";
			}
			
			$this_data .= "<p>Or <a class='play-loader-shorter' href='index.php'>cancel &amp; do this later.</a></p>
            <p><strong>Note:</strong> Make sure to type a password that's easy to remember, &amp; not share with anyone you can't trust.</p>";
		}
		
		if($mode == 2){
			$this_data = "<h3>User Login:</h3>";
			$this_data .= "<p>Enter your <strong>username &amp; password</strong>.</p>";
			$this_data .= "<p>If you have forgotten your password, another user with appropriate access details can log in.</p><div style='background-color: #cce6ff; width: 450px; margin: 0 0 20px 0; padding: 10px; border: 1px solid #3399ff;'>Out of subscription?<br />Contact your Technical Adviser.<br />Alternately, you can also contact +233 (55) 8244 996, Email: kwadjodanq@gmail.com.<br />";
			$this_data .= general_display_info(1, array(2, 1), array($applications[0][5][5]));
			$this_data .= "Product/Client ID:<br />";
			$this_data .= general_display_info(1, array(5, 0), array($applications[0][5][5]));
			$this_data .= "<br /><br />";
			$this_data .= general_display_info(1, array(0, 0), array());
			$this_data .= "</div>";
		}
		
		return $this_data;
	}
?>