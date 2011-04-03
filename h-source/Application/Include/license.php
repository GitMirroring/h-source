<?php

// h-source, a web software to build a community of people that want to share their hardware information.
// Copyright (C) 2010  Antonio Gallo (h-source-copyright.txt)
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

class License
{

	//license notice that does appear at the bottom of each hardware and wiki page
	public static $bottom = array(
		'en'	=>	"The contents of this page are in the Public Domain. (see the <a href='http://creativecommons.org/publicdomain/zero/1.0/'>CC0 page</a> for detailed information). Anyone is free to copy, modify, publish, use, sell, or distribute the text for any purpose, commercial or non-commercial, and by any means.",
		'it'	=>	"Il contenuti di questa pagina sono di Pubblico Dominio. (leggi la <a href='http://creativecommons.org/publicdomain/zero/1.0/deed.it'>pagina CC0</a> per informazioni dettagliate). Chiunque è libero di copiare, modificare, pubblicare, usare, vendere, o distribuire tale contenuto per qualsiasi fine, commerciale o non commerciale, e con ogni mezzo.",
	);

	//license notice that does appear inside the xml download page
	public static $insideXml = array(
		'en'	=>	"The contents of this page are in the Public Domain. (see the CC0 page at http://creativecommons.org/publicdomain/zero/1.0/ for detailed information). Anyone is free to copy, modify, publish, use, sell, or distribute the text for any purpose, commercial or non-commercial, and by any means.",
		'it'	=>	"Il contenuti di questa pagina sono di Pubblico Dominio. (leggi la pagina CC0 all'indirizzo 'http://creativecommons.org/publicdomain/zero/1.0/deed.it' per informazioni dettagliate). Chiunque è libero di copiare, modificare, pubblicare, usare, vendere, o distribuire tale contenuto per qualsiasi fine, commerciale o non commerciale, e con ogni mezzo.",
	);

	//license notice that does appear before the submission of each hardware and wiki page
	public static $submissionNotice = array(
		'en'	=>	"Any text submitted by you will be put in the Public Domain (see the <a href='http://creativecommons.org/publicdomain/zero/1.0/'>CC0 page</a> for detailed information).",
		'it'	=>	"Ogni testo da te inviato diventerà di Pubblico Dominio. (leggi la <a href='http://creativecommons.org/publicdomain/zero/1.0/deed.it'>pagina CC0</a> per informazioni dettagliate).",
	);

	//get the bottom notice
	public static function getBottom()
	{
		if (array_key_exists(Lang::$current,self::$bottom))
		{
			return self::$bottom[Lang::$current];
		}
		else
		{
			return self::$bottom['en'];
		}
	}

	//get the submission notice
	public static function getSubmissionNotice()
	{
		if (array_key_exists(Lang::$current,self::$submissionNotice))
		{
			return self::$submissionNotice[Lang::$current];
		}
		else
		{
			return self::$submissionNotice['en'];
		}
	}

	//get the license notice insidethe xml download page
	public static function getInsideXml()
	{
		if (array_key_exists(Lang::$current,self::$insideXml))
		{
			return self::$insideXml[Lang::$current];
		}
		else
		{
			return self::$insideXml['en'];
		}
	}
	
}