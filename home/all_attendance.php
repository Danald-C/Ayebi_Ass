<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	
	if(isset($_GET['request_disp'])){
		$name = "";
		$req = "";
		$type_id = false;
		//echo "LOOK HERE..".$_GET['view'];
		if(isset($_GET['view'])){
			$name = "view=".$_GET['view'];
			$type_id = true;
		}else{
			if(isset($_GET['bs'])){ // Backsliding
				if($_GET['bs'] == 2){
					$name = "backsliders=".$_GET['backsliders'];
					$type_id = true;
				}
				if($_GET['bs'] == 1){
					$req = "old";
				}
			}
		}
		if($type_id){
			$req = $name."&type_id=".$_GET['type_id'];
		}
		$new_session->access_displayMemberManager();
		$new_session->return_page(array("all_attendance.php", $req));
		redirect_to("display_member.php?on_id=".$_GET['on_id']);
	}else{
		$new_session->unset_returnPage();
	}
	
	$now = time();
	
	if(isset($_GET['update'])){
		$update = $_GET['update'];
	}
	if(isset($_GET['view'])){
		$view = $_GET['view'];
	}
	if(isset($_GET['backsliders'])){
		$backsliders = $_GET['backsliders'];
	}
	if(isset($_GET['type_id'])){
		$type_id = $_GET['type_id'];
	}
	
	$get_subj = false;
	$page_id;
	$request;
	if(isset($update)){
		$page_id = $update;
		$request = "update=";
		$get_subj = true;
	}
	if(isset($view)){
		$page_id = $view;
		$request = "view=";
		$get_subj = true;
	}
	if(isset($backsliders)){
		$page_id = $backsliders;
		$request = "backsliders=";
		$get_subj = true;
	}
	
	$output = "Attendance Register > ";
	if($get_subj){
		$reg_page = $new_register->find_by_id($page_id, "id");
		if(!isset($reg_page->id)){
			redirect_to($_SERVER['PHP_SELF']."?old");
		}
		
		// type_id isn't available in the new so fix here
		if(!isset($_GET['type_id'])){
			$type_id = $reg_page->type_id;
		}else{
			$type_id = $_GET['type_id'];
		}
		
		$sel_pages = array();
		$all_regs = $new_register->findMultiple_by_id($type_id, "type_id");
		$ret_num = $database->get_numOFrows($all_regs);
		if($ret_num > 0){
			while($rec = $database->get_associativeResults($all_regs)){
				$sel_pages[] = $rec['id'];
			}
		}
		if(count($sel_pages) >= 2){
			if($misceObjs->val_exist($page_id, $sel_pages)){
				$prev = $misceObjs->valIn_arr-1;
				$curr = $misceObjs->valIn_arr;
				$next = $misceObjs->valIn_arr+1;
			}
		}
		
		$department = ranks_and_deps($reg_page->type_id, false);
		if(isset($update)){
			$output .= "Update Page";
		}
		if(isset($view)){
			$output .= "View Page";
		}
		if(isset($backsliders)){
			$output .= "Backsliding Page";
		}
		$output .= " > ";
		$output .= $department;
	}
	if(isset($_GET['new'])){
		$output .= "New Page";
	}
	if(isset($_GET['old'])){
		$output .= "Existing Pages";
	}
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;

	require_once("_layouts/header.php");
?>
    
