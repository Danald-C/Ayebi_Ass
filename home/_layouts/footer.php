
<div id="footer">
    <div id="info-1">Copy Right&copy; 
			<?php
				$directory = array("v", "engine");
				$factory_file = array($directory, "system.json");
				$factory = $misceObjs->openJSON_file("", $factory_file, true);
				echo "<span>";
				if($factory[2][1] != ""){
					echo $factory[2][1];
				}else{
					echo $alt_div_name;
				}
				echo "&trade;</span>";
			echo " ".date("Y", time()); ?>. All Rights Reserved.&reg; <em>Prdct Id:</em>
            <?php
            	//echo $factory[1][1];
				echo general_display_info(1, array(5, 0), array($factory[5][5]));
			?>
	</div>
    <div id="info-2">
    	<h2 style="float: left; margin: 0 15px 0 0; padding: 0; width: 380px; height: 98px; overflow: auto;">
			<?php
            	echo $factory[2][2];
			?>
		</h2>
        <P style="float: left; font-size: 1.3em; width: 150px; height: 98px; margin: 0; padding: 0;"><?php echo general_display_info(1, array(2, 0), array($factory[5][5])); ?></P>
	</div>
</div>
        
        
<script type="text/javascript" src="_js/jquery-1.9.1.min.js"></script>
<script type="text/javascript" src="_js/main.js"></script>
<script type="text/javascript" src="_js/img_scripts.js"></script>
<script type="text/javascript" src="_js/relation_scripts.js"></script>
<script type="text/javascript" src="_js/allMembers_script.js"></script>
<script type="text/javascript" src="_js/tmpMembers_script.js"></script>
<script type="text/javascript" src="_js/allUsers_script.js"></script>
<script type="text/javascript" src="_js/allAttendance_script.js"></script>
<script type="text/javascript" src="_js/allAttendance_script_2.js"></script>
<script type="text/javascript" src="_js/programs_scripts.js"></script>
<script type="text/javascript" src="_js/finance_scripts.js"></script>
<script type="text/javascript" src="_js/allGroups_script.js"></script>
<script type="text/javascript" src="_js/allRanks_scripts.js"></script>
<script type="text/javascript" src="_js/deactivated_scripts.js"></script>
<script type="text/javascript" src="_js/displayMember_script.js"></script>

<!--This works with the old system for managing attendance.
It can later be removed-->
<script type="text/javascript" src="_js/register_scripts.js"></script>

<script type="text/javascript" src="_js/user_scripts.js"></script>
<!-- Here... -->
<script type="text/javascript" src="_js/form_slider.js"></script>

<!--This sometimes causes bugs in some of the script files, take it off if it doesn't stop-->
<script type="text/javascript" src="_js/selectForm_scipt.js"></script>
<script type="text/javascript" src="_js/form_scripts.js"></script>
<script type="text/javascript">
	message_div(-1);
</script>

    </body>
</html>
<?php $database->close_connection(); ?>
<?php ob_end_flush(); ?>