<?php
	class memberFactory extends parent_dataClass{
		
		public static $table_name = "members";
		public static $table_fields;
		
		public $inserted_memberID;
		
		function __construct(){
			global $database;
			
			$this::$table_fields = $database->get_tableFields($this::$table_name);
			
			foreach($this::$table_fields as $field){
				$this->$field = "";
			}
		}
		
		
		public function default_info(){
			$info = (object) array("id"=>0, "name"=>"members", "created_by"=>2, "created_on"=>"1988-11-14", "status"=>1);
			return $info;
		}
		
		
		public function add_member(){
			if($this::create(false)){
				$this->inserted_memberID = $this::$new_id;
				$new_img = new imgFactory();
				$new_img->member_id = $this::$new_id;
				$new_img->img_available = 0;
				$this::$success[] = "This new member has been successfully added.";
				if($new_img->create(false)){
					$new_img::$success[] = "And a new image profile has been created.";
					return true;
				}
			}else{
				$this::$errors[] = "This member could not be added. Something wrong must have happened.";
				return false;
			}
		}
		
		
		protected function rank_holders(){
			global $database;
			
			$new_rankHldr = new rank_hldrsFactory();
			$rank_holders = $new_rankHldr->findMultiple_by_id($this->id, "member_id");
			$new_ranks = new ranksFactory();
			$rank_ids = array();
			while($get = $database->get_selectedResults($rank_holders)){
				$rank = $new_ranks->find_by_id($get["rank_id"], "id");
				$rank_ids[] = $rank;
			}
			
			return $rank_ids;
		}
		
		// MAINTAINS LONGER NAMES
		public function full_name_1(){
			$ranks = $this->rank_holders();
			
			if($this->gender == "F"){
				$title = "Sis.";
			}else{
				$title = "Bro.";
			}
			
			if(count($ranks) >= 1){
				for($i=0; $i<count($ranks); $i++){
					if($ranks[$i]->prepend == 1){
						$title = $ranks[$i]->short;
						break;
					}
				}
			}
			
			$fullname = $title;
			$fullname .= " ".$this->firstname;
			if(!empty($this->othernames)){
				$fullname .= " ".$this->othernames;
			}
			$fullname .= " ".$this->lastname;
			if($this->marital_stat == "Married"){
				$fullname .= " ".($this->gender == "M" ? "<em>(Mr.)</em>" : "<em>(Mrs.)</em>");
			}
			//$fullname .= ", <strong>ID: ".$this->id."</strong>";
			$fullname .= ", ID: ".$this->id;
			
			return ucwords($fullname);
		}
		
		// REDUCES LONGER NAMES
		public function full_name_2(){
			$ranks = $this->rank_holders();
			
			if($this->gender == "F"){
				$title = "Sis.";
			}else{
				$title = "Bro.";
			}
				
			if(count($ranks) >= 1){
				for($i=0; $i<count($ranks); $i++){
					if($ranks[$i]->prepend == 1){
						$title = $ranks[$i]->short;
						break;
					}
				}
			}
			
			$trnc_fn = substr($this->firstname, 0, 8)."..";
			$f_name = $this->firstname;
			if(strlen($this->firstname) > 8){
				if(strlen($trnc_fn) < strlen($this->firstname)){
					$f_name = $trnc_fn;
				}
			}
			
			if(!empty($this->othernames)){
				$trnc_on = substr($this->othernames, 0, 8)."..";
				$o_name = $this->othernames;
				if(strlen($this->othernames) > 8){
					if(strlen($trnc_on) < strlen($this->othernames)){
						$o_name = $trnc_on;
					}
				}
			}
			
			$trnc_ln = substr($this->lastname, 0, 8)."..";
			$l_name = $this->lastname;
			if(strlen($this->lastname) > 8){
				if(strlen($trnc_ln) < strlen($this->lastname)){
					$l_name = $trnc_ln;
				}
			}
			
			$fullname = $title;
			$fullname .= " ".$f_name;
			if(!empty($this->othernames)){
				$fullname .= " ".$o_name;
			}
			$fullname .= " ".$l_name;
			//$fullname .= ", <strong>ID: ".$this->id."</strong>";
			$fullname .= ", ID: ".$this->id;
			
			return ucwords($fullname);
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
	$new_member = new memberFactory();
?>