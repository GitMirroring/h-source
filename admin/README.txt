
== Introduction ==

h-admin is a web software that has to be used together with h-source. It is formed by a set of files used to administrate the h-source tables


== Installation and configuration ==

In order to use h-source you have to install h-source (you can't use h-admin if you have not installed h-source before). In order to install h-source read the README.txt file inside the h-source package

In order to use h-admin you have to usa the same database already created for h-source. You have only to add some (5) new tables.

The new tables that have to be created are written inside the file tables.sql (of the h-admin package).

After you have created the new tables as indicated inside the tables.sql file, open the Config/Config.php file

The following constants are mandatory:

* DB          // name of the database (the database we will create now)
* USER        // database user
* PWD         // database password
* HOST        // hostname of the database server (usually 'localhost')
* DOMAIN_NAME // domain name of the website (use 'localhost'
              // or create a virtual host in your web server)

Now you have to copy the extracted h-admin files inside the DocumentRoot of your server. You can choose to leave all the files inside the DocumentRoot or not, see the explanations in this page (http://www.easygiant.org/learn/index/6).

The h-node website should now be fully-operational. Direct your browser to the following URL:

  http://<DOMAIN_NAME>/admin/

... where <DOMAIN_NAME> is the domain name (eg: localhost) as you have previously set in admin/Config/Config.php and the Apache VirtualHost declaration. You should see the login page of your h-admin installation. You will be able to login to the website using the 'admin' user and change the website preferences and the admin password.

user: admin
password: admin


== Learn the EasyGiant PHP framework ==

Since h-admin is an application of the EasyGiant PHP framework you can use the EasyGiant features in order to modify the h-admin source code. Visit www.easygiant.org



=== License ===

See LICENSES.txt in this code-base.


<!-- NOTE: this file is legal mediawiki syntax -->
