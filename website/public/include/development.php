<?php
if($_SERVER['HTTP_HOST']=='192.168.1.4'){
	return (object)array(
			'database'=>(object)array(
				'hostname'=>'localhost',
				'database'=>'db_goldsouk',
				'username'=>'phpdbusr',
				'password'=>'$76hYts8'
				));
	
}else if($_SERVER['HTTP_HOST']=='staging.csipl.net'){
	return (object)array(
			'database'=>(object)array(
				'hostname'=>'localhost',
				'database'=>'',
				'username'=>'',
				'password'=>' '
				));
}



