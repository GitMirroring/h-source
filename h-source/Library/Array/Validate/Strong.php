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

//class to manage arrays
class Array_Validate_Strong extends Array_Validate_Base
{ 
	
	public function __construct($lang = 'Eng')
	{
		parent::__construct($lang);
	}


	public function checkNotEmpty($associativeArray,$keyString)
	{
		$errorString = null;
		$keyArray = explode(',',$keyString);
		$numb = 0;
		for ($i = 0; $i < count($keyArray); $i++)
		{
			if (array_key_exists($keyArray[$i],$associativeArray))
			{
				if (strcmp(trim($associativeArray[$keyArray[$i]]),'') === 0)
				{
					$errorString .= $this->_resultString->getNotDefinedResultString($keyArray[$i]);
					$numb++;
				}
			}
			else
			{
				$errorString .= $this->_resultString->getNotDefinedResultString($keyArray[$i]);
				$numb++;
			}
		}
		$this->errorString = $errorString;
		$this->errorNumb = $numb;
		return $numb === 0 ? true : false;
	}
	
	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) are not '' and are equal (===) to each other
	public function checkEqual($associativeArray,$keyString)
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkEqual($associativeArray,$keyString);
			
		} else {
			return false;
		}
	}

	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) are alphabetic values
	public function checkAlpha($associativeArray,$keyString)
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkAlpha($associativeArray,$keyString,'strong');
			
		} else {
			return false;
		}
	}


	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) are alphanumeric values
	public function checkAlphaNum($associativeArray,$keyString)
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkAlphaNum($associativeArray,$keyString,'strong');
			
		} else {
			return false;
		}
	}


	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) are decimal digits
	public function checkDigit($associativeArray,$keyString)
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkDigit($associativeArray,$keyString,'strong');
			
		} else {
			return false;
		}
	}
	

	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) have mail format
	public function checkMail($associativeArray,$keyString)
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkMail($associativeArray,$keyString,'strong');
			
		} else {
			return false;
		}
	}


	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) is a number (integer or number). It makes use of the is_numeric PHP built-in function
	public function checkNumeric($associativeArray,$keyString)
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkNumeric($associativeArray,$keyString,'strong');
			
		} else {
			return false;
		}
	}
	
	
	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) have a number of chars smaller than $maxLenght
	public function checkLength($associativeArray,$keyString,$maxLength = 10)
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkLength($associativeArray,$keyString,$maxLength);
			
		} else {
			return false;
		}
	}
	
	
	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) are different from the values indicated in the argument $strings (a comma-separated list of words)
	public function checkIsNotStrings($associativeArray,$keyString,$strings = '')
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkIsNotStrings($associativeArray,$keyString,$strings);
			
		} else {
			return false;
		}
	}
	
	
	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) are one of the values indicated in the argument $strings (a comma-separated list of words)
	public function checkIsStrings($associativeArray,$keyString,$strings = '')
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkIsStrings($associativeArray,$keyString,$strings,'strong');
			
		} else {
			return false;
		}
	}

	//verify that the values of the associative array ($associativeArray) indicated by the key string ($keyString) match the regular expression $regExp
	public function checkMatch($associativeArray,$keyString,$regExp = '/./')
	{
		if ($this->checkNotEmpty($associativeArray,$keyString))
		{
			
			return parent::checkMatch($associativeArray,$keyString,$regExp,'strong');
			
		} else {
			return false;
		}
	}
}