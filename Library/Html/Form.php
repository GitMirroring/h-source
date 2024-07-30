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

//create the HTML of the inputs of a form
class Html_Form {
	
	//return the HTML of a select
	//$name: name of the select
	//$value: the selected value of the select (set $value equal to null if you don't want to select an option)
	//$options: options of the select. This param can be a comma-separated list of options or an associative array ('name'=>'value')
	//$className: the class name of the select
	//$idName: name of the id
	static public function select($name, $value, $options, $className = null, $idName = null, $reverse = null, $attributes = null)
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$idStr = isset($idName) ? "id='".$idName."'" : null;
		
		$returnString = null;
		$returnString .= "<select $attributes ".$idStr." $strClass name='".$name."'>\n";
		if (is_string($options)) {
			$tempArray = explode(',',$options);
			foreach ($tempArray as $item)
			{
				if (strstr($item,'optgroupOpen:'))
				{
					$temp = explode(':',$item);
					$optionsArray[$temp[1]] = "optgroupOpen";
				}
				else
				{
					$optionsArray[$item] = $item;
				}
			}
		}
		else
		{
			$optionsArray = $options;
		}

		$flag = 0;
		foreach ($optionsArray as $optionName => $optionValue) {

			$a = $optionName;
			$b = $optionValue;
			
			if (strcmp($reverse,'yes') === 0)
			{
				$b = $optionName;
				$a = $optionValue;
			}
			
			if (strcmp($b,'optgroupOpen') === 0)
			{
				if ($flag === 1) $returnString .= "</optgroup>\n";
				$returnString .= "<optgroup label='" . $a . "'>\n";
				$flag = 1;
			}
			else
			{
				$str= (strcmp($value,$b) === 0) ? "selected='$b'" : null;
				$returnString .= "<option value='".$b."' $str>$a</option>\n";
			}
		}
		if ($flag === 1) $returnString .= "</optgroup>\n";
		$returnString .= "</select>\n";
		return $returnString;
	}

	//return the HTML of an <input type='text' ...>
	//$name: the name of the input
	//$value: the value of the input
	//$className: the class name of the input
	//$idName: name of the id
	//$attributes: additional HTML attributes (string)
	static public function input($name, $value, $className = null, $idName = null, $attributes = null)
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$idStr = isset($idName) ? "id='".$idName."'" : null;
		
		$returnString ="<input $attributes ".$idStr." $strClass type='text' name='" .$name. "' value = '$value' />\n";
		return $returnString;
	}

	//return the HTML of an <input type='text' ...> with placeholder text
	//$name: the name of the input
	//$value: the value of the input
	//$className: the class name of the input
	//$idName: name of the id
	//$attributes: additional HTML attributes (string)
	//$placeholder: the placeholder text of the text input (string)
	static public function textWithPlaceholder($name , $value , $className = null ,
	                                           $idName = null , $attributes = ''  ,
	                                           $placeholder = ''                  )
	{
		if ($placeholder != '') $attributes .= " placeholder='$placeholder'" ;

		return Html_Form::input($name , $value , $className , $idName , $attributes) ;
	}

	//return the HTML of an <input type='file' ...>
	//$name: the name of the input
	//$className: the class name of the input
	//$idName: name of the id
	static public function fileUpload($name, $value, $className = null, $idName = null, $attributes = null)
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$idStr = isset($idName) ? "id='".$idName."'" : null;

		$returnString ="<input $attributes ".$idStr." $strClass type='file' name='" .$name. "' />\n";
		return $returnString;
	}
	
	//return the HTML of a checkBox
	//$name: name of the checkBox (string)
	//$value: the value of the checkBox (string or number)
	//$option: option of the checkBox (string or number)
	//$className: the class name of the checkBox (string)
	//$idName: name of the id
	static public function checkbox($name, $value, $option, $className = null, $idName = null, $attributes = null)
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$idStr = isset($idName) ? "id='".$idName."'" : null;
		
		$str = (strcmp($value,$option) === 0) ? "checked = 'checked'" : null;
		return "<input $attributes ".$idStr." $strClass type='checkbox' name='".$name."' value='".$option."' $str />\n";
	}
	
	//return the HTML of a hidden entry
	//$name: name of the hidden entry (string)
	//$value: the value of the hidden entry (string or number)
	static public function hidden($name, $value, $className = null, $idName = null, $attributes = null)
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$idStr = isset($idName) ? "id='".$idName."'" : null;
		
		return "<input $attributes ".$idStr." $strClass type='hidden' name='" .$name. "' value = '$value'>\n";
	}

	//return the HTML of a password entry
	//$name: name of the password entry (string)
	//$value: the value of the password entry (string or number)
	//$idName: name of the id
	//$attributes: additional HTML attributes (string)
	static public function password($name, $value, $className = null, $idName = null, $attributes = null)
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$idStr = isset($idName) ? "id='".$idName."'" : null;
		
		return "<input $attributes ".$idStr." $strClass type='password' name='" .$name. "' value='$value' />\n";
	}

	//return the HTML of a password entry with placeholder text
	//$name: name of the password entry (string)
	//$value: the value of the password entry (string or number)
	//$idName: name of the id
	//$attributes: additional HTML attributes (string)
	//$placeholder: the placeholder text of the text input (string)
	static public function passwordWithPlaceholder($name , $value , $className = null ,
	                                               $idName = null , $attributes = ''  ,
	                                               $placeholder = ''                  )
	{
		if ($placeholder != '') $attributes .= " placeholder='$placeholder'" ;

		return Html_Form::password($name , $value , $className , $idName , $attributes) ;
	}

	//return the HTML of a textarea
	//$name: name of the textarea (string)
	//$value: the value of the textarea (string or number)
	//$className: CSS class (string)
	//$idName: HTML ID (string)
	//$attributes: additional HTML attributes (string)
	static public function textarea($name, $value, $className = null, $idName = null, $attributes = null)
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$idStr = isset($idName) ? "id='".$idName."'" : null;
		
		return "<textarea $attributes ".$idStr." $strClass name='" .$name. "'>$value</textarea>\n";
	}

	//return the HTML of a textarea with placeholder text
	//$name: name of the textarea (string)
	//$value: the value of the textarea (string or number)
	//$className: CSS class (string)
	//$idName: HTML ID (string)
	//$attributes: additional HTML attributes (string)
	//$placeholder: the placeholder text of the textarea (string)
	static public function textareaWithPlaceholder($name , $value , $className = null ,
	                                               $idName = null , $attributes = ''  ,
	                                               $placeholder = ''                  )
	{
		if ($placeholder != '') $attributes .= " placeholder='$placeholder'" ;

		return Html_Form::textarea($name , $value , $className , $idName , $attributes) ;
	}

	//return the HTML of a set of radio-buttons
	//$name: HTML 'name' of the radio-button set
	//$value: the value of the selected radio-button (set $value equal to null if you don't want to select an option)
	//$options: options of the radio-buttons. This param can be a comma-separated list of options or an associative array ('name'=>'value').
	//$className: the HTML 'class' of the radio-buttons
	//$position: position of the labels with respect to the "circles". It can be 'before' or 'after'.
	//$idName: HTML 'id' prefix
	//$attributes: additional attributes for the HTML 'input' element
	//$invert_options: remap key->value pairs of options as value->key
	static public function radio($name , $value , $options , $className = null ,
	                             $position = 'after' , $idName = null          ,
	                             $attributes = null , $invert_options = false  )
	{
		$strClass = isset($className) ? "class='".$className."'" : null;
		$option_n = 0;
		$returnString = null;
		
		if (is_string($options)) {
			$tempArray = explode(',',$options);
			foreach ($tempArray as $item)
			{
				$optionsArray[$item] = $item;
			}
		} else {
			$optionsArray = $options;
		}
		
		foreach ($optionsArray as $optionName => $optionValue) {
			
			if ($invert_options === true)
			{
				$swap        = $optionName ;
				$optionName  = $optionValue ;
				$optionValue = $swap ;
			}

			if ($position === 'before')
			{
				$before = $optionName;
				$after = null;
			}
			else
			{
				$before = null;
				$after = $optionName;
			}

			$idStr         = isset($idName) ? "id='{$idName}-{$option_n}'" : null ;
			$is_checked    = strcmp($value,$optionValue) === 0 ;
			$checked       = ($is_checked) ? "checked='checked'" : null ;
			$returnString .= $before ;
			$returnString .= "<input $attributes $idStr $strClass type='radio' " ;
			$returnString .= "name='$name' value='$optionValue' $checked />" ;
			$returnString .= "$after\n";

			$option_n++;
		}

		return $returnString;
	}

	//return the HTML of a set of radio-button within an HTML fieldset in a grid layout
	//$header: header text of the 'fieldset' element
	//$name: HTML 'name' of the radio-button set
	//$value: the value of the selected radio-button (set $value equal to null if you don't want to select an option)
	//$options: options of the radio-buttons. This param can be a comma-separated list of options or an associative array ('name'=>'value').
	//$class: the HTML 'class' of the radio-buttons
	//$position: position of the labels with respect to the "circles". It can be 'before' or 'after'.
	//$id: HTML 'id' prefix
	//$attributes: additional attributes for the HTML 'input' element
	//$invert_options: remap key->value pairs of options as value->key
	static public function radioFieldset($header , $name , $value , $options ,
	                                     $class = null , $position = 'after' ,
	                                     $id = null , $attributes = null     ,
	                                     $invert_options = false             )
	{
			$radios   = Html_Form::radio($name , $value , $options , $class , $position ,
			                             $id , $attributes , $invert_options            ) ;
			$radios   = array_filter(explode("\n" , $radios)) ;
			$n_radios = count($radios) ;
			$html     = "<fieldset style='display: grid ;'>" ;
			$html    .= "<legend>" . gtext($header) . "</legend>" ;
			if ($n_radios === 1)
				$html .= $radios[0] ;
			elseif ($n_radios > 1)
			{
				$option_n    = 0 ;
				$mid_radio_n = ($n_radios % 2) ? ($n_radios + 1) / 2 : $n_radios / 2 ;
				foreach($radios as $radio)
				{
					$col   = ($option_n < $mid_radio_n) ? 1 : 2 ;
					$row   = ($option_n % $mid_radio_n) + 1 ;
					$html .= "<div style='grid-column: $col ; grid-row: $row' ;>" ;
					$html .= $radio ;
					$html .= "</div>" ;

					++$option_n ;
				}
			}
			$html .= "</fieldset>" ;

			return $html ;
	}

}
