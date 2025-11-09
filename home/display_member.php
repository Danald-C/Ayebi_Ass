<?php require_once("../core/all_includes.php"); ?>
<?php require_once("../core/ajax/mixed_obj_funcs.php"); ?>
<?php require_once("form_functions.php"); ?>

<?php
	if (!$new_session->allow_displayMemberManager()) {
		redirect_to("index.php");
	}
?>

<?php
	$new_session->unset_lastname();
	$new_session->unset_relationshipManager();
	$dir = array("v", "engine");
	$u_h_dir = array($dir, "user_history.json"); // User History
	
	$page;
	if(@$new_session->page_name[0] != ""){
		$page = $new_session->page_name[0];
	}else{
		$page = "all_members.php";
	}
	
	$thisMess_succ = "Your request was successfull.";
	$thisMess_failed = "Your request has failed.";
	
	$loc = array();
	
	$on_id = @$_GET['on_id'];
	//$img_rec;
	
	if(isset($on_id)){
		$mem_rec = $new_member->find_by_id($on_id, "id");
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		$img_rec = $new_img->find_by_id($mem_rec->id, "member_id");
		
		$name = $mem_rec->full_name_1();
		
		if(isset($_REQUEST['remove_member'])){
			$success = array();
			//$track_bug = array();
			
			// Remove from all Groups
			$group_tables = group_tables();
			$results = remove_by_memberID($group_tables[1], $on_id, array());
			if($misceObjs->val_exist(1, $results)){
				$success[] = 1;
				//$track_bug[] = "Entry 1.1";
			}
			if($misceObjs->val_exist(0, $results)){
				$success[] = 0;
				//$track_bug[] = "Entry 1.2";
			}
		
			remove_by_memberID_2(array($on_id), 0);
			
			$new_rank_hldr->delete($on_id, "member_id", true, false);
			
			// if this member has a picture
			$table_array = array("profile_images", "users");
			// First remove associated images
			$img_parent->remove_image("id", $img_rec, true);
			//if($img_rec::$mysql_call){
				// then remove the image record & from the user.
				$results = remove_by_memberID($table_array, $on_id, array());
				if($misceObjs->val_exist(1, $results)){
					$success[] = 1;
					//$track_bug[] = "Entry 2.1";
				}
				if($misceObjs->val_exist(0, $results)){
					$success[] = 0;
					//$track_bug[] = "Entry 2.2";
				}
			//}
			
			// Also take off every relationship associated with this member.
			$rel = $new_relationship->checkRelation_onBothFields($mem_rec->id);
			if(count($rel[1]) >= 1){
				foreach($rel[1] as $table_id){
					$new_relationship->delete($table_id, "id", false);
				}
				if($new_relationship::$mysql_call){
					$success[] = 1;
					//$track_bug[] = "Entry 3.1";
				}else{
					$success[] = 0;
					//$track_bug[] = "Entry 3.2";
				}
			}
			
			user_backup($mem_rec->id, "", "", "remove");
		
			// Clear corresponding notes
			removeFileName_byID_1(1, $mem_rec->id);
			
			$new_member->delete($mem_rec->id, "id", false, true);
			if($new_member::$mysql_call){
				$success[] = 1;
				//$track_bug[] = "Entry 4.1";
			}else{
				$success[] = 0;
				//$track_bug[] = "Entry 4.2";
			}
			//print_r($track_bug);
			
			// ***	KEEPING LOG	***	//
			$content = $thisMem->full_name_1()." removed ".$name."'s account on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
			
			$loc = array("sm=true");
				
			$comp = ($misceObjs->val_exist(1, $success)) ? true : false;
			$incomp = ($misceObjs->val_exist(0, $success)) ? true : false;
			
			if($comp && $incomp){
				$misceObjs->combine_messages(successANDfailed_messages("", "A particular action did not complete."));
				$misceObjs->combine_messages(successANDfailed_messages("This member {$name} was successfully removed and cannot be traced.", ""));
			}
			if($incomp && !$comp){
				$misceObjs->combine_messages(successANDfailed_messages("", "Removing {$name} went wrong. This process was not successful."));
			}
			if(!$incomp && $comp){
				$misceObjs->combine_messages(successANDfailed_messages("This member {$name} was successfully removed and cannot be traced.", ""));
			}
			
			$new_session->message($misceObjs->combine_all_messages);
			redirect_to(form_url($page, $loc));
		}
		
		if(isset($_REQUEST['activate_member'])){
			deactuvate_by_memberID_2(array($mem_rec->id), 1); // Take care of the files
			$mem_rec->registered_by = $new_session->user_id;
			$mem_rec->register_date = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
			$mem_rec->status = 1;
			$mem_rec->update("id");			
			
			offedMember_list_data(false);
			offedMember_list_data(true);
			if($mem_rec::$mysql_call){
				$misceObjs->combine_messages(successANDfailed_messages("<strong>".$mem_rec->full_name_1()."</strong> &nbsp;&nbsp;&nbsp;has now been activated.", ""));
				$misceObjs->combine_messages(successANDfailed_messages("You can visit the members page to make necessary changes to this account.", ""));
				$mess = $misceObjs->combine_all_messages;
			}else{
				$mess = successANDfailed_messages("", "This process was not successful. Sorry!");
			}
			$new_session->message($mess);
			
			// ***	KEEPING LOG	***	//
			$thisMem = $new_member->find_by_id($new_session->user_id, "id");
			$content = $thisMem->full_name_1()." activated ".$mem_rec->full_name_1()."'s account on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
			
			$loc[] = "on_id={$on_id}";
			$loc[] = "sm=true";
			redirect_to(form_url($_SERVER['PHP_SELF'], $loc));
		}
		
		if(isset($_REQUEST['deactivate_member'])){
			$new_session->unset_displayMemberManager();
			
			deactuvate_by_memberID_2(array($mem_rec->id), 0); // Take care of the files
			
			$loc = array();
			$showM = "sm=true";
			$logM = "deactivated ".$name."'s account.";
			
			$mem_rec->status = 0;
			$mem_rec->deregister_date = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
			
			$mem_rec->update("id");
			if($mem_rec::$mysql_call){
				$misceObjs->combine_messages(successANDfailed_messages($thisMess_succ, ""));
			}else{
				$misceObjs->combine_messages(successANDfailed_messages("", $thisMess_failed));
			}
			
			// If the current logged in user deactivated him/her self
			if($new_session->user_id == $on_id){
				$misceObjs->combine_messages(successANDfailed_messages($name.", you have deactivated your account.", ""));
				$misceObjs->combine_messages(successANDfailed_messages("You may not have access anymore.", ""));
				$misceObjs->combine_messages(successANDfailed_messages("To activate your account, another user (with super-user privileges) can assist you.", ""));
				
				$showM = "";
				$logM = "his own account.";
				$logout_user = "index.php";
			}
			
			// ***	KEEPING LOG	***	//
			$content = $thisMem->full_name_1()." {$logM} on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
			
			$new_session->message($misceObjs->combine_all_messages);
			
			$thisPage;
			if($logout_user){
				$loc[] = "loguser-out";
				$thisPage = $logout_user;
			}else{
				$thisPage = $page;
			}
			$loc[] = $showM;
			redirect_to(form_url($thisPage, $loc));
		}
			
	}
	
	if(isset($_REQUEST['change_now'])){
		if(mem_data_processor(false)){
			$mess = "Your changes have been made successfully.";
			$thisMess = successANDfailed_messages($mess, "");
			$new_session->message($thisMess);
			
			// ***	KEEPING LOG	***	//
			$thisMem = $new_member->find_by_id($new_session->user_id, "id");
			$content = $thisMem->full_name_1()." made changes to ";
			$content .= $name."'s account on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
			
			$loc[] = "on_id={$on_id}";
			$loc[] = "sm=true";
			redirect_to(form_url($_SERVER['PHP_SELF'], $loc));
		}
	}
	
	
	if(isset($_REQUEST['new-user'])){
		$new_session->unset_displayMemberManager();
		$new_session->unset_returnPage();
		$new_session->return_page(array("display_member", ""));
		redirect_to("user.php?request-add&on_id=".$on_id);
	}
	
	if(isset($_REQUEST['changePP'])){
		$new_session->access_imgManager();
		$new_session->return_page(array("display_member.php", ""));
		redirect_to("add_image.php?add-now=yes&on_id=".$on_id);
	}
	
	if(isset($_REQUEST['changerelation'])){
		$new_session->access_relationshipManager();
		redirect_to("relation.php?on_id=".$on_id);
	}
	
	if(isset($_REQUEST['manage-ranks'])){
		$new_session->access_ranksManager();
		$new_session->unset_returnPage();
		$new_session->return_page(array("display_member", ""));
		redirect_to("all_ranks.php?request=assign&on_id=".$on_id);
	}
	
	if(isset($_REQUEST['finish'])){
		$new_session->unset_displayMemberManager();
		redirect_to("index.php");
	}
	
	
	
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");

	$loc = array();
	if(@$new_session->page_name[0] != ""){
		if($new_session->page_name[0] == "all_attendance.php"){
			if($new_session->page_name[1] != ""){
				$loc[] = $new_session->page_name[1];
			}
			//$loc[] = "open-book";
		}
		if($new_session->page_name[0] == "system.php"){
			$loc[] = "user";
			$loc[] = "on_id=1";
		}
	}
	back_links($page, $loc, $_SERVER['PHP_SELF'], "finish");
	
	
	$note = $new_note->find_by_id($mem_rec->id, "type_id");
	//echo $note->type_id;
	$note_status = "new";
	$thisNote = "";
	if(isset($note->id)){
		$note_status = "update";
		
		$notes_file = array("notes", "notes.json");
		$notes = $misceObjs->openJSON_file("", $notes_file, true);
		$this_id = $note->id.$mem_rec->id;
		$notes_arr = array($this_id, $note->date, "members");
		if($misceObjs->getJSON_assocContent($notes, array(3, ""), $notes_arr, false)){
			$thisNote = $misceObjs->getJSON_assocContent($notes, array(2, ""), $notes_arr, false);
		}
	}
	
	$all_mems = $new_member->find_all();
	$sel_mems = array();
	while($rec = $database->get_associativeResults($all_mems)){
		if($rec['id'] != 1 && $rec['status'] == 1){
			$sel_mems[] = $rec['id'];
		}
	}
	$curr_index = 0;
	if($misceObjs->val_exist($mem_rec->id, $sel_mems)){
		$curr_index = $misceObjs->valIn_arr;
	//print_r($sel_mems);
	}
	$prev = $curr_index-1;
	$next = $curr_index+1;
					
	$user_exists = 0;
	$all_users = $new_user->find_all();
	while($rec = $database->get_associativeResults($all_users)){
		if($rec["member_id"] == $mem_rec->id){
			$user_exists = 1;
		}
	}
