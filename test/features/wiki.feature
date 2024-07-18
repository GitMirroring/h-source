Feature: Wiki

  Background:
  Given no "wiki" items exist


  Scenario: Create Wiki Article Anonymously
  Given I am logged in as: "htest-user"
  And   I visit the wiki page
  Then  I should see the title: "main page"
  And   I should see the breadcrumbs: "Home » Wiki » Page not-found"
  And   I should see the text: "the wiki page has not been found"
  And   I should see the link: "Would you like to insert it?"
  When  I click on: "Would you like to insert it?"
  Then  I should be on the add wiki page


  Scenario: Create Wiki Article Anonymously
  Given I visit the wiki page
  Then  I should see the title: "main page"
  And   I should see the breadcrumbs: "Home » Wiki » Page not-found"
  And   I should see the text: "the wiki page has not been found"
  And   I should see the link: "Would you like to insert it?"
  When  I click on: "Would you like to insert it?"
  Then  I should be on the login page

