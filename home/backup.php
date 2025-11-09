<?php require_once("../core/all_includes.php"); ?>

<!DOCTYPE html>
<html>
    <head>
	    <title>Agyemankata Assembly</title>
        <link rel="icon" type="image/png" href="_systemImages/COP-logo_03.png">
    <body>
		<?php
			//$filename = "ayebi_db_.sql";
			
			$opened_file;
			
			$tables = array();
				
			$fields = array();
			$values = array();
			
			$compress;
			if(isset($_GET['backup-now'])){
				$filename = "ayebi_db_";
				if($_GET['backup-now'] == "file"){
					$filename .= ".sql";
					$compress = false;
				}else{
					$filename .= ".sql.zip";
					$compress = true;
				}
				$filedir = $misceObjs->root_path().'backups'.DS.$filename;
				
				// Single table.
				//table_fields($table="members");
				
				// All tables.
				all_tables();
				process_allTables($tables, $index=0);
				header("location: ".$_SERVER['PHP_SELF']."?done");
			}
			
			function all_tables(){
				global $database;
				global $tables;
				
				if(count($tables) == 0){
					$records = $database->all_Queries('SHOW TABLES');
					if ( $database->get_numOFrows($records) == 0 )
						return false;
					
					while ( $record = @mysql_fetch_row($records) ) {
						//table_fields($record[0]);
						$tables[] = $record[0];
					}
				}
			}
			
			function process_allTables($tables, $index){
				if($index < count($tables)){
					table_fields($tables[$index]);
					process_allTables($tables, $index+1);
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
				$num_fields = @mysql_num_fields($records);
				//echo $num_fields;
				
				if ( @$num_rows == 0 )
					return false;
					
				while($result = $database->get_associativeResults($records)){
				//for($h=0; $h<$num_rows; $h++){
					//$result = $database->get_associativeResults($records);
					for($i=0; $i<$num_fields; $i++){
						// A single field name has various properties.
						// Field, Type, Null, Key, Default, Extra
						$name = mysql_field_name($records, $i);
						//echo $name.": ".$result[$name]."<br />";
						//echo $name.": ".$result["Field"]."<br />";
					}
					$fld_props[] = $result;
					$fields[] = $result["Field"];
					//get_fieldVal($tbl, $result["Field"]);
					//echo "<br /><br />";
				}
				get_fieldStructure($tbl, $fld_props);
				get_fieldVal($tbl, $fields);
			}
			
			function compose_data($tbl, $fields, $values){
				global $database;
				
				if(count($values) > 0){
					// Header
					$data_statement = "-- \n";
					$data_statement .= "-- Dumping data for table `".$tbl."` \n";
					$data_statement .= "-- \n\n";
					$data_statement .= "INSERT INTO `".$tbl."` (`";
					$data_statement .= join("`, `", array_values($fields));
					$data_statement .= "`) VALUES ";
					
					foreach($values as $k_1 => $v_1){
						$data_statement .= "(";
						foreach($v_1 as $k_2 => $v_2){
							$data_statement .= "'".$database->escape_value($v_2)."'";
							$data_statement .= ($k_2 >= (count($v_1)-1)) ? "" : ", ";
						}
						$data_statement .= ")";
						$data_statement .= ($k_1 == count($values)) ? ";" : ", ";
					}
					$data_statement .= "\n\n-----------------------------------------------------------\n\n";
				}
				
				return $data_statement;
			}
			
			function get_fieldStructure($tbl, $arr){
				global $database;
				
				$structure = "";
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
				$structure = @ereg_replace(",\n$", null, $structure);
				$structure .= getSqlKeysTable($tbl);
				$structure .= "\n)";
				
				$sql = "SHOW TABLE STATUS LIKE '".$tbl."'";
				$records = @$database->all_Queries($sql);
				if ( $record = @$database->get_associativeResults($records) ) {
					if ( !empty($record['Engine']) )
						$structure .= ' ENGINE='.$record['Engine'];
					if ( !empty($record['Auto_increment']) )
						$structure .= ' AUTO_INCREMENT='.$record['Auto_increment'];
				}
				
				compose_structure($tbl, $structure);
			}
			
			function compose_structure($tbl, $data){
				$structure = "-- \n";
				$structure .= "-- Table structure for table `".$tbl."` \n";
				$structure .= "-- \n\n";
				// Dump Structure
				$structure .= 'DROP TABLE IF EXISTS `'.$tbl.'`;'."\n";
				$structure .= "CREATE TABLE `".$tbl."` (\n";
				
				$structure .= $data;
		
				$structure .= ";\n\n-- --------------------------------------------------------\n\n";
				
				saveTo_file($structure);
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
				$num_fields = @mysql_num_fields($records);
				
				$cnt = 0;
				while($result = $database->get_associativeResults($records)){
					$cnt++;
					foreach($result as $key => $value){
						$get_values[$cnt][] = $value;
						//echo $value;
					}
				}
				
				saveTo_file(compose_data($tbl, $get_fields, $get_values));
			}
			
			function openFile($dir){
				global $opened_file;
				
				$file_ready = (open_type($dir)) ? open_type($dir) : false;
				if(!$file_ready)
					return false;
				
				$opened_file = $file_ready;
				return true;
			}
			
			function saveTo_file($data){
				global $filedir;
				global $opened_file;
				
				if(!openFile($filedir))
					return false;
				
				save_type($opened_file, $data);
				close_type($opened_file);
			}
			
			function open_type($dir){
				global $compress;
				
				$file_mode;
				if($compress){
					$file_mode = @gzopen($dir, "a9");
				}else{
					$file_mode = @fopen($dir, "a");
				}
				
				return $file_mode;
			}
			
			function save_type($dir, $data){
				global $compress;
				
				if($compress){
					@gzwrite($dir, $data);
				}else{
					@fwrite($dir, $data);
				}
			}
			
			function close_type($dir){
				global $compress;
				
				if($compress){
					@gzclose($dir);
				}else{
					@fclose($dir);
				}
			}
			
			////////////////////////////////////////
			//$res = mysql_query('DESCRIBE members');
			$res = mysql_query('EXPLAIN members');
			while($row = mysql_fetch_array($res)) {
				//echo "{$row['Field']} - {$row['Type']}\n";
			}
			//echo "<h2>".count($fields)."</h2>";
			/*foreach($values as $val){
				foreach($val as $v){
					echo "'".$v."' ";
				}
			}*/
			
			/////////////////////////////////////////////////////////
			$structure = "-- \n";
			$structure .= "-- Table structure for table `members` \n";
			$structure .= "-- \n\n";
			// Dump Structure
			$structure .= 'DROP TABLE IF EXISTS `members`;'."\n";
			$structure .= "CREATE TABLE `members` (\n";
			$records = @mysql_query('SHOW FIELDS FROM `members`');
			if ( @mysql_num_rows($records) == 0 )
				return false;
			while ( $record = mysql_fetch_assoc($records) ) {
				$structure .= '`'.$record['Field'].'` '.$record['Type'];
				if ( !empty($record['Default']) )
					$structure .= ' DEFAULT \''.$record['Default'].'\'';
				if ( @strcmp($record['Null'],'YES') != 0 )
					$structure .= ' NOT NULL';
				if ( !empty($record['Extra']) )
					$structure .= ' '.$record['Extra'];
				$structure .= ",\n";
			}
			//echo $structure;
			// Remove New-Line & Comma at the end
			$structure = @ereg_replace(",\n$", null, $structure);
			$structure .= getSqlKeysTable($table="members");
			$structure .= "\n)";
	
			$records = @mysql_query("SHOW TABLE STATUS LIKE 'members'");
			if ( $record = @mysql_fetch_assoc($records) ) {
				if ( !empty($record['Engine']) )
					$structure .= ' ENGINE='.$record['Engine'];
				if ( !empty($record['Auto_increment']) )
					$structure .= ' AUTO_INCREMENT='.$record['Auto_increment'];
			}
	
			$structure .= ";\n\n-- --------------------------------------------------------\n\n";
			function getSqlKeysTable($table){
				$primary = "";
				$unique = array();
				$index = array();
				$fulltext = array();
				//unset($unique);
				//unset($index);
				//unset($fulltext);
				$results = mysql_query("SHOW KEYS FROM `{$table}`");
				if ( @mysql_num_rows($results) == 0 )
					return false;
				while($row = mysql_fetch_object($results)) {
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
			//echo $structure;
			
			///////////////////////////////////////////////////
			$data = "-- \n";
			$data .= "-- Dumping data for table `members` \n";
			$data .= "-- \n\n";
	
			$records = mysql_query('SHOW FIELDS FROM `members`');
			$num_fields = @mysql_num_rows($records);
			$selectStatement = "SELECT ";
			$insertStatement = "INSERT INTO `members` (";
			for ($x = 0; $x < $num_fields; $x++) {
				$record = @mysql_fetch_assoc($records);
					$selectStatement .= '`'.$record['Field'].'`';
				$insertStatement .= '`'.$record['Field'].'`';
				$insertStatement .= ", ";
				$selectStatement .= ", ";
			}
			// substr($insertStatement,0,-2) // Start at the 0th index/beginning
			// and go to the end & take 2 chars off.
			$insertStatement = @substr($insertStatement,0,-2).') VALUES';
			$selectStatement = @substr($selectStatement,0,-2).' FROM `members`';
			//echo $insertStatement;
			//echo $selectStatement;
			$records = @mysql_query($selectStatement);
			$num_rows = @mysql_num_rows($records);
			$num_fields = @mysql_num_fields($records);
			if ( $num_rows > 0 ) {
				$data .= $insertStatement;
				for ($i = 0; $i < $num_rows; $i++) {
					$record = @mysql_fetch_assoc($records);
					$data .= ' (';
					for ($j = 0; $j < $num_fields; $j++) {
						$field_name = @mysql_field_name($records, $j);
							$data .= "'".@str_replace('\"','"',@mysql_escape_string($record[$field_name]))."'";
						$data .= ',';
					}
					$data = @substr($data,0,-1).")";
					$data .= ( $i < ($num_rows-1) ) ? ',' : ';';
					$data .= "\n";
					//if data in greather than 1MB save
					if (strlen($data) > 1048576) {
						$data = '';
					}
				}
			}
			$data .= "\n-- --------------------------------------------------------\n\n";
			//echo $data;
		?>
        
        <br />
        <br />
        <a href="<?php echo $_SERVER['PHP_SELF'] ?>?backup-now=file">Start Backup To-File Now</a><br /><br />
        <a href="<?php echo $_SERVER['PHP_SELF'] ?>?backup-now=zip">Start Backup To-Zip Now</a>
	</body>
</html>