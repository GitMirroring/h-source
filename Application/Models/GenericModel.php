<?php

// h-source, a web software to build a community of people that want to share their hardware information.
//
// Copyright (C) 2010  Antonio Gallo <tonicucoz@yahoo.com>
// Copyright (C) 2024  bill-auger    <bill-auger@programmer.net>
//
// This file is part of h-source
//
// h-source is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
// 
// h-source is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
// 
// You should have received a copy of the GNU General Public License
// along with h-source.  If not, see <http://www.gnu.org/licenses/>.


if (!defined('EG')) die('Direct access not allowed!');


class GenericModel extends Model_Tree
{
  ## class constants ##

  // look-up tables for view switches
  // COMPOUND_DEVICES: Those which accept complex values for the 'compatibility' field;
  //                   where the others' 'compatibility' field is effectively a boolean.
  //                   COMPOUND_DEVICES each have a 'Compatibility-classes' wiki entry.
  //                   Also determines the user-facing string for the $typeToWorksField (hardware.php).
  //                   FWIW: bad UX - only the h-node.org instance has that article
  //                   Also, the $typeToWorksField schema is a wonky design (see note below).
  // SUBTYPE_DEVICES: those which accept the 'subtype' field
  public const COMPOUND_DEVICES = array( 'notebooks' , 'printers' , 'scanners'        ) ;
  public const SUBTYPE_DEVICES  = array( 'notebooks' , 'printers' , 'hostcontrollers' ) ;
  // public const COMPOSITE_DEVICES = GenericModel::COMPOUND_DEVICES                   +
  //                                  array( 'acquisition-card' , 'modem'          ,
  //                                         'RAID-adapter' , 'host-controllers'   ) ;

  // default values for NOT NULL columns, to avoid disabling STRICT_TRANS_TABLES.
  // TODO: handle this with DEFAULT values in the DB schema
  // this is funky, but the union operator ('+') unions keys, not values
  // array_merge() appends values, but does not work for class constants.
  // it is also funky, because only wifi_works, video_card_works, and webcam_type need this special treatment
  // the others all have a DEFAULT values in the DB schema of 'not-specified'
  // though the views appear to handle all of the cases, such that they would never invoke.
  // and for added funk, all of these named columns are per the "does it work libre?" question
  // UNUSED_FIELDS_MOST_DEVICES use dedicated fields for that, relevant only to that device
  // COMPOUND_DEVICES above hold use the 'compatibility' field to store one of multiple options
  // UNUSED_FIELDS_SOME_DEVICES use the 'compatibility' strings field, but as a (effectively) boolean value
  // all of those fields are strings. even those effectively store boolean value
  public const UNUSED_FIELDS_COMPUTERS         = array( 'driver'           => ''         ,
                                                        'other_names'      => ''         ,
                                                        'pci_id'           => ''         ) ;
  private const UNUSED_FIELDS_ALL_DEVICES      = array( 'video_card_type'  => ''         ,
                                                        'webcam_type'      => ''         ,
                                                        'wifi_type'        => ''         ) ;
  private const UNUSED_FIELDS_MOST_DEVICES     = GenericModel::UNUSED_FIELDS_ALL_DEVICES +
                                                 array( 'compatibility'    => ''         ,
                                                        'video_card_works' => ''         ,
                                                        'wifi_works'       => ''         ) ;
  private const UNUSED_FIELDS_SOME_DEVICES     = GenericModel::UNUSED_FIELDS_ALL_DEVICES +
                                                 array( 'video_card_works' => ''         ,
                                                        'wifi_works'       => ''         ) ;
  private const UNUSED_FIELDS_WIFI_DEVICES     = GenericModel::UNUSED_FIELDS_ALL_DEVICES +
                                                 array( 'compatibility'    => ''         ,
                                                        'video_card_works' => ''         ) ;
  private const UNUSED_FIELDS_GRAPHICS_DEVICES = GenericModel::UNUSED_FIELDS_ALL_DEVICES +
                                                 array( 'compatibility'    => ''         ,
                                                        'wifi_works'       => ''         ) ;
  private const UNUSED_FIELDS = array(
    'notebook'           => GenericModel::UNUSED_FIELDS_COMPUTERS        ,
    'wifi'               => GenericModel::UNUSED_FIELDS_WIFI_DEVICES     ,
    'videocard'          => GenericModel::UNUSED_FIELDS_GRAPHICS_DEVICES ,
    'printer'            => GenericModel::UNUSED_FIELDS_SOME_DEVICES     ,
    'scanner'            => GenericModel::UNUSED_FIELDS_SOME_DEVICES     ,
    '3G-card'            => GenericModel::UNUSED_FIELDS_WIFI_DEVICES     ,
    'soundcard'          => GenericModel::UNUSED_FIELDS_MOST_DEVICES     ,
    'webcam'             => GenericModel::UNUSED_FIELDS_MOST_DEVICES     ,
    'bluetooth'          => GenericModel::UNUSED_FIELDS_MOST_DEVICES     ,
    'acquisition-card'   => GenericModel::UNUSED_FIELDS_SOME_DEVICES     ,
    'fingerprint-reader' => GenericModel::UNUSED_FIELDS_MOST_DEVICES     ,
    'ethernet-card'      => GenericModel::UNUSED_FIELDS_MOST_DEVICES     ,
    'sd-card-reader'     => GenericModel::UNUSED_FIELDS_MOST_DEVICES     ,
    'modem'              => GenericModel::UNUSED_FIELDS_SOME_DEVICES     ,
    'RAID-adapter'       => GenericModel::UNUSED_FIELDS_SOME_DEVICES     ,
    'host-controller'    => GenericModel::UNUSED_FIELDS_SOME_DEVICES
  ) ;


