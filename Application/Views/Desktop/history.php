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


<?php if (!defined('EG')) die('Direct access not allowed!'); ?>


<?php if (!$isDeleted) {
  echo "<div class='notebooks_viewall'>" ;
  echo   "<ul class='page_history'>" ;

  if ($this->viewArgs['history_page'] === 1)
  {
    foreach ($current_rev as $rev)
    {
      $user_link = $u->getLinkToUserFromId($rev['hardware']['updated_by']) ;
      $rev_date  = smartDate($rev['hardware']['update_date']) ;
      $diff_url  = $this->controller . "/differences/$lang/$id/0" . $this->viewStatus ;

      echo "<li class='page_history_current_item'><b>"            .
           gtext("Current revision") . ":</b>"                    .
           " " . $rev_date . " " . gtext('by') . " " . $user_link .
           " (<a href='$diff_url'>diff</a>)</li>"                 ;
    }
  }

  foreach ($prev_revs as $rev)
  {
    $rev_id    = $rev['revisions']['id_rev'] ;
    $rev_url   = "/" . $this->controller . "/revision/$lang/$rev_id" . $this->viewStatus ;
    $rev_date  = smartDate($rev['revisions']['update_date']) ;
    $user_link = $u->getLinkToUserFromId($rev['revisions']['updated_by']) ;
    $diff_url  = "/" . $this->controller . "/differences/$lang/$id/$rev_id" . $this->viewStatus ;

    echo "<li class='page_history_item'>" ;
    echo "  <a href='$rev_url'>$rev_date</a> " . gtext('by') . " " . $user_link ;
    if (strcmp($rev_id , $firstRevId) !== 0)
      echo " (<a href='$diff_url'>diff</a>)" ;
    if ($islogged === 'yes')
    {
      $revert_url = "/" . $this->controller . "/climb/$lang/"  .
                    $rev_id . "/" . $token . $this->viewStatus ;

      echo " (<a href='$revert_url'>" . gtext('Revert to this revision') . "</a>)" ;
    }
    echo "</li>" ;
  } ?>
  </ul>
</div>

<div class="history_page_list">
  <?php echo gtext("page list");?>: <?php echo $pageList;?>
</div>

<?php } else { ?>
<div style="clear:both;"></div>
<?php } ?>
