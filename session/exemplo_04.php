<?php 

session_id('u1s27ahfdu27tvjlaagnsb6ckr');

require_once("config.php");

session_regenerate_id();

echo session_id();

var_dump($_SESSION);
 ?>