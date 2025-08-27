<?php

	function conexion(){

	$host = "host=dpg-d2nmbkp5pdvs73ffg9q0-a.oregon-postgres.render.com";
	$port = "port=5432";
	$dbname = "dbname=exampledbnube2";
	$user = "user=exampledbnube2_user";
	$password = "password=nmfbYNPbkxWIbFgAKMD6RyRtTj6u0yDQ";

	$db = pg_connect("$host $port $dbname $user $password");

	return $db;
}
?>