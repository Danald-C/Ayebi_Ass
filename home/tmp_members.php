<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	
	if(isset($_GET['req-mems-man'])){
		if (!$new_session->grantAll_data()) {
			saveMember_list_data(false); // Download all member data
			offedMember_list_data(false); // Download all member data
		}
		
		redirect_to("index.php?page=all_members&req-data");
	}
	
	$tmp_mems_file = array("attendance", "tmp_members.json");
	$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
	
	$this_data = array();
	$edit_mode = false;
	if(isset($_GET['update-tmp-mem'])){
		//echo "Ok we're ready to edit";
		$date = $_GET['date'];
		$index = $_GET['i'];
		$tmp_mems_arr = array(0, $date, "0_members");
		if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
			$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
			
			for($i=0; $i<count($thisTmp_mems); $i++){
				if($thisTmp_mems[$i][3] == $index){
					$this_data = $thisTmp_mems[$i];
					$edit_mode = true;
					break;
				}
			}
		}
	}
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");

	back_links("index.php", "", "", "");
?>
        
		<div id="all-content" style="position: relative;">
        	<section id="tmp-mem-exist">
            	<ul></ul>
                <div><a class="track selected" href="#">Yes, it is</a><a class="track selected" href="#">No, it isn&acute;t</a></div>
            </section>
            <section id="tmp-mem-container">
	        	<p>Temporary Member Record Page.. <strong>Go To:</strong> <a href="<?php echo $_SERVER['PHP_SELF']; ?>?req-mems-man" class="play-loader-infinite dotted-link">Member Manager</a></p>
                <div id="add-tmp-mem" uid="<?php echo $new_session->user_id; ?>" mode="<?php echo ($edit_mode) ? 1 : 0; ?>" index="<?php echo ($edit_mode) ? $this_data[3] : 0; ?>" date="<?php echo ($edit_mode) ? $this_data[1][3][0] : 0; ?>">
                	<?php
                    	echo ($edit_mode) ? "<p><span style='color: red;'span>You're currently making changes to <strong>".$this_data[0][0]." ".$this_data[0][1]." ".$this_data[0][2]."</strong></span> Or <a href='tmp_members.php'>Reset NOW</a></p>" : "";
					?>
                    <input type="text" id="fn" class="req" value="<?php echo ($edit_mode) ? $this_data[0][0] : ""; ?>" placeholder="First Name" />
                    <input type="text" id="on" value="<?php echo ($edit_mode) ? $this_data[0][1] : ""; ?>" placeholder="Middle Name" />
                    <input type="text" id="ln" class="req" value="<?php echo ($edit_mode) ? $this_data[0][2] : ""; ?>" placeholder="Last Name" />
                    <textarea placeholder="Type notes here..." style="width: 683px;"><?php echo ($edit_mode) ? $this_data[1][2] : ""; ?></textarea>
                    <input type="tel" id="num" value="<?php echo ($edit_mode) ? $this_data[1][1] : ""; ?>" placeholder="Contact number..." title="Number must be 10 or 9 digits." />
                    <label style="padding: 10px; margin: 0 10px 0 10px; border: 1px solid #ccc;">Gender:
                    <select style="width: 100px; height: 40px;">
                    	<option value="M" <?php echo ($edit_mode && $this_data[1][0] == "M") ? "selected" : ""; ?>>Male</option>
                    	<option value="F" <?php echo ($edit_mode && $this_data[1][0] == "F") ? "selected" : ""; ?>>Female</option>
                    </select>
                    </label>
                    <button type="button" id="nextBtn" class="nextBtn"><?php echo ($edit_mode) ? "Change Now" : "Save Temporary" ; ?></button>
                </div>
                <?php
                	if(isset($new_session->user_id)){
				?>
                <ul id="interactivity" style="width: 50px; padding: 15px; border: 1px solid #eee;">
                    <li class="user-controls-2 other" style="position: relative;">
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
				</ul>
                <?php
					}
				?>
                <ul id="categories">
                	<!--Handled by JavaScript-->
                </ul>
            </section>
        </div>
        
        <?php require_once("_layouts/footer.php"); ?>