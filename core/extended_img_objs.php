<?php
	//require_once("ajax/mixed_obj_funcs.php");
	
	class parent_imgClass{
		
		private static $file;
		
		//
		protected $temp_path;
		protected $upload_directory = "_profileImages";
		protected $original = "original";
		protected $cropped = "cropped";
		public $file_name_location;
		public $large_image_location;
		public $small_image_location;
		
		//public $maxFile_size = "3"; // Maximum file size in MB
		public $large_imageWidth = "400"; // Max width allowed for the large image
		
		public $small_imageWidth = "150";
		public $small_imageHeight = "150";
		
		// Selection Max-Size
		public $selection_size = "350";
		
		protected static $image_mime_types = array('image/pjpeg'=>"jpg", 'image/jpeg'=>"jpg", 'image/jpg'=>"jpg", 'image/png'=>"png", 'image/x-png'=>"png", 'image/gif'=>"gif");
		
		protected static $upload_errors = array(
UPLOAD_ERR_OK			=>	"image successfully uploaded.", 
UPLOAD_ERR_INI_SIZE		=>	"Your file is larger than the maximum size.",
UPLOAD_ERR_FORM_SIZE	=>	"The size of your file is not allowed.", 
UPLOAD_ERR_PARTIAL		=>	"could not save your company picture.<br />Please try again or <a href=\"contact.php\">report</a> this.", 
UPLOAD_ERR_NO_FILE		=>	"No file was specified or the file location was not available.", 
UPLOAD_ERR_NO_TMP_DIR	=>	"Temporary directory cannot be found.", 
UPLOAD_ERR_CANT_WRITE	=>	"Could not save your new picture. Possibly due to permissions on it.<br />Please try again or <a href=\"contact.php\">report</a> this.", 
UPLOAD_ERR_EXTENSION	=>	"You selected an invalid image file. A valid image file is required."
);
		
		public function temp_path($temp_path){
			$this->temp_path = $temp_path;
		}
		
		public static function receive_file($file){
			self::$file = $file;
		}
		
		public function get_file(){
			return self::$file;
		}
		
		protected function rootImg_path(){
			return ROOT_PATH.DS.'home'.DS.$this->upload_directory;
		}
		
		public function request_imgFile_dir(){
			$arr = array();
			$arr[] = $this->rootImg_path();
			$arr[] = $this->original;
			$arr[] = $this->cropped;
			
			return $arr;
		}
		
		public static function validate_image($extension){
			global $img_rec;
			
			$valid = false;
			$err_type = array(1, 0);
			foreach (self::$image_mime_types as $mime_type => $ext) {
				if(self::$file['type'] == $mime_type && $extension == $ext){
					$valid = true;
					$err_type[0] = 0;
					
					break;
				}
			}
			
			if(count(str_split(self::$file['size'])) < 5){
				$valid = false;
				$err_type[1] = 1;
			}
			
			if($valid){
				$img_rec::$success[] = "Your selected image is valid.";
			}else{
				if($err_type[0] == 1){
					$img_rec::$errors[] = "Sorry, files with ".self::specify_rqrdImg()." extensions are accepted for upload.";
				}
				if($err_type[1] == 1){
					$img_rec::$errors[] = self::$upload_errors[UPLOAD_ERR_FORM_SIZE];
				}
				$img_rec::$errors[] = self::$upload_errors[UPLOAD_ERR_EXTENSION];
			}
			return $valid;
		}
		
		public static function specify_rqrdImg(){
			$image_ext = array_unique(self::$image_mime_types);
			$req_ext = "";
			foreach ($image_ext as $mime_type => $ext) {
				$req_ext.= strtoupper($ext)." ";
			}
			return $req_ext;
		}
		
		public static function get_extension(){
			$full_name = basename(self::$file['name']);
			$get_ext = strrpos($full_name, '.') + 1; // What come after .
			$get_ext = substr($full_name, $get_ext); // Find & return that small part
			$extension = strtolower($get_ext);
			return $extension;
		}
		
		public function attach_file($filename, $call_type){
			global $img_rec;
			
			$file = self::$file;
			if(!$file || empty($file) || !is_array($file)){
				$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
				return false;
			}elseif($file['error'] != 0){
				$this->errors[] = $this->upload_errors[$file['error']];
				return false;
			}else{
				//echo "We're here";
				foreach($this->fileArr_properties() as $field => $name){
					if($name === "tmp_name"){
						// This one's passing through a method
						$this->$field($file[$name]);
					}
					//if($call_type){
					if($call_type == 1){
						// these ones are passed to attributes.
						if($name === "name"){
							$img_rec->$field = basename($file[$name]);
						}
						$img_rec->$field = $file[$name];
					}else{
						// From file not database object
						$content = open_file($filename[1][0], $filename[1][1]);
						$content = json_decode($content[0], true);
						if($name === "name"){
							//$content[8] = basename($file[$name]);
							$content[4][0] = basename($file[$name]);
						}
						if($name === "size"){
							//$content[9] = $file[$name];
							$content[4][1] = $file[$name];
						}
						if($name === "type"){
							//$content[10] = $file[$name];
							$content[4][2] = $file[$name];
						}
						$new_file = json_encode($content);
						save_file($new_file, $filename[1][0], $filename[1][1]);
					}
				}
			}
			return true;
		}
		
		
		/*  &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&  */
		// BEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGIN
		public function fileArr_properties(){
			$fieldANDvalues_1 = array("temp_path"=>"tmp_name", "file_name"=>"name", "file_size"=>"size", "file_type"=>"type");
			return $fieldANDvalues_1;
		}
		
		public function images_location($file_name="", $largeImg="", $smallImg=""){
			$up_dir = $this->upload_directory;
			$crppd_dir = $this->cropped;
			$this->file_name_location = $up_dir.DS.$this->original.DS.$file_name;
			$this->large_image_location = $up_dir.DS.$crppd_dir.DS.$largeImg;
			$this->small_image_location = $up_dir.DS.$crppd_dir.DS.$smallImg;
		}
		
		// Get the large image
		/*public function styleBG_imgPath(){
			// For img src
			//$this->file_name_location = $this->upload_directory.DS.$this->original.DS.$this->file_name;
			
			// For CSS url()
			$this->file_name_location = $this->upload_directory."/".$this->original."/".$this->file_name;
			$this->large_image_location = $this->upload_directory."/".$this->cropped."/".$this->large_image_name;
			$this->small_image_location = $this->upload_directory."/".$this->cropped."/".$this->small_image_name;
		}*/
		
		public function styleBG_imgPath($file_name, $large_img, $small_img){
			$this->file_name_location = $this->upload_directory."/".$this->original."/".$file_name;
			$this->large_image_location = $this->upload_directory."/".$this->cropped."/".$large_img;
			$this->small_image_location = $this->upload_directory."/".$this->cropped."/".$small_img;
		}
		
		public function add_image($field, $call_type){
			global $img_rec;
			global $misceObjs;
			
			$this->attach_file($field, $call_type);
			/* if($call_type){
			}else{ */
			//print_r("Did we get here?");
				$content = open_file($field[1][0], $field[1][1]);
				$content = json_decode($content[0], true);
			//}
			
			
			$path_from = $this->rootImg_path().DS.$this->original.DS.$img_rec->file_name;
			$path_to = $this->rootImg_path().DS.$this->cropped.DS.$img_rec->file_name;
			
			if(empty($img_rec->file_name) || empty($this->temp_path)){
				$img_rec::$errors[] = $this::$upload_errors[UPLOAD_ERR_NO_FILE];
				return false;
			}
			if(move_uploaded_file($this->temp_path, $path_from)){
				//copy($path_from, $path_to);
				$misceObjs->do_copy_f($path_from, $path_to);
				$this->correctImgOrientation($path_from);
				$img_rec->img_available = 1;
				//if($call_type){
				if($call_type == 1){
					$img_rec->update($field, false);
					if($img_rec::$mysql_call){
						$img_rec::$success[] = $this::$upload_errors[UPLOAD_ERR_OK];
					}
				}else{
					$content[4][5] = $img_rec->img_available;
					$content[4][0] = $img_rec->file_name;
					$new_file = json_encode($content);
					save_file($new_file, $field[1][0], $field[1][1]);
				}
				unset($this->temp_path);
				$img_rec::$success[] = "Saving image has completed successfully.";
				return true;
			}else{
				$img_rec::$errors[] = $this->upload_errors[UPLOAD_ERR_CANT_WRITE];
				return false;
			}
		}
		
		// Check & restore the orientation.
		protected function correctImgOrientation($filename){
			if(function_exists('exif_read_data')){
				$exif = exif_read_data($filename);
				if($exif && isset($exif['Orientation'])){
					$orientation = $exif['Orientation'];
					if($orientation != 1){
						$img = imagecreatefromjpeg($filename);
						chmod($img, 0777);
						$degrees = 0;
						switch($orientation){
							case 3:
								$degrees = 180;
								break;
							case 6:
								$degrees = 270;
								break;
							case 8:
								$degrees = 90;
								break;
						}
						if($degrees){
							$img = imagerotate($img, $degrees, 0);
						}
						imagejpeg($img, $filename, 95);
					}
				}
			}
		}
		
		public function init_cropping($field, $call_type){
			global $img_rec;
			global $misceObjs;
			
			// $this::$new_id
			$mime_type["name"] = $img_rec->file_name;
			// This receives only arrays.
			$this->receive_file($mime_type);
			$this_ext = $this->get_extension();
			
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
			// The name
			$img_rec->large_image_name = $img_rec->member_id."_".$img_rec->large_image_name.".".$this_ext;
			$img_rec->small_image_name = $img_rec->member_id."_".$img_rec->small_image_name.".".$this_ext;
			
			//if($call_type){
			if($call_type == 1){
				$img_rec->update($field, true);
			}else{
				$content = open_file($field[1][0], $field[1][1]);
				$content = json_decode($content[0], true);
				/* $content[11] = $img_rec->large_image_name;
				$content[12] = $img_rec->small_image_name; */
				$content[4][3] = $img_rec->large_image_name;
				$content[4][4] = $img_rec->small_image_name;
				$new_file = json_encode($content);
				save_file($new_file, $field[1][0], $field[1][1]);
			}
			
			
			// The directory
			$origImg_loc_1 = $this->upload_directory.DS.$this->cropped.DS.$img_rec->file_name;
			$origImg_loc_2 = PLUGINS_FOLDER.DS.$this->upload_directory.DS.$this->original.DS.$img_rec->file_name;
			$largeImg_loc_1 = $this->upload_directory.DS.$this->cropped.DS.$img_rec->large_image_name;
			$largeImg_loc_2 = PLUGINS_FOLDER.DS.$this->upload_directory.DS.$this->original.DS.$img_rec->large_image_name;
			$smallImg_loc_1 = $this->upload_directory.DS.$this->cropped.DS.$img_rec->small_image_name;
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
			
			if(file_exists($origImg_loc_1)){
				chmod($origImg_loc_1, 0700);
				//chmod($largeImg_loc_1, 0700);
				rename($origImg_loc_1, $largeImg_loc_1);
			}
			
			if(file_exists($largeImg_loc_1)){
				//copy($largeImg_loc_1, $smallImg_loc_1);
				$misceObjs->do_copy_f($largeImg_loc_1, $smallImg_loc_1);
				
				chmod($smallImg_loc_1, 0700);
				rename($smallImg_loc_1, $smallImg_loc_1);
			}
			
			$this->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
		}
		
		public function crop_largeImg(){
			$this->resizeLarge_image($this->large_image_location, $this->getWidth(), $this->getHeight(), $this->scaleLarge_img());
		}
		
		# $sW_v Selection Width Val
		# $sH_v Selection Height Val
		# $sX_v Selection X axis val
		# $sY_v Selection Y axis Val
		# $s_i_l Small Image Location
		# $l_i_l Large Image Location
		public function crop_smallImg($sW_v, $sH_v, $sX_v, $sY_v, $s_i_l, $l_i_l){
			//$s_i_l = $this->small_image_location;
			//$l_i_l = $this->large_image_location;
			$sS_img = $this->scaleSmall_img($sW_v);
			
			$this->resizeSmall_image($s_i_l, $l_i_l, $sW_v, $sH_v, $sX_v, $sY_v, $sS_img);
		}
		
		public function getWidth(){
			//print_r($this->large_image_location);
			$size = getimagesize($this->large_image_location);
			$width = $size[0];
			return $width;
		}
		
		public function getHeight(){
			$size = getimagesize($this->large_image_location);
			$height = $size[1];
			return $height;
		}
		
		public function scaleLarge_img(){
			// Divide to get the small size.
			$scale;
			if($this->getWidth() > $this->large_imageWidth){
				$scale = $this->large_imageWidth / $this->getWidth();
			}else{
				$scale = 1;
			}
			//return $this->large_imageWidth / $this->getWidth();
			return $scale;
		}
		
		public function scaleSmall_img($selectionWidth_val){
			return $this->small_imageWidth / $selectionWidth_val;
		}
		
		public function resizeLarge_image($image, $width, $height, $scale){
			
			// Get the different parts of the image
			list($imagewidth, $imageheight, $imageType) = getimagesize($image);
			
			$imageType = image_type_to_mime_type($imageType);
			$newImageWidth = ceil($width * $scale);
			$newImageHeight = ceil($height * $scale);
			// Prepare the NEW image with specified size
			$newImage = imagecreatetruecolor($newImageWidth, $newImageHeight);
			/* echo $imagewidth;
			echo $imageheight;
			echo $newImageWidth;
			echo $newImage; */
			
			// Create the NEW image from the original format/extension
			chmod($image, 0777);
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
			
			
			// (newSize, newImage, X1, Y1, X2, Y2, newWidth, newHeight, originalWidth, originalHeight)
			imagecopyresampled($newImage, $source, 0, 0, 0, 0, $newImageWidth, $newImageHeight, $width, $height);
			
			//chmod($newImage, 0777);
			switch($imageType) {
				case "image/gif":
					imagegif($newImage, $image); 
					break;
				case "image/pjpeg":
				case "image/jpeg":
				case "image/jpg":
					imagejpeg($newImage, $image, 90); 
					break;
				case "image/png":
				case "image/x-png":
					imagepng($newImage, $image);  
					break;
			}
			
			return $image;
		}
		
		public function resizeSmall_image($small_image_name, $image, $width, $height, $start_width, $start_height, $scale){
			
			// Get the different parts of the image
			list($imagewidth, $imageheight, $imageType) = getimagesize($image);
			$imageType = image_type_to_mime_type($imageType);
			$newImageWidth = ceil($width * $scale);
			$newImageHeight = ceil($height * $scale);
			$newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
			//echo $imagewidth;
			//echo $imageheight;
			//echo $newImageWidth;
			//echo $newImage;
					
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
			
			imagecopyresampled($newImage,$source,0,0,$start_width,$start_height,$newImageWidth,$newImageHeight,$width,$height);
			
			chmod($newImage, 0777);
			switch($imageType) {
				case "image/gif":
					imagegif($newImage,$small_image_name); 
					break;
				case "image/pjpeg":
				case "image/jpeg":
				case "image/jpg":
					imagejpeg($newImage,$small_image_name,90); 
					break;
				case "image/png":
				case "image/x-png":
					imagepng($newImage,$small_image_name);  
					break;
			}
			chmod($small_image_name, 0777);
			return $small_image_name;
			//return $small_image_name;
		}
		
		public function remove_image($fieldname, $img_rec, $call_type){
			
			$original_1 = $this->rootImg_path().DS.$this->original.DS.$img_rec->file_name;
			$original_2 = PLUGINS_FOLDER.DS.$this->upload_directory.DS.$this->original.DS.$img_rec->file_name;
			$cropped_large_1 = $this->rootImg_path().DS.$this->cropped.DS.$img_rec->large_image_name;
			$cropped_large_2 = PLUGINS_FOLDER.DS.$this->upload_directory.DS.$this->cropped.DS.$img_rec->large_image_name;
			$cropped_small_1 = $this->rootImg_path().DS.$this->cropped.DS.$img_rec->small_image_name;
			$cropped_small_2 = PLUGINS_FOLDER.DS.$this->upload_directory.DS.$this->cropped.DS.$img_rec->small_image_name;
			
			$img_1 = false;
			$img_2 = false;
			$img_3 = false;
			if(!empty($img_rec->file_name)){
				if(file_exists($original_1)){
					$img_1 = true;
				}
			}
			if(!empty($img_rec->file_name)){
				if(file_exists($cropped_large_1)){
					$img_2 = true;
				}
			}
			if(!empty($img_rec->file_name)){
				if(file_exists($cropped_small_1)){
					$img_3 = true;
				}
			}
			if($img_1){
				chmod($original_1, 0777);
				unlink($original_1);
				if(file_exists($original_2)){
					chmod($original_2, 0777);
					unlink($original_2);
				}
			}
			if($img_1){
				chmod($cropped_large_1, 0777);
				unlink($cropped_large_1);
				if(file_exists($cropped_large_2)){
					chmod($cropped_large_2, 0777);
					unlink($cropped_large_2);
				}
			}
			if($img_1){
				chmod($cropped_small_1, 0777);
				unlink($cropped_small_1);
				if(file_exists($cropped_small_2)){
					chmod($cropped_small_2, 0777);
					unlink($cropped_small_2);
				}
			}
			
			$img_rec->img_available = 0;
			//if($call_type){
			if($call_type == 1){
				$img_rec->update($fieldname, true);
			}else{
				$content = open_file($fieldname[1][0], $fieldname[1][1]);
				$content = json_decode($content[0], true);
				//print_r($img_rec->img_available);
				
				//$content[13] = $img_rec->img_available;
				$content[4][5] = $img_rec->img_available;
				$new_file = json_encode($content);
				save_file($new_file, $fieldname[1][0], $fieldname[1][1]);
			}
		}
		// ENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDEND
		/*  &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&  */
	}
	
	$img_parent = new parent_imgClass();
?>