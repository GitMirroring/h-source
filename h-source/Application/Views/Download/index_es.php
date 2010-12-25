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
				Descargue la base de datos de h-node.com en formato xml:
			</div>
			
			<div class="credits_item_description">
				Puede descargar toda la base de datos de h-node en un único archivo xml en orden de procesar sus contenidos por medio de un algoritmo (por ejemplo un algoritmo en Python o Perl o PHP)
			
				<div class="download_table">
					<table width="95%">
						<tr>
							<td>Descargue el archivo xml de toda la base de datos</td>
							<td><a href="<?php echo $this->baseUrl."/download/all/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Descargue el archivo xml de todas las <b>laptops</b> en la base de datos</td>
							<td><a href="<?php echo $this->baseUrl."/download/notebooks/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Descargue el archivo xml de todas las <b>tarjetas inalámbricas</b> en la base de datos</td>
							<td><a href="<?php echo $this->baseUrl."/download/wifi/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Descargue el archivo xml de todas las <b>tarjetas de video</b> en la base de datos</td>
							<td><a href="<?php echo $this->baseUrl."/download/videocards/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Descargue el archivo xml de todas las <b>impresoras</b> en la base de datos</td>
							<td><a href="<?php echo $this->baseUrl."/download/printers/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Download the xml file of all the <b>scanners</b> in the database</td>
							<td><a href="<?php echo $this->baseUrl."/download/scanners/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Download the xml file of all the <b>3G cards</b> in the database</td>
							<td><a href="<?php echo $this->baseUrl."/download/threegcards/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
						<tr>
							<td>Download the xml file of all the <b>soundcards</b> in the database</td>
							<td><a href="<?php echo $this->baseUrl."/download/soundcards/$lang";?>"><img src="<?php echo $this->baseUrl?>/Public/Img/H2O/download.png"></a></td>
						</tr>
					</table>
				</div>
			</div>
			
		</div>
		
	</div>
