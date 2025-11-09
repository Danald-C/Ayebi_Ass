<?php require_once("../all_includes.php"); ?>
<?php
	$tbl_name = @$_POST['tbl_name'];
	if($tbl_name == "general"){
		echo get_generalList();
	}else{
		echo get_list($tbl_name);
	}

	function get_list($tbl_name){
		global $database;
		global $misceObjs;
		
		$sql_1 = " select * from ".$tbl_name." ";
		$query_1 = $database->all_Queries($sql_1);
		
		$count = 0;
		$found_rec;
		$ul = "<form method=\"post\" action=\"";
		$ul .= $misceObjs->basic_url("register.php", $custom_path=false);
		$ul .= "\"><ul class=\"suggested_lnames\">";
		$ul .= "<input type=\"hidden\" name=\"type\" value=\"{$tbl_name}\" />";
		while($records_1 = $database->get_associativeResults($query_1)){
			$sql_2 = " select * from members where id={$records_1['member_id']} ";
			$query_2 = $database->all_Queries($sql_2);
			while($records_2 = $database->get_associativeResults($query_2)){
				
				$count++;
				$nameTitle = array("gender"=>$records_2['gender'], "marital_stat"=>$record['marital_stat'], "title"=>$records_2['title'], "firstname"=>$records_2['firstname'], "othernames"=>$records_2['othernames'], "lastname"=>$records_2['lastname']);
				
				if($records_2['id'] != 1 && $records_2['status'] != 0){
					$ul .= "<li>";
					$ul .= title_andName($nameTitle);
					$ul .= "<span style=\"float: right;\">";
					$ul .= "<label class=\"checkboxLarge\">";
					$ul .= "<input type=\"checkbox\" name=\"values_{$count}\" value=\"{$records_2['id']}\" />";
					$ul .= "<span class=\"pos_norm\"></span>";
					$ul .= "</label></span>";
					$ul .= "</li>";
				}
				$found_rec = (!empty($records_2['id'])) ? true : false;
			}
		}
		if($found_rec){
			$ul .= "<input type=\"submit\" style=\"cursor: pointer; width: 150px; border: 5px solid #7B798F; background: #7B798F; color: #fff; line-height: 30px;\" name=\"create_register\" value=\"Create Now\" />";
		}
		$ul .= "</ul></form>";
		$json = json_encode(array("result"=>$ul));
		return $json;
	}
	
	function get_generalList(){
		global $misceObjs;
		
		$sql = " select * from members ";
		
		$query = mysql_query($sql);
		
		$count = 0;
		$found_rec;
		$ul = "<form method=\"post\" action=\"";
		$ul .= $misceObjs->basic_url("register.php", $custom_path=false);
		$ul .= "\"><ul class=\"suggested_lnames\">";
		$ul .= "<input type=\"hidden\" name=\"type\" value=\"general\" />";
		while($records = mysql_fetch_assoc($query)){
				
			$count++;
			$nameTitle = array("gender"=>$records['gender'], "title"=>$records['title'], "firstname"=>$records['firstname'], "othernames"=>$records['othernames'], "lastname"=>$records['lastname']);
			
			if($records['id'] != 1){
				$ul .= "<li>";
				$ul .= title_andName($nameTitle);
				$ul .= "<span style=\"float: right;\">";
				$ul .= "<label class=\"checkboxLarge\">";
				$ul .= "<input type=\"checkbox\" name=\"values_{$count}\" value=\"{$records['id']}\" />";
				$ul .= "<span class=\"pos_norm\"></span>";
				$ul .= "</label></span>";
				$ul .= "</li>";
			}
			$found_rec = (!empty($records['id'])) ? true : false;
		}
		if($found_rec){
			$ul .= "<input type=\"submit\" style=\"cursor: pointer; width: 150px; border: 5px solid #7B798F; background: #7B798F; color: #fff; line-height: 30px;\" name=\"create_register\" name=\"create_register\" value=\"Create Now\" />";
		}
		$ul .= "</ul></form>";
		$json = json_encode(array("result"=>$ul));
		return $json;
	}
?>