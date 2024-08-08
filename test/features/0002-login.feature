Feature: Login

  Background:
  Given a moderator: "htest-moderator" is registered
  And   a user: "htest-user" is registered


  Scenario: Limited Access
  Given I am not logged in
  When  I visit the home page
  Then  I should see the text: "Login form:"
  But   I should not see the text: "Hello,"
  And   I should not see the text: "(logout)"


  Scenario: Moderator Access
  Given I am logged in as: "htest-moderator"
  When  I visit the home page
  Then  I should not see the text: "Login form:"
  But   I should see the text: "Hello, htest-moderator (logout)"


  Scenario: Member Access
  Given I am logged in as: "htest-user"
  When  I visit the home page
  Then  I should not see the text: "Login form:"
  But   I should see the text: "Hello, htest-user (logout)"


  # TODO: not sure under which circumstance may this message be shown
  #       ie: how to implement step: "a user: "htest-user" is blocked"
  Scenario: Member Access Blocked
  Given I am logged in as: "htest-user"
  When  I visit the control panel page
  Then  I should not see the text: "Your account has been blocked"


  Scenario: Wiki Access
  Given I am not logged in
  When  I visit the wiki page
  And   I click on "Would you like to insert it?"
  Then  I should be on the login page

  When  I log in as: "htest-user"
  Then  I should be on the add wiki page
