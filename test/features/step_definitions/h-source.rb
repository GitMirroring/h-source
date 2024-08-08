## constants ##

DEVICE_TYPES = [ 'notebook' , 'wifi' , 'videocard' , 'printer' , 'scanner' , 'threegcard' ,
                 'soundcard' , 'webcam' , 'bluetooth' , 'acquisitioncard'                 ,
                 'fingerprintreader' , 'ethernetcard' , 'sdcardreader'  , 'modem'         ,
                 'raidadapter' , 'hostcontroller'                                         ]

TEST_HARDWARE_NAMES = [ 'PowerPC Notebook' , 'Olimex Teres' , 'PinebookPro' ]          +
                        (DEVICE_TYPES.map { | ea | "Libre PCI #{  ea.capitalize}" ; }) +
                        (DEVICE_TYPES.map { | ea | "NonFree PCI #{ea.capitalize}" ; })
TEST_ISSUE_NAMES    = [ 'A Ticket' ]
TEST_WIKI_NAMES     = [ 'A Wiki Article'         ,
                        'Duplicate Wiki Article' ]

PATHS = { 'home'                 => '/'                           ,
          'hardware'             => '/hardware/catalogue/en/'     ,

          # login and user
          'change email'         => '/my/email/en/'               ,
          'change password'      => '/my/password/en/'            ,
          'control panel'        => '/my/home/en'                 ,
          'delete account'       => '/my/goodbye/en/'             ,
          'edit profile'         => '/my/profile/en/'             ,
          'login'                => '/users/login/en/'            ,
          'profile'              => '/meet/user/en/'              ,

          # issues
          'issue'                => '/issues/viewall/en/'         ,
          'issues'               => '/issues/viewall/en/'         ,
          'add issue'            => '/issues/viewall/en/'         , # FIXME: needs work
          'show issue'           => '/issues/view/en/'            , # FIXME: needs work

          # search
          'search'               => '/search/form/en'             ,
          'search model results' => '/search/results/en/'         ,
          'search pciid results' => '/search/bypciid/en'          ,
          'search lspci results' => '/search/bylspci/en'          ,

          # wiki
          'wiki'                 => '/wiki/page/en/Main-Page'     ,
          'add wiki'             => '/wiki/insert/en'             ,
          'show wiki'            => '/wiki/page/en/'              ,
          'wiki talk'            => '/wiki/talk/en/'              ,

          # laptops (aliases for 'notebooks')
          # 'laptop'               => '/notebooks/catalogue/en/'    ,
          # 'laptops'              => '/notebooks/catalogue/en/'    ,
          # 'add laptop'           => '/notebooks/insert/en/'       ,
          # 'show laptop'          => '/notebooks/view/en/'         ,
          # 'laptop talk'          => '/notebooks/talk/en/'         ,

          # history
          'hardware history'     => '/special/modifications/en'   }.merge \
        ( # devices
          DEVICE_TYPES.map do | ea |
            plural = ([ 'wifi' , 'bluetooth' ].include? ea) ? '' : 's'
            { ea           => "/#{ea}#{plural}/catalogue/en/" ,
              "#{ea}s"     => "/#{ea}#{plural}/catalogue/en/" ,
              "add #{ea}"  => "/#{ea}#{plural}/insert/en/"    ,
              "show #{ea}" => "/#{ea}#{plural}/view/en/"      ,
              "#{ea} talk" => "/#{ea}#{plural}/talk/en/"      }
          end.reduce({}) { | h , kvps | kvps.each { | k , v | h[k] = v } ; h ; }
        )
URLS  = PATHS.transform_values { | path | HOST_URL + path }

# mappings of MVCs to various display strings
TITLES        = { 'acquisitioncard'   => 'Acquisition Card'    ,
                  'bluetooth'         => 'Bluetooth'           ,
                  'ethernetcard'      => 'Ethernet Cards'      ,
                  'fingerprintreader' => 'Fingerprint Readers' ,
                  'hostcontroller'    => 'Host Controllers'    ,
                  'issue'             => 'Issues'              ,
                  # 'laptop' => 'notebooks'  ,
                  'modem'             => 'Modems'              ,
                  'notebook'          => 'Notebooks'           ,
                  'printer'           => 'Printers'            ,
                  'raidadapter'       => 'RAID Adapters'       ,
                  'scanner'           => 'Scanners'            ,
                  'sdcardreader'      => 'SD Card Readers'     ,
                  'soundcard'         => 'Sound Cards'         ,
                  'videocard'         => 'Video Cards'         ,
                  'threegcard'        => '3G Cards'            ,
                  'webcam'            => 'Webcam'              ,
                  'wifi'              => 'Wifi'                ,
                  'wiki'              => 'Main Page'           }
