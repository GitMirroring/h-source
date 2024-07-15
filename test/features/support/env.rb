require 'capybara'
require 'capybara/cucumber'
require 'capybara/dsl'
require 'capybara/mechanize'
require 'cucumber'


Capybara.register_driver :mechanize do | unused |
  driver = Capybara::Mechanize::Driver.new(proc {})
  driver.configure do | agent |
    agent.log = Logger.new 'mechanize.log'
  end
  driver
end

Capybara.configure do | config |
  config.default_max_wait_time  = 20
  config.exact                  = true
  config.match                  = :smart
  config.ignore_hidden_elements = true
  config.default_driver         = :mechanize
  config.javascript_driver      = :mechanize
end

World(Capybara::DSL)
