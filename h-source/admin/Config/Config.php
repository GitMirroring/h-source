<?php 

// All EasyGiant code is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.
// See COPYRIGHT.txt and LICENSE.txt.

if (!defined('EG')) die('Direct access not allowed!');


define('DB', 'hnode');
define('USER', 'root');
define('PWD', '');
define('HOST', 'localhost');

/*default controller name*/
define('DEFAULT_CONTROLLER','adminusers');

/*default action*/
define('DEFAULT_ACTION','login');

/*website parameters*/
define('DOMAIN_NAME','localhost/admin');

/*type of database.*/
//it can be: Mysql, Mysqli or None (first letter in uppercase)
define('DATABASE_TYPE','Mysqli');

/*error controller*/
/*if you set ERROR_CONTROLLER to false, than EasyGiant will set ERROR_CONTROLLER equal to DEFAULT_CONTROLLER*/
define('ERROR_CONTROLLER','panel');

/*error action*/
/*if you set ERROR_ACTION to false, than EasyGiant will set ERROR_ACTION equal to DEFAULT_ACTION*/
define('ERROR_ACTION','main');

/*charset*/
// set the charset used by all the functions that manage multi byte strings (mb_string functions, htmlentitites, etc)
define('DEFAULT_CHARSET','UTF-8');

/*rewrite settings*/
//set MOD_REWRITE_MODULE to true if you have installed the mod_rewrite module of the server, otherwise MOD_REWRITE_MODULE to false
define('MOD_REWRITE_MODULE',true);