DISPLAY_NAMES = { 'acquisitioncard'   => 'acquisition cards'   ,
                  'bluetooth'         => 'bluetooth'           ,
                  'bluetooth'         => 'bluetooth devices'   ,
                  'ethernetcard'      => 'ethernet cards'      ,
                  'fingerprintreader' => 'fingerprint readers' ,
                  'hostcontroller'    => 'host controllers'    ,
                  'laptop'            => 'notebooks'           ,
                  'laptops'           => 'notebooks'           ,
                  'modem'             => 'modems'              ,
                  'notebook'          => 'notebooks'           ,
                  'printer'           => 'printers'            ,
                  'raidadapter'       => 'RAID adapters'       ,
                  'scanner'           => 'scanners'            ,
                  'threegcard'        => '3G-cards'            ,
                  'soundcard'         => 'sound cards'         ,
                  'sdcardreader'      => 'SD card readers'     ,
                  'webcam'            => 'webcams'             ,
                  'videocard'         => 'video cards'         ,
                  'wifi'              => 'wifi cards'          ,
                  'wiki'              => 'Page not-found'      }
BREADCRUMBS   = { 'issue'    => "Home » Issues"   ,
                  # 'laptop' => 'Hardware' ,
                  # 'notebook' => 'Hardware' ,
                  # 'sdcardreader' => 'SD card readers' ,
                  # 'videocard' => 'Video Cards'      ,
                  # 'printer' => 'Hardware'      ,
                  # 'videocard' => 'Hardware'      ,
                  # 'wifi'     => 'Hardware' ,
                  # 'threegcard' =>
                  'wiki'     => "Home » Wiki"     }.merge \
              (
                DEVICE_TYPES.map do | type |
                  # FIXME: capitalize and unify breadcrumbs and other display strings (probably DISPLAY_NAMES and TITLES should be the same set)
                  { type => "Home » Hardware » #{DISPLAY_NAMES[type].gsub '3G ' , '3G-'}" }
                  # { type => "Home » Hardware » #{DISPLAY_NAMES[type].gsub /\b\w/ , &:upcase}" }
                  # FIXME: it should be as simple as this -->
                  # { type => "Home » Hardware » #{TITLES[type]}" }
                end.reduce({}) { | h , kvps | kvps.each { | k , v | h[k] = v } ; h ; }
              )

# mapping of visible text in fake button images, to the alt text which cucumber can click
FAKE_BUTTONS = { 'edit'        => 'edit page'                           ,
                 'history'     => 'history page'                        ,
                 'new'         => 'Insert a new wiki page'              ,
                 'talk'        => 'talk page'                           }

ELEMENTS     = { # indexed by element text:
                 'back'    => '#back-a'     ,
                 'edit'    => '#edit-input' ,
                 'history' => '#history-a'  ,
                 'new'     => '#new-a'      ,
                 'talk'    => '#talk-a'     ,
                 # indexed by feature name:
                 'breadcrumbs'          => '.position_tree_box'              ,
                 'description'          => '.notebook_description_value'     , # FIXME: this is also on the wifi pages
                 'description input'    => '#bb_code'                        ,
                 'hardware history'     => '.page_history'                   ,
                 'hardware statistics'  => '#hardware-stats-table'           ,
                 'issue comment'        => '.message_view_description'       ,
                 'issue comment author' => '.issues_message_item_user_inner' ,
                 'issues table'         => '.issues_viewall_table'           ,
                 'last modifications'   => '.last_modifications'             ,
                 'license'              => '.not_logged_license'             ,
                 # 'license notice'       => '#license-notice'                 ,
                 'logged in'            => '.login_box_logged'               ,
                 'login controls'       => '.login_table_box'                ,
                 # 'n laptop'             => '#n-notebook-td'                  ,
                 'n notebook'           => '#n-notebook-td'                  ,
                 'n members'            => '#n-regular-td'                   ,
                 'n moderators'         => '#n-privileged-td'                ,
                 'n users'              => '#n-total-users-td'               ,
                 'n total'              => '#n-total-hardware-td'            ,
                 'n wifi'               => '#n-wifi-td'                      ,
                 'notice'               => 'div.alert'                       ,
                 'POST confirmation'    => '.executed'                       ,
                 'preview'              => '.description_preview'            ,
                 'revision notice'      => '.revision_alert'                 ,
                 'user statistics'      => '#login-stats-table'              ,
                 'website statistics'   => '.statistics_ext_box'             }

