<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	prep_page(2);
	
	if(!$new_session->grantAll_data()){
		$new_session->requestAll_data();
		saveMember_list_data(true); // Download all member data
		offedMember_list_data(true);
	}
	
	if(isset($_GET['request_disp'])){		
		$new_session->access_displayMemberManager();
		$new_session->return_page(array("activate_members.php", ""));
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
	//back_links($_SERVER['PHP_SELF'], "action=close", "", "");
	//list_and_search(false, false);
	search_only(false);
?>
        
        <div id="all-content">
        	<p style="margin: 10px;">Inactive/Backslided Members.. <strong>Go To:</strong> <a href="all_members.php" class="play-loader-infinite dotted-link">Active/Permanent Members</a></p>
            <ul class="mem-controls-3">
                <li id="tick-mode" title="Tick to select.">
                    <label class="checkboxLarge">
                        <input type="checkbox" value="select_mode" />
                        <span class="pos_norm"></span>
                    </label>
                    <span>Select Mode</span>
                </li>
                <li id="mem-status">
                    <span id="0"><a href="#"></a></span>
                    <span id="2"><a href="#"></a></span>
                </li>
                <li>
                    <a id="export-excel-3" class="play-loader-shorter dotted-link" href="#">Save This List</a>
                </li>
                <li>
                    <a id="save-all-profile-3" class="play-loader-shorter dotted-link" href="#">Save As Profile</a>
                </li>
            </ul>
             <ul class="mem-controls-3">
				<li class="list-number">Number: <strong style="color: #000;"></strong></li>
                <li id="clear-tools-2" title="Check/Uncheck All.." style="padding: 5px 10px;">
                    <label class="checkboxLarge">
                        <input type="checkbox" value="select_mode" />
                        <span class="pos_norm"></span>
                    </label>
                    <span>All</span>
                </li>
                <li class="user-controls other" style="display: none; margin-left: 15px;">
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
                <li class="user-controls" style="display: none;">
                	<?php
						if($new_session->user_id == 1 || $new_session->su == 1){
					?>
							<a href="#" id="turn-on-mems" class="dotted-link play-loader-infinite">Activate</a>
							<a href="#" id="remove-mems" class="dotted-link play-loader-infinite">Remove</a>
					<?php } ?>
					<a href="#" id="exit-grp" class="play-loader-infinite" style="color: red; display: none; padding: 10px; border: 1px solid red;">Exit Group</a>
                </li>
				<!-- <li id="debug" class="list-number"></li> -->
                
				<br style="clear: both;" />
            </ul>
            <br style="clear: both;" />
            <div id="inactive-members"></div>
        </div>
        
        <?php require_once("_layouts/footer.php"); ?>