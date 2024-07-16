<?php

// EasyGiant - PHP framework for creating and managing dynamic content
//
// Copyright (C) 2024 bill-auger <bill-auger@programmer.net>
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

define('EG' , 'allowed') ;


## directories ##

define('ROOT' , dirname(__DIR__)   ) ; // install root directory
define('DS'   , DIRECTORY_SEPARATOR) ; // OS-dependent, per EasyGiant

define('CONFIG_PATH'      , ROOT . DS . 'Config'      . DS) ; // this directory
define('APPLICATION_PATH' , ROOT . DS . 'Application' . DS) ; // EasyGiant-compatible MVC files
define('LIBRARY_PATH'     , ROOT . DS . 'Library'     . DS) ; // EasyGiant Library files

define('CONTROLLERS_PATH' , APPLICATION_PATH . 'Controllers' . DS) ;
define('INCLUDES_PATH'    , APPLICATION_PATH . 'Include'     . DS) ;
define('MODELS_PATH'      , APPLICATION_PATH . 'Models'      . DS) ;
define('MODULES_PATH'     , APPLICATION_PATH . 'Modules'     . DS) ;
define('VIEWS_PATH'       , APPLICATION_PATH . 'Views'       . DS) ;
define('STRINGS_PATH'     , APPLICATION_PATH . 'Strings'     . DS) ;