# VIDDIDS = { 'Libre PCI Wifi'     => { :viddid => "#{TEST_VENDOR_ID   }:0001" , :module => 'libre-wifi' } ,
#             'Libre USB Wifi'     => { :viddid => "#{TEST_VENDOR_ID   }:0002" , :module => 'libre-wifi' } ,
#             'NonFree PCI Wifi'   => { :viddid => "#{TEST_VENDOR_ID   }:0003" , :module => 'nonfree'    } ,
#             'Unknown PCI Device' => { :viddid => "#{UNKNOWN_VENDOR_ID}:9999" , :module => 'unknown'    } }
VIDDIDS = { 'Unknown PCI Device' => { :viddid => "#{UNKNOWN_VENDOR_ID}:9999" , :module => 'unknown.ko' } }.merge \
          (
            DEVICE_TYPES.map do | type |
              { "Libre PCI #{  type.capitalize}" => { :viddid => "#{TEST_VENDOR_ID}:0000" , :module => "libre-#{type}.ko"   } ,
                "NonFree PCI #{type.capitalize}" => { :viddid => "#{TEST_VENDOR_ID}:0001" , :module => "nonfree-#{type}.ko" } }
            end.reduce({}) { | h , kvps | kvps.each { | k , v | h[k] = v } ; h ; }
          )
LSPCI   = { 'Libre PCI Wifi'     => "Slot: 00:00.0\nClass: Ethernet controller [0200]\nVendor: GNU Uncorporated [#{(VIDDIDS['Libre PCI Wifi'    ][:viddid].split ':')[0]}]\nDevice: Contrived PCI Device [#{(VIDDIDS['Libre PCI Wifi'    ][:viddid].split ':')[1]}]" ,
            'Unknown PCI Device' => "Slot: 00:00.0\nClass: Ethernet controller [0200]\nVendor: GNU Uncorporated [#{(VIDDIDS['Unknown PCI Device'][:viddid].split ':')[0]}]\nDevice: Contrived PCI Device [#{(VIDDIDS['Unknown PCI Device'][:viddid].split ':')[1]}]" }

REDIRECT_RESP = '<header-refresh>' # per: HeaderObj ::redirect()

CSS_RX  = '[0-9A-Za-z\-_\.# ]*\'*'
URL_RXS = { 'issue'  => { :prefix => ''                   , :id_rx => '[0-9]+/[0-9]+/[0-9a-f]+' } ,
            # 'laptop' => { :prefix => TEST_HARDWARE_PREFIX , :id_rx => '[0-9]+/'                 } , # alias for 'notebook'
            # 'wifi'   => { :prefix => TEST_HARDWARE_PREFIX , :id_rx => '[0-9]+/'                 } ,
            'wiki'   => { :prefix => TEST_WIKI_PREFIX     , :id_rx => ''                        } }.merge \
          (
            DEVICE_TYPES.map do | type |
              { type => { :prefix => TEST_HARDWARE_PREFIX , :id_rx => '[0-9]+/' } }
            end.reduce({}) { | h , kvps | kvps.each { | k , v | h[k] = v } ; h ; }
          )

ANON_LAPTOP_MSG = "Thanks for your contribution! The device page has to be approved by an administrator of the website"
ANON_DEVICE_MSG = "You are not a registered user or you have not logged in. Your contribution won't be published until an administrator approves it. If you want your contributions to be automatically published please log in or create an account."


## helpers ##

# locators

def scrape_element_text locator
  ((Nokogiri::HTML page.html).css locator).text
end

def is_already_on page ; current_url.start_with? (page.gsub /\/$/ , '') ; end ;

