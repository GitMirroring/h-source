Feature: Navigation

  Scenario: Navigate to Hardware Index
  When I visit the home page
  And  I click on "Hardware"
  Then I should see the title: "hardware"
  And  I should see the breadcrumbs: "Home » Hardware"
  And  I should see the text: "Notebooks, netbooks, tablet PC"
  And  I should see the text: "Wifi cards"


  Scenario: Navigate to Notebooks Index
  When I visit the hardware page
  And  I click on "Notebooks, netbooks, tablet PC"
  Then I should be on the laptops page


  Scenario: Navigate to Wifi Index
  When I visit the hardware page
  And  I click on "Wifi cards"
  Then I should be on the wifi page


  Scenario: Navigate to Issues Index
  When I visit the home page
  And  I click on "Issues"
  Then I should be on the issues page


  Scenario: Navigate to Issue
  Given a user: "htest-user" is registered
  And   an 'issue' item exists for "A Ticket"
  When  I visit the issues page
  And   I click on "A Ticket"
  Then  I should be on the show 'issue' page for "A Ticket"


  Scenario: Navigate to Search
  When I visit the home page
  And  I click on "Search"
  Then I should be on the search page


  Scenario: Navigate to Wiki
  When I visit the home page
  And  I click on "Wiki"
  Then I should be on the wiki page


  Scenario: Navigate to Hardware History
  When I visit the home page
  And  I click on "watch all modifications"
  Then I should be on the hardware history page


  Scenario: Navigate to a Member Profile
  Given a user: "htest-user" is registered
  And   a user profile is completed for user: "htest-user"
  And   a 'laptop' item exists for "Olimex Teres"
  When  I visit the home page
  And   I click on "htest-user"
  Then  I should be on the profile page for "htest-user"


  Scenario: Navigate to a My Profile
  Given a user: "htest-user" is registered
  And   a user profile is completed for user: "htest-user"
  And   I am logged in as: "htest-user"
  When  I visit the home page
  And   I click on "control panel"
  Then  I should be on the control panel page

  When  I click on "View your public profile"
  Then  I should be on the profile page for "htest-user"


  Scenario: Navigate to the Edit Profile Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Edit your profile"
  Then  I should be on the edit profile page


  Scenario: Navigate to the Change Email Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Change your e-mail address"
  Then  I should be on the change email page


  Scenario: Navigate to the Change Password Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Change your password"
  Then  I should be on the change password page


  Scenario: Navigate to the Delete Account Form
  Given a user: "htest-user" is registered
  And   I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Delete your account"
  Then  I should be on the delete account page
