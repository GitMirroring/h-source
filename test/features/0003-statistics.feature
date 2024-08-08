Feature: Statistics and History

  Background:
  Given a moderator: "htest-moderator" is registered
  And   a user: "htest-user" is registered
  And   a 'notebook' item exists for "Olimex Teres"
  And   a 'wifi' item exists for "Libre PCI Wifi"


  Scenario: Login Statistics
  Given I am not logged in
  And   I visit the home page
  Then  I should see the text: "website statistics:"
  And   I should see the text: "users logged-in:" within: 'user statistics'
  And   I note the number of 'members' logged-in
  And   I note the number of 'moderators' logged-in
  And   I note the number of 'users' logged-in
  When  I log in as: "htest-user"
  And   I visit the home page
  Then  I should see that the number of 'members' logged-in has increased by: 1
  And   I should see that the number of 'users' logged-in has increased by: 1
  But   I should see that the number of 'moderators' logged-in has not increased

  When  I note the number of 'members' logged-in
  And   I note the number of 'users' logged-in
  And   I log out
  Then  I should see that the number of 'members' logged-in has decreased by: 1
  Then  I should see that the number of 'users' logged-in has decreased by: 1

  When  I note the number of 'members' logged-in
  And   I note the number of 'moderators' logged-in
  And   I note the number of 'users' logged-in
  And   I log in as: "htest-moderator"
  And   I visit the home page
  Then  I should see that the number of 'moderators' logged-in has increased by: 1
  And   I should see that the number of 'users' logged-in has increased by: 1
  But   I should see that the number of 'members' logged-in has not increased


  Scenario: Hardware Statistics
  Given I visit the home page
  Then  I should see the text: "website statistics:" within: 'website statistics'
  And   I should see the text: "hardware in the database:" within: 'hardware statistics'
  And   I should see that the number of 'notebook' items in the DB is: 1
  And   I should see that the number of 'wifi' items in the DB is: 1
  And   I should see that the number of 'total' items in the DB is: 2

  When  I note the number of 'notebook' items in the DB
  And   I note the number of 'wifi' items in the DB
  And   I note the number of 'total' items in the DB
  And   a 'notebook' item is then added for "PinebookPro"
  Then  I should see that the number of 'notebook' items in the DB has increased by: 1
  And   I should see that the number of 'wifi' items in the DB has not increased
  And   I should see that the number of 'total' items in the DB has increased by: 1


  Scenario: Hardware Recent History
  Given I visit the home page
  Then  I should see the text: "last modifications" within: 'last modifications'
  And   I should see the text: "Olimex Teres by htest-user" within: 'last modifications'
  And   I should see the text: "Libre PCI Wifi by htest-user" within: 'last modifications'


  Scenario: Hardware History
  Given I visit the hardware history page
  Then  I should see the title: "Last Modifications"
  And   I should see the breadcrumbs: "Home » Database modifications"
  And   I should see the text: "List of the database modifications carried out by users"
  And   I should see the text: "the model Libre PCI Wifi has been inserted by htest-user" within: 'hardware history'
  And   I should see the text: "the model Olimex Teres has been inserted by htest-user" within: 'hardware history'
  And   I should see the text: "page list:"

  When  I click on "Libre PCI Wifi"
  Then  I should be on the show 'wifi' page for "Libre PCI Wifi"

  When  I visit the hardware history page
  And   I click on "Olimex Teres"
  Then  I should be on the show 'notebook' page for "Olimex Teres"

  When  I visit the hardware history page
  And   I click on "htest-user"
  Then  I should be on the profile page for "htest-user"
