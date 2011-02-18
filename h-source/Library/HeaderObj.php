<?php

// EasyGiant, a web software to build a community of people that want to share their hardware information.
// Copyright (C) 2009 - 2010  Antonio Gallo (h-source-copyright.txt)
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

//manage the header
class HeaderObj {

	private $domainName; //the base path of the website (domainname)

	public function __construct($domainName)
	{
		$this->domainName = $domainName;
	}

	//redirect to $path after the time $time
	//string that  appears until the page is redirected
	public function redirect($path,$time = 0,$string = null)
	{
		$completePath = Url::getRoot().$path;
		header('Refresh: '.$time.';url='.$completePath);
		if (isset($string)) echo $string;
		exit;
	}

}
