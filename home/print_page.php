<?php
	require_once("../core/all_includes.php");
?>

<?php
	if(!$new_session->is_logged_in()){
		$new_session->unset_loggedInUser();
		redirect_to("index.php");
	}
	$alt_org_name = "Your Organization Name";
	$alt_div_name = "Your Divisional Name";
	
	$sysLarge_img = $new_system->find_by_id(1, "id");
?>
<!DOCTYPE html>
<html>
    <head>
	    <title>
			<?php
				if($sysLarge_img->div_name != ""){
					echo $sysLarge_img->div_name;
				}else{
					echo $alt_div_name;
				}
			?>
		</title>
        <link rel="icon" type="image/png" href="_systemImages/COP-logo_03.png">
        <link rel="stylesheet" type="text/css" href="_css/main_styleSheet.css" />
        
        <link rel="stylesheet" type="text/css" href="_css/allMembers_styleSheet.css" />
        <style>
			#header{
				height: 120px;
				padding: 10px 20px;
				}
			#header img{
				float: left;
				margin-right: 20px;
				}
			#header h2,
			#print-content h2{
				width: 750px;
				margin-top: 30px;
				text-align: center;
				//border: 2px solid red;
				}
			#print-content{
				font-size: 1.2em;
				margin: 10px 20px;
				}
			#print-content li{
				margin: 0 15px 15px 0;
				}
			/*#print-content section.reg-body a{
				display: block;
				color: #000;
				margin: 10px 0;
				padding: 5px 0;
				}*/
			#footer{
				margin-left: 0;
				}
        </style>
	</head>
    <body>
        <div id="header">
        	<img src="_systemImages/COP-logo_03.png" width="100px" height="100px" />
			<h2>
				<?php
                    if($sysLarge_img->org_name != ""){
                        echo strtoupper($sysLarge_img->org_name);
                    }else{
                        echo strtoupper($alt_org_name);
                    }
                ?>
            </h2>
            <!--<br style="clear: both;" />-->
        </div>
    	<div id="print-content">
			<?php
				$contents = $misceObjs->openLog_file("r", "print", "print_content.txt");
				$caption = $misceObjs->openLog_file("r", "print", "other.txt");
				
				//$i;
				if($misceObjs->filterFile_contents($caption[0]) == "true"){
	                //$i = 0;
					echo "<h2>";
					echo $misceObjs->filterFile_contents($caption[1]);
					echo "</h2>";
					foreach($contents as $content){
						echo $content;
					}
				}else{
	                //$i = 1;
					echo $misceObjs->filterFile_contents($contents[0]);
				}
				/*for($i; $i<count($contents); $i++){
					if($i == 0){
						echo "<h2>{$contents[$i]}</h2>";
					}else{
						echo $contents[$i];
					}
				}*/
            ?>
        </div>
        
        <div id="footer">
        	<div id="info-1">Copy Right&copy; <?php
				if($sysLarge_img->div_name != ""){
					echo $sysLarge_img->div_name;
				}else{
					echo $alt_div_name;
				}
			echo " ".date("Y", time()); ?>. All Rights Reserved.&reg;</div>
            <div id="info-2">
                <h2>
					<?php
                        echo $sysLarge_img->text;
                    ?>
                </h2>
            </div>
        </div>
        
        <script type="text/javascript">
        	window.print();
			window.close();
        </script>
    </body>
</html>