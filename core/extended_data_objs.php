<?php
	require_once("ajax/mixed_obj_funcs.php");
	
	class parent_dataClass{
		
		// This retrieves the new id every time there's an insert		
		public static $new_id;		
		public static $mysql_call = false;
		
		
		public static $errors = array();
		public static $success = array();
		
		
		
		public static function find_all(){
			global $database;
			
			$sql = " select * from ".static::$table_name;
			$list_returned = $database->all_Queries($sql);
			
			return $list_returned;
		}
		
		public static function find_by_id($this_id=0, $field_name=""){
			global $database;
			
			$result_array = static::find_by_sql("select * from ".static::$table_name." where {$field_name}=".$database->escape_value($this_id)." limit 1");
			// array_shift() grab the first element
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public static function findMultiple_by_id($this_id, $field_name){
			global $database;
			
			$sql = "select * from ".static::$table_name." where {$field_name}=".$database->escape_value($this_id);
			$list_returned = $database->all_Queries($sql);
			
			return $list_returned;
		}
		
		
		protected function has_attribute($table_field){			
			$object_vars = $this->attributes();
			return array_key_exists($table_field, $object_vars);
		}
		
		protected function sanitized_attributes(){
			global $database;
			$clean_attributes = array();
			foreach($this->attributes() as $key => $value){
				$clean_attributes[$key] = $database->escape_value($value);
			}
			return $clean_attributes;
		}
		
		
		public function create($download_data=true){
			global $database;
			$attributes = $this->sanitized_attributes();
			
			$sql = "INSERT INTO ".static::$table_name." (";
			$sql .= join(", ", array_keys($attributes));
			$sql .= ") VALUES ('";
			$sql .= join("', '", array_values($attributes));
			$sql .= "')";
			
			action_state(true);
			
			if($database->all_Queries($sql)){
				static::$new_id = $database->get_lastID();
				action_state(false);
			
				// Get affected rows state before saveMember_list_data
				// else queries within might intercept.
				self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
				
				if($download_data){
					saveMember_list_data(false); // Remove all member data
					saveMember_list_data(true); // Download all member data
				}
				return true;
			}else{
				return false;
			}
		}
		
		public function update($db_field="id", $download_data=true){
			global $database;
			
			$attributes = $this->sanitized_attributes();
			$table_fields_pairs = array();
			foreach($attributes as $key => $value){
				$table_fields_pairs["{$key}='{$value}'"] = "{$key}='{$value}'";
			}
			
			$sql = "UPDATE ".static::$table_name." SET ";
			$sql .= join(", ", array_keys($table_fields_pairs));
			//$sql .= " WHERE {$db_field}=".$database->escape_value($this_id);
			$sql .= " WHERE {$db_field}=".$this->id;
			
			action_state(true);
			$database->all_Queries($sql);
			action_state(false);
			
			// Get affected rows state before saveMember_list_data
			// else queries within might intercept.
			self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
			
			if($download_data){
				saveMember_list_data(false); // Remove all member data
				saveMember_list_data(true); // Download all member data
			}
			
		}
		
		//public function update_multiple($table="", $change_field="", $new_value="", $where_this_field="", $this_id, $download_data=true){
		public function update_multiple($table="", $change_field="", $new_value="", $where_this_field="", $old_value, $val_1_type=true, $val_2_type=true, $download_data=true){
			global $database;
			
			$sql = "UPDATE ".$table." SET ";
			//$sql .= "{$change_field}={$new_value} ";
			$sql .= "{$change_field}=";
			if($val_1_type){ // String values
				$sql .= "'{$new_value}'";
			}else{
				$sql .= "{$new_value}";
			}
			//$sql .= " WHERE {$where_this_field}={$this_id}";
			$sql .= " WHERE {$where_this_field}=";
			if($val_2_type){ // String values
				$sql .= "'{$old_value}'";
			}else{
				$sql .= "{$old_value}";
			}
			action_state(true);
			$database->all_Queries($sql);
			action_state(false);
			
			// Get affected rows state before saveMember_list_data
			// else queries within might intercept.
			self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
			
			if($download_data){
				saveMember_list_data(false); // Remove all member data
				saveMember_list_data(true); // Download all member data
			}
		}
		
		public function delete($this_id=0, $db_field="id", $multiple=false, $download_data=true){
			global $database;
			
			$sql = "DELETE";
			$sql .= " FROM ".static::$table_name;
			$sql .= " WHERE {$db_field}=".$database->escape_value($this_id);
			if(!$multiple){
				$sql .= " LIMIT 1";
			}
			
			action_state(true);
			$database->all_Queries($sql);
			action_state(false);
			
			// Get affected rows state before saveMember_list_data
			// else queries within might intercept.
			self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
			
			if($download_data){
				saveMember_list_data(false); // Remove all member data
				saveMember_list_data(true); // Download all member data
			}
		}
	}
?>