<?php

// EasyGiant - PHP framework for creating and managing dynamic content
//
// Copyright (C) 2009-2011 Antonio Gallo <tonicucoz@yahoo.com>
// Copyright (C) 2024      bill-auger    <bill-auger@programmer.net>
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


## state checks ##

if (!defined('EG')) die('Direct access not allowed!'                      ) ;
if (!defined('DB')) die('Config.php must be sourced before Bootstrap.php!') ;


## dependency/environment checks ##

if (in_array(DATABASE_TYPE , array('Mysql' , 'Mysqli')) && ! class_exists('mysqli'))
  echo("ERROR: Failed to load 'mysql' PHP module. Is 'php-mysql' installed?<br />") ;
if (! file_exists(ROOT . DS . 'Application' . DS . 'Include' . DS . 'website.php'))
  echo("ERROR: website configuration file: website.php not found.<br />") ;


## initialize ##

require_once (ROOT . DS . 'Config'  . DS . 'Reporting.php'                 ) ;
require_once (ROOT . DS . 'Config'  . DS . 'Restricted.php'                ) ;
require_once (ROOT . DS . 'Config'  . DS . 'Autoload.php'                  ) ;
require_once (ROOT . DS . 'Library' . DS . 'Functions.php'                 ) ;
require_once (ROOT . DS . 'Library' . DS . 'Strings' . DS . 'Functions.php') ;
require_once (ROOT . DS . 'Library' . DS . 'ErrorReporting.php'            ) ;
require_once (ROOT . DS . 'Library' . DS . 'Call.php'                      ) ;


## initialization checks ##

if (! defined            ('RUNTIME_CONFIGURATION' )) echo("ERROR: Failed to load Reporting.php.<br />"                              ) ;
if (! defined            ('PASSWORD_HASH'         )) echo("ERROR: Failed to load Restricted.php.<br />"                             ) ;
if (! class_exists       ('Autoload'              )) echo("ERROR: Failed to load Autoload.php.<br />"                               ) ;
if (! class_exists       ('Website'               )) echo("ERROR: Failed to load the website configuration file: website.php.<br />") ;
if (  class_exists       ('EmailOut'              )  &&
    ! get_extension_funcs('gd'                    )) echo("ERROR: Failed to load 'gd' PHP module. Is 'php-gd' installed?<br />"     ) ;
if (! function_exists    ('sanitizeHtml'          )) echo("ERROR: Failed to load Functions.php.<br />"                              ) ;
if (! function_exists    ('eg_strlen'             )) echo("ERROR: Failed to load Strings/Functions.php.<br />"                      ) ;
if (! function_exists    ('ErrorReporting'        )) echo("ERROR: Failed to load ErrorReporting.php.<br />"                         ) ;
if (! function_exists    ('autoloader'            )) echo("ERROR: Failed to load Call.php.<br />"                                   ) ;


if (empty(Hardware::$deviceClasses)) echo("WARNING: Vendors table is empty.<br />") ;
