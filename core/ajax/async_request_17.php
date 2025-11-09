<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	
	$id = @$_REQUEST['id'];
	$mode = @$_REQUEST['mode'];
	//$id = array(52, array());
	//$mode = "rem_grp";
	$each_table = array();
	
	if(isset($mode)){
		if($mode == "list_grps"){
			list_groups($id);
		}
		if($mode == "rem_grp"){
			remove_groups($id); // $id is an array or table ids to remove
		}
	}
	
	
	function list_groups($id){
		global $database;
		global $new_group_labels;
		global $new_group_names;
		global $misceObjs;
		global $each_table;
		
		$label = $new_group_labels->find_by_id($id, "id");
		$all_labels = array();
		$all_labels["name"] = $label->name;
		$all_labels["strict_mode"] = $label->strict_mode;
		$all_labels["num_groups"] = $label->num_groups;
		$all_labels["status"] = $label->status;
		$each_table[] = $all_labels;
		$all_names = $new_group_names->findMultiple_by_id($id, "label_id");
		
		$all_rows = array();
		while($rec = $database->get_objectResults($all_names)){
			//$composed_name = $misceObjs->group_table_names($rec->id, $rec->name);
			$each_row = array();
			$each_row["id"] = $rec->id;
			$each_row["name"] = $rec->name;
			$each_row["status"] = $rec->status;
			$all_rows[] = $each_row;
		}
		$each_table[] = $all_rows;
	}
	
	function remove_groups($ids){
		global $database;
		global $new_session;
		global $new_member;
		global $new_group_labels;
		global $new_group_names;
		global $new_rank_hldr;
		global $new_register;
		//global $new_note;
		global $misceObjs;
		
		foreach($ids[1] as $id){
			$grp = $new_group_names->find_by_id($id, "id");
			// Compose into a table name
			$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
			removeFileName_byID_1(0, $grp->id);
			removeFileName_byID_2($grp, $grp_name, "");
			
			$sql_3 = " drop table ".$grp_name;
			$database->all_Queries($sql_3);
			
			// Also remove rank holders
			$new_rank_hldr->delete($grp->id, "grp_id", true, false);
			
			$grp->delete($grp->id, "id", false, false);
		}
		$this_label = $new_group_labels->find_by_id($ids[0], "id");
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		
		// ***	KEEPING LOG	***	//
		$suffix = (count($ids[1]) == 1) ? "child group" : "children groups";
		$content = $thisMem->full_name_1()." removed ".count($ids[1]);
		$content .= " {$suffix} to this Label ";
		$content .= "(".$this_label->name.") on ";
		$history = $misceObjs->save_userHistory($content, $thisMem->id);
		
		// Change the Number-Of-Groups on the Labels table
		$this_label->num_groups -= count($ids[1]);
		$this_label->update("id", false);
		
		list_groups($ids[0]);
	}
	
	$json = json_encode(array("data"=>$each_table));
	echo $json;
?>