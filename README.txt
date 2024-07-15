== Introduction ==

=== h-source ===

h-source is web software to collect information from the Free Software community, about their computer hardware components, in order to present a searchable database of hardware which is known to work without proprietary software/drivers/firmware (eg: on FSF-endorsed distros, libre-only variants of Debian/FreedomBox, etc). It is an EasyGiant application, built upon the EasyGiant PHP framework.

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

* Web server with PHP and URL rewrite (such as Apache2 with mod-rewrite)
* MariaDB (any version), or MySQL (v5 or newer)
* php (currently, v7 and v8 supported)
* php-cli
* php-gd (optional, for captcha)
* php-mysql
* php-xml

NOTE: The list or dependencies above is based on the package names of debian-like distros, circa 2021. The list may be significantly different for other systems.

On a Debian-like system, the following commands should be sufficient:

  # apt install -q a2enmod apache2 mariadb-server
  # apt install -q libapache2-mod-php php php-cli php-gd php-mysql php-xml

On an Arch-like system, the following command should be sufficient:

  # pacman -Syu mariadb php-apache

For MariaDB 10.2.4+ or MySQL 5.7+, you will need to disable 'STRICT_TRANS_TABLES' SQL mode, in order to avoid insert/update errors due to NOT NULL columns without default values. Run this command in a SQL shell:

  > SET GLOBAL sql_mode = REPLACE(@@GLOBAL.SQL_MODE, 'STRICT_TRANS_TABLES', '');

* TODO: the above reads like an apology. Fix the code such that it can run in strict mode.


== Installation and configuration ==

=== Download, install, and configure the database ===

If you have not done so already, extract the release tarball or clone the VCS to your filesystem, then change into the h-source ROOT directory:

  $ su <WWW_USER>
  $ cd <WWW_ROOT>
  $ git clone https://git.savannah.gnu.org/git/h-source.git
  $ cd h-source

... where <WWW_ROOT> is the location where the website will be available to the web server (eg: /var/www/, /srv/http/, etc).

You need to create the MySQL database used by your h-source instance. Firstly, configure the application's database access.

Open a terminal and type:

  $ cp Config/Config.php{.sample,}
  $ cp admin/Config/Config.php{.sample,}

Now edit those configuration files. The following constants are mandatory:

* DB          // name of the database (the database we will create now)
* USER        // database user
* PWD         // database password
* HOST        // hostname of the database server (usually 'localhost')
* DOMAIN_NAME // domain name of the website (use 'localhost'
              // or create a virtual host in your web server)

=== Initialize the database ===

Back at the terminal, type:

  $ mariadb -u <USERNAME> -p
  > CREATE DATABASE <DB>;
  > exit

... where <USERNAME>, <PASSWORD>, and <DB> correspond to the "/*db parameters*/" <USER>, <PWD>, and <DB> in Config/Config.php and admin/Config/Config.php.

The files: tables.sql and admin/tables.sql contain SQL statements to initialize the database schema. The file: distros.sql (we will tend to later) contain SQL statements to populate the table of accepted/recognized distros.

Execute the following commands to initialize the database schema:

  $ mariadb -u <USERNAME> -p<PASSWORD> <DB> < tables.sql
  $ mariadb -u <USERNAME> -p<PASSWORD> <DB> < admin/tables.sql

* FIXME: admin/tables.sql tables are already created by tables.sql

Now you have created the database named <DB>. This will also create the default web user having the following credentials:

  username: admin
  password: admin

* FIXME: apparently, the 'admin' user is not created sometimes. Find the root cause.
* UPDATE: could be because admin/tables.sql is not usable, per the preceding FIXME:
          tables.sql adds 'admin' user to 'regusers' only
          admin/tables.sql adds 'admin' user to 'adminusers' only

Make sure that you change the password of this user!

  $ mariadb -u <USERNAME> -p
  > CREATE USER '<USERNAME>'@'localhost' IDENTIFIED BY '<PASSWORD>';
  > GRANT ALL ON <DB>.* TO '<USERNAME>'@'localhost' IDENTIFIED BY '<PASSWORD>' WITH GRANT OPTION;
  > FLUSH PRIVILEGES;
  > exit

=== Populate the distros table ===

Now, you should populate the table of allowed/recognized OS distributions:

  $ mariadb -u <USERNAME> -p<PASSWORD> <DB> < distros.sql

If you would like to change the distributions, modify the SQL file before running the command above.

=== Populate the vendors table ===

After the installation, you should populate the database table containing the USB/PCI vendors IDs.  Note that this corresponds to vendors for each specific hardware's USB/PCI interface, which are not necessarily the vendor/manufacturer of the complete product (laptop, USB dongle, etc) stored in Application/Include/hardware.php. To carry out this task, use the scripts in the scripts sub-directory.

Change into the scripts/vendorid/ directory. Copy the file connect.php.sample to connect.php; and set the following variables with the same values as Config/Config.php:

  $host     = '<DOMAIN_NAME>';
  $user     = '<USERNAME>';
  $password = '<PASSWORD>';
  $dbName   = '<DB>';

You will find two files containing the list of vendors: pci.ids and usb.ids. If you want more up-to-date versions of those files then delete them and write the following commands (or download those files from the URLs indicated below):

  wget pciids.sourceforge.net/v2.2/pci.ids -O pci.ids
  wget http://www.linux-usb.org/usb.ids -O usb.ids

Be sure you have installed php-cli, then write the following command, to populate the 'vendors' table:

  php insert_vendors.php

=== Configure the web server ===

