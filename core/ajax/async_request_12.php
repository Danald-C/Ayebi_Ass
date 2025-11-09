<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	//	***	THIS PAGE IS CONNECTED TO main.js	***	//
	
	//$caption = @$_REQUEST['caption'];
	//$cap_allowed = @$_REQUEST['cap_allowed'];
	//$print_content = @$_REQUEST['content'];
	
	$mode = @$_REQUEST['mode'];
	$content = @$_REQUEST['content'];
	//$mode = "save_prog_set";
	//$content = array(array(2, 3, 7, 8, 9, 10, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25), 1, "The Entire Church");
	//$content = array(0);
	
	
	/*$all_ids = array();
	$all_rec = $new_member->find_all();
	while($rec = $database->get_selectedResults($all_rec)){
		$all_ids[] = $rec['id'];
	}
	$mode = "list_mems";
	$content = array($all_ids, "Attendance Register On Thursday April 22, 2021 For [ The Entire Church ]: PRESENTEES", "The Entire Church");*/
	
	
	$misceObjs->request_dir("membership_data");
	$dir = $misceObjs->get_dir_2.DS;
	
	if(!is_dir($dir)){
		mkdir($dir, 0744, false);
	}
	
	//if(isset($print_content)){
	if(isset($mode)){
		//$print_content = array();
		//$print_content[] = $print_content;
		
		if($mode == "mem_page"){
			$print_caption = array();
			//$print_caption[] = $cap_allowed;
			//$print_caption[] = ($cap_allowed == "true") ? $caption : "";
			$print_caption[] = $content[2];
			$print_caption[] = ($content[2] == "true") ? $content[1] : "";
			
			$written;
			//if($misceObjs->log_file("w", $content[3], "print", "print_content.txt", false)){
			if($misceObjs->log_file("w", $content[3], "print", "print_content.txt")){
				//$misceObjs->log_file("w", $print_caption, "print", "other.txt", false);
				$misceObjs->log_file("w", $print_caption, "print", "other.txt");
				$written = "File successfully written...";
			}else{
				$written = "Writing file could not complete...";
			}
			
			$json = json_encode(array("data"=>$written));
			echo $json;
		}
		if($mode == "mem_data"){
			save_mem_data($content);
		}
		if($mode == "list_mems"){
			save_all_mems($content);
		}
		if($mode == "all_mem_data"){
			save_all_mem_data($content);
		}
		if($mode == "all_mem_tmp_data"){
			save_all_tmp_mems($content);
		}
		if($mode == "save_prog_set"){
			//save_prog_set($content);
			save_prog_set($content);
		}
		if($mode == "save_att_sheet"){
			//save_prog_set($content);
			save_att_sheet($content);
		}
	}
	
	function save_mem_data($id){
		global $database;
		global $new_member;
		global $new_img;
		global $img_parent;
		global $new_group_labels;
		global $new_group_names;
		global $new_rank;
		global $new_rank_hldr;
		global $misceObjs;
		
		global $dir;
		
		$objPHPExcel = new PHPExcel();
		
		$alphabet = range('A', 'Z');
		$all_columns = array();
		for($i=0; $i<count($alphabet); $i++){
			$all_columns[] = range('A', 'Z');
		}
		
       	//$system = $new_system->find_by_id(1, "id");
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$mem_rec = $new_member->find_by_id($id, "id");
		$img_rec = $new_img->find_by_id($mem_rec->id, "member_id");
		$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
		$smallImg_2		= $img_parent->small_image_location;
		
		$fullname = $mem_rec->firstname." ";
		$fullname .= ($mem_rec->othernames == "") ? "" : $mem_rec->othernames." ";
		$fullname .= $mem_rec->lastname;
		
		$dob = new DateTime(date('Y-m-d H:i:s', strtotime($mem_rec->dob)));
		$now = $misceObjs->nowDt_InUnixTS(time());
		$age_diff = $misceObjs->date_difference($now, $dob->getTimestamp());
		$dob_str = $misceObjs->dateTo_string($mem_rec->dob);
		$dob = ($mem_rec->dob != "0000-00-00") ? $dob_str[0].". ({$age_diff[0]} years old.)" : "";
		
		$baptism = ($mem_rec->dobapt != "0000-00-00") ? "On: ".$dobapt_str[0] : "";
		$baptism .= (!empty($mem_rec->baptby)) ? " ".$mem_rec->baptby : "";
		$occup = (!empty($mem_rec->occupation)) ? $mem_rec->occupation : "";
		
		$residence = "";
		if(!empty($mem_rec->residence)){
			$residence = "Lives in: ".$mem_rec->residence.".";
		}
		if(!empty($mem_rec->house_number)){
			$residence .= " House no.: ".$mem_rec->house_number;
		}
		
		$contact = "";
		if($mem_rec->contact_number != 0){
			$contact .= "Number: ";
			$contact .= "0".$mem_rec->contact_number.".";
		}
		if(!empty($mem_rec->email)){
			$contact .= " ";
			$contact .= "Email: ";
			$contact .= $mem_rec->email;
		}
		
		$position = "";
		if($mem_rec->groups == 1){
			$all_labels = $new_group_labels->find_all();
			while($rec_1 = $database->get_objectResults($all_labels)){
				if($rec_1->status == 1){
					$compose_pos = "[ ";
					$compose_pos .= truncate_name($rec_1->name);
					$compose_pos .= " => ";
					$get_pos = array();
					
					$grp_name = $new_group_names->findMultiple_by_id($rec_1->id, "label_id");
					while($rec_2 = $database->get_objectResults($grp_name)){
						$grp_table = $misceObjs->group_table_names($rec_2->id, $rec_2->name);
						$sql = " select * from ".$grp_table." where member_id=".$mem_rec->id." ";
						$query = $database->all_Queries($sql);
						$ret_num = $database->get_numOFrows($query);
						if($ret_num > 0){
							$compose_pos .= truncate_name($rec_2->name);
							$compose_pos .= ", ";
							$get_pos[] = 1;
						}else{
							$get_pos[] = 0;
						}
						/*while($record = $database->get_associativeResults($query)){
							if(is_numeric($record['member_id'])){
								$rank_dep = ranks_and_deps($rec_2->id, false);
								$position .= $rank_dep.", ";
							}
						}*/
					}
					$compose_pos .= " ], ";
					
					if($misceObjs->val_exist(1, $get_pos)){
						$position .= $compose_pos;
					}
				}
			}
		}
		
		$welfare = ($mem_rec->welfare == 1) ? "Yes, Part of Welfare" : "";
		
		$parents_details = "";
		if(!empty($mem_rec->father_alive)){
			$parents_details .= "Father's Name: ";
			$parents_details .= $mem_rec->father_alive;
		}
		if(!empty($mem_rec->mother_alive)){
			$parents_details .= " Mother's Name: ";
			$parents_details .= $mem_rec->mother_alive;
		}
		
		$suffix_1 = ($mem_rec->have_child == 1) ? "" : "ren";
		$marital_stat = "{$mem_rec->marital_stat} ";
		$marital_stat .= ($mem_rec->have_child > 0) ? "with: ".$mem_rec->have_child." child{$suffix_1}" : "";
		
		$ranks = "";
		$all_ranks = $new_rank_hldr->findMultiple_by_id($mem_rec->id, "member_id");
		$ret_num = $database->get_numOFrows($all_ranks);
		if($ret_num >= 1){
			while($rec = $database->get_associativeResults($all_ranks)){
				$rank = $new_rank->find_by_id($rec['rank_id'], "id");
				$rank_dep = ranks_and_deps($rec['grp_id'], true);
				$ranks .= $rank->rank." ".$rank_dep.",                          ";
				
			}
		}
		
		$date_reg = date("l F d, Y", strtotime($mem_rec->register_date));
		
		
		$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
		$a_cont = array($org_init, "MEMBERSHIP INFORMATION", "", "Membership ID:", "Name:", "Date Of Birth:", "Baptism Details:", "Nationality:", "Occupation:", "Residence Details:", "Contact Details:", "Groups Affiliated:", "Welfare Status:", "Parents Details:", "Marital Status:", "Positions:", "Date Registered:");
		
		$b_cont = array("", "", "", $mem_rec->id, $fullname, $dob, $baptism, $mem_rec->nation, $occup, $residence, $contact, $position, $welfare, $parents_details, $marital_stat, $ranks, $date_reg);
		
		$all_rows = array($a_cont, $b_cont);
		//$all_columns = generate_columns(count($all_rows[0]));
		for($i=0; $i<count($all_rows); $i++){
			//$row = $i+1;
			for($j=0; $j<count($all_rows[$i]); $j++){
				$column = $all_columns[$j][$i];
				$row = $j+1;
				//$column = $all_columns[$j];
				$cell = $column.$row;
				$value = $all_rows[$i][$j];
				$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
				$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
				
				if($row == 3){
					$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(120);
				}
				if($column == "B" && $row == 4){
					$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING);
				}
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				
				//echo $row." ";
				//print_r($all_rows[$i][$j]);
				//echo "<br />";
			}
			//echo "<br />";
			//echo "<br /><br />";
		}
		
		$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
		$objPHPExcel->getActiveSheet()->getStyle('A1:B17')->applyFromArray($styleArray);
		$styleArray['font'] = array('bold'=>true);
		$objPHPExcel->getActiveSheet()->getStyle('A1:B2')->applyFromArray($styleArray);
		
		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(60);
		$objPHPExcel->getActiveSheet()->mergeCells('A1:B1');
		$objPHPExcel->getActiveSheet()->mergeCells('A2:B2');
		$objPHPExcel->getActiveSheet()->mergeCells('A3:B3');
		$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
		if($img_rec->img_available == 1){
			$gdImage = imagecreatefromjpeg("../../home/".$smallImg_2);
			
			$objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
			$objDrawing->setImageResource($gdImage);
			$objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
			$objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
			$objDrawing->setHeight(150);
			$objDrawing->setCoordinates('A3');
			$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
		}else{
			$objPHPExcel->getActiveSheet()->SetCellValue('A3', "No Image.");
		}
		
		// FIT THE PAGES WHEN PRINTING
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
		
		$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		//$ohjWriter->save(str_replace('.php', '.xlsx', __FILE__));
		$ohjWriter->save($dir."{$mem_rec->id}_member_profile.xlsx");
			
		//$json = json_encode(array("data"=>$content));
		//echo $json;
	}
	
	function save_all_mems($contents){
		global $misceObjs;
		
		global $dir;
		global $combine_data;
		
		if(count($contents[0]) > 0){
			$mem_state = ($contents[1] == 0) ? "offed_mems" : "0_members";
			for($j=0; $j<count($contents[0]); $j++){
				$assoc_elem = array("id"=>$contents[0][$j]);
				//getMember_list_data(0, "0_members", $assoc_elem);
				getMember_list_data(0, $mem_state, $assoc_elem);
			}
			
			$objPHPExcel = new PHPExcel();
			
			//$all_columns = range('A', 'Z');
			
			$directory = array("v", "engine");
			$factory_file = array($directory, "system.json");
			$factory = $misceObjs->openJSON_file("", $factory_file, true);
			
			$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
			$heading = array();
			$heading[] = array($org_init, "", "", "", "", "", "", "", "", "", "", "");
			for($i=2; $i<count($contents); $i++){;
				$heading[] = array($contents[$i], "", "", "", "", "", "", "", "", "", "", "");
			}
			$caption = array("S/N", "ID", "Name", "Date Of Birth", "Sex", "Residential/Digital Address", "Mobile Number", "Marital Status", "No. Of Children", "Occupation", "Tick", "ID");
			
			//$assoc_names = array("address", "age", "contnum", "date", "dobnum", "dobstring", "fn", "gender", "id", "img", "ln", "maritalstat", "month", "name_1", "name_2", "numchildren", "occupation", "on", "yEnded", "yJoined", "year");
			$assoc_names = array("num", "id_1", "fullname", "dobnum", "gender", "address", "contnum", "maritalstat", "numchildren", "occupation", "tick", "id_2");
			$all_rows = array();
			for($i=0; $i<count($combine_data[0]); $i++){
				$value_set = array();
				foreach($combine_data[0][$i] as $key => $value){
					if($misceObjs->val_exist($key, $assoc_names)){
						$this_key = $assoc_names[$misceObjs->valIn_arr];
						if($this_key == "gender"){
							$value = ($value == "Male") ? "M" : "F";
						}
						if($this_key == "dobstring"){
							$value = $value[0];
						}
						$value_set[$this_key] = $value;
					}else{
						$value = $combine_data[0][$i]["fn"]." ";
						$value .= $combine_data[0][$i]["on"];
						$value .= " ".$combine_data[0][$i]["ln"];
						$value_set["fullname"] = $value;
						
						$value = $combine_data[0][$i]["id"];
						$value_set["id_1"] = $value;
						
						$value = $combine_data[0][$i]["address"];
						$value .= " ".$combine_data[0][$i]["hse_num"]; 
						$value_set["address"] = $value;
						
						$value = "[             ]";
						$value_set["tick"] = $value;
						
						$value = $combine_data[0][$i]["id"];
						$value_set["id_2"] = $value;
						
						$value = $i+1;
						// All ints must be converted to strings
						$value_set["num"] = "{$value}";
						
						// To add more just compose & assign eg.
						# $value = $contents[$i]["some_val"];
						# $value_set["this_assoc"] = $value;
					}
				}
				$all_rows[] = $value_set;
			}
			
			function rearrange_assocArr($n, $arr_1, $arr_2, $composer){
				if($n < count($arr_1)){
					$composer[] = $arr_2[$arr_1[$n]];
					return rearrange_assocArr($n+=1, $arr_1, $arr_2, $composer);
				}else{
					return $composer;
				}
			}
			$hold_rows = $all_rows;
			$all_rows = array();
			for($i=0; $i<count($heading); $i++){
				$all_rows[] = $heading[$i];
			}
			$all_rows[] = $caption;
			for($i=0; $i<count($hold_rows); $i++){
				$all_rows[] = rearrange_assocArr(0, $assoc_names, $hold_rows[$i], array());
			}
			
			$all_columns = generate_columns(count($all_rows[0]));
			for($i=0; $i<count($all_rows); $i++){
				$row = $i+1;
				//echo $row.": ";
				for($j=0; $j<count($all_rows[$i]); $j++){
					$column = $all_columns[$j];
					$cell = $column.$row;
					$value = $all_rows[$i][$j];
					//echo $cell.": ".$value.", ";
					//echo $value.", ";
					
					$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
					$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(10);
					
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					
					if($j == 2){
						$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(30);
						$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					}
					if($j == 3 || $j == 5 || $j == 6 || $j == 9){
						$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(20);
					}
					if($j == 5 || $j == 9){
						$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setWrapText(true);
					}
		
					
					$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING); 
				}
				//echo "<br />";
			}
			
			$total_num = count($contents[0]);
			$last_row = count($all_rows)+1;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$last_row, "TOTAL:");
			$objPHPExcel->getActiveSheet()->SetCellValue($all_columns[$j-1].$last_row, "{$total_num}");
			$objPHPExcel->getActiveSheet()->getRowDimension($last_row)->setRowHeight(30);
			$objPHPExcel->getActiveSheet()->mergeCells("A".$last_row.":".$all_columns[$j-2].$last_row);
			
			$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
			
			$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			
			$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
			$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$j-1].$last_row)->applyFromArray($styleArray);
			
			$styleArray['font'] = array('bold'=>true);
			for($i=0; $i<count($heading); $i++){
				//$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$j-1].$i)->applyFromArray($styleArray);
				$cell_1 = 'A'.($i+1);
				$cell_2 = $all_columns[$j-1].($i+1);
				$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
			}
			$objPHPExcel->getActiveSheet()->getStyle('C'.(count($heading)+1).':'.$all_columns[$j-1].(count($heading)+1))->getAlignment()->setWrapText(true);
		
			// FIT THE PAGES WHEN PRINTING
			$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
			$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
			
			$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
			
			$filename = ($contents[1] == 0) ? "Inactive Members" : "Active Members";
			$filename .= " ".date("Y-m-d");
			//$ohjWriter->save(str_replace('.php', '.xlsx', __FILE__));
			$ohjWriter->save($dir.$filename.".xlsx");
		
			//$json = json_encode(array("data"=>$all_columns));
			//echo $json;
		}
	}
	
	function save_all_mem_data($ids){
		foreach($ids as $id){
			save_mem_data($id);
		}
	}
	
	function save_all_tmp_mems($contents){
		global $misceObjs;
		global $dir;
		
		$tmp_mems_file = array("attendance", "tmp_members.json");
		$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
		
		$objPHPExcel = new PHPExcel();
		
		//$all_columns = range('A', 'Z');
	
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
		$heading = array();
		$heading[] = array($org_init, "", "", "", "", "");
		for($i=0; $i<count($contents); $i++){;
			$heading[] = array($contents[$i], "", "", "", "", "");
		}
		$caption = array("S/N", "Name", "Sex", "Mobile Number", "Showed Up On", "Tick");
		
		$all_rows = array();
		//$tmp_mems_data = $misceObjs->getAllJSON_assocContent($tmp_mems[0]);
		//$all_data = array();
		$tmp_mems_data = array();
		$years = array_keys($tmp_mems[0]);
		for($i=0; $i<count($years); $i++){
			$value_set = array();
			$all_months = array_keys($tmp_mems[0][$years[$i]]);
			for($j=0; $j<count($all_months); $j++){
				$assoc_names = array_keys($tmp_mems[0][$years[$i]][$all_months[$j]]);
				$get_data = array();
				for($k=0; $k<count($assoc_names); $k++){
					$this_data = $tmp_mems[0][$years[$i]][$all_months[$j]][$assoc_names[$k]];
					$get_data[] = $this_data;
				}
				$tmp_mems_data[] = $get_data;
			}
		}
		
		$sn = 0;
		for($i=0; $i<count($tmp_mems_data); $i++){
			for($j=0; $j<count($tmp_mems_data[$i]); $j++){
				$value_set_1 = array();
				for($k=0; $k<count($tmp_mems_data[$i][$j]); $k++){
					$value_set_2 = array();
					$each_data = $tmp_mems_data[$i][$j][$k];
					//print_r($each_data[0][0]);
					//echo "<br />";
					
					$sn += 1;
					$value = "{$sn}";
					$value_set_2[] = $value;
					
					$value = $each_data[0][0];
					$value .= ($each_data[0][1] != "") ? " ".$each_data[0][1] : "";
					$value .= " ".$each_data[0][2];
					$value_set_2[] = $value;
					
					$value = $each_data[1][0];
					$value_set_2[] = $value;
					
					$value = "0".$each_data[1][1];
					$value_set_2[] = $value;
					
					$value = $each_data[1][3][0];
					$value_set_2[] = $value;
					
					$value = "[             ]";
					$value_set_2[] = $value;
					
					$value_set_1[] = $value_set_2;
				}
				//print_r($value_set_1);
				//echo "<br />";
				$all_rows[] = $value_set_1;
			}
		}
		
		$hold_rows = $all_rows;
		$all_rows = array();
		for($i=0; $i<count($heading); $i++){
			$all_rows[] = $heading[$i];
		}
		$all_rows[] = $caption;
		
		for($i=0; $i<count($hold_rows); $i++){
			for($j=0; $j<count($hold_rows[$i]); $j++){
				//print_r($hold_rows[$i][$j]);
				//echo "<br />";
				$all_rows[] = $hold_rows[$i][$j];
			}
		}
		//print_r($all_rows);
		
		$all_columns = generate_columns(count($all_rows[0]));
		for($i=0; $i<count($all_rows); $i++){
			$row = $i+1;
			for($j=0; $j<count($all_rows[$i]); $j++){
				$column = $all_columns[$j];
				$cell = $column.$row;
				$value = $all_rows[$i][$j];
				//echo $value.", ";
				
				$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
				$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
				$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(10);
				
				
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				
				if($j == 1){ // When it's the name, align left
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(30);
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				}
				
				if($j == 3 || $j == 4){
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(20);
				}
					
				$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING);
			}
			//echo "<br />";
		}
			
		// LAST ROW WHICH IS TOTAL
		$last_row = count($all_rows)+1;
		$objPHPExcel->getActiveSheet()->SetCellValue("A".$last_row, "TOTAL:");
		$objPHPExcel->getActiveSheet()->SetCellValue($all_columns[$j-1].$last_row, "{$sn}");
		$objPHPExcel->getActiveSheet()->getRowDimension($last_row)->setRowHeight(30);
		$objPHPExcel->getActiveSheet()->mergeCells("A".$last_row.":".$all_columns[$j-2].$last_row);
		// Centering the last row
		// Cell A.last-row
		$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		// Cell B.last-row
		$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
		// Bolden First Row Borders
		$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
		$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$j-1].$last_row)->applyFromArray($styleArray);
		
		// Bolden All Headings Font
		$styleArray['font'] = array('bold'=>true);
		for($i=0; $i<count($heading); $i++){
			$cell_1 = 'A'.($i+1);
			$cell_2 = $all_columns[$j-1].($i+1);
			$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
			$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
		}
		
		$objPHPExcel->getActiveSheet()->getStyle('B3:'.$all_columns[$j-1].'3')->getAlignment()->setWrapText(true);
		
		// FIT THE PAGES WHEN PRINTING
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
		
		$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		//$ohjWriter->save(str_replace('.php', '.xlsx', __FILE__));
		$ohjWriter->save($dir."Temporary Members Data.xlsx");
	}
	
	function save_prog_set($content){
		for($i=0; $i<count($content); $i++){
			save_all_progs($content[$i]);
		}
	}
	
	function save_all_progs($action){
		global $misceObjs;
		global $dir;
		
		$objPHPExcel = new PHPExcel();
		
		//$all_columns = range('A', 'Z');
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		//$all_progs = $factory_prog[0];
		$all_progs = $factory_prog;
		
		$directory = array("v", "engine");
		$factory_sys_file = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		$heading = array();
		$org_init = strtoupper($factory_sys[2][0]).", ".strtoupper($factory_sys[2][1]);
		
		$index_0 = $all_progs[$action][0];
		//print_r($index_0);
		$col_len = 0;
		$all_rows = array();
		for($i=0; $i<count($index_0); $i++){ // Index 0 is parent array to all the days
			$day_data = $index_0[$i][0];
			$day_theme = $index_0[$i][1];
			$day_date = $index_0[$i][2][0];
			$day_num = $index_0[$i][2][1];
			$all_rows[] = array("Day No.: ".$day_num."; Day Theme: ".$day_theme."; Day Date: ".strip_tags($day_date[0]), 0);
			
			$compose_data = array();
			$each_prog = array();
			if(count($day_data) > 0){
				for($j=0; $j<count($day_data); $j++){
					$activities = $day_data[$j][0][0];
					$mem_data = $day_data[$j][0][1];
					if(count($activities) > $col_len){
						$col_len = count($activities);
					}
					//$compose_data = array();
					// Associated Data to Activities
					for($k=0; $k<count($activities); $k++){
						$this_data = "";
						if(count($mem_data[$k]) > 0){
							for($l=0; $l<count($mem_data[$k]); $l++){
								$this_data .= "[Name: ".$mem_data[$k][$l][1];
								$this_data .= "; Contact: ".$mem_data[$k][$l][2]."]";
								$this_data .= ($l < count($mem_data[$k])-1) ? ", " : "";
							}
						}/*else{
							$this_data .= "";
						}*/
						$compose_data[] = $this_data;
					}
					$prog_name = "Program Name/Description: ".$day_data[$j][1];
					$each_prog[] = array($prog_name, 0);
					$each_prog[] = array($activities, 2);
					$each_prog[] = array($compose_data, 2);
				}
			}else{
				// Empty Bodies
				//$each_prog[] = array("", 1);
				for($k=0; $k<count($activities); $k++){
					$compose_data[] = "";
				}
				$prog_name = "Program Name/Description: ";
				$each_prog[] = array($prog_name, 0);
				$each_prog[] = array($activities, 2);
				$each_prog[] = array($compose_data, 2);
			}
			$all_rows[] = array($each_prog, 2);
		//echo "<br />";
		//echo "<br />";
		}
		
		$compose_heading_1 = array();
		$compose_heading_2 = array();
		$compose_heading_3 = array();
		
		$compose_heading_1[0] = $org_init;
		$from_to = "From: ".strip_tags($all_progs[$action][1][0][0])." To: ".strip_tags($all_progs[$action][1][1][0]);
		if($all_progs[$action][1][2] == 1){
			$from_to = "On: ".strip_tags($all_progs[$action][1][0][0]);
		}
		$compose_heading_2[0] = "Overall Theme: ".$all_progs[$action][2];
		$compose_heading_3[0] = $from_to;
		
		for($i=1; $i<$col_len; $i++){
			$compose_heading_1[$i] = "";
			$compose_heading_2[$i] = "";
			$compose_heading_3[$i] = "";
		}
		$heading[] = $compose_heading_1;
		$heading[] = $compose_heading_2;
		$heading[] = $compose_heading_3;
		//print_r($all_rows);
		//echo "<br />";
		//echo "<br />";
		
		// Index 1: 0'treat it as a heading', 1'empty', 2'contains body/data'
		// Get the Data length in culomns
		for($i=0; $i<count($all_rows); $i++){
			if($all_rows[$i][1] == 0){
				$compose_heading_4 = array();
				$compose_heading_4[0] = $all_rows[$i][0];
				for($j=1; $j<$col_len; $j++){
					$compose_heading_4[$j] = "";
				}
				$all_rows[$i][0] = $compose_heading_4;
			
			// If not 0 it's 2
			}else{
				for($j=0; $j<count($all_rows[$i][0]); $j++){
					if($all_rows[$i][0][$j][1] == 0){ // Body's Heading
						$compose_heading_5 = array();
						$compose_heading_5[0] = $all_rows[$i][0][$j][0];
						for($k=1; $k<$col_len; $k++){
							$compose_heading_5[$k] = "";
						}
						$all_rows[$i][0][$j][0] = $compose_heading_5;
					}else{
						/*if($all_rows[$i][0][$j][1] == 1){ // Empty Body
							$compose_heading_6 = array();
							for($k=0; $k<$col_len; $k++){
								$compose_heading_6[$k] = "";
							}
							$all_rows[$i][0][$j][0] = $compose_heading_6;
						}else{*/ // Body Contains data
							if($col_len > count($all_rows[$i][0][$j][0])){
								$curr_len = count($all_rows[$i][0][$j][0]);
								for($k=$curr_len; $k<$col_len; $k++){
									$all_rows[$i][0][$j][0][$k] = "";
								}
						//print_r($all_rows[$i][0][$j][0]);
						//echo "<br />";
						//echo "<br />";
							}
						//}
					}
				}
			}
		}
		//print_r($all_rows);
		//echo "<br />";
		//echo "<br />";
		
		$hold_rows = $all_rows;
		$all_rows = array();
		$rowspan = array();
		for($i=0; $i<count($hold_rows); $i++){
			if($hold_rows[$i][1] == 0){
				// 1: Identify in-between colspan
				$all_rows[] = array($hold_rows[$i][0], 1);
			}else{
				//echo $i;
							//print_r($hold_rows[$i][0]);
							//echo "<br /><br />";
				for($j=0; $j<count($hold_rows[$i][0]); $j++){
							//print_r($hold_rows[$i][0][$j][0]);
							//echo "<br />";
					if($hold_rows[$i][0][$j][1] == 0){
						// 1: Identify in-between colspan
						$all_rows[] = array($hold_rows[$i][0][$j][0], 1);
					}else{
						if($hold_rows[$i][0][$j][1] == 1){
							$all_rows[] = array($hold_rows[$i][0][$j][0], 0);
						}else{
							$all_rows[] = array($hold_rows[$i][0][$j][0], 0);
						}
					}
				}
			}
		}
		
		//$merged = array_merge($hold_rowspan, $rowspan);
		//$filter_rowspan = $misceObjs->compare_contents(array(1, 0), $merged, array());
		
		
		// Collect both heading & body
		$hold_rows = $all_rows;
		$all_rows = array();
		// First collect heading
		for($i=0; $i<count($heading); $i++){
			$all_rows[] = $heading[$i];
		}
		// Then collect body
		for($i=0; $i<count($hold_rows); $i++){
			$all_rows[] = $hold_rows[$i];
		}
		$hold_rows = array();
		
		$filter_rowspan = array();
		$filter_data_row = array();
		$find_data = 0;
		for($i=count($heading); $i<count($all_rows); $i++){
			if(count($all_rows[$i]) > 1){
				if($all_rows[$i][1] == 1){
					// Get identified rowspan 'to merge cells' indexes
					$filter_rowspan[] = $i+1;
				}
				if($all_rows[$i][1] == 0){
					if($find_data == 1){
						$filter_data_row[] = $i+1;
						$find_data = 0;
					}else{
						$find_data ++;
					}
					//echo $find_data;
					//echo "<br />";
				}
				// Restore all rows without numbered indexes
				$all_rows[$i] = $all_rows[$i][0];
			}
		}
		//print_r($filter_data_row);
		$all_columns = generate_columns(count($all_rows[0]));
		for($i=0; $i<count($all_rows); $i++){
			$row = $i+1;
			for($j=0; $j<count($all_rows[$i]); $j++){
				$column = $all_columns[$j];
				$cell = $column.$row;
				$value = $all_rows[$i][$j];
				//print_r($value);
				//echo $value;
				//echo "<br />";
				
				$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
				if($misceObjs->val_exist($row, $filter_data_row)){
					$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
				}else{
					$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
				}
				$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(30);
				
				
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
				if($row >= count($heading)){
					if($col_len >= 1){
						$objPHPExcel->getActiveSheet()->getStyle('A'.$row.':'.$all_columns[$col_len-1].$row)->getAlignment()->setWrapText(true);
					}
				}
					
				$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING);
				
				$styles = array('font' => array('size' => 12));
				//$objPHPExcel->getActiveSheet()->getStyle($cell)->applyFromArray($styles);
			}
		}
		$last_row = count($all_rows)+1;
		
		// Bolden First Row Borders
		$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
		if($col_len >= 1){
			$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$col_len-1].$last_row)->applyFromArray($styleArray);
		}
		
		if($col_len >= 1){
			// Bolden All Headings Font
			// Colspan Heading
			$styleArray['font'] = array('bold'=>true);
			for($i=0; $i<count($heading); $i++){
				$cell_1 = 'A'.($i+1);
				$cell_2 = $all_columns[$col_len-1].($i+1);
				$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
			}
			// Bolden All Headings Font
			// Colspan Inbetween indexes
			for($i=0; $i<count($filter_rowspan); $i++){
				$num = $filter_rowspan[$i];
				$cell_1 = 'A'.$num;
				$cell_2 = $all_columns[$col_len-1].$num;
				$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
			}
		}
		
		// FIT THE PAGES WHEN PRINTING
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
		
		$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$ohjWriter->save($dir."Programs Set {$action} ".date("Y-m-d").".xlsx");
		
		//$json = json_encode(array("data"=>$indexes));
		//echo $json;
	}
	
	function save_att_sheet($content){
		global $misceObjs;
		global $dir;
		
		$objPHPExcel = new PHPExcel();
		
		//$all_columns = range('A', 'Z');
		
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		//$misceObjs->openJSON_file($content, array("attendance", "save_fin_data.json"), false);
		
		// $content[0]: [0] Timeline Att. Data [1] Backsliders
		// $content[0][1][0]: Current & Previous attendance data
		// $content[0][1][0][0]: Previous attendance data (Always check size)
		// $content[0][1][0][0][0]: Previous Other Info
		// $content[0][1][0][0][1]: Previous Presentees Data
		// $content[0][1][0][0][1][0]: Previous Presentees Ids
		// $content[0][1][0][0][1][1]: Previous Presentees Time
		// $content[0][1][0][0][2]: Previous Absentees
		// $content[0][1][0][0][2][0]: Previous Absentees Ids
		// $content[0][1][0][0][2][1]: Previous Absentees Time
		// $content[0][1][0][1]: Current attendance data (Always check size)
		// $content[0][1][0][1][0]: Current Other Info
		// $content[0][1][0][1][1]: Current Presentees Data
		// $content[0][1][0][1][1][0]: Current Presentees Ids
		// $content[0][1][0][1][1][1]: Current Presentees Time
		// $content[0][1][0][1][2]: Current Absentees Data
		// $content[0][1][0][1][2][0]: Current Absentees Ids
		// $content[0][1][0][1][2][1]: Current Absentees Time
		// $content[0][1][1]: Backslider data
		$all_data_file = array("mems_list", $content[0][2][0][2][0].".json");
		$all_mem_data = $misceObjs->openJSON_file("", $all_data_file, true);
		
		$all_days = array(); // Attendance data for each day
		for($i=0; $i<count($content[0][0]); $i++){
			for($j=0; $j<count($content[0][0][$i][0]); $j++){
				$each_month = $content[0][0][$i][0][$j][1];
				$each_day = $content[0][0][$i][0][$j][2];
				for($k=0; $k<count($each_day); $k++){
					$all_days[] = $content[0][0][$i][0][$j][3][$k];
				}
			}
		}
		
		
		// # ## Process All Rows
		$all_rows = array();
		$get_col_data = array();
		
		// Prepare first sheet/data row
		$all_cols_num = 3;
		$sess_set = array();
		if($content[0][2][1][1][1] == 1){
			for($i=0; $i<count($all_days); $i++){
				$date = $all_days[$i][0][0];
				$each_date = array($date, array());
				for($j=0; $j<count($all_days[$i][1]); $j++){
					$other_info = $all_days[$i][1][$j][0];
					$all_cols_num ++;
					$each_date[1][] = array($j+1, $other_info[5]); // Index 0 is num of sessions
				}
				$sess_set[] = $each_date;
			}
		}else{
			for($i=0; $i<count($content[0][2][1][1][2]); $i++){
				$date = $content[0][2][1][1][2][$i][0];
				$each_date = array($date, array());
				for($j=0; $j<$content[0][2][1][1][2][$i][1]; $j++){
					$all_cols_num ++;
					$each_date[1][] = array($j+1, 0); // Index 0 is num of sessions
				}
		/* print_r($content[0][2][1][1][2][$i]);
		echo "<br />";
		print_r($all_cols_num);
		echo "<br />"; */
				$sess_set[] = $each_date;
			}
		}
		
		// Top Heading
		$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
		$heading = array();
		$heading[] = array($org_init);
		$heading[] = array($content[1][0]);
		$heading[] = array($content[1][1]." - ".$content[1][2]);
		for($i=0; $i<count($heading); $i++){
			for($j=1; $j<$all_cols_num+1; $j++){
				$heading[$i][$j] = "";
			}
		}
		$all_rows = $heading;
		
		// Sheet Caption
		$col_caption = array("S/N", "ID", "NAME", "RATE", "DATES");
		for($i=5; $i<$all_cols_num+1; $i++){
			$col_caption[$i] = "";
		}
		$all_rows[] = $col_caption;
		
		// Sheet Header
		// Mem Section
		$col_caption_1 = array("", "", "", "");
		if($content[0][2][1][1][1] == 1){ // Record
			$col_caption_2 = array("", "", "", "");
		}
		$col_caption_3 = array("", "", "", "");
		$sel_cells = array();
		// Date Section
		for($i=0; $i<count($sess_set); $i++){
			if(count($sess_set[$i][1]) > 1){
				$sel_cells[] = array(count($col_caption_1), count($sess_set[$i][1]));
			}
			
			$col_caption_1[count($col_caption_1)] = $sess_set[$i][0]; // Date: This occupies the 0th index
			for($j=1; $j<count($sess_set[$i][1]); $j++){ // So, continue from 1
				$col_caption_1[count($col_caption_1)] = "";
			}
			
			if($content[0][2][1][1][1] == 1){ // Record
				for($j=0; $j<count($sess_set[$i][1]); $j++){
					$tracked = ($sess_set[$i][1][$j][1] == 1) ? "&#x2713;" : "&#x2715;"; // Tracked/Untracked
					$col_caption_2[count($col_caption_2)] = html_entity_decode($tracked, ENT_QUOTES, 'UTF-8');
				}
			}
			for($j=0; $j<count($sess_set[$i][1]); $j++){
				$col_caption_3[count($col_caption_3)] = $sess_set[$i][1][$j][0];
			}
		}
		$all_rows[] = $col_caption_1;
		if($content[0][2][1][1][1] == 1){ // Record
			$all_rows[] = $col_caption_2;
		}
		$all_rows[] = $col_caption_3;
		
		// Sheet Body
		for($i=0; $i<count($all_mem_data); $i++){
			// Mem Section
			//$mem_name = $all_mem_data[$i]["name_1"];
			$mem_name = $all_mem_data[$i]["fn"]." ";
			$mem_name .= $all_mem_data[$i]["on"];
			$mem_name .= " ".$all_mem_data[$i]["ln"];
			$mem_rate = 0;
			if(count($content[0][1][0][0]) > 0 || count($content[0][1][0][1]) > 0){
				if($misceObjs->val_exist_2(0, $all_mem_data[$i]["id"], $content[0][1][0][1][1][0])[0]){
					$mem_rate = 1; // Regular
				}
				if($misceObjs->val_exist_2(0, $all_mem_data[$i]["id"], $content[0][1][0][1][2][0])[0] && $misceObjs->val_exist_2(0, $all_mem_data[$i]["id"], $content[0][1][0][0][1][0])[0]){
					$mem_rate = 2; // Not regular
				}
				if($content[0][1][2] > 2){ // Only when Tracker is turned On
					if($misceObjs->val_exist_2(0, $all_mem_data[$i]["id"], $content[0][1][0][1][2][0])[0] && $misceObjs->val_exist_2(0, $all_mem_data[$i]["id"], $content[0][1][0][0][2][0])[0]){
						$mem_rate = 3; // Nearing max misses
					}
					if($misceObjs->val_exist_2(0, $all_mem_data[$i]["id"], $content[0][1][1][0])[0]){
						$mem_rate = 4; // Max misses exceeded
					}
				}
			}
			$each_row = array($i+1, $all_mem_data[$i]["id"], $mem_name, $mem_rate);
			
			// Date Section
			if($content[0][2][1][1][1] == 1){ // Record
				for($j=0; $j<count($all_days); $j++){
					$each_date = $all_days[$j][0][0];
					for($k=0; $k<count($all_days[$j][1]); $k++){
						$other_info = $all_days[$j][1][$k][0];
						$presentees = $all_days[$j][1][$k][1];
						$absentees = $all_days[$j][1][$k][2];
						$presentees_ids = $presentees[0];
						$presentees_time = $presentees[1];
						
						// $tracked = ($other_info[5] == 1) ? "Yes" : "No";
						
						$tally = ($misceObjs->val_exist_2(0, $all_mem_data[$i]["id"], $presentees_ids)[0]) ? "&#x2713;" : "&#x2715;";
						$each_row[count($each_row)] = html_entity_decode($tally, ENT_QUOTES, 'UTF-8');
					}
				}
			}else{ // Blanc
				for($j=0; $j<count($each_date[1]); $j++){
					$each_row[count($each_row)] = "";
				}
			}
			$all_rows[] = $each_row;
		}
		
		$all_columns = generate_columns(count($all_rows[0]));
		if(count($sess_set) > 0){
			for($i=0; $i<count($all_rows); $i++){
				$row = $i+1;
				for($j=0; $j<count($all_rows[$i]); $j++){
					$column = $all_columns[$j];
					$cell = $column.$row;
					$value = "{$all_rows[$i][$j]}"; // This could hold int values. Stringify them for $objPHPExcel
					
					$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(10);
					if($j == 2){
						$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(30);
					}
					$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
					
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
					
					if($j != 2){
						$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					}
				}
			}
			
			$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
			for($i=0; $i<count($all_rows); $i++){
				$cell_1 = 'A'.($i+1);
				$cell_2 = $all_columns[$all_cols_num].($i+1);
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_2)->applyFromArray($styleArray);
			}
			
			$styleArray['font'] = array('bold'=>true);
			for($i=0; $i<4; $i++){
				$cell_1 = 'A'.($i+1);
				$cell_2 = $all_columns[$all_cols_num].($i+1);
				if($i < 3){
					$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
				}
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_2)->applyFromArray($styleArray);
			}
			
			// Span selected Cells
			for($i=4; $i<count($all_rows[4]); $i++){ // On Row
				for($j=0; $j<count($sel_cells); $j++){
					if($i == $sel_cells[$j][0]){ // On Cell
						$cell_1 = $all_columns[$i]."5";
						$cell_2 = $all_columns[$i+($sel_cells[$j][1]-1)]."5";
						$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
					}
				}
			}
			
					//print_r($all_days);
					//echo "<br />";
			$cell_1 = 'E4';
			$cell_2 = $all_columns[$all_cols_num]."4";
			$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
			
			$action = ($content[0][2][1][1][1] == 1) ? "Record" : "Blanc";
			$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
			$ohjWriter->save($dir."Attendance_{$action}_Sheet_".date("Y-m-d").".xlsx");
		}
		
		//$json = json_encode(array("data"=>$content));
		//echo $json;
	}
	
	
	
	
	
	
	
	
		
	function generate_columns($len, $column_1=array(), $column_2=array(), $n=array(0, 0)){
		if($n[0] == 0 && $n[1] == 0){
			$column_1 = range("A", "Z");
			$column_2 = range("A", "Z");
			
			$len += 1;
			$len -= count($column_2)-1;
		}
		if($len > 1){
			$column_1[] = $column_2[$n[0]].$column_2[$n[1]];
			
			$n[1] += 1;
			if($n[1] == 26){
				$n[1] = 0;
				$n[0] += 1;
				$len -= count($column_2)-1;
			}
			return generate_columns($len, $column_1, $column_2, $n);
		}else{
			return $column_1;
		}
	}
?>