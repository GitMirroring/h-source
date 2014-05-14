<?php

// All EasyGiant code is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.
// See COPYRIGHT.txt and LICENSE.txt.

if (!defined('EG')) die('Direct access not allowed!');

//in this file you can write the PHP code that will be executed at the beginning of the EasyGiant execution, before super global array have been sanitizied

//this is the preferred place to create and fill log files

//you can access the whole set of classes and functions of EasyGiant

Params::$htmlentititiesCharset = "UTF-8";

Params::$allowedSanitizeFunc .= ",sanitizeString,sanitizeAlphanum";

Params::$language = "En";

if (Version::get() === 'mobile')
{
	Route::$allowed = Version::$mobileAllowed;
}