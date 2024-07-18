## sanity checks ##

if (! defined? HOST_URL) || (! defined? PASSWORDS)
  puts "No can do! Did you forget to configure test/features/support/config/rb?"
  exit
end


## constants ##

DUMP_HTML_ON_FAIL    = false # debug logging
DUMP_HEADERS_ON_FAIL = false # debug logging

NAMES    = { 'laptop'      => 'notebooks'                ,
             'laptops'     => 'notebooks'                ,
             'wifi'        => 'wifi cards'               ,
             'graphics'    => 'video cards'              }
PATHS    = { 'home'        => '/'                        ,
             'hardware'    => '/hardware/catalogue/en/'  ,
             'profile'     => '/meet/user/en/'           ,
             'laptop'     => '/notebooks/catalogue/en/' ,
             'laptops'     => '/notebooks/catalogue/en/' ,
             'add laptop'  => '/notebooks/insert/en/'    ,
             'show laptop' => '/notebooks/view/en/'      ,
             'wifi'        => '/wifi/catalogue/en/'      ,
             'add wifi'    => '/wifi/insert/en/'         ,
             'show wifi'   => '/wifi/view/en/'           }
URLS     = PATHS.transform_values { | path | HOST_URL + path }
ELEMENTS = { 'login controls' => '.login_table_box'     ,
             'website stats'  => '.statistics_ext_box'  ,
             'breadcrumbs'    => '.position_tree_box'   ,
             'description'    => '#bb_code'             ,
             'preview'        => '.description_preview' }

MODELS  = { 'PowerPC Notebook' => { :model => "#{TEST_MODEL_PREFIX}PowerPC Notebook" } ,
            'Olimex Teres'     => { :model => "#{TEST_MODEL_PREFIX}Olimex Teres"     } ,
            'PinebookPro'      => { :model => "#{TEST_MODEL_PREFIX}PinebookPro"      } ,
            'Bonobo ThinkTop'  => { :model => "#{TEST_MODEL_PREFIX}Bonobo ThinkTop"  } }

RELOAD_RESP = '<header-refresh>' # per: GenericController::viewRedirect()


## setup/teardown ##

Before do | scenario |
  raise CLEANUP_SCRIPT_ERR_MSG unless File.exists? TESTDATA_CLEANUP_SCRIPT

  system TESTDATA_CLEANUP_CMD
end

After do | scenario |
  Cucumber.wants_to_quit = scenario.failed?


  ## debugging ##

  if scenario.failed?
    if DUMP_HEADERS_ON_FAIL
      puts "DEBUG: history=(#{page.driver.browser.agent.history.size})"
      page.driver.browser.agent.history.each do | page |
        print "DEBUG: code=#{page.code}"
        print " filename=#{page.filename}"
        print " title=#{page.title}"
        puts  " refresh=#{page.response['refresh']}"
        puts "DEBUG: body=#{page.body}" if DUMP_HTML_ON_FAIL
      end
    elsif DUMP_HTML_ON_FAIL
      puts "DEBUG: page path: #{current_path}"
      puts "DEBUG: page title: '#{page.title.nil?  ? 'nil'   : page.title}'"
      puts "DEBUG: page HTML: '#{ page.html.empty? ? 'empty' : page.html }'"
    else
      # always show URL, page title, and error notices upon failure
      # notice = page.html.match /<div class='alert'><p>(.*)<\/p><\/div>/m
      notices = (Nokogiri::HTML page.html).css 'div.alert'

      puts "DEBUG: page path: #{current_path}"
      puts "DEBUG: page title: '#{page.title.nil?  ? 'nil'   : page.title}'"
      puts "DEBUG: HTML notice: <empty>" if page.html.empty?
      notices.each { | notice | puts "DEBUG: HTML notice: #{notice.text}" }
    end
  end
end


## helpers ##

# parse the Refresh redirect header
def refresh_header       ; page.driver.browser.agent.history.last['refresh'] || '' ; end ;
def is_header_redirect   ; ! refresh_header.empty?                                 ; end ;
def header_redirect_url  ; (refresh_header.split 'url=')[1] || ''                  ; end ;
def header_redirect_mvc  ; (header_redirect_url.split '/')[0] || ''                ; end ;

# strip newlines from returned HTML
def filter_newlines text ; text.gsub ': ' , ":\n" ; end ;

# transform friendly feature names into testdata-prefixed names
def transform_modelnames text
  MODELS.keys.each do | model_name |
    text = text.gsub model_name , MODELS[model_name][:model]
  end
  text
end


## Given ##

Given /^a moderator: "(.*)" is registered$/ do | login |
  step "a user: \"#{login}\" is registered" # TODO: distinguish moderator from member
end

