<?php require_once("../core/all_includes.php"); ?>
<?php require_once("../core/ajax/mixed_obj_funcs.php"); ?>

<?php
	if (!$new_session->allow_imgManager() && !isset($_REQUEST['registerForm'])) {
		redirect_to("index.php");
	}else{
		$new_session->access_imgManager();
	}
?>
<?php
	
	$on_id = @$_GET['on_id'];
	
	
	$storelarge_width;
	$storelarge_height;
	
	$thisLarge_img;
	$get_img;
       
	$obj_req = "";
	if(isset($_REQUEST['obj-call'])){
		$obj_req .= "obj-call=".$_REQUEST['obj-call'];
		$obj_req .= "&fld=".$_REQUEST['fld']."&";
	}
	if(isset($_REQUEST['file-call'])){
		$obj_req .= "file-call=".$_REQUEST['file-call']."&";
	}
	$dir = array("v", "engine");
	$u_h_dir = array($dir, "user_history.json"); // User History
	
	
	$thisU = $new_member->find_by_id($new_session->user_id, "id");
	if(isset($_REQUEST['upload_img'])){
		$remove_oldFile = true;
		$composeSys_name = true;
	}elseif(isset($_GET['ready2crop'])){
		$remove_oldFile = false;
		$composeSys_name = true;
	}else{
		$remove_oldFile = false;
		$composeSys_name = false;
	}
	//$call_type = true; // true database object, false json file object
	$call_type = 1; // true database object, false json file object
	if(isset($_REQUEST['file-call'])){
		$factory_file = array($dir, $_REQUEST['file-call'].".json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$field[] = array(0, 9, 10, 3, 4, 13);
		$field[] = array();
		$arr = array($field[0], $factory); // Array object & indexes
		$misceObjs->images_name($composeSys_name, $remove_oldFile, $arr);
		$img_rec = $misceObjs;
		//echo $img_rec->get_dir_1.DS;
		$field[1] = array($img_rec->get_dir_1, $_REQUEST['file-call'].".json");
		//$call_type = false;
		$call_type = 0;
	}else{
		if(isset($on_id)){
			$thisId = $on_id;
			if(isset($_REQUEST['obj-call'])){
				$obj = $_REQUEST['obj-call'];
				$field = $_REQUEST['fld'];
				$img_rec = $$obj->find_by_id($thisId, "id");
				$img_rec->images_name($composeSys_name, $remove_oldFile, array());
			}else{
				//$field = "member_id";
				$field = "id";
				$img_rec = $new_img->find_by_id($thisId, "member_id");
				$mem_rec = $new_member->find_by_id($thisId, "id");
			}
		}
	}
	
	$mode_call = ($call_type == 1) ? "&on_id=".$thisId : "";
	
	$page;
	$loc = array();
	$loc[] = "sm=true";
	//$loc[] = ($call_type) ? "on_id=".$thisId : "";
	$loc[] = ($call_type == 1) ? "on_id=".$thisId : "";
	if(@$new_session->page_name[0] != ""){
		if($new_session->page_name[0] == "system.php"){
			$loc[] = "user";
		}
		$page = $new_session->page_name[0];
	}else{
		$page = "display_member.php";
	}
	
	if(isset($_REQUEST['registerForm'])){
		if(mem_data_processor(true)){
			if(isset($_REQUEST['suggested_lname'])){
				$new_session->get_relation($_POST['suggested_lname']);
			}
			// ***	KEEPING LOG	***	//
			$newMem = $new_member->find_by_id($new_member->inserted_memberID, "id");
			
			$content = $thisU->full_name_1(array())." added a new member called ";
			$content .= $newMem->full_name_1(array())." on ";
			$history = $misceObjs->save_userHistory($content, $thisU->id);
			
			foreach($new_member::$success as $img_succ_mess){
				$misceObjs->combine_messages(successANDfailed_messages($img_succ_mess, ""));
			}
			foreach($new_member::$errors as $img_err_mess){
				$misceObjs->combine_messages(successANDfailed_messages("", $img_err_mess));
			}
			$new_session->message($misceObjs->combine_all_messages);
			$new_id = "&on_id=".$new_member->inserted_memberID;
			$new_image = (isset($_REQUEST['new_image'])) ? $_REQUEST['new_image'] : "no";
					saveMember_list_data(false); // Remove all member data
					saveMember_list_data(true); // Download all member data
			redirect_to($_SERVER['PHP_SELF']."?add-now=".$new_image.$new_id."&sm=true");
		}
	}
	
	if(isset($_REQUEST['upload_img'])){
		$file = $_FILES['img'];
		// After page reloads we loose $file so save it into session
		//$new_session->multiple_values($file);
		
		$img_parent->receive_file($file);
		$validate_img = $img_parent->validate_image($img_parent->get_extension());
		//echo "Prep file";
		//echo "<br />";
		if($validate_img){
			//print_r($field);
			// If any exists, remove before adding another.
			$img_parent->remove_image($field, $img_rec, $call_type);
			$img_parent->add_image($field, $call_type);
			if(!isset($_REQUEST['obj-call']) && !isset($_REQUEST['file-call'])){
				$new_session->randomNum();
			}
			
			// All success messages.
			foreach($img_rec::$success as $img_succ_mess){
				$misceObjs->combine_messages(successANDfailed_messages($img_succ_mess, ""));
			}
			// All failed messages.
			foreach($img_rec::$errors as $img_err_mess){
				$misceObjs->combine_messages(successANDfailed_messages("", $img_err_mess));
			}
			$new_session->message($misceObjs->combine_all_messages);
			//redirect_to($_SERVER['PHP_SELF']."?".$obj_req."ready2crop".($call_type ? "&on_id=".$thisId : ""));
			redirect_to($_SERVER['PHP_SELF']."?".$obj_req."ready2crop".$mode_call);
		}else{
			foreach($img_rec::$errors as $img_err_mess){
				$misceObjs->combine_messages(successANDfailed_messages("", $img_err_mess));
			}
			$new_session->message($misceObjs->combine_all_messages);
			//redirect_to($_SERVER['PHP_SELF']."?".$obj_req."sm=true".($call_type ? "&on_id={$thisId}" : "")."&add-now=yes");
			redirect_to($_SERVER['PHP_SELF']."?".$obj_req."sm=true".$mode_call."&add-now=yes");
		}
	}
	
	if(isset($_GET['ready2crop'])){
		if(isset($thisId)){
			if(!isset($_REQUEST['obj-call']) && !isset($_REQUEST['file-call'])){
				$img_rec->images_name($new_session->new_randomNum);
			}
		}
		if(isset($thisId) || isset($_REQUEST['file-call'])){
			$img_parent->init_cropping($field, $call_type);
			$img_parent->crop_largeImg();
			
			$storelarge_width	= $img_parent->getWidth();
			$storelarge_height	= $img_parent->getHeight();
		}
	}
	
	
	if(!isset($_REQUEST['obj-call']) && !isset($_REQUEST['file-call'])){
		if(isset($_GET['cropping_complete'])){
			// ***	KEEPING LOG	***	//
			$content = $thisU->full_name_1(array())." assigned a profile picture to ";
			$content .= $mem_rec->full_name_1(array())." on ";
			$history = $misceObjs->save_userHistory($content, $thisU->id);
		}
	}
	
	//$storeImg_obj->images_location("", "");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2	= "";
	if(file_exists($img_parent->small_image_location)){
		$smallImg_2	= $img_parent->small_image_location;
	}
	$largeImg_2	= $img_parent->large_image_location;
	
	
	if(isset($_GET['cropping_complete'])){
		$plug_par = PLUGINS_FOLDER.DS."_profileImages".DS;
		$file_name = $plug_par."original".DS.$img_rec->file_name;
		$large_name = $plug_par."cropped".DS.$img_rec->large_image_name;
		$small_name = $plug_par."cropped".DS.$img_rec->small_image_name;
		/* copy($img_parent->file_name_location, $file_name);
		copy($img_parent->large_image_location, $large_name);
		copy($img_parent->small_image_location, $small_name); */
		
		$misceObjs->do_copy_f($img_parent->file_name_location, $file_name);
		$misceObjs->do_copy_f($img_parent->large_image_location, $large_name);
		$misceObjs->do_copy_f($img_parent->small_image_location, $small_name);
	}
	
	if(isset($_REQUEST['removeImg'])){
		if(!isset($_REQUEST['obj-call']) && !isset($_REQUEST['file-call'])){
			// ***	KEEPING LOG	***	//
			$content = $thisU->full_name_1(array())." removed a profile picture belonging to ";
			$content .= $mem_rec->full_name_1(array())." on ";
			$history = $misceObjs->save_userHistory($content, $thisU->id);
			//$new_session->unsetCurr_id();
			$new_session->unsetNew_randomNum();
		}
		
		$img_parent->remove_image($field, $img_rec, $call_type);
		//redirect_to($_SERVER['PHP_SELF']."?".$obj_req."add-now=yes".($call_type ? "&on_id=".$thisId : ""));
		redirect_to($_SERVER['PHP_SELF']."?".$obj_req."add-now=yes".$mode_call);
	}


	require_once("_layouts/header.php");
	
	if(isset($_GET['complete_reg'])){
		if($_GET['add_relation'] == "yes"){
			$new_session->unset_imgManager();
			$new_session->access_relationshipManager();
			//redirect_to("relation.php?request_relation".($call_type ? "&on_id=".$thisId : ""));
			redirect_to("relation.php?request_relation".$mode_call);
		}else{
			$new_session->unsetCurr_id();
			$new_session->unset_lastname();
			$new_session->unset_imgManager();
			if($page == "display_member.php"){
				$new_session->return_page(array("all_members.php", ""));
				$new_session->access_displayMemberManager();
			}
			
			$thisMess = successANDfailed_messages("This process has completed successfully.", "");
			$new_session->message($thisMess);
			//redirect_to($page."?sm=true&on_id=".$thisId);
			redirect_to(form_url($page, $loc));
		}
	}
?>
        
<div id="content-addPP">
    <?php
        if(isset($_GET['cropping_complete'])){
	?>
            <div id="img_proceedORdecline">
                <!-- <a href="<?php //echo $_SERVER['PHP_SELF']."?".$obj_req."removeImg".($call_type ? "&on_id=".$thisId : ""); ?>">Remove this image</a>&nbsp;|&nbsp; -->
                <a href="<?php echo $_SERVER['PHP_SELF']."?".$obj_req."removeImg".$mode_call; ?>">Remove this image</a>&nbsp;|&nbsp;
                <!-- <a href="<?php //echo $_SERVER['PHP_SELF']."?".$obj_req."add-now=no".($call_type ? "&on_id=".$thisId : ""); ?>">Finish this process</a> -->
                <a href="<?php echo $_SERVER['PHP_SELF']."?".$obj_req."add-now=no".$mode_call; ?>">Finish this process</a>
            </div>
            <!--<div id="img_info">
                <h3>Saving your profile image.</h3>
                <p>Your profile picture has been saved.</p>
                <p>If you're satisfied with your saved picture, then <strong>finish</strong>, or <strong>remove</strong> it.</p>
                <em>The <strong>remove</strong> will send you back to upload again or skip &amp; come back later.</em>
            </div>-->
            
            <!--When we've already cropped.-->
            <div id="large_image" class="large_image">
                <img src="<?php echo $largeImg_2; ?>" id="select_smallImg" width="<?php echo $img_parent->getWidth(); ?>" height="<?php echo $img_parent->getHeight(); ?>" />
            </div>
            <?php
        }
		
        if(isset($_GET['ready2crop'])){
            ?>
            <div id="img_info">
                <h3>Adding a profile image.</h3>
                <p>Click &amp; drag on the image below to make a selection.</p>
                <p>Make sure the selection covers your face.</p>
                <p>You can use the small image box on the heading area <em>(above)</em> to inspect the selection you've made.</p>
                <p>You can also move your selection by clicking &amp; dragging.</p>
                <p>Click on the <strong>Save Small Image</strong> button beneath the image below to <strong>save</strong> your selection.</p>
                <em>The selection you'll make will be saved as your custom picture.</em><br />
                <em>The <strong>white</strong> transparent color on the center of the image is the size guide.</em>
            </div>
            When we're about to crop
            <div id="large_image" class="large_image">
                <img src="<?php echo $largeImg_2; ?>" id="select_smallImg" width="<?php echo $img_parent->getWidth(); ?>" height="<?php echo $img_parent->getHeight(); ?>" />
                <!--The drawing guide-->
                <span></span>
            </div>
            <?php
				// Get the new coordinates to crop the image.
				$x1 = @$_POST["x1"];
				$y1 = @$_POST["y1"];
				$x2 = @$_POST["x2"];
				$y2 = @$_POST["y2"];
				$w = @$_POST["w"];
				$h = @$_POST["h"];
				if(isset($_GET['croppingIn_progress']) && strlen($largeImg_2)>0){
					$img_parent->crop_smallImg($w, $h, $x1, $y1, $smallImg_2, $largeImg_2);
					if(!isset($_REQUEST['obj-call']) && !isset($_REQUEST['file-call'])){
						// Unset new random number after using it.
						$new_session->unsetNew_randomNum();
					}
					//redirect_to($_SERVER['PHP_SELF']."?".$obj_req."cropping_complete&sm=true".($call_type ? "&on_id=".$thisId : ""));
					redirect_to($_SERVER['PHP_SELF']."?".$obj_req."cropping_complete&sm=true".$mode_call);
				}
            ?>
            <!-- <form method="post" style="background: #fff; width: 800px; margin: 10px auto; padding: 10px 0;" action="<?php //echo $_SERVER['PHP_SELF']."?".$obj_req."ready2crop".($call_type ? "&on_id=".$thisId : "")."&croppingIn_progress"; ?>"> -->
            <form method="post" style="background: #fff; width: 800px; margin: 10px auto; padding: 10px 0;" action="<?php echo $_SERVER['PHP_SELF']."?".$obj_req."ready2crop".$mode_call."&croppingIn_progress"; ?>">
                <input type="hidden" name="x1" value="" id="x1" />
                <input type="hidden" name="y1" value="" id="y1" />
                <input type="hidden" name="x2" value="" id="x2" />
                <input type="hidden" name="y2" value="" id="y2" />
                <input type="hidden" name="w" value="" id="w" />
                <input type="hidden" name="h" value="" id="h" />
                <input type="submit" class="save_smallImg" value="Save Small Image" />
            </form>
            <?php
        }else{
            if(isset($_REQUEST['add-now'])){
                if($_REQUEST['add-now'] == "yes"){
                ?>
                <!-- <form method="post" style="background: #fff; width: 760px; font-size: 1.2em; margin: 20px auto; padding: 20px;" action="<?php //echo $_SERVER['PHP_SELF']."?".$obj_req."upload_img".($call_type ? "&on_id=".$thisId : ""); ?>" enctype="multipart/form-data"> -->
                <form method="post" style="background: #fff; width: 760px; font-size: 1.2em; margin: 20px auto; padding: 20px;" action="<?php echo $_SERVER['PHP_SELF']."?".$obj_req."upload_img".$mode_call; ?>" enctype="multipart/form-data">
                    <p>Click to choose an image for upload or 
                        <!-- <a href="<?php //echo $_SERVER['PHP_SELF']."?".$obj_req; ?>add-now=no<?php //echo ($call_type ? "&on_id=".$thisId : ""); ?>">just finish <em>(&amp; come back later)</em></a>. -->
                        <a href="<?php echo $_SERVER['PHP_SELF']."?".$obj_req; ?>add-now=no<?php echo $mode_call; ?>">just finish <em>(&amp; come back later)</em></a>.
                    </p>
                    <div style="width: 600px; margin: 0 auto;">
                        <label class="file_appearance" title="Click here to select an image.">
                            <input type="file" name="img" />
                            <br style="clear: both;" />
                        </label>
                        <div class="file_btn">
                            <input type="submit" class="uploadPP_Submit" />
                            <span class="uploadPP_SubmitBG">Upload</span>
                        </div>
                    </div>
                    <br style="clear: both;" />
                </form>
				<?php
					if($img_rec->img_available == 1){
				?>
						<!-- <a href="<?php //echo $_SERVER['PHP_SELF']."?".$obj_req."removeImg".($call_type ? "&on_id=".$thisId : ""); ?>" class="dotted-link">Remove Profile Picture.</a> -->
						<a href="<?php echo $_SERVER['PHP_SELF']."?".$obj_req."removeImg".$mode_call; ?>" class="dotted-link">Remove Profile Picture.</a>
                <?php
					}
                }else{
                    $new_session->unsetCurr_id();
                    $new_session->unsetNew_randomNum();
                    $finish = (!empty($new_session->get_lastname)) ? "yes" : "no";
					//$new_session->unset_lastname();
                    //redirect_to($_SERVER['PHP_SELF']."?".$obj_req."complete_reg".($call_type ? "&on_id={$thisId}" : "")."&add_relation=".$finish);
                    redirect_to($_SERVER['PHP_SELF']."?".$obj_req."complete_reg".$mode_call."&add_relation=".$finish);
                }
            }
        }
    ?>
</div>
    
        
        
<?php require_once("_layouts/footer.php"); ?>	
        
<script>
	$("input[type=submit], a").on("click", function(){
		$("#loader").css("display", "block");
	});
</script>
<script type="text/javascript" src="_js/imgAreaSelect_plugins/jquery-pack.js"></script>
<script type="text/javascript" src="_js/imgAreaSelect_plugins/jquery.imgareaselect.min.js"></script>
<script>
	// On first page of selection, selection disfunctions
	// so, refresh page to fix.
	/*window.onload = function(){
		if(!window.location.hash){
			window.location = window.location + '#loaded';
			window.location.reload();
		}
	}*/
	function make_selection(image, selection){
		var scaleX = <?php echo $img_parent->small_imageWidth; ?> / selection.width;
		var scaleY = <?php echo $img_parent->small_imageHeight; ?> / selection.height;
		
		$("#small_image img").css(
			{ width: Math.round(scaleX * <?php echo $storelarge_width; ?>)+'px', height: Math.round(scaleY * <?php echo $storelarge_height; ?>)+'px', marginLeft: '-'+Math.round(scaleX * selection.x1)+'px', marginTop: '-'+Math.round(scaleY * selection.y1)+'px' }
		);
		
		// Call the inputs & grab their x&y values directly into
		// selection object created in the imgAreaSelect()
		$('#x1').val(selection.x1);
		$('#y1').val(selection.y1);
		$('#x2').val(selection.x2);
		$('#y2').val(selection.y2);
		$('#w').val(selection.width);
		$('#h').val(selection.height);
	}

	$(document).ready(function () { 
		$('.save_smallImg').click(function() {
			var x1 = $('#x1').val();
			var y1 = $('#y1').val();
			var x2 = $('#x2').val();
			var y2 = $('#y2').val();
			var w = $('#w').val();
			var h = $('#h').val();
			if(x1=="" || y1=="" || x2=="" || y2=="" || w=="" || h==""){
				alert("You must make a selection first");
				return false;
			}else{
				return true;
			}
		});
	}); 

	$(document).ready(function () {
		$('#select_smallImg').imgAreaSelect({ aspectRatio: '1:<?php echo $img_parent->small_imageHeight/$img_parent->small_imageWidth;?>', maxWidth: '<?php echo $img_parent->selection_size; ?>', maxHeight: '<?php echo $img_parent->selection_size; ?>', onSelectChange: make_selection }); 
	});
</script>