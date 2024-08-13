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


	<?php
		$controller_singular = ucwords(singular($this->controller)) ;
		$controller_plural   = ucwords(plural  ($this->controller)) ;
	?>

	<div id="left">
	
		<div class="position_tree_box">
		<?php
			$home_link    = "<a href='/home/index/$lang'>" . gtext("Home") . "</a>" ;
			$catalog_link = "<a href='/hardware/catalogue/$lang'>" . gtext("Hardware") . "</a>" ;

			echo "$home_link &raquo; $catalog_link &raquo; $breadcrumbs" ;
		?>
		</div>
	
		<?php if (strcmp($this->action,'view') === 0) { ?>

			<!--delete the page-->
			<?php if ($isadmin) { ?>
			<div class="moderator_box_deleted clear_right">
				<?php if ($isDeleted) { ?>
				
					<?php if ($isApproved) { ?>
					
						<?php echo gtext('This device page has been hidden'); ?>

						<a id="<?php echo $id_hard;?>" class="deviceshow_device block_general" href="<?php echo $this->baseUrl."/home/index/$lang";?>"><img src="<?php echo $this->baseUrl;?>/Public/Img/Crystal/button_ok.png"><?php echo gtext('restore the device page'); ?></a>
						
					<?php } else { ?>
					
						<?php echo gtext("This device page has not been approved yet");?>

						<a id="<?php echo $id_hard;?>" class="deviceapprove_device_app block_general" href="<?php echo $this->baseUrl."/home/index/$lang";?>"><img src="<?php echo $this->baseUrl;?>/Public/Img/Crystal/button_ok.png"><?php echo gtext('approve the device page'); ?></a>
						
					<?php } ?>

				<?php } else {	?>

					<a id="<?php echo $id_hard;?>" class="devicehide_device block_general" href="<?php echo $this->baseUrl."/home/index/$lang";?>"><img src="<?php echo $this->baseUrl;?>/Public/Img/Crystal/button_cancel.png"><?php echo gtext('hide the device page'); ?></a>

				<?php } ?>

				<a id="<?php echo $id_hard;?>" class="deviceclear_device_cl block_general" href="<?php echo $this->baseUrl."/home/index/$lang";?>"><img src="<?php echo $this->baseUrl;?>/Public/Img/Crystal/clear.png"><?php echo gtext('permanently delete the device page'); ?></a>
				
				<!--view details-->
				<div class="show_hidden_box_ext">
					<div class="md_type">device</div>
					<?php if ($isDeleted) { ?>
					<a class="hidden_message_view_page" href="<?php echo $this->baseUrl."/home/index/$lang";?>"><?php echo gtext("see the page");?></a> |
					<?php } ?>
					<a id="<?php echo $id_hard;?>" class="hidden_message_view_details" href="<?php echo $this->baseUrl."/home/index/$lang";?>">view details</a>
					<div class="details_of_hidden_message">
						<div class="moderation_details_box"></div>
					</div>
				</div>
				
			</div>
			<?php } ?>
			
			<div class="notebook_view_title">
				<?php echo $controller_singular . " <b>$raw_name</b>" ; ?>
			</div>
			
			<div class="notebook_insert_link">
				<div class="view_page_back_button">
					<a id="back-a" title="Back to the list of <?php echo plural($this->controller);?>" href="<?php echo $this->baseUrl."/".$this->controller."/catalogue/$lang".$this->viewStatus;?>"><img class="top_left_images" src="<?php echo $this->baseUrl;?>/Public/Img/back-60.png"></a>
				</div>

				<?php if (!$isDeleted) { ?>
				<div class="view_page_talk_button">
					<a id="talk-a" title="talk page" href="<?php echo $this->baseUrl."/".$this->controller."/talk/$lang/$id_hard/$token".$this->viewStatus;?>"><img class="top_left_note_image" src="<?php echo $this->baseUrl;?>/Public/Img/talk-60.png"></a>
				</div>
				
				<div class="view_page_history_button">
					<a id="history-a" title="history page" href="<?php echo $this->baseUrl."/".$this->controller."/history/$lang/$id_hard".$this->viewStatus;?>"><img class="top_left_note_image" src="<?php echo $this->baseUrl;?>/Public/Img/history-60.png"></a>
				</div>

				<div class="view_page_update_button">
					<form action="<?php echo $this->baseUrl."/".$this->controller."/update/$lang/$token".$this->viewStatus;?>" method="POST">
						<input id="edit-input" title="edit page" class="update_submit_class" type="image" src="<?php echo $this->baseUrl;?>/Public/Img/edit-60.png" value="xedit">
						<input type="hidden" name="id_hard" value="<?php echo $id_hard;?>">
					</form>
				</div>
				<?php } ?>
			</div>

			<?php if (!$isDeleted) { ?>
			<div class="talk_numb_ext">
			<?php
				$link_url  = "/" . $this->controller . "/talk/$lang/$id_hard/$token" . $this->viewStatus ;
				$link_text = gtext("talk messages") . ": $talk_number" ;

				echo "<a id='talk-n-a' href='$link_url'>$link_text</a>" ;
			?>
			</div>
			<?php } ?>
		
		<?php } else if (strcmp($this->action,'catalogue') === 0) { ?>
		
			<div class="notebook_view_title">
				<?php echo gtext("List of");?> <b><?php echo plural($this->controller);?></b>
			</div>
		
			<div class="notebook_insert_link">
				<?php
					$link_url = "/" . $this->controller . "/insert/$lang/$token" . $this->viewStatus ;
					$img_url  = "/Public/Img/new-60.png" ;

					echo "<a id='new-a' title='Insert a new $controller_singular' href='$link_url'>" .
				       "<img class='top_left_images' src='$img_url'></a>"                          ;
				?>
			</div>

			<?php echo $topNotice;?>
		
		<?php } else if (strcmp($this->action,'history') === 0) { ?>
		
			<div class="notebook_view_title">
				<?php echo gtext("History") . " - $controller_singular <b>$raw_name</b>" ; ?>
			</div>
			
			<div class="notebook_insert_link">
				<?php
					$link_url = "/" . $this->controller . "/view/$lang/$id/$name" . $this->viewStatus ;
					$img_url  = "/Public/Img/back-60.png" ;

					echo "<a id='back-a' href='$link_url' "                                      .
					     "title='Back to the specifications of the $controller_singular $name'>" .
					     "<img class='top_left_images' src='$img_url'></a>"                      ;
				?>
			</div>
		
		<?php } else if (strcmp($this->action,'differences') === 0) { ?>

			<?php if ($showDiff === true) { ?>
			<div class="notebook_view_title">
			<?php
				echo gtext("Differences between the revision of")                     .
				     " <b>" . smartDate($update_new) . "</b> (" . gtext("created by") .
				     " <b>" . getLinkToUser($u->getUser($updated_by)) . "</b>) "      .
				     gtext("and the revision of")                                     .
				     " <b>" . smartDate($update_old) . "</b> "                        ;
			?>
			</div>
			<?php } ?>
		
			<div class="notebook_insert_link">
			<?php
				$back_title = gtext("Back to the history of the") . " $controller_singular" ;
				$link_url   = "/" . $this->controller . "/history/$lang/$id_hard" . $this->viewStatus ;
				$img_url    = "/Public/Img/back-60.png" ;

				echo "<a id='back-a' title='$link_title $name' href='$back_url'>" .
				     "<img class='top_left_images' src='$img_url'></a>"           ;
			?>
			</div>
	
		<?php } else if (strcmp($this->action,'climb') === 0) { ?>

			<div class="notebook_view_title">
				<?php echo gtext("Restore this revision of the") . " " .
				           $controller_singular . "<b>$raw_name</b>"   ; ?>
			</div>
			
			<div class="notebook_insert_link">
				<?php
					$back_title = gtext("Back to the history of the") . " $controller_singular $name" ;
					$back_url   = "/" . $this->controller . "/history/$lang/$id_hard" . $this->viewStatus ;
					$img_url    = "/Public/Img/back-60.png" ;

					echo "<a id='back-a' title='$back_title' href='$back_url'>" .
					     "<img class='top_left_images' src='$img_url'></a>"     ;
				?>
			</div>

		<?php } else if (strcmp($this->action,'revision') === 0) { ?>

			<div class="notebook_view_title">
				<?php echo gtext("Revision") . " - $controller_singular <b>$raw_name</b>" ; ?>
			</div>

			<div class="notebook_insert_link">
				<?php
					$link_title = text("Back to the history of the") . " $controller_singular $name" ;
					$back_url   = "/" . $this->controller . "/history/$lang/$id_hard" . $this->viewStatus ;
					$img_url    = "/Public/Img/back-60.png" ;

					echo "<a id='back-a' title='$link_title' href='$back_url'>" .
					     "<img class='top_left_images' src='$img_url'></a>"     ;
				?>
			</div>
		
		<?php } else if (strcmp($this->action,'insert') === 0) { ?>

			<div class="notebook_view_title">
				<?php echo gtext("Insert") . " - $controller_singular" ; ?>
			</div>

			<div class="notebook_insert_link">
				<?php
					$link_url = "/" . $this->controller . "/catalogue/$lang" . $this->viewStatus ;
					$img_url  = "/Public/Img/back-60.png" ;

					echo "<a id='back-a' href='' "                          .
					     "title='Back to the list of $controller_plural'>"  .
					     "<img class='top_left_images' src='$img_url'></a>" ;
				?>
			</div>
		
		<?php } else if (strcmp($this->action,'update') === 0) { ?>

			<div class="notebook_view_title">
				<?php echo gtext("Edit") . " - $controller_singular <b>$raw_name</b>" ; ?>
			</div>
			
			<div class="notebook_insert_link">
				<?php
					$link_url = "/" . $this->controller . "/view/$lang/$id_hard/$name" . $this->viewStatus ;
					$img_url  = "/Public/Img/back-60.png" ;

					echo "<a id='back-a' href='$link_url' "                         .
					     "title='Back to the $controller_singular specifications>'" .
					     "<img class='top_left_images' src='$img_url'></a>"         ;
				?>
			</div>

		<?php } else if (strcmp($this->action,'talk') === 0) { ?>

			<div class="notebook_view_title">
				<?php echo gtext("Talk") . " - $controller_singular <b>$raw_name</b>" ; ?>
			</div>

			<div class="notebook_insert_link">
				<?php
					$link_url = "/" . $this->controller . "/view/$lang/$id_hard/$name" . $this->viewStatus ;
					$img_url  = "/Public/Img/back-60.png" ;

					echo "<a id='back-a' href='$link_url'"                         .
					     "title='Back to the $controller_singular specifications'" .
					     "<img class='top_left_images' src='$img_url'></a>"        ;
				?>
			</div>
			
		<?php } ?>
