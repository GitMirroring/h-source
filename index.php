<?php

// h-source - DB and website to collect and search for libre-friendly computer hardware
//
// Copyright (C) 2010  Antonio Gallo (h-source-copyright.txt)
// Copyright (C) 2024  bill-auger    <bill-auger@programmer.net>
//
// This file is part of h-source
//
// h-source is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// h-source is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with h-source.  If not, see <http://www.gnu.org/licenses/>.


## state checks ##

define('EG' , 'allowed') ;


## directories ##

define('DS'               , DIRECTORY_SEPARATOR) ; // OS-dependent, per EasyGiant
define('ROOT'             , dirname(__FILE__)  ) ; // this directory
define('APPLICATION_PATH' , 'Application'      ) ; // EasyGiant-compatible MVC files


## load config and bootstrap ##

require_once (ROOT . DS . 'Config'  . DS . 'Config.php'   ) ;
require_once (ROOT . DS . 'Config'  . DS . 'Route.php'    ) ;
require_once (ROOT . DS . 'Library' . DS . 'Bootstrap.php') ;


## initialization checks ##

if (! defined        ('DB'        )) echo("ERROR: Failed to load Config.php.<br />"     ) ;
if (! class_exists   ('Route'     )) echo("ERROR: Failed to load Route.php.<br />"      ) ;
if (! function_exists('autoloader')) echo("ERROR: Failed to load Bootstrap.php.<br />"  ) ;
if (! class_exists   ('Db_Mysqli' )) echo("ERROR: Failed to load Mysqli.php.<br />"     ) ;
if (mysqli_connect_error()         ) echo("ERROR: Failed to connect to DB.<br />"       ) ;
if (! defined        ('EG_READY'  )) echo("ERROR: Failed to initialize EasyGiant.<br />") ;

// echo 'It works!';
