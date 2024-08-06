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


<div class="notebooks_viewall">
  <?php
    $warning_msg = gtext("Note: You are about to perform a hard roll-back"     ) . ". " .
                   gtext("This action can not be undone"                       ) . ". " .
                   gtext("If you confirm this action, all changes which are "  .
                         "more recent than this selected revision will be lost") . "!"  ;
    $post_url    = $this->currPage . "/$lang/$id_rev/$token" . $this->viewStatus ;
    $confirm_msg = gtext("YES, I want this revision to be the current revision") ;
    $confirm_btn = gtext("confirm") ;

    echo Notice::Notice($notice , 'alert') ;
    echo Notice::Notice($warning_msg     ) ;
  ?>

  <div class="climb_form_ext_box">
    <?php
      if (!$isDeleted)
        echo "<form action='$post_url' method='POST'>"  .
             "<input type='submit' name='confirmAction' value='" . $confirm_msg . "'>" .
             "</form>"                                                                 ;
    ?>
  </div>
</div>
