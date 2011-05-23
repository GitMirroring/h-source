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
		Tabla de contenidos
		<ul>
			<li><a href="<?php echo $this->currPage."/$lang#wiki-syntax";?>">Sintaxis del Wiki</a></li>
			<li><a href="<?php echo $this->currPage."/$lang#compatibility";?>">Clases de Compatibilidad</a></li>
			<li><a href="<?php echo $this->currPage."/$lang#discover-hardware";?>">Descubra su hardware</a></li>
			<li><a href="<?php echo $this->currPage."/$lang#fully-free";?>">Lista de las distribuciones GNU/Linux completamente libres distributions</a></li>
		</ul>
	</div>
	
	<a name="wiki-syntax"><h1>Sintaxis del Wiki</h1></a>

	<h3>Lista de las etiquetas wiki de <?php echo Website::$generalName;?></h3>

	<table class="help_wiki_table" width="100%" border="1px">
		<thead>
			<tr>
				<th>nombre</th>
				<th>etiqueta</th>
				<th>resultado</th>
				<th width="40%">descripción</th>
			</tr>
		</thead>
		<tr>
			<td>bold</td>
			<td>[b]texto[/b]</td>
			<td><b>texto</b></td>
			<td>texto en negrita</td>
		</tr>
		<tr>
			<td>italic</td>
			<td>[i]texto[/i]</td>
			<td><i>texto</i></td>
			<td>texto en cursiva</td>
		</tr>
		<tr>
			<td>del</td>
			<td>[del]texto[/del]</td>
			<td><del>texto</del></td>
			<td>texto eliminado</td>
		</tr>
		<tr>
			<td>underline</td>
			<td>[u]texto[/u]</td>
			<td><u>texto</u></td>
			<td>texto subrayado</td>
		</tr>
		<tr>
			<td>head 1</td>
			<td>[h1]texto[/h1]</td>
			<td><div class="div_h1">texto</div></td>
			<td>encabezado 1</td>
		</tr>
		<tr>
			<td>head 2</td>
			<td>[h2]texto[/h2]</td>
			<td><div class="div_h2">texto</div></td>
			<td>encabezado 2</td>
		</tr>
		<tr>
			<td>head 3</td>
			<td>[h3]texto[/h3]</td>
			<td><div class="div_h3">texto</div></td>
			<td>encabezado 3</td>
		</tr>
		<tr>
			<td>paragraph</td>
			<td>[p]texto[/p]</td>
			<td><p>texto</p></td>
			<td>nuevo párrafo</td>
		</tr>
		<tr>
			<td>lista</td>
			<td>[list]lista[/list]</td>
			<td>&lt;ul&gt;lista&lt;/ul&gt;</td>
			<td>hace una lista de objetos</td>
		</tr>
		<tr>
			<td>numbered list</td>
			<td>[enum]lista[/enum]</td>
			<td>&lt;ol&gt;lista&lt;/ol&gt;</td>
			<td>hace una lista numerada de objetos</td>
		</tr>
		<tr>
			<td>list item</td>
			<td>[*]objeto[/*]</td>
			<td>&lt;li&gt;objeto&lt;/li&gt;</td>
			<td>agrega un objeto a la lista</td>
		</tr>
		<tr>
			<td>code</td>
			<td>[code]código[/code]</td>
			<td><pre class="code_pre">código</div></td>
			<td>agrega código</td>
		</tr>
		<tr>
			<td>simple link</td>
			<td>[a]url[/a]</td>
			<td>&lt;a href="url"&gt;url&lt;/a&gt;</td>
			<td>enlace simple</td>
		</tr>
		<tr>
			<td>link with text</td>
			<td>[a]url|text[/a]</td>
			<td>&lt;a href="url"&gt;text&lt;/a&gt;</td>
			<td>enlace con texto</td>
		</tr>
		<tr>
			<td>notebook</td>
			<td>[notebook]id[/notebook]</td>
			<td>&nbsp</td>
			<td>enlace a la laptop con el identificador id (el identificador de cada modelo de dispositivo esta escrito en la página del dispositivo mismo, seguido del nombre del modelo)</td>
		</tr>
		<tr>
			<td>wifi</td>
			<td>[wifi]id[/wifi]</td>
			<td>&nbsp</td>
			<td>enlace al wifi con el identificador id (el identificador de cada modelo de dispositivo esta escrito en la página del dispositivo mismo, seguido del nombre del modelo)</td>
		</tr>
		<tr>
			<td>videocard</td>
			<td>[videocard]id[/videocard]</td>
			<td>&nbsp</td>
			<td>enlace a la tarjeta de video con el identificador id (el identificador de cada modelo de dispositivo esta escrito en la página del dispositivo mismo, seguido del nombre del modelo)</td>
		</tr>
	</table>

	<h3>Some more examples:</h3>
	
	<table width="100%" border="1px">
		<tr>
			<td>
				<b>List</b>
			</td>
			<td>
				<ul>
					<li>first item</li>
					<li>second item</li>
				</ul>
			</td>
			<td>
				<ul style="list-style-type:none;">
					<li>[list]</li>
					<li>
						<ul style="list-style-type:none;">
							<li>[*]first item[/*]</li>
							<li>[*]second item[/*]</li>
						</ul>
					</li>
					<li>[/list]</li>
				</ul>
			</td>
		</tr>
		<tr>
			<td>
				<b>Numbered list</b>
			</td>
			<td>
				<ol>
					<li>first item</li>
					<li>second item</li>
				</ol>
			</td>
			<td>
				<ul style="list-style-type:none;">
					<li>[enum]</li>
					<li>
						<ul style="list-style-type:none;">
							<li>[*]first item[/*]</li>
							<li>[*]second item[/*]</li>
						</ul>
					</li>
					<li>[/enum]</li>
				</ul>
			</td>
		</tr>
	</table>


	<a name="compatibility"><h1>Clases de Compatibilidad</h1></a>

	<a name="notebook-compatibility"><h2>Laptops</h2></a>
	
	<h3>Clase A (Platino)</h3>
	
	<p>Todos los dispositivos funcionan con un buen desempeño. Ejemplo: todos los dispositivos funcionan, la aceleración 3D esta soportada</p>

	<h3>Clase B (Oro)</h3>

	<p>Todos los dispositivos funcionan pero no a su rendimiento completo. Un ejemplo típico es: todos los dispositivos funcionan, pero la aceleración 3D no esta soportada</p>

	<h3>Clase C (Plata)</h3>

	<p>Un dispositivo principal no esta soportado. Ejemplo: la tarjeta inalámbrica interna no funciona. Necesita una tarjeta USB externa</p>

	<h3>Clase D (Bronce)</h3>

	<p>Más de un dispositivo no esta soportado</p>

	<h3>Clase E (Basura)</h3>

	<p>El equipo no funciona con software libre</p>

	
	<a name="printer-compatibility"><h2>Impresoras</h2></a>
	
	<h3>Clase A (Completo)</h3>
	
	<p>Todos los dispositivos funcionan y las características soportadas</p>

	<h3>Clase B (Parcial)</h3>

	<p>La impresión esta soportada pero a velocidad o calidad limitada; escaneo y/o envío por fax en algunos dispositivos multifuncionales pueden no estar soportados</p>

	<h3>Clase C (Ninguno)</h3>

	<p>La impresora no funciona con software libre</p>
	
	
	<a name="scanner-compatibility"><h2>Scanners</h2></a>
	
	<h3>Class A (Full)</h3>
	
	<p>All device functions and features are supported</p>

	<h3>Class B (Partial)</h3>

	<p>Scanning supported but possibly at limited speed or quality; some other features may not be supported</p>

	<h3>Class C (None)</h3>

	<p>The scanner does not work with free software</p>
	
	<a name="discover-hardware"><h1>Descubra su hardware</h1></a>
	<div>
		(Gracias <a href="<?php echo $this->baseUrl;?>/issues/view/en/3/1/token">lluvia</a>)
	</div>
	
	<p>En orden de conocer los detalles de su hardware puede seguir las siguientes acciones:</p>
	
	<h3>Como descubrir el modelo de su laptop</h3>
	
	<p>Vea debajo de su laptop o netbook</p>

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
	
	<!--<h3>How to discover the year of commercialization of your notebook</h3>

	<p>Open a terminal and type the following command:</p>
	
	<pre>
		sudo dmidecode| grep "Release Date"
	</pre>-->

	<h3>Como descubrir la versión de kernel que esta usando</h3>

	<p>Abra una terminal y escriba la siguiente orden:</p>
	
	<pre>
		uname -r
	</pre>
	
	<h3>Como descubrir el nombre de su tarjeta de video</h3>
	
	<p>Abra una terminal y escriba la siguiente orden:</p>
	
	<pre>
		sudo lspci
	</pre>
	
	<p>Después busque por la linea que contenga la cadena VGA o Display controller. También puede usar uno de las siguientes ordenes:</p>
	
	<pre>
		lspci | grep "Display controller"
	</pre>
	
	<p>o</p>
	
	<pre>
		lspci | grep "VGA"
	</pre>
	
	<a name="vendoridproductid"><h3>Como descubrir el ID del vendedor y el ID del producto de su dispositivo (código VendorID:ProductID)</h3>

	<div>
		(Gracias <a href="http://trisquel.info/en/forum/h-nodecom-new-website-hardware-database#comment-5839">Michał Masłowski</a> y <a href="http://trisquel.info/en/forum/h-nodecom-new-website-hardware-database#comment-5837">Julius22</a>)
	</div>

	<h4>Si el dispositivo es integrado (ejemplo: una tarjeta de video)</h4>

	<p>Abra una terminal y escriba la siguiente orden:</p>
	
	<pre>
		sudo lspci -nnk
	</pre>
	
	<p>Debe de obtener una lista de hardware similar a la escriba debajo</p>
	
	<pre>
	03:00.0 Network controller [0280]: Broadcom Corporation BCM4311 802.11b/g WLAN [<b>14e4:4311</b>] (rev 02)
	Kernel driver in use: b43-pci-bridge
	Kernel modules: ssb
	05:00.0 VGA compatible controller [0300]: nVidia Corporation G86 [GeForce 8400M GS] [<b>10de:0427</b>] (rev a1)
	Kernel modules: nouveau, nvidiafb
	</pre>
	
	<p>Las cadenas en <b>negritas</b> y colocadas en los corchetes (en la lista superior) son los códigos que esta buscando. El primer grupo de dígitos (antes de los dos puntos) son el <b>VendorID</b>, el segundo grupo de dígitos son el <b>ProductID</b>. En el ejemplo superior: el código VendorID:ProductID de la tarjeta inalámbrica (note las cadenas "Network controller" y "WLAN") es <b>14e4:4311</b> mientras el código VendorID:ProductID de la tarjeta de video (note la cadena "VGA") es <b>10de:0427</b></p>
	
	<h4>Si el dispositivo es un dispositivo USB (ejemplo: una tarjeta USB externa)</h4>

	<p>Abra una terminal y escriba la siguiente orden:</p>
	
	<pre>
		sudo lsusb
	</pre>
	
	<p>Debe de obtener una lista de hardware similar a la descrita a continuación</p>
	
	<pre>
	Bus 001 Device 002: ID <b>0846:4260</b> NetGear, Inc. WG111v3 54 Mbps Wireless [realtek RTL8187B]
	Bus 001 Device 001: ID <b>1d6b:0002</b> Linux Foundation 2.0 root hub
	Bus 002 Device 003: ID <b>08ff:2580</b> AuthenTec, Inc. AES2501 Fingerprint Sensor
	</pre>
	
	<p>Las cadenas en <b>negritas</b> (en la lista superior) son el código que busca. El primer grupo de dígitos (antes de los dos puntos) son el <b>VendorID</b>, el segundo grupo de dígitos son el <b>ProductID</b>. En el ejemplo superior: el código VendorID:ProductID de la tarjeta inalámbrica USB externa (note la cadena "Wireless") es <b>0846:4260</b></p>
	
	
	<h3>Como descubrir si la tarjeta de video funciona</h3>
	
	<p>Instale <a href="http://rss-glx.sourceforge.net/">rss-glx</a> por lo medios del administrador de paquetes de su distribución o por medio de compilar el código fuente y pruebe algunos protectores de pantalla  (por ejemplo <b>Skyrocket</b> o <b>Solarwinds</b>). Revise si puede ejecutar el protector de pantalla (y/o si puede mostrarlo suavemente)</p>
	
	<h3>Como descubrir si la aceleración 3D funciona</h3>
	
	<p>Intente activar compiz</p>
	
	<h3>Como descubrir el nombre de su tarjeta de inalámbrica</h3>
	
	<p>Abra una terminal y escriba la siguiente orden:</p>
	
	<pre>
		sudo lspci
	</pre>
	
	<p>Después busque por la linea que contenga la cadena <b>Wireless</b> o <b>Network controller</b>. También puede intentar una de las siguientes ordenes</p>
	
	<pre>
		lspci | grep "Wireless" 
	</pre>
	
	<p>o</p>
	
	<pre>
		lspci | grep "Network" 
	</pre>
	
	<h3>Como descubrir el driver de la impresora que esta usando</h3>
	
	<h4>If you are using cups</h4>
	
	<p>Abra una terminal y escriba la orden siguiente:</p>
	
	<pre>
		dpkg-query -W -f '${Version}\n' cups
	</pre>

	<h3>How to discover the architecture of your notebook</h3>
	
	<p>Open a terminal and type the following command:</p>

	<pre>
		dpkg --print-architecture
	</pre>
	
	
	<a name="fully-free"><h1>Lista de las distribuciones GNU/Linux completamente libres</h1></a>
	
	<p>Están enlistadas en orden alfabético</p>
	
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
