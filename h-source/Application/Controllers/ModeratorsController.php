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

class ModeratorsController extends BaseController
{

	public function __construct($model, $controller, $queryString)
	{
		parent::__construct($model, $controller, $queryString);
		
		$this->model('HistoryModel');
		
		$this->modelName = 'HistoryModel';
		
		$data['title'] = 'moderators page - '.Website::$generalName;
		$this->append($data);
		
		$this->setArgKeys(array('page:forceNat'=>1));
	}
	
	public function actions($lang = 'en')
	{
		$this->shift(1);
		
		Params::$nullQueryValue = 'undef';
		
		$this->s['registered']->check('moderator');
		
		$whereClauseArray = array(
			'gr'	=>	'moderator',
		);
		
		$this->helper('Pages','moderators/actions/'.$this->lang,'page');
		
		$this->m['HistoryModel']->clear()->select()->where($whereClauseArray)->orderBy('id_history desc');
		
		$recordNumber = $this->m['HistoryModel']->rowNumber();
		$page = $this->viewArgs['page'];
		
		$this->m['HistoryModel']->limit = $this->h['Pages']->getLimit($page,$recordNumber,30);
		
		$data['table'] = $this->m['HistoryModel']->send();
		
		$data['pageList'] = $this->h['Pages']->render($page-4,8);
		
		$this->append($data);
		$this->load('index');
		$this->right();
	}

}