Feature: Wiki

  Background:
  Given a user: "htest-user" is registered
  And   no 'wiki' testing items exist


  @local-only
  Scenario: Wiki Meta
  When I visit the wiki page
  Then I should see the title: "Main Page"
  And  I should see the breadcrumbs: "Home » Wiki » Page not-found"


  @remote-only
  Scenario: Wiki Meta
  When I visit the wiki page
  Then I should see the title: "Main Page"
  And  I should see the breadcrumbs: "Main Page"


  @local-only
  Scenario: Add Wiki Meta
  Given I am logged in as: "htest-user"
  When  I visit the wiki page
  And   I click on "Would you like to insert it?"
  Then  I should be on the add wiki page
  And   I should see the title: "Insert a Wiki Page"
  And   I should see the breadcrumbs: "Home » Wiki » Insert"


  Scenario: Wiki Article Meta
  Given a 'wiki' item exists for "Testing Wiki Article"
  When  I visit the show 'wiki' page for "Testing Wiki Article"
  Then  I should see the title: "Testing Wiki Article"
  And   I should see the breadcrumbs: "Home » Wiki » Testing Wiki Article"


  @local-only
  Scenario: View Wiki
  When I visit the wiki page
  And  I should see the text: "The wiki page has not been found" within: 'wiki article body'
  And  I should see the link: "Would you like to insert it?" within: 'wiki article body'


  @remote-only
  Scenario: View Wiki
  When I visit the wiki page
  Then I should see the text: "Main Page" within: 'wiki article header'
  And  I should see the text: "This is h-node.org's wiki" within: 'wiki article body'
  And  I should not see the link: "Would you like to insert it?"


  Scenario: View Wiki Article
  Given a 'wiki' item exists for "Testing Wiki Article"
  When  I visit the show 'wiki' page for "Testing Wiki Article"
  Then  I should see the text: "Testing Wiki Article" within: 'wiki article header'
  And   I should see the text: "this is Testing Wiki Article" within: 'wiki article body'


  Scenario: View Add Wiki
  Given I am logged in as: "htest-user"
  When  I visit the wiki page
  Then  I should see the link: "Would you like to insert it?"

  When  I click on "Would you like to insert it?"
  Then  I should see the text: "Insert a new wiki page"
  And   I should see the text: "Any data submitted by you will be published under the CC0 1.0 Universal license"


  Scenario: Device Description Preview
  Given I am logged in as: "htest-user"
  When  I visit the add wiki page
  Then  I should not see the text: "Page preview:"

  When  I fill in the 'title' box with: "Testing Wiki Article"
  And   I fill in the 'page' box with: "this is the Testing Wiki Article"
  And   I click the "Preview" button
  Then  I should still be on the add wiki page
  And   I should see the text: "Page preview:"
  And   I should see the text: "this is the Testing Wiki Article" within: 'preview'
  And   I should see the text: "this is the Testing Wiki Article" within: 'description input'


  Scenario: Add Wiki Article
  Given I am logged in as: "htest-user"
  When  I visit the add wiki page
  And   I click the "Save" button
  Then  I should still be on the add wiki page
  And   I should see the notice: "title not defined!"

  When  I fill in the 'title' box with: "Testing Wiki Article"
  And   I click the "Save" button
  Then  I should still be on the add wiki page
  And   I should see the notice: "page not defined!"

  When  I fill in the 'page' box with: "this is the Testing Wiki Article"
  And   I click the "Save" button
  Then  I should be on the show 'wiki' page for "Testing Wiki Article"
  And   I should see the link: "talk messages: 0"
  And   I should see the button: "new"
  And   I should see the button: "edit"
  And   I should see the button: "history"
  And   I should see the button: "talk"
  And   I should see the text: "Testing Wiki Article" within: 'wiki article header'
  And   I should see the text: "this is the Testing Wiki Article" within: 'wiki article body'


  Scenario: Add Duplicate Wiki Article
  Given I am logged in as: "htest-user"
  When  I visit the add wiki page
  And   I fill in the 'title' box with: "Duplicate Wiki Article"
  And   I fill in the 'page' box with: "this is a Duplicate Wiki Article"
  And   I click the "Save" button
  Then  I should be on the show 'wiki' page for "Duplicate Wiki Article"

  When  I visit the add wiki page
  And   I fill in the 'title' box with: "Duplicate Wiki Article"
  And   I fill in the 'page' box with: "this is a Duplicate Wiki Article"
  And   I click the "Save" button
  Then  I should still be on the add wiki page
  And   I should see the notice: "a page with the same title already exists"


  # Scenario: Edit Wiki Article # FIXME: requires JS
  # Given I am logged in as: "htest-user"
  # And   a 'wiki' item exists for "Testing Wiki Article"
  # When  I visit the show 'wiki' page for "Testing Wiki Article"
  # And   I click the "edit" button
  # Then  I should be on the edit wiki page for "Testing Wiki Article"
  # And   I should see the title: "Testing Wiki Article"
  # And   I should see the breadcrumbs: "Home » Wiki » Testing Wiki Article » Update"
  # And   I should see the text: "Edit the wiki page Testing Wiki Article"


  # Scenario: Moderation # FIXME: requires JS
  # Given I am logged in as: "htest-user"
  # And   a 'wiki' item exists for "Testing Wiki Article"
  # When  I visit the show 'wiki' page for "Testing Wiki Article"
  # And   I should see the link: "view details"
  # And   I should see the button: "block the wiki page"
  # And   I should see the button: "delete the wiki page"