Now that the database is established, configure the web server. Create an Apache virtual host configuration pointing to the h-source directory (/var/www/h-source in the example below), enable it, and reload the Apache web server.  Here's a simple example Apache virtual host conf:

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

Ensure that the 'allowOverride' directive in the configuration file of your Apache server is active for the directory inside which you have saved the h-source tree (the directory containing this README). If it is not, then your URL won't be interpreted by the 'mod_rewrite' module (the website will be unusable).

Finally (without going into detail about this), ensure that your Apache installation has 'mod_rewrite' and PHP support enabled, and that your PHP installation has the 'mysqli' extension enabled. On a GNU/Linux system, the Apache configuration file is usually stored at /etc/apache2/apache2.conf; and the PHP configuration file is usually stored at /etc/php/php.ini.

/etc/httpd/conf/httpd.conf:

  LoadModule rewrite_module modules/mod_rewrite.so
  LoadModule php_module modules/libphp.so
  AddHandler php-script .php
  Include conf/extra/php_module.conf

/etc/php/php.ini:

  extension=mysqli

On some systems (eg: debian-like) you may need to enable those modules with the `a2enmod` program, eg:

  # a2enmod rewrite

, or manually, eg:

  # ln -s ../mods-available/rewrite.load /etc/apache2/mods-enabled/rewrite.load

Enable URL re-writing with the .htaccess file:

  $ cp .htaccess{.sample,}

Now start or reload the web server.

SystemD (debian-like systems):

  # systemctl start apache2

SystemD (arch-like systems):

  # systemctl start httpd

OpenRC (Parabola):

  # rc-service httpd start

The h-node website should now be fully-operational. Direct your browser to the following URL:

  http://<DOMAIN_NAME>/

... where <DOMAIN_NAME> is the domain name (eg: localhost) as you have previously set in Config/Config.php and the Apache VirtualHost declaration. You should see the home page of your h-source installation. You will be able to login to the website using the 'admin' user and change the website preferences and the admin password.

=== Configure Email (optional) ===

If you want the h-source service to send e-mails, you must configure it for your SMTP server.
This is optional. However, if email is not configured, self-registration via the website will not be possible. You will need to manage users in the database manually.

Copy the file Application/Include/email.php.sample to Application/Include/email.php. For the companion 'admin' website, copy admin/Application/Include/email.php.sample to admin/Application/Include/email.php. Set the following constants:

  $emailServer = "";   // set the mail server (if $useSMTP = true)
  $emailLogin = "";    // set the username of your mail account (always needed)
  $emailPassword = ""; // set the password of your mail account (if $useSMTP = true)
  $emailFrom = "";     // this is the "from address e-mail" used inside the mails
                       // sent by h-source (example: confirmation requesta e-mail,
                       // change password e-mail, ...)
  $useSMTP = true;     // if you want to use a SMTP account. It can be true or false.
                       // Set $useSMTP to false if you want that the software rely on
                       // the mail() PHP function.


== Customization ==

=== Branding ===

Copy the file Application/Include/website.php.sample to Application/Include/website.php. For the companion 'admin' website, copy admin/Application/Include/website.php.sample to admin/Application/Include/website.php. The default values are adequate for testing/development. You may want to change the following website-related constants for production:

  $generalName = DOMAIN_NAME ;        // the display string for the HTML <title>
  $projectName = "My h-source" ;      // the project name for various web pages
  $allowAnonymousSubmission = 'yes' ; // should hardware data submissions require login

Note that if you keep $allowAnonymousSubmission -> 'yes' for a producion website, you will need to manually review and accept submissions from anonymous internet users - expect spam.

You can supply a custom logo by replacing Public/Img/title.png with a compatible image file. The image size should be 175x80 and the background color is #B7F18C.

=== Configure HTML layout ===

Modify the XML file config.xml in the h-source ROOT directory. This file declares the GUI layout (right column, top notices, top menu, etc.).

If you prefer, the location (though not the filename) of the config.xml file can be changed in the file Application/Include/website.php:

  $xmlConfigFileFolder = ROOT; // the 'ROOT' constant is the path to the
                               // base directory of your h-source install
                               // (the directory containing this README)

If you prefer not to use config.xml, that also can be changed in the file Application/Include/website.php:

  $useXmlConfigFile = true; // whether or not the layout will be based on config.xml

=== Change the homepage ===

Modify the PHP files inside the directory Application/Views/Home.

=== Change the hardware ===

Modify the PHP file Application/Include/hardware.php.

=== Change the allowed languages ===

Modify the PHP file Application/Include/languages.php.


== Hacking ==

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

=== Helper scripts ===

The script scripts/generate-helpers will create some helper scripts, useful for development and trouble-shooting.

* scripts/monitor-log - tail the apache error log file, with meta-data removed
                        for readability
* test/cucumber-watch - run the test suite whenever any file under features/
                        is modified -requires 'inotify-tools'

=== Testing ===

A BDD-style test suite (aka: user-acceptance tests) is included under the test/
directory. Refer to test/README.testing for details.

=== Debugging ===

By default, h-source will log errors to the default apache log file: /var/log/httpd/error_log. You can drop-in your own debug traces by inserting:

  error_log("interesting variable: '$a_variable'")             # log the value of a variable
  error_log("interesting array: " . print_r($an_array , true)) # dump an interesting array

The following helper script prints the log in real-time, with meta-data removed for readability:

  $ scripts/monitor-log


== License ==

See LICENSES.txt in this code-base.


<!-- NOTE: this file is legal mediawiki syntax -->
