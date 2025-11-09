<?php
	class relationshipFactory extends parent_dataClass{
		
		public static $table_name = "relationships";
		//public static $relationships_table_fields;
		public static $table_fields;
		
		function __construct(){
			global $database;
			
			$this::$table_fields = $database->get_tableFields($this::$table_name);
			
			foreach($this::$table_fields as $field){
				$this->$field = "";
			}
		}
		
		
		public function checkRelation_onBothFields($id){
			global $database;
	
			$all = self::find_all();
			
			$relatedIDs = array();
			$table_id = array();
			while($rec = $database->get_selectedResults($all)){
				// Side 1
				if($rec['member_id'] == $id){
					$relatedIDs[] = $rec['family_id'];
					$table_id[] = $rec['id'];
				}
				// Side 2
				if($rec['family_id'] == $id){
					$relatedIDs[] = $rec['member_id'];
					$table_id[] = $rec['id'];
				}
			}
			$list_of_ids = array($relatedIDs, $table_id);
			return $list_of_ids;
			
			/*while($record = $database->get_selectedResults($all)){
				// If the member id equals the in-coming id
				if($record['member_id'] == $id){
					// Then, get the table id of that match
					$record_1 = $database->all_Queries(" select * from ".self::$table_name." where rel_id={$record['rel_id']} ");
					while($this_rec_1 = $database->get_selectedResults($record_1)){
						$this->relatedIDs[] = @$this_rec_1['family_id'];
						$this->table_id[] = @$this_rec_1['rel_id'];
					}
				}
				
				if($record['family_id'] == $id){
					$record_2 = $database->all_Queries(" select * from ".self::$table_name." where rel_id={$record['rel_id']} ");
					while($this_rec_2 = $database->get_selectedResults($record_2)){
						
						$this->relatedIDs[] = @$this_rec_2['member_id'];
						$this->table_id[] = @$this_rec_2['rel_id'];
					}
				}
			}*/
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
	$new_relationship = new relationshipFactory();
?>