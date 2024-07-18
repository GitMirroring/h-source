Feature: Wifi

  Background:
  Given a user: "htest-user" is registered
  And   no "wifi" items exist


  Scenario: Navigate to Add Wifi Form
  Given I visit the wifi page
  When  I click on: "Insert a new wifi card"
  Then  I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "Insert - wifi"


  Scenario: Render Preview
  Given I visit the add wifi page
  Then  I should not see the text: "Description entry preview:"
  When  I fill in the 'model' box with: "Libre PCI"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre PCI"
  And   I select the "parabola" radio button for "distribution"
  And   I fill in the 'description' box with: "this is a Libre PCI wifi"
  And   I click the "Preview" button
  Then  I should still be on the add wifi page
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "Description entry preview:"
  And   I should see the text: "this is a Libre PCI wifi" within: 'preview'
  And   I should see the text: "this is a Libre PCI wifi" within: 'description'


  Scenario: Add a Wifi with the Bare-Minimum Parameters
  Given I am logged in as: "htest-user"
  And   I visit the add wifi page
  When  I fill in the 'model' box with: "Libre PCI"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre PCI"
  And   I click the "Save" button
  Then  I should be on the show wifi page for "Libre PCI"
  And   I should see the title: "Libre PCI"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Libre PCI"
  But   I should not see the text: "The device page has to be approved"
  And   I should see the text: "model: Libre PCI"
  And   I should see the text: "vendor: Illegal Vendor ID"
  And   I should see the text: "VendorID:ProductID code of the device: Libre PCI"
  And   I should see the text: "year of commercialization: not-specified"
  And   I should see the text: "interface: not-specified"
  And   I should see the text: "tested on: Other"
  And   I should see the text: "does it work with free software? yes"


  Scenario: Add a Wifi with Complete Parameters
  Given I am logged in as: "htest-user"
  And   I visit the add wifi page
  And   I fill in the 'model' box with: "Libre USB"
  And   I fill in the 'other_names' box with: "USB Thing-a-mo-bob"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB"
  And   I select the "2024" option for "comm_year"
  And   I select the "USB" option for "interface"
  And   I select the "parabola" radio button for "distribution"
  And   I fill in the 'kernel' box with: "2.6.35-28-generic , 2.6.38-11"
  And   I select the "no" option for "wifi_works"
  And   I fill in the 'driver' box with: "libre.so"
  And   I fill in the 'description' box with: "this is a Libre USB wifi"
  And   I click the "Save" button
  Then  I should be on the show wifi page for "Libre USB"
  And   I should see the title: "Libre USB"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Libre USB"
  But   I should not see the text: "The device page has to be approved"
  And   I should see the text: "model: Libre USB"
  And   I should see the text: "vendor: Illegal Vendor ID "
  And   I should see the text: "VendorID:ProductID code of the device: Libre USB"
  And   I should see the text: "year of commercialization: 2024"
  And   I should see the text: "interface: USB"
  And   I should see the text: "tested on: Parabola GNU/Linux-libre"
  And   I should see the text: "tested with the following kernel libre: 2.6.35-28-generic  2.6.38-11"
  And   I should see the text: "does it work with free software? no"
  And   I should see the text: "free driver used: libre.so"
  And   I should see the text: "this is a Libre USB wifi" within: '.notebook_description_value'


  Scenario: Add an Wifi from Unknown Vendor
  Given I am logged in as: "htest-user"
  And   I visit the add wifi page
  When  I fill in the 'model' box with: "Unknown"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Unknown"
  And   I click the "Save" button
  Then  I should still be on the add wifi page
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "The specified vendor/device ID is not in our database"
  But   I should not see the text: "The device page has to be approved"


  Scenario: Add a Duplicate Wifi
  Given I am logged in as: "htest-user"
  And   I visit the add wifi page
  When  I fill in the 'model' box with: "Libre USB"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB"
  And   I click the "Save" button
  Then  I should be on the show wifi page for "Libre USB"
  When  I visit the add wifi page
  And   I fill in the 'model' box with: "Libre USB"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB"
  And   I click the "Save" button
  And   I should still be on the add wifi page
  Then  I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "VendorID:ProductID is already present in the database"
  And   I should see the text: "See here: Libre USB"
  And   I should not see the text: "The device page has to be approved"

  Scenario: Add a Wifi Anonymously
  Given I am not logged in
  And   I visit the add wifi page
  When  I fill in the 'model' box with: "NonFree PCI"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "NonFree PCI"
  And   I click the "Save" button
  Then  I should be on the show wifi page for "NonFree PCI"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » NonFree PCI"
  And   I should see the text: "The device page has to be approved"
  And   I should see the text: "The device page has to be approved" within: 'license notice'


  # Scenario: Notices
  # Given I am logged in as: "htest-user"
  # And   I visit the add wifi page
  # When  I fill in the 'model' box with: "Libre PCI"
  # And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre PCI"
  # And   I click the "Save" button
  # Then  I should be on the show wifi page for "Libre PCI"
