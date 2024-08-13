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


const SUPPORTED_LANGUAGES = array( 'de' , 'en' , 'es' , 'fr' , 'gr' , 'it' , 'pt' ) ;


foreach (SUPPORTED_LANGUAGES as $lang) include "Lang/$lang.php" ;


class Lang
{
	public static $allowed = SUPPORTED_LANGUAGES ;
	public static $current = 'en';
	
	public static $complete = array(
		'en'	=>	'gb.png,English',
		'es'	=>	'es.png,Español',
		'fr'	=>	'fr.png,Français',
		'it'	=>	'it.png,Italiano',
		'de'	=>	'de.png,Deutsch',
		'gr'	=>	'gr.png,Ελληνικά',
		'pt'	=>	'pt.png,Português',
	);

	//$pos=0: icon, $pos=1:lang name
	public static function getLangInfo($langCode,$pos)
	{
		if (array_key_exists($langCode,self::$complete))
		{
			$all = explode(',',self::$complete[$langCode]);
			return $all[$pos];
		}
		return $langCode;
	}

	public static function getLabel($langCode)
	{
		return self::getLangInfo($langCode,1);
	}

	public static function getIcon($langCode)
	{
		return self::getLangInfo($langCode,0);
	}

	public static $i18n = array(
		'de' => TRANSLATIONS_DE ,
		'es' => TRANSLATIONS_ES ,
		'fr' => TRANSLATIONS_FR ,
		'gr' => TRANSLATIONS_GR ,
		'it' => TRANSLATIONS_IT ,
		'pt' => TRANSLATIONS_PT ,
	) ;

