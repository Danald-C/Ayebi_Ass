<?php
	class imgFactory extends parent_dataClass{
		
		private $large_image_prefix = "large_";
		private $small_image_prefix = "small_";
		
		// ************************************************** //
		public static $table_name = "profile_images";
		//public static $profilePics_table_fields;
		public static $table_fields;
		
		//public $large_image_location;
		//public $small_image_location;
		
		function __construct(){
			global $database;
			
			$this::$table_fields = $database->get_tableFields($this::$table_name);
			
			foreach($this::$table_fields as $field){
				$this->$field = "";
			}
		}
		
		public function images_name($randomNum){
			$this->large_image_name = $this->large_image_prefix.$randomNum;
			$this->small_image_name = $this->small_image_prefix.$randomNum;
		}
		
		
		/*public function getImage(){
			$cropped_small = ROOT_PATH.DS.'home'.DS.$this->upload_directory.DS.$this->cropped.DS.$this->small_image_name;
		}*/
		
		
		
		// NOT USED YET, PERHAPS IN THE FUTURE
		// Tried to combine resizeLarge_image() & resizeSmall_image() here
		// it didn't work but this could be worked on in the future.
		/*private function imageGenerator_1($image, $width, $height, $scale){
			// Get the different parts of the image
			list($imagewidth, $imageheight, $imageType) = getimagesize($image);
			$imageType = image_type_to_mime_type($imageType);
			$newImageWidth = ceil($width * $scale);
			$newImageHeight = ceil($height * $scale);
			$newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
			//echo $imagewidth;
			//echo $imageheight;
			//echo $newImageWidth;
			echo $newImage;
					
			switch($imageType) {
				case "image/gif":
					$source=imagecreatefromgif($image); 
					break;
				case "image/pjpeg":
				case "image/jpeg":
				case "image/jpg":
					$source=imagecreatefromjpeg($image); 
					break;
				case "image/png":
				case "image/x-png":
					$source=imagecreatefrompng($image); 
					break;
			}
			//echo $source;
		}*/
		
		
		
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
	$new_img = new imgFactory();
?>