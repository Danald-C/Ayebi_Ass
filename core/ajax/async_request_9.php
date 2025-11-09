<?php require_once("../all_includes.php"); ?>
<?php require_once("mixed_obj_funcs.php"); ?>
<?php
	
	$tbl_name = @$_REQUEST['tbl_name'];
	$srch_List = @$_REQUEST['searchList'];
	//$tbl_name = "members";
	//$srch_List = "";
	
	//$dactvtd_mem = @$_REQUEST['deactivated'];
	
	$combine_data = array();
	
	if(isset($tbl_name)){
		//$json = json_encode(array("data"=>"Why this torment??"));
		//echo $json;
		//$each_mem[0]["ids"] = some_list($tbl_name);
		if($tbl_name == "members"){
			all_list("", $srch_List, false); // Organize List return mode
		}else{
			all_list(some_list($tbl_name), $srch_List, false);
		}
	}
	/*if(isset($dactvtd_mem)){
		deactivated_list();
	}*/
	
	/*function deactivated_list(){
		global $database;
		global $new_member;
		
		$sql = " select * from members where status=0 or status=2 ";
		$query = $database->all_Queries($sql);
		
		$cnt=0;
		while($rec = $database->get_selectedResults($query)){
			$cnt++;
			
			$mem_rec = $new_member->find_by_id($rec['id'], $field_name="id");
			if($mem_rec->id != 1){
				organize_list($mem_rec, $cnt, array(), false);
			}
		}
	}*/
	
	$combined_data = (count($combine_data) == 0) ? array() : $combine_data;
	
	$json = json_encode(array("data"=>$combined_data));
	echo $json;
	
?>