	public static $singular = array(
		'en'	=>	array(
			/*01*/'notebooks'		=>	'notebook',
			/*02*/'wifi'			=>	'wifi card',
			/*03*/'videocards'	=>	'video card',
			/*04*/'printers'		=>	'printer',
			/*05*/'scanners'		=>	'scanner',
			/*06*/'threegcards'	=>	'3G-card',
			/*07*//*'soundcards'	=>	'soundcard',*/
			/*07*/'soundcards'	=>	'sound card',
			/*08*/'webcams'		=>	'webcam',
			/*09*/'bluetooth'		=>	'bluetooth device',
			/*10*/'acquisitioncards'		=>	'acquisition card',
			/*11*/'fingerprintreaders'		=>	'fingerprint reader',
			/*12*/'ethernetcards'		=>	'ethernet card',
			/*13*/'sdcardreaders'		=>	'SD card reader',
			/*14*/'modems'		=>	'modem',
			/*15*/'raidadapters'		=>	'RAID adapter',
			/*16*/'hostcontrollers'		=>	'host controller',
		),
		'it'	=>	array(
			/*01*/'notebooks'		=>	'notebook',
			/*02*/'wifi'			=>	'scheda wifi',
			/*03*/'videocards'	=>	'scheda video',
			/*04*/'printers'		=>	'stampante',
			/*05*/'scanners'		=>	'scanner',
			/*06*/'threegcards'	=>	'scheda 3G',
			/*07*/'soundcards'	=>	'scheda audio',
			/*08*/'webcams'		=>	'webcam',
			/*09*/'bluetooth'		=>	'dispositivo bluetooth',
			/*10*/'acquisitioncards'		=>	'scheda di acquisizione',
			/*11*/'fingerprintreaders'		=>	'lettore di impronte digitali',
			/*12*/'ethernetcards'		=>	'scheda ethernet',
			/*13*/'sdcardreaders'		=>	'lettore di schede sd',
			/*14*/'modems'		=>	'modem',
			/*15*/'raidadapters'		=>	'adattatore RAID',
			/*16*/'hostcontrollers'		=>	'host controller',
		),
		'es'	=>	array(
			/*01*/'notebooks'		=>	'portátil',
			/*02*/'wifi'			=>	'tarjeta wifi',
			/*03*/'videocards'	=>	'tarjeta de video',
			/*04*/'printers'		=>	'impresora',
			/*05*/'scanners'		=>	'escáner',
			/*06*/'threegcards'	=>	'tarjeta 3G',
			/*07*/'soundcards'	=>	'tarjeta de audio',
			/*08*/'webcams'		=>	'camara web',
			/*09*/'bluetooth'		=>	'dispositivo bluetooth',
			/*10*/'acquisitioncards'		=>	'tarjeta de adquisición',
			/*11*/'fingerprintreaders'		=>	'lector de huella digital',
			/*12*/'ethernetcards'		=>	'tarjeta de ethernet',
			/*13*/'sdcardreaders'		=>	'lector de tarjetas sd',
			/*14*/'modems'		=>	'modem',
			/*15*/'raidadapters'		=>	'adaptador RAID',
			/*16*/'hostcontrollers'		=>	'host controller',
		),
		'fr'	=>	array(
			/*01*/'notebooks'		=>	'notebook',
			/*02*/'wifi'			=>	'carte wifi',
			/*03*/'videocards'	=>	'carte graphique',
			/*04*/'printers'		=>	'imprimante',
			/*05*/'scanners'		=>	'scanneur', 
			/*06*/'threegcards'	=>	'carte 3G',
			/*07*/'soundcards'	=>	'carte son',
			/*08*/'webcams'		=>	'webcam',
			/*09*/'bluetooth'		=>	'périphérique bluetooth',
			/*10*/'acquisitioncards'		=>	'carte d\'acquisition',
			/*11*/'fingerprintreaders'		=>	'lecteur d\'empreintes digitales',
			/*12*/'ethernetcards'		=>	'carte ethernet',
			/*13*/'sdcardreaders'		=>	'lecteur de carte SD',
			/*14*/'modem'		=>	'modem',
			/*15*/'raidadapters'		=>	'Adaptateur RAID',
			/*16*/'hostcontrollers'		=>	'contrôleur hôte',
		),
		'de'	=>	array(
			/*01*/'notebooks'		=>	'notebook',
			/*02*/'wifi'			=>	'wifi card',
			/*03*/'videocards'	=>	'video card',
			/*04*/'printers'		=>	'printer',
			/*05*/'scanners'		=>	'scanner',
			/*06*/'threegcards'	=>	'3G-card',
			/*07*//*'soundcards'	=>	'soundcard',*/
			/*07*/'soundcards'	=>	'sound card',
			/*08*/'webcams'		=>	'webcam',
			/*09*/'bluetooth'		=>	'bluetooth device',
			/*10*/'acquisitioncards'		=>	'acquisition card',
			/*11*/'fingerprintreaders'		=>	'fingerprint reader',
			/*12*/'ethernetcards'		=>	'ethernet card',
			/*13*/'sdcardreaders'		=>	'SD card reader',
			/*14*/'modems'		=>	'modem',
			/*15*/'raidadapters'		=>	'RAID adapter',
			/*16*/'hostcontrollers'		=>	'host controller',
		),
		'gr'	=>	array(
			/*01*/'notebooks'		=>	'Υπο-φορητοί υπολογιστές',
			/*02*/'wifi'			=>	'Κάρτες wifi',
			/*03*/'videocards'	=>	'Κάρτες γραφικών',
			/*04*/'printers'		=>	'Εκτυπωτές',
			/*05*/'scanners'		=>	'Σαρωτές',
			/*06*/'threegcards'	=>	'Κάρτες 3G',
			/*07*/'soundcards'	=>	'Κάρτες ήχου',
			/*08*/'webcams'		=>	'Διαδικτυακές κάμερες',
			/*09*/'bluetooth'		=>	'Συσκευές bluetooth',
			/*10*/'acquisitioncards'		=>	'Κάρτες λήψης',
			/*11*/'fingerprintreaders'		=>	'Συσκευές ανάγνωσης δακτυλικών αποτυπωμάτων',
			/*12*/'ethernetcards'		=>	'Κάρτες ethernet',
			/*13*/'sdcardreaders'		=>	'Συσκευές ανάγνωσης καρτών sd',
			/*14*/'modems'		=>	'Συσκευές modem',
			/*15*/'raidadapters'		=>	'RAID adapter',
			/*16*/'hostcontrollers'		=>	'host controller',
		),
		'pt'	=>	array(
			/*01*/'notebooks'		=>	'notebook',
			/*02*/'wifi'			=>	'wifi',
			/*03*/'videocards'	=>	'placas de vídeo',
			/*04*/'printers'		=>	'impressoras',
			/*05*/'scanners'		=>	'scanners',
			/*06*/'threegcards'	=>	'dispositivos 3G',
			/*07*/'soundcards'	=>	'placas de som',
			/*08*/'webcams'		=>	'webcams',
			/*09*/'bluetooth'		=>	'dispositivos bluetooth',
			/*10*/'acquisitioncards'		=>	'placas de captura',
			/*11*/'fingerprintreaders'		=>	'leitores de impressão digital',
			/*12*/'ethernetcards'		=>	'placas de rede',
			/*13*/'sdcardreaders'		=>	'leitores de cartão SD',
			/*14*/'modems'		=>	'modems',
			/*15*/'raidadapters'		=>	'adaptadores RAID',
			/*16*/'hostcontrollers'		=>	'controlador de host',		
		),
	);

