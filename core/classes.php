<?php
	
	/*	*** THESE ONLY CONTAINS MANY DIRRERENT KINDS OF OBJECTS ***	*/
	// ***************************************************** //
	class miscellaneousObjs{
		
		public static $errors = array();
		public static $success = array();
		
		public $combine_all_messages = array();
		
		public $base_expDate;
		public $renewed_expDate;
		public $warn_expDate;
		public $end_expDate;
		
		public $valIn_arr;
		
		public $get_dir_1;
		public $get_dir_2;
		
		public static $all_dirs = array(); // For Copy Remove Entire Dir
		
		//public $arr = array();
		
		public $member_id = 0; // This applies to system image
		public $file_name;
		public $large_image_name;
		public $small_image_name;
		public $img_available;
		
		
		
		
		
		public function images_name($composeSys_name, $remove_oldFile, $file){
			global $img_parent;
			
			$img_dirs = $img_parent->request_imgFile_dir();
			$pics = $file[0];
			
			$filename = $pics[0];
			//print_r($pics);
			$original = $img_dirs[0].DS.$img_dirs[1].DS.$file[1][4][$pics[0]];
			$cropped_large = $img_dirs[0].DS.$img_dirs[2].DS.$file[1][4][$pics[3]];
			$cropped_small = $img_dirs[0].DS.$img_dirs[2].DS.$file[1][4][$pics[4]];
			if($remove_oldFile){
				if(file_exists($original)){
					chmod($original, 0700);
					unlink($original);
				}
				if(!empty($file[1][4][$pics[3]]) && file_exists($cropped_large)){
					chmod($cropped_large, 0700);
					unlink($cropped_large);
				}
				if(!empty($file[1][4][$pics[4]]) && file_exists($cropped_small)){
					chmod($cropped_small, 0700);
					unlink($cropped_small);
				}
			}
			$this->file_name = $file[1][4][$pics[0]];
			$this->img_available = $file[1][4][5];
			if($composeSys_name){
				$this->large_image_name = "system_large";
				$this->small_image_name = "system_small";
			}else{
				$this->large_image_name = $file[1][4][$pics[3]];
				$this->small_image_name = $file[1][4][$pics[4]];
			}
		}
		
		// Contents read from files comes with \n & others, remove all
		public function filterFile_contents($content){
			return trim(preg_replace('/\s\s+/', '', $content));
		}
		
		public function val_exist($val, $arr){
			if(count($arr) >= 1){
				foreach($arr as $k => $v){
					if($v == $val){
						$this->valIn_arr = $k;
						return true;
					}
				}
				return false;
			}else{
				return false;
			}
		}
		
		public function val_exist_2($n, $val, $arr){
			if($n < count($arr)){
				if($val == $arr[$n]){
					return array(1, $n);
				}else{
					return $this->val_exist_2($n+=1, $val, $arr);
				}
			}else{
				return array(0, 0);
			}
		}
		
		public function prependVal_toArr($val, $arr){
			$compose = array();
			$compose[] = $val;
			for($i=0; $i<count($arr); $i++){
				$compose[] = $arr[$i];
			}
			
			return $compose;
		}
		
		# $new_arr must be like this: array("name" => "value")
		public function splice_assoc_array_insert($old_arr, $new_arr, $offset){
			return array_slice($old_arr, 0, $offset, true) + $new_arr + array_slice($old_arr, $offset, NULL, true);
		}
		
		# $new_arr must be like this: array("name" => "value")
		public function splice_assoc_array($old_arr, $offset, $length=0, $new_arr, $state=true){
			$keys = array_keys($old_arr);
			$values = array_values($old_arr);
			
			if($state){
				array_splice($keys, $offset, $length, array_keys($new_arr));
				array_splice($values, $offset, $length, array_values($new_arr));
			}else{
				array_splice($keys, $offset, $length);
				array_splice($values, $offset, $length);
			}
			
			return array_combine($keys, $values);
		}
		
		# Return the index of an element that falls in-between an array()
		public function inbetween_index($n, $val, $arr=array()){
			if(!is_array($arr) || count($arr) == 0){
				return 0;
			}else{
				if($arr[$n] > $val){
					return $n;
				}else{
					$n += 1;
					//return $this->inbetween_index($n+=1, $val, $reg_ids);
					return ($n == count($arr)) ? $n : $this->inbetween_index($n, $val, $arr);
				}
			}
		}
		
		# INCOMPLETE, DO NOT USE UNTIL COMPLETED
		#$n: array(count, remove_index, array(count_up_to_number_to_remove, number_to_remove))
		#$arr_in: Incoming Array
		#$arr_out: Resulted Array
		#$mode: true'add element', false'remove element'
		public function spliceVal_inArr($n, $arr_in, $arr_out, $mode=false){
			if($mode){
				
			}else{
				if($n[0] < count($arr_in) && $n[2][1] <= count($arr_in)){
					if($n[0] == $n[1]){
						if($n[2][1] == 0){
							$n[2][1] = 1;
						}
						if($n[2][0] == 0){
							$n[2][0] = 1;
						}
						if($n[2][0]+1 <= $n[2][1]){
							$n[2][0] += 1;
							$n[1] += 1;
						}
					}else{
						$arr_out[$n[0]] = $arr_in[$n[0]];
					}
					$n[0] += 1;
					return $this->spliceVal_inArr($n, $arr_in, $arr_out, $mode);
				}else{
					return $arr_out;
				}
			}
		}
		
		public function save_userHistory($content, $id){
			$dir = array("v", "engine");
			$u_h_dir = array($dir, "user_history.json"); // User History
			
			$content .= $this->dateTo_string(date("Y-m-d"))[1]." at ".date("h:ia");
			$history = $this->openJSON_file("", $u_h_dir, true);
			$new_rec = "_".count($history);
			$$new_rec = array($content, $id);
			array_unshift($history, $$new_rec);
			for($i=0; $i<count($history); $i++){
				$history[$i][2] = $i;
			}
			$history = $this->openJSON_file($history, $u_h_dir, false, false);
			
			return $history;
		}
		
		// This will return only elements found after comparison
		// How to call it:
		// $merged = array_merge('array 1', 'array 2');
		// compare_contents(array(1'compare this index with 0', 0'compared with 1'), $merged, array()'output', false'matched/unmatched')
		public function compare_contents($n, $merged, $matched_elem, $matched=true){
			if($n[0] < count($merged)){
				if($matched){
					if($merged[$n[1]] == $merged[$n[0]]){
						$matched_elem[] = $merged[$n[0]];
					}
				}else{
					if($merged[$n[1]] != $merged[$n[0]]){
						$matched_elem[] = $merged[$n[0]];
					}
				}
				$n[1] += 1;
				if($n[1] == $n[0]){
					$n[1] = 0;
					$n[0] += 1;
				}
				return $this->compare_contents($n, $merged, $matched_elem);
			}else{
				return $matched_elem;
			}
		}
	
		# Takes array set in horizontal form eg.
		# arr_1(2, 5, 1)
		# arr_2(0, 4, 4)
		# arr_3(3, 1, 5)
		# And returns vertical form eg.
		# arr_1(2, 0, 3)
		# arr_1(5, 4, 1)
		# arr_1(1, 4, 5)
		public function getColumns_fromRows($n, $arr_set, $columns_data){
			if($n < count($arr_set[0])){
				$column_data = array();
				for($i=0; $i<count($arr_set); $i++){
					$column_data[] = $arr_set[$i][$n];
				}
				$columns_data[] = $column_data;
				//print_r($arr_set[0]);
				
				$n += 1;
				return $this->getColumns_fromRows($n, $arr_set, $columns_data);
			}else{
				return $columns_data;
			}
		}
		
		# Take a string 'splitted into an array', replace them with numeric 'their indexes'
		# Used on Client/Product ID
		public function compose_id($n, $c_n, $composer){
			$replacement = array("-", "a", "b", "c", "d", "e", "f", "g", "h", "i", "j", "k", "l", "m", "n", "o", "p", "q", "r", "s", "t", "u", "v", "w", "x", "y", "z");
			if($n < count($c_n)){
			//if($n < 5){
				for($i=0; $i<count($replacement); $i++){
					if($c_n[$n] === $replacement[$i]){
						$composer[] = $i;
					}
				}
				return $this->compose_id($n+=1, $c_n, $composer);
			}else{
				return $composer;
			}
		}
		
		public function enc_dec_id($client_data, $controls, $mode=true){
			$return_data;
			if($mode){
				$client_name_encoded = "";
				for($i=0; $i<count($client_data[0]); $i++){
					$client_name_encoded .= $client_data[0][$i];
				}
				$client_name_encoded .= 0;
				$client_name_encoded .= $client_data[1][1];
				$client_name_encoded .= $controls[0];
				$client_name_encoded .= $controls[1];
				$client_name_encoded .= $controls[2];
				$client_name_encoded .= $controls[3];
				$client_name_encoded .= $client_data[1][0];
				$client_name_encoded .= "-";
				$client_name_encoded .= count(str_split($client_data[2][0]));
				$client_name_encoded .= "-";
				$client_name_encoded .= $client_data[2][1];
				
				$return_data = $client_name_encoded;
			}else{
				$client_name_decoded = "";
				for($i=0; $i<count($client_data[0]); $i++){
					$client_name_decoded .= $client_data[0][$i];
				}
				$client_name_decoded .= "-";
				$client_name_decoded .= $client_data[1][1];
				$client_name_decoded .= $controls[0];
				$client_name_decoded .= $controls[1];
				$client_name_decoded .= $controls[2];
				$client_name_decoded .= $controls[3];
				$client_name_decoded .= $client_data[1][0];
				$client_name_encoded .= "-";
				$client_name_encoded .= count(str_split($client_data[2][0]));
				$client_name_decoded .= "-";
				$client_name_decoded .= $client_data[2][1];
				
				$return_data = $client_name_decoded;
			}
			
			return $return_data;
		}
		
		// Param 1: Iteration
		// Param 2: In-coming Data
		// Param 3: Out-going Data
		// Param 4: true/false, encode/decode
		public function d_p($n, $p, $composer, $mode=false){
			if($mode){
				$replacement = array("-", "a", "b", "c", "d", "e", "f", "g", "h", "i", "j", "k", "l", "m", "n", "o", "p", "q", "r", "s", "t", "u", "v", "w", "x", "y", "z");
					
				if($n < count($p)){
					if(is_numeric($p[$n])){
						$composer[] = $replacement[$p[$n]];
					}else{
						$composer[] = $p[$n];
					}
					return $this->d_p($n+=1, $p, $composer, true);
				}else{
					$stringify = "";
					for($i=0; $i<count($composer); $i++){
						$stringify .= $composer[$i];
					}
					return $stringify;
				}
			}else{
				$replacement = array(array("-", "a", "b", "c", "d", "e", "f", "g", "h", "i"), array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9"));
				
				if($n < count($p)){
					$get_equiv = $this->val_exist_2(0, $p[$n], $replacement[0]);
					if($get_equiv[0] == 1){
						$composer[] = $replacement[1][$get_equiv[1]];
					}else{
						$composer[] = $p[$n];
					}
					return $this->d_p($n+=1, $p, $composer);
				}else{
					$stringify = "";
					for($i=0; $i<count($composer); $i++){
						$stringify .= $composer[$i];
					}
					return $stringify;
				}
			}
		}
		
		# Clears all special characters except ,.
		# Returns an array()
		public function enc_dec($data, $composer=array(), $n=0){
			$replacement = array(array("-", "a", "b", "c", "d", "e", "f", "g", "h", "i", "j", "k", "l", "m", "n", "o", "p", "q", "r", "s", "t", "u", "v", "w", "x", "y", "z"), array("0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26"));
			
			if(!is_array($data)){
				return "Data passed isn't a proper array";
			}else{
				if($n < count($data)){
					if(is_numeric($data[$n])){ // If digit
						$composer[] = $replacement[0][$data[$n]];
					}else{ // Either alpha or char
						$any_char = preg_match('/[!@#$%^&*()+=_\[\]\';\/{}|":<>?`\\\\]/', $data[$n]);
						$curr_char = preg_match('/[,.]/', $data[$n]);
						if($any_char){ // Character
							//$composer[] = $data[$n];
						}elseif($data[$n] == "-"){
							$composer[] = $replacement[1][0];
						}elseif(preg_match('/\s/', $data[$n])){ // White space
							$composer[] = "~";
						}elseif($data[$n] == "~"){ // White space
							$composer[] = " ";
						}elseif($curr_char){ // Special characters for currencies ,.
							$composer[] = $data[$n];
						}else{
							for($i=0; $i<count($replacement[0]); $i++){
								if($replacement[0][$i] == $data[$n]){
									$composer[] = $replacement[1][$i];
								}
							}
						}
					}
					
					return $this->enc_dec($data, $composer, $n+=1);
				}else{
					return $composer;
				}
			}
		}
		
		# File Name
		public function get_enc_fn($dir, $filename){
			$filename = $this->enc_dec_str($filename, array("", "_"));
			$arr = array($dir, $filename.".json");
			
			return $arr;
		}
		# Data in the file
		#$brkpnt(from, to): breakpoint
		//public function enc_dec_str($data, $brkpnt, $mode=true){
		public function enc_dec_str($data, $mode=true){
			// enc_dec_data() declared in misc_obj_funcs.php
			$brkpnt = ($mode) ? array("", "_") : array("_", ""); // Encode / Decode
			if($mode){ // Join encoded as string; Encoded
				return implode($brkpnt[1], enc_dec_data($data));
			}else{ // Unjoin encoded as string; Decoded
				return implode($brkpnt[1], enc_dec_data($data, $brkpnt[0]));
			}
		}
		
		public function compose_name($id, $time, $type){
			$this_name = $id;
			$this_name .= str_replace("-", "", $time);
			$this_name .= $type;
			
			return $this_name;
		}
		
		public function action_state($mode, $type=0){
			$dir = array("v", "engine");
			$sys_file = $this->openLog_file("r", $dir, "action_state.json");
			$sys_file = json_decode($sys_file[0], true);
			$sys_file[$type] = ($mode) ? 1 : 0;
			$sys_file = json_encode($sys_file);
			$this->log_file("w", $sys_file, $dir, "action_state.json");
		}
		
		//	$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$	//
		//	$$$$$$$$$$$$ ITERATE AN ARRAY AND CHANGE DATA ON LEVELS	$$$$$$$$$$$$	//
		# Param 1: $sel_data is data 'must be an array'
		# Param 2: $keys is keys 'array of indexes to iterate data'
		# Param 3: $action is action to perform 'must be 0/1/2'. 0 return empty arrays as array(). 1 return empty arrays as array(""). 2 return empty strings "".
		public function changeVals_inTree($arr_data, $i_tree, $action=-1, $n=0){
			if($n < count($i_tree)){
				$sel_level = $this->get_lvl_data($arr_data, $i_tree[$n]);
				$data_type = $this->type_of_arrVal($sel_level[1]);
				// Data is an array
				if($data_type[0] == 0){ // No child; empty data or a String
					$do_action = 0;
					if($action == 2 && $data_type[1] == 2){
						$new_val = "David";
						$do_action = 1;
					}
					
					// Turn array("") to array(). $data_type[1] == 1 means array("")
					if($action == 0 && $data_type[1] == 1){
						$new_val = array();
						$do_action = 1;
					}
					
					// Turn array() to array(""). $data_type[1] == 0 means array()
					if($action == 1 && $data_type[1] == 0){
						$new_val = array("");
						$do_action = 1;
					}
					
					if($do_action == 1){
						$arr_data = $this->assign_newVal_toTree($arr_data, $i_tree[$n], $new_val);
					}
				}
				
				$n += 1;
				return $this->changeVals_inTree($arr_data, $i_tree, $action, $n);
			}else{
				return $arr_data;
			}
		}
		
		public function assign_newVal_toTree($arr_data, $i_tree, $new_val){
			if(count($i_tree) > 0){
				$last_i = count($i_tree)-1;
				$last_val = $i_tree[$last_i];
				
				array_splice($i_tree, $last_i, 1);
				$sel_level = $this->get_lvl_data($arr_data, $i_tree);
				
				$sel_level[1][$last_val] = $new_val;
				$new_val = $sel_level[1];
				
				return $this->assign_newVal_toTree($arr_data, $i_tree, $new_val);
			}else{
				return $new_val;
			}
		}
		//	$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$	//
		//	$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$	//
		
		//	&&&&&&&&&&&&&&&&&&&&&	TOUCH LAST VALS IN ARRAY	&&&&&&&&&&&&&&&&&&&&&	//
		// Returns index tree set of array
		public function iterate_array($arr_data, $i_tree=array(array(), array(0))){
			$data_type = $this->type_of_arrVal($arr_data);
			if(!is_array($arr_data) || $data_type[0] == 0){
				print_r("This function expects an array.");
				
				exit;
			}
			
			if(count($i_tree[1]) > 0){
				$sel_level = $this->get_lvl_data($arr_data, $i_tree[1]);
				$data_type = $this->type_of_arrVal($sel_level[1]);
				
				if($data_type[0] == 1){ // Is an array with many children
					$i_tree[1][] = 0;
				}else{ // Is a String ""/"Some string", array(), array("")
					$i_tree[0][] = $i_tree[1];
					$i_tree[1] = $this->stepback($arr_data, $i_tree[1]);
				}
				
				return $this->iterate_array($arr_data, $i_tree);
			}else{
				return $i_tree[0];
			}
		}
		
		public function get_lvl_data($arr_data, $i_tree, $n=0){
			if($n < count($i_tree)){
				$curr_i = $i_tree[$n];
				
				if(count($arr_data) > $curr_i){
					return $this->get_lvl_data($arr_data[$curr_i], $i_tree, $n+=1);
				}else{
					return array(0, $arr_data);
				}
			}else{
				return array(1, $arr_data);
			}
		}
		
		public function stepback($arr_data, $i_tree){
			$last_val = count($i_tree)-1;
			$i_tree[$last_val] += 1;
			$sel_level = $this->get_lvl_data($arr_data, $i_tree);
			if($sel_level[0] == 0){
				array_splice($i_tree, $last_val, 1);
				
				if(count($i_tree) > 0){
					return $this->stepback($arr_data, $i_tree);
				}else{
					return $i_tree;
				}
			}else{
				return $i_tree;
			}
		}
		// Type of value array()/array("")/"string"
		// Returns array(0/1, 0/1/2)
		public function type_of_arrVal($data){
			# $return_data[0]: 0/1 last descendant / more descendants
			# $return_data[1]:
			# 0 = $data is an array & completely empty
			# 1 = $data is an array & contains an empty string ""
			# 2 = $data is not an array but a STRING
			$return_data = array(0, 0);
			if(is_array($data)){ // Data is an array
				$condition_1 = (count($data) == 0) ? true : false;
				$condition_2 = (count($data) == 1 && $data[0] == "") ? true : false;
				
				if($condition_1 || $condition_2){ // No child; Empty Arrays
					$type = 0; // Completely empty array()
					if($condition_2){
						$type = 1; // Contains an empty string array("")
					}
					$return_data[1] = $type;
				}else{ // Children; $data contains more descendants
					$return_data[0] = 1;
				}
			}else{ // Data is a string
				$return_data[1] = 2;
			}
			
			return $return_data;
		}
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
		
		
		
		
		
		// Open a JSON file OR Save
		public function openJSON_file($get_content, $arr, $mode, $in_plugins=true){
			if($mode){
				$get_content = $this->openLog_file("r", $arr[0], $arr[1]);
				$file_content = json_decode($get_content[0], true);
			}else{
				//$this->action_state(true, 1);
				
				$file_content = json_encode($get_content);
				if($this->log_file("w", $file_content, $arr[0], $arr[1])){
					//$this->action_state(false, 1);
				}
				$file_content = $this->openJSON_file("", $arr, true);
			}
			
			return $file_content;
		}
		// Get OR Save an index of an already opened JSON file
		# Mode: 0 remove, 1 assign, 2 fetch, 3 does data exist? 'true/false', 4 change index name
		public function getJSON_assocContent($data_set, $value, $arr, $type=true){
			$this_name = $this->compose_name($arr[0], $arr[1], $arr[2]);
			$year = date("Y", strtotime($arr[1]));
			$month = date("m", strtotime($arr[1]));
			//echo $this_name;
			//echo "<br />";
			
			$data;
			if($type){
				if($value[0] == 0){
					unset($data_set[0][$this_name]);
					// After all associative elements are removed, an empty
					// array is remained, clear that empty array.
					if(count($data_set[0]) == 0){
						array_splice($data_set, 0, 1);
					}
					$data = $data_set;
				}
				if($value[0] == 1){
					$data_set[0][$this_name] = $value[1];
					$data = $data_set;
				}
				if($value[0] == 2){
					$data = $data_set[0][$this_name];
				}
				
				if($value[0] == 3){
					$data = false;
					if(count($data_set) > 0){
						if(count($data_set[0]) > 0){
							if(array_key_exists($this_name, $data_set[0])){
								$data = true;
							}
						}
					}
				}
				
				// Renaming. $value[1] = new name
				if($value[0] == 4){
					if(count($data_set) > 0){
						if(count($data_set[0]) > 0){
							if(array_key_exists($this_name, $data_set[0])){
								$existing_val = $data_set[0][$this_name];
								$data_set = $this->getJSON_assocContent($data_set, array(0, ""), $arr);
								$data_set = $this->getJSON_assocContent($data_set, array(1, $existing_val), $value[1]);
								$data = $data_set;
							}
						}
					}
				}
				
				// Sometimes returns null
				if(!isset($data)){
					if($value[0] == 3){
						$data = false;
					}else{
						$data = array();
					}
				}
			}else{
				$data_set[0] = (isset($data_set[0])) ? $data_set[0] : array();
				$assoc_record = $this->assocRec_exists($data_set[0], $arr);
				// $assoc_record[1] is boolean
				$data_set[0] = $assoc_record[0];
				
				if($value[0] == 0){
					$array_keys = array_keys($data_set[0][$year][$month]);
					//unset($data_set[0][$year][$month][$this_name]);
					if($this->val_exist($this_name, $array_keys)){
						$data_set[0][$year][$month] = $this->splice_assoc_array($data_set[0][$year][$month], $this->valIn_arr, 1, array(), false);
					}
					// After all associative elements are removed, an empty
					// array is remained, clear that empty array.
					//if(count($data_set) == 0){
						//array_splice($data_set, 0, 1);
					//}
					$data = $data_set;
				}
				if($value[0] == 1){
					$data_set[0][$year][$month][$this_name] = $value[1];
					$data = $data_set;
				}
				if($value[0] == 2){
					$data = $data_set[0][$year][$month][$this_name];
				}
				
				$level_arr = $data_set[0][$year][$month];
				if($value[0] == 3){
					$data = $assoc_record[1];
				}
				
				// Renaming. $value[1] = new name
				if($value[0] == 4){
					if(count($data_set) > 0){
						if(count($data_set[0]) > 0){
							if(array_key_exists($this_name, $level_arr)){
								// Hold the existing records content
								$existing_val = $level_arr[$this_name];
								// Remove the existing record
								$data_set = $this->getJSON_assocContent($data_set, array(0, ""), $arr, false);
								// Pass the existing content to the new record
								$data_set = $this->getJSON_assocContent($data_set, array(1, $existing_val), $value[1], false);
								$data = $data_set;
							}
						}
					}
				}
				
				// Sometimes returns null
				if(!isset($data)){
					if($value[0] != 3){
						$data = array();
					}
				}
			}
			
			return $data;
		}
		
		public function assocRec_exists($data_set, $arr){
			$this_name = $this->compose_name($arr[0], $arr[1], $arr[2]);
			$year = date("Y", strtotime($arr[1]));
			$month = date("m", strtotime($arr[1]));
			
			$rec_exist = true;
			if(!isset($data_set)){
				$data_set[] = array();
				$rec_exist = false;
			}
			if(!isset($data_set[$year])){
				$all_keys = array_keys($data_set);
				$offset = $this->inbetween_index(0, $year, $all_keys);
				$data_set = $this->splice_assoc_array_insert($data_set, array($year => array()), $offset);
				$rec_exist = false;
			}
			if(!isset($data_set[$year][$month])){
				$all_keys = array_keys($data_set[$year]);
				$offset = $this->inbetween_index(0, $month, $all_keys);
				$data_set[$year] = $this->splice_assoc_array_insert($data_set[$year], array($month => array()), $offset);
				$rec_exist = false;
			}
			if(!isset($data_set[$year][$month][$this_name])){
				$data_set[$year][$month][$this_name] = array();
				$rec_exist = false;
			}
			return array($data_set, $rec_exist);
		}
		
		public function file_type($i, $ext, $cust=true){
			$types = array("json", "xml", "inc");
			$type;
			if($cust){
				$type = ".".$ext;
			}else{
				$type = ".".$types[$i];
			}
			return $type;
		}
		
		public function basic_info($index, $arr){ // Found in Plugins folder
			$dir = $this->plugins_path()."basic_info";
			$json_data = $this->openLog_file("r", $dir, "sri.json", false);
			$json_data = json_decode($json_data[0], true);
			
			$json_data[$index][0] = $arr[0];
			$json_data[$index][1] = $arr[1];
			
			$json_data = json_encode($json_data);
			$this->log_file("w", $json_data, $dir, "sri.json", false);
		}
		
		public function filter_type($type_name){
			return ($type_name == "members") ? "The Entire Congregation" : $type_name;
		}
		
		public function group_table_names($id, $name){
			$name = $id."_".strtolower($this->space_to_underscore($name));
			
			// If it's none of the specified charaters, replace with nothing
			$name = preg_replace('/[^A-Za-z0-9_\-]/', '', $name);
			
			$name = $this->justOne_char($name);
			
			return $name;
		}
		
		public function justOne_char($str){
			// If there are more than one hyphens, replace with just one
			$str =  preg_replace('/-+/', '-', $str);
			// If there are more than one underscores, replace with just one
			$str =  preg_replace('/_+/', '_', $str);
			
			return $str;
		}
		
		public function take_off_spaces($str){
			return str_replace(" ", "", $str);
		}
		
		public function space_to_underscore($str){
			return str_replace(" ", "_", $str);
		}
		
		public function get_spInfo($mem){
			$dir = array("v", "engine");
			//$file = $this->openLog_file("r", $dir, "sp.txt", true);
			$factory_file = array($dir, "system.json");
			$factory = $this->openJSON_file("", $factory_file, true);
			
			$this->base_expDate = $this->filterFile_contents($factory[5][0]);
			$this->renewed_expDate = $this->filterFile_contents($factory[5][1]);
			$this->warn_expDate = $this->filterFile_contents($factory[5][2]);
			$this->end_expDate = $this->filterFile_contents($factory[5][3]);
			
			if(count($factory[5]) > 0){
				if($this->nowDt_InUnixTS(time()) >= $this->nowDt_InUnixTS($this->end_expDate) && $mem != 1){
					return false;
				}else{
					return true;
				}
			}else{
				return false;
			}
		}
		
		// Is the current system time up-to date
		public static function checkSys_date($unix_now, $unix_sys_date){
			$now = date("Y-m-d", $unix_now);
			$sys_date = date("Y-m-d", $unix_sys_date);
			
			if($now < $sys_date){
				return false;
			}else{
				return true;
			}
		}
		
		// Params take Unix-TimeStamp
		public function date_difference($first, $second){
			$diff = abs(date($first) - date($second));
			
			$years = floor($diff / (365*60*60*24));
			$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
			$days = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24) / (60*60*24));
			$hours = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24 - $days * 60*60*24) / (60*60));
			$minutes = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24 - $days * 60*60*24 - $hours * 60*60) / 60);
			$seconds = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24 - $days * 60*60*24 - $hours * 60*60 - $minutes*60));
			
			$date_diff = array($years, $months, $days, $hours, $minutes, $seconds);
			
			return $date_diff;
		}
		
		// Takes actual date eg. 2011-04-22
		public function count_down_in_month($date){
			$dob_str = $this->dateTo_string($date);
			
            $d_m_1 = date("m", strtotime($date));
            $d_m_2 = date("m", time());
            $d_d_1 = date("d", strtotime($date))+1;
            $d_d_2 = date("d", time())+1;
		
			$prev = array();
			//$curr = array();
			$next = array();
			$bd_month = 0;
			$pointer = 0;
			
			$blanc_date = false;
			if(date("Y", strtotime($date)) == "0000" || date("Y", strtotime($date)) < 0){
				$blanc_date = true;
			}
			if(!$blanc_date){
				if($d_m_1 == $d_m_2){
					$bd_month = 1;
					
					$yesterday = $d_d_1+1;
					$tomorrow = $d_d_2+1;
					$d_coming = $d_d_1-$d_d_2;
					$d_passed = $d_d_2-$d_d_1;
					$bd_state = $this->negative_positive($d_coming);
					
					if($bd_state == -1){
						$pointer = 1;
						if($yesterday == $d_d_2){
							$prev[0] = 1; // Just a day before was birthday
							$prev[1] = 0;
						}else{
							$d_passed = $d_passed-1;
							$prev[0] = 0;
							$prev[1] = $d_passed; // Days ago was birthday
						}
					}
					if($bd_state == 0){
						$pointer = 2; // Today is the birthday
					}
					if($bd_state == 1){
						$pointer = 3;
						if($tomorrow == $d_d_1){
							$next[0] = 1; // Just a day to birthday
							$next[1] = 0; // Count-Down is over
						}else{
							$d_coming = $d_coming-1;
							$next[0] = 0;
							$next[1] = $d_coming; // Count-Down to birthday
						}
					}
				}
			}
			
			return array(array($bd_month, $pointer), $prev, 0, $next, $dob_str[1]);
		}
		
		// Check whether a number is Nagative or Positive
		public function negative_positive($number){
			// Every number in the negative is represented by -1
			return ($number > 0) ? 1 : (($number < 0) ? -1 : 0);
		}
		
		public function combine_messages($message){
			if(!empty($message)){
				$this->combine_all_messages[] = $message;
			}
		}
		
		public function dateTo_string($date_string){
			$new_yr_1 = date("Y", $this->nowDt_InUnixTS(time()));
			$new_yr_2 = date("Y", strtotime($date_string));
			$month_1 = date("m", strtotime($date_string));
			$day_1 = date("d", strtotime($date_string));
			
			$day_2 = $this->date_supScript($day_1);
			
			$m_and_d_1 = $new_yr_1."-".$month_1."-".$day_1;
			$m_and_d_2 = $new_yr_2."-".$month_1."-".$day_1;
			$str_d_1 = date("l F d, Y", strtotime($m_and_d_2));
			$str_d_2 = date("l F d, Y", strtotime($m_and_d_1));
			
			$new_str_date_1 = substr($str_d_1, 0, (strlen($str_d_1)-8));
			$new_str_date_1 .= $day_2;
			$new_str_date_1 .= substr($str_d_1, (strlen($str_d_1)-6));
			$new_str_date_2 = substr($str_d_2, 0, (strlen($str_d_2)-8));
			$new_str_date_2 .= $day_2;
			$new_str_date_2 .= substr($str_d_2, (strlen($str_d_2)-6));
			
			// l 'day name', F 'month name', d 'date' & Y 'year'
			$this_string = array();
			//$this_string[] = date("l F d, Y", strtotime($date_string));
			$this_string[] = $new_str_date_1;
			$this_string[] = $new_str_date_2;
			
			return $this_string;
		}
		
		public function date_supScript($day){
			$rw_num = $day*1;
			$supScript = $rw_num."<sup>th</sup>";
			if($rw_num == 1 || $rw_num == 21 || $rw_num == 31){
				$supScript = $rw_num."<sup>st</sup>";
			}
			if($rw_num == 2 || $rw_num == 22){
				$supScript = $rw_num."<sup>nd</sup>";
			}
			if($rw_num == 3 || $rw_num == 23){
				$supScript = $rw_num."<sup>rd</sup>";
			}
			
			return $supScript;
		}
		
		public function ageFrom_dob($dob){
			// 31556926 is the number of seconds in a year
			$age = floor(($this->nowDt_InUnixTS(time())-strtotime($dob)) / 31556926);
			return $age;
		}
		
		public function nowDt_InUnixTS($date){
			return date($date);
		}
		
		// When PHP Time does not correspond with System time
		// This will get adjusted time
		public function nowDt_InUnixTS_2($date){
			$directory = array("v", "engine");
			$adj_t = $this->openLog_file("r", $directory, "accu_t.txt");
			$adj_t_op = $this->openLog_file("r", $directory, "accu_t_op.txt");
				
			list($hr, $min, $s) = explode(':', date('h:i:s', $date));
			list($yr, $mnth, $d) = explode('-', date('Y-m-d', $date));
			
			$dt_arr = array($hr, $min, $s, $mnth, $d, $yr);
			for($i=0; $i<count($adj_t); $i++){
				$dt_arr[$i] = $this->sum_values($dt_arr[$i], $adj_t[$i], $adj_t_op[$i]);
			}
			$today = mktime($dt_arr[0], $dt_arr[1], $dt_arr[2], $dt_arr[3], $dt_arr[4], $dt_arr[5]);
			
			return date($today);
		}
		
		// Add/Minus days of date
		public function date_add_minus_days($num, $operand){
			if($num > date("t")){
				$num = 1;
			}
			
			$a_day = ceil(60*60*24) * $num;
			$yr_date = date("Y");
			$mnth_date = date("m");
			$day_date = date("d");
			
			$check_state = $this->sum_values($day_date, $num, $operand);
			//if($day_date+$num <= date("t")){
			if($check_state > date("t")){
				$mnth_date = date("m")+1;
				if($mnth_date < 10){
					$mnth_date = "0".$mnth_date;
				}else{
					if($mnth_date == "13"){
						$mnth_date = "01";
						$yr_date = $yr_date + 1;
					}
				}
				$next_mnth = $yr_date."-".$mnth_date."-".date("d");
				
				$day_date = $day_date + $num;
				//$day_date = $day_date - 31;
				$day_date = $day_date - date("t", strtotime($next_mnth));
				if($day_date < 10){
					$day_date = "0".$day_date;
				}
				
				$new_date = $yr_date."-".$mnth_date."-".$day_date;
				$new_date = date("Y-m-d", strtotime($new_date));
			//}elseif($day_date-$num >= 1){
			}elseif($check_state < 1){
				$mnth_date = date("m")-1;
				if($mnth_date >= 1 && $mnth_date < 10){
					$mnth_date = "0".$mnth_date;
				}else{
					if($mnth_date == "0"){
						$mnth_date = "12";
						$yr_date = $yr_date - 1;
					}
				}
				$prev_mnth = $yr_date."-".$mnth_date."-".date("d");
				
				$day_date = abs($day_date - $num); // Return a possitive num
				//$day_date = 31 - $day_date;
				$day_date = date("t", strtotime($prev_mnth)) - $day_date;
				if($day_date < 10){
					$day_date = "0".$day_date;
				}
				
				$new_date = $yr_date."-".$mnth_date."-".$day_date;
				$new_date = date("Y-m-d", strtotime($new_date));
			}else{
				$new_date = $this->sum_values($this->nowDt_InUnixTS(time()), $a_day, $operand);
				$new_date = date("Y-m-d", $new_date);
			}
			
			return $new_date;
		}
		
		public function sum_values($val_1, $val_2, $operator){
			// If none of the operands were found, replace with +
			$operator = preg_replace('/[^\+\-\*\/]/', '+', $operator);
			
			$res;
			if($operator == "+"){
				$res = $val_1 + $val_2;
			}
			if($operator == "-"){
				$res = $val_1 - $val_2;
			}
			if($operator == "*"){
				$res = $val_1 * $val_2;
			}
			if($operator == "/"){
				$res = $val_1 / $val_2;
			}
			return $res;
		}
		
		
		
		
		//public function basic_url($dir="", $custom_path=false){
		public function basic_url($dir="", $custom_path=false, $root_f){
			if($custom_path){
				// When a custom URL was specified
				//return "http://".$dir;
				return "localhost/".$dir;
			}else{
				$this_dir = $this->dir_go_back("home");
				if(!empty($dir)){
					// Open a spcific file
					//return "localhost/".$root_f."/home/".$dir;
					return $root_f.DS.$this_dir.DS.$dir;
				}else{
					// Open the default file index.php
					//return "localhost/".$root_f."/home/index.php";
					return $root_f.DS.$this_dir.DS."index.php";
				}
			}
		}
		
		public function dir_go_back($base_dir, $this_val="", $n=array(1, 1)){
			//echo dirname(__FILE__);
			//echo dirname(__DIR__, 3);
			//echo dirname($this_val);
			//echo basename($this_val); // Get last name
			//echo realpath("index.php");
			
			if($n[1] == 1){
				$this_val = "";
				for($i=0; $i<$n[0]; $i++){
					$this_val .= "..".DS;
				}
				
				if(is_dir(dirname($this_val))){
					$found = false;
					$dir_array = scandir(dirname($this_val));
					foreach($dir_array as $file){
						if($file == $base_dir){
							//echo "<strong>".$this_val.$file."</strong>";
							//echo "<br />";
							$found = true;
						}else{
							//echo $file;
							//echo "<br />";
						}
					}
					
					if($found){
						$n[1] = 0;
					}
					
					$n[0] += 1;
					return $this->dir_go_back($base_dir, $this_val, $n);
				}
			}else{
				return $this_val.$base_dir;
			}
		}
		
		public function do_copy_f($from, $to){
			if(file_exists($from)){
				chmod($from, 0700);
				if(file_exists($to)){
					chmod($to, 0700);
				}
				if(copy($from, $to)){
					chmod($from, 0400);
					chmod($to, 0400);
				}
			}
		}
		
		/* public function gen_srcAttr($dir_num=0, $src="", $traverse=""){ */
		public function gen_srcAttr($dir_num=0, $src=""){
			/*$this_val;
			for($i=0; $i<=$dir_num; $i++){
				if($i == 0){
					// $sub = "";
					$this_val = $src;
				}else{
					$sub = "..".DS;
					$this_val = $sub.$src;
				}
			}
			return $this_val;*/
			$this_val = "";
			if($dir_num == 0){
				$this_val = $src;
			}else{
				for($i=0; $i<$dir_num; $i++){
					$this_val .= "..".DS;
				}
				$this_val .= $src;
			}
			return $this_val;
		}
			
		public function d_f_perms($base_dir, $mode){
			$new_mode = ($mode == 1) ? 0400 : 0700;
			$dir = scandir($base_dir);
			foreach($dir as $key => $file){
				if('.' === $file || '..' === $file)
					continue;
				
				if(is_dir($base_dir.DS.$file)){ // It's a directory
					$exceptions = array(array(), array("_profileImages", "_systemImages"));
					for($i=0; $i<count($exceptions[1]); $i++){
						if($base_dir.DS.$file == $exceptions[1][$i]){
							$exceptions[0][] = 1;
						}
					}
					
					if($this->val_exist_2(0, 1, $exceptions[0])[0] == 0){
						$this->d_f_perms($base_dir.DS.$file, $mode);
					}
				}else{ // A file
					// Action on file
					chmod($base_dir.DS.$file, $new_mode);
					if($key == count($dir)-1){ // The last item
						// Action on parent folder
						chmod($base_dir, $new_mode);
					}
				}
			}
		}
		
		//public function log_file($mode, $content, $directory, $file_name, $plugins=false, $dir_type=true){
		public function log_file($mode, $content, $directory, $file_name, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			if($dir_type){
				$logfile = $this->get_dir($directory);
				$logfile .= DS.$file_name;
				//$save_plugin = $this->get_dir_2.DS.$file_name;
			}else{
				$logfile = $directory.DS.$file_name;
			}
			if(file_exists($logfile) || is_dir($logfile)){
				chmod($logfile, 0700);
			}
			
			$success;
			if($handle = fopen($logfile, $mode)){ // Mode of action
				$each_line = "";
				if(is_array($content)){
					foreach($content as $key => $cont){
						$each_line .= $cont."\n";
					}
				}else{
					$each_line .= $content."\n";
				}
				
				$success = (fwrite($handle, $each_line)) ? true : false;
				
				fclose($handle);
				//if($this->fileExists($file_name, $directory, $dir_type)){
				if(file_exists($logfile) || is_dir($logfile)){
					chmod($logfile, 0400);
				}
			}else{
				$success = false;
			}
			return $success;
		}
		public function openLog_file($mode, $directory, $filename, $dir_type=true){
			// $dir_type, if true means an array of dir path, false already composed dir
			
			//$logfile = $this->get_dir($directory).DS.$filename;
			$logfile = ($dir_type) ? $this->get_dir($directory) : $directory;
			$logfile .= DS.$filename;
			
			if(file_exists($logfile) && is_readable($logfile) && $handle = fopen($logfile, $mode)){ // read
				// While we're not equal to the end of the file
				$content = array();
				while(!feof($handle)){
					// Get every information line by line
					$entry = fgets($handle);
					
					// Is there a new line empty with nothing?
					// Then clear it
					if(trim($entry) != ""){
						//$content[] = $entry;
						$content[] = $this->filterFile_contents($entry);
					}
				}
				fclose($handle);
			}else{
				$content[] = "Cannot read from or find {$logfile}.";
			}
			return $content;
		}
		public function rawLog_file($mode, $content, $directory, $file_name){
			
			$logfile = $this->get_dir($directory).DS.$file_name;
			if(file_exists($logfile) || is_dir($logfile)){
				chmod($logfile, 0700);
			}
			
			//$new = file_exists($logfile) ? false : true;
			
			$success;
			if($handle = fopen($logfile, $mode)){ // Mode of action
				$each_line = $content;
				$success = (fwrite($handle, $each_line)) ? true : false;
				fclose($handle);
				//if($new){
				if($this->fileExists($file_name, $directory)){
					if(file_exists($logfile) || is_dir($logfile)){
						chmod($logfile, 0400);
					}
				}
			}else{
				$success = false;
			}
			return $success;
			//return $outcome;
		}
		public function raw_textLog($mode, $directory, $filename){
			
			$logfile = $this->get_dir($directory).DS.$filename;
			
			if(file_exists($logfile) && is_readable($logfile) && $handle = fopen($logfile, $mode)){ // read
				// While we're not equal to the end of the file
				$count=0;
				//$content = array();
				$content = "";
				while(!feof($handle)){
					$count++;
					// Get every information line by line
					$entry = fgets($handle);
					
					$content .= $entry;
				}
				fclose($handle);
			}else{
				//$content[] = "Cannot read from or find {$logfile}.";
				$content .= "Cannot read from or find {$logfile}.";
			}
			return $content;
		}
		
		//public function open_dir($dir, $def_dir=false, $add_files=false){
		public function open_dir($dir, $def_dir=false, $add_files=false, $in_ex=true){
			$array = array();
			
			//$this_dir = ($def_dir) ? $this->get_dir($dir) : $this->root_path();
			$this_dir = ($def_dir) ? ($in_ex) ? $this->get_dir_1 : $this->get_dir_2 : $this->root_path();
			if(!$add_files){
				// Returns Folder Directories
				if($dir_handle = opendir($this_dir)){
					while($filename = readdir($dir_handle)){
						//echo "filename: {$filename}<br />";
						if(strlen($filename) > 0){
							if(stripos($filename, '.') == 0){
								$array[] = $filename;
							}
						}
					}
					closedir($dir_handle);
				}
			}else{
				// Return All Files In A Directory
				//$dir_array = scandir($this->get_dir($directory));
				$dir_array = scandir($this_dir);
				foreach($dir_array as $file){
					if(strlen($file) > 0){
						// Find a .'dot' in each $file
						// when found show it.
						if(stripos($file, '.') > 0){
							//echo "filename: {$file}<br />";
							//$array[] = $directory.DS.$file;
							$array[] = $file;
						}
					}
				}
			}
			return $array;
		}
		
		public function composePath_dirContents($mode, $dir){
			$array = array(array(), array(), array());
			
			$this->request_dir($dir);
			$array[0] = $this->get_dir_1;
			$dir_array = scandir($this->get_dir_1);
			if($mode == 0){
				$array[0] = $this->get_dir_2;
				$dir_array = scandir($this->get_dir_2);
			}
				
			foreach($dir_array as $file){
				if(strlen($file) > 0){
					// Find a .'dot' in each found name
					// when found show it.
					if(stripos($file, '.') > 0){
						$dot_pos = stripos($file, '.');
						$ext = substr($file, $dot_pos, strlen($file)-1);
						if($ext == ".json"){
							$array[1][] = $file;
							$array[2][] = $this->get_dir_2.DS.$file;
						}
					}
				}
			}
			
			return $array;
		}
		
		//public function rename_file($old_name, $new_name, $directory){
		public function rename_file($old_name, $new_name, $directory, $type=true){
			$old_file = $this->get_dir($directory).DS.$old_name;
			$new_file = $this->get_dir($directory).DS.$new_name;
			
			$pluginfile_old = $this->get_dir_2.DS.$old_name;
			$pluginfile_new = $this->get_dir_2.DS.$new_name;
			
			/* if(!$type){
				$dir_1 = $this->root_path();
				$dir_2 = $this->plugins_path().$directory;
			} */
			
			$file_1 = file_exists($old_file) ? true : false;	
			if($file_1){
				chmod($old_file, 0700);
				chmod($new_file, 0700);
				rename($old_file, $new_file);
			}
			$file_2 = file_exists($pluginfile_old) ? true : false;	
			if($file_2){
				chmod($pluginfile_old, 0700);
				chmod($pluginfile_new, 0700);
				rename($pluginfile_old, $pluginfile_new);
			}
		}
		
		//public function remove_file($file_name, $directory){
		public function remove_file($file_name, $directory, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			//$pluginfile = $this->get_dir_2.DS.$file_name;
			if($dir_type){
				$logfile = $this->get_dir($directory);
			}else{
				$logfile = $directory;
			}
			$logfile .= DS.$file_name;
			
			$file = file_exists($logfile) ? true : false;	
			//$plugin = file_exists($pluginfile) ? true : false;	
			if($file){
				chmod($logfile, 0700);
				unlink($logfile);
				//return true;
			}
			/*if($plugin){
				unlink($pluginfile);
			}*/
		}
		
		// %%%%%%%%%%%	TO REMOVE OR COPY AN ENTIRE DIRECTORY	%%%%%%%%%%% //
		//	$this->rem_copy_dir(1, array("From Folder", "To Folder")); // Copy Contents
		//	$this->rem_copy_dir(2, array("To Folder", "")); // Empty
		public function rem_copy_dir($mode, $dirs){
			//global $all_dirs;
			
			$this->rem_copy_dir_ingine($mode, $dirs);
			if($mode == 2){
				$this::$all_dirs = array_reverse($this::$all_dirs);
				for($i=0; $i<count($this::$all_dirs); $i++){
					chmod($this::$all_dirs[$i], 0700);
					@rmdir($this::$all_dirs[$i]);
				}
			}
		}
		public function rem_copy_dir_ingine($mode, $dir){
			//global $all_dirs;
			
			foreach(scandir($dir[0]) as $key => $file){
				if('.' === $file || '..' === $file)
					continue;
				
				if(is_dir($dir[0].DS.$file)){
					$res = $this->val_exist_2(0, $dir[0].DS.$file, $this::$all_dirs);
					if($res[0] == 0){
						$this::$all_dirs[] = $dir[0].DS.$file;
					}
					if($mode == 1){
						if(!is_dir($dir[1].DS.$file)){
							mkdir($dir[1].DS.$file, 0700, true);
						}
					}
					$this->rem_copy_dir($mode, array($dir[0].DS.$file, $dir[1].DS.$file));
				}else{
					if($mode == 1){
						if(!file_exists($dir[1].DS.$file)){
							//copy($dir[0].DS.$file, $dir[1].DS.$file);
							$this->do_copy_f($dir[0].DS.$file, $dir[1].DS.$file);
						}
					}
					//echo $dir[0].DS.$file."<br />";
					if($mode == 2){
						chmod($dir[0].DS.$file, 0700);
						unlink($dir[0].DS.$file);
					}
				}
			}
		}
		//	%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%	//
		
		public function fileExists($file_name, $directory, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			$logfile = ($dir_type) ? $this->get_dir($directory) : $directory;
			$logfile .= DS.$file_name;
			
			return file_exists($logfile) ? true : false;
		}
		
		public function dirExists($directory, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			$logfile = ($dir_type) ? $this->get_dir($directory) : $directory;
			
			return is_dir($logfile) ? true : false;
		}
		
		public function request_dir($directory){
			$this->get_dir($directory);
		}
		
		private function get_dir($directory){
			//$dir_1 = $this->root_path().$this->get_subDirs($directory);
			//$dir_2 = $this->plugins_path().$this->get_subDirs($directory);
			$sub_d = (is_array($directory) && count($directory) >= 1 || !empty($directory)) ? $this->get_subDirs($directory) : "";
			
			$dir_1 = $this->root_path();
			$dir_1 .= $sub_d;
			$dir_2 = $this->plugins_path();
			$dir_2 .= $sub_d;
			
			$this->get_dir_1 = $dir_1;
			$this->get_dir_2 = $dir_2;
			
			return $dir_1;
		}
		
		public function root_path(){
			return ROOT_PATH.DS.'logs'.DS;
		}
		
		public function plugins_path(){
			return PLUGINS_FOLDER.DS;
		}
		
		//private function get_subDirs($directory){
		public function get_subDirs($directory){
			// $directory can be an array from parent to grand-children
			// beginning from children folders inside logs folder
			
			$get_folders = "";
			if(is_array($directory)){
				$folder_num = count($directory);
				for($i=0; $i<$folder_num; $i++){
					if($i != $folder_num-1){
						$get_folders .= $directory[$i].DS;
					}else{
						$get_folders .= $directory[$i];
					}
				}
			}else{
				$get_folders = $directory;
			}
			return $get_folders;
		}
	}
	// $pageTitle	= new miscellaneousObjs();
	$misceObjs	= new miscellaneousObjs();
	//$url		= $misceObjs->basic_url();
	// ***************************************************** //
?>