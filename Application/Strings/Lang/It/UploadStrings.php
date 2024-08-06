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


class Lang_It_UploadStrings extends Lang_ResultStrings
{
  protected $lang          = 'it' ;
  protected $br_msg_head   = "Per favore" ;
  protected $br_msg_link   = "aprire una segnalazione di bug" ;
  protected $br_msg_tail   = "in merito." ;
  protected $no_string_msg = "result string not defined" ;
  protected $strings       = array(
    'error'               => "Errore: verificare i permessi del file/directory.\n",
    'executed'            => "<div class='executed'>Operazione successo!</div>\n",
    'not-child'           => "La cartella selezionata non &egrave una sotto directory della directory base.\n",
    'not-dir'             => "La cartella selezionata non &egrave una directory.\n",
    'not-empty'           => "La cartella selezionata non &egrave vuota.\n",
    'no-folder-specified' => "Non &egrave stata specificata alcuna cartella.\n",
    'no-file-specified'   => "Non &egrave stato specificato alcun file.\n",
    'not-writable'        => "La cartella non &egrave scrivibile.\n",
    'not-writable-file'   => "Il file non &egrave scrivibile.\n",
    'dir-exists'          => "Esiste gi&agrave una directory con lo stesso nome.\n",
    'no-upload-file'      => "Non c'&egrave alcun file di cui fare l'upload.\n",
    'size-over'           => "La dimensione del file &egrave troppo grande.\n",
    'not-allowed-ext'     => "L'estensione del file che vuoi caricare non &egrave consentita.\n",
    'file-exists'         => "Esiste gi&agrave un file con lo stesso nome.\n"
  ) ;
}
