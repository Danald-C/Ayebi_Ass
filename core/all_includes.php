<?php
	defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);
	
	// Find the full path into this directory 'core'
	defined('LIBRARY_PATH') ? null : define('LIBRARY_PATH', dirname(__FILE__));
	
	require_once(LIBRARY_PATH.DS."functions.php");
	
	$this_path = get_root_path();
			
	//defined('ROOT_FOLDER') ? null : define('ROOT_FOLDER', $this_path[0]);
	defined('ROOT_PATH') ? null : define('ROOT_PATH', $this_path[0]);
	defined('ROOT_NAME') ? null : define('ROOT_NAME', $this_path[1]);
	
	$dirPlugins = substr($this_path[0], 0, 2);
	//defined('PLUGINS_FOLDER') ? null : define('PLUGINS_FOLDER', $dirPlugins.DS.'PLUGINS');
	defined('PLUGINS_FOLDER') ? null : define('PLUGINS_FOLDER', $dirPlugins.DS.'PLUGINS_'.strtoupper(ROOT_NAME));
	
	require_once(LIBRARY_PATH.DS."db_config.php");
	require_once(LIBRARY_PATH.DS."db_connection.php");
	require_once(LIBRARY_PATH.DS."extended_img_objs.php");
	require_once(LIBRARY_PATH.DS."extended_data_objs.php");
	//require_once(LIBRARY_PATH.DS."system_objects.php");
	require_once(LIBRARY_PATH.DS."all_sessions.php");
	//require_once(LIBRARY_PATH.DS."mysqldump_objects_1.php");
	require_once(LIBRARY_PATH.DS."mysqldump_objects_2.php");
	require_once(LIBRARY_PATH.DS."phpexcel_export".DS."Classes".DS."PHPExcel.php");
	require_once(LIBRARY_PATH.DS."member_objects.php");
	require_once(LIBRARY_PATH.DS."ranks_objects.php");
	require_once(LIBRARY_PATH.DS."rank_hldrs_objects.php");
	require_once(LIBRARY_PATH.DS."group_labels_objects.php");
	require_once(LIBRARY_PATH.DS."group_names_objects.php");
	require_once(LIBRARY_PATH.DS."user_objects.php");
	require_once(LIBRARY_PATH.DS."img_objects.php");
	require_once(LIBRARY_PATH.DS."relationship_objects.php");
	require_once(LIBRARY_PATH.DS."register_objects.php");
	require_once(LIBRARY_PATH.DS."notes_objects.php");
	require_once(LIBRARY_PATH.DS."tracking_objects.php");
	require_once(LIBRARY_PATH.DS."classes.php");
	
	set_up();
	$r = system_root($this_path[1]);
	
	ob_start();
	ini_set('max_execution_time', 0);
	//date_default_timezone_set('Africa/Accra');
	//date_default_timezone_set('Europe/Dublin');
	
	// PREVENT BROWSER CACHING
	// Already set by header.php
	//header("Cache-Control: no-cache, must-revalidate");
	//header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
	//header("Content-Type: application/xml; charset=utf-8");
	
	// CLEARING BROWSER CACHE
	//header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
	//header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
	//header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
	//header("Cache-Control: post-check=0, pre-check=0", false);
	//header("Pragma: no-cache");
	
	date_default_timezone_set('UTC');
?>