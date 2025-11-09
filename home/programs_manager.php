<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	prep_page(2);
	
	$factory_prog_file = array("attendance", "programs.json");
	$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
	//$all_progs = $factory_prog[0];
	$all_progs = $factory_prog;
	
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");
	
	$dest_page = "index.php";
	$page_req = "";
	$finish = "";
	if(isset($_GET['define-prog'])){
		$dest_page = $_SERVER['PHP_SELF'];
		$finish = "index.php";
	}
	if(isset($_GET['prog'])){
		$dest_page = $_SERVER['PHP_SELF'];
		$page_req = "define-prog=".$_GET['prog-set'];
		$finish = "index.php";
	}
	back_links($dest_page, $page_req, $finish, "");
?>
	<div id="all-content">
		<article id="programs">
		<span style="display: block; background-color: #d3fbd7; padding: 10px;">This Section was inspired by Gabriel Akandawein Ananya of The CoP, Dobro District English Assembly <em>(Champion English Presiding Baako P3)</em>. Thank you Gabriel Akandawein Ananya!</span>
            <p id="prog-caution"></p>
        	<?php
				if(isset($_GET['prog'])){
					list_and_search(false, false);
				}
				
				
				if(isset($_GET['define-prog'])){
					$prog_set_i = $_GET['define-prog'];
			?>
				<ul id="prev-next-link" style="position: fixed; top: 400px; right: 0;">
                    <li style='height: 45px;'>
                    <?php if($prog_set_i >= 1){ ?>
                    <a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?define-prog=".($prog_set_i-1); ?>"> &laquo; Prev Page</a>
                    <?php } ?>
                    </li><li style='height: 45px;'>
                    <?php if($prog_set_i < count($all_progs)-1){ ?>
                    <a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?define-prog=".($prog_set_i+1); ?>"> &raquo; Next Page</a>
                    <?php } ?>
                    </li>
                </ul>
			<?php
					$corres_sms_data = $all_progs[$prog_set_i][3][0];
					$due_date = ceil(60*60*24) * 1;
					$due_date = date("Y-m-d", time()+$due_date);
					//print_r($all_progs[$prog_set_i][0][0][2][2]);
					//echo "See it here..".$_GET['define-prog'];
			?>
					
					<div class="all-prog-desc"><span>Overall Theme:</span>
						<span class="theme-name" style="font-size: 1.2em;"> <?php echo $all_progs[$prog_set_i][2]; ?>
						</span>
						<span class="theme-change">
						<input type="text" value="<?php echo $all_progs[$prog_set_i][2]; ?>" placeholder="New Overall Theme Here.." />
						</span>
					</div>
					<div class="all-prog-desc">
						<ul>
                        	<li style="float: left; width: 45%; margin-right: 50px;">
			<?php
							$from = $all_progs[$prog_set_i][1][0][0];
							$to = $all_progs[$prog_set_i][1][1][0];
							$days = $all_progs[$prog_set_i][1][2];
							if($days == 1){
								echo "<strong>On:</strong> ".$from;
							}else{
								echo "<strong>From:</strong> ".$from." <br /><strong>To:</strong> ".$to;
								echo "<br />".$days." days event.";
							}
			?>
                            <div id="constrain" style="line-height: 40px; margin: 20px 0 20px 0;" cnstrn=<?php echo $all_progs[$prog_set_i][3][1]; ?>>      			
                                <label class="checkboxLarge" style="float: left;">
                                    <input type="checkbox" <?php echo ($all_progs[$prog_set_i][3][1] == 1) ? "checked" : "" ?> disabled />
                                    <span class="pos_norm"></span>
                                </label>
                                <span><strong>Constrain</strong>&nbsp;&nbsp;&nbsp;<em>All Days shall have same Activity/ies when ticked. (To be set once &amp; unchangeable.)</em></span>
                            </div>
						</li>
						<li id="sms-controls" style="float: left; width: 350px;">Check/Uncheck Auto to turn on/off automatic SMS..
							<ul>
								<li style="float: left;">Auto</li>
								<li style="float: left;">&nbsp;&nbsp;Days Interval</li>
								<li title="Personalize the SMS..">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
							</ul>
							<ul style="height: 50px;">
								<li style="float: left;">
									<label class='checkboxLarge'>
									<input type="checkbox" <?php echo ($corres_sms_data[0] == 1) ? "checked" : ""; ?> />
									<span class="pos_norm"></span>
									</label>
								</li>
								<li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="number" style="display: <?php echo ($corres_sms_data[0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $corres_sms_data[1]; ?>" title="Days interval.." min="3" />
								</li>
								<li title="Personalize the SMS..">
									<label class="checkboxLarge" style="display: <?php echo ($corres_sms_data[0] == 1) ? "inline-block" : "none"; ?>;">
										<input type="checkbox" <?php echo ($corres_sms_data[2] == 1) ? "checked" : ""; ?> />
										<span class="pos_norm"></span>
									</label>
								</li>
							</ul>
                            <ul>
                                <li td="<?php echo date("Y-m-d"); ?>"><label style="display: <?php echo ($corres_sms_data[0] == 1) ? "inline-block" : "none"; ?>;">Begining From:<br /> <input type="date" value="<?php echo $all_progs[$prog_set_i][0][0][2][2]; ?>" style="font-size: 1.1em; padding: 10px;" /></label></li>
                            </ul>
						</li>
						<br style="clear: both;" />
						</ul>
					</div>
					
			<?php
					$now = $misceObjs->nowDt_InUnixTS(time());
					$now_state = 0;
					$start_time = strtotime($all_progs[$prog_set_i][1][0][1]);
					$end_time = strtotime($all_progs[$prog_set_i][1][1][1]);
					$up_one = ceil(60*60*24) * 1;
					if(date("Y-m-d", $now+$up_one) < date("Y-m-d", $start_time)){
						$now_state = 2;
					}
					if(date("Y-m-d", $now+$up_one) == date("Y-m-d", $start_time)){
						$now_state = 1;
					}
					if(date("Y-m-d", $now-$up_one) == date("Y-m-d", $end_time)){
						$now_state = 1;
					}
					if(date("Y-m-d", $now-$up_one) > date("Y-m-d", $end_time)){
						$now_state = 3;
					}
					
					$color = "";
					if($now_state == 2){
						//$color = "ffe0b3";
						$color = "rgba(255, 224, 179, 0.3)";
					}
					// It's Today / In Programs Days
					if($now_state == 0){
						//$color = "d3fbd7";
						$color = "rgba(211, 251, 215, 0.3)";
					}
					// Tommorow or Yesterday
					if($now_state == 1){
						//$color = "ffffb3";
						$color = "rgba(255, 255, 179, 0.3)";
					}
					// It Ended Long Ago
					if($now_state == 3){
						//$color = "fbd3d3";
						$color = "rgba(251, 211, 211, 0.3)";
					}
			?>
                    <div id="prog-set" pind=<?php echo $prog_set_i; ?> style="border: 1px solid <?php echo "{$color}"; ?>;">
                    	<!--Days Tabs Container-->
                        <div id="universal-tabs" style="background-color: <?php echo "{$color}"; ?>;">
	                    	<!--Days Tabs-->
                            <!--The ith Tab selected is the same ith Data selected below-->
                            <?php
								for($i=0; $i<count($all_progs[$prog_set_i][0]); $i++){
									$day = $i+1;
                                    echo "<a id={$i} href='#'>Day {$day}</a>";
                                }
                            ?>
                        </div>
                        <!--Days Data Container-->
                        <ul id="universal-data" pset=<?php echo $prog_set_i; ?>>
                            <?php
								$all_days = $all_progs[$prog_set_i][0];
								$to_date = strtotime($all_progs[$prog_set_i][1][1][1]);
								$ended = (date("Y-m-d") > date("Y-m-d", $to_date)) ? true : false;
								for($i=0; $i<count($all_days); $i++){
									$each_day = $all_days[$i];
								
									$today_date = strtotime($each_day[2][0][1]);
									$today_date = date("Y-m-d", $today_date);
									$day_ended = (date("Y-m-d") >= $today_date) ? true : false;
								//print_r($all_days[$i]);
							?>
			                        <!--Days Data-->
                                    <li id="<?php echo $i; ?>" class="universal-data">
                                    	<div id="day-theme">
                            				<span class="theme-name">
							<?php
											echo "<p>";
											if($each_day[1] != ""){
												echo "Daily Theme: <strong>{$each_day[1]}</strong>";
											}else{
												echo "<em>No Theme for this Day</em>";
											}
											echo "</p>";
							?>
                                            </span>
                                            <span class="theme-change">
                                                <input type="text" value="<?php echo $each_day[1]; ?>" placeholder="New Daily Theme Here.." />
                                                <input type="button" class="nextBtn play-loader-shorter" value="Apply" />
                                            </span>
                                            <a href="#">Change Theme</a>
                            			</div>
                                        <div class="misc-info">Day's Date: <?php echo $each_day[2][0][0]; ?></div>
                                        <div class="misc-info">
                                            <div>
                                            	<select>
                                                	<option value=1>WhatsApp</option>
                                                	<option value=2 selected>SMS</option>
                                                	<option value=3>Email</option>
                                                </select>
                                            </div>
                                            <div>
                                            	<span></span>
                                            	<span></span>
                                            </div>
                                        </div>
                                        <div class="prog-sections">
                                            <label>
                                                <input type="radio" name="<?php echo "prog-state-{$i}"; ?>" value=1 checked <?php echo ($ended || $day_ended) ? "disabled" : ""; ?> /> Existing
                                            </label>
                                            <label>
                                                <input type="radio" name="<?php echo "prog-state-{$i}"; ?>" value=2 <?php echo ($ended || $day_ended) ? "disabled" : ""; ?> /> Add New +
                                            </label> Programs / Order Of Events
                                        </div>
                                        <div id="prog-sections-old" class="prog-sections">
							<?php
										if(count($each_day[0]) > 0){
											for($j=0; $j<count($each_day[0]); $j++){
												$each_prog = $each_day[0][$j][0];
												
												$row_caption = $each_prog[0];
												$row_data = $each_prog[1];
												$row_gen_data = $each_prog[2];
												
												echo "<section>";
												echo "<h3 style='background-color: #cce6ff; padding: 10px;'>Program No.: ".($j+1);
												echo " [ ".$each_day[0][$j][1];
												echo " ] <a id='{$j}' class='rem-prog' href='";
												//echo $_SERVER['PHP_SELF']."?define-prog={$prog_set_i}";
												echo "#";
												echo "'>Remove Program</a></h3>";
												echo "<ul style='background-color: #f2f2f2; overflow: auto;'>";
												echo "<li class='change-activity' style='float: left; padding: 10px; border: 1px solid #eee;'>";
												if(!$ended && !$day_ended){
													echo "<a class='ch-opts' id='{$j}' href='#'>Change</a>";
												}
												echo "</li>";
												echo "<li style='float:left; border: 1px solid #eee;'>";
												for($k=0; $k<count($row_caption); $k++){
													echo "<div style='float: left; height: 50px; overflow: auto; font-weight: bold; width: 195px; padding: 10px; border: 1px solid #eee;'>";
													echo $k+1;
													echo ". ";
													echo strtoupper($row_caption[$k]);
													echo "</div>";
													//echo ", ";
												}
												echo "</li>";
												echo "<br style='clear: both;' />";
												echo "</ul>";
												echo "<ul style='width: 730px; border: 1px solid #ccc; overflow: auto;'>";
												echo "<li style='float: left; padding: 10px; border: 1px solid #eee;'>";
												if(!$ended && !$day_ended){
													echo "<a class='ch-opts' href='";
													echo $_SERVER['PHP_SELF']."?prog-action=data&prog-set=".$prog_set_i."&day={$i}&prog={$j}";
													echo "'>Change</a>";
												}
												echo "</li>";
												echo "<li id='{$j}' style='float:left; width: 651px; border: 1px solid #eee;'>";
												$data_exist = array();
												for($k=0; $k<count($row_data); $k++){
													echo "<div id='{$k}' style='float: left; height: 200px; overflow: auto; width: 195px; padding: 10px; border: 1px solid #eee;'>";
													echo $k+1;
													echo ". ";
													if(count($row_data[$k]) > 0){
														$data_exist[] = 1;
														for($l=0; $l<count($row_data[$k]); $l++){
															$name = $row_data[$k][$l][1];
															$cont = $row_data[$k][$l][2];
															echo "<a class='occupant' id='{$l}' href='#'>";
															echo "Name: ";
															echo $name.", ";
															echo "Contact: 0";
															echo $cont."</a>";
														}
													}else{
														$data_exist[] = 0;
														echo "Cell is empty..";
													}
													echo "</div>";
													//echo ", ";
												}
												echo "</li>";
												echo "<br style='clear: both;' />";
												echo "</ul>";
												echo "<ul style='width: 730px; border: 1px solid #ccc; overflow: auto;'>";
												echo "<li style='float: left; padding: 10px; border: 1px solid #eee;'>";
												if(!$ended && !$day_ended){
													echo "<a id='{$j}' class='ch-opts' href='";
													if($misceObjs->val_exist(1, $data_exist)){
														echo $_SERVER['PHP_SELF']."?prog-action=sms&prog-set=".$prog_set_i."&day={$i}&prog={$j}";
													}else{
														echo "#";
													}
													echo "'>Change</a>";
												}
												echo "</li>";
												echo "<li style='float:left; border: 1px solid #eee;'>";
												for($k=0; $k<count($row_gen_data[0]); $k++){
													echo "<div style='float: left; height: 200px; overflow: auto; width: 195px; padding: 10px; border: 1px solid #eee;'>";
													echo $k+1;
													echo ". ";
													if(count($row_gen_data[0][$k]) > 0){
														for($l=0; $l<count($row_gen_data[0][$k]); $l++){
															$sms_text = $row_gen_data[0][$k][$l][1];
															echo "<span>";
															echo $sms_text;
															echo "</span>";
														}
													}else{
														echo "SMS Text is empty..";
													}
													echo "</div>";
												}
												echo "</li>";
												echo "<br style='clear: both;' />";
												echo "</ul>";
												echo "</section>";
											}
										}else{
											echo "<em>No Program for this day..</em>";
										}
							?>
                                        </div>
                                        <div id="prog-sections-new" class="prog-sections">
                                        	<div id="prog-comp-work">
                                                <input type="text" placeholder="Name/Description. Example: Morning Session.." />
                                                <input type="text" class="req" placeholder="Add an Activity. Example: Opening Remarks.." />
                                                <input type="button" class="nextBtn play-loader-shorter" value="Add Activity" />
                                            </div>
                                            <div id="prog-comp-show">
                                            </div>
                                        </div>
                                    </li>
							<?php
                                }
                            ?>
                        </ul>
                    </div>
			<?php
				//}elseif(isset($_GET['prog'])){
				}elseif(isset($_GET['prog-action'])){
					$prog_set = $_GET['prog-set'];
					$day = $_GET['day'];
					$index = $_GET['prog'];
					
					$curr_day = $all_progs[$prog_set][0][$day];
					$curr_day_data = $all_progs[$prog_set][0][$day][0];
					$curr_day_theme = $all_progs[$prog_set][0][$day][1];
					$sel_prog = $all_progs[$prog_set][0][$day][0][$index];
					$sel_prog_data = $all_progs[$prog_set][0][$day][0][$index][0];
					$sel_prog_name = $all_progs[$prog_set][0][$day][0][$index][1];
					if($_GET['prog-action'] == "data"){
			?>
                        <ul id="this-prog" pset=<?php echo $prog_set; ?> day=<?php echo $day; ?> ind=<?php echo $index; ?>>
                            <li id="prog-info"><!--Program Info Display--></li>
                            <li id="cell-info"><!--Cell Info Display--></li>
                            <li id="add-mem-data"><!--Add Member Data Box Display--></li>
                            <li id="mem-list"><!--Member List Display--></li>
                        </ul>
            <?php
					}
					if($_GET['prog-action'] == "sms"){
						//print_r($sel_prog_data);
			?>
            			<ul id="this-prog" pset=<?php echo $prog_set; ?> day=<?php echo $day; ?> ind=<?php echo $index; ?>>
                        </ul>
            <?php
					}
				}else{
            ?>
        	<div id="first-screen-new">
            	<h3>Start a new Program</h3>
                <input type="text" id="prog-subj" placeholder="General Subject/Theme here.." style="width: 90%;" autofocus />
                <label>From: <input type="date" id="from" class="req" /></label>
                <label>To: <input type="date" id="to" class="req" /></label>
                <div style="line-height: 40px; margin: 20px 0 20px 0;">      			
                    <label class="checkboxLarge" style="float: left;">
                        <input type="checkbox" />
                        <span class="pos_norm"></span>
                    </label>
                    <span><strong>Constrain</strong>&nbsp;&nbsp;&nbsp;<em>All Days shall have same Activity/ies when ticked. (To be set once &amp; unchangeable.)</em></span>
                </div>
				<input type="button" class="nextBtn play-loader-shorter" value="Start Now" />
            </div>
        	<div id="first-screen-old">
            	<!--<h3>Existing Program</h3>-->
            </div>
            <?php
				}
			?>
        </article>
    </div>
	<?php require_once("_layouts/footer.php"); ?>