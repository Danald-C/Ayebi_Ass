<?php
	$arr = array();
	$arr[] = @$_POST['search_val'];
	$SV = @$_POST['tbl_name'];
	if(isset($_GET['request'])){
		header("location: async_request_9.php?tbl_name=".$_POST['tbl_name']."&arrList={$arr}");
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
	<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>?request">
        
        
         <select name="tbl_name"> 
         <option value="members">All</option> 
         <option value="ministries">Ministries</option> 
         <option value="groups">Groups</option> 
         </select> 
		<!--<label><input type="radio" name="tbl_name" value="min_children" checked>Children</label>
		<label><input type="radio" name="tbl_name" value="min_youth">Youth</label>
		<label><input type="radio" name="tbl_name" value="min_women">Women</label>
		<label><input type="radio" name="tbl_name" value="min_men">Men</label>
		<label><input type="radio" name="tbl_name" value="min_evangelism">Evang.</label>-->
        
        <input type="text" name="search_val" />
        <input type="submit" value="Go Now" />
    </form>
</body>
</html>
