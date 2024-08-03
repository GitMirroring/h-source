<?php

// h-source, a web software to build a community of people that want to share their hardware information.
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


class ImageController extends Controller {
	public function captcha()
	{
		session_start();
		
		$params = array(
			'fontPath'	=> 	ROOT.'/External/Fonts/FreeFont/FreeMono.ttf',
			'boxHeight'	=>	100,
			'boxWidth'	=>	200,
			'undulation'=>	true,
			'align'		=>	false
		);
		
		$captcha = new Image_Gd_Captcha($params);
		$captcha->render();
	}

	# serves a pill image with text overlaid
	# the text is specified via URL query param: 'text'
	public function badge()
	{
		$text     = $this->request->get('text' , '' , 'sanitizeAll') ;
		$img      = imagecreatefrompng('Public/Img/badge.png') ;
		$img_w    = imagesx($img) ;
		$text_w   = strlen($text) * 12 ;
		$offset_x = 48 ;
		$font     = 5 ;
		$color    = imagecolorallocate($img , 0 , 0 , 0) ;
		$x        = $offset_x + (($img_w - $offset_x - $text_w) / 2.0) ;
		$y        = 5 ;

		header('Content-Type: image/png') ;
		imagestring($img , $font , $x , $y , $text , $color) ;
		imagepng($img) ;
		imagedestroy($img) ;
	}
}
