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
			Hejmo
		</div>

		<?php Notice::Notice($news) ; ?>

		<div class="home_container">
			<div class="home_objectives_title">
				Celoj:
			</div>
			<div class="home_objectives_description">
				<img src="<?php echo $this->baseUrl;?>/Public/Img/H2O/applications-internet.png"> La <b><?php echo Website::$projectName;?></b> projekto celas amasi datumaro de komutilaj aparatoj por identigi kiu funkcias uzante nur <a href="https://www.gnu.org/philosophy/free-sw.html">liberan softvaron</a>. La <?php echo Website::$generalName;?> retpaĝaro estas  is strukturata kiel vikio kiu ĉiuj uzantoj povas aldoni kaj ŝanĝi aparatojn. La h-node projekto fariĝas kunlabore kun la <a href="http://www.fsf.org">FSF</a>.
			</div>

			<div class="home_objectives_title">
				Kontribuaĵoj:
			</div>
			<div class="home_objectives_description">
				Vi povas kontribuas per enregistrigante konto ĉe <?php echo Website::$generalName;?> kaj aldonante aŭ ŝanĝante sia de uzanto kreita enhavo. La historio de ŝanĝoj al ĉuij aparatoj estos konservata. Ĉiu reviso estos distingata per la nomo de la uzanto kiu kreis ĝin.
				<p>Vi povas ankaŭ kontribuas per <b>sugestante nova klasoj de aparato</b> kiu devus esti aldonata al la datumaro aŭ <b>eblecoj devus esti realigata</b>.</p>
			</div>

			<div class="home_objectives_title">
				Libera softvaro:
			</div>
			<div class="home_objectives_description">
				<img height="100px" src="https://savannah.nongnu.org/images/Savannah.theme/floating.png">
				Por aldoni aparatojn al la datumaro de h-node, kontribuantoj devas kapabli
				konfirmi ke ĝi funkcias uzante nur liberan softvaron. Plejpartoj de OSaj
				distribuoj inkludas ne-libera integritaj programaroj (firmvaro),
				kaj sekve estus probabla doni falsa-pozitivajn rezultojn.
				Por ĉi tiu celo, ĝi estas forte instigita elprovi aparatojn per
				<a href="http://www.gnu.org/distros/free-distros.html">operaciumo endosita de la FSF</a>.
			<div class="home_objectives_title">
				Permesilo:
			</div>
			<div class="home_objectives_description">
				Ajna sendadoj de vi estos publikaĵo (Creative Commons Zero permesilo - vidu la
				<a href="http://creativecommons.org/publicdomain/zero/1.0/">CC0 page</a>
				por detala informado). Cuij estas libera kopi, ŝangi, publikigi, uzi, vendi,
        aŭ disdoni la datumo por ajna ĉelo, komerca aŭ ne-komerca,
        kaj per ajna ilo aŭ metodo.
			</div>

			<div class="home_objectives_title">
				Alia retaj risurcoj:
			</div>
			<div class="home_objectives_description">
				<p>Ci tie estas listo de alia reta arkivo amasante informado pri hardvaro
				kiu funkcias per librea softvaro:</p>
				<ul>
					<li><a href="http://libreplanet.org/wiki/Hardware/Freest">LibrePlanet Freest Hardware retpaĝo</a></li>
					<li><a href="http://libreplanet.org/wiki/Group:LibrePlanet_Italia/Progetti/hardware_libero">LibrePlanet Italia - progetti hardvaro datumaro</a></li>
				</ul>
			</div>

			<div class="home_objectives_title">
				Pri la <?php echo Website::$generalName;?> retpaĝaro:
			</div>
			<div class="home_objectives_description">
				La <?php echo Website::$generalName;?> retpaĝaro devus esti konsiderata kiel <b>beta-eldono</b>. Ĝi fariĝas daŭre kaj multaj eblecoj ne estas realigita ankoraŭ. Io problemoj eble okazus. Ĉu vi trovus cimon, bonvolu <a href="<?php echo $this->baseUrl."/issues/viewall/$lang/1/$token";?>">malfermi petoslipon</a> temata: <b>ebla cimo</b>.
			</div>
		</div>
	</div>
