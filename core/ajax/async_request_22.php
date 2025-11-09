<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$action = @$_REQUEST['action'];
	$mode = @$_REQUEST['mode'];
	
	//$action = array("", 0);
	//$action = array("", array(0, 0));
	//$action = array("My new change", array(1, 0));
	//$action = array(array(array(array(0, 1, 0), array(array(array(0, 0), array(array(1, 2, 5, 10), array(30, 12, 7, 2)), array()), array())), array(array(array(1, 0), 0), array(array("", array(array("", array("")))), array("", array(array("", array(array(array(0, 13.4), "0"), array(array(13.4, 46), "0"), array(array(59.4, 17), "0"))), array("", array("")), array("", array(array(array(0, 7), "0"))))), array("", array(array("", array(array(array(0, 46), "0"))))))), array(array(array("", "", "", "", 0, ""), array(1, 1, 1)), "2023-03-25", "")), 0); // Get all
	//$action = array(array(array(array(array(array("0","1","0"),"0"),array(array(array("0","0"),array(array("1","2","5","10","20","50","100","200"),array("0","0","0","2","0","2","0","0")),array("")),array(""))),array(array(array("1","0"),"0"),array("")),array(array(array("0","all","11","","0",""),array("0","2","2")),"2023-04-25","")),array(array("2","16",array(array("","0"),array("","0"))),array("0","2","2"))),"2"); // Change
	//$action = array(array(array(array(array(array("1","0","1"),"0"),array(array(array("49","340"),array(array("1","2","5","10","20","50","100","200"),array("0","0","0","0","0","0","0","0")),array("13","92.4","42")),array(""))),array(array(array("1","0"),"0"),array("")),array(array(array("3","Friends TV Show","14","Chandler Bing","0",""),array("1","3","0")),"2023-04-25","")),array(array("3","0",array(array("","-1"),array("","-1"))),array("1","3","0"))),"1"); // New
	//$action = array(array("rosina","2",array("2","27","2023-04-19")),"2");
	//$action = array(array("3","17","23"),"1");
	//$mode = "3";
	
	$data = array();
	
	if(isset($mode)){
		if($mode == "1"){
			processor_1($action);
			$state = "1";
		}
		if($mode == "2"){
			processor_2($action);
			$state = "2";
		}
		if($mode == "3"){
			processor_3($action);
			$state = "3";
		}
	}
	
	function processor_1($action){
		global $misceObjs;
		global $data;
		
		$arr = $misceObjs->get_enc_fn("attendance", "finance");
		$fnc = $misceObjs->openJSON_file("", $arr, true);
		
		# $fnc[0][0] // All types
		# $fnc[0][0][$sel_type] // Selected type
		# $fnc[0][0][$sel_type][0] // Type data
		# $fnc[0][0][$sel_type][0][0] // Type name
		# $fnc[0][0][$sel_type][1] // User
		# $fnc[0][0][$sel_type][2] // Type number
		
		// New
		if($action[1][1] == 1){
			$fnc[0][1][0] += 1;
			$nxt_num = $fnc[0][1][0];
			$type_name = $misceObjs->enc_dec_str($action[0]); // Encoded
			$date_created = $misceObjs->enc_dec_str(date("Y-m-d")); // Encoded
			$user_id = 1; // Encoded
			$status = 1; // Encoded
			$fnc[0][0][] = array(array($type_name, $date_created), array($status, $user_id, $nxt_num));
			$fnc[0][1][1][] = $nxt_num;
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
		}
		
		// Fetch
		// Create a function to do mass decoding
		//$raw = $misceObjs->enc_dec_str($raw, array("_", ""), false); // Decoded
		//$raw = mass_convert_call($fnc[0][0][1][0], false); // Decoded
		$fnc = fetch_data($fnc);
		
		// Change
		if($action[1][1] == 2){
			$account_data = get_sel_accountData($action[1][0], $fnc[0][0]); // Get selected Account from Accounts
			$account_name = $account_data[0][$account_data[1]][0][0];
			$account_name = enc_account_name($account_name); // Encode Assoc Name
			$account_name_2 = enc_account_name($action[0]); // Encode Assoc Name
			//$account_name = enc_account_name($account_name, false); // Decode
			
			$new_account_name = $misceObjs->group_table_names($action[1][0], $account_name);
			$new_account_name_2 = $misceObjs->group_table_names($action[1][0], $account_name_2);
			
			// If incoming Account already exist in Entries
			for($i=0; $i<count($fnc[2][0][1]); $i++){
				if($action[1][0] == $fnc[2][0][1][$i][1]){ // Account id
					for($j=0; $j<count($fnc[2][0][1][$i][0]); $j++){
						$entry_date = $fnc[2][0][1][$i][0][$j][0];
						
						$entry_arr_1 = array($action[1][0], $entry_date, $new_account_name);
						$entry_arr_2 = array($action[1][0], $entry_date, $new_account_name_2);
						
						$this_entry_1 = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr_1, false);
						$this_entry_2 = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr_2, false);
						for($k=0; $k<count($this_entry_1); $k++){
							$this_entry_2[] = $this_entry_1[$k];
						}
						$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $this_entry_2), $entry_arr_2, false);
						$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(0, ""), $entry_arr_1, false);
					}
				}
			}
			
			$fnc[0][0][$account_data[1]][0][0] = $action[0]; // Account name
			
			$fnc = save_data($fnc);
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
			$fnc = fetch_data($fnc);
		}
		
		// Turn On/Off
		if($action[1][1] == 3){
			$account_data = get_sel_accountData($action[1][0], $fnc[0][0]); // Get selected Account from Accounts
			$fnc[0][0][$account_data[1]][1][0] = ($fnc[0][0][$account_data[1]][1][0] == 1) ? 0 : 1;
			//$misceObjs->openJSON_file($action, array("attendance", "save_fin_data.json"), false);
			
			$fnc = save_data($fnc);
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
			$fnc = fetch_data($fnc);
			//print_r($fnc[0][0]);
		}
		
		// Close/Remove
		if($action[1][1] == 4){
			$account_data = get_sel_accountData($action[1][0], $fnc[0][0]); // Get selected Account from Accounts
			array_splice($fnc[0][0], $account_data[1], 1);
			for($i=0; $i<count($fnc[0][1][1]); $i++){
				if($action[1][0] == $fnc[0][1][1][$i]){
					array_splice($fnc[0][1][1], $i, 1);
				}
			}
			$account_name = $account_data[0][$account_data[1]][0][0];
			$account_name = enc_account_name($account_name); // Encode Assoc Name
			//$account_name = enc_account_name($account_name, false); // Decode
			
			$new_account_name = $misceObjs->group_table_names($action[1][0], $account_name);
			
			// If incoming Account already exist in Entries
			for($i=0; $i<count($fnc[2][0][1]); $i++){
				if($action[1][0] == $fnc[2][0][1][$i][1]){ // Account id
					for($j=0; $j<count($fnc[2][0][1][$i][0]); $j++){
						$entry_date = $fnc[2][0][1][$i][0][$j][0];
						
						$entry_arr_1 = array($action[1][0], $entry_date, $new_account_name);
						
						$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(0, ""), $entry_arr_1, false);
					}
					array_splice($fnc[2][0][1], $i, 1);
				}
			}
			
			$fnc = save_data($fnc); // Get data ready to be saved
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
			$fnc = fetch_data($fnc);
		}
		//print_r($fnc[0][0]);
		
		$data = $fnc[0];
	}
	
	function processor_2($action){
		global $database;
		global $new_session;
		global $new_group_labels;
		global $new_group_names;
		global $misceObjs;
		global $data;
		
		$arr = $misceObjs->get_enc_fn("attendance", "finance");
		$fnc = $misceObjs->openJSON_file("", $arr, true);
		
		$sel_data = array("", "", 0, 0);
		$new_auth_u = $fnc[2][1];
		$user_id = $new_session->user_id;
		$this_d = array();
		
		// $request_approval: 0/1/2 'Don't request / Request / Request complete'
		$request_approval = 0;

		// New Entry
		if($action[1] == 1){
			// Fetch Entries
			$fnc = fetch_data($fnc); // Get from Accounts. Needed for account name
			
			$index_tree_set = $misceObjs->iterate_array($action[0][0]);
			$new_data = $misceObjs->changeVals_inTree($action[0][0], $index_tree_set, 0);
			
			//$misceObjs->openJSON_file($action, array("attendance", "save_fin_data.json"), false);
			//$account = $action[0][1][0]; // Account id
			$account = $action[0][1][0][0]; // Account id
			$entry_date = date("Y-m-d", strtotime($new_data[2][1]));
			
			$fnc[2][0][0] += 1;
			$nxt_num = $fnc[2][0][0];
			$entry_data = array($entry_date, $nxt_num);
			$assigned = 0;
			// If incoming Account already exist in Entries
			for($i=0; $i<count($fnc[2][0][1]); $i++){
				if($account == $fnc[2][0][1][$i][1]){ // Simply append to Account
					$fnc[2][0][1][$i][0][] = $entry_data;
					$assigned = 1;
				}
			}
			if($assigned == 0){ // Create a new Entry for this Account
				$fnc[2][0][1][] = array(array($entry_data), $account);
			}
			
			//print_r($fnc[2][0][1]);
			
			$sel_data[0] = $account;
			$sel_data[1] = $nxt_num;
			$sel_data[2] = date("Y", strtotime($new_data[2][1]));
			$sel_data[3] = date("m", strtotime($new_data[2][1]));
			
			if(count($new_auth_u) > 1){
				// $request_approval: 0/1/2 'Don't request / Request / Request complete'
				$request_approval = 1;
				$status = 0;
			}else{
				$status = 1;
				
				// Perform Action here...
			}
			
			$incoming_denom_arr = $new_data[0][1][0][1];
			$new_denomination = array();
			if(count($incoming_denom_arr[0]) > 0){ // Save new Denomination
				for($i=0; $i<count($incoming_denom_arr[0]); $i++){ // Get just denom without operand
					$new_denomination[] = $incoming_denom_arr[0][$i];
				}
			}
			$fnc[0][2][0] = $new_denomination;
			
			$new_data = save_data($new_data, 1); // For Entries
			$action_state = array(1, array(array($status, array($user_id, array())), array($status, array($user_id, array()))));
			$new_entry = array($new_data, array($action_state, $nxt_num));
			
			
			$account_data = get_sel_accountData($account, $fnc[0][0]); // Get selected Account from Accounts
			$account_name = $account_data[0][$account_data[1]][0][0];
			$account_name = enc_account_name($account_name); // Encode Assoc Name
			//$account_name = enc_account_name($account_name, false); // Decode
			
			$new_account_name = $misceObjs->group_table_names($account, $account_name);
			$entry_arr = array($account, $entry_date, $new_account_name);
			
			$this_entry = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr, false);
			//print_r($this_entry);
			$this_entry[] = $new_entry;
			//echo "<br />";
			//print_r($this_entry);
			$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $this_entry), $entry_arr, false);
			$fnc = save_data($fnc); // For Accounts;
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
		}
		
		// Change Entry
		if($action[1] == 2){
			// Fetch Entries
			$fnc = fetch_data($fnc); // Get from Accounts. Needed for account name
			
			$index_tree_set = $misceObjs->iterate_array($action[0][0]);
			$new_data = $misceObjs->changeVals_inTree($action[0][0], $index_tree_set, 0);
			
			//$misceObjs->openJSON_file($action, array("attendance", "save_fin_data.json"), false);
			
			// In case a new Account definition was made
			// $action[0][1][1]: [0] Transaction type (Withdrawal/Deposit), [1] Acc. Id
			// In coming Date is likely to change or not. (In case of Acc. change: get current Acc. id's date as old & incoming Acc. id's date as new)
			$account = $action[0][1][0][0]; // Account id. Use this Acc. id for now
			//$account = $action[0][0][2][0][1][1]; // Account id
			
			//$entry_date = date("Y-m-d", strtotime($new_data[2][1]));
			$entry_date = "";
			// If incoming Account already exist in Entries
			for($i=0; $i<count($fnc[2][0][1]); $i++){
				if($account == $fnc[2][0][1][$i][1]){ // On Acc.
					// Use this date instead. Cannot deal with user changed date for now.
					for($j=0; $j<count($fnc[2][0][1][$i][0]); $j++){
						if($action[0][1][0][1] == $fnc[2][0][1][$i][0][$j][1]){ // On Entry
							$entry_date = date("Y-m-d", strtotime($fnc[2][0][1][$i][0][$j][0]));
						}
					}
				}
			}
			
			$incoming_denom_arr = $new_data[0][1][0][1];
			$new_denomination = array();
			if(count($incoming_denom_arr[0]) > 0){ // Save new Denomination
				for($i=0; $i<count($incoming_denom_arr[0]); $i++){ // Get just denom without operand
					$new_denomination[] = $incoming_denom_arr[0][$i];
				}
			}
			$fnc[0][2][0] = $new_denomination;
			
			$new_data = save_data($new_data, 1); // For Entries
			
			$sel_data[0] = $account;
			//$sel_data[1] = $action[0][1][1];
			$sel_data[1] = $action[0][1][0][1];
			$sel_data[2] = date("Y", strtotime($entry_date));
			$sel_data[3] = date("m", strtotime($entry_date));
			
			if(count($new_auth_u) > 1){
				// $request_approval: 0/1/2 'Don't request / Request / Request complete'
				$request_approval = 1;
				$status = 0;
			}else{
				$status = 1;
				
				// Perform Action here...
			}
			
			$account_data = get_sel_accountData($account, $fnc[0][0]); // Get selected Account from Accounts
			$account_name = $account_data[0][$account_data[1]][0][0];
			$account_name = enc_account_name($account_name); // Encode Assoc Name
			
			$new_account_name = $misceObjs->group_table_names($account, $account_name);
			$entry_arr = array($account, $entry_date, $new_account_name);
			
			$this_entry = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr, false);
			for($i=0; $i<count($this_entry); $i++){
				if($this_entry[$i][1][1] == $sel_data[1]){ // On Entry ids
					$this_entry[$i][0][2][0][1] = $new_data[2][0][1]; // Page: curr state
					$this_entry[$i][0][2][0][1][0] = $new_data[2][0][1][0]; // Transaction type: withdrawal/deposit
					$this_entry[$i][0][2][2] = $new_data[2][2]; // Comment
					
					//	# ##
					$this_entry[$i][1][0][0] = 1; // Action Type
					
					$action_state = $this_entry[$i][1][0];
					$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
					$sel_action_type = $action_state[1][$action_type];
					
					$this_entry[$i][1][0][1][$action_type][0] = $status; // Status
					$user_id = $sel_action_type[1][0];
					$this_entry[$i][0] = $new_data;
					$this_entry[$i][1][0][1][$action_type][1][1] = array(); // Reset Approval list
					//	# ##
				}
			}
			$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $this_entry), $entry_arr, false);
			$fnc = save_data($fnc); // For Accounts;
					//print_r($this_entry);
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
		}
		
		// Get Sel Entry
		if($action[1] == 3){
			// Fetch Entries
			$fnc = fetch_data($fnc); // Get from Accounts. Needed for account name
			
			$account = $action[0][0]; // Account id
			$entry_date = date("Y-m-d", strtotime($action[0][2]));
			
			$sel_data[0] = $account;
			$sel_data[1] = $action[0][1];
			$sel_data[2] = date("Y", strtotime($entry_date));
			$sel_data[3] = date("m", strtotime($entry_date));
			
			// $request_approval: 0/1/2 'Don't request / Request / Request complete'
			$request_approval = 1;
			
			$account_data = get_sel_accountData($account, $fnc[0][0]); // Get selected Account from Accounts
			$account_name = $account_data[0][$account_data[1]][0][0];
			$account_name = enc_account_name($account_name); // Encode Assoc Name
			
			$new_account_name = $misceObjs->group_table_names($account, $account_name);
			$entry_arr = array($account, $entry_date, $new_account_name);
			
			$this_entry = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr, false);
			$new_auth_u = array(); // Reset first
			for($i=0; $i<count($this_entry); $i++){
				//if($this_entry[$i][1][2] == $action[0][1]){ // On Entry ids
				if($this_entry[$i][1][1] == $action[0][1]){ // On Entry ids
					$action_state = $this_entry[$i][1][0];
					$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
					$sel_action_type = $action_state[1][$action_type];
					
					//$user_id = $this_entry[$i][1][1][0];
					$user_id = $sel_action_type[1][0];
					for($j=0; $j<count($fnc[2][1]); $j++){
						//if($misceObjs->val_exist_2(0, $fnc[2][1][$j], $this_entry[$i][1][1][1][1])[0] == 0){
						if($misceObjs->val_exist_2(0, $fnc[2][1][$j], $sel_action_type[1][1])[0] == 0){
							$new_auth_u[] = $fnc[2][1][$j];
						}
					}
				}
			}
			//print_r($new_auth_u);
			//$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $this_entry), $entry_arr, false);
			$fnc = save_data($fnc); // For Accounts;
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
		}
		
		// Remove Sel Entry
		if($action[1] == 4){
			// Fetch Entries
			$fnc = fetch_data($fnc); // Get from Accounts. Needed for account name
			
			$account = $action[0][0]; // Account id
			$entry_date = date("Y-m-d", strtotime($action[0][2]));
			
			$sel_data[0] = $account;
			$sel_data[1] = $action[0][1];
			$sel_data[2] = date("Y", strtotime($entry_date));
			$sel_data[3] = date("m", strtotime($entry_date));
			
			//if($status == 0){
				$account_data = get_sel_accountData($account, $fnc[0][0]); // Get selected Account from Accounts
				$account_name = $account_data[0][$account_data[1]][0][0];
				$account_name = enc_account_name($account_name); // Encode Assoc Name
				
				$new_account_name = $misceObjs->group_table_names($account, $account_name);
				$entry_arr = array($account, $entry_date, $new_account_name);
				
				$this_entry = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr, false);
				$options = array(array($account, $sel_data[1]), array($user_id, $new_auth_u), $request_approval);
				$entry_data = perform_action_type($this_entry, $fnc, $options);
				$request_approval = $entry_data[2][2];
				$user_id = $entry_data[2][1][0];
				$fnc = $entry_data[1];
				
				//$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $this_entry), $entry_arr, false);
				$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $entry_data[0]), $entry_arr, false);
			//}
			$fnc = save_data($fnc); // For Accounts;
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
		}
		
		// Action Type Change
		if($action[1] == 5){
			// Fetch Entries
			$fnc = fetch_data($fnc); // Get from Accounts. Needed for account name
			
			$account = $action[0][0][0]; // Account id
			$entry_date = date("Y-m-d", strtotime($action[0][0][2]));
			
			$sel_data[0] = $account;
			$sel_data[1] = $action[0][0][1];
			$sel_data[2] = date("Y", strtotime($entry_date));
			$sel_data[3] = date("m", strtotime($entry_date));
			
			$options = array(array($account, $sel_data[1]), array($user_id, $new_auth_u), $request_approval);
			
			$account_data = get_sel_accountData($account, $fnc[0][0]); // Get selected Account from Accounts
			$account_name = $account_data[0][$account_data[1]][0][0];
			$account_name = enc_account_name($account_name); // Encode Assoc Name
			
			$new_account_name = $misceObjs->group_table_names($account, $account_name);
			$entry_arr = array($account, $entry_date, $new_account_name);
			
			$this_entry = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr, false);
			if($action[0][1] == 0){ // Save
				$entry_data = perform_action_type($this_entry, $fnc, $options, 1);
			}
			if($action[0][1] == 1){ // Remove
				$entry_data = perform_action_type($this_entry, $fnc, $options);
			}
			$request_approval = $entry_data[2][2];
			$user_id = $entry_data[2][1][0];
			$fnc = $entry_data[1];
			
			$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $entry_data[0]), $entry_arr, false);
			$fnc = save_data($fnc); // For Accounts;
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
		}
		
		// Fetch Entries
		$this_data = fetch_data($fnc, 1); // Get Entries data of Accounts above
		//print_r($this_data);
		
		// GROUP DATA
		$all_labels = $new_group_labels->find_all();
		$label_ids = array();
		//$label_data = array();
		$label_data = array(array(array(0, "The Entire Congregation"), array(array(0, "The Entire Congregation"))));
		while($rec = $database->get_objectResults($all_labels)){
			if($rec->status == 1){
				$label_ids[] = $rec->id;
				$label_data[] = array(array($rec->id, $rec->name), array());
			}
		}
		//print_r($grp);
		for($i=0; $i<count($label_ids); $i++){
			$all_names = $new_group_names->findMultiple_by_id($label_ids[$i], "label_id");
			while($rec = $database->get_objectResults($all_names)){
				if($rec->status == 1){
					$id_name = $misceObjs->group_table_names($rec->id, $rec->name);
					for($j=0; $j<count($label_data); $j++){
						if($label_data[$j][0][0] == $rec->label_id){
							$label_data[$j][1][] = array($rec->id, $rec->name);
						}
					}
				}
			}
		}
		
		$users = fetch_sys_users($user_id);
		$approval_data = array($users, $new_auth_u, array(array(0, 0, 0), $request_approval));
		
		
		$data = array($this_data, $approval_data, $sel_data, $label_data);
	}
	
	function processor_3($action){
		global $database;
		global $new_session;
		global $new_member;
		global $new_user;
		global $misceObjs;
		global $data;
		
		$arr = $misceObjs->get_enc_fn("attendance", "finance");
		$fnc = $misceObjs->openJSON_file("", $arr, true);
		
		//$misceObjs->openJSON_file($action, array("attendance", "save_fin_data.json"), false);
		# Index 0: 0 Login Not requested, 1 Login requested
		# Index 1: 0 Failed, 1 Success
		# Index 2: Member id
		$validate = array(0, 0, 0);
		$new_auth_u = array();
		$request_approval = 0;
		$user_id = $new_session->user_id;
		
		if($action[1] == 1){ // Add Auth. U
			$fnc[2][1] = $action[0];
			
			//$misceObjs->openJSON_file($action, array("attendance", "save_fin_data.json"), false);
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
			$new_auth_u = $fnc[2][1];
		}

		if($action[1] == 2){ // Log in Auth. U
			$validate[0] = 1; // Log State
			$validate[2] = $action[0][1]; // U id
			
			$enc_pass = sha1($action[0][0]);
			$this_U = $new_user->find_by_id($action[0][1], "member_id"); // Logged in U
			if($this_U->password == $enc_pass){
				if($new_user->isActivated($this_U->member_id)){
					$validate[1] = 1;
				}
			}
			
			$account = $action[0][2][0];
			$entry_id = $action[0][2][1];
			//$entry_date = date("Y-m-d", strtotime($action[0][2][2])); // Incoming date is likely to change sometimes
			$entry_date = "";
			// If incoming Account already exist in Entries
			for($i=0; $i<count($fnc[2][0][1]); $i++){
				if($account == $fnc[2][0][1][$i][1]){ // On Acc.
					// Use this date instead. Cannot deal with user changed date for now.
					for($j=0; $j<count($fnc[2][0][1][$i][0]); $j++){
						if($entry_id == $fnc[2][0][1][$i][0][$j][1]){ // On Entry
							$entry_date = date("Y-m-d", strtotime($fnc[2][0][1][$i][0][$j][0]));
						}
					}
				}
			}
			//print_r($entry_date);
			$save = 0;
			
			$fnc = fetch_data($fnc); // Get from Accounts. Needed for account name
			
			$account_data = get_sel_accountData($account, $fnc[0][0]); // Get selected Account from Accounts
			$account_name = $account_data[0][$account_data[1]][0][0];
			$account_name = enc_account_name($account_name); // Encode Assoc Name
			
			$new_account_name = $misceObjs->group_table_names($account, $account_name);
			$entry_arr = array($account, $entry_date, $new_account_name);
			
			$this_entry = $misceObjs->getJSON_assocContent($fnc[1], array(2, ""), $entry_arr, false);
			
			if($validate[1] == 1){ // Was successful
				for($i=0; $i<count($this_entry); $i++){
					if($this_entry[$i][1][1] == $entry_id){ // On Entry ids
						$action_state = $this_entry[$i][1][0];
						$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
						$sel_action_type = $action_state[1][$action_type];
						
						$this_entry[$i][1][0][1][$action_type][1][1][] = $this_U->member_id; // Take in U
						//$sel_action_type = $this_entry[$i][1][0][1][$action_type];
						
						for($j=0; $j<count($fnc[2][1]); $j++){
							//if($misceObjs->val_exist_2(0, $fnc[2][1][$j], $this_entry[$i][1][1][1][1])[0] == 0){
							if($misceObjs->val_exist_2(0, $fnc[2][1][$j], $this_entry[$i][1][0][1][$action_type][1][1])[0] == 0){
								$new_auth_u[] = $fnc[2][1][$j];
							}
						}
						$save = 1;
					}
				}
			}else{
				for($i=0; $i<count($this_entry); $i++){
					if($this_entry[$i][1][1] == $entry_id){ // On Entry ids
						$action_state = $this_entry[$i][1][0];
						$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
						$sel_action_type = $action_state[1][$action_type];
						
						for($j=0; $j<count($fnc[2][1]); $j++){
							if($misceObjs->val_exist_2(0, $fnc[2][1][$j], $sel_action_type[1][1])[0] == 0){
								$new_auth_u[] = $fnc[2][1][$j];
							}
						}
					}
				}
			}
			
			// If function returned 0, request start of Approval
			$approval_checker = verify_approval($this_entry, array($account, $entry_id, $entry_date), 1);
			// $approval_checker: 0/1 'Incomplete/Completed Approval'
			// $request_approval: 0/1/2 'Don't request / Request / Request complete'
			$request_approval = ($approval_checker[0] == 0) ? 1 : 2;
			$user_id = $approval_checker[1]; // Entry U
			
			$mem_rec = $new_member->find_by_id($this_U->member_id, "id");
			$message = "Congratulations ".$mem_rec->full_name_1().", your Approval to ";
			
			$orig_state = array(0, 0);
			// If this returns 2, means Approval's complete, initiate the action using action type.
			if($request_approval == 2){
				for($i=0; $i<count($this_entry); $i++){
					if($this_entry[$i][1][1] == $entry_id){ // On Entry ids
						$action_state = $this_entry[$i][1][0];
						$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
						$sel_action_type = $action_state[1][$action_type];
						
						$orig_state[0] = $action_type;
						if($sel_action_type[0] == 0){ // Status
							$orig_state[1] = $i;
							
							$save = 1;
						}
					}
				}
				
				if($orig_state[0] == 0){ // Remove
					array_splice($this_entry, $orig_state[1], 1);
					
					for($i=0; $i<count($fnc[2][0][1]); $i++){
						if($account == $fnc[2][0][1][$i][1]){ // On Acc. Id
							$this_i = 0;
							for($j=0; $j<count($fnc[2][0][1][$i][0]); $j++){
								if($fnc[2][0][1][$i][0][$j][1] == $entry_id){ // On Entry Id
									$this_i = $j;
								}
							}
							array_splice($fnc[2][0][1][$i][0], $this_i, 1);
						}
					}
					$request_approval = 0;
					$message .= "Remove";
				}else{ // Save
					$message .= "Save";
					$this_entry[$orig_state[1]][1][0][1][$action_type][0] = 1; // Change Status to Active
				}
				$dir = array("v", "engine");
				$factory_sms_file = array($dir, "sms.json");
				$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
				$entry_date_1 = $misceObjs->dateTo_string($entry_date)[0]; // Stringify date;
				$entry_date_2 = $misceObjs->dateTo_string(date("Y-m-d"))[1]; // Stringify date;
				$message .= " an Entry (of this date: ".$entry_date_1.") made to ";
				$message .= $account_data[0][$account_data[1]][0][0]." account was successful on this day ".$entry_date_2.".";
				$factory_sms[1][] = array(array("System", "Automated Response"), $message, array($mem_rec->id), "", 1, 0, 1);
				$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
			}
			
			if($save == 1){
				$fnc[1] = $misceObjs->getJSON_assocContent($fnc[1], array(1, $this_entry), $entry_arr, false);
			}
			
			// Here to close opener above
			$fnc = save_data($fnc); // For Accounts;
			$fnc = $misceObjs->openJSON_file($fnc, $arr, false);
		}
		
		$this_data = fetch_data($fnc, 1); // Get Entries data of Accounts above
		$users = fetch_sys_users($user_id);
			//print_r($users);
			//print_r($new_auth_u);
		
		$data = array($this_data, array($users, $new_auth_u, array($validate, $request_approval)));
	}
	
	function perform_action_type($this_entry, $data, $options, $type=0){
		if($type == 0){ // Remove an Entry
			$orig_state = array(0, 0);
			for($i=0; $i<count($this_entry); $i++){
				if($this_entry[$i][1][1] == $options[0][1]){ // On Entry ids
					$orig_state[1] = $i;
					
					$this_entry[$i][1][0][0] = 0;  // Action Type
					
					$action_state = $this_entry[$i][1][0];
					$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
					$sel_action_type = $action_state[1][$action_type];
					
					if($action_state[1][1][0] == 0){ // Was it Unapproved in Save mode?
						//if($options[1][0] != $this_entry[$i][1][1][0]){ // Logged in must not be same as Keeper/Author
							$orig_state[0] = 1; // Proceed Immediately
						//}
					}
					if(count($options[1][1]) > 1){ // Auth. Us
						// $options[2] 'Approval': 0/1/2 'Don't request / Request / Request complete'
						$options[2] = 1;
						$status = 0;
					}else{
						$status = 1;
						
						$orig_state[0] = 1; // Proceed Immediately
					}
					if($sel_action_type[1][0] == 0){
						$this_entry[$i][1][0][1][$action_type][1][0] = $options[1][0]; // Status
					}
					$this_entry[$i][1][0][1][$action_type][0] = $status; // Status
					$this_entry[$i][1][0][1][$action_type][1][0] = $options[1][0]; // U Id
					$this_entry[$i][1][0][1][$action_type][1][1] = array(); // Auth. Us
				}
			}
			
			if($orig_state[0] == 1){ // Here for Immediate Action
				$options[2] = 3;
				array_splice($this_entry, $orig_state[1], 1);
				
				for($i=0; $i<count($data[2][0][1]); $i++){
					if($options[0][0] == $data[2][0][1][$i][1]){ // On Acc. Id
						$this_i = 0;
						for($j=0; $j<count($data[2][0][1][$i][0]); $j++){
							if($data[2][0][1][$i][0][$j][1] == $options[0][1]){ // On Entry Id
								$this_i = $j;
							}
						}
						array_splice($data[2][0][1][$i][0], $this_i, 1);
					}
				}
			}
		}
		if($type == 1){ // Save an Entry
			for($i=0; $i<count($this_entry); $i++){
				if($this_entry[$i][1][1] == $options[0][1]){ // On Entry ids
					$this_entry[$i][1][0][0] = 1;  // Action Type
					$action_state = $this_entry[$i][1][0];
					$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
					$sel_action_type = $action_state[1][$action_type];
					
					if($sel_action_type[0] == 0){ // Was Unapproved before
						if(count($options[1][1]) > 1){
							// $options[2] 'Approval': 0/1/2 'Don't request / Request / Request complete'
							$options[2] = 1;
							$status = 0;
						}else{
							$status = 1;
						}
						if($sel_action_type[1][0] == 0){
							$this_entry[$i][1][0][1][$action_type][1][0] = $options[1][0]; // Status
						}
						$this_entry[$i][1][0][1][$action_type][0] = $status; // Status
						$this_entry[$i][1][0][1][$action_type][1][1] = array(); // Auth. Us
					}
				}
			}
		}
		
		return array($this_entry, $data, $options);
	}
	
	
	
	
	
	
	
	// $init: array(array(0'Acc. id', 0'Entry id', "date"), 0/1...'type')
	function verify_approval($this_entry, $init, $type=0){
		global $database;
		global $new_session;
		global $new_user;
		global $misceObjs;
		
		$approved = 0;
		$this_u = 0;
		$count_u = array();
		
		if($type == 0){
			// For Accounts
		}
		
		if($type == 1){
			for($i=0; $i<count($this_entry); $i++){
				if($this_entry[$i][1][1] == $init[1]){ // On Entry ids
					$action_state = $this_entry[$i][1][0];
					$action_type = $action_state[0]; // Action Type: 0/1 'Remove/Save'
					$sel_action_type = $action_state[1][$action_type];
					
					$this_U_1 = $new_user->find_by_id($sel_action_type[1][0], "member_id");
					
					if($sel_action_type[1][0] == 1){ // Entry Auth./Keeper
						$approved = 1;
					}else{
						for($j=0; $j<count($sel_action_type[1][1]); $j++){
							$this_U_2 = $new_user->find_by_id($sel_action_type[1][1][$j], "member_id");
							if($this_U_2->admin == 1){
								$count_u[] = 1; // Admin
							}else{
								$count_u[] = 0; // S-U
							}
							
							if($misceObjs->val_exist_2(0, 1, $count_u)[0] == 1){ // Left is definitely S-U & Right is Admin
								$approved = 1;
							}else{
								if(count($count_u) > 0 && $this_U_1->admin == 1){ // Left is Admin & Right S-U
									// 1 is okay
									$approved = 1;
								}else{
									if(count($count_u) > 1){
										// We need 2
										$approved = 1;
									}
								}
							}
						}
					}
					
					$this_u = $sel_action_type[1][0]; // Entry U
				}
			}
		}
		
		return array($approved, $this_u);
	}
	
	function fetch_sys_users($user_id){
		global $database;
		global $new_user;
		
		$users = array(array(), array($user_id, 0));
		$all_sus = $new_user->find_all();
		while($rec = $database->get_associativeResults($all_sus)){
			if($rec["su"] == 1 && $rec["member_id"] != 1){
				$users[0][] = $rec["member_id"];
				if($rec["admin"] == 1){
					$users[1][1] = $rec["member_id"];
				}
			}
		}
		
		return $users;
	}
	
	function sort_by_date($data, $entries_date, $entries_taken=array(), $n=array(0, 0)){
		global $misceObjs;
		
		if($n[0] < count($entries_date[0]) && $n[1] < 3){
			$this_date = array(date("Y", strtotime($entries_date[0][$n[0]])), date("m", strtotime($entries_date[0][$n[0]])));

			if($n[1] == 0){ // Year
				$level_set = 0;
				for($i=0; $i<count($data); $i++){
					if($data[$i][0] == $this_date[0]){
						$level_set = 1;
					}
				}
				if($level_set == 0){
					$data[] = array($this_date[0], array());
				}
			}
			if($n[1] == 1){ // Month
				for($i=0; $i<count($data); $i++){
					if($data[$i][0] == $this_date[0]){ // On Year
						$level_set = 0;
						for($j=0; $j<count($data[$i][1]); $j++){
							if($data[$i][1][$j][0] == $this_date[1]){
								$level_set = 1;
							}
						}
						if($level_set == 0){
							$data[$i][1][] = array($this_date[1], array());
						}
					}
				}
			}
			if($n[1] == 2){ // Data
				for($i=0; $i<count($data); $i++){
					if($data[$i][0] == $this_date[0]){ // Year
						for($j=0; $j<count($data[$i][1]); $j++){
							if($data[$i][1][$j][0] == $this_date[1]){ // Month
								for($k=0; $k<count($entries_date[1][0]); $k++){
									// $entries_date[1][0][$k][0]: [0] Entry Data, [1] Approval/Entry Id Array
									// $entries_date[1][0][$k][1]: [0] Date Array, [1] Entry Id
									
									$data_y = date("Y", strtotime($entries_date[1][0][$k][1][0][0]));
									$data_m = date("m", strtotime($entries_date[1][0][$k][1][0][0]));
									// This date is same as this time line
									if($this_date[0] == $data_y && $this_date[1] == $data_m){ // Entry's date to this timeline
										# ## This is another way of avoiding multiple collection of Entries/Data.
										# ## Don't take it off
										if($misceObjs->val_exist_2(0, $entries_date[1][0][$k][1][1], $entries_taken)[0] == 0){
											$entries_taken[] = $entries_date[1][0][$k][1][1];
											
											// $data[$i][1][$j][1][$k]: [0] General Data, [1] Acc. Id
											$data[$i][1][$j][1][] = array($entries_date[1][0][$k], $entries_date[1][1]);
										}
									}
								}
							}
						}
					}
				}
			}
			
			$n[0] += 1;
			if($n[0] == count($entries_date[0]) && $n[1] < 3){
				$n[0] = 0;
				$n[1] += 1;
			}
			return sort_by_date($data, $entries_date, $entries_taken, $n);
		}else{
			return $data;
		}
	}
	
	// The associative name
	function enc_account_name($name, $mode=true){
		global $misceObjs;
		
		$account_name = $misceObjs->enc_dec_str($name, $mode);
		if(!$mode){ // Decode mode
			$account_name = ucwords($account_name); // Capitalize first word
		}
		
		return $account_name;
	}
	function get_sel_accountData($id, $data){
		for($i=0; $i<count($data); $i++){
			$account_id = $data[$i][1][2];
			if($id == $account_id){
				return array($data, $i);
			}
		}
	}
	
	function fetch_data($data, $type=0){
		global $new_member;
		global $new_user;
		global $misceObjs;
		
		//$account_entry_set = array();
		$sort_data = array();
		if($type == 0){ // Accounts
			for($i=0; $i<count($data[0][0]); $i++){
				//if($data[0][0][$i][1][0] == 1){ // Status
					$data[0][0][$i][0] = mass_convert_call($data[0][0][$i][0], false); // Decoded
					$data[0][0][$i][0][1] = $misceObjs->dateTo_string($data[0][0][$i][0][1])[1]; // Stringify date
				//}
			}
			if(count($data[0][2][0]) > 0){
				// Denom
				$data[0][2][0] = mass_convert_call($data[0][2][0], false); // Decoded
			}
			//$data[0][0] = array_reverse($data[0][0]);
		}else{ // Fetch Entries
			$data = fetch_data($data); // Get from Accounts. Needed for account name
			
			$allowed_data_1 = array();
			$actives = array();
			$index = 0;
			for($i=0; $i<count($data[0][0]); $i++){
				if($data[0][0][$i][1][0] == 1){ // Status
					$allowed_data_1[$index] = $data[0][0][$i];
					$actives[] = $data[0][0][$i][1][2];
					
					$index++;
				}
			}
			$data[0][0] = $allowed_data_1;
			
			$allowed_data_2 = array();
			$index = 0;
			for($i=0; $i<count($data[2][0][1]); $i++){
				if($misceObjs->val_exist_2(0, $data[2][0][1][$i][1], $actives)[0] == 1){
					$allowed_data_2[$index] = $data[2][0][1][$i];
					
					$index++;
				}
			/* print_r($data[2][0][1][$i][1]);
			echo "<br />";
			echo "<br />"; */
			}
			$data[2][0][1] = $allowed_data_2;
			
			for($i=0; $i<count($data[2][0][1]); $i++){
				$account_id = $data[2][0][1][$i][1];
				
				$each_account_entry = array();
				$entries_date = array();
				for($j=0; $j<count($data[2][0][1][$i][0]); $j++){
					// Entry id here is attached to the Account
					$entry_id = $data[2][0][1][$i][0][$j]; // This is an array of date and number/entry id
					
					$account_data = get_sel_accountData($account_id, $data[0][0]);
					$account_name = $account_data[0][$account_data[1]][0][0];
					$account_name = enc_account_name($account_name); // Encode Assoc Name
					
					$new_account_name = $misceObjs->group_table_names($account_id, $account_name);
					$entry_arr = array($account_id, $entry_id[0], $new_account_name);
					
					if($misceObjs->val_exist_2(0, $entry_id[0], $entries_date)[0] == 0){
						$entries_date[] = $entry_id[0];
					}
					
					$this_entry = $misceObjs->getJSON_assocContent($data[1], array(2, ""), $entry_arr, false);
					//print_r($data[1][0]["2022"]["11"]["3202211163_12_15_3_1_12_15_6_6_5_18_9_14_7"]);
					for($k=0; $k<count($this_entry); $k++){ // Could be an array
						if($entry_id[1] == $this_entry[$k][1][1]){ // Get only one with same id
							$this_entry[$k][0][0][1] = mass_convert_call($this_entry[$k][0][0][1], false); // Decoded
							if(count($this_entry[$k][0][1][1]) > 0){
								$this_entry[$k][0][1][1] = mass_convert_call($this_entry[$k][0][1][1], false); // Decoded
							}
							// A string can be called directly
							$this_entry[$k][0][2][1] = $misceObjs->enc_dec_str($this_entry[$k][0][2][1], false); // Decoded
							if($this_entry[$k][0][2][2] != ""){
								$this_entry[$k][0][2][2] = $misceObjs->enc_dec_str($this_entry[$k][0][2][2], false); // Decoded
							}

							
							for($l=0; $l<count($this_entry[$k][0][0][1][1]); $l++){
								$mem_rec = $new_member->find_by_id($this_entry[$k][0][0][1][1][$l][0], "id");
								$this_entry[$k][0][0][1][1][$l][0] = array($mem_rec->id, $mem_rec->full_name_1());
							}
							
							//	:::::::::::::::::::::::::::::::	//
							$entry_id[0] = array($entry_id[0], $misceObjs->dateTo_string($entry_id[0])[0], $misceObjs->date_supScript(date("d", strtotime($entry_id[0])))); // Stringify date
							
							// Entry Status
							// $this_entry[$k][1]: Status array, also carries Entry id attached to the Entry for identity
							$action_type = $this_entry[$k][1][0][0]; // Action Type: 0/1 'Remove/Save'
							$sel_action_type = $this_entry[$k][1][0][1][$action_type];
							$this_U = $new_user->find_by_id($sel_action_type[1][0], "member_id");
							$mem_rec = $new_member->find_by_id($this_U->member_id, "id");
							$admin_status = ($this_U->admin == 1) ? 1 : 0;
							$this_entry[$k][1][0][1][$action_type][1][0] = array($this_U->member_id, $mem_rec->full_name_1(), $admin_status);
							$approved_by_u = array();
							for($l=0; $l<count($sel_action_type[1][1]); $l++){
								$this_U = $new_user->find_by_id($sel_action_type[1][1][$l], "member_id");
								$mem_rec = $new_member->find_by_id($this_U->member_id, "id");
								$admin_status = ($this_U->admin == 1) ? 1 : 0;
								$approved_by_u[] = array($this_U->member_id, $mem_rec->full_name_1(), $admin_status);
							}
							$this_entry[$k][1][0][1][$action_type][1][1] = $approved_by_u;
							//	:::::::::::::::::::::::::::::::	//
							
							$each_account_entry[] = array($this_entry[$k], $entry_id);
						}
					}
					//$data[1] = $misceObjs->getJSON_assocContent($data[1], array(1, $this_entry), $entry_arr, false);
				}
				//echo "<br />";
				//echo "<br />";
				//print_r($entries_date);
				
				$sort_data = sort_by_date($sort_data, array($entries_date, array($each_account_entry, $account_id)));
			}
			//$data = save_data($data); // For Accounts;
			//$arr = $misceObjs->get_enc_fn("attendance", "finance");
			//$data = $misceObjs->openJSON_file($data, $arr, false);
		}
		//$sort_data = array(array("", array(array("", array()), array("", array()))), array("", array(array("", array()), array("", array()))));
		
		return ($type == 0) ? $data : $sort_data;
	}
	
	function save_data($data, $type=0){
		global $misceObjs;
		
		if($type == 0){ // Only for account
			for($i=0; $i<count($data[0][0]); $i++){
				$data[0][0][$i][0][1] = date("Y-m-d", strtotime(strip_tags($data[0][0][$i][0][1]))); // Unstringify date
				$data[0][0][$i][0] = mass_convert_call($data[0][0][$i][0]); // Encode
			}
			if(count($data[0][2][0]) > 0){
				// Denom
				$data[0][2][0] = mass_convert_call($data[0][2][0]); // Encode
			}
		}else{ // For Entries
			$data[0][1] = mass_convert_call($data[0][1]); // Encode
			if(count($data[1][1]) > 0){
				$data[1][1] = mass_convert_call($data[1][1]); // Encode
			}
			// A string can be called directly
			$data[2][1] = $misceObjs->enc_dec_str($data[2][1]); // Encoded
			if($data[2][2] != ""){
				$data[2][2] = $misceObjs->enc_dec_str($data[2][2]); // Encoded
			}
		}
		
		return $data;
	}
	
	function mass_convert_call($data, $mode=true){
		global $misceObjs;
		
		$index_tree_set = $misceObjs->iterate_array($data);
		$data = convert_mass_data($data, $index_tree_set, $mode);
		
		return $data;
	}
	
	function convert_mass_data($sel_data, $index_tree_set, $mode, $n=0){
		global $misceObjs;
		
		if($n < count($index_tree_set)){
			$sel_level = $misceObjs->get_lvl_data($sel_data, $index_tree_set[$n]);
			$data_type = $misceObjs->type_of_arrVal($sel_level[1]);
			// Data is an array
			if($data_type[0] == 0){ // No child; empty data or a String
				// It will always be an empty array because it's the last element
				// The last element is either a string, number or array
				if($data_type[1] == 0){
					// We ended up with an empty array
				}else{ // Or a string
					$new_val = $misceObjs->enc_dec_str($sel_level[1], $mode);
					if(!$mode){ // Decode mode
						$new_val = ucwords($new_val); // Capitalize first word
					}
					$sel_data = $misceObjs->assign_newVal_toTree($sel_data, $index_tree_set[$n], $new_val);
				}
			}
			
			return convert_mass_data($sel_data, $index_tree_set, $mode, $n+=1);
		}else{
			return $sel_data;
		}
	}
	
	$json = json_encode(array("data"=>$data, "state"=>$state));
	echo $json;
?>