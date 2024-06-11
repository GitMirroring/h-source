== Introduction ==

=== h-source ===

h-source is web software to collect information from the Free Software community, about their computer hardware components, in order to present a searchable database of hardware which is known to work without proprietary software/drivers/firmware (eg: on FSF-endorsed distros, debian[main]/freedombox, etc). It is an EasyGiant application, built upon the EasyGiant PHP framework.

The EasyGiant PHP framework exposes a web interface for both database input and output; but the h-client (see below) is the preferred tool for data entry and modifications.

The primary public instance is hosted at https://h-node.org/; but as this is libre software, published under the GPL v3-or-later license, anyone may operate their own instance. All hardware data in in plain XML format; so it can be easily shared among instance admins, application and web developers, documentation writers. and so on.

The h-source source code and bug tracker are hosted on Savannah (<https://savannah.nongnu.org/projects/h-source/>). The h-source web software includes it's own integrated bug tracker.

A number of associated projects exist to collaborate with h-source instances.

=== h-client ===

h-client is a user-friendly Python/GTK GUI program which interacts with an h-source server. It is the easiest and least error-prone method for the community to input and modify h-source hardware entries. It can collect the relevant hardware information from the user's computer programatically, format it properly for consumption by an h-source server, download existing data from the server for comparison, and upload changes or new data to the server.

The h-client source code is hosted on Savannah (<https://savannah.nongnu.org/projects/h-client/>).

=== h-admin ===

h-admin is a set of tools to carry out administrative actions upon the h-source database tables (eg: change the group of a registered user). It is available as a supplement to the EasyGiant directory structure of this application, in a tar-ball under the source/ directory of this code-base.


== Requirements ==

TODO: It is not clear what are the exact PHP modules required for the site to run.
      Help with formalizing the module dependencies would be appreciated.
      On a debian-like distro, typically it is sufficient to have the following
      extra modules installed on top of a standard PHP 7 installation:

* Web server with PHP and URL rewrite (such as Apache with mod-rewrite)
* Any version of MariaDB, or MySQL 5 or newer
* php (currently v7)
* php-fpm (also needs to be enabled)
* php-cli
* php-gd
* php-mbstring
* php-mysql
* php-xml

On a Debian-like system, the following command should be sufficient:

  # apt install apache2 mysql-server php libapache2-mod-php php-mysql php-xml
  # a2enmod rewrite

You may need to turn off the STRICT_TRANS_TABLES sql mode to avoid query errors.

In a sql shell, do

  > SET GLOBAL sql_mode = REPLACE(@@GLOBAL.SQL_MODE, 'STRICT_TRANS_TABLES', '');

* FIXME: apparently this is not needed in some cases. Find the root cause.


== Installation and configuration ==

Extract the tarball or clone the VCS to your filesystem:

git clone https://git.savannah.gnu.org/git/h-source.git

You have to create the MySQL database used by h-source. The tables of the database that have to be created are written inside the file tables.sql and distros.sql. A way to carry out this operation is the following:

Open a terminal and type:

  # cp Config/Config.php{.sample,}
  # cp admin/Config/Config.php{.sample,}

And if necessary:

  # cp .htaccess{.sample,}

Now edit those configuration files, at least, defining the DB password 'PWD' under "/*db parameters*/" section in Config/Config.php.

The following constants are mandatory:

* DB          // name of the database (the database we will create now)
* USER        // database user
* PWD         // database password
* HOST        // hostname of the mysql server (usually localhost)
* DOMAIN_NAME // domain name of the website (use 'localhost'
              // or create a virtual host in your web server)

Note that the <USERNAME>, <PASSWORD>, and <DB> in the commands below, must correspond to the "/*db parameters*/" in Config/Config.php and admin/Config/Config.php.

Back at the terminal, type:

  # mysql -u <USERNAME> -p

where <USERNAME> is the database user. Write the password and type the following command:

  > create database <DB>;

where <DB> is the database name you want to use. Close Mysql by typing the following command:

  > exit

Now you have to move inside the directory that contains the tables.sql file and type the following commands:

  # mysql -u <USERNAME> -p<PASSWORD> <DB> < tables.sql
  # mysql -u <USERNAME> -p<PASSWORD> <DB> < distros.sql
  # mysql -u <USERNAME> -p<PASSWORD> <DB> < admin/tables.sql

Now you have created the database named <DB> and populated it with the default accepted/recognized distros. This will also create the default web user having the following credentials:

  username: admin
  password: admin

Make sure that you change the password of this user!

* FIXME: apparently, the 'admin' user is not created sometimes. Find the root cause.

  > CREATE USER '<USERNAME>'@'localhost' IDENTIFIED BY '<PASSWORD>';
  > GRANT ALL ON <DB>.* TO '<USERNAME>'@'localhost' IDENTIFIED BY '<PASSWORD>' WITH GRANT OPTION;
  > FLUSH PRIVILEGES;

Create an Apache virtual host configuration pointing to the h-source directory (/var/www/h-source in the example below), enable it and reload the apache web server.  Here's a simple example Apache virtual host conf:

  <VirtualHost *:80>
    ServerName <DOMAIN_NAME>

    DocumentRoot /var/www/h-source

    <Directory /var/www/h-source>
      Options Indexes FollowSymLinks MultiViews
      AllowOverride All
      Order allow,deny
      allow from all
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
  </VirtualHost>

Ensure that the 'allowOverride' directive in the configuration file of your Apache server is active for the directory inside which you have saved the h-source files (and the index.php file). If it is not, then your URL won't be interpreted by the 'mod_rewrite' module (the website will be unusable). On a GNU/Linux system, the Apache configuration file is usually saved at /etc/apache2/apache2.conf.

Direct your browser to the following URL:

  http://<DOMAIN_NAME>/

where <DOMAIN_NAME> is the domain name you have previously set (eg: localhost). You should see the home page of the h-source software.

You will be able to login to the website using the 'admin' user and change the website preferences and the admin password.


== Account issues ==

If you want that the system can send e-mails you have to specify the name of the SMTP server that has to be used. Copy the file Application/Include/params.php.sample to Application/Include/params.php and set the following static attributes of the Website class:

  $mailServer = "";   // set the mail server (if $useSMTP = true)
  $generalMail = "";  // set the username of your mail account (always needed)
  $mailPassword = ""; // set the password of your mail account (if $useSMTP = true)
  $fromEmail = "";    // this is the "from address e-mail" used inside the mails
                      // sent by h-source (example: confirmation requesta e-mail,
                      // change password e-mail, ...)
  $useSMTP = true;    // if you want to use a SMTP account. It can be true or false.
                      // Set $useSMTP to false if you want that the software rely on
                      // the mail() PHP function.

You can also set these constants:

  $generalName = "";  // the string that you want to use inside the <title> tag of your website
  $projectName = "";  // the name of your project

To configure for the admin app, do the same for admin/Application/Include/params.php.sample.


== Configure the HTML template (right column, top notices, top menu, etc.) ==

Modify the file config.xml inside the ROOT directory of your h-source installation.

If you want to change the position of the config.xml file change the following static attribute of the Website class inside the Application/Include/params.php file:

  static public $xmlConfigFileFolder = ROOT; // the 'ROOT' constant is the path to the
                                             // base directory of your h-source install
                                             // (the directory containing this README)


== Change the homepage ==

Modify the PHP files inside the directory Application/Views/Home


== Change the hardware ==

Modify the PHP file Application/Include/hardware.php


== Change the allowed distributions ==

Modify the PHP file Application/Include/distributions.php


== Change the allowed languages ==

Modify the PHP file Application/Include/languages.php


== Fill the vendors table ==

After the installation, you have to fill the MySQL table containing the USB/PCI vendors IDs.  Note this corresponds to vendors for the USB/PCI interface, which are different from say the notebook vendors which are stored in Application/Include/hardware.php.

To carry out this task, use the scripts in the scripts sub-directory.

Change into the scripts/vendorid/ directory. Copy the file connect.php.sample to connect.php and set the following variables with the same values as your h-node instance:

  $host     = '<DOMAIN_NAME>';
  $user     = '<USERNAME>';
  $password = '<PASSWORD>';
  $dbName   = '<DB>';

You will find two files containing the list of vendors: pci.ids and usb.ids. If you want more up-to-date versions of those files then delete them and write the following commands (or download those files from the URLs indicated below):

  wget pciids.sourceforge.net/v2.2/pci.ids -O pci.ids
  wget http://www.linux-usb.org/usb.ids -O usb.ids

Be sure you have installed php-cli, then write the following command:

  php insert_vendors.php

It will fill the 'vendors' MySql table.


== Hacking with the EasyGiant PHP framework ==

h-source has been developed using the EasyGiant PHP framework. The EasyGiant PHP framework website is no longer online, but the documentation is archived by archive.org (<https://web.archive.org/web/20161027162658/http://www.easygiant.org/media/guide/20150326.pdf>).

The EasyGiant PHP framework forces the developer to adopt the MVC (model-view-controller) paradigm. According to this paradigm, each web page served is handled by a Controller, based on a Model, and represented by one or more View files. This is the classic MVC paradigm, which will be familiar to many readers. Those familiar with the MVC paradigm can probably skip reading this section.

For example, consider the following URL:

  http://www.h-node.org/wiki/page/en/h-source

We can split the above URL into four distinct parts:

- http://www.h-node.org -> the domain name
- wiki -> the controller, that is a PHP class
- page -> the public method of the controller class, used to serve the appropriate HTML
- en/h-source -> the query string, a list of slash ('/') separated arguments to the page method

The h-source source code includes the following file:

  Application/Controllers/WikiController.php

The WikiController.php file defines the controller class associated with the wiki feature. That class has a public method named: 'page', which requires two arguments: 'en' and 'h-source' (parsed from the URL query string: 'en/h-source') In this way, it is easy to find the PHP file which handles each HTTP request.

The model manages database queries, inserting new data to the database, updating old data and retrieving some data. Each model is a PHP class. All model classes are saved inside the Application/Models directory. Each model manages a single database table. In this case, the WikiModel.php file, the model PHP class, is used to manage the wiki MySQL table.

The view files are simple PHP files that contain the HTML code that forms the web page, mixed with some simple PHP instructions. All the logic is written inside the controller (WikiController.php) and the model (WikiModel.php).

All the view files used by a controller are saved inside the directory Application/Views or Application/Views/<controller>, where <controller> is the controller name. The view files placed inside Application/Views can be used by all controllers while the view files saved inside Application/Views/<controller> can be used only by the controller named <controller>.

So, in the case of the wiki (WikiController.php) controller, all view files are placed inside a directory:

  Application/Views/Wiki

The view file that serves the content of this page is Application/Views/Wiki/page.php


=== License ===

See LICENSES.txt in this code-base.


<!-- NOTE: this file is legal mediawiki syntax -->
