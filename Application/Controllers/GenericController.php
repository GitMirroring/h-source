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


class GenericController extends BaseController
{
  ## class methods ##

  private static function LogRequest($that)
  {
    error_log((($_SERVER['REQUEST_METHOD'] === 'GET') ? "[GET]:    " : "[POST]:   to ") .
              $that->m['HardwareModel']->type                                           .
              " from '" . $that->s['registered']->status['user'] . "'"                ) ;
  }

  private static function LogGET($that , $params = array())
  {
    error_log("READ:    "                                                                     .
              " user: "  . $that->s['registered']->status['user']                             .
              " viewed " . $that->controller                                                  .
              ": "       . (isset($params['raw_name']  ) ? $params['raw_name'] : ''   )       .
              " (from "  . (isset($_POST['from_client']) ? "hclient"           : 'web') . ")" .
              " <"       . (isset($_GET['url']         ) ? $_GET['url']        : ''   ) . ">" ) ;
  }

  private static function LogPOST($that )
  {
    $device_type  = $that->m['HardwareModel']->type ;
    $post_params  = var_export($_POST                            , true) ;
    $model_params = var_export($that->m['HardwareModel']->values , true) ;
    $null_fields  = implode(',' , GenericModel::UnusedFields($device_type)) ;
    $params_msg   = $that->m['HardwareModel']->queryResult ? ''  :
                    "\nCREATE:   POST params:  " . $post_params  .
                    "\nCREATE:   model params: " . $model_params ;

    error_log("CREATE:   "                                                                 .
              " user: "   . $that->s['registered']->status['user']                         .
              " insert: " . $that->m['HardwareModel']->values['model']                     .
              " ("        . $that->m['HardwareModel']->lastId . ")"                        .
              " into: "   . $that->controller                                              .
              " ("        . ($that->m['HardwareModel']->queryResult ? 'passed' : 'failed') .
              " - from "  . ((isset($_POST['from_client']) ? "hclient" : 'web'))           .
              ")\n"                                                                        .
              "CREATE:   supplied dummy data for null '$device_type' fields: $null_fields" .
              $params_msg                                                                  ) ;
  }


  ## instance variables ##

	protected $_controllerName = null; //as in the URL
	
	public $orderPopup;


  ## instance methods ##

	public function __construct($model, $controller, $queryString) {

		$this->_topMenuClasses['hardware'] = " class='currentitem ui-btn-active'";
		
		parent::__construct($model, $controller, $queryString);

		$this->model('VendorsModel');
		
		$popup = new Popup();
		$popup->name = gtext('sort by');

		$popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('compatibility'));
		$popValues = array('last-inserted','alphabetically','alphabetically-desc','compatibility');

