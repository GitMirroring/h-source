Feature: Devices

  Background:
  Given a user: "htest-user" is registered
  And   no testing items exist


  Scenario Outline: Device Index Meta
  When I visit the <device_type> page
  Then I should see the title: <title>
  And  I should see the breadcrumbs: <breadcrumbs>
  Examples:
  | device_type       | title                 | breadcrumbs                             |
  | wifi              | "Wifi"                | "Home » Hardware » wifi cards"          |
  | videocard         | "Video Cards"         | "Home » Hardware » video cards"         |
  | printer           | "Printers"            | "Home » Hardware » printers"            |
  | scanner           | "Scanners"            | "Home » Hardware » scanners"            |
  | threegcard        | "3G Cards"            | "Home » Hardware » 3G-cards"            |
  | soundcard         | "Sound Cards"         | "Home » Hardware » sound cards"         |
  | webcam            | "Webcams"             | "Home » Hardware » webcams"             |
  | bluetooth         | "Bluetooth"           | "Home » Hardware » bluetooth devices"   |
  | acquisitioncard   | "Acquisition Cards"   | "Home » Hardware » acquisition cards"   |
  | fingerprintreader | "Fingerprint Readers" | "Home » Hardware » fingerprint readers" |
  | ethernetcard      | "Ethernet Cards"      | "Home » Hardware » ethernet cards"      |
  | sdcardreader      | "SD Card Readers"     | "Home » Hardware » SD card readers"     |
  | modem             | "Modems"              | "Home » Hardware » modems"              |
  | raidadapter       | "RAID Adapters"       | "Home » Hardware » RAID adapters"       |
  | hostcontroller    | "Host Controllers"    | "Home » Hardware » host controllers"    |


  Scenario Outline: Device Meta
  Given a '<device_type>' item exists for <model_name>
  When  I visit the show '<device_type>' page for <model_name>
  Then  I should see the title: <model_name>
  And   I should see the breadcrumbs: <breadcrumbs>
  Examples:
  | device_type       | model_name                    | breadcrumbs                                                           |
  | wifi              | "Libre PCI Wifi"              | "Home » Hardware » wifi cards » Libre PCI Wifi"                       |
  | videocard         | "Libre PCI Videocard"         | "Home » Hardware » video cards » Libre PCI Videocard"                 |
  | printer           | "Libre PCI Printer"           | "Home » Hardware » printers » Libre PCI Printer"                      |
  | scanner           | "Libre PCI Scanner"           | "Home » Hardware » scanners » Libre PCI Scanner"                      |
  | threegcard        | "Libre PCI Threegcard"        | "Home » Hardware » 3G-cards » Libre PCI Threegcard"                   |
  | soundcard         | "Libre PCI Soundcard"         | "Home » Hardware » sound cards » Libre PCI Soundcard"                 |
  | webcam            | "Libre PCI Webcam"            | "Home » Hardware » webcams » Libre PCI Webcam"                        |
  | bluetooth         | "Libre PCI Bluetooth"         | "Home » Hardware » bluetooth devices » Libre PCI Bluetooth"           |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   | "Home » Hardware » acquisition cards » Libre PCI Acquisitioncard"     |
  | fingerprintreader | "Libre PCI Fingerprintreader" | "Home » Hardware » fingerprint readers » Libre PCI Fingerprintreader" |
  | ethernetcard      | "Libre PCI Ethernetcard"      | "Home » Hardware » ethernet cards » Libre PCI Ethernetcard"           |
  | sdcardreader      | "Libre PCI Sdcardreader"      | "Home » Hardware » SD card readers » Libre PCI Sdcardreader"          |
  | modem             | "Libre PCI Modem"             | "Home » Hardware » modems » Libre PCI Modem"                          |
  | raidadapter       | "Libre PCI Raidadapter"       | "Home » Hardware » RAID adapters » Libre PCI Raidadapter"             |
  | hostcontroller    | "Libre PCI Hostcontroller"    | "Home » Hardware » host controllers » Libre PCI Hostcontroller"       |


  Scenario Outline: Add Device Meta
  When  I visit the add <device_type> page
  Then  I should see the title: <title>
  And   I should see the breadcrumbs: <breadcrumbs>
  Examples:
  | device_type       | title                | breadcrumbs                                      |
  | wifi              | "Wifi"               | "Home » Hardware » wifi cards » Insert"          |
  | videocard         | "Video Card"         | "Home » Hardware » video cards » Insert"         |
  | printer           | "Printer"            | "Home » Hardware » printers » Insert"            |
  | scanner           | "Scanner"            | "Home » Hardware » scanners » Insert"            |
  | threegcard        | "3G Card"            | "Home » Hardware » 3G-cards » Insert"            |
  | soundcard         | "Sound Card"         | "Home » Hardware » sound cards » Insert"         |
  | webcam            | "Webcam"             | "Home » Hardware » webcams » Insert"             |
  | bluetooth         | "Bluetooth"          | "Home » Hardware » bluetooth devices » Insert"   |
  | acquisitioncard   | "Acquisition Card"   | "Home » Hardware » acquisition cards » Insert"   |
  | fingerprintreader | "Fingerprint Reader" | "Home » Hardware » fingerprint readers » Insert" |
  | ethernetcard      | "Ethernet Card"      | "Home » Hardware » ethernet cards » Insert"      |
  | sdcardreader      | "SD Card Reader"     | "Home » Hardware » SD card readers » Insert"     |
  | modem             | "Modem"              | "Home » Hardware » modems » Insert"              |
  | raidadapter       | "RAID Adapter"       | "Home » Hardware » RAID adapters » Insert"       |
  | hostcontroller    | "Host Controller"    | "Home » Hardware » host controllers » Insert"    |


  Scenario Outline: Device Talk Meta
  Given a '<device_type>' item exists for <model_name>
  When  I visit the '<device_type>' talk page for <model_name>
  Then  I should see the title: "Talk"
  And   I should see the breadcrumbs: <breadcrumbs>
  Examples:
  | device_type       | model_name                    | breadcrumbs                                                                  |
  | wifi              | "Libre PCI Wifi"              | "Home » Hardware » wifi cards » Libre PCI Wifi » Talk"                       |
  | videocard         | "Libre PCI Videocard"         | "Home » Hardware » video cards » Libre PCI Videocard » Talk"                 |
  | printer           | "Libre PCI Printer"           | "Home » Hardware » printers » Libre PCI Printer » Talk"                      |
  | scanner           | "Libre PCI Scanner"           | "Home » Hardware » scanners » Libre PCI Scanner » Talk"                      |
  | threegcard        | "Libre PCI Threegcard"        | "Home » Hardware » 3G-cards » Libre PCI Threegcard » Talk"                   |
  | soundcard         | "Libre PCI Soundcard"         | "Home » Hardware » sound cards » Libre PCI Soundcard » Talk"                 |
  | webcam            | "Libre PCI Webcam"            | "Home » Hardware » webcams » Libre PCI Webcam » Talk"                        |
  | bluetooth         | "Libre PCI Bluetooth"         | "Home » Hardware » bluetooth devices » Libre PCI Bluetooth » Talk"           |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   | "Home » Hardware » acquisition cards » Libre PCI Acquisitioncard » Talk"     |
  | fingerprintreader | "Libre PCI Fingerprintreader" | "Home » Hardware » fingerprint readers » Libre PCI Fingerprintreader » Talk" |
  | ethernetcard      | "Libre PCI Ethernetcard"      | "Home » Hardware » ethernet cards » Libre PCI Ethernetcard » Talk"           |
  | sdcardreader      | "Libre PCI Sdcardreader"      | "Home » Hardware » SD card readers » Libre PCI Sdcardreader » Talk"          |
  | modem             | "Libre PCI Modem"             | "Home » Hardware » modems » Libre PCI Modem » Talk"                          |
  | raidadapter       | "Libre PCI Raidadapter"       | "Home » Hardware » RAID adapters » Libre PCI Raidadapter » Talk"             |
  | hostcontroller    | "Libre PCI Hostcontroller"    | "Home » Hardware » host controllers » Libre PCI Hostcontroller » Talk"       |


  Scenario Outline: View Device Index
  When  I visit the <device_type> page
  Then  I should see the text: <heading>
  And   I should see the text: <result>
  And   I should see the text: "The contents of this page are in the Public Domain"
  Examples:
  | device_type       | heading                       | result                         |
  | wifi              | "List of wifi"                | "No wifi cards found"          |
  | videocard         | "List of video cards"         | "No video cards found"         |
  | printer           | "List of printers"            | "No printers found"            |
  | scanner           | "List of scanners"            | "No scanners found"            |
  | threegcard        | "List of 3G-cards"            | "No 3G Cards found"            |
  | soundcard         | "List of sound cards"         | "No sound cards found"         |
  | webcam            | "List of webcams"             | "No webcams found"             |
  | bluetooth         | "List of bluetooth devices"   | "No bluetooth devices found"   |
  | acquisitioncard   | "List of acquisition cards"   | "No acquisition cards found"   |
  | fingerprintreader | "List of fingerprint readers" | "No fingerprint readers found" |
  | ethernetcard      | "List of ethernet cards"      | "No ethernet cards found"      |
  | sdcardreader      | "List of SD card readers"     | "No SD card readers found"     |
  | modem             | "List of modems"              | "No modems found"              |
  | raidadapter       | "List of RAID adapters"       | "No RAID adapters found"       |
  | hostcontroller    | "List of host controllers"    | "No host controllers found"    |


  Scenario Outline: View Add Device
  When  I visit the add <device_type> page
  Then  I should see the text: <heading>
  And   I should see the text: "Any text submitted by you will be put in the Public Domain"
  And   I should see the text: "Your contribution won't be published"
  And   I should see the text: "The contents of this page are in the Public Domain"
  And   I should see the text: "Please read the guidelines on how to compile"
  Examples:
  | device_type       | heading                       |
  | wifi              | "Insert - Wifi Card"          |
  | videocard         | "Insert - Video Card"         |
  | printer           | "Insert - Printer"            |
  | scanner           | "Insert - Scanner"            |
  | threegcard        | "Insert - 3G-card"            |
  | soundcard         | "Insert - Sound Card"         |
  | webcam            | "Insert - Webcam"             |
  | bluetooth         | "Insert - Bluetooth"          |
  | acquisitioncard   | "Insert - Acquisition Card"   |
  | fingerprintreader | "Insert - Fingerprint Reader" |
  | ethernetcard      | "Insert - Ethernet Card"      |
  | sdcardreader      | "Insert - SD Card Reader"     |
  | modem             | "Insert - Modem"              |
  | raidadapter       | "Insert - RAID Adapter"       |
  | hostcontroller    | "Insert - Host Controller"    |


  Scenario Outline: Device Description Preview
  When  I visit the add <device_type> page
  Then  I should not see the text: "Description entry preview:"

  When  I fill in the 'model' box with: <model_name>
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the <model_name>
  And   I select the "parabola" radio button for "distribution"
  And   I fill in the 'description' box with: <description>
  And   I click the "Preview" button
  Then  I should still be on the add <device_type> page
  And   I should see the breadcrumbs: <breadcrumbs>
  And   I should see the text: "Description entry preview:"
  And   I should see the text: <description> within: 'preview'
  And   I should see the text: <description> within: 'description input'
  Examples:
  | device_type       | model_name                    | description                             | breadcrumbs                                      |
  | wifi              | "Libre PCI Wifi"              | "this is a Libre PCI Wifi"              | "Home » Hardware » wifi cards » Insert"          |
  | videocard         | "Libre PCI Videocard"         | "this is a Libre PCI Videocard"         | "Home » Hardware » video cards » Insert"         |
  | printer           | "Libre PCI Printer"           | "this is a Libre PCI Printer"           | "Home » Hardware » printers » Insert"            |
  | scanner           | "Libre PCI Scanner"           | "this is a Libre PCI Scanner"           | "Home » Hardware » scanners » Insert"            |
  # | threegcard        | "Libre PCI 3G-card"           | "this is a Libre PCI 3G-card"           | "Home » Hardware » 3G-cards » Insert"            |
  | threegcard        | "Libre PCI Threegcard"        | "this is a Libre PCI 3G-card"           | "Home » Hardware » 3G-cards » Insert"            |
  | soundcard         | "Libre PCI Soundcard"         | "this is a Libre PCI Soundcard"         | "Home » Hardware » sound cards » Insert"         |
  | webcam            | "Libre PCI Webcam"            | "this is a Libre PCI Webcam"            | "Home » Hardware » webcams » Insert"             |
  | bluetooth         | "Libre PCI Bluetooth"         | "this is a Libre PCI Bluetooth"         | "Home » Hardware » bluetooth devices » Insert"   |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   | "this is a Libre PCI Acquisitioncard"   | "Home » Hardware » acquisition cards » Insert"   |
  | fingerprintreader | "Libre PCI Fingerprintreader" | "this is a Libre PCI Fingerprintreader" | "Home » Hardware » fingerprint readers » Insert" |
  | ethernetcard      | "Libre PCI Ethernetcard"      | "this is a Libre PCI Ethernetcard"      | "Home » Hardware » ethernet cards » Insert"      |
  | sdcardreader      | "Libre PCI Sdcardreader"      | "this is a Libre PCI Sdcardreader"      | "Home » Hardware » SD card readers » Insert"     |
  | modem             | "Libre PCI Modem"             | "this is a Libre PCI Modem"             | "Home » Hardware » modems » Insert"              |
  | raidadapter       | "Libre PCI Raidadapter"       | "this is a Libre PCI Raidadapter"       | "Home » Hardware » RAID adapters » Insert"       |
  | hostcontroller    | "Libre PCI Hostcontroller"    | "this is a Libre PCI Hostcontroller"    | "Home » Hardware » host controllers » Insert"    |


  Scenario Outline: Add a Device with the Bare-Minimum Parameters
  Given I am logged in as: "htest-user"
  When  I visit the add <device_type> page
  And   I click the "Save" button
  Then  I should see the text: "The model name was not specified"
  And   I should see the text: "The VendorID:ProductID code was not specified"

  When  I fill in the 'model' box with: <model_name>
  And   I click the "Save" button
  Then  I should not see the text: "The model name was not specified"
  But   I should see the text: "The VendorID:ProductID code was not specified"

  When  I clear the 'model' box
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the <model_name>
  And   I click the "Save" button
  Then  I should see the text: "The model name was not specified"
  But   I should not see the text: "The VendorID:ProductID code was not specified"

  When  I fill in the 'model' box with: <model_name>
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the <model_name>
  And   I click the "Save" button
  Then  I should be on the show '<device_type>' page for <model_name>
  And   I should see the text: <model_text>
  And   I should see the text: "vendor: Illegal Vendor ID"
  And   I should see the text: <viddid_text>
  And   I should see the text: "year of commercialization: not-specified"
  And   I should see the text: "interface: not-specified"
  And   I should see the text: "tested on: Other"
  And   I should see the text: <works_text>
  And   I should see the text: "The contents of this page are in the Public Domain"
  But   I should not see the text: "The model name was not specified"
  And   I should not see the text: "The VendorID:ProductID code was not specified"
  And   I should not see the text: "The device page has to be approved"
  Examples:
  | device_type       | model_name                    | model_text                             | viddid_text                                                          | works_text                                                   |
  | wifi              | "Libre PCI Wifi"              | "model: Libre PCI Wifi"                | "VendorID:ProductID code of the device: Libre PCI Wifi"              | "does it work with free software? yes"                       |
  | videocard         | "Libre PCI Videocard"         | "model: Libre PCI Videocard"           | "VendorID:ProductID code of the device: Libre PCI Videocard"         | "does it work with free software? yes, with 3D acceleration" |
  | printer           | "Libre PCI Printer"           | "model: Libre PCI Printer"             | "VendorID:ProductID code of the device: Libre PCI Printer"           | "compatibility with free software: A-Full"                   |
  | scanner           | "Libre PCI Scanner"           | "model: Libre PCI Scanner"             | "VendorID:ProductID code of the device: Libre PCI Scanner"           | "compatibility with free software: A-Full"                   |
  | threegcard        | "Libre PCI Threegcard"        | "model: Libre PCI Threegcard"          | "VendorID:ProductID code of the device: Libre PCI Threegcard"        | "does it work with free software? yes"                       |
  | soundcard         | "Libre PCI Soundcard"         | "model: Libre PCI Soundcard"           | "VendorID:ProductID code of the device: Libre PCI Soundcard"         | "does it work with free software? yes"                       |
  | webcam            | "Libre PCI Webcam"            | "model: Libre PCI Webcam"              | "VendorID:ProductID code of the device: Libre PCI Webcam"            | "does it work with free software? yes"                       |
  | bluetooth         | "Libre PCI Bluetooth"         | "model: Libre PCI Bluetooth"           | "VendorID:ProductID code of the device: Libre PCI Bluetooth"         | "does it work with free software? yes"                       |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   | "model: Libre PCI Acquisitioncard"     | "VendorID:ProductID code of the device: Libre PCI Acquisitioncard"   | "does it work with free software? yes"                       |
  | fingerprintreader | "Libre PCI Fingerprintreader" | "model: Libre PCI Fingerprintreader"   | "VendorID:ProductID code of the device: Libre PCI Fingerprintreader" | "does it work with free software? yes"                       |
  | ethernetcard      | "Libre PCI Ethernetcard"      | "model: Libre PCI Ethernetcard"        | "VendorID:ProductID code of the device: Libre PCI Ethernetcard"      | "does it work with free software? yes"                       |
  | sdcardreader      | "Libre PCI Sdcardreader"      | "model: Libre PCI Sdcardreader"        | "VendorID:ProductID code of the device: Libre PCI Sdcardreader"      | "does it work with free software? yes"                       |
  | modem             | "Libre PCI Modem"             | "model: Libre PCI Modem"               | "VendorID:ProductID code of the device: Libre PCI Modem"             | "does it work with free software? yes"                       |
  | raidadapter       | "Libre PCI Raidadapter"       | "model: Libre PCI Raidadapter"         | "VendorID:ProductID code of the device: Libre PCI Raidadapter"       | "does it work with free software? yes"                       |
  | hostcontroller    | "Libre PCI Hostcontroller"    | "model: Libre PCI Hostcontroller"      | "VendorID:ProductID code of the device: Libre PCI Hostcontroller"    | "does it work with free software? yes"                       |


  Scenario Outline: Add a Device with Complete Parameters
  Given I am logged in as: "htest-user"
  When  I visit the add <device_type> page
  And   I fill in the 'model' box with: <model_name>
  And   I fill in the 'other_names' box with: "USB Thing-a-mo-bob"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the <model_name>
  And   I select the "2024" option for "comm_year"
  And   I select the "USB" option for "interface"
  And   I select the "parabola" radio button for "distribution"
  And   I fill in the 'kernel' box with: "2.6.35-28-generic , 2.6.38-11"
  And   I select the <is_libre_value> option for <is_libre_field>
  And   I fill in the 'driver' box with: "libre.so"
  And   I fill in the 'description' box with: <desc_text>
  And   I click the "Save" button
  Then  I should be on the show '<device_type>' page for <model_name>
  And   I should see the text: <model_text>
  And   I should see the text: "possible other names of the device: USB Thing-a-mo-bob"
  And   I should see the text: "vendor: Illegal Vendor ID "
  And   I should see the text: <viddid_text>
  And   I should see the text: "year of commercialization: 2024"
  And   I should see the text: "interface: USB"
  And   I should see the text: "tested on: Parabola GNU/Linux-libre"
  And   I should see the text: "tested with the following kernel libre: 2.6.35-28-generic  2.6.38-11"
  And   I should see the text: <works_text>
  And   I should see the text: "free driver used: libre.so"
  And   I should see the text: <desc_text> within: 'description'
  But   I should not see the text: "The device page has to be approved"
  Examples:
  | device_type       | model_name                    | is_libre_value | is_libre_field        | desc_text                               | model_text                             | viddid_text                                                          | works_text                                 |
  | wifi              | "Libre PCI Wifi"              | "no"           | "wifi_works"          | "this is a Libre PCI Wifi"              | "model: Libre PCI Wifi"                | "VendorID:ProductID code of the device: Libre PCI Wifi"              | "does it work with free software? no"      |
  | videocard         | "Libre PCI Videocard"         | "no"           | "video_card_works"    | "this is a Libre PCI Videocard"         | "model: Libre PCI Videocard"           | "VendorID:ProductID code of the device: Libre PCI Videocard"         | "does it work with free software? no"      |
  | printer           | "Libre PCI Printer"           | "B-Partial"    | "compatibility"       | "this is a Libre PCI Printer"           | "model: Libre PCI Printer"             | "VendorID:ProductID code of the device: Libre PCI Printer"           | "compatibility with free software: B-Partial" |
  | scanner           | "Libre PCI Scanner"           | "B-Partial"    | "compatibility"       | "this is a Libre PCI Scanner"           | "model: Libre PCI Scanner"             | "VendorID:ProductID code of the device: Libre PCI Scanner"           | "compatibility with free software: B-Partial" |
  | threegcard        | "Libre PCI Threegcard"        | "no"           | "wifi_works"          | "this is a Libre PCI Threegcard"        | "model: Libre PCI Threegcard"          | "VendorID:ProductID code of the device: Libre PCI Threegcard"        | "does it work with free software? no"      |
  | soundcard         | "Libre PCI Soundcard"         | "no"           | "sound_card_works"    | "this is a Libre PCI Soundcard"         | "model: Libre PCI Soundcard"           | "VendorID:ProductID code of the device: Libre PCI Soundcard"         | "does it work with free software? no"      |
  | webcam            | "Libre PCI Webcam"            | "no"           | "webcam_works"        | "this is a Libre PCI Webcam"            | "model: Libre PCI Webcam"              | "VendorID:ProductID code of the device: Libre PCI Webcam"            | "does it work with free software? no"      |
  | bluetooth         | "Libre PCI Bluetooth"         | "no"           | "bluetooth_works"     | "this is a Libre PCI Bluetooth"         | "model: Libre PCI Bluetooth"           | "VendorID:ProductID code of the device: Libre PCI Bluetooth"         | "does it work with free software? no"      |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   | "no"           | "compatibility"       | "this is a Libre PCI Acquisitioncard"   | "model: Libre PCI Acquisitioncard"     | "VendorID:ProductID code of the device: Libre PCI Acquisitioncard"   | "does it work with free software? no"      |
  | fingerprintreader | "Libre PCI Fingerprintreader" | "no"           | "fingerprint_works"   | "this is a Libre PCI Fingerprintreader" | "model: Libre PCI Fingerprintreader"   | "VendorID:ProductID code of the device: Libre PCI Fingerprintreader" | "does it work with free software? no"      |
  | ethernetcard      | "Libre PCI Ethernetcard"      | "no"           | "ethernet_card_works" | "this is a Libre PCI Ethernetcard"      | "model: Libre PCI Ethernetcard"        | "VendorID:ProductID code of the device: Libre PCI Ethernetcard"      | "does it work with free software? no"      |
  | sdcardreader      | "Libre PCI Sdcardreader"      | "no"           | "sd_card_works"       | "this is a Libre PCI Sdcardreader"      | "model: Libre PCI Sdcardreader"        | "VendorID:ProductID code of the device: Libre PCI Sdcardreader"      | "does it work with free software? no"      |
  | modem             | "Libre PCI Modem"             | "no"           | "compatibility"       | "this is a Libre PCI Modem"             | "model: Libre PCI Modem"               | "VendorID:ProductID code of the device: Libre PCI Modem"             | "does it work with free software? no"      |
  | raidadapter       | "Libre PCI Raidadapter"       | "no"           | "compatibility"       | "this is a Libre PCI Raidadapter"       | "model: Libre PCI Raidadapter"         | "VendorID:ProductID code of the device: Libre PCI Raidadapter"       | "does it work with free software? no"      |
  | hostcontroller    | "Libre PCI Hostcontroller"    | "no"           | "compatibility"       | "this is a Libre PCI Hostcontroller"    | "model: Libre PCI Hostcontroller"      | "VendorID:ProductID code of the device: Libre PCI Hostcontroller"    | "does it work with free software? no"      |


  Scenario Outline: Add an Device from Unknown Vendor
  Given I am logged in as: "htest-user"
  When  I visit the add <device_type> page
  And   I fill in the 'model' box with: <model_name>
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Unknown PCI Device"
  And   I click the "Save" button
  Then  I should still be on the add <device_type> page
  And   I should see the text: "The specified vendor/device ID is not in our database"
  But   I should not see the text: "The device page has to be approved"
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


  Scenario Outline: Add a Duplicate Device
  Given I am logged in as: "htest-user"
  When  I visit the add <device_type> page
  And   I fill in the 'model' box with: <model_name>
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the <model_name>
  And   I click the "Save" button
  Then  I should be on the show '<device_type>' page for <model_name>

  When  I visit the add <device_type> page
  And   I fill in the 'model' box with: <model_name>
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the <model_name>
  And   I click the "Save" button
  Then  I should still be on the add <device_type> page
  And   I should see the text: "is already present in the database" within: 'notice'
  And   I should see the text: <ref_msg>
  And   I should not see the text: "The device page has to be approved"
  Examples:
  | device_type       | model_name                    | ref_msg                                 |
  | wifi              | "Libre PCI Wifi"              | "See here: Libre PCI Wifi"              |
  | videocard         | "Libre PCI Videocard"         | "See here: Libre PCI Videocard"         |
  | printer           | "Libre PCI Printer"           | "See here: Libre PCI Printer"           |
  | scanner           | "Libre PCI Scanner"           | "See here: Libre PCI Scanner"           |
  | threegcard        | "Libre PCI Threegcard"        | "See here: Libre PCI Threegcard"        |
  | soundcard         | "Libre PCI Soundcard"         | "See here: Libre PCI Soundcard"         |
  | webcam            | "Libre PCI Webcam"            | "See here: Libre PCI Webcam"            |
  | bluetooth         | "Libre PCI Bluetooth"         | "See here: Libre PCI Bluetooth"         |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   | "See here: Libre PCI Acquisitioncard"   |
  | fingerprintreader | "Libre PCI Fingerprintreader" | "See here: Libre PCI Fingerprintreader" |
  | ethernetcard      | "Libre PCI Ethernetcard"      | "See here: Libre PCI Ethernetcard"      |
  | sdcardreader      | "Libre PCI Sdcardreader"      | "See here: Libre PCI Sdcardreader"      |
  | modem             | "Libre PCI Modem"             | "See here: Libre PCI Modem"             |
  | raidadapter       | "Libre PCI Raidadapter"       | "See here: Libre PCI Raidadapter"       |
  | hostcontroller    | "Libre PCI Hostcontroller"    | "See here: Libre PCI Hostcontroller"    |


  Scenario Outline: Add a Device Anonymously
  Given I am not logged in
  When  I visit the add <device_type> page
  And   I fill in the 'model' box with: <model_name>
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the <model_name>
  And   I click the "Save" button
  Then  I should be on the show '<device_type>' page for <model_name>
  And   I should see the text: "The device page has to be approved" within: 'revision notice'
  Examples:
  | device_type       | model_name                      |
  | wifi              | "NonFree PCI Wifi"              |
  | videocard         | "NonFree PCI Videocard"         |
  | printer           | "NonFree PCI Printer"           |
  | scanner           | "NonFree PCI Scanner"           |
  | threegcard        | "NonFree PCI Threegcard"        |
  | soundcard         | "NonFree PCI Soundcard"         |
  | webcam            | "NonFree PCI Webcam"            |
  | bluetooth         | "NonFree PCI Bluetooth"         |
  | acquisitioncard   | "NonFree PCI Acquisitioncard"   |
  | fingerprintreader | "NonFree PCI Fingerprintreader" |
  | ethernetcard      | "NonFree PCI Ethernetcard"      |
  | sdcardreader      | "NonFree PCI Sdcardreader"      |
  | modem             | "NonFree PCI Modem"             |
  | raidadapter       | "NonFree PCI Raidadapter"       |
  | hostcontroller    | "NonFree PCI Hostcontroller"    |


  Scenario Outline: Add a Device Comment
  Given a '<device_type>' item exists for <model_name>
  And   I am logged in as: "htest-user"
  When  I visit the show '<device_type>' page for <model_name>
  And   I click the "talk" button
  Then  I should be on the '<device_type>' talk page for <model_name>
  And   I should see the button: "back"
  And   I should see the text: <heading>
  And   I should see the text: "Add a message"
  And   I should see the text: "TITLE:"
  And   I should see the text: "MESSAGE:"
  But   I should not see the text: "You have to login in order to add a message"

  When  I click the "Save" button
  Then  I should see the text: "title not defined!"

  When  I fill in the 'title' box with: "Yea, Me Too!"
  And   I click the "Save" button
  Then  I should see the text: "message not defined!"

  When  I fill in the 'message' box with: "yea, me too!"
  And   I click the "Save" button
  Then  I should still be on the '<device_type>' talk page for <model_name>
  Then  I should see the text: "Yea, Me Too!  by htest-user"
  Then  I should see the text: "yea, me too!"
  Examples:
  | device_type       | model_name                    | heading                                                 |
  | wifi              | "Libre PCI Wifi"              | "Talk - Wifi Card Libre PCI Wifi"                       |
  | videocard         | "Libre PCI Videocard"         | "Talk - Video Card Libre PCI Videocard"                 |
  | printer           | "Libre PCI Printer"           | "Talk - Printer Libre PCI Printer"                      |
  | scanner           | "Libre PCI Scanner"           | "Talk - Scanner Libre PCI Scanner"                      |
  | threegcard        | "Libre PCI Threegcard"        | "Talk - 3G-card Libre PCI Threegcard"                   |
  | soundcard         | "Libre PCI Soundcard"         | "Talk - Sound Card Libre PCI Soundcard"                 |
  | webcam            | "Libre PCI Webcam"            | "Talk - Webcam Libre PCI Webcam"                        |
  | bluetooth         | "Libre PCI Bluetooth"         | "Talk - Bluetooth Device Libre PCI Bluetooth"           |
  | acquisitioncard   | "Libre PCI Acquisitioncard"   | "Talk - Acquisition Card Libre PCI Acquisitioncard"     |
  | fingerprintreader | "Libre PCI Fingerprintreader" | "Talk - Fingerprint Reader Libre PCI Fingerprintreader" |
  | ethernetcard      | "Libre PCI Ethernetcard"      | "Talk - Ethernet Card Libre PCI Ethernetcard"           |
  | sdcardreader      | "Libre PCI Sdcardreader"      | "Talk - SD Card Reader Libre PCI Sdcardreader"          |
  | modem             | "Libre PCI Modem"             | "Talk - Modem Libre PCI Modem"                          |
  | raidadapter       | "Libre PCI Raidadapter"       | "Talk - RAID Adapter Libre PCI Raidadapter"             |
  | hostcontroller    | "Libre PCI Hostcontroller"    | "Talk - Host Controller Libre PCI Hostcontroller"       |


  Scenario: Add a Wifi Comment Anonymously
  Given a '<device_type>' item exists for <model_name>
  And   I am not logged in
  When  I visit the show '<device_type>' page for <model_name>
  And   I click the "talk" button
  Then  I should be on the '<device_type>' talk page for <model_name>
  And   I should see the text: "You have to login in order to add a message"
  Examples:
  | device_type       | model_name                      |
  | wifi              | "NonFree PCI Wifi"              |
  | videocard         | "NonFree PCI Videocard"         |
  | printer           | "NonFree PCI Printer"           |
  | scanner           | "NonFree PCI Scanner"           |
  | threegcard        | "NonFree PCI Threegcard"        |
  | soundcard         | "NonFree PCI Soundcard"         |
  | webcam            | "NonFree PCI Webcam"            |
  | bluetooth         | "NonFree PCI Bluetooth"         |
  | acquisitioncard   | "NonFree PCI Acquisitioncard"   |
  | fingerprintreader | "NonFree PCI Fingerprintreader" |
  | ethernetcard      | "NonFree PCI Ethernetcard"      |
  | sdcardreader      | "NonFree PCI Sdcardreader"      |
  | modem             | "NonFree PCI Modem"             |
  | raidadapter       | "NonFree PCI Raidadapter"       |
  | hostcontroller    | "NonFree PCI Hostcontroller"    |
