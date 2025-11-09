<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	prep_page(2);
	
	$storeImg_obj;
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");
	
	
	back_links("index.php", "", "", "");
?>
        
        <div id="all-content">
            <div id="view-type">
                <label class="radioLarge-2">
                    <input type="radio" class="view-state ordinary" name="view-state" value=1 checked /> View As List
                </label>
                <label class="radioLarge-2">
                    <input type="radio" class="view-state ordinary" name="view-state" value=0 /> View As Text
                </label>
			</div>
            <div id="view-as-text"></div>
            <section>
            <div id="log-funcs">
            	<?php if($new_session->user_id == 1 || $new_session->admin == 1 && $new_session->is_logged_in()){ ?>
                <label class='checkboxLarge clear-all-history' style="display: none;" title='Remove all records..'>
                    <input type='checkbox' />
                    <span class='pos_norm'></span>
                </label>
                <a id="clear-log" class="play-loader-shorter" style="display: none;" href="#">Clear this user history</a>
                <?php } ?>
                <!--<a id="print-log" href="print_page.php" target="_blank" onClick="savePrint_content('show-logs', '<?php //echo "Print User Activity History"; ?>', '<?php //echo "true"; ?>')">Print</a>-->
            </div>
            
        	<div id="user-history"></div>
            
            <div id="log-funcs">
            	<?php if($new_session->user_id == 1 || $new_session->admin == 1 && $new_session->is_logged_in()){ ?>
                <a id="clear-log" class="play-loader-shorter" style="display: none;" href="#">Clear this user history</a>
                <?php } ?>
                <!--<a id="print-log" href="print_page.php" target="_blank" onClick="savePrint_content('show-logs', '<?php //echo "Print User Activity History"; ?>', '<?php //echo "true"; ?>')">Print</a>-->
            </div>
            </section>
        </div>
        
        <?php require_once("_layouts/footer.php"); ?>