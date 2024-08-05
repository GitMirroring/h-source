<?php if (!defined('EG')) die('Direct access not allowed!'); ?>

<?php
// h-source, a web software to build a community of people that want to share their hardware information.
// Copyright (C) 2010  Antonio Gallo (h-source-copyright.txt)
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program.  If not, see <http://www.gnu.org/licenses/>.
?>


<div id="left">
  <div class="position_tree_box">
    <a href="<?php echo $this->baseUrl."/home/index/$lang";?>">Home</a> &raquo; h-project
  </div>

  <div class="credits_external_box">
    <div class="credits_item_title">Why:</div>
    <div class="credits_item_description">
      The h-node project has been created to help the free software movement by creating an archive of all the hardware that can work with a <a href="http://www.gnu.org/distros/free-distros.html">fully free operating system</a>.
      <br/><br/>
      Also thanks to all of you who have believed in the project since its inception, and to all of you who have contributed or will in the future.
    </div>

    <div class="credits_item_title">Who (this instance):</div>
    <div class="credits_item_description">
      <table class="acks-table">
        <th>Admins:</th>
        <?php
          foreach (Website::ADMINS as $name => $login)
            echo "<tr><td>$name" .
                 (($login == '') ? '' : " (" . ProfileModel::profile_link($login) . ")") .
                 "</td></tr>" ;
        ?>
      </table><br/>
      <table class="acks-table">
        <th>Moderators:</th>
        <tr><td>
        <?php
          foreach (Website::MODERATORS as $login)
            echo ProfileModel::profile_link($login) . " " ;
        ?>
        </td></tr>
      </table>
    </div>

    <div class="credits_item_title">Who (upstream):</div>
    <div class="credits_item_description">
      <table class="acks-table">
        <th>Author:</th>
        <?php
          foreach (Website::AUTHORS as $name => $login)
            echo "<tr><td>$name (" . ProfileModel::profile_link($login) . ")</td></tr>" ;
        ?>
      </table><br/>
      <table class="acks-table">
        <th>Web Design:</th>
        <?php
          foreach (Website::DESIGNERS as $name => $login)
            echo "<tr><td>$name (" . ProfileModel::profile_link($login) . ")</td></tr>" ;
        ?>
      </table><br/>
      <table class="acks-table">
        <th>Translators:</th>
        <?php
          foreach (Website::TRANSLATORS_FR as $name => $login)
            echo "<tr><td>French:</td>" .
                 "<td>$name (" . ProfileModel::profile_link($login) . ")</td></tr>" ;
        ?>
        <?php
          foreach (Website::TRANSLATORS_DE as $name => $login)
            echo "<tr><td>German:</td>" .
                 "<td>$name (" . ProfileModel::profile_link($login) . ")</td></tr>" ;
        ?>
        <?php
          foreach (Website::TRANSLATORS_GR as $name => $login)
            echo "<tr><td>Greek:</td>" .
                 "<td>$name (" . ProfileModel::profile_link($login) . ")</td></tr>" ;
        ?>
        <?php
          foreach (Website::TRANSLATORS_ES as $name => $login)
            echo "<tr><td>Spanish:</td>" .
                 "<td>$name (" . ProfileModel::profile_link($login) . ")</td></tr>" ;
        ?>
      </table><br/>
      <table class="acks-table">
        <th>Maintainers:</th>
        <?php
          foreach (Website::MAINTAINERS as $name => $login)
            echo "<tr><td>$name (" . ProfileModel::profile_link($login) . ")</td></tr>" ;
        ?>
      </table>
    </div>
  </div>
</div>
