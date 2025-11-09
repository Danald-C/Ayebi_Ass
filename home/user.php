<?php

	require_once("_layouts/c_e.php");
	
	$dir = array("v", "engine");
	$factory_sys_file = array($dir, "system.json");
	$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
	$applications = array($factory_sys, $_REQUEST);
	
	$ret_data = u_processor($applications);
	
	if($ret_data[3][0] > 0){
		$img_rec = $new_img->find_by_id($ret_data[3][0], "member_id");
		$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
		$smallImg_2		= $img_parent->small_image_location;
		$largeImg_2		= $img_parent->large_image_location;
	}
	$mem_rec = $ret_data[3][1];

	require_once("_layouts/header.php");
?>
        <div id="all-content">
	        <br />
        	<div id="user-signup">
				<?php
                    if($ret_data[3][0] > 0){
						echo u_processor(array($_REQUEST, $ret_data), 1);
                    }else{
						echo u_processor(array($factory_sys), 2);
                    }
                    $request = "?";
                    if(isset($_REQUEST['request-change'])){
                        $request .= "grant-change";
                    }elseif(isset($_REQUEST['request-add'])){
                        $request .= "grant-add";
                    }else{
                        $request .= "grant-login";
					}
                    $request .= ($ret_data[3][0] > 0) ? "&on_id={$ret_data[3][1]->id}" : false;
                ?>
                <form action="<?php echo $_SERVER['PHP_SELF'].$request.$ret_data[0]; ?>" id="user-form" class="auth-form" method="POST">
                
                    <?php
                        if($new_session->user_id == 1 || $new_session->admin == 1){
                    ?>		<div style="line-height: 40px;">      			
                            <label class="checkboxLarge" style="float: left;">
                                <input type="checkbox" name="su" <?php echo (isset($_REQUEST['request-change']) && $ret_data[2]->su == 1) ? " checked" : ""; ?> />
                                <span class="pos_norm"></span>
                            </label>
	                    	<span>&nbsp;&nbsp;&nbsp;<strong>Super User</strong></span>
                            </div>
                    <?php
                        }
                    ?>
                    <input type="text" name="username" class="txt-fieldsLong user_inputs" placeholder="Type in your username." value="<?php echo (isset($_REQUEST['request-change']) ? $ret_data[2]->username : false); ?>" oninput="this.className = 'txt-fieldsLong'" /><br /><br />
                    <input type="password" id="user-pass" name="password" class="txt-fieldsLong user_inputs" placeholder="Type in your password." oninput="this.className = 'txt-fieldsLong'" autocomplete="off" />
                    <span class="password-view" title="See Password"></span>
                    
                    <?php
                        $value;
                        if(isset($_REQUEST['request-change'])){
                            $value = "Change";
                        }elseif(isset($_REQUEST['request-add'])){
							$value = "Add";
                        }else{
							$value = "Login";
						}
                    ?>
                    <input type="hidden" name="return-page" value="<?php echo $ret_data[1]; ?>" /><br /><br />
                    <input type="" id="user_btn" class="nextBtn play-loader-infinite" value="<?php echo @$value; ?> now" />
                    <span id="user-caution" style="color: #C00;"></span>
                </form>
	        </div>
        </div>
        
        <?php require_once("_layouts/footer.php"); ?>