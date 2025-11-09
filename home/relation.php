<?php require_once("../core/all_includes.php"); ?>

<?php
	if (!$new_session->allow_relationshipManager()) {
		redirect_to("index.php");
	}
?>

<?php
	$new_session->access_displayMemberManager();
	//echo $new_session->get_lastname;
	$on_id = $_GET['on_id'];
	
	$storeImg_obj;
	
	$mem_rec = $new_member->find_by_id($on_id, "id");
	
	$img_rec = $new_img->find_by_id($on_id, "member_id");
	//$storeImg_obj->images_location($largeImg_loc="", $smallImg_loc="");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");
?>
        
        <div id="img_info">
            	<h3>Relationship Status. <em>People you may know.</em></h3>
                <p>If you're related to anyone in the church, find them &amp; tick the checkbox to establish a relationship.<p>
                <p>If the checkbox is already ticked, that means they already found you &amp; has established one with you.</p>
                <p>Untick to clear relationship<em>(If you think it was a mistake.)</em>.</p>
		</div>
                
        <div id="all-content">
        	<br /><br />
        	<div style="margin: 0 20px;">
                <a class="play-loader-shorter" href="display_member.php?on_id=<?php echo $on_id; ?>" style="display: block; margin-bottom: 15px; padding: 15px;">I'm done with this process, send me out.</a>
                <?php if(empty($new_session->get_lastname)){ ?>
                <label class="checkboxLarge">
                    <input type="checkbox" id="relation" value="<?php echo $on_id; ?>" />
                    <span class="pos_norm"></span>
                </label>
                <span>Show names of those you're already related to.</span>
                <?php } ?>
                
                <input type="hidden" id="on_member" name="on_thisID" value="<?php echo $on_id; ?>" />
                <input type="hidden" id="get_lnameSugg" name="suggested_Lname" value="<?php if(!empty($new_session->get_lastname)){ echo $new_session->get_lastname; } ?>" />
                <?php
                    //if(!empty($new_session->get_lastname)){
                        echo "<div id=\"suggested_Lname\"></div>";
                    //}
                ?>
                
                <input type="text" id="general_Lname_search" class="txt-fieldsLong" name="rel_search" placeholder="Type in the Lastnames of those you know." oninput="this.className = 'txt-fieldsLong'" autofocus />
                <div id="general_Lname"></div>
            </div>
        </div>
        
        <?php require_once("_layouts/footer.php"); ?>