	public static $plural = array(
		'en'	=>	array(
			/*01*/'notebooks'		=>	'notebooks',
			/*02*/'wifi'			=>	'wifi cards',
			/*03*/'videocards'	=>	'video cards',
			/*04*/'printers'		=>	'printers',
			/*05*/'scanners'		=>	'scanners',
			/*06*/'threegcards'	=>	'3G-cards',
			/*07*//*'soundcards'	=>	'soundcards',*/
			/*07*/'soundcards'	=>	'sound cards',
			/*08*/'webcams'		=>	'webcams',
			/*09*/'bluetooth'		=>	'bluetooth devices',
			/*10*/'acquisitioncards'		=>	'acquisition cards',
			/*11*/'fingerprintreaders'		=>	'fingerprint readers',
			/*12*/'ethernetcards'		=>	'ethernet cards',
			/*13*/'sdcardreaders'		=>	'SD card readers',
			/*14*/'modems'		=>	'modems',
			/*15*/'raidadapters'		=>	'RAID adapters',
			/*16*/'hostcontrollers'		=>	'host controllers',
		),
		'it'	=>	array(
			/*01*/'notebooks'		=>	'notebook',
			/*02*/'wifi'			=>	'schede wifi',
			/*03*/'videocards'	=>	'schede video',
			/*04*/'printers'		=>	'stampanti',
			/*05*/'scanners'		=>	'scanner',
			/*06*/'threegcards'	=>	'schede 3G',
			/*07*/'soundcards'	=>	'schede audio',
			/*08*/'webcams'		=>	'webcam',
			/*09*/'bluetooth'		=>	'dispositivi bluetooth',
			/*10*/'acquisitioncards'		=>	'schede di acquisizione',
			/*11*/'fingerprintreaders'		=>	'lettori di impronte digitali',
			/*12*/'ethernetcards'		=>	'schede ethernet',
			/*13*/'sdcardreaders'		=>	'lettori di schede sd',
			/*14*/'modems'		=>	'modem',
			/*15*/'raidadapters'		=>	'adattatori RAID',
			/*16*/'hostcontrollers'		=>	'host controller',
		),
		'es'	=>	array(
			/*01*/'notebooks'		=>	'portátiles',
			/*02*/'wifi'			=>	'tarjetas wifi',
			/*03*/'videocards'	=>	'tarjetas de video',
			/*04*/'printers'		=>	'impresoras',
			/*05*/'scanners'		=>	'escáneres',
			/*06*/'threegcards'	=>	'tarjetas 3G',
			/*07*/'soundcards'	=>	'tarjetas de audio',
			/*08*/'webcams'		=>	'cámaras web',
			/*09*/'bluetooth'		=>	'dispositivos bluetooth',
			/*10*/'acquisitioncards'		=>	'tarjetas de adquisición',
			/*11*/'fingerprintreaders'		=>	'lectores de huella digital',
			/*12*/'ethernetcards'		=>	'tarjetas de ethernet',
			/*13*/'sdcardreaders'		=>	'lectores de tarjetas sd',
			/*14*/'modems'		=>	'modems',
			/*15*/'raidadapters'		=>	'adaptadores RAID',
			/*16*/'hostcontrollers'		=>	'host controllers',
		),
		'fr'	=>	array(
			/*01*/'notebooks'		=>	'notebooks',
			/*02*/'wifi'			=>	'cartes wifi',
			/*03*/'videocards'	=>	'cartes graphiques',
			/*04*/'printers'		=>	'imprimantes',
			/*05*/'scanners'		=>	'scanneurs',
			/*06*/'threegcards'	=>	'cartes 3G',
			/*07*/'soundcards'	=>	'cartes son',
			/*08*/'webcams'		=>	'webcams',
			/*09*/'bluetooth'		=>	'périphériques bluetooth',
			/*10*/'acquisitioncards'		=>	'cartes d\'acquisition',
			/*11*/'fingerprintreaders'		=>	'lecteurs d\'empreintes digitales ',
			/*12*/'ethernetcards'		=>	'cartes ethernet',
			/*13*/'sdcardreaders'		=>	'lecteurs de cartes SD',
			/*14*/'modems'		=>	'modems',
			/*15*/'raidadapters'		=>	'Adaptateurs RAID',
			/*16*/'hostcontrollers'		=>	'contrôleurs hôte',
			
		),
		'de'	=>	array(
			/*01*/'notebooks'		=>	'notebooks',
			/*02*/'wifi'			=>	'wifi cards',
			/*03*/'videocards'	=>	'video cards',
			/*04*/'printers'		=>	'printers',
			/*05*/'scanners'		=>	'scanners',
			/*06*/'threegcards'	=>	'3G-cards',
			/*07*//*'soundcards'	=>	'soundcards',*/
			/*07*/'soundcards'	=>	'sound cards',
			/*08*/'webcams'		=>	'webcams',
			/*09*/'bluetooth'		=>	'bluetooth devices',
			/*10*/'acquisitioncards'		=>	'acquisition cards',
			/*11*/'fingerprintreaders'		=>	'fingerprint readers',
			/*12*/'ethernetcards'		=>	'ethernet cards',
			/*13*/'sdcardreaders'		=>	'SD card readers',
			/*14*/'modems'		=>	'modems',
			/*15*/'raidadapters'		=>	'RAID adapters',
			/*16*/'hostcontrollers'		=>	'host controllers',
		),
		'gr'	=>	array(
			/*01*/'notebooks'		=>	'Υπο-φορητοί υπολογιστές',
			/*02*/'wifi'			=>	'Κάρτες wifi',
			/*03*/'videocards'	=>	'Κάρτες γραφικών',
			/*04*/'printers'		=>	'Εκτυπωτές',
			/*05*/'scanners'		=>	'Σαρωτές',
			/*06*/'threegcards'	=>	'Κάρτες 3G',
			/*07*/'soundcards'	=>	'Κάρτες ήχου',
			/*08*/'webcams'		=>	'Διαδικτυακές κάμερες',
			/*09*/'bluetooth'		=>	'Συσκευές bluetooth',
			/*10*/'acquisitioncards'		=>	'Κάρτες λήψης',
			/*11*/'fingerprintreaders'		=>	'Συσκευές ανάγνωσης δακτυλικών αποτυπωμάτων',
			/*12*/'ethernetcards'		=>	'Κάρτες ethernet',
			/*13*/'sdcardreaders'		=>	'Συσκευές ανάγνωσης καρτών sd',
			/*14*/'modems'		=>	'Συσκευές modem',
			/*15*/'raidadapters'		=>	'RAID adapters',
			/*16*/'hostcontrollers'		=>	'host controllers',
		),
		'pt'	=>	array(
			/*01*/'notebooks'		=>	'notebooks',
			/*02*/'wifi'			=>	'wifi',
			/*03*/'videocards'	=>	'placas de vídeo',
			/*04*/'printers'		=>	'impressoras',
			/*05*/'scanners'		=>	'scanners',
			/*06*/'threegcards'	=>	'dispositivos 3G',
			/*07*/'soundcards'	=>	'placas de som',
			/*08*/'webcams'		=>	'webcams',
			/*09*/'bluetooth'		=>	'dispositivos bluetooth',
			/*10*/'acquisitioncards'		=>	'placas de captura',
			/*11*/'fingerprintreaders'		=>	'leitores de impressão digital',
			/*12*/'ethernetcards'		=>	'placas de rede',
			/*13*/'sdcardreaders'		=>	'leitores de cartão SD',
			/*14*/'modems'		=>	'modems',
			/*15*/'raidadapters'		=>	'adaptadores RAID',
			/*16*/'hostcontrollers'		=>	'controladores de host',
		),		
	);
	
