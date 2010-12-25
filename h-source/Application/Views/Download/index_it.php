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
			<a href="<?php echo $this->baseUrl."/home/index/$lang";?>">Home</a> &raquo; download
		</div>
		
		<div class="credits_external_box">
			
			<div class="credits_item_title">
				Scarica il database dell'hardware di h-node in formato xml:
			</div>
			
			<div class="credits_item_description">
				Puoi scaricare l'intero database di h-node in un unico file xml per analizzarne i contenuti utilizzando uno script appropriato (ad esempio uno script Python o Perl o PHP)
				
				<div class="download_table">
					<table width="95%">
						<tr>
							<td>Scarica il file xml dell'intero database</td>
							<td><a href="<?php echo $this->baseUrl."/download/all/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Scarica il file xml di tutti i <b>notebooks</b> del database</td>
							<td><a href="<?php echo $this->baseUrl."/download/notebooks/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Scarica il file xml di tutte le <b>schede wifi</b> del database</td>
							<td><a href="<?php echo $this->baseUrl."/download/wifi/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Scarica il file xml di tutte le <b>schede video</b> del database</td>
							<td><a href="<?php echo $this->baseUrl."/download/videocards/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Scarica il file xml di tutte le <b>stampanti</b> del database</td>
							<td><a href="<?php echo $this->baseUrl."/download/printers/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Scarica il file xml di tutti gli <b>scanner</b> del database</td>
							<td><a href="<?php echo $this->baseUrl."/download/scanners/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Scarica il file xml di tutte le schede <b>3G cards</b> del database</td>
							<td><a href="<?php echo $this->baseUrl."/download/threegcards/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Scarica il file xml di tutte le schede <b>audio</b> del database</td>
							<td><a href="<?php echo $this->baseUrl."/download/soundcards/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
					</table>
				</div>
			</div>
			
		</div>
		
	</div>
