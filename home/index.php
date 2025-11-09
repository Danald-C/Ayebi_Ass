<?php
	
	require_once("_layouts/c_e.php");
	
	$now = $misceObjs->nowDt_InUnixTS(time());

	$dir = array("v", "engine");
	$factory_sys_file = array($dir, "system.json");
	$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
	
	if( !$new_session->is_logged_in() || isset($_REQUEST['logout']) || isset($_REQUEST['loguser-out']) ){
		saveMember_list_data(false); // Download all member data
		offedMember_list_data(false);
		//$new_session->unset_All_data();
		
		// ***	KEEPING LOG	***	//
		if(!empty($new_session->user_id)){
			$thisMem = $new_member->find_by_id($new_session->user_id, "id");
			$content = $thisMem->full_name_1()." logged-out on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
		}
		
		// Backup time
		$next_backup = ceil(60*60*24) * 3;
		if($factory_sys[3][1] <= $now){
			$backupfile_1 = DATABASE . "_".date("Y-m-d") . '.sql.zip';
			$backupfile_2 = DATABASE . "_".date("Y-m-d") . '.sql';
			if($database->backup_db_2(true, array($backupfile_1, $backupfile_2))){
				$content = "A System General-Data Backup was made successfully on ";
				$history = $misceObjs->save_userHistory($content, 0);
				$this_date = date("Y-m-d h:i");
				$factory_sys[3][1] = $now + ($next_backup);
				$factory_sys[8][2][0][] = $this_date;
				$factory_sys[8][2][1][] = $backupfile_2;
				$misceObjs->basic_info(2, array($this_date, $backupfile_2));
				$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
				
				$new_session->message(successANDfailed_messages("A general backup was made successfully.", ""));
			}else{
				$misceObjs->combine_messages(successANDfailed_messages("", "An attempt to do a system-backup has failed."));
				$misceObjs->combine_messages(successANDfailed_messages("", "Please contact the software administrator to resolve this."));
				$new_session->message($misceObjs->combine_all_messages);
			} 
		}
		//$new_session->unset_loggedInUser();
		//$misceObjs->endAll_sessions();
		endAll_sessions();
		
		redirect_to("user.php?sm=true");
		//$new_session->logout();
	}
	
	if(isset($_REQUEST['page'])){
		if (!$new_session->grantAll_data() && isset($_REQUEST['req-data'])) {
			$new_session->requestAll_data();
			saveMember_list_data(true); // Download all member data
			offedMember_list_data(true);
		}
		$req = "?";
		if($_REQUEST['page'] == "all_attendance"){
			$req .= "open-book";
		}
		if($_REQUEST['page'] == "all_ranks"){
			$new_session->access_ranksManager();
			$new_session->unset_returnPage();
			$new_session->return_page(array("index", ""));
			$req .= "request=create";
			//echo $_REQUEST['page'].".php".$req;
		}
		if($_REQUEST['page'] == "system"){
			$req .= "user";
		}
		redirect_to($_REQUEST['page'].".php".$req);
	}
	
	if(isset($_REQUEST['from-att'])){
		//find_backsliding();
	}
	
	
	
	if(isset($_COOKIE['keep-log'])){
		setcookie("keep-log", "", $now - 3600, "/");
	}
	if(isset($_COOKIE['page-active'])){
		setcookie("page-active", "", $now - 3600, "/");
	}
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;

	require_once("_layouts/header.php");
?>
        
        <div id="content-index">
        	<div style="position: relative;">
            	<h2 id="add-member"><a href="#">Add a Member</a></h2>
                <ul>
                    <li><a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF']; ?>?page=tmp_members">Add Temporary</a></li>
                </ul>
            </div>
        	<div id="find-member" style="position: relative;">
            	<h2>
                    <a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF']; ?>?page=all_members&req-data">Member Manager</a>
				</h2>
                <ul>
                    <li><a class="play-loader-infinite" href="<?php echo "activate_members.php?action=open"; ?>">Deactivated Members</a></li>
                    <li>
						<a class="play-loader-infinite" href="<?php echo "all_groups.php?manage-group"; ?>">Group Manager</a>
					</li>
                    <li>
						<a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF']."?page=all_ranks"; ?>">Ranks Manager</a>
					</li>
                </ul>
			</div>
            <div style="position: relative;">
                <h2>
					<!-- <a class="play-loader-shorter" href="<?php //echo $new_session->su == 1 ? "user_manager.php" : "#"; ?>">Users Manager</a> -->
					<a class="play-loader-infinite" href="<?php echo "user_manager.php"; ?>">Users Manager</a>
				</h2>
                <ul>
                    <li>
						<!-- <a class="play-loader-shorter" href="<?php //echo $new_session->su == 1 ? "user_log.php" : "#"; ?>">Users History</a> -->
						<a class="play-loader-infinite" href="<?php echo "user_log.php"; ?>">Users History</a>
					</li>
                </ul>
            </div>
        	<div style="position: relative;">
            	<h2><a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF']; ?>?page=all_attendance&req-data">Open Attendance Book</a></h2>
                <ul>
                    <li>
						<!-- <a class="play-loader-shorter" href="<?php //echo $new_session->su == 1 ? $_SERVER['PHP_SELF']."?page=programs_manager&req-data" : "#"; ?>">Programs Manager</a> -->
						<a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF']."?page=programs_manager&req-data"; ?>">Programs Manager</a>
					</li>
                    <li>
						<!-- <a class="play-loader-shorter" href="<?php //echo $new_session->su == 1 ? $_SERVER['PHP_SELF']."?page=finance_manager&req-data" : "#"; ?>">Finance Manager</a> -->
						<a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF']."?page=finance_manager&req-data"; ?>">Finance Manager</a>
					</li>
                </ul>
			</div>
        	<div style="position: relative;">
            	<h2><a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF']; ?>?logout">Log Out</a>
                </h2>
                <ul>
                    <li><a class="play-loader-infinite" href="<?php echo $_SERVER['PHP_SELF'] ?>?page=system&req-data">Personalize</a></li>
                </ul>
            </div>
        </div>
        
        <?php registerForm($update=false); ?>
        
        <?php require_once("_layouts/footer.php"); ?>
        
		<?php
            if($new_session->user_id == 1 && $new_session->is_logged_in()){
	            echo "<div><a id='exp' href=''>Here...</a></div>";
            }
        ?>