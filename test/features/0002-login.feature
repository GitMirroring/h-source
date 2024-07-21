Feature: Login

  Background:
  Given a moderator: "htest-moderator" is registered
  And   a user: "htest-user" is registered


  Scenario: Limited Access
  Given I am not logged in
  When  I visit the home page
  Then  I should see the text: "Login form:"
  But   I should not see the text: "Hello"
  And   I should not see the text: "(logout)"


  Scenario: Moderator Access
  Given I am logged in as: "htest-moderator"
  When  I visit the home page
  Then  I should not see the text: "Login form:"
  But   I should see the text: "Hello htest-moderator (logout)"


  Scenario: Member Access
  Given I am logged in as: "htest-user"
  When  I visit the home page
  Then  I should not see the text: "Login form:"
  But   I should see the text: "Hello htest-user (logout)"


  # WIP: not sure which circumstance may this be the case
  Scenario: Member Access Blocked
  Given I am logged in as: "htest-user"
  When  I visit the control panel page
  Then  I should not see the text: " Your account has been blocked"


  Scenario: Wiki Access
  Given I am not logged in
  When  I visit the wiki page
  And   I click on "Would you like to insert it?"
  Then  I should be on the login page

  When  I log in as: "htest-user"
  # When  I fill in the 'username' box with: "htest-user"
  # And   I fill in the 'password' box with: "changeme"
  # And   I click the "login" button
  Then  I should be on the add wiki page
