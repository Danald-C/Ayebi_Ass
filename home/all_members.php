<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	
	if(isset($_GET['request_disp'])){		
		$new_session->access_displayMemberManager();
		$new_session->return_page(array("all_members.php", ""));
		redirect_to("display_member.php?on_id=".$_GET['on_id']);
	}else{
		$new_session->unset_returnPage();
	}
	
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");

	back_links("index.php", "", "", "");
?>
  

		<div id="all-content">
			<article id="all-members">
			<?php
				list_and_search(false, false);
				
				//if($new_session->user_id == 1 || $new_session->su == 1){
			?>
                <ul class="mem-controls-2">
                	<li>Members Manager Page.. <br /><strong>Go To:</strong> <a href="tmp_members.php" class="play-loader-infinite dotted-link">Temporary Members</a> <a href="activate_members.php" class="play-loader-infinite dotted-link">Inactive/Backslided Members</a></li>
                </ul>
                <ul class="mem-controls-2">
                    <li id="tick-mode" title="Tick to select.">
                        <label class="checkboxLarge">
                            <input type="checkbox" value="select_mode" />
                            <span class="pos_norm"></span>
                        </label>
	                    <span>Select Mode</span>
                    </li>
                	<li>
                    	<a id="export-excel" class="play-loader-shorter dotted-link" href="#">Save This List</a>
                    </li>
                	<li>
                    	<a id="save-all-profile" class="play-loader-shorter dotted-link" href="#">Save As Profile</a>
                    </li>
                    
                    <br style="clear: both;" />
                </ul>
            <?php
				//}
			?>
                <ul class="mem-controls-2">
                    <li class="list-number">Number: <strong style="color: #000;"></strong></li>
                    <li id="clear-tools-2" title="Check/Uncheck All.." style="padding: 5px 10px;">
                        <label class="checkboxLarge">
                            <input type="checkbox" value="select_mode" />
                            <span class="pos_norm"></span>
                        </label>
                        <span>All</span>
                    </li>
                    <li id="clear-tools-3" title="Add Selected Members To A Group.." style="display: none;">
                        <a href="#" id="grp-prompt"></a>
                        <a href="#" id="enter-grp" class="play-loader-infinite" style="color: green; display: none; padding: 10px; border: 1px solid green;">Enter Group</a>
                    </li>
                    <li class="user-controls-2 other" style="display: none; margin-left: 15px;">
                        <a href="#" style="display: inline-block;">Other:</a>
                        <ul class="extra-mem-controls">
                            <li>
                                <a href="#">WhatsApp</a>
                            </li>
                            <li uid="<?php echo $new_session->user_id; ?>">
                                <a href="#">SMS</a>
                            </li>
                            <li>
                                <a href="#">Email</a>
                            </li>
                        </ul>
                    </li>
                    <li class="user-controls-2" style="display: none;">
                        <?php
                            if($new_session->user_id == 1 || $new_session->su == 1){
                        ?>
                                <a href="#" id="turn-off-mems" class="dotted-link play-loader-infinite">Deactivate</a>
                                <a href="#" id="remove-mems" class="dotted-link play-loader-infinite">Remove</a>
                        <?php } ?>
                        <a href="#" id="exit-grp" class="play-loader-infinite" style="color: red; display: none; padding: 10px; border: 1px solid red;">Exit Group</a>
                    </li>
                    <!-- <li id="debug" class="list-number"></li> -->
                    
                    <br style="clear: both;" />
                </ul>
                
                <div id="show_members" aid=<?php echo $new_session->admin; ?> uid=<?php echo $new_session->user_id; ?>></div>
                <!--<a href="" onClick="printDiv('show_members', 'footer')">Print this list</a>-->
                <?php
                    $caption = "All Current Active Members";
                    $content = array("show_members", $caption, "true");
                ?>
                <!--<a href="print_page.php" target="_blank" onClick="savePrint_content('show_members', '<?php //echo $caption; ?>')">Print this list</a>-->
                <a href="print_page.php" target="_blank" onClick="savePrint_content('<?php echo $content; ?>', 'mem_page')">Print this list</a>
                <!--<br style="clear: both;" />-->
			</article>
        </div>        

<?php require_once("_layouts/footer.php"); ?>