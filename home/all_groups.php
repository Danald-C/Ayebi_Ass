<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	prep_page(2);
	
	$thisMem = $new_member->find_by_id($new_session->user_id, "id");
	
	if(isset($_REQUEST['update-grp-btn'])){
		$label_obj = $new_group_labels->find_by_id($_REQUEST['grp-label'], "id");
		
		$name = $_POST['label-name'];
		if(!empty($name)){
			$label_obj->name = $misceObjs->justOne_char($name);
		}
		$label_obj->status = $_REQUEST['label-status'];
		
		$label_obj->update("id", false);
		
		for($i=1; $i<=$label_obj->num_groups; $i++){
			if(isset($_POST['id_'.$i])){
				$group_obj = $new_group_names->find_by_id($_POST['id_'.$i], "id");
				$old_name = $misceObjs->group_table_names($group_obj->id, $group_obj->name);
			
				$group = $_POST['grp_'.$i];
				if(!empty($group)){
					$group_obj->name = $group;
				}
				$new_name = $misceObjs->group_table_names($group_obj->id, $group_obj->name);
				
				if(isset($_REQUEST['status_'.$i])){
					$group_obj->status = $_REQUEST['status_'.$i];
				}
	
				changeFileName_byID(0, $group_obj->id, $new_name);
				
				$sql = " alter table ".$old_name;
				$sql .= " rename ".$new_name;
				$database->all_Queries($sql);
				
				//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
				//	CHANGE FILE NAMES FOR ATTENDANCE FOR EACH GROUP
				$congreg_file = array("attendance", "congregation.json");
				$open_dir = $misceObjs->openJSON_file("", $congreg_file, true);
				$congreg_arr_old = array($group_obj->id, $group_obj->created_on, $old_name);
				$congreg_arr_new = array($group_obj->id, $group_obj->created_on, $new_name);
				if($misceObjs->getJSON_assocContent($open_dir, array(3, ""), $congreg_arr_old)){
					$this_name = $misceObjs->getJSON_assocContent($open_dir, array(4, $congreg_arr_new), $congreg_arr_old);
					$this_data = $misceObjs->openJSON_file($this_name, $congreg_file, false);
				}
				
				$group_obj->update("id", true);
			}
		}
		
		// ***	KEEPING LOG	***	//
		$content = $thisMem->full_name_1()." made some changes to ";
		$content .= "this groups Label (".$label_obj->name.") on ";
		$history = $misceObjs->save_userHistory($content, $thisMem->id);
		
		$mess = "Changes were made successfully.";
		$new_session->message(successANDfailed_messages($mess, ""));
		redirect_to($_SERVER['PHP_SELF']."?old&label-id={$_REQUEST['grp-label']}&sm=true");
	}
	if(isset($_REQUEST['new-grp-btn'])){
		$name = $_POST['grp_label'];
		$label_name = (!empty($name)) ? $name : "New Label";
		$new_group_labels->name = $misceObjs->justOne_char($label_name);
		$new_group_labels->strict_mode = (isset($_POST['strict-mode'])) ? 1 : 0;
		$new_group_labels->num_groups = $_POST['num-of-grp'];
		$new_group_labels->status = 1;
		if($new_group_labels->create(false)){
			$label_id = $new_group_labels::$new_id;
			$n = 1;
			process_numOF_groups($_POST['num-of-grp'], $n, $label_id);
		
			// ***	KEEPING LOG	***	//
			$suffix = ($_POST['num-of-grp'] == 1) ? "child group" : "children groups";
			$content = $thisMem->full_name_1()." created a new group Label ";
			$content .= "called (".$new_group_labels->name.") wich contains ";
			$content .= $_POST['num-of-grp']." {$suffix} on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
			
			$mess = "<strong>{$label_name}</strong>";
			$mess .= " was created successfully.";
			$new_session->message(successANDfailed_messages($mess, ""));
			redirect_to($_SERVER['PHP_SELF']."?manage-group&sm=true");
		}
		//echo "<strong>{$label_name}</strong> &nbsp; {$_POST['strict-mode']}<br />";
		
	}
	if(isset($_REQUEST['add-grp-btn'])){
		$label_obj = $new_group_labels->find_by_id($_REQUEST['grp-label'], "id");
		$begin_n = $label_obj->num_groups + 1;
		process_numOF_groups($_POST['num-of-grp'], $begin_n, $label_obj->id);
		
		// ***	KEEPING LOG	***	//
		$suffix = ($_POST['num-of-grp'] == 1) ? "child group" : "children groups";
		$content = $thisMem->full_name_1()." added ".$_POST['num-of-grp'];
		$content .= " {$suffix} to this Label ";
		$content .= "(".$label_obj->name.") on ";
		$history = $misceObjs->save_userHistory($content, $thisMem->id);
		
		$label_obj->num_groups += $_POST['num-of-grp'];
		$label_obj->update("id", false);
		
		$suffix = ($_POST['num-of-grp'] == 1) ? " was" : "s were";
		$mess = "New Group{$suffix} successfully added.";
		$new_session->message(successANDfailed_messages($mess, ""));
		redirect_to($_SERVER['PHP_SELF']."?old&label-id={$label_obj->id}&sm=true");
	}
	
	if(isset($_REQUEST['rem-lab'])){
		//echo $_REQUEST['grp-label'];
		$label = $new_group_labels->find_by_id($_REQUEST['grp-label'], "id");
		$tables = $new_group_names->findMultiple_by_id($label->id, "label_id");
		$now = $misceObjs->nowDt_InUnixTS(time());
		
		while($rec_1 = $database->get_objectResults($tables)){
			$grp_name = $misceObjs->group_table_names($rec_1->id, $rec_1->name);
	
			removeFileName_byID_1(0, $rec_1->id);
			removeFileName_byID_2($rec_1, $grp_name, "");
			//removeFileName_byID($rec_1->id);
			$sql_3 = " drop table ".$grp_name;
			$database->all_Queries($sql_3);
			
			// Also remove rank holders
			$new_rank_hldr->delete($rec_1->id, "grp_id", true, false);
		}
			
		$new_group_names->delete($label->id, "label_id", true, false);
		$new_group_labels->delete($_REQUEST['grp-label'], "id", false, false);
		
		$mess = "Removing {$label->name} was successful.";
		$new_session->message(successANDfailed_messages($mess, ""));
		
		redirect_to($_SERVER['PHP_SELF']."?old&sm=true");
	}
	
	
	
	function new_group($mode){
	?>
        <div id="grp-txt-box">
	<?php
			if($mode){
	?>
                <input type="text" id="grp-label" name="grp_label" title="Group Label eg. Ministries, Home-Cell etc.." placeholder="Type a Label for your Groups..." class="txt-fieldsShort" oninput="this.className = 'txt-fieldsShort'" autofocus />
                <label class="checkboxLarge">
                    <input type="checkbox" name="strict-mode" value=1 />
                    <span class="pos_norm"></span>
                </label>
				<span>Strict-Mode</span>
	<?php
			}
	?>
            <input type="number" class="txt-fieldsShort" placeholder="How Many?" />
            <!--<input type="hidden" name="num-of-grp" />-->
			<input type="hidden" id="num-of-grp" name="num-of-grp" />
            <div>
                <a id="add" class="dotted-link play-loader-shorter" href="#">Add</a>
                <a id="rem" class="dotted-link play-loader-shorter" href="#">Remove</a>
            </div>
        </div>
        <div id="generate-forms"></div>
        <input type="submit" 
		<?php
			if($mode){
        		echo "name='new-grp-btn' id='new-grp-btn'";
			}else{
        		echo "name='add-grp-btn' id='add-grp-btn'";
			}
		?> class="nextBtn play-loader-infinite" value="<?php echo ($mode) ? "Create" : "Add"; ?> Now" />
	<?php
	}
	
	function process_numOF_groups($grp_n, $begin_n, $id){
		global $database;
		global $new_session;
		global $new_group_names;
		global $misceObjs;
		
		$now = $misceObjs->nowDt_InUnixTS(time());
		for($i=1; $i<=$grp_n; $i++){
			$group = $_POST['grp_'.$i];
			$new_group_names->label_id = $id;
			if(!empty($group)){
				$new_group_names->name = $misceObjs->justOne_char($group);
			}else{
				$new_group_names->name = "Group ".$begin_n;
				$begin_n+=1;
			}
			$dc = strftime("%Y-%m-%d", $now); // Date Created
			$new_group_names->created_by = $new_session->user_id;
			$new_group_names->created_on = $dc;
			$new_group_names->status = 1;
			if($new_group_names->create(false)){
				$new_id = $new_group_names::$new_id;
				$sql = " create table ";
				$grp_name = $misceObjs->group_table_names($new_id, $new_group_names->name);
				$sql .= "`{$grp_name}`(`id` int primary key auto_increment, `member_id` int null) ";
				$database->all_Queries($sql);
				
				
				// Create attendance keeping file for each group
				$congreg_file = array("attendance", "congregation.json");
				$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
				$congreg_arr = array($new_id, $dc, $grp_name);
				$content = array(array(array(), array(), array()), array(array(), array()));
				$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $content), $congreg_arr);
				$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
			}
		}
				
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
	}
	
	$storeImg_obj;
	
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");

	$ret = (isset($_GET['manage-group'])) ? "index.php" : $_SERVER['PHP_SELF'];
	$ret_req = "";
	if(isset($_GET['new-grp']) || isset($_GET['new']) || isset($_GET['old'])){
		$ret_req = "manage-group";
	}
	$fin = (isset($_GET['new-grp']) || isset($_GET['new']) || isset($_GET['old'])) ? "index.php" : "";
	back_links($ret, $ret_req, $fin, "");
	
