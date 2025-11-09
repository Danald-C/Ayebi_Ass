<?php
	class registerFactory extends parent_dataClass{
		
		protected static $table_name = "register";
		//public static $register_table_fields;
		public static $table_fields;
		
		function __construct(){
			global $database;
			
			$this::$table_fields = $database->get_tableFields($this::$table_name);
			
			foreach($this::$table_fields as $field){
				$this->$field = "";
			}
		}
		
		
		public function requestTable_name(){
			return self::$table_name;
		}
		
		public function return_log_path(){
			//$dir_att = array("attendance", "attendees");
			//$dir_abs = array("attendance", "absentees");
			$dir_congreg = array("attendance", "congreg");
			$dir_keeping = array("attendance", "keeping");
			
			//$arr = array($dir_att, $dir_abs, $dir_congreg, $dir_keeping);
			$arr = array($dir_congreg, $dir_keeping);
			
			return $arr;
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
	$new_register = new registerFactory();
?>