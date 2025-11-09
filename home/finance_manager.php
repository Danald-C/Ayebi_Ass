<?php
	
	require_once("_layouts/c_e.php");
	$arr = $misceObjs->get_enc_fn("attendance", "finance");
	$fnc = $misceObjs->openJSON_file("", $arr, true);

	prep_page(1);
	prep_page(2);
	prep_page(4, $fnc[2][1]);
	
	if(isset($_GET['request_disp'])){		
		$new_session->access_displayMemberManager();
		$new_session->return_page(array("finance_manager.php", ""));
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
	
	$dest_page = "index.php";
	$page_req = "";
	$finish = "";
	back_links($dest_page, $page_req, $finish, "");
?>
	<div id="all-content">
		<article id="finance">
				<?php
					list_and_search(false, false);
				?>
			<section id="universal-tabs">
				<?php
					$tabs = array("New Entry", "All Entries", "Accounts", "Authorized Users", "Stats");
					
					for($i=0; $i<count($tabs); $i++){
						echo "<a href='#'>{$tabs[$i]}</a>";
					}
				?>
			</section>
			<ul id="universal-data">
				<li id="new-entry" class="universal-data">
					<div id="sel-entry-type">
						<label class="radioLarge-2">
							<input type="radio" class="ordinary" name="entry-type" value=1 checked /> Custom
						</label>
						<label class="radioLarge-2">
							<input type="radio" class="ordinary" name="entry-type" value=0 /> Random
						</label>
					</div>
					<div id="custom-entry">
						<section id="one" class="body-parts">
							<ul id="one">
								<li id="one" class="select-2-container">I'd like to:</li>
								<li id="two" class="select-2-container"><span><span></li>
								<li id="three" class="select-2-container">in:</li>
							</ul>
							<ul id="two">
								<li id="one" class="select-2-container">
									<select id="entry-1" name="entry-1">
										<option value=1 selected>Deposit</option>
										<option value=0>Withdraw</option>
									</select>
								</li>
								<li id="two" class="select-2-container">
									<select name="entry-3"></select>
								</li>
								<li id="three" class="select-2-container">
									<select name="entry-2">
										<!-- <option value=1 selected>Figures</option>
										<option value=0>Denomination</option> -->
										<option value=2 selected>Figures</option>
										<option value=1>Denomination / Fixed</option>
										<option value=0>Percentage</option>
									</select>
								</li>
							</ul>
							<h3 id="one"></h3>
							<textarea placeholder="Description goes here..(Optional)" style="font-size: 1.2em;"></textarea>
						</section>
						<section id="two" class="body-parts"><!-- Dislay messages here --></section>
						<section id="three" class="body-parts">
							<?php $curr_date = date("Y-m-d"); ?>
							<p>
								This is the date of your Entry. <em>Be careful to enter the right date, cannot be changed once saved.</em>
							</p>
							<div>
								<div class="date-action" date-1="<?php echo $curr_date; ?>" date-2="<?php echo $misceObjs->dateTo_string($curr_date)[1]; ?>">
									<span id="<?php echo $curr_date; ?>">
										<strong>Use today's date:</strong> <em><?php echo $misceObjs->dateTo_string($curr_date)[1]; ?></em>
									</span>
									<span style="display: none;">
										<input type="date" class="txt-fieldsShort" />
									</span>
								</div>
								<div class="date-action">
									<label class="checkboxLarge" style="float: left;">
										<input type="checkbox" />
										<span class="pos_norm"></span>
									</label>
									<span>&nbsp;&nbsp;&nbsp;<strong>Use another date</strong></span>
								</div>
							</div>
						</section>
						<section id="four" class="body-parts">
							<div id="one">
								<span id="one">
									<input type="text" class="txt-fieldsShort" placeholder="0.00" />
									<a href="#">Go</a>
									<span style="display: none;">Click to add new Denomination</span>
								</span>
								<span id="two">
									<input type="number" style="width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" max="100" min="0" placeholder="0" /> % of <input type="text" class="txt-fieldsShort" style="width: 150px;" placeholder="0.00" />
									<a href="#">Go</a>
								</span>
							</div>
							<div id="two">
								<span id="figures" class="amount-data">
									<span id="one"></span>
									<span id="two"></span>
								</span>
								<span id="denominations" class="amount-data">
									<span id="one"></span>
									<span id="two"></span>
								</span>
								<span id="percentages" class="amount-data">
									<span id="one"></span>
									<span id="two"></span>
								</span>
							</div>
						</section>
						<section id="five" class="body-parts">
							<span id="one">
								<div id="one">
									<div id="one">Total Sum</div>
									<div id="two">Available Balance</div>
									<div id="three">New Balance</div>
									<br style="clear: both;" />
								</div>
								<div id="two">
									<h3 id="one">0.00</h3>
									<h3 id="two">0.00</h3>
									<h3 id="three">0.00</h3>
									<br style="clear: both;" />
								</div>
							</span>
							<!-- <span id="two" class="approvals">
								<div class="one confirm"></div>
								<div class="two app-data"></div>
							</span> -->
						</section>
						<section id="six" class="body-parts">
							<span id="one">
								<input type="button" class="nextBtn play-loader-shorter" value="" />
							</span>
							<span id="two">
								<input type="button" class="nextBtn play-loader-infinite" value="Reset" />
							</span>
							<span id="three">
								<input type="button" class="form-btn-2 play-loader-shorter" value="Approve" />
							</span>
						</section>
						<section id="seven" class="body-parts">
							<h3 id="one">Transact By Individual</em></h3>
							<h3 id="two">Members Total: <span>0.00</span></h3>
							<ul id="wrap-list"></ul>
						</section>
					</div>
					<div id="random-entry">
						<a href="#" id="add-new-coll">Add New Collection</a>
						<div id="collection-tab"></div>
						<ul id="collection-set"></ul>
					</div>
				</li>
				<li id="all-entries" class="universal-data">
					<section id="one">
						<div id="one" class="select-2-container">
							<select></select>
						</div>
					</section>
					<section id="two">
						<ul id="one">
							<li id="one"></li> <!-- Year -->
							<li id="two"></li> <!-- Month -->
							<li id="three"></li> <!-- Body -->
						</ul>
					</section>
				</li>
				<li id="accounts" class="universal-data">
					<section>
						<div style="background-color: #c2f0c2;">You're about to Add a new account.</div>
						<div style="background-color: #ffcc99;">You're about to Change an existing account. <a href="#">Cancel / Return</a></div>
					</section>
					<section>
						<div id="caution"></div>
						<div id="account-form">
							<div>
								<input type="text" class="txt-fieldsShort" placeholder="Type new account name here.." />
							</div>
							<div>
								<input type="button" id="new-account" class="nextBtn play-loader-shorter" value="Save new account" />
								<input type="button" id="change-account" class="nextBtn play-loader-shorter" style="background-color: #ffcc99;" value="Change this account" />
							</div>
						</div>
					</section>
					<section>
						<!-- Display all existing accounts.. -->
					</section>
				</li>
				<!-- <li id="approvals" class="universal-data"></li> -->
				<li id="auth-u" class="universal-data">
					<section id="one" class="body-parts">
						<div id="one">
							<p>Admin</p>
							<ul id="one" class="wrap-list"></ul>
						</div>
						<div id="two">
							<p>Authorized Users</p>
							<ul id="two" class="wrap-list"></ul>
						</div>
						<!-- <br style="clear: both;" /> -->
					</section>
					<section id="two" class="body-parts">
						<p>Available Users</p>
						<div id="one">
							<ul id="wrap-list"></ul>
						</div>
					</section>
				</li>
				<li id="stats" class="universal-data">
					<!-- Statistics. Deposits, Withdrawals made etc. -->
					<div id="group-data" class="select-2-container">
						<h3>Group Data</h3>
						<div class="sel-grp">
							<select id="accounts"></select>
							<select id="year"></select>
							<select id="month">
							<?php
								/* $months = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
								
								for($i=0; $i<count($months); $i++){
									echo "<option value={$i} ";
									echo ($i == 3) ? "selected" : "";
									echo " >{$months[$i]}</option>";
								} */
							?>
							</select>
						</div>
						<div id="days"></div>
						<div class="sel-grp">
							<select id="grp-labels"></select>
							<select id="transaction">
								<option value=0>Withdrawals</option>
								<option value=1 selected>Deposits</option>
							</select>
							<select id="order-by">
								<option value=0>Small to Large</option>
								<option value=1 selected>Large to Small</option>
							</select>
						</div>
						<div id="selected-state">
							<div id="sel-row"></div>
							<div id="sel-col"></div>
							<div id="sel-cell"></div>
						</div>
						<ul id="columns-appended"></ul>
						<div id="groups-table"><ul id="groups-table"></ul><div>
					</div>
				</li>
			</ul>
        </article>
    </div>
	<?php require_once("_layouts/footer.php"); ?>