?>
        
<div id="all-content">
	<?php
        if(isset($_GET['manage-group'])){
			$new = array($_SERVER['PHP_SELF']."?new", "New Group");
			$old = array($_SERVER['PHP_SELF']."?old", "Old Group");
			new_old_links($new, $old);
		}else{
			if(isset($_GET['new'])){
	?>
    			<form method="post" id="new-group" action="<?php echo $_SERVER['PHP_SELF']; ?>">
	<?php
					new_group(true);
	?>
				</form>
	<?php
			}
			
			if(isset($_GET['old'])){
	?>
                <form method="post" id="old-group" action="<?php echo $_SERVER['PHP_SELF']; ?>">
	<?php
					$all_labels = $new_group_labels->find_all();
					$num = $database->get_numOFrows($all_labels);
					
					if($num >= 1){
	?>
						<article id="groups-controls" style="padding: 5px; border: 1px solid #444;">
	<?php
						$cnt_1 = 1;
						while($rec = $database->get_objectResults($all_labels)){
	?>
							<label class="radioLarge-2">
								<input type="radio" class="grp-label ordinary" name="grp-label" value="<?php echo $rec->id; ?>"
								<?php
									if(isset($_REQUEST['label-id'])){
										if($_REQUEST['label-id'] == $rec->id){
											echo " checked";
										}
									}else{
										if($cnt_1 == 1){
											echo " checked";
										}
									}
								?>
                                 /> <?php echo $rec->name; ?>
							</label>
	<?php
							$cnt_1++;
						}
	?>
						</article>
                        <article style="margin-top: 15px; padding: 0 15px; border: 1px solid #444;">
                        	<ul id="groups-controls">
                                <li id="list-number">Total: <strong style="color: #000;"></strong></li>
                                <li class="link-tabs">
                                	<a class="sel-tab play-loader-shorter" href="#" alt="available">Available</a>
                                </li>
                                <li class="link-tabs">
                                	<a class="play-loader-shorter" href="#" alt="add-more">Add More +</a>
                                </li>
                                <li><span> Groups To This Label.</span></li>
                            </ul>
                        </article>
                        
                        <article id="groups-body-1">
                        	<section id="groups-container">
                            	<div id="list-groups"></div>
                            </section>
                            <div id="caution"></div>
                            <ul class="bottom-controls">
                                <li>
                                    <input type="text" id="label-name" name="label-name" title="Group Label eg. Ministries, Home-Cell etc.." class="txt-fieldsShort" oninput="this.className = 'txt-fieldsShort'" autofocus />
                                </li>
                                <li>
                                    <label class="checkboxLarge">
                                        <input type="checkbox" id="strict-mode" name="strict-mode" value=1 disabled />
                                        <span class="pos_norm"></span>
                                    </label>
									<span>Strict-Mode</span>
                                </li>
                                <li>
                                    <select id="label-status" name="label-status">
                                        <option value=1>On</option>
                                        <option value=0>Off</option>
                                    </select>
                                </li>
                            </ul>
                            <ul class="bottom-controls">
                                <li>
                                    <input type="button" id="remove-label" class="nextBtn play-loader-infinite" value="Remove This Label" />
                                </li>
                                <li>
                                    <input type="submit" name="update-grp-btn" class="nextBtn play-loader-infinite" style="display: none; margin-right: 5px;" value="Apply Changes" />
                                    <span class="cancel"></span>
                                </li>
                                <li>
                                    <a href="#" id="remove-grp" class="dotted-link play-loader-longer">Remove Selected</a>
                                </li>
                            </ul>
                        </article>
                        <article id="groups-body-2" style="display: none;">
                        	<?php new_group(false); ?>
                        </article>
	<?php
					}else{
						echo "<h2>No Groups Available..</h2>";
					}
	?>
				</form>
	<?php
			}
		}
	?>
</div>
               <!-- <div class="optional" style="position: relative; width: 300px;">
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
                	<div>
                    	<input type="text" title="Specify your nationality..." class="txt-fieldsShort" name="nation" placeholder="Do you want to type something?..." alt="Specify your nationality..." />
                    </div>
                </div>-->
    
<?php require_once("_layouts/footer.php"); ?>