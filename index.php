<?php

// All EasyGiant code is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.
// See COPYRIGHT.txt and LICENSE.txt.

define('EG','allowed');

define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(__FILE__));
//name of the folder that contains the application files
define('APPLICATION_PATH','Application'); 

// call the config file and the bootstrap file
require_once (ROOT . DS . 'Config' . DS . 'Config.php');
require_once (ROOT . DS . 'Config' . DS . 'Route.php');
require_once (ROOT . DS . 'Library' . DS . 'Bootstrap.php');

if (! defined        ('DB'        )) echo("ERROR: Failed to load Config.php.<br />"     ) ;
if (! class_exists   ('Route'     )) echo("ERROR: Failed to load Route.php.<br />"      ) ;
if (! function_exists('autoloader')) echo("ERROR: Failed to load Bootstrap.php.<br />"  ) ;
if (! class_exists   ('Db_Mysqli' )) echo("ERROR: Failed to load Mysqli.php.<br />"     ) ;
if (mysqli_connect_error()         ) echo("ERROR: Failed to connect to DB.<br />"       ) ;
if (! defined        ('EG_READY'  )) echo("ERROR: Failed to initialize EasyGiant.<br />") ;

// echo 'It works!';
