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


class Lang_It_ModelStrings extends Lang_ResultStrings
{
  protected $lang          = 'it' ;
  protected $br_msg_head   = "Per favore" ;
  protected $br_msg_link   = "aprire una segnalazione di bug" ;
  protected $br_msg_tail   = "in merito." ;
  protected $no_string_msg = "result string not defined" ;
  protected $strings       = array(
    'error'      => "Errore nella query.\n",
    'executed'   => "<div class='executed'>operazione successo!</div>\n",
    'associate'  => "Il record &egrave associato ad un record di una tabella figlia. Devi prima rompere l'associazione.\n",
    'no-id'      => "Non &egrave definito alcun id della query.\n",
    'not-linked' => "Il record non &egrave associato, non puoi dissociarlo.\n",
    'linked'     => "Il record &egrave gi&agrave associato, non puoi associarlo un'altra volta.\n"
  ) ;
}