# logging
def log_db msg          ; msg.gsub! /\n$/ , ''
                          color = msg =~ /^(PHP Fatal error:|Stack trace:|#[0-9])/ ? 'red' : 'ltblue'
                          puts "    [DB]: #{    msg}".send color              ; end ;
def log_server msg      ; puts "    [SERVER]: #{msg}".ltblue                  ; end ;
def log_pass msg        ; puts "    [PASS]: #{  msg}".green                   ; end ;
def log_error msg       ; puts "    [ERROR]: #{ msg}".red                     ; end ;
def log_debug msg       ; puts "[DEBUG]: #{     msg}".yellow                  ; end ;
def dump_html_file html ; (DUMP_FILE.empty?) ? html : (File.write DUMP_FILE , html) ; end # WIP

# parse the Refresh redirect header #

# header redirect upon POST device and GET new wiki is not handled automatically
def refresh_header       ; page.driver.browser.agent.history.last['refresh'] || '' ; end ;
def is_header_redirect   ; ! refresh_header.empty?                                 ; end ;
def header_redirect_url  ; (refresh_header.split 'url=')[1] || ''                  ; end ;
def handle_header_redirect
  log_error  "FIXME: is_header_redirect without REDIRECT_RESP" if   is_header_redirect && ! (page.html == REDIRECT_RESP)
  log_error  "FIXME: REDIRECT_RESP without is_header_redirect" if ! is_header_redirect &&   (page.html == REDIRECT_RESP)
  log_server "redirecting to #{header_redirect_url}"           if   is_header_redirect &&    page.html == REDIRECT_RESP

  visit header_redirect_url if is_header_redirect && page.html == REDIRECT_RESP
end


# pre-process for display, CSS quirks, etc #

# strip irrelevant backslash-escaped whitespace characters from the returned HTML
def filter_esc_chars html ; html.gsub /[\n\t]/ , ' ' ; end ;

# collapse all remaining whitespace
def collapse_whitespace html ; html.gsub /\ +/ , ' ' ; end ;

# transform model names into VID-DID
def transform_modelnames text
  prefix = "VendorID:ProductID code of the device: "
  model  = ((text.match /#{prefix}(.+)$/) || [])[1]
  text   = text.gsub /#{prefix}.*/ , "#{prefix + VIDDIDS[model][:viddid]}" if model

  text
end

# transform model names into testdata-prefixed names
def prefix_testdata_names text
  TEST_HARDWARE_NAMES.each do | name |
    prefixed_name = TEST_HARDWARE_PREFIX + name
    text          = (text.include? prefixed_name) ? text : (text.gsub name , prefixed_name)
  end
  TEST_ISSUE_NAMES.each do | name |
    prefixed_name = TEST_ISSUE_PREFIX + name
    text          = (text.include? prefixed_name) ? text : (text.gsub name , prefixed_name)
  end
  TEST_WIKI_NAMES.each do | name |
    prefixed_name = TEST_WIKI_PREFIX + name
    text          = (text.include? prefixed_name) ? text : (text.gsub name , prefixed_name)
  end

  text
end

# all of the above
def normalize_web text , html
  html = filter_esc_chars      html
  html = collapse_whitespace   html
  text = transform_modelnames  text
  text = prefix_testdata_names text

  [ text , html ]
end

# FIXME: implement uniform GUI notices
def flatten_nested_notices html
  doc        = Nokogiri::HTML html
  notices    = doc.search ELEMENTS['notice']
  notice_css = ELEMENTS['notice'].gsub /.*\./ , ''

  notices.each do | notice |
    notice.parent.replace notice if notice.parent['class'] == notice_css
  end

  notices = doc.search ELEMENTS['notice']

  notices.size ? doc.to_html : html
end


## setup/teardown ##

# sanity checks
if (! defined? HOST_URL) || (! defined? PASSWORDS)
  log_error "No can do! Did you forget to configure test/features/support/config/rb?"
  exit
elsif ! system "curl -s -o /dev/null #{HOST_URL}"
  log_error "host at HOST_URL not responding"
  exit
end

Before do | scenario |
  if File.exists? TESTDATA_CLEANUP_SCRIPT
    `#{TESTDATA_CLEANUP_SCRIPT} 2>&1`.each_line { | line | log_db line ; }
  else
    raise CLEANUP_SCRIPT_ERR_MSG
  end
end

After do | scenario |
  Cucumber.wants_to_quit = scenario.failed?

  # debugging
  if scenario.failed?
    if DUMP_HEADERS_ON_FAIL
      log_debug "history=(#{page.driver.browser.agent.history.size})"
      page.driver.browser.agent.history.each do | a_page |
        log_debug "last code=#{a_page.code}"     +
                  " filename=#{a_page.filename}" +
                  " title=#{a_page.title}"       +
                  " refresh=#{a_page.response['refresh']}"
        log_debug "html=#{a_page.html}" if DUMP_HTML_ON_FAIL
      end
    else

      html  = (page.html.empty? ) ? "<empty>"                  :
              (DUMP_HTML_ON_FAIL) ? (dump_html_file page.html) : ''
      title = (page.title.nil?  ) ? 'nil'                      : page.title
      log_debug "last page html:\n#{html}" unless html.empty?
      log_debug "last page path: #{current_path}"
      log_debug "last page title: '#{title}'"
    end

    # always show URL, page title, and error notices upon failure
    html    = flatten_nested_notices page.html
    notices = (Nokogiri::HTML html).css ELEMENTS['notice']
    notices.each { | notice | log_debug "last notice: #{notice.text.strip}" }
  end
end


## Given ##

Given /^a moderator: "([^"]+)" is registered$/ do | login |
  step "a user: \"#{login}\" is registered"
  (expect page).to have_css "img[alt='Member of: Moderators']"
end

Given /^a user: "([^"]+)" is registered$/ do | login |
  visit URLS['profile'] + login

  step "I should be on the profile page for \"#{login}\""
  step "I should see the breadcrumbs: \"Home » meet #{login}\""
  step "I should see the text: \"Public profile of #{login}\""
