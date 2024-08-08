Feature: Laptops

  Background:
  Given a user: "htest-user" is registered
  And   no 'notebook' testing items exist


  Scenario: Laptops Index Meta
  When I visit the notebooks page
  Then I should see the title: "Notebook"
  And  I should see the breadcrumbs: "Home » Hardware » notebooks"


  Scenario: Add Laptop Meta
  When I visit the add notebook page
  Then I should see the title: "Notebook"
  And  I should see the breadcrumbs: "Home » Hardware » notebooks » Insert"


  # TODO:
  # Scenario: Laptop Meta
  # Scenario: Laptop Talk Meta


  Scenario: View Laptops Index
  When I visit the notebooks page
  And  I should see the text: "List of notebooks"
  And  I should see the text: "No notebooks found"
  And  I should see the text: "The contents of this page are in the Public Domain"


  Scenario: View Add Laptop
  When I visit the add notebook page
  Then I should see the text: "Insert - Notebook"
  And  I should see the text: "Any text submitted by you will be put in the Public Domain"
  And  I should see the text: "Your contribution won't be published"
  And  I should see the text: "The contents of this page are in the Public Domain"


  Scenario: Device Description Preview
  When I visit the add notebook page
  Then I should not see the text: "Description entry preview:"

  When I fill in the 'model' box with: "Olimex Teres"
  And  I fill in the 'description' box with: "this is the Olimex Teres"
  And  I click the "Preview" button
  Then I should still be on the add notebook page
  And  I should see the text: "Description entry preview:"
  And  I should see the text: "this is the Olimex Teres" within: 'preview'


  Scenario: Add a Laptop with the Bare-Minimum Parameters
  Given I am logged in as: "htest-user"
  And   I visit the add notebook page
  And   I click the "Save" button
  Then  I should still be on the add notebook page
  And   I should see the notice: "The model name was not specified"

  When  I fill in the 'model' box with: "Olimex Teres"
  And   I click the "Save" button
  Then  I should be on the show 'notebook' page for "Olimex Teres"
  And   I should see the title: "Olimex Teres"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Olimex Teres"
  But   I should not see the text: "The model name was not specified"
  And   I should not see the text: "The device page has to be approved"
  And   I should see the text: "model: Olimex Teres"
  And   I should see the text: "tested on: Other"
  And   I should see the text: "The contents of this page are in the Public Domain"


  Scenario: Add a Laptop with Complete Parameters
  Given I am logged in as: "htest-user"
  When  I visit the add notebook page
  And   I select the "Olimex" option for "vendor"
  And   I fill in the 'model' box with: "Olimex Teres"
  And   I select the "tablet" option for "subtype"
  And   I select the "ARM" option for "architecture"
  And   I select the "yes" option for "bios"
  And   I select the "yes" option for "can_free_systems_be_installed"
  And   I select the "no" option for "prevent_wifi"
  And   I select the "2024" option for "comm_year"
  And   I select the "parabola" radio button for "distribution"
  And   I select the "B Gold" option for "compatibility"
  And   I fill in the 'kernel' box with: "2.6.35-28-generic , 2.6.38-11"
  And   I fill in the 'video_card_type' box with: "VIC-20"
  And   I select the "yes, but no 3D acceleration" option for "video_card_works"
  And   I fill in the 'wifi_type' box with: "Hayes"
  And   I select the "yes" option for "wifi_works"
  And   I fill in the 'webcam_type' box with: "Polaroid"
  And   I select the "it does not work" option for "webcam_works"
  And   I fill in the 'description' box with: "this is the Olimex Teres"
  And   I click the "Save" button
  Then  I should be on the show 'notebook' page for "Olimex Teres"
  And   I should see the title: "Olimex Teres"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Olimex Teres"
  And   I should see the link: "talk messages: 0"
  And   I should see the button: "back"
  And   I should see the button: "edit"
  And   I should see the button: "history"
  And   I should see the button: "talk"
  But   I should not see the text: "The device page has to be approved"
  And   I should see the text: "model: Olimex Teres"
  And   I should see the text: "subtype (notebook, netbook, motherboard, tablet): tablet"
  And   I should see the text: "vendor: Olimex"
  And   I should see the text: "architecture: ARM"
  And   I should see the text: "does it have a free boot firmware (BIOS,UEFI,...) ? yes"
  And   I should see the text: "can free operating systems be installed? yes"
  And   I should see the text: "does the device prevent installing wifi cards not-approved by the vendor? no"
  And   I should see the text: "year of commercialization: 2024"
  And   I should see the text: "compatibility with free software: B-gold"
  And   I should see the text: "tested on: Parabola GNU/Linux-libre"
  And   I should see the text: "tested with the following kernel libre: 2.6.35-28-generic  2.6.38-11"
  And   I should see the text: "video card model: VIC-20 (yes, but no 3D acceleration)"
  And   I should see the text: "wifi model: Hayes (it works)"
  And   I should see the text: "webcam model: Polaroid (it does not work)"
  And   I should see the text: "Description: this is the Olimex Teres"


  Scenario: Add a Laptop Anonymously
  Given I am not logged in
  When  I visit the add notebook page
  And   I fill in the 'model' box with: "PinebookPro"
  And   I click the "Save" button
  Then  I should be on the show 'notebook' page for "PinebookPro"
  And   I should see the title: "PinebookPro"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » PinebookPro"
  And   I should see the text: "The device page has to be approved"


  Scenario: Add a Laptop Comment
  Given a 'notebook' item exists for "Olimex Teres"
  And   I am logged in as: "htest-user"
  When  I visit the show 'notebook' page for "Olimex Teres"
  And   I click the "talk" button
  Then  I should be on the 'notebook' talk page for "Olimex Teres"
  And   I should see the title: "Talk"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Olimex Teres » Talk"
  And   I should see the button: "back"
  And   I should see the text: "Talk - Notebook Olimex Teres"
  And   I should see the text: "Add a message"
  And   I should see the text: "TITLE:"
  And   I should see the text: "MESSAGE:"
  But   I should not see the text: "You have to login in order to add a message"

  When  I click the "Save" button
  Then  I should see the text: "title not defined!"

  When  I fill in the 'title' box with: "Yea, Me Too!"
  And   I click the "Save" button
  Then  I should see the text: "message not defined!"

  When  I fill in the 'message' box with: "yea, me too!"
  And   I click the "Save" button
  Then  I should still be on the 'notebook' talk page for "Olimex Teres"
  Then  I should see the text: "Yea, Me Too!  by htest-user"
  Then  I should see the text: "yea, me too!"


  Scenario: Add a Laptop Comment Anonymously
  Given a 'notebook' item exists for "Olimex Teres"
  And   I am not logged in
  When  I visit the show 'notebook' page for "Olimex Teres"
  And   I click the "talk" button
  Then  I should be on the 'notebook' talk page for "Olimex Teres"
  And   I should see the title: "Talk"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Olimex Teres » Talk"
  And   I should see the text: "Talk - Notebook Olimex Teres"
  And   I should see the text: "You have to login in order to add a message"
