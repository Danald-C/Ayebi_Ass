<?php

class dumpFactory {
	
	var $compress;
	var $filename = null;
	var $file = null;
	var $add_data;
	
	// public function dumpFactory($filepath='dump.sql', $compress, $add_data){
	function __construct($filepath='dump.sql', $compress, $add_data){
		$this->compress = $compress;
		$this->add_data = $add_data;
		
		// If file path does not exist abort
		if ( !$this->setOutputFile($filepath) )
			return false;
	}

	function setOutputFile($filepath){
		$this->filename = $filepath;
		$this->file = $this->openFile($this->filename);
		return $this->file;
	}

	function getOutputFile(){
		return $this->filename;
	}
	
	function process_allTables($tables, $index){
		global $database;
		
		$tables = (is_array($tables)) ? $tables : $database->all_tables();
		if($index < count($tables)){
			$this->table_fields($tables[$index]);
			$this->process_allTables($tables, $index+1);
		}
	}
	
	function table_fields($tbl){
		global $database;
		
		$fld_props = array();
		$fields = array();
		
		$sql = "SHOW FIELDS FROM ".$tbl;
		$records = $database->all_Queries($sql);
		
		//$result = $database->get_selectedResults($records);
		//$result = $database->get_associativeResults($records);
		
		// Number of fields returned.
		$num_rows = $database->get_numOFrows($records);
		
		// Number of properties in each field.
		$num_fields = @mysqli_num_fields($records);
		//echo $num_fields;
		
		if ( @$num_rows == 0 )
			return false;
			
		while($result = $database->get_associativeResults($records)){
		//for($h=0; $h<$num_rows; $h++){
			//$result = $database->get_associativeResults($records);
			for($i=0; $i<$num_fields; $i++){
				// A single field name has various properties.
				// Field, Type, Null, Key, Default, Extra
				//$name = mysql_field_name($records, $i);
				/*$name = mysqli_fetch_field_direct($records, $i);
				$name = is_object($name) ? $name->name : null; */
				//echo $name.": ".$result[$name]."<br />";
				//echo $name.": ".$result["Field"]."<br />";
			}
			$fld_props[] = $result;
			$fields[] = $result["Field"];
			//get_fieldVal($tbl, $result["Field"]);
			//echo "<br /><br />";
		}
		$this->get_fieldStructure($tbl, $fld_props);
		($this->add_data) ? $this->get_fieldVal($tbl, $fields) : false;
	}
	
	function get_fieldStructure($tbl, $arr){
		global $database;
		
		// Dump Structure
		$structure = 'DROP TABLE IF EXISTS `'.$tbl.'`;'."\n";
		$structure .= "CREATE TABLE `".$tbl."` (\n";
		
		foreach($arr as $k => $v){
			$structure .= '`'.$v['Field'].'` '.$v['Type'];
			if ( !empty($v['Default']) )
				$structure .= ' DEFAULT \''.$v['Default'].'\'';
			if ( @strcmp($v['Null'],'YES') != 0 )
				$structure .= ' NOT NULL';
			if ( !empty($v['Extra']) )
				$structure .= ' '.$v['Extra'];
			$structure .= ",\n";
		}
		
		// Take off comma & new-lines at the end
		$structure = @preg_replace("/,\n$/", null, $structure);
		
		//$i=-2;
		//$structure = substr($structure, null, $i);
		$structure .= $this->getSqlKeysTable($tbl);
		$structure .= "\n)";
		
		$sql = "SHOW TABLE STATUS LIKE '".$tbl."'";
		$records = @$database->all_Queries($sql);
		if ( $record = @$database->get_associativeResults($records) ) {
			if ( !empty($record['Engine']) )
				$structure .= ' ENGINE='.$record['Engine'];
			if ( !empty($record['Auto_increment']) )
				$structure .= ' AUTO_INCREMENT='.$record['Auto_increment'];
		}
		
		$this->compose_structure($tbl, $structure);
	}
	
	function compose_structure($tbl, $data){
		$structure = "-- \n";
		$structure .= "-- Table structure for table `".$tbl."` \n";
		$structure .= "-- \n\n";
		
		$structure .= $data;
	
		$structure .= ";\n\n-- --------------------------------------------------------\n\n";
		
		$this->saveTo_file($structure);
	}
			
	function get_fieldVal($tbl, $fields){
		global $database;
		
		$get_fields = array();
		$get_values = array();
		
		$sql = " select ";
		foreach($fields as $key => $fld){
			$sql .= $fld;
			$sql .= ($key < (count($fields)-1)) ? ", " : "";
			$get_fields[] = $fld;
		}
		$sql .= " from ".$tbl;
		
		$records = $database->all_Queries($sql);
		
		// Number fields returned.
		$num_rows = $database->get_numOFrows($records);
		
		// Number of properties in each field.
		$num_fields = @mysqli_num_fields($records);
		
		$cnt = 0;
		while($result = $database->get_associativeResults($records)){
			//$cnt++;
			foreach($result as $key => $value){
				$this_val;
				if(preg_match("/^\d+$/", $value)){
					$this_val = $value;
				}else{
					$this_val = "'".$database->escape_value($value)."'";
				}
				$get_values[$cnt][] = ($value == "") ? "''" : $this_val;
			}
			$cnt++;
		}
		//echo $this->compose_data($tbl, $get_fields, $get_values);
		$this->saveTo_file($this->compose_data($tbl, $get_fields, $get_values));
	}
			