end

Given /^a user profile is completed for user: "([^"]+)"$/ do | login |
  step "I am logged in as: \"#{login}\""
  step "I visit the control panel page"
  step "I click on \"Edit your profile\""
  step "I should be on the edit profile page"
  step "I fill in the 'real_name' box with: \"Freedo Penguin\""
  step "I fill in the 'website' box with: \"https://www.fsf.org\""
  step "I fill in the 'where_you_are' box with: \"Boston\""
  step "I fill in the 'birth_date' box with: \"September 17, 1991\""
  step "I fill in the 'fav_distro' box with: \"Parabola\""
  step "I fill in the 'projects' box with: \"h-source\""
  step "I select the \"yes\" option for \"publish_mail\""
  step "I select the \"no\" option for \"send_notification\""
  step "I fill in the 'description' box with: \"Ima Penguin\""
  step "I click the \"save\" button"
  step "I should see the text: \"Operation successful\" within: 'POST confirmation'"
end

Given /^an? '([^']+)' item exists for "([^"]+)"$/ do | type , name |
  step "I am logged in as: \"htest-user\""
  step "I visit the add #{type} page"
  if    type == 'issue'
    step "I fill in the 'title' box with: \"#{name}\""
    step "I fill in the 'message' box with: \"this is #{name}\""
    step "I click the \"submit\" button"
    step "I should see the text: \"Operation successful\" within: '#{ELEMENTS['POST confirmation']}'"

    breadcrumbs = "Home » Issues"
    name        = 'Issues'
  elsif type == 'wiki'
    step "I fill in the 'title' box with: \"#{name}\""
    step "I fill in the 'page' box with: \"this is #{name}\""
    step "I click the \"Save\" button"

    breadcrumbs = "Home » Wiki » #{name}"
  elsif type == 'notebook'
    step "I fill in the 'model' box with: \"#{name}\""
    step "I click the \"Save\" button"

    breadcrumbs = "Home » Hardware » #{DISPLAY_NAMES[type]} » #{name}"
  else
    step "I fill in the 'model' box with: \"#{name}\""
    step "I fill in the 'VendorID:ProductID' box with the VidDid for the \"#{name}\""
    step "I click the \"Save\" button"

    breadcrumbs = "Home » Hardware » #{DISPLAY_NAMES[type]} » #{name}"
  end
  step "I should see the title: \"#{name}\""
  step "I should see the breadcrumbs: \"#{breadcrumbs}\""
end

When /^an? '([^']+)' item is then added for "([^"]+)"$/ do | type , name |
  step "a '#{type}' item exists for \"#{name}\""
end

# this is mainly testing the display when tables are empty
# but it also helps the stories to read rigorously/explicitly
Given /^no '([^']+)' testing items exist$/ do | type |
  if IS_REMOTE_HOST
    log_pass "skipping this test because we are testing against a remote host" ; true ;
  elsif TITLES[type] && BREADCRUMBS[type]
    text = (type == 'wiki') ? " the wiki page has not been found" :
                              "No #{DISPLAY_NAMES[type]} found"
    text = "No #{TITLES[type]} found" if type == 'threegcard' # FIXME: see note in BREADCRUMBS

    visit URLS[type]
    step "I should be on the #{type} page"
    step "I should see the title: \"#{TITLES[type]}\""
    step "I should see the breadcrumbs: \"#{BREADCRUMBS[type]}\""
    step "I should see the text: \"#{text}\""
    step "I should not see the issues table" if type == 'issue'
    step "I should not see the text: \"page list:\""
  elsif TITLES[type].nil?
    log_error "TODO: no 'TITLES' defined for type: '#{type}'"      ; fail ;
  elsif BREADCRUMBS[type].nil?
    log_error "TODO: no 'BREADCRUMBS' defined for type: '#{type}'" ; fail ;
  end