<?php
	notes_keeping();
	
	$finish;
	$book_front;
	//$req_link = "?";
	if(!isset($_GET['open-book'])){
		$finish = "index.php";
		$req_link = "open-book";
		$book_front = $_SERVER['PHP_SELF'];
	}else{
		$finish = "";
		$req_link = "from-att";
		$book_front = "index.php";
	}
	back_links($book_front, $req_link, $finish, "from-att");
	
	if(isset($update) || isset($view) || isset($backsliders)){
		if(count($sel_pages) >= 2){
		?>
			<ul id="prev-next-link" style="position: fixed; top: 400px; right: 0;">
				<?php
                	echo "<li style='height: 45px;'>";
					if($prev >= 0){
				?>
                	<a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?".$request.$sel_pages[$prev]."&type_id=".$_GET['type_id']; ?>"> &laquo; Prev Page</a>
                <?php
                	}
					echo "</li><li style='height: 45px;'>";
					if($next < count($sel_pages)){
				?>
					<a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?".$request.$sel_pages[$next]."&type_id=".$_GET['type_id']; ?>"> &raquo; Next Page</a>
                <?php
					}
					echo "</li>";
				?>
			</ul>
		<?php
		}
	}
	
	
	
	echo "<div id='all-content'>";
	echo "<article id='all-attendance'>";
	if(isset($_GET['open-book'])){
		if(isset($_COOKIE['keep-log'])){
			setcookie("keep-log", "", $now - 3600, "/");
		}
		if(isset($_COOKIE['page-active'])){
			setcookie("page-active", "", $now - 3600, "/");
		}
			
		// Opened in async_request_11.php
		$new_session->unsetCurr_id();
		
		$new = array($_SERVER['PHP_SELF']."?new", "New Page");
		$old = array($_SERVER['PHP_SELF']."?old", "Old Pages");
		new_old_links($new, $old);
	?>
	<a href="all_attendance_2.php">View Sheet</a>
    <?php
	}else{
		//$disable_1 = (isset($update) || isset($view)) ? true : false;
		$disable_1 = (isset($update)) ? true : false;
		$disable_2 = $disable_1;
		
		if(isset($_GET['old'])){
			menu_tabs_only($disable_1, $disable_2);
		}else{
			list_and_search($disable_1, $disable_2);
		}
		
		if(!isset($_GET['old'])){
	?>
			<a id="controls-btn" href="">Expand/Collapse Controls</a>
            <ul id="funcs-1">
				<li id="att" class="list-number">Present: <strong style="color: #000;"></strong></li>
				<li id="abs" class="list-number">Absent: <strong style="color: #000;"></strong></li>
				<?php
					if(!isset($view) && !isset($backsliders)){
                    
					$track = false;
                    $track_val = 0;
                    if(isset($update)){
                        $reg = $new_register->find_by_id($update, "id");
                        if(!isset($reg->id)){
                            redirect_to($_SERVER['PHP_SELF']."?old");
                        }else{
                            if($reg->state == 1){
                                //echo "checked";
                                $track = true;
                                $track_val = 1;
                            }
                        }
                    }else{
                        //echo "checked";
                        $track = true;
                        $track_val = 1;
                    }
                ?>
                <li id="clear-tools-3">
                    <!--<a href="#" class="track" data=2 state=<?php echo $track_val; ?>>Tracked</a>-->
                    <a href="#" class="track" bs=2 state=<?php echo $track_val; ?>>Tracked</a>
                </li>
            <?php } ?>
            <?php if(isset($view)){ ?>
                <li>
                <label class="radioLarge-2">
                    <input type="radio" class="view-state ordinary" name="view-state" value=1 checked /> Present
                </label>
                <label class="radioLarge-2">
                    <input type="radio" class="view-state ordinary" name="view-state" value=0 /> Absent
                </label>
                </li>
                <li>
                    <a id="export-excel-1" class="play-loader-shorter dotted-link" href="#">Save This List</a>
                </li>
            <?php } ?>
                <li id="close-book">
					<a class="play-loader-infinite dotted-link" href="all_attendance_2.php">View Sheet</a>
                    <a class="play-loader-shorter dotted-link" href="<?php echo $_SERVER['PHP_SELF']."?open-book&sm=true"; ?>" id="att-front">Close Book</a>
                </li>
                <?php
                if(isset($update) || isset($view) || isset($backsliders)){
                    $page_type = array(array("update", "view", "backsliders"), array("Update", "View", "BACKSLIDERS"));
                ?>
                <li id="other-pages">
                    <?php
                    if(isset($backsliders)){
                        for($i=0; $i<2; $i++){
                    ?>
                            <a class="play-loader-infinite dotted-link" href="<?php echo ($new_session->su == 1) ? $_SERVER['PHP_SELF']."?{$page_type[0][$i]}={$page_id}&type_id={$type_id}" : "#"; ?>"><?php echo $page_type[1][$i]; ?></a>
                    <?php
                        }
                    }else{
                        if(isset($update)){
                    ?>
                            <a class="play-loader-infinite dotted-link" href="<?php echo ($new_session->su == 1) ? $_SERVER['PHP_SELF']."?{$page_type[0][1]}={$page_id}&type_id={$type_id}" : "#"; ?>"><?php echo $page_type[1][1]; ?></a>
                    <?php
                        }
                        if(isset($view)){
                    ?>
                            <a class="play-loader-infinite dotted-link" href="<?php echo ($new_session->su == 1) ? $_SERVER['PHP_SELF']."?{$page_type[0][0]}={$page_id}&type_id={$type_id}" : "#"; ?>"><?php echo $page_type[1][0]; ?></a>
                    <?php
                        }
                    ?>
                        <a class="play-loader-infinite dotted-link" href="<?php echo ($new_session->su == 1) ? $_SERVER['PHP_SELF']."?{$page_type[0][2]}={$page_id}&type_id={$type_id}" : "#"; ?>"><?php echo $page_type[1][2]; ?></a>
                    <?php
                    }
                    ?>
                </li>
                <?php } ?>
                <li>
                    <input type="text" id="attendance-subject" title="Subject To This Attendance Page.." style="width: 300px;" placeholder="Attendance Subject Here..." class="txt-fieldsShort" value="<?php echo ($get_subj) ? $reg_page->subject : ""; ?>" oninput="this.className = 'txt-fieldsShort'" autofocus />
                </li>
                <li id="clear-tools-2" title="Check/Uncheck All.." style="padding: 5px 10px;">
                    <label class="checkboxLarge">
                        <input type="checkbox" />
                        <span class="pos_norm"></span>
                    </label>
                    <span>All</span>
                </li>
                <?php
					if(isset($view) || isset($backsliders)){
                ?>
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
                <?php
					}
                ?>
				<!-- <li id="debug" class="list-number"></li> -->
                
				<br style="clear: both;" />
			</ul>
            <ul id="funcs-2" style="background-color: #eee; font-size: 1.1em;">
                <li id="path-description"><strong>You are currently here:</strong>
                	<?php
						echo $output;
					?>
                </li>
                <li id="reg-date"></li>
                
				<br style="clear: both;" />
            </ul>
			<?php
                if(isset($view) || isset($backsliders)){
            ?>
            <ul id="funcs-2">
                <li id="page-info"></li>
                
				<br style="clear: both;" />
            </ul>
			<?php
				}
         
		}else{
			if(isset($_COOKIE['keep-log'])){
				setcookie("keep-log", "", $now - 3600, "/");
			}
			if(isset($_COOKIE['page-active'])){
				setcookie("page-active", "", $now - 3600, "/");
			}
			
	?>
            <ul id="funcs-2" style="background-color: #eee; font-size: 1.1em;">
                <li class="page-info">You are currently here:</li>
                <li class="page-info"></li>
                
				<br style="clear: both;" />
            </ul>
    		<ul id="categories" title="<?php echo $output; ?>" su="<?php echo $new_session->su; ?>">
            	<!--Contents are served by JavaScripts-->
            </ul>
            <div id="new-page"></div>
	<?php
		}
		
		if(isset($_GET['new']) || isset($update) || isset($view) || isset($backsliders)){
			// We need this for async_request_11.php. It's carrying register id
			@$new_session->current_id($update);
	
			// When we're in the middle of adding & the page refreshed
			// continure as update with same id
			if(isset($_COOKIE['page-active'])){
				$page_id = $_COOKIE['page-active'];
				setcookie("page-active", "", $now - 3600, "/");
				
				// This cookie is used to avoid page refresh during adding
				// new & unfinished attendance
				redirect_to($_SERVER['PHP_SELF']."?update=".$page_id);
			}
	?>
                
            <div id="show-attendance">
                <div id="attendance-members" class="att-conts" <?php if(isset($type_id)){ echo "tpeid=".$type_id; } ?> pgeid=<?php
					if(isset($update)){
						echo $update;
					}
					if(isset($view)){
						echo $view;
					}
					if(isset($backsliders)){
						echo $backsliders;
					}
				?>></div>
            </div>
	<?php
    	}
	?>
    	<div id="bottom-funcs" uid=<?php echo $new_session->user_id; ?> su=<?php echo $new_session->su; ?>>
            <!--<a class="play-loader-shorter dotted-link" href="<?php //echo $_SERVER['PHP_SELF']."?open-book&sm=true"; ?>" id="att-front">Close Book</a>-->
            <?php
				//if($new_session->user_id == 1 || $new_session->su == 1){
			?>
            		<!--<a href="#" id="r-page" class="dotted-link r-page">Remove Selected</a>-->
            <?php //}
			
            	$caption = "Hello, can u receive me?";
				$content = array("attendance-members", $caption, "false");
			?>
            <!--<a  href="print_page.php" target="_blank" class="dotted-link print-view" onClick="savePrint_content('attendance-members', '<?php //echo "Hello, can u receive me?"; ?>', '<?php //echo "false"; ?>')" title="Print this sheet.">Print This List</a>-->
            <a  href="print_page.php" target="_blank" class="dotted-link print-view" onClick="savePrint_content('<?php echo $content; ?>', 'mem_page')" title="Print this sheet.">Print This List</a>
            <br style="clear: both;" />
        </div>
    <?php
	}
	echo "</article>";
	echo "</div>";
	require_once("_layouts/footer.php"); ?>