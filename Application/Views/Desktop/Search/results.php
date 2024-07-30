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

	<div id="left">
		
		<div class="position_tree_box">
			<a href="<?php echo $this->baseUrl."/home/index/$lang";?>">Home</a> &raquo; <a href="<?php echo $this->baseUrl."/search/form/$lang";?>"><?php echo gtext('Search form');?></a> &raquo; <?php echo gtext('Results of the search');?>
		</div>
		
		<div class="notebook_view_title">
			<?php echo gtext("Results of the search");?>:
		</div>
			
		<div class="search_form">
			<?php
			$count = 0;
			foreach ($table as $row) {
			$count++;
			?>
			
			<div class="search_result_item">
				<div class="first_level">
					<div class="search_result_item_left"><?php echo gtext("model");?>:</div>
					<div class="search_result_item_right"><b><a href="<?php echo $this->baseUrl."/".Hardware::getControllerFromType($row['hardware']['type'])."/view/$lang/".$row['hardware']['id_hard']."/".encodeUrl($row['hardware']['model']);?>"><?php echo $row['hardware']['model'];?></a></b></div>
				</div>
				<?php if ( strcmp($row['hardware']['other_names'],'') !== 0 ) { ?>
				<div class="first_level">
					<div class="search_result_item_left"><?php echo gtext("possible other names of the device");?>:</div>
					<div class="search_result_item_right"><b><?php echo nl2br($row['hardware']['other_names']);?></b></div>
				</div>
				<?php } ?>
				<div class="first_level">
					<div class="search_result_item_left"><?php echo gtext("device type");?>:</div>
					<div class="search_result_item_right"><b><?php echo $row['hardware']['type'];?></b></div>
				</div>
				<div class="first_level">
					<div class="search_result_item_left"><?php echo gtext("year of commercialization");?>:</div>
					<div class="search_result_item_right"><b><?php echo $row['hardware']['comm_year'];?></b></div>
				</div>
			</div>
			<?php } ?>

			<?php if ($count === 0) { ?>
				<?php
					$is_by_pciid = strcmp($this->action , 'bypciid') === 0 ;
					$none_a_msg  = gtext("There are no devices in the database with the vendorid:productid code specified by you.") ;
					$insert_msg  = gtext("Would you like to add it to the database?") ;
					$insert_img  = Hardware::getIconFromType($type) ;
					$none_b_msg  = gtext("No devices found") ;
				?>

				<?php if ($is_by_pciid) { ?>
					<div class="lspci_item_not_found">
					<?php echo $none_a_msg ; ?>
						<div class="lspci_item_not_found_inner"><?php echo $insert_msg ; ?></div>
						<ul class="insert_suggestion_list">
							<?php foreach ($stat as $type => $number) { ?>
								<?php
									$link_url = $this->baseUrl . "/"                   .
									            Hardware::getControllerFromType($type) .
									            "/insert/$lang/$token"                 ;

									echo "<li><img align='top' class='catalogue_item_icon' src='$insert_img'>" ;
									echo "<a href='$link_url'>Add this device</a></li>" ;
								?>
							<?php } ?>
						</ul>
					</div>
				<?php } else { ?>
					<div class="search_result_item"><?php echo $none_b_msg . '.' ; ?></div>
				<?php } ?>
			<?php } ?>
		</div>
		
		<?php if (strcmp($recordNumber,0) !== 0) { ?>
		<div class="history_page_list">
			<?php echo gtext("page list");?>: <?php echo $pageList;?>
		</div>
		<?php } ?>
		
	</div>
