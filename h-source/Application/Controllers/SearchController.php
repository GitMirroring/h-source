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

class SearchController extends BaseController
{

	public function __construct($model, $controller, $queryString)
	{
		
		$this->_topMenuClasses['search'] = " class='currentitem'";
		
		parent::__construct($model, $controller, $queryString);
		
		$this->model('HardwareModel');
		
		$data['title'] = 'search - '.Website::$generalName;
		$this->append($data);
	}
	
	public function form($lang = 'en')
	{
		$this->cleverLoad('form');
		$this->right();
	}

	public function results($lang = 'en')
	{
		Params::$nullQueryValue = 'undef';
		
		$argKeys = array(
			'page:forceNat'					=>	1,
			'action:sanitizeAlphanum'		=>	'search',
			'type:sanitizeString'			=>	'notebook',
			'model:sanitizeString'			=>	'undef',
		);

		$this->setArgKeys($argKeys);
		
		$this->shift(1);
		
		if (strcmp($this->viewArgs['action'],'search') === 0)
		{		
			Params::$whereClauseSymbolArray = array('like');
			
			$whereClause = array(
				'type'		=>	$this->viewArgs['type'],
				'model'		=>	"like '%".$this->viewArgs['model']."%'",
				'-deleted'	=>	"no",
			);

			$recordNumber =  $this->m['HardwareModel']->clear()->where($whereClause)->orderBy("id_hard desc")->rowNumber();
			
			$data['recordNumber'] = $recordNumber;
			
			//load the Pages helper
			$this->helper('Pages',$this->controller.'/results/'.$this->lang,'page');
			$page = $this->viewArgs['page'];
			//set the limit clause
			$limit = $this->h['Pages']->getLimit($page,$recordNumber,10);
			
			$data['table'] = $this->m['HardwareModel']->clear()->select('id_hard,model,type,comm_year')->where($whereClause)->limit($limit)->orderBy("id_hard desc")->send();
// 			echo $this->m['HardwareModel']->getQuery();
			
			$data['pageList'] = $this->h['Pages']->render($page-3,7);
			
			$this->append($data);
			$this->cleverLoad('results');
			$this->right();
		}
		
	}

	public function pciid($lang = 'en')
	{
		if (isset($_POST['pciid']))
		{
			$clean['pciid'] = $this->request->post('pciid','','sanitizePciid');
			$data['table'] = $this->m['HardwareModel']->clear()->select()->where(array('pci_id'=>$clean['pciid']))->send();
			$data['recordNumber'] = 0;
			
			$this->append($data);
			$this->cleverLoad('results');
			$this->right();
		}
	}

	public function lspci($lang = 'en')
	{
		if (isset($_POST['lspci']))
		{
// 			$clean['pciid'] = $this->request->post('lspci','','sanitizePciid');
// 			$data['table'] = $this->m['HardwareModel']->clear()->select()->where(array('pci_id'=>$clean['pciid']))->send();
// 			$data['recordNumber'] = 0;
// 
// 			$this->append($data);
// 			$this->cleverLoad('results');
// 			$this->right();
		}
	}
}