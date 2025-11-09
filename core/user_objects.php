<?php
	class userFactory extends parent_dataClass{
		
		public static $table_name = "users";
		//public static $users_table_fields;
		public static $table_fields;
		
		function __construct(){
			global $database;
			
			$this::$table_fields = $database->get_tableFields($this::$table_name);
			
			foreach($this::$table_fields as $field){
				$this->$field = "";
			}
		}
		
		
		public static function authenticate($username="", $password=""){
			global $database;
			
			$user = $database->escape_value($username);
			$pass = $database->escape_value($password);
			
			$sql = "select * from ".self::$table_name;
			$sql .= " where username='{$user}' ";
			//$sql .= "and password=password('".$pass."') ";
			$sql .= "and password='".$pass."' ";
			$sql .= "limit 1";
			
			
			$result_array = self::find_by_sql($sql);
			//return !empty($result_array) ? array_shift($result_array) : false;
			$this_data = array(array(), 0);
			if(!empty($result_array)){
				$this_data = array(array_shift($result_array), 1);
			}
			return $this_data;
		}
		
		// IS THE LOGGED-IN USER'S ACCOUNT ACTIVATED OR DEACTIVATED
		public function isActivated($id){
			$mem;
			if($id){
				$mem = $this->get_associatedMember($id);
			}
			if($mem->id == 1){
				return true;
			}else{
				return $mem->status == 1 ? true : false;
			}
		}
		
		public function get_associatedMember($member_id){
			return memberFactory::find_by_id($member_id, $field_name="id");
		}
		
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		public static function find_by_sql($sql=""){
			global $database;
			$result_set = $database->all_Queries($sql);
			$object_array = array();
			while($row = $database->get_selectedResults($result_set)){
				$object_array[] = self::instantiate($row);
			}
			return $object_array;
		}
		
		private static function instantiate($row){
			// Make a new instance of this class
			//$called_class = get_called_class();
			//$object = new $called_class;
			$object = new self;
			
			foreach($row as $table_field=>$value){
				if($object->has_attribute($table_field)){
					$object->$table_field = $value;
				}
			}
			return $object;
		}
		
		protected function attributes(){
			$attributes = array();
			foreach(self::$table_fields as $field){
				if(property_exists($this, $field)){
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}
	}
	$new_user = new userFactory();
?>