<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$grp = @$_REQUEST['grp']; // This is the group id
	$mode = @$_REQUEST['mode'];
	//$grp = 0;
	//$mode = "all";
	$arr_res = array();
	
	if(isset($mode)){
		if($mode == "all"){
			get_info($grp);
			$state = "all";
		}
	}
	
	
	function get_info($id){
		global $database;
		global $new_group_labels;
		global $new_group_names;
		global $new_member;
		global $new_rank;
		global $new_rank_hldr;
		global $misceObjs;
		global $arr_res;
		
		$all_info = array();
		$all_ranks = array();
		
		$hldrs = $new_rank_hldr->findMultiple_by_id($id, "grp_id");
		
		if($id != 0){
			$grp_rec = $new_group_names->find_by_id($id, "id");
			$lbl_rec = $new_group_labels->find_by_id($grp_rec->label_id, "id");
			$mem_rec = $new_member->find_by_id($grp_rec->created_by, "id");
			
			$all_info["grp_name"] = "<strong>".$lbl_rec->name.": ".$grp_rec->name."</strong>";
			$all_info["crt_by"] = $mem_rec->full_name_1();
			$dt_str = $misceObjs->dateTo_string($grp_rec->created_on);
			$all_info["crt_dt"] = $dt_str[0];
			/*while($rec_1 = $database->get_associativeResults($hldrs)){
				$officers = $new_officer->findMultiple_by_id($rec_1['id'], "office_id");
				while($rec_2 = $database->get_associativeResults($officers)){
					$mem_rec = $new_member->find_by_id($rec_2['member_id'], "id");
					$all_offices[] = "<strong>".$rec_1['office']."</strong>: ".$mem_rec->full_name_1();
				}
			}*/
			while($rec = $database->get_associativeResults($hldrs)){
				//echo "<h2>".$rec_1['member_id']."</h2>";
				$rank = $new_rank->find_by_id($rec['rank_id'], "id");
				$mem_rec = $new_member->find_by_id($rec['member_id'], "id");
				if($rank->strict_mode == 1){
					$all_ranks[] = "<strong>".$rank->rank."</strong>: ".$mem_rec->full_name_1();
				}
			}
		}else{
			$all_info["grp_name"] = "<strong>The Entire Church</strong>";
			$all_info["crt_by"] = "Developer";
			$all_info["crt_dt"] = "";
			
			//$hldrs = $new_rank_hldr->findMultiple_by_id(0, "grp_id");
			/*while($rec_1 = $database->get_associativeResults($offices)){
				if($rec_1['strict_mode'] == 1){
					$officers = $new_officer->findMultiple_by_id($rec_1['id'], "office_id");
					while($rec_2 = $database->get_associativeResults($officers)){
						$mem_rec = $new_member->find_by_id($rec_2['member_id'], "id");
						$all_offices[] = "<strong>".$rec_1['office']."</strong>: ".$mem_rec->full_name_1();
					}
				}
			}*/
			while($rec = $database->get_associativeResults($hldrs)){
				//echo "<h2>".$rec_1['member_id']."</h2>";
				$rank = $new_rank->find_by_id($rec['rank_id'], "id");
				$mem_rec = $new_member->find_by_id($rec['member_id'], "id");
				if($rank->strict_mode == 1){
					$all_ranks[] = "<strong>".$rank->rank."</strong>: ".$mem_rec->full_name_1();
				}
			}
		}
		
		$arr_res[] = $all_info;
		$arr_res[] = $all_ranks;
		//print_r($arr_res);
	}
	
	$json = json_encode(array("data"=>$arr_res, "state"=>$state));
	echo $json;
?>