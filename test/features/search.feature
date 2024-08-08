Feature: Search

  Background:
  Given a 'wifi' item exists for "Libre PCI Wifi"


  Scenario: View Search
  Given I visit the search page
  Then I should see the title: "Search"
  And  I should see the breadcrumbs: "Home » Search form"
  And  I should see the text: "Search one device in the archive:"


  Scenario: Search by Model Name
  Given I visit the search page
  And  I should see the breadcrumbs: "Home » Search form"
  Then I should see the text: "search by model name"
  When I select the "wifi" option for "type"
  And  I fill in the 'model' box with: "Libre PCI Wifi"
  And  I click the "Search by Model Name" button
  Then I should be on the search model results page
  And  I should see the breadcrumbs: "Home » Search form » Results of the search"
  And  I should see the text: "model: Libre PCI Wifi"
  And  I should see the text: "device type: wifi"
  And  I should see the text: "year of commercialization: not-specified"
  But  I should not see the text: "No devices found"


  Scenario: Search by VID:DID - Found
  When I visit the search page
  And  I should see the text: "search by vendorid:productid"
  When I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre PCI Wifi"
  And  I click the "Search by ID" button
  Then I should be on the search pciid results page
  And  I should see the title: "Search"
  And  I should see the breadcrumbs: "Home » Search form » Results of the search"
  And  I should see the text: "model: Libre PCI Wifi"
  And  I should see the text: "device type: wifi"
  And  I should see the text: "year of commercialization: not-specified"


  Scenario: Search by VID:DID - Not Found
  When I visit the search page
  And  I fill in the 'VendorID:ProductID' box with the VidDid for the "NonFree PCI Wifi"
  And  I click the "Search by ID" button
  Then I should be on the search pciid results page
  And  I should see the text: "There are no devices in the database"
  And  I should see the link: "Add this device"


  Scenario: Search by VID:DID - Invalid Input
  When I visit the search page
  And  I fill in the 'VendorID:ProductID' box with the VidDid for the "Unknown PCI Device"
  And  I click the "Search by ID" button
  Then I should be on the search pciid results page
  And  I should see the breadcrumbs: "Home » Search form » Results of the search"
  And  I should see the text: "There are no devices in the database"


  Scenario: Search by `lspci` - Found
  When I visit the search page
  And  I should see the text: "Analyze the output of the `lspci` command:"
  And  I fill in the 'lspci' box with the `lspci` output for "Libre PCI Wifi"
  And  I click the "Search by `lspci`" button
  Then I should be on the search lspci results page
  And  I should see the title: "Search"
  And  I should see the breadcrumbs: "Home » Search form » Results of the search"
  And  I should see the text: "model: Libre PCI Wifi"
  And  I should see the text: "device type: wifi"
  And  I should see the text: "does it work with free software?: yes"

  When I click on "Libre PCI Wifi"
  Then I should be on the show 'wifi' page for "Libre PCI Wifi"
  And  I should see the text: "Wifi Card Libre PCI Wifi"
  And  I should see the text: "model: Libre PCI Wifi"
  And  I should see the text: "VendorID:ProductID code of the device: Libre PCI Wifi"


  Scenario: Search by `lspci` - Not Found
  When I visit the search page
  And  I fill in the 'lspci' box with the `lspci` output for "Unknown PCI Device"
  And  I click the "Search by `lspci`" button
  Then I should be on the search lspci results page
  And  I should see the text: "The following devices has not been found in the database:"
  And  I should see the text: "ethernet-card - Contrived PCI Device"
  And  I should see the text: "device type: Ethernet controller"
  And  I should see the text: "vendor: GNU Uncorporated"
  And  I should see the text: "VendorID:ProductID code of the device: Unknown PCI Device"
  And  I should see the link: "Add this device" to the add ethernetcard page


  Scenario: Search by `lspci` - Invalid Input
  When I visit the search page
  When I select the "wifi" option for "type"
  And  I fill in the 'lspci' box with: "bogus"
  And  I click the "Search by `lspci`" button
  Then I should be on the search lspci results page
  And  I should see the text: "does not seem to be the output of `lspci -vmmnn`"


  # @mechanize
  # Scenario: Search Model Name js-enabled?
  # When I visit the search page
  # Then I should see the text: "search by model name" within: ".search_form"
  # And  I should see the text: "search by vendorid:productid" within: ".search_form_pciid"
  # And  I should see the text: "Analyze the output of the `lspci` command:" within: ".search_form_lspci"
  # But I should not see the text: "you need javascript enabled " within: ".noscript_notice"
