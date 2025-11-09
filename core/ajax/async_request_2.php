<?php require_once("../all_includes.php"); ?>

<?php
	//$valid_email = @mysqli_real_escape_string(htmlentities($_POST['valid_email']));
	$valid_email = @htmlentities($_POST['valid_email']);
	$response;
	if(isset($valid_email)){
		validate_email($valid_email);
	}
	
	function validate_email($email){
		global $response;
		if(!empty($email)){
			if(filter_var($email, FILTER_VALIDATE_EMAIL) === false){
				$response = false;
			}else{
				$response = true;
			}
		}
	}
	$json = json_encode(array("resp"=>$response));
	echo $json;
?>