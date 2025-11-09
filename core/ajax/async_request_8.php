<?php require_once("../all_includes.php"); ?>
<?php
	
	$existing_relation = @$_POST['existing_relation'];

	if(isset($existing_relation)){
		echo existing_relation($existing_relation);
	}
	
	function existing_relation($id){
		global $database;
		global $new_relationship;
		global $new_member;
		
		$rel = $new_relationship->checkRelation_onBothFields($id);
		$names = "<ul class=\"suggested_lnames\">";
		foreach($rel[0] as $relatedIDs){
			//$all_member = @$database->all_Queries(" select * from members where id={$relatedIDs} ");
			$mem_rec = $new_member->find_by_id($relatedIDs, "id");
			//while($record = $database->get_selectedResults($all_member)){
				if($mem_rec->id != 1 && $mem_rec->status != 0){
					$names .= "<li><label class=\"checkboxLarge\" style=\"display: block; cursor: pointer;\">";
				
					//$nameTitle = array("gender"=>$record['gender'], "marital_stat"=>$record['marital_stat'], "title"=>$record['title'], "firstname"=>$record['firstname'], "othernames"=>$record['othernames'], "lastname"=>$record['lastname']);
					//$names .= $new_member->full_name($nameTitle);
					$names .= $mem_rec->full_name_1();
					
					$names .= "<span style=\"float: right;\">";
					$names .= "<label class=\"checkboxLarge\">";
					$names .= "<input type=\"checkbox\"";
					// this.checked, the checked state
					// $id, the master or received id
					// $record['id'], all ids generated here due to master id
					// change_relation() is defined in relation_scripts.js
					@$names .= " onChange=\"change_relation(this.checked, {$id}, {$mem_rec->id})\" ";
					$names .= (!empty($mem_rec->id)) ? "checked" : false;
					$names .= " />";
					$names .= "<span class=\"pos_norm\"></span>";
					$names .= "</label></span>";
					$names .= "</label></li>";
				}
			//}
		}
		$names .= "</ul>";
		
		//echo $names;
		$json = json_encode(array("existing"=>$names));
		return $json;
	}
?>