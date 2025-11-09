<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$tbl_name = @$_REQUEST['tbl_name'];
	$srch_List = @$_REQUEST['searchList'];
	
	foreach($srch_List as $slist){
		$keys[] = array_keys($slist);
		$vals[] = array_values($slist);
	}
	$inline_arr = array();
	compose_assocArr_toInline(0, $keys, $vals);
	/*$tbl_name = "members";
	$srch_List["gender"] = "Female";
	$srch_List["title"] = "Elder";*/
	//$srch_List["yJoined"] = 2020;
	
	/*$mem_rec = $new_member->find_by_id(2, "id");
	$rec = fields_and_values($mem_rec);
	print_r($rec[0]);
	print_r($rec[1]);*/
	
	$combine_data = array();
	
	getMember_list_data(0, $tbl_name, $inline_arr);
	if(is_array($combine_data) && count($combine_data) >= 1){
		$combined_data = $combine_data[0];
	}else{
		$combined_data = array();
	}
	//print_r($combined_data);
	
	$json = json_encode(array("data"=>$combined_data));
	echo $json;
?>