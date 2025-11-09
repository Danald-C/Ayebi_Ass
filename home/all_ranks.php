<?php require_once("../core/all_includes.php"); ?>
<?php require_once("../core/ajax/mixed_obj_funcs.php"); ?>
<?php require_once("form_functions.php"); ?>

<?php
	if (!$new_session->allow_ranksManager()) {
		redirect_to("index.php");
	}
	prep_page(2);
	
	$on_id = (isset($_GET['on_id'])) ? $_GET['on_id'] : $new_session->user_id;
	
	if(isset($_GET['leave'])){
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		
		$new_session->unset_ranksManager();
		$new_session->return_page(array("all_members.php", ""));
		$new_session->access_displayMemberManager();
		redirect_to($new_session->page_name[0].".php?sm=true&on_id=".$on_id);
	}
	
	$curr_name = "";
	if(isset($_GET['rank_id'])){
		$this_rank = $new_rank->find_by_id($_GET['rank_id'], "id");
		$curr_name = $this_rank->rank;
	}
	$mode = false;
	$request = "action=new";
	if(isset($_GET['action'])){
		$message = "This ";
		if($_GET['action'] == "old" || $_GET['action'] == "edit" || $_GET['action'] == "rem"){
			if($_GET['action'] == "edit"){
				$message .= "rank [".$this_rank->rank."] was changed to [";
				$message .= $_POST['rank']."]";
			}
			if($_GET['action'] == "rem"){
				$message .= "rank [".$this_rank->rank."] was removed ";
			}
		}else{
			$this_rank = $new_rank;
			$message .= " new rank [".$_POST['rank']."], was created";
		}
		$message .= " successfully.";
		
		if($_GET['action'] == "new" || $_GET['action'] == "edit" || $_GET['action'] == "rem"){
			foreach($_POST as $key => $val){
				$this_rank->$key = $val;
				//echo $key.": ".$new_rank->$key."<br />";
			}
			if($_GET['action'] == "new"){
				$this_rank->create(false);
				if($this_rank::$mysql_call){
					$message = successANDfailed_messages($message, "");
				}else{
					$message = successANDfailed_messages("", "Something must have gone wrong.");
				}
				$action_type = 1;
			}
			if($_GET['action'] == "edit"){
				$this_rank->update("id", false);
				if($this_rank::$mysql_call){
					$message = successANDfailed_messages($message, "");
				}else{
					$message = successANDfailed_messages("", "Something must have gone wrong.");
				}
				$action_type = 2;
			}
		
			if($_GET['action'] == "rem"){
			//echo "Ok, we're here! ".$_REQUEST['rank_id'];
				$new_rank_hldr->delete($_GET['rank_id'], "rank_id", true, false);
				$new_rank->delete($_GET['rank_id'], "id", false, false);
				if($this_rank::$mysql_call){
					$message = successANDfailed_messages($message, "");
				}else{
					$message = successANDfailed_messages("", "Something must have gone wrong.");
				}
				$action_type = 3;
			}
			
			// ***	KEEPING LOG	***	//
			$thisMem = $new_member->find_by_id($new_session->user_id, "id");
			$hist_mess = "";
			if($action_type == 1){
				$hist_mess = "created a new rank/position [".$_POST['rank']."]";
			}
			if($action_type == 2){
				$hist_mess = "changed this rank [".$curr_name."] to ";
				$hist_mess .= "[".$_POST['rank']."]";
			}
			if($action_type == 3){
				$hist_mess = "removed this rank [".$curr_name."]";
			}
			$content = $thisMem->full_name_1()." ".$hist_mess." on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
			
			$new_session->message($message);
			redirect_to(form_url($_SERVER['PHP_SELF'], array("request=create", "sm=true")));
		}
		
		if($_GET['action'] == "old"){
			$mode = true;
			$request = "request=create&action=edit&rank_id=".$_GET['rank_id'];
		}
	}
	
	$storeImg_obj;
	
	$mem_rec = $new_member->find_by_id($on_id, "id");
	
	$img_rec = $new_img->find_by_id($on_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");
?>
    
<?php
	$ret = $_SERVER['PHP_SELF'];
	$ret_req = "leave";
	$ret_req .= "&on_id=".$on_id;
	/*if(isset($_GET['new-grp']) || isset($_GET['new']) || isset($_GET['old'])){
		$ret_req = "manage-group";
	}*/
	$fin = (isset($_GET['new-grp']) || isset($_GET['new']) || isset($_GET['old'])) ? "index.php" : "";
	back_links($ret, $ret_req, $fin, "");
?>

	<div id="all-content">
    	<?php
        	if($_GET['request'] == "create"){
		?>
        <article id="ranks-cont">
            <form method="post" action="<?= $_SERVER['PHP_SELF']."?".$request; ?>">
                <ul class="rank-create">
                    <li id="full-name">
                        <input type="text" title="Enter the name for the rank..." class="txt-fieldsShort" name="rank" placeholder="Rank Name.." oninput="this.className = 'txt-fieldsShort'" value="<?= ($mode) ? $this_rank->rank : ""; ?>" autofocus />
                    </li>
                    <li id="short-name">
                        <input type="text" title="What's the short form for?" class="txt-fieldsShort" name="short" placeholder="Short for [Name Here].." oninput="this.className = 'txt-fieldsShort'" value="<?= ($mode) ? $this_rank->short : ""; ?>" />
                    </li>
                    <li id="prepend" style="width: 300px;">
                        <div>Prepend</div>
                        <div>
                            <label class="radioLarge-2">
                                <input type="radio" class="ordinary" name="prepend" value=0 checked />No
                            </label>
                            <label class="radioLarge-2">
                                <input type="radio" class="ordinary" name="prepend" value=1 <?= ($mode && $this_rank->prepend == 1) ? "checked" : ""; ?> />Yes
                            </label>
                        </div>
                        <span>Do you want a title to come before their names? If yes, <strong>Short Field</strong> cannot be left empty.</span>
                    </li>
                    <br style="clear: both;" />
                </ul>
                <ul class="rank-create">
                    <li>Only For: 
                        <select name="gender">
                            <option value="M" <?= ($mode && $this_rank->gender == "M") ? "selected" : ""; ?>>MALE</option>
                            <option value="F" <?= ($mode && $this_rank->gender == "F") ? "selected" : ""; ?>>FEMALE</option>
                            <option value="B" <?= ($mode && $this_rank->gender == "B") ? "selected" : ""; ?>>BOTH</option>
                        </select>
                        <span>Specify gender/sex for this rank.</span>
                    </li>
                    <li style="width: 300px;">
                        <div>Strict Mode</div>
                        <div>
                            <label class="radioLarge-2">
                                <input type="radio" class="ordinary" name="strict_mode" value=0 checked />No
                            </label>
                            <label class="radioLarge-2">
                                <input type="radio" class="ordinary" name="strict_mode" value=1 <?= ($mode && $this_rank->strict_mode == 1) ? "checked" : ""; ?> />Yes
                            </label>
                        </div>
                        <span>Under each group &amp; the entire congregation, should this rank be assigned just once? If yes, under all of the mentioned groups a single person will occupy this rank.</span>
                    </li>
                    <br style="clear: both;" />
                </ul>
                <input type="submit" id="ranks-btn" class="nextBtn" value="<?= ($mode) ? "Change" : "Add"; ?>" />
                <?php
                    if($mode){
                        echo "<a class='play-loader-infinite' href='".$_SERVER['PHP_SELF']."?request=create'>Cancel</a>";
                    }
                ?>
                <p id="caution"></p>
            </form>
        
        	<?php
			}
			
			if($_GET['request'] == "toGrp"){
				echo "<a class='play-loader-infinite' href='".$_SERVER['PHP_SELF'];
				echo "?request=assign&on_id=".$on_id."'>Finish</a>";
				
				$hldr = $new_rank_hldr->findMultiple_by_id($this_rank->id, "rank_id");
				// This rank for the entire church has already been assigned
				// to this member.
				$rank_EC_thisMem = false;
				while($rec = $database->get_associativeResults($hldr)){
				//if($hldr){
					if($rec['member_id'] == $mem_rec->id && $rec['grp_id'] == 0){
						$rank_EC_thisMem = true;
						break;
					}
				//}
				}
				
				$hldr = $new_rank_hldr->findMultiple_by_id($this_rank->id, "rank_id");
				// This rank for the entire church is strict & has
				// already been assigned to another member.
				$rank_EC_anotherMem = false;
				if(!$rank_EC_thisMem && $this_rank->strict_mode == 1){
					while($rec = $database->get_associativeResults($hldr)){
						if($rec['grp_id'] == 0){
							echo $rec['member_id'];
							$rank_EC_anotherMem = true;
							break;
						}
					}
				}
				?>
                <div id="assign-rank-func-all">
                    <p>Assign Rank <strong>[<?= $this_rank->rank; ?>]</strong> To <?= $mem_rec->full_name_1(); ?> Under..</p>
                    
                    <label class="checkboxLarge">
                        <input type="checkbox" class="<?= ($rank_EC_anotherMem) ? "rank-taken" : "" ; ?>" name="welfare"<?= ($rank_EC_thisMem) ? " checked" : "" ; ?> />&nbsp;&nbsp;The Entire Church
                        <span class="pos_norm"></span>
                    </label>
                </div>
					
				<?php
				
				$all_labels = $new_group_labels->find_all();
				$num = $database->get_numOFrows($all_labels);
				
				echo "<div id='assign-rank-func-grps'>";
				if($num >= 1){
					$cnt = 0;
					while($rec = $database->get_objectResults($all_labels)){
						?>
						<label class="radioLarge-2">
							<input type="radio" class="grp-label ordinary" name="grp-label" value="<?php echo $rec->id; ?>" <?= ($cnt == 0) ? "" : " checked"; ?>checked /> <?php echo $rec->name; ?>
						</label>
                        <?php
						$cnt++;
					}
				}
				echo "<section id='grps'";
				echo " rankId=".$this_rank->id;
				echo " memId=".$mem_rec->id;
				echo ">";
				echo "</section>";
				echo "</div>";
			}else{
				$all_ranks = $new_rank->find_all();
				while($rec = $database->get_associativeResults($all_ranks)){
					// If we're in from the menu page
					if($_GET['request'] == "create"){
						$this_rec[] = $rec;
					}else{
						// Else, we're in from the display page
						if($rec["gender"] == "B"){
							$this_rec[] = $rec;
						}else{
							if($rec["gender"] == $mem_rec->gender){
								$this_rec[] = $rec;
							}
						}
					}
				}
				if(!empty($this_rec)){
					for($i=0; $i<count($this_rec); $i++){
						echo "<ul class='rank-create'>";
							if(!empty($this_rec[$i])){
								echo "<li>";
								echo $this_rec[$i]['rank'];
								echo "</li>";
								echo "<li>";
								if($_GET['request'] == "create"){
									echo "<a class='play-loader-infinite' href='".$_SERVER['PHP_SELF']."?request=create&action=old&rank_id=".$this_rec[$i]['id']."'>Change</a>";
									echo "&nbsp;&nbsp;|&nbsp;&nbsp;";
									echo "<a class='play-loader-infinite' href='".$_SERVER['PHP_SELF'];
									echo "?request=create&action=rem&rank_id=".$this_rec[$i]['id']."'>Remove</a>";
								}
								if($_GET['request'] == "assign"){
									echo "<a class='play-loader-infinite' href='".$_SERVER['PHP_SELF'];
									echo "?request=toGrp&rank_id=".$this_rec[$i]['id']."&on_id=".$on_id."'>Assign</a>";
									echo "&nbsp;&nbsp;";
								}
								echo "</li>";
							}
						echo "<br style='clear: both;' />";
						echo "</ul>";
					}
				}else{
					echo "<h2>There Are No Ranks Available..</h2>";
				}
			}
			?>
        </article>
    </div>

<?php
	require_once("_layouts/footer.php"); ?>