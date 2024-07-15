Feature: Hardware

  Background:
  Given a moderator: "htest-admin" is registered
  And   a user: "htest-user" is registered
  And   no "laptop" items exist
  And   no "wifi" items exist
  # TODO: the rest

  Scenario: Navigate to Hardware Index
  Given I am on the home page
  When  I click on "Hardware"
  Then  I should see the text: "Notebooks, netbooks, tablet PC"
  And   I should see the text: "Wifi cards"


  Scenario: Navigate to Notebooks Index
  Given I am on the hardware page
  When  I click on "Notebooks, netbooks, tablet PC"
  Then  I should see the breadcrumbs: "Home » Hardware » notebooks"
  And   I should see the text: "List of notebooks"


  Scenario: Navigate to Wifi Index
  Given I am on the hardware page
  When  I click on "Wifi cards"
  Then  I should see the breadcrumbs: "Home » Hardware » wifi"
  And   I should see the text: "List of wifi cards"


  Scenario: Website Statistics
  Given I am on the home page
  Then  I should see the text: "website statistics:" within: website stats
  And   I should see the text: "hardware in the database:" within: website stats
  And   I should see the text: "TOTAL 0" within: website stats
