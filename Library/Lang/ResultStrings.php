<?php

// EasyGiant is a PHP framework for creating and managing dynamic content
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


if (!defined('EG')) die('Direct access not allowed!');


class Lang_ResultStrings
{
  # sub-classes should over-ride these vars
  protected $lang          = 'en' ;
  protected $br_msg_head   = "Please" ;
  protected $br_msg_link   = "open a bug report" ;
  protected $br_msg_tail   = "about this." ;
  protected $no_string_msg = "result string not defined" ;
  protected $strings       = array() ;


  public function trackerUrl() { return "/issues/viewall/$this->lang/1/" ; }

  public function bugReportLink()
  {
    return "<a href='" . $this->trackerUrl() . "'>" . $this->br_msg_link . "</a> " ;
  }

  public function bugReportMsg()
  {
    return $this->br_msg_head . " " . $this->bugReportLink() . $this->br_msg_tail . " " ;
  }

  public function getString($id)
  {
    $msg    = (isset($this->strings[$id])) ? $this->strings[$id] : '' ;
    $br_msg = preg_replace("/\n$/" , ' ' . $this->bugReportMsg() . "\n" , $msg) ;

    // select translation string for notice,
    // appending bug report message to all internal failure notices
    if ($msg != '') $msg = ($id == 'executed') ? $msg : $br_msg ;
    else            $msg = $this->no_string_msg ;

    return $msg ;
  }
}