  ## class methods ##

  public static function UnusedFields($device_type)
  {
    return array_keys(self::UNUSED_FIELDS[$device_type] ?? array()) ;
  }


  ## instance variables ##

	public $type = ''; //device type
	public $diffFields = array();
	public $fieldsWithBreaks = array();


  ## instance methods ##

	public function __construct() {
		$this->_tables = 'hardware';
		$this->_idFields = 'id_hard';
		
		$this->_where=array(
			'type'			=>	'hardware',
			'vendor'		=>	'hardware',
			'compatibility'	=>	'hardware',
			'comm_year'		=>	'hardware',
		);
		
		$this->orderBy = 'hardware.id_hard desc';
		parent::__construct();
	}

	public function checkType($id_hard = 0)
	{
		$clean['id_hard'] = (int)$id_hard;
		$res = $this->db->select('hardware','type','id_hard='.$clean['id_hard']);
		if (count($res) > 0)
		{
			return (strcmp($this->type,$res[0]['hardware']['type']) === 0 ) ? true : false;
		}
		return false;
	}
	
	public function getDiffArray($oldArray, $newArray)
	{
		return getDiffArray($this->diffFields, $oldArray, $newArray);
	}

	//create the $_popupWhere property
	public function createPopupWhere($list)
	{
		$listArray = explode(',',$list);
		foreach ($listArray as $field)
		{
			$this->_popupWhere[$field] = 'type="'.$this->type.'" and deleted="no" and cleared="no"';
		}
	}

	//set the fuction to be applied upon each popup name
	public function setPopupFunctions()
	{
		foreach ($this->_popupItemNames as $name => $field)
		{
			$this->_popupFunctions[$name] = getTranslationFunction($name);
		}
	}

	//get the HTML of the popup labels
	public function getPopupLabel($viewArgs)
	{
		$html = null;
		$listArray = array('page','history_page','search_string');

		$count = 0;
		
		foreach ($viewArgs as $field => $value)
		{
			if ($count < 5)
			{
				if (!in_array($field,$listArray))
				{
					$value = call_user_func(getTranslationFunction($field),$value);
					$html .= "<div class='viewall_popup_menu_status_item'>".$value."</div>\n";

					$count++;
				}
			}
		}
		return $html;
	}

}
