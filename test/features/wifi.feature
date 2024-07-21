Feature: Wifi

  Background:
  Given a user: "htest-user" is registered
  And   no 'wifi' testing items exist


  Scenario: View Wifi Index
  When  I visit the wifi page
  Then  I should see the title: "wifi"
  And   I should see the breadcrumbs: "Home » Hardware » wifi"
  And   I should see the text: "List of wifi"
  And   I should see the text: "No wifi cards found"


  Scenario: Navigate to Add Wifi Form
  When  I visit the wifi page
  And   I click on "Insert a new wifi card"
  Then  I should see the title: "Wifi"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "Insert - wifi"


  Scenario: Render Preview
  When  I visit the add wifi page
  Then  I should not see the text: "Description entry preview:"

  When  I fill in the 'model' box with: "Libre PCI Wifi"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre PCI Wifi"
  And   I select the "parabola" radio button for "distribution"
  And   I fill in the 'description' box with: "this is a Libre PCI Wifi wifi"
  And   I click the "Preview" button
  Then  I should still be on the add wifi page
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "Description entry preview:"
  And   I should see the text: "this is a Libre PCI Wifi wifi" within: 'preview'
  And   I should see the text: "this is a Libre PCI Wifi wifi" within: 'description input'


  Scenario: Add a Wifi with the Bare-Minimum Parameters
  Given I am logged in as: "htest-user"
  When  I visit the add wifi page
  And   I fill in the 'model' box with: "Libre PCI Wifi"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre PCI Wifi"
  And   I click the "Save" button
  Then  I should be on the show 'wifi' page for "Libre PCI Wifi"
  And   I should see the title: "Libre PCI Wifi"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Libre PCI Wifi"
  But   I should not see the text: "The device page has to be approved"
  And   I should see the text: "model: Libre PCI Wifi"
  And   I should see the text: "vendor: Illegal Vendor ID"
  And   I should see the text: "VendorID:ProductID code of the device: Libre PCI Wifi"
  And   I should see the text: "year of commercialization: not-specified"
  And   I should see the text: "interface: not-specified"
  And   I should see the text: "tested on: Other"
  And   I should see the text: "does it work with free software? yes"


  Scenario: Add a Wifi with Complete Parameters
  Given I am logged in as: "htest-user"
  When  I visit the add wifi page
  And   I fill in the 'model' box with: "Libre USB Wifi"
  And   I fill in the 'other_names' box with: "USB Thing-a-mo-bob"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB Wifi"
  And   I select the "2024" option for "comm_year"
  And   I select the "USB" option for "interface"
  And   I select the "parabola" radio button for "distribution"
  And   I fill in the 'kernel' box with: "2.6.35-28-generic , 2.6.38-11"
  And   I select the "no" option for "wifi_works"
  And   I fill in the 'driver' box with: "libre.so"
  And   I fill in the 'description' box with: "this is a Libre USB Wifi wifi"
  And   I click the "Save" button
  Then  I should be on the show 'wifi' page for "Libre USB Wifi"
  And   I should see the title: "Libre USB Wifi"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Libre USB Wifi"
  But   I should not see the text: "The device page has to be approved"
  And   I should see the text: "model: Libre USB Wifi"
  And   I should see the text: "vendor: Illegal Vendor ID "
  And   I should see the text: "VendorID:ProductID code of the device: Libre USB Wifi"
  And   I should see the text: "year of commercialization: 2024"
  And   I should see the text: "interface: USB"
  And   I should see the text: "tested on: Parabola GNU/Linux-libre"
  And   I should see the text: "tested with the following kernel libre: 2.6.35-28-generic  2.6.38-11"
  And   I should see the text: "does it work with free software? no"
  And   I should see the text: "free driver used: libre.so"
  And   I should see the text: "this is a Libre USB Wifi wifi" within: 'description'


  Scenario: Add an Wifi from Unknown Vendor
  Given I am logged in as: "htest-user"
  When  I visit the add wifi page
  And   I fill in the 'model' box with: "Unknown PCI Device"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Unknown PCI Device"
  And   I click the "Save" button
  Then  I should still be on the add wifi page
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "The specified vendor/device ID is not in our database"
  But   I should not see the text: "The device page has to be approved"


  Scenario: Add a Duplicate Wifi
  Given I am logged in as: "htest-user"
  When  I visit the add wifi page
  And   I fill in the 'model' box with: "Libre USB Wifi"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB Wifi"
  And   I click the "Save" button
  Then  I should be on the show 'wifi' page for "Libre USB Wifi"

  When  I visit the add wifi page
  And   I fill in the 'model' box with: "Libre USB Wifi"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre USB Wifi"
  And   I click the "Save" button
  Then  I should still be on the add wifi page
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Insert"
  And   I should see the text: "is already present in the database" within: 'notice'
  And   I should see the text: "See here: Libre USB Wifi"
  And   I should not see the text: "The device page has to be approved"


  Scenario: Add a Wifi Anonymously
  Given I am not logged in
  When  I visit the add wifi page
  And   I fill in the 'model' box with: "NonFree PCI Wifi"
  And   I fill in the 'VendorID:ProductID' box with the VidDid for the "NonFree PCI Wifi"
  And   I click the "Save" button
  Then  I should be on the show 'wifi' page for "NonFree PCI Wifi"
  And   I should see the title: "NonFree PCI Wifi"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » NonFree PCI Wifi"
  And   I should see the text: "The device page has to be approved"
  And   I should see the text: "The device page has to be approved" within: 'license notice'


  Scenario: Add a Wifi Comment
  Given a 'wifi' item exists for "Libre PCI Wifi"
  And   I am logged in as: "htest-user"
  When  I visit the show 'wifi' page for "Libre PCI Wifi"
  And   I click the "talk" button
  Then  I should be on the 'wifi' talk page for "Libre PCI Wifi"
  And   I should see the title: "talk"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Libre PCI Wifi » Talk"
  And   I should see the button: "back"
  And   I should see the text: "Talk page - wifi card Libre PCI Wifi"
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
  Then  I should still be on the 'wifi' talk page for "Libre PCI Wifi"
  Then  I should see the text: "Yea, Me Too!  by htest-user"
  Then  I should see the text: "yea, me too!"


  Scenario: Add a Wifi Comment Anonymously
  Given a 'wifi' item exists for "Libre PCI Wifi"
  And   I am not logged in
  When  I visit the show 'wifi' page for "Libre PCI Wifi"
  And   I click the "talk" button
  Then  I should be on the 'wifi' talk page for "Libre PCI Wifi"
  And   I should see the title: "talk"
  And   I should see the breadcrumbs: "Home » Hardware » wifi cards » Libre PCI Wifi » Talk"
  And   I should see the text: "Talk page - wifi card Libre PCI Wifi"
  And   I should see the text: "You have to login in order to add a message"


  # Scenario: Notices
  # Given I am logged in as: "htest-user"
  # And   I visit the add wifi page
  # When  I fill in the 'model' box with: "Libre PCI Wifi"
  # And   I fill in the 'VendorID:ProductID' box with the VidDid for the "Libre PCI Wifi"
  # And   I click the "Save" button
  # Then  I should be on the show 'wifi' page for "Libre PCI Wifi"
