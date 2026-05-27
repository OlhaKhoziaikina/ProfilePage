<?php
    function getConnection(){
		$server = "localhost";
		$dbname = "person";
		$user = "root";
		$pwd = "";
		$constr = "mysql:host=$server; dbname=$dbname";
		$con = new PDO($constr, $user, $pwd);
		return $con;
	}


?>