Feature: Statistics

  Background:
  Given a user: "htest-user" is registered

  Scenario: Login Statistics
  Given I am not logged in
  And   I visit the home page
  Then  I should see the text: "website statistics:"
  And   I should see the text: "users logged:" within: 'website stats'
  And   I note the number of users logged
  When  I log in as: "htest-user"
  And   I visit the home page
  Then  I should see the users logged has increased by one


  Scenario: Hardware Statistics
  Given I visit the home page
  Then  I should see the text: "website statistics:" within: 'website stats'
  And   I should see the text: "hardware in the database:" within: 'website stats'
  And   I should see the text: "TOTAL 0" within: 'website stats'
