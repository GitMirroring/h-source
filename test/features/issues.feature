Feature: Issues

  Background
  Given a user: "htest-user" is registered
  And   no 'issue' testing items exist


  # the form is actually on the index page; so the "Add Issue" scenarios
  # are wonky - 'issues' has a poor nav UX  overall - the index,
  # the form, and all tickets have the same HTML title: "issues" - the index and
  # form have the same breadcrumbs: "Home » Issues"; where tickets add the
  # ticket number: "Home » Issues » 8"
  # FIXME:(#2) * make a "New" button and separate page for the form, like the other MVCs
  #            * give meaningful title and breadcrumbs ticket view page
  # Then  I should see the title: "Testing Ticket"
  # And   I should see the breadcrumbs: "Home » Issues » Testing Ticket"


  Scenario: Issues Index Meta
  Given an 'issue' item exists for "Testing Ticket"
  And   I am logged in as: "htest-user"
  When  I visit the issues page
  Then  I should see the title: "Issues"
  And   I should see the breadcrumbs: "Home » Issues"
  But   I should not see the text: "You have to login in order to submit an issue"


  Scenario: Issues Index Meta Anonymously
  Given an 'issue' item exists for "Testing Ticket"
  And   I am not logged in
  When  I visit the issues page
  Then  I should see the title: "Issues"
  And   I should see the breadcrumbs: "Home » Issues"
  And   I should see the text: "You have to login in order to submit an issue"


  Scenario: Issue Meta
  Given an 'issue' item exists for "Testing Ticket"
  And   I am logged in as: "htest-user"
  When  I visit the show 'issue' page for "Testing Ticket"
  Then  I should see the title: "Issues"
  And   I should see the breadcrumbs: "Home » Issues » "


  # TODO: forms for all other site data have CREATE pages
  #       this test is mostly redundant with that irregularity
  Scenario: Add Issue Meta
  Given I am logged in as: "htest-user"
  When  I visit the add issue page
  But   TODO: the add issue form does not have its own page
  Then  I should see the title: "Issues"
  And   I should see the breadcrumbs: "Home » Issues"
  # Then  I should see the title: "Insert an Issue"              TODO:
  # And   I should see the breadcrumbs: "Home » Issues » Insert" TODO:
  And   I should see the text: "Add a new issue"


  Scenario: View No Issues
  When I visit the issues page
  Then I should see the text: "No issues"
  But  I should not see the issues table
  And  I should not see the text: "page list:"


  Scenario: View Issues Index
  Given an 'issue' item exists for "Testing Ticket"
  When  I visit the issues page
  Then  I should see the issues table
  And   I should see the text: "Testing Ticket add a vendor name htest-user"
  And   I should see the text: "page list:"
  But   I should not see the text: "No issues"


  Scenario: View Issue
  Given an 'issue' item exists for "Testing Ticket"
  And   I am logged in as: "htest-user"
  When  I visit the show 'issue' page for "Testing Ticket"
  And   I should see the text: "submitted by htest-user"
  And   I should see the text: "TOPIC: add a vendor name"
  And   I should see the text: "STATUS: opened"
  And   I should see the text: "PRIORITY: low"
  And   I should see the text: "Description:"
  And   I should see the text: "this is Testing Ticket"
  But   I should not see the text: "This issue is opened"
  And   I should see the text: "Add a message to this issue"


  Scenario: View Issue Anonymously
  Given an 'issue' item exists for "Testing Ticket"
  And   I am not logged in
  When  I visit the show 'issue' page for "Testing Ticket"
  Then  I should see the text: "submitted by htest-user"
  And   I should see the text: "TOPIC: add a vendor name"
  And   I should see the text: "STATUS: opened"
  And   I should see the text: "PRIORITY: low"
  And   I should see the text: "Description:"
  And   I should see the text: "this is Testing Ticket"
  But   I should not see the text: "This issue is opened"
  And   I should not see the text: "Add a message to this issue"


  Scenario: Add Issue
  Given I am logged in as: "htest-user"
  When  I visit the add issue page
  And   I click the "submit" button
  Then  I should still be on the add issue page
  And   I should see the notice: "title not defined!"

  When  I fill in the 'title' box with: "Testing Ticket"
  And   I click the "submit" button
  Then  I should still be on the add issue page
  And   I should see the notice: "message not defined!"

  When  I select the "Maybe a bug" option for "topic"
  And   I fill in the 'message' box with: "this is Testing Ticket"
  And   I click the "submit" button
  # FIXME: (#2) this is the spec if tickets were consistent with the other MVCs:
  # Then  I should be on the show 'issue' page for "Testing Ticket"
  #        but per the note above, it is this two-steps process now:
  Then  I should still be on the add issue page
  # And   I should see the text: "Operation successful" within: 'POST confirmation'

  When  I click on "Testing Ticket"
  Then  I should be on the show 'issue' page for "Testing Ticket"
  And   I should see the text: "submitted by htest-user"
  And   I should see the text: "TOPIC: maybe a bug"
  And   I should see the text: "STATUS: opened"
  And   I should see the text: "PRIORITY: low"
  And   I should see the text: "Description:"
  And   I should see the text: "this is Testing Ticket"


  Scenario: Add Issue Comment
  Given an 'issue' item exists for "Testing Ticket"
  And   I am logged in as: "htest-moderator"
  When  I visit the show 'issue' page for "Testing Ticket"
  Then  I should see the text: "Messages:"
  Then  I should see the text: "there are no messages.."
  And   I should see the text: "Add a message to this issue"
  But   I should not see the text: "You have to login in order to submit a message to this issue"

  When  I fill in the 'message' box with: "this is a Comment"
  And   I click the "submit" button
  Then  I should still be on the show 'issue' page for "Testing Ticket"
  And   I should see the text: "this is a Comment" within: 'issue comment'
  And   I should see the text: "submitted by htest-moderator" within: 'issue comment author'


  Scenario: Add Issue Comment Anonymously
  Given an 'issue' item exists for "Testing Ticket"
  And   I am not logged in
  When  I visit the show 'issue' page for "Testing Ticket"
  Then  I should see the text: "Messages:"
  Then  I should see the text: "there are no messages.."
  And   I should see the text: "You have to login in order to submit a message to this issue"
  But   I should not see the text: "Add a message to this issue"


#   TODO: moderator actions may require JS
#   Scenario: Hide Issue # requires JS
#   Given an 'issue' item exists for "Testing Ticket"
#   And   I am logged in as: "htest-moderator"
#   When  I visit the show 'issue' page for "Testing Ticket"
#   And   I click on "hide the issue"
#   Then  I should still be on the show 'issue' page for "Testing Ticket"
#
#   When  I visit the issues page
#   Then  I should see the text: "Testing Ticket (hidden) maybe a bug htest-user"
