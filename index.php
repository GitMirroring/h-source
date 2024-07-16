<?php

// EasyGiant - PHP framework for creating and managing dynamic content
//
// Copyright (C) 2010 Antonio Gallo <tonicucoz@yahoo.com>
// Copyright (C) 2024 bill-auger    <bill-auger@programmer.net>
//
// This file is part of EasyGiant
//
// EasyGiant is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// EasyGiant is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with EasyGiant.  If not, see <http://www.gnu.org/licenses/>.


## load config and bootstrap ##

require_once(dirname(__FILE__) . DIRECTORY_SEPARATOR .
             'Config'          . DIRECTORY_SEPARATOR .
             'Env.php'                               ) ;

require_once(CONFIG_PATH  . 'Config.php'   ) ;
require_once(CONFIG_PATH  . 'Route.php'    ) ;
require_once(LIBRARY_PATH . 'Bootstrap.php') ;


## initialization checks ##

if (! defined        ('DB'        )) echo("ERROR: Failed to load Config.php.<br />"     ) ;
if (! class_exists   ('Route'     )) echo("ERROR: Failed to load Route.php.<br />"      ) ;
if (! function_exists('autoloader')) echo("ERROR: Failed to load Bootstrap.php.<br />"  ) ;
if (! class_exists   ('Db_Mysqli' )) echo("ERROR: Failed to load Mysqli.php.<br />"     ) ;
if (  mysqli_connect_error()       ) echo("ERROR: Failed to connect to DB.<br />"       ) ;
if (! defined        ('EG_READY'  )) echo("ERROR: Failed to initialize EasyGiant.<br />") ;

// echo 'It works!';