Given /^a user: "(.*)" is registered$/ do | login |
  visit URLS['profile'] + login
  step "I should see the breadcrumbs: \"Home » meet #{login}\""
  step "I should see the text: \"Public profile of #{login}\""
end

Given /^a "(.*)" item for the "(.*)" does not exist/ do | type , model |
  # this would be nice; but fine-grained control would need more helper
  # libs/scripts - in principle, we could test the production instance;
  # but the URL schema includes the DB ID, making this more difficult.
  # The only way to find by model name is the search feature;
  # but that would be cross-cuttng to use as a setup valildation
  # ('Before', "Background", 'Given').
  pending
end

Given /^no "(.*)" items exist$/ do | type |
  visit URLS[type]
  step "I should see the breadcrumbs: \"Home » Hardware » #{NAMES[type]}\""
  step "I should see the text: \"No #{NAMES[type]} found...\""
end

Given /^I am logged in as: "(.*)"$/ do | login |
  step "I am on the home page"
  step "I fill in the \"username\" box with \"#{login}\""
  step "I fill in the \"password\" box with \"#{PASSWORDS[login]}\""
  step "I click the \"login\" button"
  step "I should not see the text: \"Login form:\" within: " + ELEMENTS['login controls']
  step "I should see the text: \"Hello\" within: "           + ELEMENTS['login controls']
  step "I should see the text: \"Hello #{login}\" within: "  + ELEMENTS['login controls']
  step "I should see the text: \"(logout)\" within: "        + ELEMENTS['login controls']
  (expect page).to have_css '.login_box_logged'
end

Given /^I am not logged in$/ do
  step "I am on the home page"
  step "I should see the text: \"Login form:\" within: "  + ELEMENTS['login controls']
  step "I should not see the text: \"Hello\" within: "    + ELEMENTS['login controls']
  step "I should not see the text: \"(logout)\" within: " + ELEMENTS['login controls']
  (expect page).not_to have_css '.login_box_logged'
end

Given /^I am on the (.*) page$/ do | page |
  step "I visit the #{page} page"
end


## When ##

When /I log in as: "(.*)"$/ do | login |
  step "I am logged in as: \"#{login}\""
end

When /I log out$/ do
  step "I am not logged in"
end

When /^I visit the (.*) page$/ do | page |
  visit URLS[page]
end

When /^I click on "(.*)"$/ do |link|
  click_link link
end

When /^I fill in the "(.*)" box with "(.*)"$/ do | field , value |
  value = transform_modelnames value

  fill_in field , :with => value
end

When /^I click the "(.*)" button$/ do | button |
  click_button button

  # header redirect upon POST new device is not handled automatically
  visit header_redirect_url if is_header_redirect && page.html == RELOAD_RESP
end

When /^I select the "(.*)" radio button$/ do | button |
  (find :radio_button , 'distribution' , with: button).set true
end


## Then ##

Then /^I should see the title: "(.*)"$/ do | title |
  expect(page).to have_title title
end

Then /^I should see the breadcrumbs: "(.*)"$/ do | breadcrumbs |
  step "I should see the text: \"#{breadcrumbs}\" within: breadcrumbs"
end

Then /^I should not see the breadcrumbs: "(.*)"$/ do | breadcrumbs |
  step "I should not see the text: \"#{breadcrumbs}\" within: breadcrumbs"
end

@n_users_logged = nil
Then /^I note the number of users logged:$/ do
  @n_users_logged = ((Nokogiri::HTML page.html).css 'span.user_logged').text.to_i
puts "@n_users_logged=#{@n_users_logged} IN"
end

Then /^I should see the users logged: has increased by one$/ do
  # NOTE: 'I note the number of users logged:' must be called first
# WIP: this test is not working yet
puts "@n_users_logged=#{((Nokogiri::HTML page.html).css 'span.user_logged').text} OUT"
  n_users_logged = @n_users_logged + 1 ; @n_users_logged = nil ;
  step "I should see the text: \"#{n_users_logged}\" within: " + 'span.user_logged'
end

Then /^I should see the text: "(.*)"$/ do | text |
  text = filter_newlines text if text.start_with? 'tested on: '
  text = transform_modelnames text

  (expect page).to have_text text
end

Then /^I should not see the text: "(.*)"$/ do | text |
  text = filter_newlines text if text.start_with? 'tested on: '

  (expect page).not_to have_text text
end

Then /^I should see the text: "(.*)" within: (.*)$/ do | text , element |
  within (ELEMENTS[element] || element) do
    step "I should see the text: \"#{text}\""
  end
end

Then /^I should not see the text: "(.*)" within: (.*)$/ do | text , element |
  within ( ELEMENTS[element] || element) do
    step "I should not see the text: \"#{text}\""
  end
end