		switch ($this->controller)
		{
			case 'printers':
				$popup->itemsName = $popNames;
				$popup->itemsValue = $popValues;
				break;
			case 'notebooks':
				$popup->itemsName = $popNames;
				$popup->itemsValue = $popValues;
				break;
			case 'scanners':
				$popup->itemsName = $popNames;
				$popup->itemsValue = $popValues;
				break;
			case 'wifi':
				$popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('wifi works'));
				$popValues = array('last-inserted','alphabetically','alphabetically-desc','wifi-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
				break;
			case 'videocards':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('video card works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','video-card-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'threegcards':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('wifi works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','wifi-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'soundcards':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('sound card works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','sound-card-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'webcams':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('webcam works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','webcam-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'bluetooth':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('bluetooth works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','bluetooth-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'acquisitioncards':
				$popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('compatibility desc'));
                		$popValues = array('last-inserted','alphabetically','alphabetically-desc','compatibility-desc');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'fingerprintreaders':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('fingerprint works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','fingerprint-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'ethernetcards':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('ethernet works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','ethernet-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'sdcardreaders':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('sdcard works'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','sdcard-works');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'modems':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('compatibility desc'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','compatibility-desc');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'raidadapters':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('compatibility desc'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','compatibility-desc');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			case 'hostcontrollers':
                                $popNames = array(gtext('last inserted'),gtext('alphabetically'),gtext('alphabetically desc'),gtext('compatibility desc'));
                                $popValues = array('last-inserted','alphabetically','alphabetically-desc','compatibility-desc');
                                $popup->itemsName = $popNames;
                                $popup->itemsValue = $popValues;
                                break;
			default:
				array_pop($popNames);
				array_pop($popValues);
				$popup->itemsName = $popNames;
				$popup->itemsValue = $popValues;
				break;
		}
		
		$this->orderPopup = $popup;

// 		$data['howToCompileLabel'] = null;
		$data['isApproved'] = true;

		$data['tracksHelpLabel'] = $this->getModule(array('devices',$this->controller,'form','it_tracks_users'));
		$data['howToCompileLabel'] = $this->getModule(array('devices','all','form','how_to_compile'));
		$data['modelNameLabel'] = $this->getModule(array('devices','all','form','model_name_entry_help_label'));
		$data['vendoridProductidLabel'] = $this->getModule(array('devices','not_notebook','form','vendorid_productid_label'));
		$data['descriptionLabel'] = $this->getModule(array('devices','all','form','description_entry_help_label'));
		$data['preventWifiLabel'] = $this->getModule(array('devices','notebook','form','prevent_wifi_label'));
		
		$this->append($data);
	}

	protected function insert($lang = 'en', $token = '')
	{
		$this->shift(2);

		if ( strcmp($this->_updating,'no') !== 0 )
			$this->redirect('/users/login/' . $this->lang) ; // process will exit

		$clean['token'] = sanitizeAlphanum($token);

		$data['descriptionPreview'] = null; //contains the HTML of the preview of the description entry
		
		$data['notice'] = null;
		$data['submission_response'] = 'error';
		
		$spec_link           = $this->getSpecHardLink() ;
		$breadcrumb          = gtext("Insert") ;
		$data['breadcrumbs'] = "$spec_link &raquo; <span class='last_tree_element'>$breadcrumb</span>" ;
		
		$this->s['registered']->checkStatus();
		
		if ($this->s['registered']->status['status'] === 'logged' or Website::$allowAnonymousSubmission === "yes")
		{
			GenericController::LogRequest($this) ;

			// TODO: why is the CSRF token not checked as the other handlers do?
			//       for the sake of simplicity for tests,
			//       the search results "Add this device" links do not pass $token
			//       AFAICT, it is simply the literal string 'token' anyways
// 			if (!$this->s['registered']->checkCsrf($clean['token'])) $this->redirect($this->controller.'/catalogue/'.$this->lang,2,'wrong token..');
// 			if ($this->m['UsersModel']->isBlocked($this->s['registered']->status['id_user'])) $this->redirect('my/home/'.$this->lang,2,'your account has been blocked..');


			/* handle POST */

			if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insertAction']))
			{
				$pci_id      = $this->request->post('pci_id' , '' , 'sanitizeAll') ;
				$interface   = $this->request->post('interface' , 'not-defined' , 'sanitizeAll') ;
				$device_type = $this->m['HardwareModel']->type ;
				$has_model   = $this->checkModel() ;
				$has_distro  = $this->checkDist() ;
				$has_viddid  = $this->checkVendorId($interface) ;

				if ($has_model && $has_distro && $has_viddid)
				{
					// validate/sanitize/normalize incoming params
					if (strcmp($device_type , 'notebook') !== 0)
					{
						$vendor_name = $this->m['VendorsModel']->getName($pci_id,$interface) ;
						$dup_msg     = "<i>" . gtext("VendorID:ProductID") . "</i> "                .
						               gtext("is already present in the database. See here") . ": " .
						               $this->getAlreadyExixtsLink($pci_id)                         ;

						$this->m['HardwareModel']->values['vendor'] = sanitizeAll($vendor_name) ;
						$this->m['HardwareModel']->databaseConditions['insert']['+checkUnique'] = 'pci_id|' . $dup_msg ;
					}

					//insert the new device
					$this->m['HardwareModel']->updateTable('insert');
					if ($this->m['HardwareModel']->queryResult)
					{
						if (strcmp($this->controller,'notebooks') === 0)
						{
							@session_start();
							$_SESSION['notebook_inserted'] = 'yes';
						}

						$data['submission_response'] = 'executed';
					}

					GenericController::LogPOST($this) ;

					$this->viewRedirect($this->m['HardwareModel']->lastId) ; // process will exit

					/* unreachable - process has exited */
				} # end if ($has_model && $has_distro && $has_viddid)
			} # end if ($_SERVER['REQUEST_METHOD'] === 'POST')

			GenericController::LogGET($this) ;


			/* handle GET or invalid POST */

			$data['descriptionPreview'] = $this->getPreview();

			$data['notice'] = $this->m['HardwareModel']->notice;
			
			$data['submitName'] = "insertAction";
			$data['hiddenInput'] = null;

			$data['values'] = $this->m['HardwareModel']->getFormValues('insert','sanitizeHtml');

			$this->append($data);

			// response HTML (web client) or XML (h-client)
			if (!isset($_POST['from_client']))
			{
				$this->load('top_left');
				$this->load('form');
				$this->load('bottom_left');
				$this->right();
			}
			else
			{
				header ("Content-Type:text/xml");
				$this->clean();
				$this->load('xml_response');
			}
		} // 'logged' or Website::$allowAnonymousSubmission
		else
		{
			$this->redirect("/users/login/" . $this->lang       .
			                "?redirect=/"   . $this->controller .
			                "/catalogue/"   . $this->lang       ) ; // process will exit
		}
	}

	public function del($lang = 'en', $token = '')
	{
		header('Content-type: text/html; charset=UTF-8');
		
		$this->shift(2);
		
		$this->clean();
		
		$clean['token'] = sanitizeAlphanum($token);
		
		if ($this->s['registered']->status['status'] === 'logged')
		{
			if (!$this->s['registered']->checkCsrf($clean['token'])) die("wrong token");
			
			if ($this->m['UsersModel']->isBlocked($this->s['registered']->status['id_user'])) die("your account has been blocked");
			
			$clean['id_user'] = (int)$this->s['registered']->status['id_user'];
			$clean['id_hard'] = $this->request->post('id_hard',0,'forceInt');
			
			$this->model("DeletionModel");
			
			$numb = $this->m['DeletionModel']->where(array("id_hard"=>$clean['id_hard'],"created_by"=>$clean['id_user']))->rowNumber();

			if ($numb === 0)
			{
				$id_dup = $this->request->post('id_duplicate',0,'forceInt');
				$object = $this->request->post('object','','sanitizeAll');
				
				if ($id_dup === 0 and strcmp($object,'duplication') === 0)
				{
					echo "you have no specified the device duplicated by this model";
				}
				else
				{
					$this->m['DeletionModel']->setFields('id_hard:forceInt,object,message,id_duplicate:forceInt','sanitizeAll');
					$this->m['DeletionModel']->values['created_by'] = $clean['id_user'];
					
					$this->m['DeletionModel']->updateTable('insert');
					if ($this->m['DeletionModel']->queryResult)
					{
						$hard = new HardwareModel();
						$c = $hard->where(array('id_hard'=>$clean['id_hard'],'ask_for_del'=>'yes'))->rowNumber();
						if ($c < 1)
						{
							$hard->db->update('hardware','ask_for_del',array('yes'),'id_hard='.$clean['id_hard']);
						}
						$data['notice'] = "<div class='executed'>" . gtext("Operation successful") . "</div>\n" ;
					}
					else
					{
						$data['notice'] = gtext("An error has occurred, please try later") . "\n" ;
					}
				}
			}
			else
			{
				$data['notice'] = gtext("You have already asked for the deletion of this device") . "\n" ;
			}
		}
	}
	
	protected function update($lang = 'en', $token = '')
	{
		$this->shift(2);
		
		$clean['token'] = sanitizeAlphanum($token);

		$data['descriptionPreview'] = null; //contains the HTML of the preview of the description entry
		
		$data['notice'] = null;
		$data['submission_response'] = 'error';
		
		$this->s['registered']->checkStatus();
		
		if (isset($_POST['id_hard']))
		{
			//get the id
			$clean['id_hard'] = isset($_POST['id_hard']) ? (int)$_POST['id_hard'] : 0;

			if ($this->s['registered']->status['status'] === 'logged')
			{
				$redirect_path = '/' . $this->controller . '/catalogue/' . $this->lang  ;
				if (!$this->s['registered']->checkCsrf($clean['token']))
					$this->redirect($redirect_path , 2 , 'wrong token') ; // process will exit

				$redirect_path ='/my/home/' . $this->lang ;
				if ($this->m['UsersModel']->isBlocked($this->s['registered']->status['id_user']))
					$this->redirect($redirect_path , 2 , 'your account has been blocked') ; // process will exit

				$redirect_path = '/generic/cleared/' . $this->lang ;
				if ($this->m['HardwareModel']->isCleared($clean['id_hard']))
					$this->redirect($redirect_path) ; // process will exit

				$deleted = $this->m['HardwareModel']->select("hardware.deleted")->where(array("id_hard"=>$clean['id_hard']))->limit(1)->toList('deleted')->send();
				
				if (strcmp($deleted[0],'no') === 0)
				{
					$data['raw_name']    = $this->m['HardwareModel']->getTheModelName($clean['id_hard']) ;
					$data['name']        = encodeUrl($data['raw_name']) ;
					$spec_link           = $this->getSpecHardLink() ;
					$view_link           = $this->getViewLink($clean['id_hard'] , $data['raw_name']) ;
					$data['breadcrumbs'] = "$spec_link &raquo; $view_link &raquo; "                       .
					                       "<span class='last_tree_element'>" . gtext("Edit") . "</span>" ;

					if (isset($_POST['updateAction']))
					{
						$pci_id      = $this->request->post('pci_id' , '' , 'sanitizeAll') ;
						$interface   = $this->request->post('interface' , 'not-defined' , 'sanitizeAll') ;
						$device_type = $this->m['HardwareModel']->type ;
						$has_model   = $this->checkModel() ;
						$has_distro  = $this->checkDist() ;
						$has_viddid  = $this->checkVendorId($interface) ;

						if ($has_model && $has_distro && $has_viddid)
						{
							// validate/sanitize/normalize incoming params
							if (strcmp($device_type , 'notebook') !== 0)
							{
								$this->m['HardwareModel']->values['vendor'] = sanitizeAll($this->m['VendorsModel']->getName($pci_id,$interface));
								$this->m['HardwareModel']->databaseConditions['update']['+checkUniqueCompl'] = 'pci_id|<i>VendorID:ProductID</i> is already present in the database. See here: ' . $this->getAlreadyExixtsLink($pci_id) ;
							}

							//carry out the update database action
							$this->m['HardwareModel']->updateTable('update');

							if ($this->m['HardwareModel']->queryResult)
							{
								$data['submission_response'] = 'executed';
							}

							GenericController::LogPOST($this) ;

							$this->viewRedirect($this->m['HardwareModel']->lastId) ; // process will exit
						}
					}

					$data['descriptionPreview'] = $this->getPreview();
					
					$data['notice'] = $this->m['HardwareModel']->notice;
					
					$data['id_hard'] = $clean['id_hard'];
					$data['submitName'] = "updateAction";
					$data['values'] = $this->m['HardwareModel']->getFormValues('update','sanitizeHtml');
					$data['hiddenInput'] = "<input type='hidden' name='id_hard' value='".$clean['id_hard']."'>\n";

					$this->append($data);

					if (!isset($_POST['from_client']))
					{
						$this->load('top_left');
						$this->load('form');
						$this->load('bottom_left');
						$this->right();
					}
					else
					{
						header ("Content-Type:text/xml");
						$this->clean();
						$this->load('xml_response');
					}
				}
				else
				{
					$redirect_path = '/' . $this->controller . '/catalogue/' . $this->lang ;
					$this->redirect($redirect_path , 2 , 'deleted') ; // process will exit
				}
			}
			else
			{
				$this->redirect("/users/login/" . $this->lang       .
				                "?redirect=/"   . $this->controller .
				                "/view/"        . $this->lang       .
				                "/"             . $clean['id_hard'] ) ; // process will exit
			}
		}
		else
		{
			$redirect_path = '/' . $this->controller . '/catalogue/' . $this->lang ;
			$this->redirect($redirect_path) ; // process will exit
		}
	}

	//get the preview of the description entry
	protected function getPreview()
	{
		if (isset($_POST['previewAction']))
		{
			$this->m['HardwareModel']->result = false;
			return $this->request->post('description','','sanitizeHtml');
		}
		return null;
	}

	protected function checkModel()
	{
		if (array_key_exists('model',$_POST))
		{
			if (strcmp($_POST['model'],"") !== 0)
				return true;
			else
			{
				$this->m['HardwareModel']->result = false;
				$this->m['HardwareModel']->notice .= gtext("The model name was not specified") . "\n" ;
				return false;
			}
		}
		$this->m['HardwareModel']->result = false;
		return false;
	}

	protected function checkDist()
	{
		if (array_key_exists('distribution',$_POST))
		{
			if (strcmp($_POST['distribution'],"") !== 0)
			{
				if (Distributions::check($_POST['distribution']))
				{
					return true;
				}
				else
				{
					$this->m['HardwareModel']->result = false;
					$this->m['HardwareModel']->notice .= gtext("The specified OS Distribution is invalid.") . "\n" ;
					return false;
				}
			}
			else
			{
				$this->m['HardwareModel']->result = false;
				$this->m['HardwareModel']->notice .= gtext("The OS Distribution was not specified.") . "\n" ;
				return false;
			}
		}
		$this->m['HardwareModel']->result = false;
		return false;
	}

	protected function checkVendorId($interface)
	{
		if (strcmp($this->m['HardwareModel']->type,'notebook') === 0) return true;
		
		if (array_key_exists('pci_id',$_POST))
		{
			if (strcmp($_POST['pci_id'],"") !== 0)
			{
				if (preg_match('/^[a-zA-Z0-9]{4}(\:)[a-zA-Z0-9]{4}$/',$_POST['pci_id']))
				{
					if ($this->m['VendorsModel']->check($_POST['pci_id'],$interface))
					{
						return true;
					}
					else
					{
						$notice_html = "<p>" . gtext("The specified vendor/device ID is not in our database.") . "</p>"                                                                                  .
						               "<p>" . gtext("Please ensure that you have selected the appropriate interface (USB, PCI, etc). If you are not sure which to select, try 'not-defined'.") . "</p>" .
						               "<p>" . gtext("If you see this message again, the vendor is still not found. Please open an issue ticket, asking to add your vendor. ")                           .
						               "<a href='" . $this->baseUrl . "/issues/viewall/" . Lang::$current . "'>" . gtext("Open an issue ticket.") . "</a></p>\n"                                         ;
						$this->m['HardwareModel']->result  = false ;
						$this->m['HardwareModel']->notice .= $notice_html ;
						return false ;
					}
				}
				else
				{
					$this->m['HardwareModel']->result = false;
					$this->m['HardwareModel']->notice .= gtext("The VendorID:ProductID is not of the proper format. It must be two sets of four letters and numbers, separated by a colon character (e.g. 1234:ABCD).") . "\n" ;
					return false ;
				}
			}
			else
			{
				$this->m['HardwareModel']->result = false;
				$this->m['HardwareModel']->notice .= gtext("The VendorID:ProductID code was not specified.") . "\n" ;
				return false ;
			}
		}
		$this->m['HardwareModel']->result = false;
		return false;
	}

	protected function viewRedirect($id)
	{
		$clean['id'] = (int)$id;

		if ($this->m['HardwareModel']->queryResult)
		{
			if (!isset($_POST['from_client']))
			{
				$item_name      = encodeUrl($this->m['HardwareModel']->getTheModelName($clean['id']));
				$controller     = $this->controller ;
				$lang           = $this->lang ;
				$id_hard        = $clean['id'] ;
				$path_segments  = array($controller , 'view' , $lang , $id_hard , $item_name) ;
				$state_segments = $this->viewStatus ;
				$redirect_path = Url::createUrl($path_segments) . $state_segments ;

				$this->redirect($redirect_path) ; // process will exit
			}
		}
	}
	
	//load the view files
	protected function loadViewAll($viewName = null)
	{
		$this->load('top_left');
		$viewArray = explode(',',$viewName);
		foreach ($viewArray as $viewFile)
		{
			$this->load($viewFile);
		}
		$this->load('bottom_left');
		$this->right();
	}

	protected function catalogue($lang = 'en')
	{
		$data['title'] = displayName($this->m['HardwareModel']->type) . ' - ' .
		                 Website::$generalName                                ;

		Params::$nullQueryValue = 'undef';
		
		$data['breadcrumbs'] = plural($this->controller) ;

		//look for a string in the model name or in the other_names if the string is different from undef
		if (strcmp($this->viewArgs['search_string'],"undef") !== 0)
		{
			$nWhere = array(
				'OR'	=>	array(
						'model'			=>	"like '%".$this->viewArgs['search_string']."%'",
						'other_names'	=>	"like '%".$this->viewArgs['search_string']."%'",
					),
			);
			$this->mod->aWhere($nWhere);
		}
		
		$this->mod->aWhere(array("deleted"=>"no","cleared"=>"no"));
		
		$this->mod->popupBuild();
		$popup = $this->mod->popupArray;
		$popup['sort-by'] = $this->orderPopup;
		
		$this->helper('Popup',$this->controller.'/catalogue/'.$this->lang,$popup,'inclusive','page');

		$this->h['Popup']->allString = gtext("All");
		
		//create the HTML of the popup
		$data['popup'] = $this->h['Popup']->render();

		if (strcmp($this->controller,'notebooks') === 0)
		{
			$this->mod->popupArray = array();
			$this->mod->morePopups();
			$this->mod->popupBuild();
			$this->h['Popup']->popupArray = $this->mod->popupArray;
			$data['popupMore'] = $this->h['Popup']->render();
		}
		
		$this->mod->orderBy = getOrderByClause($this->viewArgs['sort-by']);
		$recordNumber = $this->mod->rowNumber();

		$data['recordNumber'] = $recordNumber;
		
		//load the Pages helper
		$this->helper('Pages',$this->controller.'/catalogue/'.$this->lang,'page');
		$page = $this->viewArgs['page'];
		//set the limit clause
		$this->mod->limit = $this->h['Pages']->getLimit($page,$recordNumber,10);
		
		$data['table'] = $this->mod->getAll();
// 		echo $this->mod->getQuery();
		
		$data['pageList'] = $this->h['Pages']->render($page-3,7);
		$data['numberOfPages'] = $this->h['Pages']->getNumbOfPages();

		$data['topNotice'] = $this->getModule(array('devices',$this->controller,'catalogue'));

		$data['popupLabel'] = $this->mod->getPopupLabel($this->viewArgs);

		$data["search_string_form_value"] = strcmp($this->viewArgs['search_string'],Params::$nullQueryValue) === 0 ? "" : $this->viewArgs['search_string'];
		
		//set search_string to undef to clean the model name filter
		$temp = $this->viewArgs;
		$temp['page'] = 1;
		$temp['search_string'] = "undef";
		$data['clearViewStatus'] = Url::createUrl($temp);

		$this->append($data);
		
		$this->loadViewAll('catalogue');
	}

	protected function passWhoAskedForDeletion($id_hard)
	{
		$clean['id_hard'] = (int)$id_hard;
		
		$deletion = new DeletionModel();
		$data['deletion'] = $deletion->select()->where(array('id_hard'=>$clean['id_hard']))->send();
		$data['deletionUsers'] = $deletion->getList($data['deletion'],'created_by');

		$this->append($data);
	}

	public function cleared($lang = 'en')
	{
		$data['title']       = gtext("Page Permanently Deleted") . " - " . Website::$generalName ;
		$data['breadcrumbs'] = gtext("Page Permanently Deleted") ;

		$this->append($data);
		
		$this->loadViewAll('cleared');
	}

	protected function view($lang = 'en', $id_hard = 0, $name = null)
	{
		GenericController::LogRequest($this) ;

		$this->shift(3);
		
		//set the history_page to 1 in the viewStatus
		$this->viewArgs['history_page'] = 1;
		$this->buildStatus();
		
		$clean['id_hard'] = (int)$id_hard;
		$data['id_hard'] = $clean['id_hard'];
		$data['raw_name'] = null ;
		$data['name'] = null;
		$data['breadcrumbs'] = null ;
		$data['isDeleted'] = false;

		$data['md_javascript'] = "moderator_dialog(\"devicehide\",\"device\");moderator_dialog(\"deviceshow\",\"device\");moderator_dialog(\"deviceapprove\",\"device_app\");moderator_dialog(\"deviceclear\",\"device_cl\");";

		if ($this->m['HardwareModel']->isCleared($clean['id_hard']))
			$this->redirect('/generic/cleared/' . $this->lang) ; // process will exit

		if ($this->mod->checkType($clean['id_hard']))
		{
			$this->mod->setWhereQueryClause(array("id_hard" => $clean['id_hard']));
			$data['table'] = $this->mod->getAll();
			
			if (count($data['table']) > 0)
			{
				$data['talk_number'] = $this->m['TalkModel']->select('count(*) as numb,id_hard')->where(array('id_hard'=>$clean['id_hard'],'deleted'=>'no'))->rowNumber();

				$data['raw_name']    = $data['table'][0]['hardware']['model'] ;
				$data['name']        =  encodeUrl($data['raw_name']) ;
				$data['title']       = $data['raw_name'] . " - " . Website::$generalName ;
				$data['breadcrumbs'] = $this->getSpecHardLink() . " &raquo; "                             .
				                       "<span class='last_tree_element'>" . $data['raw_name'] . "</span>" ;
				$data['isDeleted'] = $this->m['HardwareModel']->isDeleted($clean['id_hard']);
				$data['isApproved'] = strcmp($data['table'][0]['hardware']['approved'],'yes') === 0 ? true : false;

				$data['tracksHelpTop'] = $this->getModule(array('devices',$this->controller,'page','it_tracks_users'));
				$data['tracksHelpLabel'] = $this->getModule(array('devices',$this->controller,'form','it_tracks_users'));
				
				$this->passWhoAskedForDeletion($clean['id_hard']);
			}

			GenericController::LogGET($this , $data) ;

			$this->append($data);
			
			@session_start();
			$viewFilesList = 'dialog,page,if_page_deleted,moderator_dialog' ;
			if ( isset($_SESSION['notebook_inserted']) and strcmp($this->controller,'notebooks') === 0 )
			{
				$viewFilesList = 'suggest_dialog,' . $viewFilesList ;
				unset($_SESSION['notebook_inserted']);
			}
			$this->loadViewAll($viewFilesList);
		}
		else
		{
// 			$this->redirect($this->_controller.'/'.);
		}
	}

	protected function history($lang = 'en', $id = 0)
	{
		$this->shift(2);

		$clean['id']         = (int)$id ;
		$data['id']          = $clean['id'] ;
		$data['raw_name']    = $this->m['HardwareModel']->getTheModelName($clean['id']) ;
		$data['name']        = encodeUrl($data['raw_name']) ;
		$spec_link           = $this->getSpecHardLink() ;
		$view_link           = $this->getViewLink($clean['id'] , $data['raw_name']) ;
		$data['breadcrumbs'] = "$spec_link &raquo; $view_link &raquo; "                          .
		                       "<span class='last_tree_element'>" . gtext("History") . "</span>" ;
		
		$data['title'] = 'History - ' . Website::$generalName ;

		$data['isDeleted'] = $this->m['HardwareModel']->isDeleted($clean['id']);

		if ($this->m['HardwareModel']->isCleared($clean['id']))
			$this->redirect('/generic/cleared/' . $this->lang) ; // process will exit

		//get the first revision
		$first_rev = $this->m['RevisionsModel']->db->select('revisions','id_rev','id_hard='.$clean['id'],null,'id_rev',1);
		if (count($first_rev) > 0)
		{
			$data['firstRevId'] = $first_rev[0]['revisions']['id_rev'];
		}

		//get the current revision
		$current_rev = $this->m['HardwareModel']->db->select('hardware','update_date,updated_by','id_hard='.$clean['id']);
		
		$this->m['RevisionsModel']->setWhereQueryClause(array('id_hard' => $clean['id']));
		
		//load the Pages helper
		$this->helper('Pages',$this->controller.'/history/'.$this->lang.'/'.$clean['id'],'history_page');
		//get the number of records
		$recordNumber = $this->m['RevisionsModel']->rowNumber();
		$page = $this->viewArgs['history_page'];
		//set the limit clause
		$this->m['RevisionsModel']->limit = $this->h['Pages']->getLimit($page,$recordNumber,20);

		//get the previous revisions
		$prev_revs = $this->m['RevisionsModel']->getFields('update_date,updated_by,id_rev');
		
		$data['pageList'] = $this->h['Pages']->render($page-3,7);
		$data['current_rev'] = $current_rev;
		$data['prev_revs'] = $prev_revs;

		$this->passWhoAskedForDeletion($clean['id']);
		
		$this->append($data);
		$this->loadViewAll('history,if_page_deleted');
	}
	
	protected function revision($lang = 'en', $id_rev = 0)
	{
		$this->shift(2);
		$clean['id_rev'] = (int)$id_rev;
		
		$this->m['RevisionsModel']->setWhereQueryClause(array("id_rev" => $clean['id_rev']));
		$data['table'] = $this->m['RevisionsModel']->getAll();
		
		$data['id_hard'] = 0;
		$data['updated_by'] = null;
		$data['update_date'] = null;
		$data['name'] = null;
		$data['raw_name'] = null ;
		$data['breadcrumbs'] = null ;
		$data['isDeleted'] = false;
		$data['title'] = 'Revision - ' . Website::$generalName ;
		
		if (count($data['table']) > 0)
		{
			$data['id_hard'] = (int)$data['table'][0]['revisions']['id_hard'];

			if ($this->m['HardwareModel']->isCleared($data['id_hard']))
				$this->redirect('/generic/cleared/' . $this->lang) ; // process will exit

			$data['raw_name']    = $this->m['HardwareModel']->getTheModelName($data['id_hard']) ;
			$data['name']        = encodeUrl($data['raw_name']) ;
			$spec_link           = $this->getSpecHardLink() ;
			$view_link           = $this->getViewLink($data['id_hard'] , $data['raw_name']) ;
			$hist_link           = $this->getHistoryLink($data['id_hard']) ;
			$data['breadcrumbs'] = "$spec_link &raquo; $view_link &raquo; $hist_link &raquo; "        .
			                       "<span class='last_tree_element'>" . gtext("Revision") . "</span>" ;

			$data['updated_by'] = $data['table'][0]['revisions']['updated_by'];
			$data['update_date'] = $data['table'][0]['revisions']['update_date'];

			$data['isDeleted'] = $this->m['HardwareModel']->isDeleted($data['id_hard']);
		}
		
		$this->append($data);
		$this->loadViewAll('page');
	}

	protected function differences($lang = 'en', $id_hard = 0, $id_rev = 0)
	{
		$this->shift(3);
		
		$data['title'] = 'Differences - ' . Website::$generalName ;
		
		$clean['id_hard'] = (int)$id_hard;
		$clean['id_rev'] = (int)$id_rev;
		
		$data['id_hard']     = $clean['id_hard'] ;
		$raw_name            = $this->m['HardwareModel']->getTheModelName((int)$data['id_hard']) ;
		$data['name']        = encodeUrl($raw_name) ;
		$spec_link           = $this->getSpecHardLink() ;
		$view_link           = $this->getViewLink($data['id_hard'] , $raw_name) ;
		$hist_link           = $this->getHistoryLink($clean['id_hard']) ;
		$data['breadcrumbs'] = "$spec_link &raquo; $view_link &raquo; $hist_link &raquo; "           .
		                       "<span class='last_tree_element'>" . gtext("Differences") . "</span>" ;

		$data['isDeleted'] = $this->m['HardwareModel']->isDeleted($clean['id_hard']);
		$data['showDiff'] = false;
		
		$diffArray = array();

		if ($this->m['HardwareModel']->isCleared($clean['id_hard']))
			$this->redirect('/generic/cleared/' . $this->lang) ; // process will exit

		if (strcmp($clean['id_hard'],0) !== 0 and strcmp($clean['id_rev'],0) !== 0)
		{
			$this->m['RevisionsModel']->setWhereQueryClause(array('id_hard' => $clean['id_hard'],'id_rev' => '<='.$clean['id_rev']));
			$this->m['RevisionsModel']->limit = 2;
			$revs = $this->m['RevisionsModel']->getAll();
			if (count($first_rev) > 1)
			{
				$newArray = $revs[0]['revisions'];
				$oldArray = $revs[1]['revisions'];
				
				$data['update_new'] = $newArray['update_date'];
				$data['update_old'] = $oldArray['update_date'];
				$data['updated_by'] = $newArray['updated_by'];
				
				$diffArray = $this->mod->getDiffArray($oldArray, $newArray);
				
				$data['showDiff'] = true;
			}
		}
		else if (strcmp($clean['id_hard'],0) !== 0 and strcmp($clean['id_rev'],0) === 0)
		{
			$this->mod->setWhereQueryClause(array('id_hard' => $clean['id_hard']));
			$lastRes = $this->mod->getAll();
			
			if (count($lastRes) > 0)
			{
				$this->m['RevisionsModel']->setWhereQueryClause(array('id_hard' => $clean['id_hard']));
				$this->m['RevisionsModel']->limit = 1;
				$revRes = $this->m['RevisionsModel']->getAll();
				
				if (count($revRes) > 0)
				{
					$newArray = $lastRes[0]['hardware'];
					$oldArray = $revRes[0]['revisions'];
					
					$data['update_new'] = $newArray['update_date'];
					$data['update_old'] = $oldArray['update_date'];
					$data['updated_by'] = $newArray['updated_by'];
				
					$diffArray = $this->mod->getDiffArray($oldArray, $newArray);
					
					$data['showDiff'] = true;
				}
			}
			
		}
		
		$data['fieldsWithBreaks'] = $this->mod->fieldsWithBreaks;
		$data['diffArray'] = $diffArray;
		
		$this->append($data);		
		$this->loadViewAll('differences');
	}

	protected function climb($lang = 'en', $id_rev = 0, $token = '')
	{
		$this->shift(3);

		$data['title'] = gtext("Revert Changes") . " - " . Website::$generalName ;

		$clean['token'] = sanitizeAlphanum($token);
		
		$clean['id_rev'] = (int)$id_rev;
		$clean['id_hard'] = (int)$this->m['RevisionsModel']->getIdHard($clean['id_rev']);

		if ($this->m['HardwareModel']->isCleared($clean['id_hard']))
			$this->redirect('/generic/cleared/' . $this->lang) ; // process will exit

		if ($clean['id_hard'] !== 0)
		{
			$deleted = $this->m['HardwareModel']->select("hardware.deleted")->where(array("id_hard"=>$clean['id_hard']))->limit(1)->toList('deleted')->send();
			
			$data['isDeleted'] = $this->m['HardwareModel']->isDeleted($clean['id_hard']);
			
			$data['id_rev']      = $clean['id_rev'] ;
			$data['id_hard']     = $clean['id_hard'] ;
			$data['raw_name']    = $this->m['HardwareModel']->getTheModelName($clean['id_hard']) ;
			$data['name']        = encodeUrl($data['raw_name']) ;
			$spec_link           = $this->getSpecHardLink() ;
			$view_link           = $this->getViewLink($data['id_hard'],$data['raw_name']) ;
			$hist_link           = $this->getHistoryLink($clean['id_hard']) ;
			$data['breadcrumbs'] = "$spec_link &raquo; $view_link &raquo; $hist_link &raquo; "              .
			                       "<span class='last_tree_element'>" . gtext("Revert Changes") . "</span>" ;

			$data['notice'] = null;
			$this->s['registered']->checkStatus();

			if ($this->s['registered']->status['status'] === 'logged')
			{
				$redirect_path = '/' . $this->controller . '/catalogue/' . $this->lang ;
				if (!$this->s['registered']->checkCsrf($clean['token']))
					$this->redirect($redirect_path , 2 , 'wrong token') ; // process will exit

				$redirect_path = '/my/home/' . $this->lang ;
				if ($this->m['UsersModel']->isBlocked($this->s['registered']->status['id_user']))
					$this->redirect($redirect_path , 2 , 'your account has been blocked') ; // process will exit

				$redirect_path = $this->controller.'/catalogue/'.$this->lang ;
				if ($this->m['HardwareModel']->isDeleted($clean['id_hard']))
					$this->redirect($redirect_path , 2 , 'this device page has been deleted') ; // process will exit

				if (isset($_POST['confirmAction']))
				{
					$this->m['HardwareModel']->makeCurrent($clean['id_rev']);

					$this->viewRedirect($this->m['HardwareModel']->lastId) ; // process will exit

					$data['notice'] = $this->m['HardwareModel']->notice;
				}

				$this->append($data);
				$this->loadViewAll('climb');
			}
			else
			{
				$this->redirect("/users/login/" . $this->lang       .
				                "?redirect=/"   . $this->controller .
				                "/view/"        . $this->lang       .
				                "/"             . $clean['id_hard'] ) ; // process will exit
			}
		}
	}

	protected function talk($lang = 'en', $id_hard = 0, $token = 'token')
	{
		$this->shift(3);
		
		$this->m['TalkModel']->setFields('title,message','sanitizeAll');
		
		$data['title'] = 'Talk - ' . Website::$generalName ;
		
		$clean['token']      = sanitizeAlphanum($token) ;
		$clean['id_hard']    = (int)$id_hard ;
		$data['id_hard']     = $clean['id_hard'] ;
		$data['raw_name']    = $this->m['HardwareModel']->getTheModelName($clean['id_hard']) ;
		$data['name']        = encodeUrl($data['raw_name']) ;
		$spec_link           = $this->getSpecHardLink() ;
		$view_link           = $this->getViewLink($clean['id_hard'] , $data['raw_name']) ;
		$data['breadcrumbs'] = "$spec_link &raquo; $view_link &raquo; "                       .
		                       "<span class='last_tree_element'>" . gtext("Talk") . "</span>" ;

		$data['isDeleted'] = $this->m['HardwareModel']->isDeleted($clean['id_hard']);

		if ($this->m['HardwareModel']->isCleared($clean['id_hard']))
			$this->redirect('/generic/cleared/' . $this->lang) ; // process will exit

		if (isset($_POST['insertAction']))
		{
			if ($this->s['registered']->status['status'] === 'logged')
			{
				$redirect_path = '/' . $this->controller . '/catalogue/' . $this->lang ;
				if (!$this->s['registered']->checkCsrf($clean['token']))
					$this->redirect($redirect_path , 2 , 'wrong token') ; // process will exit

				$redirect_path = '/my/home/' . $this->lang ;
				if ($this->m['UsersModel']->isBlocked($this->s['registered']->status['id_user']))
					$this->redirect($redirect_path , 2 , 'your account has been blocked') ; // process will exit

				$redirect_path = $this->controller . '/catalogue/' . $this->lang ;
				if ($this->m['HardwareModel']->isDeleted($clean['id_hard']))
					$this->redirect($redirect_path , 2 , 'this device page has been deleted') ; // process will exit

				$this->m['TalkModel']->values['created_by'] = $this->s['registered']->status['id_user'];
				$this->m['TalkModel']->values['id_hard'] = $clean['id_hard'];

				$this->m['TalkModel']->updateTable('insert');
			}
		}

		//if preview
		if (isset($_POST['previewAction']))
		{
			if ($this->s['registered']->status['status'] === 'logged')
			{
				$redirect_path = $this->controller . '/catalogue/' . $this->lang ;
				if (!$this->s['registered']->checkCsrf($clean['token']))
					$this->redirect($redirect_path , 2 , 'wrong token') ; // process will exit

				$data['preview_message'] = $this->request->post('message','','sanitizeHtml');
				$this->m['TalkModel']->result = false;
			}
		}
		
		$data['table'] = $this->m['TalkModel']->select()->where(array('id_hard'=>$clean['id_hard']))->orderBy('id_talk')->send();
		
		$data['values'] = $this->m['TalkModel']->getFormValues('insert','sanitizeHtml');
		$data['notice'] = $this->m['TalkModel']->notice;
		
		// javascript for moderator
		$data['md_javascript'] = "moderator_dialog(\"hide\",\"talk\");moderator_dialog(\"show\",\"talk\");";
		$data['go_to'] = $this->currPage."/".$this->lang."/".$clean['id_hard'];

		$this->passWhoAskedForDeletion($clean['id_hard']);
		
		$this->append($data);
		$this->loadViewAll('talk,if_page_deleted,moderator_dialog');
	}

	//get the link to the device page from vendorid:productid code
	protected function getAlreadyExixtsLink($code)
	{
		$hw = new HardwareModel();
		$info = $hw->getModelByCode($code);

		if ($info)
		{
			return $this->getViewLink($info['id_hard'],$info['model'],Hardware::getControllerFromType($info['type']));
		}
		return '';
	}

	protected function getViewLink($id , $raw_name , $controller = null)
	{
		$controller   = $controller ?? $this->controller ;
		$encoded_name = encodeUrl($raw_name) ;
		$view_url     = "/$controller/view/" . $this->lang . "/$id/$encoded_name" . $this->viewStatus ;

		return "<a href='$view_url'>$raw_name</a>" ;
	}

	protected function getHistoryLink($id)
	{
		return "<a href='".$this->baseUrl.'/'.$this->controller.'/history/'.$this->lang.'/'.$id.'/'.$this->viewStatus."'>".gtext("History")."</a>";
	}

	protected function getSpecHardLink()
	{
		return "<a href='".$this->baseUrl.'/'.$this->controller.'/catalogue/'.$this->lang.$this->viewStatus."'>".plural($this->controller)."</a>";
	}

	protected function goToLoginForm()
	{
		if ($this->querySanitized)
		{
			$this->redirect("/users/login/" . $this->lang       .
			                "?redirect=/"   . $this->controller .
			                "/"             . $this->action     .
			                Url::createUrl($this->_queryString) ) ; // process will exit
		}
		else
		{
			$this->redirect("/users/login/"         . $this->lang                        .
			                "?redirect=/home/index" . Url::createUrl($this->_queryString)) ; // process will exit
		}
	}
}
