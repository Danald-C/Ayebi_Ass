<?php
	
	class MySQLDatabase{
		
		private $connection;
		public $last_query;
		
		// Escape special characters
		private $magic_quotes_active;
		private $mysql_real_escape_string_exist;
		
		// Run the following first automatically
		function __construct(){
			// Run the connection
			$this->open_connection();
			
			// Turn on Magic Quotes
			// $this->magic_quotes_active = get_magic_quotes_gpc();
			$this->magic_quotes_active = (function_exists('get_magic_quotes_gpc') && get_magic_quotes_gpc()) ? get_magic_quotes_gpc() : false;
			
			// Only if this function exists in this version of PHP
			$this->mysql_real_escape_string_exist = function_exists( "mysql_real_escape_string" );
		}
		
		public function open_connection(){
			// If this is used, the else statement can be ignored.
			//$this->connection = mysqli_connect(SERVER, USER, PASS, DATABASE);
			$this->connection = new mysqli(SERVER, USER, PASS, DATABASE);
			//if(!$this->connection){
			if(mysqli_connect_errno()){
				die("Failed to connect to the database.".mysqli_connect_error());
			}else{
				/*$db = mysqli_select_db($this->connection, DATABASE);
				if(!$db){
					die("Database not selected.".mysqli_error());
				}*/
			}
		}
		
		public function request_conn(){
			return $this->connection;
		}
		
		public function close_connection(){
			if(isset($this->connection)){
				//mysql_close($this->connection);
				mysqli_close($this->connection);
				unset($this->connection);
			}
		}
		
		
		
		//**********************************************//
		//**********************************************//
		// Common Database Methods
		public function all_Queries($query){
			$this->last_query = $query;
			//$result = mysql_query($query, $this->connection);
			$result = mysqli_query($this->connection, $query);
			
			// Was this query successfull?
			$this->query_status($result);
			
			return $result;
		}
		
		private function query_status($result){
			if(!$result){
				$output = "<strong>Sorry, this request has failed:</strong> ".mysqli_error($this->connection)."<br /><br />";
				$output .= "<strong>You requested for:</strong> ".$this->last_query;
				die($output);
			}
		}
		
		public function escape_value( $value ){
			if( $this->mysql_real_escape_string_exist ){
				// PHP v4.3.0 or higher
				// Undo any magic quote effects so mysql_real_escape_string can do the work
				if( $this->magic_quotes_active ){
					$value = stripslashes( $value );
				}
				// Get the stripped slashes value into mysql_real_escape_string()
				$value = mysql_real_escape_string( $value );
			}else{
				// before PHP v4.3.0
				// If magic quotes aren't already on then add slashes manually
				if( !$this->magic_quotes_active ){
					$value = addslashes( $value );
				}
				// If magic quotes are active, then the slashes already exist
			}
			return $value;
		}
			
		public function all_tables(){
			$tables = array();
			//if(count($tables) == 0){
				$records = $this->all_Queries('SHOW TABLES');
				if ( $this->get_numOFrows($records) == 0 )
					return false;
				
				while ( $record = @mysqli_fetch_row($records) ) {
					//table_fields($record[0]);
					$tables[] = $record[0];
				}
			//}
			
			return $tables;
		}
		
		public function get_tableFields($table){
			/*$query = " select * from ".$table." ";
			$result = $this->all_Queries($query);
		
			$fields = array();
			while($record = $this->get_associativeResults($result)){
				while(list($fieldname) = each($record)){
					$fields[] = $fieldname;
				}
			}*/
			
			$fields = array();
			
			$sql = "SHOW FIELDS FROM ".$table;
			$records = $this->all_Queries($sql);
				
			while($result = $this->get_associativeResults($records)){
				$fields[] = $result["Field"];
			}
			return $fields;
		}
		
		public function backup_db_1($backup){
			$dir = ROOT_PATH.DS.'logs'.DS.'backups'.DS;
			
			$backupfile_1 = DATABASE . "_".date("Y-m-d") . '.sql.zip';
			$backupfile_2 = DATABASE . "_".date("Y-m-d") . '.sql';
			$backupdir_1 = $dir . $backupfile_1;
			$backupdir_2 = $dir . $backupfile_2;
			
			//Creates a new instance of MySQLDump: it exports a compressed and base-16 file
			$dumper_1 = new MySQLDump(DATABASE, $backupdir_1, true, $hex=false);
			$dumper_2 = new MySQLDump(DATABASE, $backupdir_2, true, $hex=false);
			
			//Use this for plain text and not compressed file
			//$dumper = new MySQLDump(DATABASE, $backupdir, false, false);
			
			//Dumps all the database
			//return ($dumper->doDump()) ? true : false;
			  
			//Dumps all the database structure only (no data)
			//$dumper->getDatabaseStructure();
			
			//Dumps all the database data only (no structure)
			//$dumper->getDatabaseData();
			
			//Dumps "mytable" table structure only (no data)
			//$dumper->getTableStructure('adminlogin');
			
			//Dumps "mytable" table data only (no structure)
			//$dumper->getTableData('adminlogin');
			
			if($backup){
				//$dumper_1->getTableStructure('members');
				//$dumper_1->getTableData('members');
				$dumper_1->getDatabaseStructure();
				$dumper_1->getDatabaseData();
				
				$dumper_2->getDatabaseStructure();
				$dumper_2->getDatabaseData();
				return true;
			}else{
				return false;
			}
		}
		
		# Param 1: Boolean true/false
		# Param 2: array() 0/1 zip/sql
		public function backup_db_2($backup, $file_names){
			$dir_1 = ROOT_PATH.DS.'logs'.DS.'backups'.DS;
			$dir_2 = PLUGINS_FOLDER.DS.'backups'.DS;
			
			$backupdir_1_1 = $dir_1 . $file_names[0]; // Zip for root
			$backupdir_1_2 = $dir_1 . $file_names[1]; // Sql for root
			$backupdir_2 = $dir_2 . $file_names[0]; // Zip for plugins
			
			// Creates a new instance of dumpFactory:
			// it exports a compressed and base-16 file
			// Param 2 Compress
			// Param 3 With/Without data
			$dumper_1_1 = new dumpFactory($backupdir_1_1, true, true);
			$dumper_1_2 = new dumpFactory($backupdir_1_2, false, true);
			$dumper_2 = new dumpFactory($backupdir_2, true, true);
			
			if($backup){
				$dumper_1_1->dumpAll();
				$dumper_1_2->dumpAll();
				$dumper_2->dumpAll();
				//$dumper->table_fields($tables="members");
				return true;
			}else{
				return false;
			}
		}
		
		public function get_lastID(){
			//return mysql_insert_id($this->connection);
			return mysqli_insert_id($this->connection);
		}
		
		public function get_numOFrows($result_set){
			//return mysql_num_rows($result_set);
			return mysqli_num_rows($result_set);
		}
		
		public function get_selectedResults($result_set){
			//return mysql_fetch_array($result_set);
			return mysqli_fetch_array($result_set);
		}
		
		public function get_associativeResults($result_set){
			//return mysql_fetch_assoc($result_set);
			return mysqli_fetch_assoc($result_set);
		}
		
		public function get_objectResults($result_set){
			//return mysql_fetch_object($result_set);
			return mysqli_fetch_object($result_set);
		}
		
		private function get_affectedRow(){
			//return mysql_affected_rows($this->connection);
			return mysqli_affected_rows($this->connection);
		}
		
		public function confirm_affectedRow(){
			return ($this->get_affectedRow() >= 1) ? true : false;
			//return ($this->get_affectedRow() == 0) ? true : false;
		}
	}
	$database = new MySQLDatabase();
?>