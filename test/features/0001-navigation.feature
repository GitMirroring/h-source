Feature: Navigation

  Background:
  Given no "laptop" items exist
  And   no "wifi" items exist
  And   no "wiki" items exist

  Scenario: Navigate to Hardware Index
  Given I visit the home page
  When  I click on: "Hardware"
  Then  I should see the title: "hardware"
  And   I should see the breadcrumbs: "Home » Hardware"
  And   I should see the text: "Notebooks, netbooks, tablet PC"
  And   I should see the text: "Wifi cards"


  Scenario: Navigate to Notebooks Index
  Given I visit the hardware page
  When  I click on: "Notebooks, netbooks, tablet PC"
  Then  I should see the title: "notebooks"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks"
  And   I should see the text: "List of notebooks"


  Scenario: Navigate to Wifi Index
  Given I visit the hardware page
  When  I click on: "Wifi cards"
  Then  I should see the title: "wifi"
  And   I should see the breadcrumbs: "Home » Hardware » wifi"
  And   I should see the text: "List of wifi cards"


  Scenario: Navigate to Search
  Given I visit the home page
  When  I click on: "Search"
  Then  I should see the title: "search"
  And   I should see the breadcrumbs: "Home » Search form"
  And   I should see the text: "search by model name" within: '.search_form'
  And   I should see the text: "search by vendorid:productid" within: '.search_form_pciid'
  And   I should see the text: "Analyze the output of the `lspci` command:" within: '.search_form_lspci'


  Scenario: Navigate to Wiki
  Given I visit the home page
  When  I click on: "Wiki"
  Then  I should see the title: "main page"
  And   I should see the breadcrumbs: "Home » Wiki » Page not-found"
  And   I should see the text: "the wiki page has not been found"
  And   I should see the link: "Would you like to insert it?"
