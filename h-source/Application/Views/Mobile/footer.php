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

	<div id="footer" data-role="footer">
		<div class="ui-grid-b">
			<div class="ui-block-a"><a rel='external' href="<?php echo $this->baseUrl."/contact/index/$lang";?>">contact</a></div>
			<div class="ui-block-b"><a rel='external' href="<?php echo $this->baseUrl."/credits/index/$lang";?>">credits</a></div>
			<div class="ui-block-c">The <a rel='external' href="<?php echo $this->baseUrl."/project/index/$lang";?>"><?php echo Website::$projectName;?></a> Project</div>
		</div><!-- /grid-b -->
	</div> <!--fine footer-->

</div> <!--fine page-->

<!-- Start of second page: language dialog -->
<div data-role="page" id="language-dialog">

	<div data-role="header" data-theme="a">
		<h1><?php echo gtext('Choose the language');?></h1>
	</div><!-- /header -->

	<div data-role="content" data-theme="d">
		<?php echo $language_links;?>
	</div><!-- /content -->


	<div data-role="footer">
		<p><?php echo gtext('list of languages');?></p>
	</div><!-- /footer -->
</div><!-- /page popup -->

</body>
</html> 