	public static function sanitize($lang = 'en')
	{
		return (in_array($lang,self::$allowed)) ? sanitizeAll($lang) : 'en';
	}
}

class Go
{

	public static function toHardwareType($type)
	{
		return Url::getRoot().Hardware::getControllerFromType($type)."/catalogue/".Lang::$current;
	}

	public static function toHardwareInsert($type)
	{
		return Url::getRoot().Hardware::getControllerFromType($type)."/insert/".Lang::$current;
	}

	//go to the page of one device from the id of that device
	public static function toHardwarePage($idHard = 0)
	{
		$clean['idHard'] = (int)$idHard;
		$urls = getUrlsFromIdHard($clean['idHard']);
		return $urls['urlView'];
	}

}

class MyStrings
{
	
	public static $view = array(

	);
	
	//type => controller
	public static $reverse = array(
		'notebook'			=>	'notebooks',
		'wifi'				=>	'wifi',
		'videocard'			=>	'videocards',
		'printer'			=>	'printers',
		'scanner'			=>	'scanners',
		'3G-card'			=>	'threegcards',
		'soundcard'			=>	'soundcards',
		'webcam'			=>	'webcams',
		'bluetooth'			=>	'bluetooth',
		'acquisition-card'	=>	'acquisitioncards',
		'fingerprint-reader'	=>	'fingerprintreaders',
		'ethernet-card'		=>	'ethernetcards',
		'sd-card-reader'	=>	'sdcardreaders',
		'modem'				=>	'modems',
	);

	public static function getTypes()
	{
		return implode(',',array_keys(self::$reverse));
	}
	
}
