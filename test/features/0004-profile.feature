Feature: Profile

  # NOTE: Depends on "Navigation" and "Statistics and History" features;
  #       because there is no index for users/profiles, only URL schema.
  #       It navigates linearly (test #0001) via "last modifications" on the
  #       home page (test #0002), which is what the preceding features assert.


  Background:
  Given a user: "htest-moderator" is registered
  And   a user: "htest-user" is registered
  And   a user profile is completed for user: "htest-moderator"
  And   a 'notebook' item exists for "Olimex Teres"


  Scenario: Control Panel
  Given I am logged in as: "htest-user"
  When  I visit the home page
  And   I click on "control panel"
  Then  I should see the title: "My Panel"
  And   I should see the breadcrumbs: "Home » control panel"
  And   I should see the text: "View your public profile"
  And   I should see the text: "Edit your profile"
  And   I should see the text: "Change your e-mail address"
  And   I should see the text: "Change your password"
  And   I should see the text: "Delete your account"


  Scenario: Edit Profile
  Given I am logged in as: "htest-user"
  And   I visit the control panel page
  And   I click on "Edit your profile"
  Then  I should be on the edit profile page
  And   I should see the title: "Profile"
  And   I should see the breadcrumbs: "Home » panel » profile"
  And   I should see the text: "Your real name"
  And   I should see the text: "Your website address (add http://)"
  And   I should see the text: "I'm from..."
  And   I should see the text: "My birthdate"
  And   I should see the text: "My favourite distribution"
  And   I should see the text: "Free software projects I'm working on"
  And   I should see the text: "Would you like to publish your e-mail address?"
  And   I should see the text: "Would you like to receive mail notifications?"
  And   I should see the text: "Your description"

  When  I fill in the 'real_name' box with: "Freedo Penguin"
  And   I fill in the 'website' box with: "https://www.fsf.org"
  And   I fill in the 'where_you_are' box with: "Boston"
  And   I fill in the 'birth_date' box with: "September 17, 1991"
  And   I fill in the 'fav_distro' box with: "Parabola"
  And   I fill in the 'projects' box with: "h-source"
  And   I select the "yes" option for "publish_mail"
  And   I select the "no" option for "send_notification"
  And   I fill in the 'description' box with: "Ima nother Penguin"
  And   I click the "save" button
  Then  I should still be on the edit profile page
  # And   I should see the text: "Operation successful" within: 'POST confirmation'

  When  I visit the profile page for "htest-user"
  And   I should see the text: "See all the contributions of htest-user"
  And   I should see the text: "Username: htest-user"
  And   I should see the text: "My website: https://www.fsf.org"
  And   I should see the text: "My real name: Freedo Penguin"
  And   I should see the text: "My e-mail address: htest-user@nowhere.man"
  And   I should see the text: "I'm from: Boston"
  And   I should see the text: "Birthdate: September 17, 1991"
  And   I should see the text: "My favourite distribution: Parabola"
  And   I should see the text: "Free software projects I'm working on:"
  And   I should see the text: "My description: Ima nother Penguin"


  Scenario: View an Incomplete Member Profile
  When I visit the profile page for "htest-user"
  Then I should see the title: "Meet htest-user"
  And  I should see the breadcrumbs: "Home » meet htest-user"
  And  I should see the text: "Public profile of htest-user"
  And  I should see the text: "See all the contributions of htest-user"
  And  I should see the text: "Username: htest-user"


  Scenario: View a Complete Member Profile
  When I visit the profile page for "htest-moderator"
  Then I should see the title: "Meet htest-moderator"
  And  I should see the breadcrumbs: "Home » meet htest-moderator"
  And  I should see the text: "Public profile of htest-moderator"
  And  I should see the text: "See all the contributions of htest-moderator"
  And  I should see the text: "Username: htest-moderator"
  And  I should see the text: "My website: https://www.fsf.org"
  And  I should see the text: "My real name: Freedo Penguin"
  And  I should see the text: "My e-mail address: htest-moderator@nowhere.man"
  And  I should see the text: "I'm from: Boston"
  And  I should see the text: "Birthdate: September 17, 1991"
  And  I should see the text: "My favourite distribution: Parabola"
  And  I should see the text: "Free software projects I'm working on: h-source"
  And  I should see the text: "My description: Ima Penguin"
