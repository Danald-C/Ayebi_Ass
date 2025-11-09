<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	
	if(isset($_GET['request_disp'])){
		$new_session->access_displayMemberManager();
		$new_session->return_page(array("all_attendance_2.php", ""));
		redirect_to("display_member.php?on_id=".$_GET['on_id']);
	}else{
		$new_session->unset_returnPage();
	}
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;
	
	#	###############################
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	require_once("_layouts/header.php");
	#	###############################
?>
    
<?php
	notes_keeping();
	
	back_links("all_attendance.php", "open-book", "index.php", "from-att");
?>
	
	<div id="all-content">
		<article id="all-attendance-2">
			<?php
				# We will hide this when about to add new or update existing attendance to avoid switching of tabs.
				//$disable_1 = (isset($update)) ? true : false;
				$disable_1 = false;
				list_and_search($disable_1, $disable_1);
			?>
			
			<h3>Click to Expand</h3>
			<section id="one">
				<ul>
					<li id="one">
						Show <input type="number" style="width: 80px;" class="txt-fieldsShort" min=1 value="1" /> <span></span> of Attendance.
						<!-- <a href="#">Go</a> -->
					</li>
					<li id="two" class="select-2-container">
						Ending On: &nbsp;&nbsp;&nbsp;
						<select id="one">
							<?php
								echo "<option>".date("Y")."</option>";
							?>
						</select>
						<select id="two">
						<?php
							$mnth_names = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
							
							for($i=0; $i<12; $i++){
								echo "<option value=".($i+1).">{$mnth_names[$i]}</option>";
							}
						?>
						</select>
						<a href="#">Go</a>
					</li>
				<br style="clear: both;" />
				</ul>
			</section>
			<section id="two"></section>
			<section id="three"></section>
			<section id="four"></section>
		</article>
	</div>
    	
    <?php require_once("_layouts/footer.php"); ?>