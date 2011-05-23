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

<div class="help_external_box">

	<div class="position_tree_box">
			<a href="<?php echo $this->baseUrl."/home/index/$lang";?>">Home</a> &raquo; help
	</div>

	<div class="help_tables_of_contents">
		Table of contents
		<ul>
			<li><a href="<?php echo $this->currPage."/$lang#wiki-syntax";?>">Wiki syntax</a></li>
			<li><a href="<?php echo $this->currPage."/$lang#compatibility";?>">Compatibility classes</a></li>
			<li><a href="<?php echo $this->currPage."/$lang#discover-hardware";?>">Discover your hardware</a></li>
			<li><a href="<?php echo $this->currPage."/$lang#fully-free";?>">List of fully free Gnu/Linux distributions</a></li>
		</ul>
	</div>
	
	<a name="wiki-syntax"><h1>Wiki syntax</h1></a>

	<h3>List of <?php echo Website::$generalName;?> wiki tags</h3>

 <table class="help_wiki_table" width="100%" border="1px">
		<thead>
			<tr>
				<th>Name</th>
				<th>Element</th>
				<th>Ergebnis</th>
				<th width="40%">Beschreibung</th>
			</tr>
		</thead>
		<tr>
			<td>Fett</td>
			<td>[b]Fette[/b] Schrift</td>
			<td><b>Fette</b> Schrift</td>
			<td>Fettschrift</td>
		</tr>
		<tr>
			<td>Kursiv</td>
			<td>[i]Kursive[/i] Schrift</td>
			<td><i>Kursive</i> Schrift</td>
			<td>Kursivschrift</td>
		</tr>
		<tr>
			<td>Gelöschter Text</td>
			<td>[del]Gelöschter[/del] Text</td>
			<td><del>Gelöschter</del> Text</td>
			<td>Gelöschter Text</td>
		</tr>
		<tr>
			<td>Unterstrichen</td>
			<td>[u]Unterstrichener[/u] Text</td>
			<td><u>Unterstrichener</u> Text</td>
			<td>Unterstrichener Text</td>
		</tr>
		<tr>
			<td>Überschrift 1</td>
			<td>[h1]Überschrift[/h1]</td>
			<td><div class="div_h1">Überschrift</div></td>
			<td>Überschrift Ebene 1</td>
		</tr>
		<tr>
			<td>Überschrift 2</td>
			<td>[h2]Überschrift[/h2]</td>
			<td><div class="div_h2">Überschrift</div></td>
			<td>Überschrift Ebene 2</td>
		</tr>
		<tr>
			<td>Überschrift 3</td>
			<td>[h3]Überschrift[/h3]</td>
			<td><div class="div_h3">Überschrift</div></td>
			<td>Überschrift Ebene 3</td>
		</tr>
		<tr>
			<td>Absatz</td>
			<td>Text&hellip;[p](Neuer) Absatz[/p]</td>
			<td>Text&hellip;<p>(Neuer) Absatz</p></td>
			<td>(Neuer) Absatz</td>
		</tr>
		<tr>
			<td>Auflistung</td>
			<td>[list]Auflistung[/list]</td>
			<td>&lt;ul&gt;Auflistung&lt;/ul&gt;</td>
			<td>Auflistung</td>
		</tr>
		<tr>
			<td>Nummerierung</td>
			<td>[enum]Geordnete Liste[/enum]</td>
			<td>&lt;ol&gt;Geordnete Liste&lt;/ol&gt;</td>
			<td>Geordnete Liste</td>
		</tr>
		<tr>
			<td>Listenelement</td>
			<td>[*]Listenelement[/*]</td>
			<td>&lt;li&gt;Listenelement&lt;/li&gt;</td>
			<td>Listenelement hinzufügen</td>
		</tr>
		<tr>
			<td>Quelltext</td>
			<td>[code]Quelltext[/code]</td>
			<td><pre class="code_pre">Quelltext</div></td>
			<td>Codefragment</td>
		</tr>
		<tr>
			<td>Verweis (einfach)</td>
			<td>[a]Internetadresse[/a]</td>
			<td>&lt;a href="url"&gt;Internetadresse&lt;/a&gt;</td>
			<td>Verweis (einfach)</td>
		</tr>
		<tr>
			<td>Verweis (mit Text)</td>
			<td>[a]Internetadresse|mit Text[/a]</td>
			<td>&lt;a href="Internetadresse"&gt;mit Text&lt;/a&gt;</td>
			<td>Verweis (mit Text)</td>
		</tr>
		<tr>
			<td>Notebook</td>
			<td>[notebook]id[/notebook]</td>
			<td>&nbsp</td>
			<td>Verweis auf das Notebook mit der Kennung gleich ID (die jeweilige Gerät-Modellkennung wird auf der Seite des Gerätes selbst, unter Modellbezeichnung, eingepflegt)</td>
		</tr>
		<tr>
			<td>WLAN</td>
			<td>[wifi]id[/wifi]</td>
			<td>&nbsp</td>
			<td>Verweis auf das WLAN mit der Kennung gleich ID (die jeweilige Gerät-Modellkennung wird auf der Seite des Gerätes selbst, unter Modellbezeichnung, eingepflegt)</td>
		</tr>
		<tr>
			<td>Grafikkarte</td>
			<td>[videocard]id[/videocard]</td>
			<td>&nbsp</td>
			<td>Verweis auf die Grafikkarte mit der Kennung gleich ID (die jeweilige Gerät-Modellkennung wird auf der Seite des Gerätes selbst, unter Modellbezeichnung, eingepflegt)</td>
		</tr>
	</table>

 <h3>Weitere Beispiele:</h3>

	<table width="100%" border="1px">
		<tr>
			<td>
				<b>Auflistung</b>
			</td>
			<td>
				<ul>
					<li>Erstes Element</li>
					<li>Zweites Element</li>
				</ul>
			</td>
			<td>
				<ul style="list-style-type:none;">
					<li>[list]</li>
					<li>
						<ul style="list-style-type:none;">
							<li>[*]Erstes Element[/*]</li>
							<li>[*]Zweites Element[/*]</li>
						</ul>
					</li>
					<li>[/list]</li>
				</ul>
			</td>
		</tr>
		<tr>
			<td>
				<b>Nummerierung</b>
			</td>
			<td>
				<ol>
					<li>Erstes Element</li>
					<li>Zweites Element</li>
				</ol>
			</td>
			<td>
				<ul style="list-style-type:none;">
					<li>[enum]</li>
					<li>
						<ul style="list-style-type:none;">
							<li>[*]Erstes Element[/*]</li>
							<li>[*]Zweites Element[/*]</li>
						</ul>
					</li>
					<li>[/enum]</li>
				</ul>
			</td>
		</tr>
	</table>

 <a name="compatibility"><h1>Kompatibilitätsklassen</h1></a>

	<a name="notebook-compatibility"><h2>Notebooks</h2></a>

	<h3>Klasse A (Platin)</h3>

	<p>Alle Notebook-Geräte arbeiten mit sehr guter Leistung. Bspw.: Alle Geräte funktionieren, die 3D-Beschleunigung wird unterstützt</p>

	<h3>Klasse B (Gold)</h3>

	<p>Alle Notebook-Geräte funktionieren, jedoch nicht mit voller Leistung. Typisches Beispiel: Alle Geräte funktionieren, aber die 3D-Beschleunigung wird nicht unterstützt</p>

	<h3>Klasse C (Silber)</h3>

	<p>Ein wichtigstes Gerät wird nicht unterstützt. Bspw.: Die interne WLAN-Karte funktioniert nicht. Sie benötigen eine externe USB-Karte</p>

	<h3>Klasse D (Bronze)</h3>

	<p>Mehr als ein Gerät wird nicht unterstützt</p>

	<h3>Klasse E (E-Schrott)</h3>

	<p>Das Notebook funktioniert nicht mit Freie Software</p>


	<a name="printer-compatibility"><h2>Drucker</h2></a>

	<h3>Klasse A (Vollständig)</h3>

	<p>Alle Gerätefunktionen und -merkmale werden unterstützt</p>

	<h3>Klasse B (Teilweise)</h3>

	<p>Drucken unterstützt, aber möglicherweise mit eingeschränkter Geschwindigkeit oder Druckqualität; Scannen und/oder Faxen wird bei einigen Multifunktionsgeräten möglicherweise nicht unterstützt</p>

	<h3>Klasse C (Nicht)</h3>

	<p>Der Drucker unterstützt keine Freie Software</p>


	<a name="scanner-compatibility"><h2>Scanner</h2></a>

	<h3>Klasse A (Vollständig)</h3>

	<p>Alle Gerätefunktionen und -merkmale werden unterstützt</p>

	<h3>Klasse B (Teilweise)</h3>

	<p>Scannen unterstützt, aber möglicherweise bei eingeschränkter Geschwindigkeit oder Qualität, einige andere Funktionen werden nicht unterstützt</p>

	<h3>Klasse C (Nicht)</h3>

	<p>Der Scanner unterstützt keine Freie Software</p>
	
	<a name="discover-hardware"><h1>Entdecken Sie Ihre Hardware</h1></a>
	<div>
		(Vielen Dank <a href="<?php echo $this->baseUrl;?>/issues/view/en/3/1/token">lluvia</a>)
	</div>
	
	<p>Um mehr Details zu Ihrer Hardware zu erfahren, beachten Sie bitte folgende Punkte:</p>

	<h3>Wie man die Modellbezeichnung des Notebooks herausfindet</h3>

	<p>Siehe das Typenschild unterhalb Ihres Notebooks oder Netbooks</p>

	<a name="model-name"><h3>How to discover the model name of your device (if it is not a notebook)</h3></a>

	<h4>If the device is integrated (example: a video card)</h4>

	<p>Open a terminal and type the following command:</p>

	<pre>
		lspci -vmm
	</pre>

	<p>You will obtain the list of your PCI devices, similar to the one written below</p>

	<pre>
		Slot:	03:00.0
		Class:	Network controller
		Vendor:	Broadcom Corporation
		Device:	<b>BCM4311 802.11b/g WLAN</b>
		SVendor:	Hewlett-Packard Company
		SDevice:	Device 1375
		Rev:	02

		Slot:	07:05.0
		Class:	FireWire (IEEE 1394)
		Vendor:	Ricoh Co Ltd
		Device:	<b>R5C832 IEEE 1394 Controller</b>
		SVendor:	Hewlett-Packard Company
		SDevice:	Device 30cf
		Rev:	05
		ProgIf:	10
	</pre>

	<p>The name of each device is written at the "Device" row, after the colon (see the text in bold in the above list)</p>

	<p>You can also write the output of the lspci command to a file by typing:</p>

	<pre>
		lspci -vmm > filename
	</pre>

	<p>where "filename" is the name of the file</p>

	
	<h4>If the device is an USB device (example: an external USB wifi card)</h4>

	<p>Open a terminal and type the following command:</p>

	<pre>
		lsusb -v
	</pre>

	<p>You will obtain the list of your USB devices, similar to the one written below</p>

	<pre>
		Bus 001 Device 002: ID 0846:4260 NetGear, Inc. WG111v3 54 Mbps Wireless [realtek RTL8187B]
		Device Descriptor:
			bLength                18
			bDescriptorType         1
			bcdUSB               2.00
			bDeviceClass            0 (Defined at Interface level)
			bDeviceSubClass         0
			bDeviceProtocol         0
			bMaxPacketSize0        64
			idVendor           0x0846 NetGear, Inc.
			idProduct          0x4260 <b>WG111v3 54 Mbps Wireless [realtek RTL8187B]</b>
			bcdDevice            2.00
			iManufacturer           1
			iProduct                2
			iSerial                 3
			...
			...

		Bus 002 Device 003: ID 08ff:2580 AuthenTec, Inc. AES2501 Fingerprint Sensor
		Device Descriptor:
			bLength                18
			bDescriptorType         1
			bcdUSB               1.10
			bDeviceClass          255 Vendor Specific Class
			bDeviceSubClass       255 Vendor Specific Subclass
			bDeviceProtocol       255 Vendor Specific Protocol
			bMaxPacketSize0         8
			idVendor           0x08ff AuthenTec, Inc.
			idProduct          0x2580 <b>AES2501 Fingerprint Sensor</b>
			bcdDevice            6.23
			iManufacturer           0
			iProduct                1 Fingerprint Sensor
			iSerial                 0
			bNumConfigurations      1
			...
			...
	</pre>

	<p>The name of each device is written at the row starting with "idProduct" (see the text in bold in the above list)</p>

	<p>You can also write the output of the lsusb command to a file by typing:</p>

	<pre>
		lsusb -v > filename
	</pre>

	<p>where "filename" is the name of the file</p>
	
 <!--<h3>Wie man das Jahr der Vermarktung des Notebooks herausfindet</h3>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		sudo dmidecode| grep "Release Date"
	</pre>-->

	<h3>Wie man den verwendeten Betriebssystemkern („Kernel“) herausfindet</h3>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		uname -r
	</pre>

	<h3>Wie man den Namen der Grafikkarte herausfindet</h3>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		sudo lspci
	</pre>

	<p>Suchen Sie dann nach der Zeile mit der Zeichenfolge <b>VGA</b> oder <b>Display Controller</b>. Alternativ können Sie auch folgenden Befehle versuchen:</p>

	<pre>
		lspci | grep "Display controller"
	</pre>

	<p>oder</p>

	<pre>
		lspci | grep "VGA"
	</pre>

	<a name="vendoridproductid"><h3>Wie man Anbieter-ID (VendorID) und Produkt-ID (ProductID) des Geräts herausfindet (VendorID:ProductID-Code)</h3>

	<div>
		(Vielen Dank an <a href="http://trisquel.info/en/forum/h-nodecom-new-website-hardware-database#comment-5839">Michał Masłowski</a> und <a href="http://trisquel.info/en/forum/h-nodecom-new-website-hardware-database#comment-5837">Julius22</a>)
	</div>

	<h4>Wenn das Gerät integriert ist (z. B. eine Grafikkarte)</h4>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		sudo lspci -nnk
	</pre>

	<p>Es sollte eine Hardwareliste ähnlich der folgenden angezeigt werden:</p>

	<pre>
	03:00.0 Network controller [0280]: Broadcom Corporation BCM4311 802.11b/g WLAN [<b>14e4:4311</b>] (rev 02)
	Kernel driver in use: b43-pci-bridge
	Kernel modules: ssb
	05:00.0 VGA compatible controller [0300]: nVidia Corporation G86 [GeForce 8400M GS] [<b>10de:0427</b>] (rev a1)
	Kernel modules: nouveau, nvidiafb
	</pre>

	<p><b>Hinweis:</b> Die Zeichenfolgen in <b>fetter Schrift</b> und in den eckigen Klammern [&hellip;:&hellip;] sind die Daten, nach denen Sie gesucht haben. Die erste Zeichengruppe (vor dem Doppelpunkt) ist die <b>Anbieter-ID</b>, die zweite Zeichengruppe (nach dem Doppelpunkt) die <b>Produkt-ID</b>. Im obigen Beispiel wären Anbieter- und Produkt-ID-Code der WLAN-Karte (beachten Sie die Zeichenfolgen „Network Controller“ und „WLAN“) <b>14e4:4311</b>, die der Grafikkarte (beachten Sie die Zeichenfolge „VGA“) <b>10DE:0427</b></p>

	<h4>Wenn das Gerät ein USB-Gerät ist (Beispiel: eine externer USB-WLAN-Stick)</h4>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		sudo lsusb
	</pre>

	<p>Es sollte eine Hardwareliste ähnlich der folgenden angezeigt werden:</p>

	<pre>
	Bus 001 Device 002: ID <b>0846:4260</b> NetGear, Inc. WG111v3 54 Mbps Wireless [realtek RTL8187B]
	Bus 001 Device 001: ID <b>1d6b:0002</b> Linux Foundation 2.0 root hub
	Bus 002 Device 003: ID <b>08ff:2580</b> AuthenTec, Inc. AES2501 Fingerprint Sensor
	</pre>

	<p><b>Hinweis:</b> Die Zeichenfolgen in <b>fetter Schrift</b> und in den eckigen Klammern [&hellip;] sind die Daten, nach denen Sie gesucht haben. Die erste Zeichengruppe (vor dem Doppelpunkt) ist die <b>Anbieter-ID</b>, die zweite Zeichengruppe (nach dem Doppelpunkt) die <b>Produkt-ID</b>. Im obigen Beispiel wären Anbieter- und Produkt-ID-Code des externen USB-WLAN-Sticks (beachten Sie die Zeichenfolge „Wireless“) <b>0846:4260</b></p>


	<h3>Wie man herausfindet, ob die Grafikkarte funktioniert &ndash)</h3>

	<p>Installieren Sie das Paket <a href="http://rss-glx.sourceforge.net/">rss-glx</a> mittels Paketverwaltung Ihrer Distribution oder Kompilieren Sie den Quellcode und testen einige Bildschirmschoner (z. B. <b>Skyrocket</b> oder <b>Solarwinds</b>). Überprüfen Sie, ob die Bildschirmschoner angezeigt werden können (und/oder ruckelfrei wiedergegeben werden)</p>

	<h3>Wie man herausfindet, ob die 3D-Beschleunigung funktioniert</h3>

	<p>Versuchen Sie, „compiz“ zu aktivieren</p>

	<h3>Wie man den Namen Ihrer WLAN-Karte herausfindet</h3>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		sudo lspci
	</pre>

	<p>Suchen Sie dann nach der Zeile mit der Zeichenfolge <b>Wireless</b> oder <b>Network Controller</b>. Alternativ können Sie auch folgenden Befehle versuchen:</p>

	<pre>
		lspci | grep "Wireless"
	</pre>

	<p>oder</p>

	<pre>
		lspci | grep "Network"
	</pre>

	<h3>Wie man den verwendeten Druckertreiber herausfindet</h3>

	<h4>Wenn Sie „cups“ verwenden</h4>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		dpkg-query -W -f '${Version}\n' cups
	</pre>

	<h3>Wie man die Architektur Ihres Notebooks herausfindet</h3>

	<p>Öffnen Sie ein Terminal („Eingabeaufforderung“) und geben Sie folgenden Befehl ein:</p>

	<pre>
		dpkg --print-architecture
	</pre>


	<a name="fully-free"><h1>Vollständig Freie GNU/Linux-Distributionen</h1></a>

	<p>(In alphabetischer Reihenfolge)</p>
	
	<ul>
		<li><a href="http://www.blagblagblag.org/">BLAG</a></li>

		<li><a href="http://dragora.usla.org.ar/wiki/doku.php">Dragora</a></li>

		<li><a href="http://dynebolic.org/">Dynebolic</a></li>

		<li><a href="http://www.gnewsense.org/">gNewSense</a></li>

		<li><a href="http://www.musix.org.ar/">Musix GNU+Linux</a></li>

		<li><a href="https://parabolagnulinux.org/">Parabola GNU/Linux</a></li>

		<li><a href="http://trisquel.info/en/">Trisquel</a></li>

		<li><a href="http://www.ututo.org/www/">Ututo</a></li>

		<li><a href="http://venenux.org/">Venenux</a></li>
	</ul>
	
</div>
