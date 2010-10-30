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

class HomeController extends BaseController
{

	public function __construct($model, $controller, $queryString)
	{
   
		$this->_topMenuClasses['home'] = " class='currentitem'";
		
		parent::__construct($model, $controller, $queryString);
		
		$data['title'] = 'home - '.Website::$generalName;
		$this->append($data);
	}
	
	public function index($lang = 'en')
	{
// 		get the news container
		$this->m['BoxesModel']->setWhereQueryClause(array('title'=>'home_news'));
		$boxes = $this->m['BoxesModel']->getAll('boxes');

		if (count($boxes) > 0)
		{
			$xml = htmlspecialchars_decode($boxes[0]['boxes']['message'],ENT_QUOTES);

			$box_news = new BoxParser($xml);
			$data['htmlNewsBox'] = $box_news->render();
		}
		else
		{
			$data['htmlNewsBox'] = null;
		}
		
		$this->append($data);
		$this->cleverLoad('left');
		$this->right($lang);
	}
	
}