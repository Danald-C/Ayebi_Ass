<?php require_once("../all_includes.php"); ?>
<?php
	
	//$value = @$_POST['value'];
	
	// Second or non-master id
	$on_id = @$_POST['on_id'];
	// First or master id
	$member = @$_POST['member'];
	// Checked-state
	$checked = @$_POST['checked'];
	

	start_relationship($member, $on_id, $checked);
	
	function start_relationship($member, $on_id, $checked){
		global $database;
		global $new_relationship;
		global $new_member;
		global $new_user;
		global $misceObjs;
		global $new_session;
		
		$sql_1 = " select * from relationships where member_id='{$member}' and family_id='{$on_id}' limit 1 ";
		$query_1 = $database->all_Queries($sql_1);
		$record_1 = $database->get_selectedResults($query_1);
		
		$sql_2 = " select * from relationships where member_id='{$on_id}' and family_id='{$member}' limit 1 ";
		$query_2 = $database->all_Queries($sql_2);
		$record_2 = $database->get_selectedResults($query_2);
		
		$thisId;
		if(!empty($record_1['id'])){
			$thisId = $record_1['id'];
		}elseif(!empty($record_2['id'])){
			$thisId = $record_2['id'];
		}
		//$relation = $new_relationship->checkRelation_onBothFields($member, $on_id);
		
		$record = (is_numeric($thisId)) ? $new_relationship->find_by_id($thisId, "id") : $new_relationship;
		//$relation;
		if($record->member_id == $member){
			$record->member_id = $member;
			$record->family_id = $on_id;
			//echo "On the First: ".$record->id;
		}elseif($record->member_id == $on_id){
			$record->member_id = $on_id;
			$record->family_id = $member;
			//echo "On the Second: ".$record->id;
		}else{
			$record->member_id = $member;
			$record->family_id = $on_id;
		}
		
		//$user = $new_member->find_by_id($new_session->user_id, "id");
		$user = $new_user->find_by_id($new_session->user_id, "member_id");
		$u_mem = $new_member->find_by_id($user->member_id, "id");
		$FMem = $new_member->find_by_id($member, "id");
		$SMem = $new_member->find_by_id($on_id, "id");
		
		$content = "";
		if(is_numeric($thisId) && $checked){
			//$record->update($thisId, $db_field="id");
			$record->delete($thisId, "id", false, false);
			
			// ***	KEEPING LOG	***	//
			$content .= $u_mem->full_name_1()." removed a relationship ";
			$content .= "between ".$FMem->full_name_1()." and ".$SMem->full_name_1()." on ";
		}else{
			$record->create(false);
			
			// ***	KEEPING LOG	***	//
			$content .= $u_mem->full_name_1()." established a relationship ";
			$content .= "between ".$FMem->full_name_1()." and ".$SMem->full_name_1()." on ";
		}
		$history = $misceObjs->save_userHistory($content, $u_mem->id);
	}
?>