<?php


session_start();

// sets UTF-8 on browser via headers. It's not always enough
header ('Content-type: text/html; charset=utf-8'); 
// checks if multibyte encoding is supported and enables UTF-8 in multybyte. Absolutely needed for Japanese characters.
if(function_exists("mb_internal_encoding")) mb_internal_encoding("UTF-8"); 
setlocale(LC_ALL, 'en_US.UTF8');

// sets magic quotes off (all inputs must be sanitized manually from now on).
ini_set('magic_quotes_runtime', 0);

// let's get a variable to know the absolute patch of the reader
$fr_base_path = dirname(__FILE__);

	// settings.php in the root folder contains very basical setup for the reader
	include('settings.php');
	
	// functions/init.php checks the URL query to select which page to show.
	// it also starts up some variables
	include('functions/init.php');

?>