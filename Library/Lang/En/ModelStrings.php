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


class Lang_En_ModelStrings extends Lang_ResultStrings
{
  protected $strings = array(
    'error'      => "Internal query error.\n"                                   ,
    'executed'   => "<div class='executed'>Operation successful</div>\n"        ,
    'associate'  => "Record is associated. Break the association before.\n"     ,
    'no-id'      => "Record identifier not defined.\n"                          ,
    'not-linked' => "The Item is not associated. You can't disassociate it.\n"  ,
    'linked'     => "The Item is already associated. You can't associate it.\n"
  ) ;
}
