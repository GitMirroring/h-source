Feature: Laptops

  Background:
  Given a user: "htest-user" is registered
  And   no "laptop" items exist


  Scenario: Navigate to Add Laptop Form
  Given I visit the laptops page
  When  I click on: "Insert a new notebook"
  Then  I should see the title: "Notebooks"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Insert"
  And   I should see the text: "Insert - notebook"


  Scenario: Render Preview
  Given I visit the add laptop page
  Then  I should not see the text: "Description entry preview:"
  When  I fill in the 'model' box with: "Olimex Teres"
  And   I fill in the 'description' box with: "this is the Olimex Teres"
  And   I click the "Preview" button
  Then  I should still be on the add laptop page
  And   I should see the text: "Description entry preview:"
  And   I should see the text: "this is the Olimex Teres" within: '.description_preview'


  Scenario: Add a Laptop with the Bare-Minimum Parameters
  Given I am logged in as: "htest-user"
  And   I visit the add laptop page
  When  I fill in the 'model' box with: "Olimex Teres"
  And   I note the number of hardware items in the DB
  And   I click the "Save" button
  Then  I should be on the show laptop page for "Olimex Teres"
  And   I should see the title: "Olimex Teres"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Olimex Teres"
  But   I should not see the text: "The device page has to be approved"
  And   I should see the text: "model: Olimex Teres"
  And   I should see the text: "tested on: Other"
  And   I should see the number of hardware items in the DB has increased by: 1


  Scenario: Add a Laptop with Complete Parameters
  Given I am logged in as: "htest-user"
  And   I visit the add laptop page
  When  I select the "Olimex" option for "vendor"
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
  And   I select the "yes, but without 3D" option for "video_card_works"
  And   I fill in the 'wifi_type' box with: "Hayes"
  And   I select the "yes" option for "wifi_works"
  And   I fill in the 'webcam_type' box with: "Polaroid"
  And   I select the "it does not work" option for "webcam_works"
  And   I fill in the 'description' box with: "this is the Olimex Teres"
  And   I click the "Save" button
  Then  I should be on the show laptop page for "Olimex Teres"
  And   I should see the title: "Olimex Teres"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » Olimex Teres"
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
  And   I should see the text: "video card model: VIC-20 (works, but without 3D acceleration)"
  And   I should see the text: "wifi model: Hayes (it works)"
  And   I should see the text: "webcam model: Polaroid (it does not work)"
  And   I should see the text: "Description: this is the Olimex Teres"


  Scenario: Add a Laptop Anonymously
  Given I am not logged in
  And   I visit the add laptop page
  When  I fill in the 'model' box with: "PinebookPro"
  And   I note the number of hardware items in the DB
  And   I click the "Save" button
  Then  I should be on the show laptop page for "PinebookPro"
  And   I should see the title: "PinebookPro"
  And   I should see the breadcrumbs: "Home » Hardware » notebooks » PinebookPro"
  And   I should see the text: "The device page has to be approved"
  And   I should see the number of hardware items in the DB has increased by: 0
