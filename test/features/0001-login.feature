Feature: Login

  Background:
  Given a moderator: "htest-admin" is registered
  And   a user: "htest-user" is registered


  Scenario: Website Statistics # must be first test
  Given I am not logged in
  And   I am on the home page
  Then  I should see the text: "website statistics:"
  And   I should see the text: "users logged:" within: website stats
  And   I note the number of users logged:
  When  I log in as: "htest-user"
  And   I am on the home page
  Then  I should see the users logged: has increased by one


  Scenario: Limited Access
  Given I am not logged in
  And   I am on the home page
  Then  I should see the text: "Login form:"
  But   I should not see the text: "Hello"
  And   I should not see the text: "(logout)"


  Scenario: Moderator Access
  Given I am logged in as: "htest-admin"
  And   I am on the home page
  Then  I should not see the text: "Login form:"
  But   I should see the text: "Hello htest-admin (logout)"


  Scenario: Member Access
  Given I am logged in as: "htest-user"
  And   I am on the home page
  Then  I should not see the text: "Login form:"
  But   I should see the text: "Hello htest-user (logout)"


  Scenario: Control Panel
  Given I am logged in as: "htest-user"
  And   I am on the home page
  Then  I should see the text: "Your control panel"
  When  I click on "control panel"
  Then  I should see the breadcrumbs: "Home » control panel"
  And   I should see the text: "Edit your profile"
  And   I should see the text: "Change your e-mail address"
  And   I should see the text: "Change your password"
  And   I should see the text: "Delete your account"
