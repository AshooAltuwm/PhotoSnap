<?php
$config_data=[
'db_host'=>'localhost',
'db_username'=>'root',
'db_password'=>'root',
'db_name'=>'clickbookdbs'];
$con = new mysqli($config_data['db_host'],$config_data['db_username'], $config_data['db_password'],$config_data['db_name']);
if($con->connect_error)
{
die($con->connect_error);
}
?>
