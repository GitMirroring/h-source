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


class Lang_En_UploadStrings extends Lang_ResultStrings
{
  protected $strings = array(
    'error'                 => "Error: verify the permissions of the file/directory\n",
    'executed'              => "<div class='executed'>Operation successful</div>\n",
    'not-child'             => "The selected directory is not a child of the base directory\n",
    'not-dir'               => "The selected directory is not a directory\n",
    'not-empty'             => "The selected directory is not empty\n",
    'no-folder-specified'   => "No folder has been specified\n",
    'no-file-specified'     => "No file has been specified\n",
    'not-writable'          => "The folder is not writable\n",
    'not-writable-file'     => "The file is not writable\n",
    'dir-exists'            => "The directory is already present in the current folder\n",
    'no-upload-file'        => "There is no file to upload\n",
    'size-over'             => "The size of the file is too big\n",
    'not-allowed-ext'       => "The extension of the file you want to upload is not allowed\n",
    'not-allowed-mime-type' => "The MIME type of the file you want to upload is not allowed\n",
    'file-exists'           => "The file is already present in the current folder\n"
  ) ;
}
