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
             'graphics'    => 'video cards'              ,
             'wiki'        => 'Page not-found'           }
PATHS    = { 'home'        => '/'                        ,
             'login'       => '/users/login/en'          ,
             'hardware'    => '/hardware/catalogue/en/'  ,
             'search'      => '/search/form/en'          ,
             'profile'     => '/meet/user/en/'           ,

             'laptop'      => '/notebooks/catalogue/en/' ,
             'laptops'     => '/notebooks/catalogue/en/' ,
             'add laptop'  => '/notebooks/insert/en/'    ,
             'show laptop' => '/notebooks/view/en/'      ,

             'wifi'        => '/wifi/catalogue/en/'      ,
             'add wifi'    => '/wifi/insert/en/'         ,
             'show wifi'   => '/wifi/view/en/'           ,

             'wiki'        => '/wiki/page/en/Main-Page'  ,
             'add wiki'    => '/wiki/insert/en'          }
URLS     = PATHS.transform_values { | path | HOST_URL + path }
ELEMENTS = { 'breadcrumbs'    => '.position_tree_box'   ,
             'description'    => '#bb_code'             ,
             'license'        => '.not_logged_license'  ,
             'license notice' => '#license-notice'      ,
             'login controls' => '.login_table_box'     ,
             'preview'        => '.description_preview' ,
             'website stats'  => '.statistics_ext_box'  }

MODELS  = { 'PowerPC Notebook' => { :model => "#{TEST_MODEL_PREFIX}PowerPC Notebook" } ,
            'Olimex Teres'     => { :model => "#{TEST_MODEL_PREFIX}Olimex Teres"     } ,
            'PinebookPro'      => { :model => "#{TEST_MODEL_PREFIX}PinebookPro"      } ,
            'Bonobo ThinkTop'  => { :model => "#{TEST_MODEL_PREFIX}Bonobo ThinkTop"  } ,
            'Libre PCI'        => { :model => "#{TEST_MODEL_PREFIX}Libre PCI"        } ,
            'Libre USB'        => { :model => "#{TEST_MODEL_PREFIX}Libre USB"        } ,
            'NonFree PCI'      => { :model => "#{TEST_MODEL_PREFIX}NonFree PCI"      } }
VIDDIDS = { 'Libre PCI'   => { :viddid => "#{TEST_VENDOR_ID   }:0001" , :module => 'pci-libre'   } ,
            'Libre USB'   => { :viddid => "#{TEST_VENDOR_ID   }:0002" , :module => 'usb-libre'   } ,
            'NonFree PCI' => { :viddid => "#{TEST_VENDOR_ID   }:0003" , :module => 'pci-nonfree' } ,
            'Unknown'     => { :viddid => "#{UNKNOWN_VENDOR_ID}:0004" , :module => 'unknown'     } }
LSPCI = { 'Libre PCI' => "Slot:	00:02.0\rClass:	VGA compatible controller [0300]\rVendor:	Intel Corporation [8086]\rDevice:	2nd Generation Core Processor Family Integrated Graphics Controller [0102]" ,
          'Unknown'   => "Slot:	00:02.0\rClass:	VGA compatible controller [0300]\rVendor:	Intel Corporation [8086]\rDevice:	2nd Generation Core Processor Family Integrated Graphics Controller [0102]" }

REDIRECT_RESP = '<header-refresh>' # per: HeaderObj ::redirect()


## setup/teardown ##

Before do | scenario |
  if File.exists? TESTDATA_CLEANUP_SCRIPT
    # system TESTDATA_CLEANUP_CMD
    puts (`#{TESTDATA_CLEANUP_SCRIPT}`.gsub /^/ , "    [DB]: ").cltblue
    # printf "[DB]: %s\n".cltblue , `#{TESTDATA_CLEANUP_SCRIPT}`.cltblue
    # puts `#{TESTDATA_CLEANUP_SCRIPT}`.map { | line | "[DB]: #{line}\n".cltblue }
  else
    raise CLEANUP_SCRIPT_ERR_MSG
  end
end


LAPTOP_MSG = "Thanks for your contribution! The device page has to be approved by an administrator of the website"
WIFI_MSG   = "You are not a registered user or you have not logged in. Your contribution won't be published until an administrator approves it. If you want your contributions to be automatically published please log in or create an account."

