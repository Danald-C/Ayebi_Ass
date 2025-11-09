<?php
	function back_links($link_1, $req_1, $link_2, $req_2){
		if(!empty($link_1)){
			$locators = array();
			$locators[] = "sm=true";
			if(is_array($req_1)){
				foreach($req_1 as $req){
					$locators[] = $req;
				}
			}else{
				$locators[] = $req_1;
			}
			$link_1 = form_url($link_1, $locators);
		}else{
			$locators[] = "";
		}
		
		if(!empty($link_2)){
			$locators = array();
			$locators[] = "sm=true";
			if(is_array($req_2)){
				foreach($req_2 as $req){
					$locators[] = $req;
				}
			}else{
				$locators[] = $req_2;
			}
			$link_2 = form_url($link_2, $locators);
		}
?>
        <div id="back-links">
        	<a class="play-loader-infinite petty-links" href="<?php echo $link_1; ?>"> &laquo; Back</a>
<?php
			if(!empty($link_2)){
?>
				<a class="play-loader-infinite petty-links" href="<?php echo $link_2; ?>"> Finish</a>
<?php
			}
?>
        </div>
<?php
	}
	
	
	function new_old_links($new, $old){
?>
        <div id="old-new-links">
            <h2><a class="play-loader-infinite" href="<?php echo $new[0]; ?>"><?php echo $new[1]; ?></a></h2>
            <h2><a class="play-loader-infinite" href="<?php echo $old[0]; ?>"><?php echo $old[1]; ?></a></h2>
        </div>
<?php
	}
	
	
	function registerForm($update=false){
		global $new_group_labels;
		global $new_group_names;
		global $database;
		global $misceObjs;
		global $mem_rec;
		global $on_id;
		
		if($update){
?>
	<div id="custom_checkbox">
        <div class="group_checkbox">
            <label class="checkbox_container" title="Delete/Remove">
                <input type="checkbox" id="delete">
                <span class="checkbox_checkmark"></span>
                <span class="tooltip_text">Empty this box or show nothing.</span>
            </label>
            <label class="checkbox_container" title="Edit/Change">
                <input type="checkbox" id="change">
                <span class="checkbox_checkmark"></span>
                <span class="tooltip_text">Edit or change texts in this box.</span>
            </label>
        </div>
    </div>
    <?php } ?>
    <div id="myModal-1" memid=<?php echo $mem_rec->id; ?>>
        <div id="modal-content-1">
            <form id="regForm" method="post" action="<?php echo ($update) ? $_SERVER['PHP_SELF']."?change_now&on_id=".$on_id : "add_image.php?registerForm"; ?>">
                <h1><?php echo ($update) ? $mem_rec->full_name_1() : "Add a new member record wizard."; ?></h1>
                <div class="tab"><h4>Fill in the individuals name:</h4>
                    <p class="<?php echo ($update) ? "comp_info" : false; ?>">
                        <input type="text" title="First name..." class="txt-fieldsLong <?php echo ($update) ? false : " req"; ?>" name="firstname" placeholder="<?php echo ($update) ? $mem_rec->firstname : "First name..."; ?>" oninput="this.className = 'txt-fieldsLong'" />
                    </p>
                    <p class="<?php echo ($update) ? "comp_info" : false; echo ($update && !empty($mem_rec->othernames)) ? " optional" : false; ?>">
                        <input type="text" title="Other names..." class="txt-fieldsLong opt-flds" name="othernames" placeholder="<?php echo ($update && !empty($mem_rec->othernames)) ? $mem_rec->othernames : "Other names..."; ?>" alt="Other names..." oninput="this.className = 'txt-fieldsLong'" autocomplete="off" />
                    </p>
                    <p <?php echo (!$update) ? "style=\"position: relative;\"" : false; ?>>
                        <input type="text" id="relativesBy_lname" title="Last name..." class="txt-fieldsLong <?php echo ($update) ? false : " req"; ?>" name="lastname" placeholder="<?php echo ($update) ? $mem_rec->lastname : "Last name..."; ?>" oninput="this.className = 'txt-fieldsLong'" autocomplete="off" />
                        
						<?php
                        	if(!$update){
						?>
                        		<!--Show Lastnames identical to the typed lastname-->
                                <span style="position: absolute; top: -100px;; right: 0; display: none; width: 500px; height: 200px; background: rgba(0, 0, 0, .1); border: 1px solid #000; padding: 10px; overflow: auto;"></span>
                        <?php
							}
						?>
                        
                    </p>
                </div>
                <div class="tab"><h4>Enter appropriate information:</h4>
                    <p>I am a
                        <label class="radioLarge-2">
                            <input type="radio" class="gender ordinary" name="gender" value="M" checked /> Male
                        </label>
                        <label class="radioLarge-2">
                            <input type="radio" class="gender ordinary" name="gender" value="F" <?php echo ($update && @$mem_rec->gender == "F") ? "checked" : false; ?> /> Female
                        </label>
                    </p>
                    <p>I was born on
                        <?php
                            $year = date("Y")-3; // Must be at least 3yrs old
                            $month = date("m");
                            $date = date("d");
                            $date_final = $year."-".$month."-".$date;
                        ?>
                      <input type="date" title="Date of Birth..." class="<?php echo ($update && $mem_rec->dob != "0000-00-00") ? false : " req"; ?>" name="dob" max="<?php echo $date_final; ?>" value="<?php echo ($update && !empty($mem_rec->dob)) ? $mem_rec->dob : false; ?>" />
                        <span class="dob" style="display: none; margin-left: 20px;"></span>
                    </p>
                    <p>I was baptized on
                        <input type="date" title="Date Baptized..." name="dobapt" value="<?php echo ($update && $mem_rec->dobapt != "0000-00-00") ? $mem_rec->dobapt : false; ?>" />
                        <span class="dobapt" style="display: none; margin-left: 20px;"></span>
                    </p>
                    <p class="<?php echo ($update) ? "comp_info" : false; echo ($update && !empty($mem_rec->baptby)) ? " optional" : false; ?>">
                       	<!--Alt attribute is important, don't remove!-->
                        <input type="text" title="Who baptized you?..." class="txt-fieldsLong opt-flds" name="baptby" placeholder="<?php echo ($update && !empty($mem_rec->baptby)) ? $mem_rec->baptby : "Who baptized you?..."; ?>" alt="Who baptized you?..." oninput="this.className = 'txt-fieldsLong'" />
                    </p>
                </div>
                <div class="tab"><h4>Provide Identification information:</h4>
                    <div style="padding: 10px;">I am a
						<!-- has_specify class is used by JavaScript to validate the specify txt box.. -->
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="nation[0]" value="Ghana" checked />Ghanaian
                        </label>
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="nation[0]" value=1 <?php echo ($update && $mem_rec->nation != "Ghana") ? "checked" : false; ?> />Other
                        </label>
                    	<div class="
							<?php
								if($update){
									echo "comp_info";
								}
								if($update && !empty($mem_rec->nation)){
									echo " optional";
								}
								if(!$update){ echo "specify"; }
							?>" style="position: relative; display: none; width: 300px;">
                        	<div>
                            	<!--Alt attribute is important, don't remove!-->
                            	<input type="text" title="Specify your nationality..." class="txt-fieldsShort opt-flds" name="nation[1]" placeholder="<?php echo ($update && !empty($mem_rec->nation)) ? $mem_rec->nation : "Specify your nationality..."; ?>" alt="Specify your nationality..." />
                            </div>
                        </div>
                    </div>
                    <p>
                        <div class="<?php echo ($update && !empty($mem_rec->occupation)) ? "comp_info optional" : false; ?>" style="position: relative; display: inline-block; width: 300px;">
                        	<div>
                            	<!--Alt attribute is important, don't remove!-->
                            	<input type="text" title="What work do you do?..." class="txt-fieldsShort opt-flds" name="occupation" placeholder="<?php echo ($update && !empty($mem_rec->occupation)) ? $mem_rec->occupation : "What work do you do?..."; ?>" alt="What work do you do?..." oninput="this.className = 'txt-fieldsShort'" />
                            </div>
                        </div>
                        <div class="<?php echo ($update) ? "comp_info" : false; ?>" style="position: relative; display: inline-block; width: 300px;">
                        	<div>
                            	<input type="text" title="Where do you live?..." class="txt-fieldsShort <?php echo ($update && !empty($mem_rec->residence)) ? false : " req"; ?>" name="residence" placeholder="<?php echo ($update && !empty($mem_rec->residence)) ? $mem_rec->residence : "Where do you live?..."; ?>" alt="Where do you live?..." oninput="this.className = 'txt-fieldsShort'" />
                            </div>
                        </div>
                    </p>
                    <p>
                        <div class="<?php echo ($update) ? "comp_info" : false; ?>" style="position: relative; display: inline-block; width: 300px;">
                        	<div>
                            	<input type="text" title="Your house address or number..." class="txt-fieldsShort <?php echo ($update && !empty($mem_rec->house_number)) ? false : " req"; ?>" name="house_number" placeholder="<?php echo ($update && !empty($mem_rec->house_number)) ? $mem_rec->house_number : "Your house address or number..."; ?>" oninput="this.className = 'txt-fieldsShort'" />
                            </div>
                        </div>
                        <div class="<?php echo ($update && strlen($mem_rec->contact_number) > 1) ? "comp_info optional" : false; ?>" style="position: relative; display: inline-block; width: 300px;">
                        	<div>
                            	<!--Alt attribute is important, don't remove!-->
                            	<input type="tel" title="Your mobile contact..." class="txt-fieldsShort opt-flds" name="contact_number" placeholder="<?php echo ($update && $mem_rec->contact_number != 0) ? $mem_rec->contact_number : "Your mobile contact..."; ?>" alt="Your mobile contact..." oninput="this.className = 'txt-fieldsShort'" />
                            </div>
                        </div>
                    </p>
                    <p>
                        <div class="<?php echo ($update) ? "comp_info" : false; echo ($update && !empty($mem_rec->email)) ? " optional" : false; ?>" style="position: relative; display: inline-block; width: 300px;">
                        	<div>
                            	<!--Alt attribute is important, don't remove!-->
                            	<input type="email" title="Your email address..." id="validate_email" class="txt-fieldsShort opt-flds" name="email" placeholder="<?php echo ($update && !empty($mem_rec->email)) ? $mem_rec->email : "Your email address..."; ?>" alt="Your email address..." oninput="this.className = 'txt-fieldsShort'" autocomplete="off" />
                            </div>
                        </div>
                        <span id="email_feedback"></span>
                    </p>
                </div>
                
                <!--THIS SECTION TAKES CARE OF ALL GROUPS-->
                <?php
					$all_labels = $new_group_labels->find_all();
					
					$cnt_1 = 0;
					while($rec_1 = $database->get_objectResults($all_labels)){
						if($rec_1->status == 1){
							$strict_mode = ($rec_1->strict_mode ==  1) ? true : false;
				?>
                            <div class="tab">
                                <h3>Your current <?php echo strtoupper($rec_1->name); ?> membership status.</h3>
                                <p id="<?php echo ($strict_mode) ? "groups-checkbox" : "";
								?>"><em style="display: block; margin-bottom: 20px;">Are you a member of any of the GROUPS?</em>
				<?php
                                $grp_name = $new_group_names->findMultiple_by_id($rec_1->id, "label_id");
								$cnt_2 = 0;
								while($rec_2 = $database->get_objectResults($grp_name)){
									$grp_table = $misceObjs->group_table_names($rec_2->id, $rec_2->name);
									
									// The Label Name is the name for the
									// checkbox group
									$no_space = $misceObjs->take_off_spaces($rec_1->name);
									$check_name = strtolower($no_space);
									// If this group allows multiple selection
									// number each checkbox
									if(!$strict_mode){
										$check_name .= "[$cnt_2]";
									}
				?>
                					<div style="display: inline-block; margin-right: 10px; margin-bottom: 10px;">
                                        <label class="checkboxLarge">
                                            <input type="checkbox" name="<?php echo $check_name; ?>" value="<?php echo $rec_2->id; ?>"
                                            <?php
                                            if($update && $mem_rec->groups == 1){
                                                $sql = " select * from ".$grp_table." where member_id=".$mem_rec->id." ";
                                                $query = $database->all_Queries($sql);
                                                while($record = $database->get_associativeResults($query)){
                                                    echo ($record['member_id'] == $mem_rec->id) ? "checked" : false;
                                                }
                                            }
                ?> />
                                            <span class="pos_norm"></span>
                                        </label>
                                        <span><?php echo "&nbsp;".$rec_2->name; ?></span>
                                    </div>
				<?php
									$cnt_2++;
								}
				?>
				                </p>
                            </div>
				<?php
						}
						$cnt_1++;
					}
				?>
                <!--GROUP SECTION ENDS HERE...-->
                
                <div class="tab"><h4>Provide some background information:</h4>
					<div style="padding: 10px;"><em style="display: block; margin: 5px;">Is your Father alive?</em>
						<label class="radioLarge-2 has_specify">
							<input type="radio" class="ordinary" name="father_alive[0]" value=0 checked />No
						</label>
						<label class="radioLarge-2 has_specify">
							<input type="radio" class="ordinary" name="father_alive[0]" value=1 <?php echo ($update && !empty($mem_rec->father_alive)) ? "checked" : false; ?> />Yes
						</label>
						<div class="
							<?php
								if($update){
									echo "comp_info";
								}
								if($update && !empty($mem_rec->father_alive)){
									echo " optional";
								}
								if(!$update){ echo "specify"; }
							?>" style="position: relative; display: none; width: 300px;">
							<div>
                            	<!--Alt attribute is important, don't remove!-->
								<input type="text" class="txt-fieldsShort opt-flds" name="father_alive[1]" placeholder="<?php echo ($update && !empty($mem_rec->father_alive)) ? $mem_rec->father_alive : "Your Father's name..."; ?>" alt="Your Father&apos;s name..." />
							</div>
						</div>
					</div>
					<div style="padding: 10px;"><em style="display: block; margin: 5px;">Is your Mother alive?</em>
						<label class="radioLarge-2">
							<input type="radio" class="ordinary" name="mother_alive[0]" value=0 checked />No
						</label>
						<label class="radioLarge-2">
							<input type="radio" class="ordinary" name="mother_alive[0]" value=1 <?php echo ($update && !empty($mem_rec->mother_alive)) ? "checked" : false; ?> />Yes
						</label>
						<div class="
							<?php
								if($update){
									echo "comp_info";
								}
								if($update && !empty($mem_rec->mother_alive)){
									echo " optional";
								}
								if(!$update){ echo "specify"; }
							?>" style="position: relative; display: none; width: 300px;">
							<div>
                            	<!--Alt attribute is important, don't remove!-->
								<input type="text" title="Your Mother's name..." class="txt-fieldsShort opt-flds" name="mother_alive[1]" placeholder="<?php echo ($update && !empty($mem_rec->mother_alive)) ? $mem_rec->mother_alive : "Your Mother's name..."; ?>" alt="Your Mother's name..." />
							</div>
						</div>
					</div>
				</div>
                <div class="tab"><h4>The status of your Marital life:</h4>
                    <p><em style="display: block; margin: 5px;">Marital Status:</em>
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="marital_stat" value="Single" checked />Single
                        </label>
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="marital_stat" value="Married" <?php echo ($update && @$mem_rec->marital_stat == "Married") ? "checked" : false; ?> />Married
                        </label>
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="marital_stat" value="Separated" <?php echo ($update && @$mem_rec->marital_stat == "Separated") ? "checked" : false; ?> />Separated
                        </label>
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="marital_stat" value="Divorced" <?php echo ($update && @$mem_rec->marital_stat == "Divorced") ? "checked" : false; ?> />Divorced
                        </label>
                        <label class="radioLarge-2" style="margin-top: 15px;">
                            <input type="radio" class="ordinary" name="marital_stat" value="Widow" <?php echo ($update && @$mem_rec->marital_stat == "Widow") ? "checked" : false; ?> />Widow
                        </label>
                    </p>
                    <div style="padding: 10px;"><em style="display: block; margin: 5px;">Do you have children?</em>
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="have_child[0]" value=0 checked />No
                        </label>
                        <label class="radioLarge-2">
                            <input type="radio" class="ordinary" name="have_child[0]" value=1 <?php echo ($update && !empty($mem_rec->have_child)) ? "checked" : false; ?> />Yes
                        </label>
                    	<div class="<?php
								if($update){
									echo "comp_info";
								}
								if($update && !empty($mem_rec->have_child)){
									echo " optional";
								}
								if(!$update){ echo "specify"; }
							?>" style="position: relative; display: none; width: 300px;">
                        	<div>
                            	<!--Alt attribute is important, don't remove!-->
                            	<input type="text" title="How many children?..." class="txt-fieldsShort opt-flds" name="have_child[1]" placeholder="<?php echo ($update && !empty($mem_rec->have_child)) ? $mem_rec->have_child : "How many?..."; ?>" alt="How many?..." />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab"><h4>Where's your position on the following?</h4>
                	<?php
						$dir = array("v", "engine");
						$factory_file = array($dir, "tracking.json");
						$factory = $misceObjs->openJSON_file("", $factory_file, true);
					?>
                	<p><em style="display: block; margin-top: 35px;">Turn-Off my name when I've missed fellowship/meeting for <?php echo $factory[3]; ?> month</em>
                    	<label class="checkboxLarge">
                            <input type="checkbox" name="auto_off" value=1 <?php echo ($update && $mem_rec->auto_off == 0) ? false : "checked"; ?> />
                            <span class="pos_norm"></span>
                        </label>
						<span>Auto Turn-Off</span>
                    </p>
                   <p><em style="display: block; margin-top: 35px;">Are you part of <strong>Welfare</strong>? Do you pay?</em>
                        <label class="checkboxLarge">
                            <input type="checkbox" name="welfare" value=1 <?php echo ($update && $mem_rec->welfare == 1) ? "checked" : false; ?> />
                            <span class="pos_norm"></span>
                        </label>
						<span><?php echo "&nbsp;Welfare <em>(Yes)</em>"; ?></span>
                   </p>
                </div>
                <?php
					if(!$update){
				?>
                        <div class="tab"><h4>Complete this registration:</h4>
                           <p><em style="display: block; margin: 5px;">Finish this registration with a <strong>Profile Picture</strong>?</em>
                                <label class="radioLarge-2">
                                    <input type="radio" class="ordinary" name="new_image" value="yes" checked />Yes
                                </label>
                                <label class="radioLarge-2">
                                    <input type="radio" class="ordinary" name="new_image" value="no" />No
                                </label>
                            </p>
                        </div>
                <?php
					}
				?>
                
                <br style="clear: both;" />
                <div id="bottom-controls">
                    <div id="form-steps">
                        <!--Steps are placed here from javascript-->
                    </div>
                    <!--Steps Ends Here!-->
                    
                    <div id="form-btn">
                        <span class="btnParent">
                            <button type="button" id="nextBtn" class="nextBtn" onClick="nextPrev(1)">Next</button>
                        </span>
                        <span class="btnParent">
                            <button type="button" id="prevBtn" class="prevBtn" onClick="nextPrev(-1)">Previous</button>
                            <br style="clear: both;" />
                        </span>
                    </div>
                    <!--Buttons Ends Here!-->
                    
                </div>
                <!--Container for both Steps & Buttons ends here!-->
                
            </form>
        </div>
        <span id="close-1">&times;</span>
    </div>
<?php
	}
	
	
	function menu_tabs_only($disable_1, $disable_2){
?>
        <nav id="tabbed-menus-cont-1">
            <div id="menus">
                <div id="tabbed-menus">
                    <?php list_members_tab($disable_1, $disable_2); ?>
                </div>
            </div>
        </nav>
<?php
	}
	function list_and_search($disable_1, $disable_2){
?>
		<nav id="tabbed-menus-cont-2">
            <div id="menus">
                <div id="tabbed-menus">
                    <?php list_members_tab($disable_1, $disable_2); ?>
                    <?php search_form(true); ?>
                </div>
            </div>
            <div id="grp-info"></div>
            <div id="menu-controls">
                <a id="control-1" class="petty-links" href="#">Drop Down</a>
                <a id="control-2" class="petty-links selected" href="#">Controls</a>
                <a id="control-3" class="petty-links" href="#">Info</a>
            </div>
        </nav>
<?php
	}
	function search_only($allow_binded){
?>
		<nav id="tabbed-menus-cont-3">
            <div id="menus">
                <div id="tabbed-menus">
                	<?php search_form($allow_binded); ?>
                </div>
            </div>
        </nav>
<?php
	}
	
	function list_members_tab($disable_1, $disable_2){
		global $database;
		global $new_group_labels;
		global $new_group_names;
		global $misceObjs;
?>
		<div>
<?php
			if($disable_1){
				echo "<div id='disable-list-1'></div>";
			}
?>
			<div id="list-mode-menu">
                <label class="radioLarge">
                    <input type="radio" grpid=0 lblid=0 lblname="all" id="0_members" class="list_members memList_mode" name="memList_mode" checked /> All
                </label>
                
<?php
				$all_labels = $new_group_labels->find_all();
				$label_ids = array();
				
				while($rec = $database->get_objectResults($all_labels)){
					if($rec->status == 1){
						//$val = $rec->id."_".strtolower(str_replace(" ", "_", $rec->name));
						$val = $misceObjs->group_table_names($rec->id, $rec->name);
						$label_ids[] = $rec->id;
	?>
						<label class="radioLarge">
							<input type="radio" lblid=<?php echo $rec->id; ?> lblname="<?php echo $rec->name; ?>" class="memList_mode" name="memList_mode" value="<?php echo $val; ?>" /> <?php echo $rec->name; ?>
						</label>
	<?php
					}
				}
?>
			</div>
			<?php
                if($disable_2){
                    echo "<div id='disable-list-2'></div>";
                }
            ?>
            <div id="list-mode-submenu">
<?php
					
					for($i=0; $i<count($label_ids); $i++){
						$all_names = $new_group_names->findMultiple_by_id($label_ids[$i], "label_id");
						$label = $new_group_labels->find_by_id($label_ids[$i], "id");
						$label_name = $label->id."_".strtolower(str_replace(" ", "_", $label->name));
				?>
                		<!--The Groups container-->
						<div id="<?php echo $label_name; ?>" class="link-tabs">
				<?php
						while($rec = $database->get_objectResults($all_names)){
							if($rec->status == 1){
								$id_name = $misceObjs->group_table_names($rec->id, $rec->name);
					?>
								<a href="#" grpid=<?php echo $rec->id; ?> grpname="<?php echo $rec->name; ?>" id="<?php echo $id_name; ?>" class="list_members"><?php echo $rec->name; ?></a>
					<?php
							}
						}
				?>
						</div>
				<?php
					}
?>
				<br style="clear: both;" />
			</div>
		</div>
<?php	
	}
	
	
	function search_form($allow_binded=true){
		global $database;
		global $new_rank;
?>
        <div id="allMem_funcs-container">
            <div class="allMem_funcs">
                <ul>
                    <li id="list-number">Total: <strong style="color: #000;"></strong></li>
                    <?php if($allow_binded){ ?>
                    <li id="list-bind"><!-- value="filter_search"-->
                        <label class="checkboxLarge">
                            <input type="checkbox" id="bind-filter" />
                            <span class="pos_norm"></span>
                        </label>
	                   	<span><strong>Bind Filter</strong></span>
                        <a href="#" class="mini-link">Find</a>
                    </li>
                    <?php } ?>
                    <li id="list-clear" title="Clear all search.">
                        <a href="#" alt="clear-search">Clear</a>
                    </li>
                    <li id="list-id" title="The ID belonging to the member.">
                        <span><input type="number" id="id" style="width: 80px;" class="txt-fieldsShort" min="1" placeholder="ID..." /></span>
                    </li>
                    <li id="list-ages" title="Both must be entered, numbers only.">
                        <span>Age Range: &nbsp;&nbsp;&nbsp;</span>
                        <span><input type="number" id="age-from" style="width: 80px;" class="txt-fieldsShort" min="2" max="80" placeholder="From..." /></span>
                        <span><input type="number" id="age-to" style="width: 80px;" class="txt-fieldsShort" min="2" max="80" placeholder="To..." /></span>
                    </li>
                    <br style="clear: both;" />
                </ul>
            </div>
            <div class="allMem_funcs">
                <ul>
                    <li style="padding-top: 5px">
                        <input type="search" id="list-search" title="First, Other or Last Name. Don't mix!" style="width: 200px;" placeholder="Search Name here..." class="txt-fieldsShort" oninput="this.className = 'txt-fieldsShort'" autofocus />
                    </li>
                    <li>
                        <div class="selectOpt" title="Search by Title" width="150">
                            <select id="list-title">
                                <option>Title:</option>
                                <?php
                                	$all_ranks = $new_rank->find_all();
									while($rec = $database->get_selectedResults($all_ranks)){
										echo "<option value='";
										echo $rec['rank']."'>";
										echo $rec['rank']." ";
										//echo ranks_and_holders($rec['grp_lb'], $rec['grp_nm']);
										echo "</option>";
									}
								?>
                                <option>None</option>
                            </select>
                        </div>
                    </li>
                    <li>
                        <div class="selectOpt" title="Search by Gender" width="150">
                            <select id="list-gender">
                                <option>Gender:</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>None</option>
                            </select>
                        </div>
                    </li>
                    <li>
                        <!--width="150" used by javascript selectForm_scipt.js-->
                        <div class="selectOpt" title="Search by Year-Joined" width="150">
                            <select id="list-year">
                                <option>Year Joined:</option>
                                <?php
                                    //$curr_yr = date("y");
                                    $curr_yr = date("Y");
                                    for($i=$curr_yr; $i>=($curr_yr-10); $i--){
                                        //echo "<option>20{$i}</option>";
                                        echo "<option>{$i}</option>";
                                    }
                                ?>
                                <option>None</option>
                            </select>
                        </div>
                    </li>
                    <br style="clear: both;" />
                </ul>
                
            </div>
        </div>
<?php
	}
	
	
	function notes_keeping(){
?>
		<div id="notes-container">
			<div id='notes-book'>
				<div>
					<span>
						<a href="#" class="play-loader-shorter">Save Your Notes</a>
					</span>
					<span>
						<textarea placeholder="Type your notes..."></textarea>
					</span>
				</div>
				<p></p>
			</div>
			<a id='notes-slider' href="#"></a>
		</div>
<?php
	}
?>