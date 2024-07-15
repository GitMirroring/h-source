Feature: Laptops

  Background:
  Given a moderator: "htest-admin" is registered
  And   a user: "htest-user" is registered
  And   no "laptop" items exist


  Scenario: Navigate to Add Laptop Form
  Given I am on the laptops page
  When  I click on "Insert a new notebook"
  Then  I should see the title: "Notebooks"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Insert"
  And   I should see the text: "Insert - notebook"


  Scenario: Render Preview
  Given I am on the add laptop page
  Then  I should not see the text: "Description entry preview:"
  When  I fill in the "model" box with "PowerPC Notebook"
  And   I select the "parabola" radio button
  And   I fill in the "description" box with "this is the PowerPC Notebook"
  And   I click the "Preview" button
  Then  I should see the title: "Notebooks"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Insert"
  And   I should see the text: "Description entry preview:"
  And   I should see the text: "this is the PowerPC Notebook" within: preview
  And   I should see the text: "this is the PowerPC Notebook" within: description


  Scenario: Add a Laptop
  Given I am logged in as: "htest-user"
  And   I am on the add laptop page
  When  I fill in the "model" box with "Olimex Teres"
  And   I select the "parabola" radio button
  And   I fill in the "description" box with "this is the Olimex Teres"
  And   I click the "Save" button
  Then  I should see the title: "Olimex Teres"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Olimex Teres"
  But   I should not see the text: "Your contribution won't be published"
  And   I should see the text: "tested on: Parabola GNU/Linux-libre"
  And   I should see the text: "model: Olimex Teres"
  And   I should see the text: "this is the Olimex Teres"


  Scenario: Add a Laptop Anonymously
  Given I am not logged in
  And   I am on the add laptop page
  When  I fill in the "model" box with "PinebookPro"
  And   I select the "parabola" radio button
  And   I fill in the "description" box with "this is the PinebookPro"
  And   I click the "Save" button
  Then  I should see the title: "PinebookPro"
  # And   I should see the breadcrumbs: "Home » Hardware » notebooks » Insert"
  # And   I should see the text: "Your contribution won't be published"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » PinebookPro"
  And   I should see the text: "The device page has to be approved"
