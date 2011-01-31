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

			<?php if (!$flag) { ?>
				<?php echo $notice;?>
				<div>
					<a href="<?php echo $this->baseUrl."/search/form/$lang";?>">back</a>
				</div>
			<?php } ?>
			
			<?php foreach ($table as $row) { ?>
			<div class="lspci_item_found">
				<div class="lspci_item_found_model">
					<?php echo $row['hardware']['model'];?>
				</div>
				<div class="lspci_item_found_compat">
				<?php
				switch ($row['hardware']['type'])
				{
					case 'wifi':
						echo gtext("does it work with free software?"). " <b>".$row['hardware']['wifi_works']."</b>";
						break;
					case 'videocard':
						echo gtext("does it work with free software?"). " <b>".gtext(Videocard::$videoReverse[$row['hardware']['video_card_works']])."</b>";
						break;
					case 'soundcard':
						echo gtext("does it work with free software?"). " <b>".$row['hardware']['sound_card_works']."</b>";
						break;
				}
				?>
				</div>
			</div>
			<?php } ?>
			
		</div>

	</div>
