<?php if (!defined('EG')) die('Direct access not allowed!'); ?>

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
?>

	<?php if (!$isDeleted or $isadmin) { ?>
	
		<?php
		$tableName = (strcmp($this->action,'view') === 0) ? 'hardware' : 'revisions';
		$displayClass = ($isDeleted) ? 'display_none' : null;
		?>
		
		<?php foreach ($table as $item) { ?>
		<div class="notebooks_viewall <?php echo $displayClass;?>">
		
			<!--if revision-->
			<?php if (strcmp($this->action,'revision') === 0) { ?>
			<div class="revision_alert">
				<?php echo gtext("This is an old revision of this page, as edited by");?> <b><?php echo $u->getLinkToUserFromId($updated_by);?></b> <?php echo gtext('at');?> <b><?php echo smartDate($update_date); ?></b>. <?php echo gtext("It may differ significantly from the");?> <a href="<?php echo $this->baseUrl."/".$this->controller."/view/$lang/$id_hard/".$name.$this->viewStatus;?>"><?php echo gtext("Current revision");?></a>.
			</div>
			<?php } ?>

			<?php if ( strcmp($item[$tableName]['it_tracks_users'],'yes') === 0 ) { ?>
			<?php echo $tracksHelpTop;?>
			<?php } ?>
			
			<div class="notebook_model">
				<img align="top" class="catalogue_item_icon" src="<?php echo Hardware::getIconFromType($item[$tableName]['type']);?>"> <span class="span_model_name"><?php echo gtext("model");?>: <b><?php echo $item[$tableName]['model'];?></b><span class="model_id">(<?php echo gtext("model id");?>: <?php echo $id_hard;?>)</span></span>
				<?php if (strcmp($islogged,'yes') === 0 and  strcmp($this->action,'view') === 0) { ?>
				<span class="ask_for_removal_class"><a class="ask_for_removal_class_link" href="<?php echo $this->baseUrl;?>">ask for removal</a></span>
				<?php } ?>
			</div>

			<?php if ( strcmp($item[$tableName]['other_names'],'') !== 0 ) { ?>
			<div class="notebook_vendor">
				<div class="inner_label"><?php echo gtext("possible other names of the device");?>:</div>
				<div class="inner_value"><?php echo nl2br($item[$tableName]['other_names']);?></div>
			</div>
			<?php } ?>

			<div class="notebook_vendor">
				<div class="inner_label"><?php echo gtext("vendor");?>:</div>
				<div class="inner_value"><b><?php echo betterVendor($item[$tableName]['vendor']);?></b></div>
			</div>

			<?php if (in_array($this->controller , GenericModel::SUBTYPE_DEVICES)) { ?>
			<div class="notebook_vendor">
				<div class="inner_label"><?php echo gtext("subtype");?> (<?php echo $subtypeHelpLabel;?>):</div>
				<div class="inner_value"><b><?php echo translate_and_gtext($item[$tableName]['subtype']);?></b></div>
			</div>
			<?php } ?>
			
			<div class="notebook_vendor">
				<div class="inner_label"><?php echo gtext("VendorID:ProductID code of the device");?>:</div>
				<div class="inner_value"><b><?php echo $item[$tableName]['pci_id'];?></b></div>
			</div>
			
			<div class="notebook_vendor">
				<div class="inner_label"><?php echo gtext("year of commercialization");?>:</div>
				<div class="inner_value"><b><?php echo gtext($item[$tableName]['comm_year']);?></b></div>
			</div>

			<div class="notebook_vendor">
				<div class="inner_label"><?php echo gtext("interface");?>:</div>
				<div class="inner_value"><b><?php echo gtext(translate($item[$tableName]['interface']));?></b></div>
			</div>
			
			<div class="model_tested_on">
				<div class="inner_label"><?php echo gtext("tested on");?>:</div>
				<div class="inner_value"><b><?php echo Distributions::getName($item[$tableName]['distribution']);?></b></div>
			</div>
			
			<div class="notebook_kernel">
				<div class="inner_label"><?php echo gtext("tested with the following kernel libre");?>:</div>
				<div class="inner_value"><b><?php echo implode("<br />",explode(',',$item[$tableName]['kernel']));?></b></div>
			</div>
			
			<div class="notebook_compatibility">
				<?php
					$is_libre_boolean = (! in_array($this->controller , GenericModel::COMPOUND_DEVICES)) ? 1 : 0 ;
					$is_libre_label   = ($is_libre_boolean)                             ?
					                    gtext("how does it work with free software?")   :
					                    gtext("compatibility with free software") . ":" ;
					$is_libre_value   = gtext(translate($item[$tableName][$worksField])) ;
					$link_url         = "/wiki/page/$lang/Compatibility-classes#" .
					                    ucfirst($this->controller)                ;
					$img_url          = "//Public/Img/Acun/help_hint.png" ;

					echo "<div class='inner_label'>$is_libre_label</div>"   .
					     "<div class='inner_value'> <b>$is_libre_value</b>" ;
					if (! $is_libre_boolean)
						echo "<a class='open_help_window' href='$link_url' "           .
						     "target='blank' title='compatibility help page'> "        .
						     "<img class='top_left_images_help' src='$img_url' /></a>" ;
					echo "</div>" ;
				?>
			</div>

			<?php if (strcmp($this->controller,'printers') === 0 ) { ?>
			<div class="notebook_kernel">
				<div class="inner_label"><?php echo gtext("does it adopt any techniques to track users?");?><div class="box_module_label"><?php echo $tracksHelpLabel;?></div></div>
				<div class="inner_value"><b><?php echo gtext($item[$tableName]['it_tracks_users']);?></b></div>
			</div>
			<?php } ?>
			
			<div class="notebook_kernel">
				<div class="inner_label"><?php echo gtext("free driver used");?>:</div>
				<div class="inner_value"><b><?php echo $item[$tableName]['driver'];?></b></div>
			</div>
			
			<div class="notebook_description">
				<div class="notebook_description_label"><?php echo gtext("Description");?>:</div>
				<div class="notebook_description_value"><?php echo decodeWikiText($item[$tableName]['description']);?></div>
			</div>
			
		</div>
		<?php } ?>
		
	<?php } ?>
