Feature: Wiki

  Background:
  Given a user: "htest-user" is registered
  And   no 'wiki' testing items exist


  # TODO: this will not apply when testing against production
  Scenario: View Wiki
  When I visit the wiki page
  Then I should see the title: "main page"
  And  I should see the breadcrumbs: "Home » Wiki » Page not-found"
  And  I should see the text: "the wiki page has not been found"
  And  I should see the link: "Would you like to insert it?"


  # TODO: this will not apply when testing against production
  Scenario: Navigate to Add Wiki Form
  Given I am logged in as: "htest-user"
  When  I visit the wiki page
  Then  I should see the link: "Would you like to insert it?"

  When  I click on "Would you like to insert it?"
  Then  I should be on the add wiki page
  And   I should see the title: "insert a wiki page"
  And   I should see the breadcrumbs: "Home » Wiki » Insert"
  And   I should see the text: "Insert a new wiki page"


  # TODO: this will not apply when testing against production
  Scenario: Navigate to Add Wiki Form - Logged-Out (redirect)
  Given I am not logged in
  When  I visit the wiki page
  And   I click on "Would you like to insert it?"
  Then  I should be on the login page

  When  I log in as: "htest-user"
  Then  I should be on the add wiki page


  Scenario: Render Preview
  Given I am logged in as: "htest-user"
  When  I visit the add wiki page
  Then  I should not see the text: "Page preview:"

  When  I fill in the 'title' box with: "A Wiki Article"
  And   I fill in the 'page' box with: "this is a Wiki Article"
  And   I click the "Preview" button
  Then  I should still be on the add wiki page
  And   I should see the breadcrumbs: "Home » Wiki » Insert"
  And   I should see the text: "Page preview:"
  And   I should see the text: "this is a Wiki Article" within: 'preview'
  And   I should see the text: "this is a Wiki Article" within: 'description input'


  Scenario: Add Wiki Article
  Given I am logged in as: "htest-user"
  When  I visit the add wiki page
  And   I click the "Save" button
  Then  I should still be on the add wiki page
  And   I should see the notice: "title not defined!"

  When  I fill in the 'title' box with: "A Wiki Article"
  And   I click the "Save" button
  Then  I should still be on the add wiki page
  And   I should see the notice: "page not defined!"

  When  I fill in the 'page' box with: "this is a Wiki Article"
  And   I click the "Save" button
  Then  I should be on the show 'wiki' page for "A Wiki Article"
  And   I should see the title: "A Wiki Article"
  And   I should see the breadcrumbs: "Home » Wiki » A Wiki Article"
  And   I should see the link: "talk messages: 0"
  And   I should see the button: "new"
  And   I should see the button: "edit"
  And   I should see the button: "history"
  And   I should see the button: "talk"
  And   I should see the text: "A Wiki Article" within: '.wiki_page_title'
  And   I should see the text: "this is a Wiki Article" within: '.wiki_page_content'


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
  And   I should see the breadcrumbs: "Home » Wiki » Insert"
  And   I should see the notice: "a page with the same title already exists"


  # Scenario: Edit Wiki Article # FIXME: requires JS
  # Given I am logged in as: "htest-user"
  # And   a 'wiki' item exists for "A Wiki Article"
  # When  I visit the show 'wiki' page for "A Wiki Article"
  # And   I click the "edit" button
  # Then  I should be on the edit wiki page for "A Wiki Article"
  # And   I should see the title: "A Wiki Article"
  # And   I should see the breadcrumbs: "Home » Wiki » A Wiki Article » Update"
  # And   I should see the text: "Edit the wiki page A Wiki Article"


  # Scenario: Moderation # FIXME: requires JS
  # Given I am logged in as: "htest-user"
  # And   a 'wiki' item exists for "A Wiki Article"
  # When  I visit the show 'wiki' page for "A Wiki Article"
  # And   I should see the link: "view details"
  # And   I should see the button: "block the wiki page"
  # And   I should see the button: "delete the wiki page"
