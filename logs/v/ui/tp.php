<?php require_once("../../../core/all_includes.php"); ?>
<?php
	
	$dir = array("v", "engine");
	$factory_file = array($dir, "system.json");
	$factory = $misceObjs->openJSON_file("", $factory_file, true);
	$existing_rF = $factory[0];
	$unix_time = $misceObjs->nowDt_InUnixTS(time()); // Unix timestamp is in 1970
	
	if($new_session->user_id != 1){
		redirect_to($misceObjs->basic_url("", false, $existing_rF));
	}
	
	if(isset($_REQUEST['end'])){
		$factory[5] = array();
		$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);
		redirect_to($_SERVER['PHP_SELF']);
	}
	
	
	if(isset($_GET['dev'])){
		if($_GET['dev'] == "info"){
			$info = "all_members.php?request_disp&on_id=1";
			redirect_to($misceObjs->basic_url($info, false, $existing_rF));
		}
		if($_GET['dev'] == "pic"){
			$new_session->access_displayMemberManager();
			$pic = "display_member.php?changePP&on_id=1";
			redirect_to($misceObjs->basic_url($pic, false, $existing_rF));
		}
		if($_GET['dev'] == "log-in"){
			$info = "user_manager.php?request-change&on_id=1";
			redirect_to($misceObjs->basic_url($info, false, $existing_rF));
		}
	}
	
	if(isset($_REQUEST['client-name'])){
		$factory[1][1] = $_REQUEST['client-name'];
		$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);

		redirect_to($_SERVER['PHP_SELF']);
	}
	
	if(isset($_REQUEST['toggle-perm'])){
		//echo $_REQUEST['toggle-perm'];
		$factory[1][3] = $_REQUEST['toggle-perm'];
		$factory = $misceObjs->openJSON_file($factory, $factory_file, false, false);
	}
?>

<a href="<?php echo $misceObjs->basic_url("", false, $existing_rF); ?>">Home..</a>

<br />
<br />
<br />

<div>
	<a href="<?= $_SERVER['PHP_SELF']; ?>?dev=info">View Developer</a>
    <br />
    <a href="<?= $_SERVER['PHP_SELF']; ?>?dev=pic">Change Developer's Profile Pic</a>
    <br />
    <a href="<?= $_SERVER['PHP_SELF']; ?>?dev=log-in">Change Developer's Log-In</a>
</div>

<br />
<br />
<br />

<div>
    <form method="post">
    	<input type="text" name="client-name" value="<?php echo ($factory[1][1] == "") ? "" : $factory[1][1]; ?>" />
        <input type="submit" value="Go" />
        &nbsp;&nbsp;&nbsp;Client Name
    </form>
</div>

<br />
<br />
<br />

<div>
	<label class="checkboxLarge" style="float: left;">
		<input type="checkbox" <?php echo ($factory[1][3] == 1) ? "checked" : ""; ?> />
		<span class="pos_norm"></span>
	</label>
	<span>&nbsp;&nbsp;&nbsp;<strong><a href="<?php echo $_SERVER['PHP_SELF']."?toggle-perm=".($factory[1][3] == 1 ? 0 : 1); ?>">Toggle Perms</a></strong></span>
</div>

<br />
<br />
<br />

<div>
	<ul>
	<?php
		for($i=0; $i<count($factory[6][0]); $i++){
			$factory[6][0][$i];
			if($user = $new_user->find_by_id($factory[6][0][$i], "member_id")){
				$mem = $new_member->find_by_id($user->member_id, "id");
				echo "<li>";
				echo $mem->full_name_1().": <strong>[ {$factory[6][1][$i]} ]</strong>";
				echo "</li>";
			}
		}
	?>
    </ul>
</div>