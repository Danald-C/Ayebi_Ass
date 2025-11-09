<?php phpinfo(); ?>
<?php echo "<br /><br />";?>
<?php echo "<h3>Apache Username:</h3> ".exec('whoami'); ?>
<?php echo "<br /><br />";?>
<?php //print posix_getpwuid(posix_geteuid())['name']; ?>
<?php echo "<br /><br />";?>
<?php print shell_exec( 'whoami' ); ?>
<?php echo "<br /><br />";?>
<?php echo get_current_user(); ?>