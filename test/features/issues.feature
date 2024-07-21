Feature: Issues

  Background
  Given a user: "htest-user" is registered
  And   no 'issue' testing items exist


  Scenario: View No Issues
  Given I am not logged in
  When  I visit the issues page
  Then  I should see the title: "issues"
  And   I should see the breadcrumbs: "Home » Issues"
  And   I should see the text: "No issues"
  But   I should not see the issues table
  And   I should not see the text: "page list:"


  Scenario: View Issues
  Given an 'issue' item exists for "A Ticket"
  And   I am logged in as: "htest-user"
  When  I visit the issues page
  Then  I should see the issues table
  And   I should see the text: "A Ticket add a vendor name htest-user"
  And   I should see the text: "page list:"
  But   I should not see the text: "No issues"
  And   I should not see the text: "You have to login in order to submit an issue"


  Scenario: View Issues Anonymously
  Given I am not logged in
  When  I visit the issues page
  Then  I should see the text: "No issues"
  But   I should not see the issues table
  And   I should not see the text: "page list:"
  And   I should see the text: "You have to login in order to submit an issue"


  # the form is actually on the index page; so the rest of these scenarios
  # are wonky and/or redundant - 'issues' has a poor nav UX  overall - the index,
  # the form, and all tickets have the same HTML title: "issues" - the index and
  # form have the same breadcrumbs: "Home » Issues"; where tickets add the
  # ticket number: "Home » Issues » 8"
  # FIXME: * make a button and spacial page for the form, like the other MVCs
  #        * give meaningful title to ticket view page
  Scenario: Navigate to Add Issue Form
  Given I am logged in as: "htest-user"
  When  I visit the issues page
  But   I do nothing else
  Then  I should be on the add issue page
  And   I should see the title: "issues"
  And   I should see the breadcrumbs: "Home » Issues"
  And   I should see the text: "Add a new issue"


  Scenario: Add Issue
  Given I am logged in as: "htest-user"
  When  I visit the add issue page
  And   I click the "submit" button
  Then  I should still be on the add issue page
  And   I should see the notice: "title not defined!"

  When  I fill in the 'title' box with: "A Ticket"
  And   I click the "submit" button
  Then  I should still be on the add issue page
  And   I should see the notice: "message not defined!"

  When  I select the "Maybe a bug" option for "topic"
  And   I fill in the 'message' box with: "this is a Ticket"
  And   I click the "submit" button
  # FIXME: this is the spec if tickets were consistent with the other MVCs:
  # Then  I should be on the show 'issue' page for "A Ticket"
  # And   I should see the title: "A Ticket"
  # And   I should see the breadcrumbs: "Home » Issues » A Ticket"
  #        but per the note above, this is what it is now:
  Then  I should still be on the add issue page
  And   I should see the title: "issues"
  And   I should see the breadcrumbs: "Home » Issues"
  And   I should see the text: "Operation executed!" within: 'POST confirmation'

  When  I click on "A Ticket"
  Then  I should be on the show 'issue' page for "A Ticket"
  And   I should see the title: "issues"
  And   I should see the breadcrumbs: "Home » Issues » "
  But   I should not see the text: "This issue is opened"
  And   I should see the text: "submitted by htest-user"
  And   I should see the text: "TOPIC: maybe a bug"
  And   I should see the text: "STATUS: opened"
  And   I should see the text: "PRIORITY: low"
  And   I should see the text: "Description:"
  And   I should see the text: "this is a Ticket"


  Scenario: View Issue as Moderator
  Given an 'issue' item exists for "A Ticket"
  And   I am logged in as: "htest-user"
  When  I visit the show 'issue' page for "A Ticket"
  Then  I should see the title: "issues"
  And   I should see the breadcrumbs: "Home » Issues » "
  And   I should see the text: "submitted by htest-user"
  And   I should see the text: "TOPIC: add a vendor name"
  And   I should see the text: "STATUS: opened"
  And   I should see the text: "PRIORITY: low"
  And   I should see the text: "Description:"
  And   I should see the text: "this is a Ticket"
  But   I should not see the text: "This issue is opened"


  Scenario: View Issue as Moderator
  Given an 'issue' item exists for "A Ticket"
  And   I am logged in as: "htest-moderator"
  When  I visit the show 'issue' page for "A Ticket"
  Then  I should see the title: "issues"
  And   I should see the breadcrumbs: "Home » Issues » "
  And   I should see the text: "This issue is opened"
  And   I should see the text: "submitted by htest-user"
  And   I should see the text: "TOPIC: add a vendor name"
  And   I should see the text: "STATUS: opened"
  And   I should see the text: "PRIORITY: low"
  And   I should see the text: "Description:"
  And   I should see the text: "this is a Ticket"


#   Scenario: Hide Issue # requires JS
#   Given an 'issue' item exists for "A Ticket"
#   And   I am logged in as: "htest-moderator"
#   When  I visit the show 'issue' page for "A Ticket"
#   And   I click on "hide the issue"
#   Then  I should still be on the show 'issue' page for "A Ticket"
#
#   When  I visit the issues page
#   Then  I should see the text: "A Ticket (hidden for those who are not moderators) maybe a bug htest-user"


  Scenario: Add Issue Comment
  Given an 'issue' item exists for "A Ticket"
  And   I am logged in as: "htest-moderator"
  When  I visit the show 'issue' page for "A Ticket"
  Then  I should see the text: "Messages:"
  Then  I should see the text: "there are no messages.."
  And   I should see the text: "Add a message to this issue"

  When  I fill in the 'message' box with: "this is a Comment"
  And   I click the "submit" button
  Then  I should still be on the show 'issue' page for "A Ticket"
  And   I should see the text: "this is a Comment" within: 'issue comment'
  And   I should see the text: "submitted by htest-moderator" within: 'issue comment author'
