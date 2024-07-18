Feature: Search

  Background:
  Given no "laptop" items exist
  And   a "wifi" item exists for "Libre USB"

  # Scenario: Search by Model Name
  # Given I visit the search page
  # And   I should see the breadcrumbs: "Home » Search form"
  # Then  I should see the text: "you need javascript enabled " within: 'search no-js'
  # And   I should see the text: "search by model name"
  # When  I select the "wifi" option for "type"
  # And   I fill in the 'model' box with: "Libre PCI"
  # And   I click the "Search by Model Name" button
  # Then  I should see the breadcrumbs: "Home » Search form » Results of the search"
  # And   I should see the text: "No devices found"


  Scenario: Search by VID:DID - Found
  Given I visit the search page
  Then  I should see the breadcrumbs: "Home » Search form"
  And   I should see the text: "search by vendorid:productid" within: '.search_form_pciid'
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB"
  And   I click the "Search by ID" button
  Then  I should see the breadcrumbs: "Home » Search form » Results of the search"
  # TODO: not working without JS
  # And   I should see the text: "model name: Libre USB" # JS-only?
  # And   I should see the link: "wifi cards" # JS-only?


  Scenario: Search by `lspci` - Found
  Given I visit the search page
  Then  I should see the breadcrumbs: "Home » Search form"
  And   I should see the text: "Analyze the output of the `lspci` command:" within: '.search_form_lspci'
  And   I fill in the 'lspci' box with the `lspci` output for "Libre PCI"
  And   I click the "Search by `lspci`" button
  Then  I should see the breadcrumbs: "Home » Search form » Results of the search"
  # And   I should see the text: "model: Libre PCI" # TODO:


  Scenario: Search by VID:DID - Not Found
  Given I visit the search page
  Then  I should see the breadcrumbs: "Home » Search form"
  And   I should see the text: "search by vendorid:productid" within: '.search_form_pciid'
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB"
  And   I click the "Search by ID" button
  Then  I should see the breadcrumbs: "Home » Search form » Results of the search"
  And   I should see the text: "There are no devices in the database"


  Scenario: Search by VID:DID - Invalid Input
  Given I visit the search page
  Then  I should see the breadcrumbs: "Home » Search form"
  And   I should see the text: "search by vendorid:productid" within: '.search_form_pciid'
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB"
  And   I click the "Search by ID" button
  Then  I should see the breadcrumbs: "Home » Search form » Results of the search"
  And   I should see the text: "There are no devices in the database"


  Scenario: Search by `lspci` - Not Found
  Given I visit the search page
  Then  I should see the breadcrumbs: "Home » Search form"
  And   I should see the text: "Analyze the output of the `lspci` command:" within: '.search_form_lspci'
  And   I fill in the 'lspci' box with the `lspci` output for "Libre PCI"
  And   I click the "Search by `lspci`" button
  Then  I should see the text: "The following devices has not been found in the database:"


  Scenario: Search by `lspci` - Invalid Input
  Given I visit the search page
  Then  I should see the breadcrumbs: "Home » Search form"
  And   I should see the text: "Analyze the output of the `lspci` command:" within: '.search_form_lspci'
  When  I select the "wifi" option for "type"
  And   I fill in the 'lspci' box with: "bogus"
  And   I click the "Search by `lspci`" button
  Then  I should see the text: "does not seem to be the output of `lspci -vmmnn`"


  # @mechanize
  # Scenario: Search Model Name js-enabled?
  # Given I visit the search page
  # Then  I should not see the text: "you need javascript enabled "
  # # within: ".noscript_notice"
  # But   I should see the breadcrumbs: "Home » Search form"
  # And   I should see the text: "search by model name"
  # # within: ".search_form"
  # And   I should see the text: "search by vendorid:productid"
  # # within: ".search_form_pciid"
  # And   I should see the text: "Analyze the output of the `lspci` command:"
  # # within: ".search_form_lspci"