	function compose_data($tbl, $fields, $values){
		global $database;
		
		// Header
		$data_statement = "";
		if(count($values) > 0){
			$data_statement .= "-- \n";
			$data_statement .= "-- Dumping data for table `".$tbl."` \n";
			$data_statement .= "-- \n\n";
			$data_statement .= "INSERT INTO `".$tbl."` (`";
			$data_statement .= join("`, `", array_values($fields));
			$data_statement .= "`) VALUES ";
			
			foreach($values as $k_1 => $v_1){
				$each_statement = "(";
				$each_statement .= join(", ", array_values($v_1));
				$each_statement .= ")";
				
				$data_statement .= join(", ", array_values(array($each_statement)));
				$data_statement .= ($k_1 == count($values)-1) ? ";" : ", ";
			}
			$data_statement .= "\n\n-- --------------------------------------------------------\n\n";
		}
		
		return $data_statement;
	}
	
	function getSqlKeysTable($table){
		global $database;
		
		$primary = "";
		$unique = array();
		$index = array();
		$fulltext = array();
		$results = $database->all_Queries("SHOW KEYS FROM `{$table}`");
		if ( @$database->get_numOFrows($results) == 0 )
			return false;
		while($row = $database->get_objectResults($results)) {
			if (($row->Key_name == 'PRIMARY') AND ($row->Index_type == 'BTREE')) {
				if ( $primary == "" )
					$primary = "  PRIMARY KEY  (`{$row->Column_name}`";
				else
					$primary .= ", `{$row->Column_name}`";
			}
			if (($row->Key_name != 'PRIMARY') AND ($row->Non_unique == '0') AND ($row->Index_type == 'BTREE')) {
				if ( (!is_array($unique)) OR ($unique[$row->Key_name]=="") )
					$unique[$row->Key_name] = "  UNIQUE KEY `{$row->Key_name}` (`{$row->Column_name}`";
				else
					$unique[$row->Key_name] .= ", `{$row->Column_name}`";
			}
			if (($row->Key_name != 'PRIMARY') AND ($row->Non_unique == '1') AND ($row->Index_type == 'BTREE')) {
				if ( (!is_array($index)) OR ($index[$row->Key_name]=="") )
					$index[$row->Key_name] = "  KEY `{$row->Key_name}` (`{$row->Column_name}`";
				else
					$index[$row->Key_name] .= ", `{$row->Column_name}`";
			}
			if (($row->Key_name != 'PRIMARY') AND ($row->Non_unique == '1') AND ($row->Index_type == 'FULLTEXT')) {
				if ( (!is_array($fulltext)) OR ($fulltext[$row->Key_name]=="") )
					$fulltext[$row->Key_name] = "  FULLTEXT `{$row->Key_name}` (`{$row->Column_name}`";
				else
					$fulltext[$row->Key_name] .= ", `{$row->Column_name}`";
			}
		}
		$sqlKeyStatement = '';
		// generate primary, unique, key and fulltext
		if ( $primary != "" ) {
			$sqlKeyStatement .= ",\n";
			$primary .= ")";
			$sqlKeyStatement .= $primary;
		}
		if (is_array($unique)) {
			foreach ($unique as $keyName => $keyDef) {
				$sqlKeyStatement .= ",\n";
				$keyDef .= ")";
				$sqlKeyStatement .= $keyDef;
	
			}
		}
		if (is_array($index)) {
			foreach ($index as $keyName => $keyDef) {
				$sqlKeyStatement .= ",\n";
				$keyDef .= ")";
				$sqlKeyStatement .= $keyDef;
			}
		}
		if (is_array($fulltext)) {
			foreach ($fulltext as $keyName => $keyDef) {
				$sqlKeyStatement .= ",\n";
				$keyDef .= ")";
				$sqlKeyStatement .= $keyDef;
			}
		}
		
		return $sqlKeyStatement;
	}
	
	function dumpAll() {
		if($this->add_data)
			$this->saveTo_file("SET FOREIGN_KEY_CHECKS = 0;\n\n");
		
		$this->process_allTables($tables="", $index=0);
		
		if($this->add_data)
			$this->saveTo_file("SET FOREIGN_KEY_CHECKS = 1;\n\n");
		return true;
	}
			
	function saveTo_file($data){
		if(!$this->openFile($this->getOutputFile()))
			return false;
		
		$this->save_type($this->file, $data);
		$this->close_type($this->file);
	}
			
	function openFile($dir){
		$file_ready = ($this->open_type($dir)) ? $this->open_type($dir) : false;
		if(!$file_ready)
			return false;
		
		$this->file = $file_ready;
		return $file_ready;
	}
			
	function open_type($dir){
		$file_mode;
		if($this->compress){
			$file_mode = @gzopen($dir, "a9");
		}else{
			$file_mode = @fopen($dir, "a");
			// $file_mode = file_get_contents($dir);
		}
		
		return $file_mode;
	}
			
	function save_type($dir, $data){
		if($this->compress){
			@gzwrite($dir, $data);
		}else{
			@fwrite($dir, $data);
		}
	}
	
	function close_type($dir){
		if($this->compress){
			@gzclose($dir);
		}else{
			@fclose($dir);
		}
	}
}
?>