end

Given /^no testing items exist$/ do
  DEVICE_TYPES.each { | type | step "no '#{type}' testing items exist" ; }
end

Given /^I am logged in as: "([^"]+)"$/ do | login |
  step "I visit the login page"
  step "I log out" if page.html == "You are already logged-in"
  step "I fill in the 'username' box with: \"#{login}\""
  step "I fill in the 'password' box with: \"#{PASSWORDS[login]}\""
  step "I click the \"login\" button"
  step "I should not see the text: \"Login form:\" within: '#{ELEMENTS['login controls']}'"
  step "I should see the text: \"Hello, #{login}\" within: '#{ELEMENTS['login controls']}'"
  step "I should see the text: \"(logout)\" within: '#{       ELEMENTS['login controls']}'"
  (expect page).to have_css                                   ELEMENTS['logged in']
end

Given /^I am not logged in$/ do
  step "I visit the home page"
  step "I click on \"logout\"" if page.has_link? "logout"
  step "I should see the text: \"Login form:\" within: '#{ ELEMENTS['login controls']}'"
  step "I should not see the text: \"Hello,\" within: '#{  ELEMENTS['login controls']}'"
  step "I should not see the text: \"(logout)\" within: '#{ELEMENTS['login controls']}'"
  (expect page).not_to have_css                            ELEMENTS['logged in']
end


## When ##

When /^I log in as: "([^"]+)"$/ do | login |
  step "I am logged in as: \"#{login}\""
end

When /^I log out$/ do
  step "I am not logged in"
end

When /^I visit the ([^"']+) page$/ do | a_page |
  if URLS[a_page]
    visit URLS[a_page] unless (is_already_on URLS[a_page]) && a_page != 'home'
  else
    log_error "TODO: no 'PATHS' defined for page: '#{a_page}'" ; fail ;
  end
end

# just for scenario outlines where <device_type> is quoted
When /^I visit the ([^"']*"[^"']+)" page$/ do | a_page |
  step "I visit the #{a_page.gsub /"/ , ''} page"
end

When /^I visit the '([^']+)' talk page for "([^"]+)"$/ do | type , name |
  # yep, its kinda goofy (see note in /^I visit the show /)
  step "I visit the show '#{type}' page for \"#{name}\""
  step "I click the \"talk\" button"
end

When /^I visit the show '([^']+)' page for "([^"]+)"$/ do | type , name |
  # currently, this works properly only for the wiki - the others are fudged
  # this would be nice; but fine-grained navigation would need more helper
  # libs/scripts - in principle, we could test the production instance;
  # but the URL schema includes the DB ID, making this more difficult.
  # The only simple way to find by model name is the search feature;
  # but that would be cross-cutting to use as a setup validation
  # ('Before', "Background", 'Given').
  # also: Given /^the "(.+)" "(.+)" item is unknown$/ do | model , type |
  # also: Given /^a "(.+)" item for the "(.+)" does not exist/ do | type , model |
  show_path = PATHS["show #{type}"]

  if    type == 'issue'
    step "I visit the issues page"
    step "I click on \"#{TEST_ISSUE_PREFIX + name}\""
  elsif DEVICE_TYPES.include? type
    name  = (prefix_testdata_names name).gsub ' ' , '-'
    id_rx = /.*#{show_path}[0-9]+\/#{name}\/.*/

    step "I visit the #{type} page"
    click_link "view the other specifications" , :href => id_rx
  else
    log_error "TODO: no 'DEVICE_TYPES' defined for type: '#{type}'" ; fail ;
  end
end

When /^I visit the profile page for "([^"]+)"$/ do | login |
  profile_path = URLS['profile'] + login

  if ! is_already_on profile_path
    visit profile_path
  else
    true
  end
end

When /^I click on "([^"]+)"$/ do | link |
  link = prefix_testdata_names link

  click_link link , match: :first

  handle_header_redirect
end

When /^I click the "([^"]+)" button$/ do | button |
  if    FAKE_BUTTONS[button] ; click_link   FAKE_BUTTONS[button]
  elsif ELEMENTS[button]     ; click_button ELEMENTS[button]
  else                         click_button button
  end

  handle_header_redirect
end

When /^I fill in the '([^']+)' box with: "([^"]*)"$/ do | field , value |
  value = prefix_testdata_names value

  fill_in field , :with => value
end

