<?php 
$database=new mysqli("localhost","root","","porfolio_db");
if($database->connect_error){
	echo "database not connected";
}	
 ?>

