<?php
	require_once("../../core/functions.php");
	
	$conn = new mysqli("localhost", "root", "");
	if($conn->connect_error){
		redirect_to($_SERVER['PHP_SELF']."?sm=false");
	}
	
	$ds = DIRECTORY_SEPARATOR;
	$r_arr = get_root_path($ds, dirname(__FILE__));
	$dbn = strtolower($r_arr[1]);
	$database = $conn->select_db($dbn);
	
	if(isset($_GET['new-inst'])){
		$file = $_FILES["inst-file"];
		
		$full_name = basename($file['name']);
		$ext_pos = strrpos($full_name, '.') + 1;
		$get_ext = substr($full_name, $ext_pos);
		$extension = strtolower($get_ext);
		
		if($file["type"] == "application/octet-stream" && $extension == "sql"){
			if(move_uploaded_file($file['tmp_name'], "upload/".$full_name)){
				//print_r($file);
				if(!$database){
					$sql = " create database ".$dbn;
					$conn->query($sql);
					
					get_db_data();
				}
				$conn->close();
				redirect_to($_SERVER['PHP_SELF']."?install=".$full_name);
			}
		}
	}
	
	if(isset($_GET['install'])){
		$entry = "";
		$lines = file("upload/".$_GET['install']);
		foreach($lines as $line){
			if(substr($line, 0, 2) == '--' || $line == ''){
				continue;
			}
			$entry .= $line;
			if(substr(trim($line), -1, 1) == ';'){
				$conn->query($entry);
				$entry = '';
			}
		}
		$conn->close();
		unlink("upload/".$_GET['install']);
		redirect_to($_SERVER['PHP_SELF']."?sm=true");
	}
	
	if(isset($_GET['sm'])){
		if($_GET['sm']){
			echo "This process was successful..";
		}else{
			echo "Something must have gone wrong...";
		}
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Developers Page</title>

<style>
	ul{
		list-style: none;
		}
	form{
		margin-bottom: 20px;
		padding: 10px;
		border: 2px solid #000;
		}
	h3{
		margin: 0 0 5px 5px;
		padding: 0;
		}
	label{
		margin: 5px;
		padding: 5px;
		border: 1px solid #FC9;
		cursor: pointer;
		}
	p{
		margin: 5px;
		padding: 0;
		}
	
	ul#categories{
		border: 1px solid #002699;
		}
	ul#categories li.cat a{
		display: inline-block;
		//height: 50px;
		//margin: 10px 0;
		padding: 10px;
		//border: 1px solid red;
		}
	ul#categories li.cat li{
		float: left;
		}
	li#cat-main{
		//border: 1px solid red;
		}
	li#cat-main ul{
		//height: 43px;
		//background-color: yellow;
		//border-bottom: 3px solid red;
		}
	li#cat-main li a{
		background-color: #002699;
		//padding: 10px;
		transition: .6s;
		}
	li#cat-sub ul{
		//height: 43px;
		//line-height: 50px;
		}
	li#cat-sub li a{
		background-color: #0039e6;
		transition: .6s;
		}
	li#cat-content li{
		background-color: #ffe6cc;
		padding: 10px;
		}
	ul#categories li.cat li a{
		color: #fff;
		//line-height: 50px;
		//padding: 15px 15px;
		text-decoration: none;
		}
	li#cat-main li a.selected{
		background-color: #ffe6cc;
		color: #333 !important;
		//border: 1px solid red;
		}
	li#cat-sub ul{
		display: none;
		//border: 1px solid red;
		}
	li#cat-sub li a.selected{
		background-color: #ffe6cc;
		color: #333 !important;
		}
	li.cont-div li:nth-child(3){
		//display: none;
		backgroun: green;
		}
	li.cont-div a{
		color:#06F !important;
		padding: 10px;
		border: 1px solid #06F;
		}
</style>
<!--<link rel="stylesheet" type="text/css" href="../_css/main_styleSheet.css" />-->
<link rel="stylesheet" type="text/css" href="../_css/form_styleSheet.css" />
</head>

<body>
	<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>?new-inst" enctype="multipart/form-data">
    	<h3>New Installation </h3><br />
        <input type="file" name="inst-file" />Upload Installation file
        <input type="submit" value="Install Now" />
    </form>
    <?php
	if($database){
		require_once("../../core/all_includes.php");
	?>
        <div id="all-content">
            <section id="tmp-mem-container" style="border: 3px solid #444;">
            	<span>Add An Account</span>
                <div id="add-tmp-mem" uid="1" mode="0" index="0" date="0">
                    <input type="text" id="fn" class="req" value="" placeholder="First Name" />
                    <input type="text" id="on" value="" placeholder="Middle Name" />
                    <input type="text" id="ln" class="req" value="" placeholder="Last Name" /><br />
                    <textarea placeholder="Type notes here..." style="width: 683px;"></textarea><br />
                    <input type="tel" id="num" value="" placeholder="Contact number..." />
                    <label style="padding: 10px; margin: 0 10px 0 10px; border: 1px solid #ccc;">Gender:
                    <select style="width: 100px; height: 40px;">
                        <option value="M" selected>Male</option>
                        <option value="F">Female</option>
                    </select>
                    </label>
                    <button type="button" id="nextBtn" class="nextBtn">Save Now</button>
                </div>
                <ul id="categories">
                    <!--Handled by JavaScript-->
                </ul>
	            Go To: <a href="../tmp_members.php">The App</a>
            </section>
        </div>
	<?php
	}
    ?>
<script type="text/javascript" src="../_js/jquery-1.9.1.min.js"></script>
<script type="text/javascript" src="../_js/main.js"></script>
<script type="text/javascript" src="../_js/tmpMembers_script.js"></script>
<script type="text/javascript" src="../_js/form_slider.js"></script>
</body>
</html>