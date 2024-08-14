Feature: Navigation

  Scenario: Navigate to Hardware Index
  When I visit the home page
  And  I click on "Hardware"
  Then I should see the title: "Hardware"
  And  I should see the breadcrumbs: "Home » Hardware"
  And  I should see the text: "Notebooks, netbooks, tablet PC"
  And  I should see the text: "Wifi cards"
  And  I should see the text: "Video cards"
  And  I should see the text: "Printers and multifunction"
  And  I should see the text: "Scanners"
  And  I should see the text: "3G cards"
  And  I should see the text: "Sound cards"
  And  I should see the text: "Webcams"
  And  I should see the text: "Bluetooth devices"
  And  I should see the text: "TV/Video/FM acquisition cards"
  And  I should see the text: "Fingerprint readers"
  And  I should see the text: "Ethernet cards"
  And  I should see the text: "SD card readers"
  And  I should see the text: "Modems and ADSL cards"
  And  I should see the text: "RAID adapters"
  And  I should see the text: "Host Controllers"


  Scenario Outline: Navigate to Device Index
  When I visit the hardware page
  And  I click on <link_text>
  Then I should be on the <type> page
  Examples:
    | type               | link_text                        |
    | notebooks          | "Notebooks, netbooks, tablet PC" |
    | wifis              | "Wifi cards"                     |
    | videocards         | "Video cards"                    |
    | printers           | "Printers and multifunction"     |
    | scanners           | "Scanners"                       |
    | threegcards        | "3G cards"                       |
    | soundcards         | "Sound cards"                    |
    | webcams            | "Webcams"                        |
    | bluetooth          | "Bluetooth devices"              |
    | acquisitioncards   | "TV/Video/FM acquisition cards"  |
    | fingerprintreaders | "Fingerprint readers"            |
    | ethernetcards      | "Ethernet cards"                 |
    | sdcardreaders      | "SD card readers"                |
    | modems             | "Modems and ADSL cards"          |
    | raidadapters       | "RAID adapters"                  |
    | hostcontrollers    | "Host Controllers"               |


  Scenario Outline: Navigate to Device
  Given a '<type>' item exists for <model_name>
  When  I visit the <type>s page
  And   I click on <model_name>
  Then  I should be on the show '<type>' page for <model_name>
  Examples:
    | type              | model_name                    |
    | notebook          | "Olimex Teres"                |
    | wifi              | "Libre PCI Wifi"              |
    | videocard         | "Libre PCI Videocard"         |
    | printer           | "Libre PCI Printer"           |
    | scanner           | "Libre PCI Scanner"           |
    | threegcard        | "Libre PCI Threegcard"        |
    | soundcard         | "Libre PCI Soundcard"         |
    | webcam            | "Libre PCI Webcam"            |
    | bluetooth         | "Libre PCI Bluetooth"         |
    | acquisitioncard   | "Libre PCI Acquisitioncard"   |
    | fingerprintreader | "Libre PCI Fingerprintreader" |
    | ethernetcard      | "Libre PCI Ethernetcard"      |
    | sdcardreader      | "Libre PCI Sdcardreader"      |
    | modem             | "Libre PCI Modem"             |
    | raidadapter       | "Libre PCI Raidadapter"       |
    | hostcontroller    | "Libre PCI Hostcontroller"    |


  Scenario Outline: Navigate to Add Device
  When I visit the <type> page
  And  I click on <link_text>
  When I should be on the add <type> page
  Examples:
    | type              | link_text                         |
    | notebook          | "Insert a new Notebook"           |
    | wifi              | "Insert a new Wifi Card"          |
    | videocard         | "Insert a new Video Card"         |
    | printer           | "Insert a new Printer"            |
    | scanner           | "Insert a new Scanner"            |
    | threegcard        | "Insert a new 3G-card"            |
    | soundcard         | "Insert a new Sound Card"         |
    | webcam            | "Insert a new Webcam"             |
    | bluetooth         | "Insert a new Bluetooth Device"   |
    | acquisitioncard   | "Insert a new Acquisition Card"   |
    | fingerprintreader | "Insert a new Fingerprint Reader" |
    | ethernetcard      | "Insert a new Ethernet Card"      |
    | sdcardreader      | "Insert a new SD Card Reader"     |
    | modem             | "Insert a new Modem"              |
    | raidadapter       | "Insert a new RAID Adapter"       |
    | hostcontroller    | "Insert a new Host Controller"    |


  Scenario: Navigate to Device Talk
  Given a '<device_type>' item exists for <model_name>
  And   I am logged in as: "htest-user"
  When  I visit the show '<device_type>' page for <model_name>
  And   I click the "talk" button
  Then  I should be on the '<device_type>' talk page for <model_name>
  Examples:
  | device_type       | model_name                    |
  | wifi              | "Libre PCI Wifi"              |
  | videocard         | "Libre PCI Videocard"         |
  | printer           | "Libre PCI Printer"           |
  | scanner           | "Libre PCI Scanner"           |
  | threegcard        | "Libre PCI Threegcard"        |
  | soundcard         | "Libre PCI Soundcard"         |
  | webcam            | "Libre PCI Webcam"            |
  | bluetooth         | "Libre PCI Bluetooth"         |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   |
  | fingerprintreader | "Libre PCI Fingerprintreader" |
  | ethernetcard      | "Libre PCI Ethernetcard"      |
  | sdcardreader      | "Libre PCI Sdcardreader"      |
  | modem             | "Libre PCI Modem"             |
  | raidadapter       | "Libre PCI Raidadapter"       |
  | hostcontroller    | "Libre PCI Hostcontroller"    |


  Scenario: Navigate to Issues Index
  When I visit the home page
  And  I click on "Issues"
  Then I should be on the issues page


  Scenario: Navigate to Issue
  Given a user: "htest-user" is registered
  And   an 'issue' item exists for "Testing Ticket"
  When  I visit the issues page
  And   I click on "Testing Ticket"
  Then  I should be on the show 'issue' page for "Testing Ticket"


  Scenario: Navigate to Search
  When I visit the home page
  And  I click on "Search"
  Then I should be on the search page


  Scenario: Navigate to Wiki
  When I visit the home page
  And  I click on "Wiki"
  Then I should be on the wiki page


  Scenario: Navigate to Add Wiki
  Given I am logged in as: "htest-user"
  When  I visit the wiki page
  And   I click on "Would you like to insert it?"
  Then  I should be on the add wiki page


  # TODO: this will not apply when testing against production
  Scenario: Navigate to Add Wiki - Logged-Out (redirect)
  Given I am not logged in
  When  I visit the wiki page
  And   I click on "Would you like to insert it?"
  Then  I should be on the login page

  When  I log in as: "htest-user"
  Then  I should be on the add wiki page


  Scenario: Navigate to Hardware History
  When I visit the home page
  And  I click on "watch all modifications"
  Then I should be on the hardware history page


  Scenario: Navigate to a Member Profile
  Given a user: "htest-user" is registered
  And   a user profile is completed for user: "htest-user"
  And   a 'notebook' item exists for "Olimex Teres"
  When  I visit the home page
  And   I click on "htest-user"
  Then  I should be on the profile page for "htest-user"


  Scenario: Navigate to a My Profile
  Given a user: "htest-user" is registered
  And   a user profile is completed for user: "htest-user"
  And   I am logged in as: "htest-user"
  When  I visit the home page
  And   I click on "control panel"
  Then  I should be on the control panel page

  When  I click on "View your public profile"
  Then  I should be on the profile page for "htest-user"


  Scenario: Navigate to the Edit Profile Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Edit your profile"
  Then  I should be on the edit profile page


  Scenario: Navigate to the Change Email Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Change your e-mail address"
  Then  I should be on the change email page


  Scenario: Navigate to the Change Password Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Change your password"
  Then  I should be on the change password page


  Scenario: Navigate to the Delete Account Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Delete your account"
  Then  I should be on the delete account page
