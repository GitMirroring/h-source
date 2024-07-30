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

	<script>
	
		$(document).ready(function() {
			
			$("#bb_code").markItUp(mySettings);
			
		});
		
	</script>
	
	<div id="left">
		
		<div class="position_tree_box">
			<a href="<?php echo $this->baseUrl."/home/index/$lang";?>">Home</a> &raquo; <?php echo gtext("Issues");?>
		</div>

		<!-- if no issues exist -->
		<?php if (count($table) === 0) { ?>
		<div class="viewall_no_items_found"><?php echo gtext("No issues");?></div>
		<?php } else { ?>
		<!-- if issues exist -->
		<div class="issues_external_box">
			<div class="issues_viewall_title">
				<?php echo gtext("List of issues");?>:
			</div>

			<table class="issues_viewall_table">
				<thead>
					<tr>
						<th><?php echo gtext("TITLE");?></th>
						<th><?php echo gtext("TOPIC");?></th>
						<th><?php echo gtext("OPENED BY");?></th>
						<th><?php echo gtext("LAST UPDATE");?></th>
						<th><?php echo gtext("REPLIES");?></th>
						<th><?php echo gtext("PRIORITY");?></th>
						<th><?php echo gtext("STATUS");?></th>
					</tr>
				</thead>

				<?php $hidden_msg = gtext("hidden for those who are not moderators") ; ?>

				<?php foreach ($table as $row) { ?>
					<?php
						$is_hidden   = (strcmp($row['issues']['deleted'],'no') !== 0) ? 1 : 0 ;
						$url         = $this->baseUrl . "/issues/view/$lang/" .
						               $row['issues']['id_issue'] . $this->viewStatus ;
						$title       = "<a href=\"$url\">" . $row['issues']['title'] . "</a>" .
						               (($is_hidden) ? "<span>($hidden_msg)</span>" : ''      ) ;
						$topic       = str_replace('-' , ' ' , $row['issues']['topic']) ;
						$user_link   = getLinkToUser($u->getUser($row['issues']['created_by'])) ;
						$date        = smartDate($row['issues']['update_date']) ;
						$n_messages  = (strcmp($row['messages']['message'] , '') !== 0) ?
							             $row['aggregate']['numb_mess']                   :
							             $row['aggregate']['numb_mess'] - 1               ;
						$priority    = $row['issues']['priority'] ;
						$status      = $row['issues']['status'] ;
					?>

					<?php if (! $is_hidden or $ismoderator) { ?>
					<tr class="issue_deleted_<?php echo $row['issues']['deleted']?>">
						<td><?php echo $title      ; ?></td>
						<td><?php echo $topic      ; ?></td>
						<td><?php echo $user_link  ; ?></td>
						<td><?php echo $date       ; ?></td>
						<td><?php echo $n_messages ; ?></td>
						<td><?php echo $priority   ; ?></td>
						<td><?php echo $status     ; ?></td>
					</tr>
					<?php } ?>
				<?php } ?>
			</table>
		</div>

		<div class="history_page_list">
			<?php echo gtext("page list");?>: <?php echo $pageList;?>
		</div>
		<?php } ?> <!-- if (count($table) === 0) else -->
		
		<?php if ($islogged === 'yes') { ?>
			
			<div class="add_issue_form">
				<div class="add_issue_form_title">
					<a name="form"><?php echo gtext("Add a new issue");?></a>
				</div>
			
				<?php echo $notice;?>
				
				<!-- preview -->
				<?php if (isset($preview_message)) { ?>
					<div class="message_preview_notice">
						<?php echo gtext("preview of the new issue message");?>:
					</div>
					<div class="issues_message_item_preview">
						<div class="message_view_description">
							<?php echo decodeWikiText($preview_message);?>
						</div>
					</div>
				<?php } ?>
				
				<?php echo $form;?>
			</div>
			
		<?php } else { ?>
		
			<div class="talk_login_notice">
				<a name="form"><?php echo gtext("You have to");?> <a href="<?php echo $this->baseUrl."/users/login/$lang?redirect=".$currPos.$queryString;?>"><?php echo gtext("login");?></a> <?php echo gtext("in order to submit an issue");?></a>
			</div>
			
		<?php } ?>
		
	</div>
