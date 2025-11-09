<?php require_once("../core/all_includes.php"); ?>
<?php require_once("form_functions.php"); ?>
<?php ob_start(); ?>

<?php
	if(!$new_session->is_logged_in()){
		$new_session->unset_loggedInUser();
		redirect_to("user.php");
	}
	
	$storeImg_obj;


	if(isset($_REQUEST['create_register'])){
		$sql_1 = " select * from members ";
		$query_1 = $database->all_Queries($sql_1);
		$num_1 = $database->get_numOFrows($query_1);
		
		// Table Name
		$type = $_REQUEST['type'];
		// Current Date
		$timestamp = strftime("%Y-%m-%d", time());
		$ids = array();
		$count=0;
		for($i=0; $i<=$num_1; $i++){
			@$sql_2 = " select * from members where id={$_REQUEST['values_'.$i]} ";
			$query_2 = $database->all_Queries($sql_2);
			while(@$records = $database->get_associativeResults($query_2)){
				$count++;
				//$nameTitle = array("gender"=>$records['gender'], "title"=>$records['title'], "firstname"=>$records['firstname'], "othernames"=>$records['othernames'], "lastname"=>$records['lastname']);
				//$names[] = title_andName($nameTitle);
				$ids[] = $records['id'];
			}
			//echo @$_REQUEST['values_'.$i]."<br />";
		}
		$new_register->date = $timestamp;
		$new_register->type = $type;
		$new_register->attendance = $count;
		if($new_register->create()){
			/*$register_name = $new_register::$new_id."_";
			$register_name .= $timestamp."_";
			$register_name .= $type;
			$register_name .= ".txt";*/
			$thisName = $new_register->compose_name($new_register::$new_id, $timestamp, $type);
			
			if(log_file($thisName, $timestamp, $ids, $directory="attendees")){
				$success_mess = "The Register was successfully created.";
				$mess_type = successANDfailed_messages($success_mess, $failed_mess="");
			}else{
				$misceObjs->combine_messages(successANDfailed_messages($success_mess="", $err_mess="Something must have gone wrong."));
				$misceObjs->combine_messages(successANDfailed_messages($success_mess="", $err_mess="This process has failed."));
				$mess_type = $misceObjs->combine_all_messages;
			}
			$new_session->message($mess_type);
			redirect_to($_SERVER['PHP_SELF']."?sm=true");
		}
	}
	
	if(isset($_REQUEST['remove_reg'])){
		$thisId = $_REQUEST['remove_reg'];
		$reg_rec = $new_register->find_by_id($thisId, $field_name="id");
		$thisName = $new_register->compose_name($reg_rec->id, $reg_rec->date, $reg_rec->type);
		if(remove_file($thisName, $directory="attendees")){
			$reg_rec->delete($thisId, $db_field="id", $multiple=false);
			$success_mess = "This Register has been removed.";
			$mess_type = successANDfailed_messages($success_mess, $failed_mess="");
		}else{
			$misceObjs->combine_messages(successANDfailed_messages($success_mess="", $err_mess="Something must have gone wrong."));
			$misceObjs->combine_messages(successANDfailed_messages($success_mess="", $err_mess="This process has failed."));
			$mess_type = $misceObjs->combine_all_messages;
		}
		$new_session->message($mess_type);
		redirect_to($_SERVER['PHP_SELF']."?sm=true");
	}
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, $field_name="id");
	
	$storeImg_obj = $new_img->find_by_id($new_session->user_id, $field_name="member_id");
	$storeImg_obj->images_location($largeImg_loc="", $smallImg_loc="");
	$thisSmall_img		= $storeImg_obj->small_image_location;
	$thisBig_img		= $storeImg_obj->large_image_location;


	require_once("_layouts/header.php");
?>
        
        <div id="content-register">
        	<h3 style="width: 400px; float: left;">The Register page: <a href="index.php" style="padding: 15px;">Finish this process</a></h3>
            
            <span style="float: right; margin-right: 15px;">Mode: <label class="radioLarge">
            	<input type="radio" class="register-mode" name="register-mode" value="start" checked />Start
            </label>
            <label class="radioLarge">
            	<input type="radio" class="register-mode" name="register-mode" value="view" />View
            </label></span>
            <br style="clear: both;" />
        	<div id="register-by" class="start">
            	<a href="#" class="ministries">Ministries</a>
                <a href="#" class="groups">Group</a>
                <a href="#" class="cells">Cells</a>
                <a href="#" class="general">General</a>
            </div>
            <div id="ministries" class="link-tabs">
            	<a href="#" id="min_children">Children</a>
                <a href="#" id="min_youth">Youth</a>
                <a href="#" id="min_women">Women</a>
                <a href="#" id="min_men">Men</a>
                <a href="#" id="min_evangelism">Evangelism</a>
            </div>
            <div id="groups" class="link-tabs">
            	<a href="#" id="group_1">One (1)</a>
                <a href="#" id="group_2">Two (2)</a>
                <a href="#" id="group_3">Three (3)</a>
                <a href="#" id="group_4">Four (4)</a>
            </div>
            <div id="cells" class="link-tabs">
            	<a href="#">Host 1</a>
                <a href="#">Host 2</a>
                <a href="#">Host 3</a>
                <a href="#">Host 4</a>
                <a href="#">Host 5</a>
            </div>
            
            <div id="show-list"></div>
        </div>
        
        <?php require_once("_layouts/footer.php"); ?>