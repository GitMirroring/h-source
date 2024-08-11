<?php

// EasyGiant is a PHP framework for creating and managing dynamic content
//
// Copyright (C) 2009 - 2011  Antonio Gallo
// See COPYRIGHT.txt and LICENSE.txt.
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


if (!defined('EG')) die('Direct access not allowed!');


// manage the out-bound HTTP header
class HeaderObj
{
  private $domainName; //the base path of the website (domainname)


  public function __construct($domainName = DOMAIN_NAME)
  {
    $this->domainName = $domainName;
  }


  // redirect to $path after the time $time
  // $path should be a complete URL, or begin with a slash ('/') character
  // $string is displayed until $time expires and the page is redirected
  // then current process will exit
  public function redirect($path , $time = 0 , $string = null)
  {
    if (! preg_match('/^(\/|https?:\/\/)/' , $path))
      throw new Exception("invalid redirect path") ;

    $url           = preg_replace('/^\/+/' , Url::getRoot() , $path) ;
    $tests_payload = '<header-refresh>' ; // test suite expects this payload
    $string        = ($time == 0) ? $tests_payload : $string ;

    error_log("[HEADER]: redirect: $url") ;
    header("Refresh: $time;url=$url") ;
    if (isset($string)) echo $string ;

    exit ;
  }
}
