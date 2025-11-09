<?php require_once("../all_includes.php"); ?>
<?php
	
	$get_lname = @htmlentities($_POST['get_lname']);
	$this_member = @htmlentities($_POST['this_member']);
	//$get_lname = "Donyinah";
	//$this_member = 46;
	
	if(isset($get_lname, $this_member)){
		echo get_lastname($get_lname, $this_member);
		//echo $get_lname." ".$this_member;
		//$json = json_encode(array("result"=>$this_member));
		//echo $json;
	}
	
	function get_lastname($lname, $member){
		global $database;
		global $new_member;
		global $new_relationship;
		
		// $member refers to the current logged-in user
		//$sql_1 = " select * from members where lastname='".$lname."' and id!={$member} ";
		$sql_1 = " select id from members where lastname='".$lname."' and id!={$member} ";
		$result_array_1 = $database->all_Queries($sql_1);
		
		$ul = "<ul class=\"suggested_lnames\">";
		while($record = $database->get_selectedResults($result_array_1)){
			$mem_rec = $new_member->find_by_id($record["id"], "id");
			if($mem_rec->id != 1 && $mem_rec->status != 0 || $mem_rec->status != 2){
				$ul .= "<li><label class=\"checkboxLarge\" style=\"display: block; cursor: pointer;\">";
				
				$ul .= $mem_rec->full_name_1();
				$ul .= "<span style=\"float: right;\">";
				$ul .= "<label class=\"checkboxLarge\">";
				$ul .= "<input type=\"checkbox\"";
				$ul .= " onChange=\"change_relation(this.checked, {$member}, {$mem_rec->id})\" ";
				$rel = $new_relationship->checkRelation_onBothFields($member);
				foreach($rel[0] as $relatedIDs){
					$ul .= ($relatedIDs == $mem_rec->id) ? "checked" : false;
				}
				$ul .= " />";
				$ul .= "<span class=\"pos_norm\"></span>";
				$ul .= "</label></span>";
				
				$ul .= "</label></li>";
			}
		}
		$ul .= "</ul>";
		//echo $ul;
		$json = json_encode(array("result"=>$ul));
		return $json;
	}
?>