When /^I clear the '([^']+)' box$/ do | field |
  fill_in field , :with => ''
end

When /^I fill in the 'VendorID:ProductID' box with the VidDid for the "([^"]+)"$/ do | model |
  if VIDDIDS[model]
    step "I fill in the 'pci_id' box with: \"#{VIDDIDS[model][:viddid]}\""
  elsif
    log_error "TODO: no 'VIDDIDS' defined for model_name: '#{model}'" ; fail ;
  end
end

When /^I fill in the 'lspci' box with the `lspci` output for "([^"]+)"$/ do | model |
  fill_in 'lspci' , :with => LSPCI[model]
end

When /^I select the "([^"]+)" radio button for "([^"]+)"$/ do | button , radio_set |
  (find :radio_button , radio_set , with: button).set true
end

When /^I select the "([^"]+)" option for "([^"]+)"$/ do | option , options_set |
  select option , :from => options_set
end

When /^I note the number of '([^']+)'$/ do | type |
  if ELEMENTS.keys.include? "n #{type}"
    n_items = (scrape_element_text ELEMENTS["n #{type}"]).to_i
    instance_variable_set "@n_#{type}" , n_items
  elsif
    log_error "TODO: no 'ELEMENTS' defined for #{stats} type: 'n #{type}'" ; fail ;
  end
end

When /^I note the number of '([^']+)' logged-in$/ do | type |
  step "I note the number of '#{type}'"
end

When /^I note the number of '([^']+)' items in the DB$/ do | type |
  step "I note the number of '#{type}'"
end

When /^I do nothing else$/ do true ; end ;


## Then ##

Then /^I should be on the (.+) page$/ do | a_page |
  if PATHS[a_page]
    (expect current_path).to start_with PATHS[a_page].gsub /\/$/ , ''
  else
    log_error "TODO: no 'PATHS' defined for page: '#{a_page}'" ; fail ;
  end
end

Then /^I should be on the show '([^']+)' page for "([^"]+)"$/ do | type , name |
  # FIXME: can not correlate an 'issue' to its URL
  #        example 'issues' URL: http://localhost/issues/view/en/1/1/6622faafbdff0ea2b3fa426fc2c4c2d5
  prefix  = URL_RXS[type][:prefix]
  id_rx   = URL_RXS[type][:id_rx ]
  name    = prefix + (name.gsub ' ' , '-')
  name    = '' if type == 'issue'
  path_rx = /^#{PATHS["show #{type}"]}#{id_rx}#{name}\/?/

  (expect current_path).to match path_rx
end

Then /^I should be on the profile page for "([^"]+)"$/ do | user |
  (expect current_path).to eq PATHS['profile'] + user
end

Then /^I should be on the '([^']+)' talk page for "([^"]+)"$/ do | type , name |
  talk_path   = PATHS["#{type} talk"]
  item_path   = PATHS["show #{type}"]
  back_btn_id = ELEMENTS['back'].gsub /^[#\.]/ , ''
  item_id     = ((current_path.match /^#{talk_path}([0-9]+)\/.*/) || [])[1]
  item_rx     = /^#{item_path}#{item_id}\//
  item_url    = (find_link back_btn_id , :href => item_rx)[:href]
  item_name   = ((item_url.match /^#{item_path}#{item_id}\/([^\/]+)/) || [])[1]
  item_name   = (item_name.gsub TEST_HARDWARE_PREFIX , '').gsub '-' , ' '

  (expect item_name).to eq name

# prev:
  # initial_path = current_path
  # dest_path    = PATHS["#{type} talk"]
  # id_rx        = /.*#{dest_path}([0-9]+)\/.*/
  #
  # step "I visit the show '#{type}' page for \"#{name}\""
  # click_link FAKE_BUTTONS['talk'] , :href => id_rx
  #
  # (expect current_path).to eq initial_path
end

Then /^I should still be on the (.+) page$/ do | a_page |
  step "I should be on the #{a_page} page"
end

Then /^I should still be on the (.+) page for "([^"]+)"$/ do | a_page , name |
  step "I should be on the #{a_page} page for \"#{name}\""
end

Then /^I should see the text: "([^"]+)"$/ do | text |
  if text.include? "within:"
    log_error "the within: term is ambiguous - text='#{text}'"
    return false
  end

  text , html = normalize_web text , page.html

  if (ANON_LAPTOP_MSG.include? text) || (ANON_DEVICE_MSG.include? text)
    step "I should see the text: \"#{text}\" within: '#{ELEMENTS['login controls']}'"
  else
    (expect html).to have_text text
  end
end

Then /^I should not see the text: "([^"]+)"$/ do | text |
  html = filter_esc_chars page.html

  (expect html).not_to have_text text
