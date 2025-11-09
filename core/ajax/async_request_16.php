<?php
	require_once("../all_includes.php");
	//require_once("mixed_obj_funcs.php");
?>
<?php
	
	$element = @$_REQUEST['element'];
	$value = @$_REQUEST['value'];
	$index = @$_REQUEST['index'];
	$status = @$_REQUEST['status'];
	
	//$element = 3;
	//$value = "SOME VALUE";
	//$index = 0;
	
	$dir = array("v", "engine");
	$factory = array("system.json", "tracking.json");
	$factory_file = array($dir, $factory[$index]);
	$factory = $misceObjs->openJSON_file("", $factory_file, true);
	
	// Status means make changes before returning $factory
	// Otherwise, just return $factory
	if($status == 1){
		$element = json_decode($element);
		if(is_array($element)){
			$element[0] = intval($element[0]);
			$element[1] = intval($element[1]);
			$factory[$element[0]][$element[1]] = $value;
		}else{
			$element = intval($element);
			$factory[$element] = $value;
		}
		
		$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);
	}
	
	$json = json_encode(array("data"=>$factory));
	echo $json;
?>