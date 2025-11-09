<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	prep_page(2);
	
	if(isset($_GET['request_disp'])){		
		$new_session->access_displayMemberManager();
		$new_session->return_page(array("user_manager.php", ""));
		redirect_to("display_member.php?on_id=".$_GET['on_id']);
	}else{
		$new_session->unset_returnPage();
	}
	
	if(isset($_GET['request-change'])){
		$new_session->return_page(array("user_manager", ""));
		redirect_to("user.php?request-change&on_id=".$_GET['on_id']);
	}
	
	$storeImg_obj;
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, $field_name="id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, $field_name="member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");
	
	back_links("index.php", "", "", "");
?>
        
        <div id="all-content">
        	<div id="user-manager">
            	<div id="list-mode-menu">View By:
					<label class="radioLarge-2">
                        <input type="radio" class="ordinary" name="memList_mode" value="users" checked />All
                    </label>
                    <label class="radioLarge-2">
                        <input type="radio" class="ordinary" name="memList_mode" value="su" />Super Users
                    </label>
                    <label class="radioLarge-2">
                        <input type="radio" class="ordinary" name="memList_mode" value="non_su" />Users
                    </label>
                </div>
            </div>
            <div id="show-users" uid="<?php echo $new_session->user_id; ?>" aId="<?php echo $new_session->admin; ?>" suId="<?php echo $new_session->su; ?>"></div>
            <br style="clear: both;" />
        </div>
        
        <?php require_once("_layouts/footer.php"); ?>