?>

	<ul id="prev-next-link" style="position: fixed; top: 400px; right: 0;">
    	<li style="height: 45px;">
	        <?php if($curr_index >= 1){ ?>
        	<a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?on_id=".$sel_mems[$prev]; ?>"> &laquo; Prev Member</a>
	        <?php } ?>
        </li>
    	<li style="height: 45px;">
	        <?php if($curr_index < count($sel_mems)-1){ ?>
        	<a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?on_id=".$sel_mems[$next]; ?>"> &raquo; Next Member</a>
	        <?php } ?>
        </li>
    </ul>
    
    <div id="profile-pic" style="display: none;">
        <img src="<?php echo $largeImg_2; ?>" />
    </div>
    <div id="mem-bio-cont" style="display: none;">
        <textarea id="mem-bio-box" tpeid="<?php echo $mem_rec->id; ?>" style="font-size: 1.2em;" status="<?php echo $note_status; ?>" placeholder="Type <?php echo $mem_rec->full_name_1(); ?>'s bio here.."><?php echo $thisNote; ?></textarea>
    </div>
    <div id="all-content">
        <ul id="changeInfo">
            <li class="other">
                <a href="#">I'll like to make some changes to my:</a>
                <ul class="extra-mem-controls">
                    <li>
                        <a href="#" id="add-member">General Information</a>
                    </li>
                    <?php
                    	if($new_session->su == 1){
					?>
                    <li>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?manage-ranks&on_id=<?php echo $on_id; ?>">Ranks</a>
                    </li>
                    <?php } ?>
                    <?php
                    	if($new_session->su == 1){
					?>
                    <li id="emc-bio">
                        <a href="#"><?php echo $mem_rec->full_name_1(); ?>'s Bio</a>
                    </li>
                    <?php } ?>
                    <li>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?changePP&on_id=<?php echo $on_id; ?>">Profile Picture</a>
                    </li>
                    <li>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?changerelation&on_id=<?php echo $on_id; ?>">Relationshionship Status</a>
                    </li>
                </ul>
            </li>
            <li class="other">
                <a href="#">Other:</a>
                <ul class="extra-mem-controls">
                	<?php
						if($img_rec->img_available == 1){
					?>
						<li id="emc-largePic">
							<a href="#">Large Picture</a>
						</li>
					<?php
						}
					?>
                    <li>
                    <?php
						if($user_exists == 0){
					?>
						<a href="<?php echo ($new_session->user_id == 1 || $new_session->admin == 1 || $new_session->su == 1 && $new_session->user_id != $mem_rec->id) ? $_SERVER['PHP_SELF']."?new-user&on_id=".$on_id : "#" ?>">Make User</a>
					<?php
						}else{
							echo "<em>Already a User</em>";
						}
					?>
                    </li>
                    <li>
                        <a href="#">WhatsApp</a>
                    </li>
                    <li id="sms" memid="<?php echo $mem_rec->id; ?>" uid="<?php echo $new_session->user_id; ?>">
                        <a href="#">SMS</a>
                    </li>
                    <li>
                        <a href="#">Email</a>
                    </li>
                </ul>
            </li>
            <!--<br style="clear: both;" />-->
        </ul>
        
        <?php
            if(isset($on_id)){
				$dob = new DateTime(date('Y-m-d H:i:s', strtotime($mem_rec->dob)));
				$now = $misceObjs->nowDt_InUnixTS(time());
                $age_diff = $misceObjs->date_difference($now, $dob->getTimestamp());
				
                $dob_str = $misceObjs->dateTo_string($mem_rec->dob);
					
				$bd = $misceObjs->count_down_in_month($mem_rec->dob);
				$bd_mess = "";
				$bd_color_txt = "";
				$bd_color_bgr = "";
				if($bd[0][0] == 1){
					if($bd[0][1] == 1){
						if($bd[$bd[0][1]][0] == 1){
							$bd_mess .= "Yesterday, ".$dob_str[1];
							$bd_mess .= " was your Birthday.";
							
							$bd_color_txt = "#808000";
							$bd_color_bgr = "#ffffb3";
						}else{
							$passed_suffix = ($bd[$bd[0][1]][1] == 1) ? "" : "s";
							$bd_mess .= "Your Birthday was ".$bd[$bd[0][1]][1];
							$bd_mess .= " day".$passed_suffix." ago.";
							$bd_mess .= " On ".$dob_str[1].".";
							
							$bd_color_txt = "#dd0000";
							$bd_color_bgr = "#fbd3d3";
						}
					}
					if($bd[0][1] == 2){
						$bd_mess .= "Hurray!!! Today, ";
						$bd_mess .= $dob_str[1]." is your Birthday...";
						$bd_mess .= "Congratulations!! ";
						$bd_mess .= "<em>You're ".$age_diff[0]." years old.</em>";
						
						$bd_color_txt = "#00990f";
						$bd_color_bgr = "#d3fbd7";
					}
					if($bd[0][1] == 3){
						if($bd[$bd[0][1]][0] == 1){
							$bd_mess .= "Tomorrow, ".$dob_str[1];
							$bd_mess .= " is your Birthday..!!";
							
							$bd_color_txt = "#808000";
							$bd_color_bgr = "#ffffb3";
						}else{
							$coming_suffix = ($bd[$bd[0][1]][1] == 1) ? "" : "s";
							$bd_mess .= $bd[$bd[0][1]][1]." day".$coming_suffix;
							$bd_mess .= " remaining to your Birthday..";
							$bd_mess .= " On ".$dob_str[1];
							
							$bd_color_txt = "#995c00";
							$bd_color_bgr = "#ffe0b3";
						}
					}
				}
				
				if($bd[0][0] == 1){
        ?>
        		<div id="birthday-banner" style="background-color: <?php echo $bd_color_bgr; ?>; color: <?php echo $bd_color_txt; ?>; margin: 0 15px; padding: 25px 10px; border: 1px solid <?php echo $bd_color_txt; ?>; text-align: center;"><?php echo $bd_mess; ?></div>
        <?php
				}
		?>
        <ul id="show-info">
        	<li id="mems-bio"><div class="cap"><?php echo $mem_rec->full_name_1(); ?>'s Bio:</div><div class="info" style="height: 100px; overflow: scroll;"><?php echo ($thisNote != "") ? nl2br($thisNote) : "<em>Undeclared</em>"; ?></div>
            <br style="clear: both;" /></li>
            <li><div class="cap">Date of Birth:</div><div class="info">
            <?php
                echo ($mem_rec->dob != "0000-00-00") ? "<strong>Date:</strong> ".$dob_str[0].". <strong>Age:</strong> {$age_diff[0]} years old." : "<em>Undeclared</em>";
            ?></div>
            <br style="clear: both;" /></li>
            <li><div class="cap">Baptism Details:</div><div class="info">
            <?php
                $dobapt_str = $misceObjs->dateTo_string($mem_rec->dobapt);
                echo ($mem_rec->dobapt != "0000-00-00") ? "<strong>Date:</strong>&nbsp;".$dobapt_str[0]."." : "<em>Undeclared</em>";
                echo (!empty($mem_rec->baptby)) ? "&nbsp;&nbsp;&nbsp;<strong>By:</strong>&nbsp;".$mem_rec->baptby : "";
            ?></div>
            <br style="clear: both;" /></li>
            <li><div class="cap">Nationality:</div><div class="info"><?php echo $mem_rec->nation; ?></div>
                    <br style="clear: both;" /></li>
            <li><div class="cap">Occupation:</div><div class="info"><?php echo (!empty($mem_rec->occupation)) ? $mem_rec->occupation : "<em>Undeclared</em>"; ?></div>
                    <br style="clear: both;" /></li>
            <li><div class="cap">Residence Details:</div><div class="info">
            <?php
                if(!empty($mem_rec->residence)){
                    echo "<strong>Lives in:</strong>&nbsp;".$mem_rec->residence.".";
                }else{
                    echo "<em>Undeclared</em>";
                }
                if(!empty($mem_rec->house_number)){
                    echo "&nbsp;&nbsp;&nbsp;<strong>House no.:</strong>&nbsp;".$mem_rec->house_number;
                }
            ?></div>
            <br style="clear: both;" /></li>
            <li><div class="cap">Contact Details:</div><div class="info">
            <?php
                echo "<strong>Number:</strong>&nbsp;";
                if($mem_rec->contact_number != 0){
                    echo "0".$mem_rec->contact_number.".";
                }else{
                    echo "<em>Undeclared</em>";
                }
                echo "&nbsp;&nbsp;&nbsp;";
                echo "<strong>Email:</strong>&nbsp;";
                if(!empty($mem_rec->email)){
                    echo $mem_rec->email;
                }else{
                    echo "<em>Undeclared</em>";
                }
            ?></div>
            <br style="clear: both;" /></li>
            
            <!--THIS DISPLAYS ALL GROUP AFFILIATIONS-->
            <?php
                if($mem_rec->groups == 1){
                    
                    $all_labels = $new_group_labels->find_all();
                    while($rec_1 = $database->get_objectResults($all_labels)){
                        if($rec_1->status == 1){
            ?>
                            <li>
                                <div class="cap"><?php echo $rec_1->name; ?> Status. <em>Group Affiliations</em></div>
                                <div class="info">
            <?php
									$compose_pos = "<strong>[ </strong>";
									$compose_pos .= truncate_name($rec_1->name);
									$compose_pos .= " => ";
									$get_pos = array();
									
									$grp_name = $new_group_names->findMultiple_by_id($rec_1->id, "label_id");
                                    while($rec_2 = $database->get_objectResults($grp_name)){
                                        //if($mem_rec->groups == 1){
                                        $grp_table = $misceObjs->group_table_names($rec_2->id, $rec_2->name);
                                        $sql = " select * from ".$grp_table." where member_id=".$mem_rec->id." ";
                                        $query = $database->all_Queries($sql);
										$ret_num = $database->get_numOFrows($query);
										if($ret_num > 0){
											$compose_pos .= truncate_name($rec_2->name);
											$compose_pos .= ", ";
											$get_pos[] = 1;
										}else{
											$get_pos[] = 0;
										}
                                        /*while($record = $database->get_associativeResults($query)){
                                            if(is_numeric($record['member_id'])){
												$rank_dep = ranks_and_deps($rec_2->id, true);
												//echo $rank_dep.",&nbsp;&nbsp;&nbsp;";
                                            }
                                        }*/
                                        //}
                                    }
									$compose_pos .= "<strong> ],</strong> ";
									
									if($misceObjs->val_exist(1, $get_pos)){
										echo $compose_pos;
									}
            ?>
                                </div>
                        <br style="clear: both;" />
                    </li>
            <?php
                        }
                    }
                }
            ?>
            <!--AFFILIATED GROUPS ENDS HERE..-->
            
            <li><div class="cap">Welfare Status:</div><div class="info"><?php echo ($mem_rec->welfare == 1) ? "<strong>Yes</strong> <em>Part of Welfare</em>" : "<em>Not part</em>"; ?></div>
                    <br style="clear: both;" /></li>
            <li><div class="cap">Parents Details:</div><div class="info"><?php echo "<strong>Father's Name:</strong> "; if(!empty($mem_rec->father_alive)){ echo $mem_rec->father_alive; }else{ echo "<em>Undeclared</em>"; } echo "&nbsp;&nbsp;&nbsp;"; echo "<strong>Mother's Name:</strong> "; if(!empty($mem_rec->mother_alive)){ echo $mem_rec->mother_alive; }else{ echo "<em>Undeclared</em>"; } ?></div>
                    <br style="clear: both;" /></li>
            <li>
                <div class="cap">Marital Status:</div>
                <div class="info">
                    <?php
                        $suffix_1 = ($mem_rec->have_child == 1) ? "" : "ren";
                        echo "<strong>{$mem_rec->marital_stat}</strong>"; echo "&nbsp;&nbsp;&nbsp;with: "; echo ($mem_rec->have_child > 0) ? "<strong>".$mem_rec->have_child."</strong> child{$suffix_1}" : "<strong>no</strong> children" ;
                    ?>
                </div>
                <br style="clear: both;" />
            </li>
            <?php
                $related_ids = $new_relationship->checkRelation_onBothFields($mem_rec->id);
                if(count($related_ids[0]) >= 1){
            ?>
                <li>
                    <div class="cap">Related Members in the Church:</div>
                    <div class="info">
                        <?php
                            foreach($related_ids[0] as $rel_ids){
                                $relation = $new_member->find_by_id($rel_ids, "id");
                                if($relation->status == 1){
                                    if(!empty($relation->id)){
                                        // Here because signup-user can also
                                        // request display member
                                        $loc = array();
                                        $loc[] = "on_id={$relation->id}";
                                        if(isset($_GET['new-user'])){
                                            $loc[] = @"new-user=user";
                                        }
                                        echo "<a href=\"".form_url($_SERVER['PHP_SELF'], $loc)."\" class='dotted-link'>".$relation->full_name_1().",</a>&nbsp;&nbsp;&nbsp;";
                                    }
                                }
                            }
                        ?>
                    </div>
                    <br style="clear: both;" />
                </li>
            <?php
				}
				
				$all_ranks = $new_rank_hldr->findMultiple_by_id($mem_rec->id, "member_id");
				$ret_num = $database->get_numOFrows($all_ranks);
				if($ret_num >= 1){
			?>
            <li>
                <div class="cap">Affiliated Ranks:</div>
                <div class="info">
                    <?php
					while($rec = $database->get_associativeResults($all_ranks)){
						$rank = $new_rank->find_by_id($rec['rank_id'], "id");
						//if($rank->strict_mode == 1){
							$rank_dep = ranks_and_deps($rec['grp_id'], true);
							echo $rank->rank." ".$rank_dep.", &nbsp;&nbsp;&nbsp;";
						//}
						
					}
                    ?>
                </div>
                <br style="clear: both;" />
            </li>
            <?php } ?>
            <li>
                <div class="cap">Date Registered:</div>
                <div class="info">
                    <?php
                        echo date("l F d, Y", strtotime($mem_rec->register_date));
                    ?>
                </div>
                <br style="clear: both;" />
            </li>
            <li>
                <div class="cap">Registered by:</div>
                <div class="info">
                    <?php
                        $admin = $new_member->find_by_id($mem_rec->registered_by, "id");
                        echo $admin->full_name_1();
                    ?>
                </div>
                <br style="clear: both;" />
            </li>
        </ul>
        
        
        <div id="bottom-links">
            <?php
                $user_stat = $new_user->find_by_id($on_id, "member_id");
                
                $loc_1 = array();
                $loc_1[] = "on_id={$mem_rec->id}";
                $loc_1[] = "remove_member";
                $removeMem_mess = "By Removing this member, every other associated information will also be lost permanently. Are you sure??";
				if($mem_rec->status == 0 || $mem_rec->status == 2){
					$deactivateMem_mess = "Are you sure? You are about to reactivate a backslider.";
				}else{
                	$deactivateMem_mess = "By Deactivating this member, denotes has been eigther transfered-out, stopped or backslided etc. Fortunately, they can be turned back on in the Deactivated Members\'s page. Are you sure??";
				}
				
				$loc_2 = array();
				$loc_2[] = "on_id={$mem_rec->id}";
				$loc_2[] = ($mem_rec->status == 0 || $mem_rec->status == 2) ? "activate_member" : "deactivate_member";
				
				// For Activate/Deactivate
				$access = false;
				if($new_session->user_id == 1){
					$access = true;
				
				// Logged-in user is the admin but the opened account is someone else
				}elseif($new_session->admin == 1 && $new_session->user_id != @$user_stat->id){
					$access = true;
				
				// Logged-in user is a Super-User but the opened account
				// must not be the admin or a Super-User
				}elseif($new_session->su == 1 && @$user_stat->admin != 1 && @$user_stat->su != 1){
					$access = true;
				}
				
				// Originally for Activate/Deactivate below
				// if($new_session->user_id == 1 || $new_session->admin == 1 && $new_session->user_id != @$user_stat->id || $new_session->su == 1 && @$user_stat->admin != 1 && @$user_stat->su != 1){
            ?>
            <a href="javascript:" class="play-loader-shorter dotted-link" id="save-profile" memid=<?php echo $on_id; ?>>Print this list</a>
            
                <a href="#" class="play-loader-infinite dotted-link" title="Deactivate this account." <?php if($access){ ?> class="play-loader-infinite" onClick="prompt_box('<?php echo $deactivateMem_mess; ?>', '<?php echo form_url($_SERVER['PHP_SELF'], $loc_2); ?>', '', <?php echo false; ?>)" <?php } ?> ><?php echo ($mem_rec->status == 0 || $mem_rec->status == 2) ? "Activate" : "Deactivate"; ?></a>
                
                <a href="#" class="play-loader-infinite dotted-link" title="The logged-in user cannot remove their own account. Another user must do that for them." <?php if($access){ ?> class="play-loader-infinite" onClick="prompt_box('<?php echo $removeMem_mess; ?>', '<?php echo form_url($_SERVER['PHP_SELF'], $loc_1); ?>', '', <?php echo false; ?>)" <?php } ?> >Remove</a>
        </div>
        <?php
            }
        ?>
    </div>
        
	<?php
        registerForm($update=true);
    ?>
    
    <?php require_once("_layouts/footer.php"); ?>	