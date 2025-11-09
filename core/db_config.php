<?php
	$get_data = get_db_data();
	defined("SERVER") ? null : define("SERVER", $get_data[0]);
	defined("USER") ? null : define("USER", $get_data[1]);
	defined("PASS") ? null : define("PASS", $get_data[2]);
	defined("DATABASE") ? null : define("DATABASE", $get_data[3]);
?>