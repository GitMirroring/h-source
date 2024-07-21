Feature: Statistics and History

  Background:
  Given a user: "htest-user" is registered
  And   a 'laptop' item exists for "Olimex Teres"
  And   a 'wifi' item exists for "Libre PCI Wifi"


  Scenario: Login Statistics
  Given I am not logged in
  And   I visit the home page
  Then  I should see the text: "website statistics:"
  And   I should see the text: "users logged:" within: 'website statistics'
  And   I note the number of users logged-in
  When  I log in as: "htest-user"
  And   I visit the home page
  Then  I should see that the number of users logged-in has increased by: 1


  Scenario: Hardware Statistics
  Given I visit the home page
  Then  I should see the text: "website statistics:" within: 'website statistics'
  And   I should see the text: "hardware in the database:" within: 'website statistics'
  And   I should see that the number of 'laptop' items in the DB is: 1
  And   I should see that the number of 'wifi' items in the DB is: 1
  And   I should see that the number of 'total' items in the DB is: 2

  When  I note the number of 'laptop' items in the DB
  And   I note the number of 'wifi' items in the DB
  And   I note the number of 'total' items in the DB
  And   a 'laptop' item is then added for "PinebookPro"
  Then  I should see that the number of 'laptop' items in the DB has increased by: 1
  And   I should see that the number of 'wifi' items in the DB has not increased
  And   I should see that the number of 'total' items in the DB has increased by: 1


  Scenario: Hardware Recent History
  Given I visit the home page
  Then  I should see the text: "last modifications" within: 'last modifications'
  And   I should see the text: "Olimex Teres by htest-user" within: 'website statistics'
  And   I should see the text: "Libre PCI Wifi by htest-user" within: 'website statistics'


  Scenario: Hardware History
  Given I visit the hardware history page
  Then  I should see the title: "last modifications"
  And   I should see the breadcrumbs: "Home » Database modifications"
  And   I should see the text: "List of the database modifications carried out by users"
  And   I should see the text: "the model Libre PCI Wifi has been inserted by htest-user" within: 'hardware history'
  And   I should see the text: "the model Olimex Teres has been inserted by htest-user" within: 'hardware history'
  And   I should see the text: "page list:"

  When  I click on "Libre PCI Wifi"
  Then  I should be on the show 'wifi' page for "Libre PCI Wifi"

  When  I visit the hardware history page
  And   I click on "Olimex Teres"
  Then  I should be on the show 'laptop' page for "Olimex Teres"

  When  I visit the hardware history page
  And   I click on "htest-user"
  Then  I should be on the profile page for "htest-user"
