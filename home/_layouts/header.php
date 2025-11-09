<?php
	$alt_org_name = "Your Organization Name";
	$alt_div_name = "Your Divisional Name";
	
	$directory = array("v", "engine");
	$factory_file = array($directory, "system.json");
	$factory = $misceObjs->openJSON_file("", $factory_file, true);
	
	// (img locations)
	$img_parent->images_location($factory[4][0], $factory[4][3], $factory[4][4]);
	$smallImg_1 = $img_parent->small_image_location;
	$largeImg_1 = $img_parent->large_image_location;
	
	// This one resets (img locations) above,
	// so we store what's above into variables first
	$img_parent->styleBG_imgPath($factory[4][0], $factory[4][3], $factory[4][4]);
	
	$small_img;
	$large_img = $img_parent->file_name_location;
	if($new_session->is_logged_in()){
		if(@$img_rec->img_available == 1){
			$small_img = (file_exists($smallImg_2)) ? $smallImg_2 : $smallImg_1;
		}else{
			$small_img = $smallImg_1;
		}
	}else{
		$small_img = $smallImg_1;
	}
	
	$show_mess = @$_GET['sm'];
	
	$logo_name = $factory[7][$factory[7][0]];
	$logo_dir = "_systemImages/".$logo_name;
?>
<!DOCTYPE html>
<html>
    <head>
        <META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE, NO-STORE, MUST-REVALIDATE" />
        <META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE" />
        <META HTTP-EQUIV="EXPIRES" CONTENT="0" />
        <META CHARSET-"UTF-8">
	    <title>
			<?php
				//if($sysLarge_img->div_name != ""){
				if($factory[2][1] != ""){
					//echo $sysLarge_img->div_name;
					echo $factory[2][1];
				}else{
					echo $alt_div_name;
				}
			?>
		</title>
        <link rel="icon" type="image/png" href="<?php echo "_systemImages/".$logo_name; ?>">
        <link rel="stylesheet" type="text/css" href="_css/main_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/img_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/allMembers_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/tmpMembers_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/allAttendance_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/allAttendance_2_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/programs_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/finance_styleSheet.css" />
		<link rel="stylesheet" type="text/css" href="_css/system_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/allGroups_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/allOffices_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/deactivated_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/allUsers_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/displayMember_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/relationship_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/register_styleSheet.css" />
        <link rel="stylesheet" type="text/css" href="_css/user_styleSheet.css" />
        <link href="_css/print_styleSheet.css" rel="stylesheet" type="text/css" media="all">
        <link rel="stylesheet" type="text/css" href="_css/form_styleSheet.css" />
    </head>
    <body id="<?php echo $new_session->su; ?>" sess=<?php echo ($new_session->is_logged_in()) ? 1 : 0; ?>>
        <div id="header">
        	<div id="header_bg" style="background-image: url('<?php echo $large_img; ?>'); background-repeat: no-repeat;">
            	<div id="header_top">
                	<?php if($factory[7][3] == 1){ ?>
                		<!--<img src="_systemImages/logo-original.png" width="100px" height="100px" />-->
                		<img src="<?php echo $logo_dir; ?>" width="100px" height="100px" />
                    <?php } ?>
                    <h2>
						<?php
							/* if($factory[2][0] != ""){
								//echo strtoupper($factory[2][0]);
								echo $factory[2][0];
							}else{
								//echo strtoupper($alt_org_name);
								echo $alt_org_name;
							} */
							echo ($factory[2][0] != "") ? strtoupper($factory[2][0]) : $alt_org_name;
						?>
					</h2>
                    <div id="message-container">
						<?php
							if(isset($show_mess)){
								if(!$message == "" && $show_mess){
									echo output_message($message);
									$show_mess = false;
								}
								if(!$show_mess){
									$new_session->unset_messages();
								}
							}
                        ?>
                    </div>
                    <br style="clear: both;" />
                </div>
            	<div id="header_bottom">
                    <div>
                    	<?php
                        	if(!empty($mem_rec->firstname)){
								echo "<h2>".$mem_rec->full_name_1()."</h2>";
							}else{
								?>
                                <h2>
									<?php
                                        /* if($factory[2][1] != ""){
                                            echo $factory[2][1];
                                        }else{
                                            echo $alt_div_name;
                                        } */
										echo ($factory[2][1] != "") ? $factory[2][1] : $alt_div_name;
                                    ?>
                                </h2>
                                <span>Member Record Keeping Database.</span>
                                <?php
							}
						?>
                    </div>
                    <?php
						$border_color;
                    	if(isset($on_id) || !isset($on_id) && !$new_session->is_logged_in()){
							$border_color = "img-border1";
						}elseif($new_session->su == 1){
							$border_color = "img-border2";
						}else{
							$border_color = "img-border3";
						}
						// This is to clear cached images.
						$today = date("Y-m-d H:i");
					?>
                    <div id="small_image" class="<?php echo $border_color; ?>" style=" width: 150px; height: 150px;">
                    <img src="<?php echo $small_img; ?>?lm=<?php echo $today; ?>" style="position: relative; float: left; width: 150px; height: 150px;" />
                    </div>
                </div>
            </div>
		</div>
        <div id="sp-mess-container"></div>
        <div id="screen-overlay-1"><div id="loader"></div></div>
        <span class="scrollToTop">Up</span>
        <div class="prompt_box"></div>
        <div id="pv-mess-container">
            <p class='subsc-warning' style="display: none;"></p>
            <p class='subsc-succ' style="display: none;"></p>
        </div>
		<div class="myModal-2" class="modal">
			<div class="modal-content-2"></div>
			<span class="close-2">&times;</span>
		</div>
        <!-- <div id="screen-overlay-2"><h2 style="color: #fff; text-align: center; margin-top: 150px;">Please Wait.... An important Update is been installed!</h2><div id="loader"></div></div> -->
        <?php
        	$inscription = general_display_info(1, array(3, 0), array());
			
			$factory_sys_info_file = array($directory, "sys_info.json");
			$factory_sys_info = $misceObjs->openJSON_file("", $factory_sys_info_file, true);
			$state = $factory_sys_info[0][0];
		?>
        <?php  ?>
        <!--<div id="display-info"><h3></h3><p></p><span></span></div>-->
        <div id="display-info" <?php echo "style='height: ".($state == 1 ? "400" : "60")."px;'"; ?>>
        	<h3 class="<?php echo ($state == 1) ? "open" : ""; ?>"><?php echo $inscription[0]; ?></h3>
            <p><?php echo $inscription[1]; ?></p>
            <span><?php echo $inscription[2]; ?></span>
		</div>
        <div id="bottom-disp-info"><p id="info-1"><?php echo general_display_info(1, array(4, 0), 0); ?></p><p id="info-2"><?php echo general_display_info(1, array(4, 0), 1); ?></p></div>