PASS_SOUND = '/usr/share/sounds/speech-dispatcher/test.wav'
FAIL_SOUND = '/usr/share/sounds/alsa/Noise.wav'
# SOUNDS     = [ PASS_SOUND , FAIL_SOUND ]
# `which aplay && aplay -q FAIL_SOUND || echo "h-source.rb aplay NFG"`
PLAY_CMD_FMT = "which aplay && aplay -q %s || echo 'h-source.rb aplay NFG'"
SOUND_VB = true
def play_cmd sound_file ; printf (sound_file.gsub /[;`&|]*/ , '_') ; end ; # .gsub(/\s+/ , ' ') ; end ;


After do | scenario |
  Cucumber.wants_to_quit = scenario.failed?


  # `which aplay && aplay -q #{ (! scenario.failed?) ? PASS_SOUND : FAIL_SOUND }`
  # `which aplay && aplay -q #{FAIL_SOUND}` if scenario.failed?
  sound_file = (! scenario.failed?) ? PASS_SOUND : FAIL_SOUND
  # `#{play_cmd sound_file}` if scenario.failed? || SOUND_VB

#   #{SOUNDS[(scenario.failed?) ? 1 : 0]}`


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

# parse the Refresh redirect header #

# header redirect upon POST device and GET new wiki is not handled automatically
def refresh_header       ; page.driver.browser.agent.history.last['refresh'] || '' ; end ;
def is_header_redirect   ; ! refresh_header.empty?                                 ; end ;
def header_redirect_url  ; (refresh_header.split 'url=')[1] || ''                  ; end ;
def handle_header_redirect
  visit header_redirect_url if is_header_redirect && page.html == REDIRECT_RESP
end


# pre-process for display, CSS quirks, etc #

# strip irrelevant backslash-escaped whitespace characters from the returned HTML
def filter_esc_chars text ; html.gsub /[\n\t ]+/ , ' ' ; end ;

# transform MODELS names into VIDDIDS
def transform_modelnames text
  prefix = "VendorID:ProductID code of the device: "
  model  = ((text.match /#{prefix}(.*)$/) || [])[1]
  text   = text.gsub /#{prefix}.*/ , "#{prefix + VIDDIDS[model][:viddid]}" if model

  text
end

# transform friendly feature names into testdata-prefixed names
def prefix_modelnames text
  MODELS.keys.each do | model_name |
    text = text.gsub model_name , MODELS[model_name][:model]
  end
  text
end

# all of the above
def normalize_web text , html
  html = filter_esc_chars html
  text = transform_modelnames text
  text = prefix_modelnames text

  [ text , html ]
end


## Given ##

Given /^a moderator: "([^"]*)" is registered$/ do | login |
  # false
  step "a user: \"#{login}\" is registered" # TODO: distinguish moderator from member
end

Given /^a user: "([^"]*)" is registered$/ do | login |
  visit URLS['profile'] + login
  step "I should see the breadcrumbs: \"Home » meet #{login}\""
  step "I should see the text: \"Public profile of #{login}\""
end

Given /^the "([^"]*)" "([^"]*)" item is unknown$/ do | model , type |
# Given /^a "(.*)" item for the "(.*)" does not exist/ do | type , model |
  # this would be nice; but fine-grained control would need more helper
  # libs/scripts - in principle, we could test the production instance;
  # but the URL schema includes the DB ID, making this more difficult.
  # The only way to find by model name is the search feature;
  # but that would be cross-cuttng to use as a setup valildation
  # ('Before', "Background", 'Given').
  pending # unused
end

Given /^a "([^"]*)" item exists for "([^"]*)"$/ do | type , model |
  step "I am logged in as: \"htest-user\""
  step "I visit the add #{type} page"
  step "I fill in the 'model' box with: \"#{model}\""
  step "I fill in the 'VendorID:ProductID' box with the VidDid for the \"#{model}\"" if type != 'laptop'
  step "I click the \"Save\" button"
  step "I should see the breadcrumbs: \"Home » Hardware » #{NAMES[type]} » #{model}\""
  step "I should see the text: \"model: #{model}\""
end

Given /^no "([^"]*)" items exist$/ do | type |
  category = (type == 'wiki') ? 'Wiki' : 'Hardware'
  text     = (type == 'wiki') ? " the wiki page has not been found" :
                                "No #{NAMES[type]} found..."

  visit URLS[type]
  step "I should see the breadcrumbs: \"Home » #{category} » #{NAMES[type]}\""
  step "I should see the text: \"#{text}\""
end

Given /^I am logged in as: "([^"]*)"$/ do | login |
  step "I visit the home page"
  step "I fill in the 'username' box with: \"#{login}\""
  step "I fill in the 'password' box with: \"#{PASSWORDS[login]}\""
  step "I click the \"login\" button"
  step "I should not see the text: \"Login form:\" within: '#{ELEMENTS['login controls']}'"
  step "I should see the text: \"Hello\" within: '#{          ELEMENTS['login controls']}'"
  step "I should see the text: \"Hello #{login}\" within: '#{ ELEMENTS['login controls']}'"
  step "I should see the text: \"(logout)\" within: '#{       ELEMENTS['login controls']}'"
  (expect page).to have_css '.login_box_logged'
end

Given /^I am not logged in$/ do
  step "I visit the home page"
  step "I should see the text: \"Login form:\" within: '#{ ELEMENTS['login controls']}'"
  step "I should not see the text: \"Hello\" within: '#{   ELEMENTS['login controls']}'"
  step "I should not see the text: \"(logout)\" within: '#{ELEMENTS['login controls']}'"
  (expect page).not_to have_css '.login_box_logged'
end


## When ##