end

Then /^I should see the text: "([^"]+)" within: '(#{CSS_RX})'$/ do | text , element |
  text , html = normalize_web text , page.html
  html        = flatten_nested_notices html

  if element == 'notice'
    (expect ((Nokogiri::HTML html).search (ELEMENTS[element] || element))).to have_text text
  else
    within (ELEMENTS[element] || element) do
      (expect html).to have_text text
    end
  end
end

Then /^I should not see the text: "([^"]+)" within: '(#{CSS_RX})'$/ do | text , element |
  text , html = normalize_web text , page.html

  if page.has_css? (ELEMENTS[element] || element)
    within (ELEMENTS[element] || element) do
      (expect html).not_to have_text text
    end
  end
end

Then /^I should see the title: "([^"]+)"$/ do | title |
  (expect page).to have_title title
end

Then /^I should see the breadcrumbs: "([^"]+)"$/ do | breadcrumbs |
  step "I should see the text: \"#{breadcrumbs}\" within: 'breadcrumbs'"
end

Then /^I should not see the breadcrumbs: "([^"]+)"$/ do | breadcrumbs |
  step "I should not see the text: \"#{breadcrumbs}\" within: 'breadcrumbs'"
end

Then /^I should see the notice: "([^"]+)"$/ do | text |
  step "I should see the text: \"#{text}\" within: '#{ELEMENTS['notice']}'"
end

Then /^I should see the link: "([^"]+)"$/ do | text |
  (expect page).to have_link text
end

Then /^I should see the link: "([^"]+)" to the (.+) page$/ do | text , a_page |
  if PATHS[a_page]
    (expect page).to have_link text , :href => PATHS[a_page]
  else
    log_error "TODO: no 'PATHS' defined for page: '#{a_page}'" ; fail ;
  end
end

Then /^I should see the button: "([^"]+)"$/ do | target |
  (expect page).to have_css ELEMENTS[target]
end

Then /^I should( not)? see the issues table$/ do | should_not |
  if should_not
    (expect html).not_to have_css ELEMENTS['issues table']
  else
    (expect html).to     have_css ELEMENTS['issues table']
  end
end

Then /^I should see that the number of '([^']+)' items in the DB is: ([0-9]+)$/ do | type , n_items |
  if ELEMENTS.keys.include? "n #{type}"
      actual_n_items = (scrape_element_text ELEMENTS["n #{type}"]).to_i

      (expect actual_n_items).to eq n_items.to_i
  else
    log_error "TODO: no 'ELEMENTS' defined for hardware type: '#{type}'" ; fail ;
  end
end

Then /^I should see that the number of '([^']+)' has increased by: ([0-9-]+)$/ do | type , n_inc |
  if ELEMENTS.keys.include? "n #{type}"
    expected_n_items = (instance_variable_get "@n_#{type}") + n_inc.to_i
    actual_n_items   = (scrape_element_text ELEMENTS["n #{type}"]).to_i
    instance_variable_set "@n_#{type}" , actual_n_items if actual_n_items == expected_n_items

    (expect actual_n_items).to eq expected_n_items
  else
    log_error "TODO: no 'ELEMENTS' defined for 'n #{type}'" ; fail ;
  end
end

Then /^I should see that the number of '([^']+)' logged-in has increased by: ([0-9-]+)$/ do | type , n_inc |
  # NOTE: /I note the number of '' logged-in/ must be called first
  step "I should see that the number of '#{type}' has increased by: #{n_inc}"
end

Then /^I should see that the number of '([^']+)' items in the DB has increased by: ([0-9]+)$/ do | type , n_inc |
  # NOTE: /I note the number of '' items in the DB/ must be called first
  step "I should see that the number of '#{type}' has increased by: #{n_inc}"
end

Then /^I should see that the number of '([^']+)' logged-in has decreased by: ([0-9]+)$/ do | type , n_inc |
  step "I should see that the number of '#{type}' logged-in has increased by: #{n_inc.to_i * -1}"
end

Then /^I should see that the number of '([^']+)' logged-in has not increased$/ do | type |
  step "I should see that the number of '#{type}' logged-in has increased by: 0"
end

Then /^I should see that the number of '([^']+)' items in the DB has not increased$/ do | type |
  step "I should see that the number of '#{type}' items in the DB has increased by: 0"
end