When /^I log in as: "([^"]*)"$/ do | login |
  step "I am logged in as: \"#{login}\""
end

When /^I log out$/ do
  step "I am not logged in"
end

When /^I visit the (.*) page$/ do | page |
  visit URLS[page]
end

When /^I click on: "([^"]*)"$/ do |link|
  click_link link

  handle_header_redirect
end

When /^I click the "([^"]*)" button$/ do | button |
  click_button button

  handle_header_redirect
end

When /^I fill in the '([^']*)' box with: "([^"]*)"$/ do | field , value |
  value = prefix_modelnames value

  fill_in field , :with => value
end

When /^I fill in the 'VendorID:ProductID' box with the VidDid for the "([^"]*)"$/ do | model |
  step "I fill in the 'pci_id' box with: \"#{VIDDIDS[model][:viddid]}\""
end

When /^I fill in the 'lspci' box with the `lspci` output for "([^"]*)"$/ do | model |
  value = LSPCI[model]

  fill_in 'lspci' , :with => value
end

When /^I select the "([^"]*)" radio button for "([^"]*)"$/ do | button , radio_set |
  (find :radio_button , radio_set , with: button).set true
end

When /^I select the "([^"]*)" option for "([^"]*)"$/ do | option , options_set |
  # option = { 'yes, but without 3D' => "yes, but without 3D  acceleration" }[option]
  option += " acceleration" if option == 'yes, but without 3D'
  select option , :from => options_set
end


## Then ##

Then /^I should be on the show (.*) page for "([^"]*)"$/ do | page , model |
  model  = MODELS[model][:model].gsub ' ' , '-'
  url_rx = /#{PATHS["show #{page}"]}[0-9]+\/#{model}\//

  (expect current_url).to match url_rx
end

Then /^I should be on the (.*) page$/ do | page |
  url = current_url.gsub /#{URLS[page]}.*/ , URLS[page]

  (expect url).to have_text URLS[page]
end

Then /^I should still be on the (.*) page$/ do | page |
  step "I should be on the #{page} page"
end

Then /^I should see the title: "([^"]*)"$/ do | title |
  expect(page).to have_title title
end

Then /^I should see the breadcrumbs: "([^"]*)"$/ do | breadcrumbs |
  step "I should see the text: \"#{breadcrumbs}\" within: 'breadcrumbs'"
end

Then /^I should not see the breadcrumbs: "([^"]*)"$/ do | breadcrumbs |
  step "I should not see the text: \"#{breadcrumbs}\" within: 'breadcrumbs'"
end

Then /^I note the number of users logged$/ do
  @n_users_logged = ((Nokogiri::HTML page.html).css 'span.user_logged').text.to_i
end

Then /^I should see the users logged has increased by one$/ do
  # NOTE: 'I note the number of users logged:' must be called first
  n_users_logged = @n_users_logged + 1 ; @n_users_logged = nil ;
  step "I should see the text: \"#{n_users_logged}\" within: 'span.user_logged'"
end

When /^I note the number of hardware items in the DB$/ do
  @n_hardware_items = ((Nokogiri::HTML page.html).css '.statistics_ext_box').text.to_i
end

Then /^I should see the number of hardware items in the DB has increased by: (.*)$/ do | n_inc |
  # NOTE: 'I note the number of hardware items' must be called first
  n_hardware_items = @n_hardware_items + n_inc.to_i ; @n_hardware_items = nil ;

  step "I should see the text: \"TOTAL #{n_hardware_items}\" within: '.statistics_ext_box'"
end

Then /^I should see the text: "([^"]*)"$/ do | text |
  if text.include? "within:"
    puts "ERROR: the within: term is ambiguous - text='#{text}'"
    return false
  end

  text , html = normalize_web text , page.html

  if (LAPTOP_MSG.include? text) || (WIFI_MSG.include? text)
    step "I should see the text: \"#{text}\" within: '#{ ELEMENTS['login controls']}'"
  else
    (expect html).to have_text text
  end
end

Then /^I should not see the text: "([^"]*)"$/ do | text |
  html = filter_esc_chars page.html

  (expect html).not_to have_text text
end
CSS_RX = '[0-9A-Za-z\-_\.# ]*\'*'                   # WIP
ELEMENTS['search no-js'] = '#search-model-nojs-div' # WIP
Then /^I should see the text: "([^"]*)" within: '(#{CSS_RX})'$/ do | text , element |
# step "I should see the text: \"#{text.gsub /\ within: .*/ , ''}\""
  text , html = normalize_web text , page.html

  within (ELEMENTS[element] || element) do
    (expect html).to have_text text
  end
end

Then /^I should not see the text: "([^"]*)" within: '(#{CSS_RX})'$/ do | text , element |
# step "I should not see the text: \"#{text.gsub /\ within: .*/ , ''}\""
  text , html = normalize_web text , page.html

  within (ELEMENTS[element] || element) do
    (expect html).not_to have_text text
  end
end

Then /^I should see the link: "([^"]*)"$/ do | text |
  (expect page).to have_link text
end
