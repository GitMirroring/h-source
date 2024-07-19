#! /usr/bin/php
<?php
# SPDX-License-Identifier: CC0-1.0

/*\
|*| This script manages the h-source database with regrards to the test suite.
|*| Its main purpose is to normalize the DB state upon each test run.
|*| It can create the expected testing users, and purge test data.
|*| It can also ensure that the test users are signed-out.
|*| It can also delete all users, and all hardware data.
\*/

/*\
|*| Copyright (C) 2012 Antonio Gallo  <tonicucoz@yahoo.com>
|*| Copyright (C) 2012 P.J. McDermott <patrick.mcdermott@libiquity.com>
|*| Copyright (C) 2016 Ian Gilfillan  <ian@greenman.co.za>
|*| Copyright (C) 2024 bill-auger     <bill-auger@gnu.org>
\*/


/* add constraints to existing DB schema, if necessary
  ALTER TABLE wiki_users DROP FOREIGN KEY wiki_users_ibfk_2 ;
  ALTER TABLE wiki_users ADD CONSTRAINT wiki_users_ibfk_2 FOREIGN KEY (id_user) REFERENCES regusers (id_user) ON DELETE CASCADE ;
*/


## includes ##

include("connect.php"  ) ;
include("functions.php") ;


## constants ##

// logins and contrived devices defined in test/features/support/config.rb
// TEST_VENDOR_ID matches individual hardware components - all vendor: 'FFFF' (Illegal Vendor ID)
// TEST_HARDWARE_PREFIX matches complete machines (eg: laptops have no VID/DID)
// TEST_WIKI_PREFIX matches wiki article titles
define('TEST_LOGIN_PREFIX'    , 'htest-'              ) ;
define('TEST_VENDOR_ID'       , 'ffff'                ) ;
define('TEST_HARDWARE_PREFIX' , 'HsourceTestHardware-') ;
define('TEST_ISSUE_PREFIX'    , 'HsourceTestTicket-'  ) ;
define('TEST_WIKI_PREFIX'     , 'HsourceTestWiki-'    ) ;

define('TEST_MODERATOR_LOGINS' , array( 'moderator' => TEST_LOGIN_PREFIX . 'moderator' ) ) ;
define('TEST_USER_LOGINS'      , array( 'user'      => TEST_LOGIN_PREFIX . 'user'      ) ) ;
define('TEST_LOGINS'           , array_merge( TEST_MODERATOR_LOGINS , TEST_USER_LOGINS ) ) ;

// log messages
define('HARDWARE_LOG_FMT'  , "Deleting 'hardware' id_hard: %d type: %s model: %s\n") ;
define('LOGIN_LOG_FMT'     , "Deleting 'regusers' id_user: %d login: %s\n"         ) ;
define('TESTLOGIN_LOG_FMT' , "Preparing 'regusers' id_user: %d login: %s%s\n"      ) ;
define('SESSION_LOG_FMT'   , "Logging-out id_user: %d login: %s\n"                 ) ;
define('GROUP_LOG_FMT'     , "Escalating privileges id_user: %s group_id: %s%s\n"  ) ;
define('ISSUES_LOG_FMT'    , "Deleting 'issues' id_issue: %d title: %s\n"          ) ;
define('WIKI_LOG_FMT'      , "Deleting 'wiki' id_wiki: %d title: %s\n"             ) ;
define('HARDWARE_ERR_FMT'  , "Deleting 'hardware' (%s)%s\n"                        ) ;
define('LOGIN_ERR_FMT'     , "Deleting 'regusers'%s\n"                             ) ;
define('TESTLOGIN_ERR_FMT' , "Preparing 'regusers' (%s)%s\n"                       ) ;
define('SESSION_ERR_MSG'   , "Deleting 'regsessions'\n"                            ) ;
define('GROUP_ERR_FMT'     , "Preparing 'regusers_groups' (%s<->%s)\n"             ) ;
define('ISSUES_ERR_FMT'    , "Deleting 'issues' (%s)%s\n"                          ) ;
define('WIKI_ERR_FMT'      , "Deleting 'wiki' (%s)%s\n"                            ) ;

// Accepts the following arguments:
// -d - dry-run - report the inserts/updates without actually doing any work
// -q - verbose - do not report the inserts/updates as they are made
// -v - verbose - report when no changes were possible
// -w - wipe    - delete all records in the 'hardware', 'regusers', and 'regsessions' tables - DANGER!
//                the test users will not be re-created -
//                if you want to register them, run the script again without `-w`
define('OPTIONS' , getopt('Adqv')) ;
define('WIPE'    , array_key_exists('A' , OPTIONS) ? 1 : 0) ;
define('DRYRUN'  , array_key_exists('d' , OPTIONS) ? 1 : 0) ;
define('QUIET'   , array_key_exists('q' , OPTIONS) ? 1 : 0) ;
define('VERBOSE' , array_key_exists('v' , OPTIONS) ? 1 : 0) ;


## business ##

function deleteAllUsers()
{
  $query = "SELECT id_user , username FROM regusers " ;

  if ($result = DB::$instance->query($query))
    if ($result->num_rows > 0)
      while ($row = $result->fetch_assoc())
      {
        $query = "DELETE FROM regusers WHERE id_user = '" . $row['id_user'] . "'" ;

        if (! QUIET ) printf(LOGIN_LOG_FMT , $row['id_user'] , $row['username'] , '') ;
        if (! DRYRUN) DB::$instance->query($query) ;
      }
    else { if (VERBOSE) printf(LOGIN_ERR_FMT , " - no records found") ; }
  else printf(LOGIN_ERR_FMT , " - ERROR") ;
}

function logoutTestUsers()
{
  $query  = "SELECT id_user , username FROM regusers " ;
  $query .= "WHERE username LIKE '" . TEST_LOGIN_PREFIX . "%'" ;

  // Check if 'regsessions' record exists, delete if so
  if (($result = DB::$instance->query($query)))
    if ($result->num_rows > 0)
      while ($row = $result->fetch_assoc())
      {
        $query = "DELETE FROM regsessions WHERE id_user = '" . $row['id_user'] . "'" ;

        if (! QUIET ) printf(SESSION_LOG_FMT , $row['id_user'] , $row['username']) ;
        if (! DRYRUN) DB::$instance->query($query) ;
      }
    else { if (VERBOSE) printf(SESSION_ERR_MSG . " - no records found") ; }
  else printf(SESSION_ERR_MSG . " - ERROR") ;
}

function manageTestUsers()
{
  foreach (TEST_LOGINS as $login)
  {
    # create user, if not present
    $query  = "SELECT * FROM regusers " ;
    $query .= "WHERE username = '$login' ;" ;
    if ( ! ($result = DB::$instance->query($query)) || $result->num_rows == 0 )
    {
      $query  = "INSERT INTO regusers (username,password,e_mail,temp_field,confirmation_token,creation_time,last_failure,has_confirmed) " ;
      $query .= "VALUES ('$login' , sha1('changeme') , '$login@nowhere.man' , 'MANUAL' , 'MANUAL' , 0 , 0 , 0) ;" ;

      if (! DRYRUN && DB::$instance->query($query))
      {
        # create basic user profile
        $id_user = DB::$instance->insert_id ;
        $query   = "INSERT INTO profile (created_by) " ;
        $query  .= "VALUES ('$id_user') ;" ;

        if (! DRYRUN && DB::$instance->query($query) && ! QUIET)
          printf(TESTLOGIN_LOG_FMT , $id_user , $login , " - not found - creating - STORED") ;
      }
      elseif (! DRYRUN) printf(TESTLOGIN_ERR_FMT , $login , " - not found - creating - FAILED") ;
    }
    elseif ($result && $result !== true && $result->num_rows > 0)
      { if (VERBOSE) printf(TESTLOGIN_ERR_FMT , $login , " - already exists") ; }
    else printf(TESTLOGIN_ERR_FMT , $login , " - ERROR") ;
  }

  # associate users<>groups
  foreach (TEST_MODERATOR_LOGINS as $login)
  {
    # find the testing moderator login
    $query   = "SELECT id_user FROM regusers " ;
    $query  .= "WHERE username = '$login' ;" ;
    $result  = DB::$instance->query($query) ;
    $row     = $result ? $result->fetch_assoc() : NULL ;
    $id_user = $row    ? $row['id_user']        : NULL ;

    if (! $result || ! $row)
    {
      printf(TESTLOGIN_ERR_FMT ,  $login , " - failed to store login") ;
      continue ;
    }

    foreach (range(1, 3) as $group_id)
    {
      # associate with privilege groups
      $query = "SELECT id_user , id_group FROM regusers_groups " .
                "WHERE id_user = '" . $id_user  . "'"            .
                "AND id_group = '"  . $group_id . "'"            ;

      if ( ! ($result = DB::$instance->query($query)) || $result->num_rows == 0 )
      {
        $query  = "INSERT INTO regusers_groups (id_user , id_group) " ;
        $query .= "VALUES ('" . $id_user . "' , '" . $group_id . "') ;" ;

        if (! DRYRUN && $result = DB::$instance->query($query))
        {
          if (! QUIET)
            printf(GROUP_LOG_FMT , $id_user , $group_id , " - not found - creating - STORED") ;
        }
        elseif (! DRYRUN)
          printf(GROUP_LOG_FMT , $id_user , $group_id , " - not found - creating - FAILED") ;
      }
      elseif ($result && $result->num_rows > 0)
        { if (VERBOSE) printf(GROUP_LOG_FMT , $id_user , $group_id , " - already exists") ; }
      else
        printf(GROUP_LOG_FMT , $id_user , $group_id , " - ERROR") ;
    }
  }
}

function deleteAllHardware() { deleteHardware() ; }

function deleteTestHardware()
{
  $constraints_sql  = "WHERE pci_id LIKE '" . TEST_VENDOR_ID       . ":%'" ;
  $constraints_sql .= "OR    model  LIKE '" . TEST_HARDWARE_PREFIX . "%'"  ;

  deleteHardware($constraints_sql) ;
}

function deleteHardware($constraints_sql = '')
{
  $log_msg = ($constraints_sql == '') ? 'all' : 'test-data' ;
  $query   = "SELECT id_hard , type , model FROM hardware " . $constraints_sql ;

  // Check if 'hardware' record exists, delete if so
  if ($result = DB::$instance->query($query))
    if ($result->num_rows > 0)
      while ($row = $result->fetch_assoc())
      {
        $query = "DELETE FROM hardware WHERE id_hard = '" . $row['id_hard'] . "'" ;

        if (! QUIET ) printf(HARDWARE_LOG_FMT , $row['id_hard'] , $row['type'] , $row['model']) ;
        if (! DRYRUN) DB::$instance->query($query) ;
      }
    else { if (VERBOSE) printf(HARDWARE_ERR_FMT , $log_msg , " - no records found") ; }
  else printf(HARDWARE_ERR_FMT , $log_msg , " - ERROR" ) ;
}

function deleteAllIssues() { deleteIssues() ; }

function deleteTestIssues()
{
  $constraints_sql = "WHERE title LIKE '" . TEST_ISSUE_PREFIX . "%'" ;

  deleteIssues($constraints_sql) ;
}

function deleteIssues($constraints_sql = '')
{
  $log_msg = ($constraints_sql == '') ? 'all' : 'test-data' ;
  $query   = "SELECT id_issue , title FROM issues " . $constraints_sql ;

  // Check if 'issue' record exists, delete if so
  if ($result = DB::$instance->query($query))
    if ($result->num_rows > 0)
      while ($row = $result->fetch_assoc())
      {
        $query = "DELETE FROM issues WHERE id_issue = '" . $row['id_issue'] . "'" ;

        if (! QUIET ) printf(ISSUES_LOG_FMT , $row['id_issue'] , $row['title']) ;
        if (! DRYRUN) DB::$instance->query($query) ;
      }
    else { if (VERBOSE) printf(ISSUES_ERR_FMT , $log_msg , " - no records found") ; }
  else printf(ISSUES_ERR_FMT , $log_msg , " - ERROR" ) ;
}

function deleteAllWiki() { deleteWiki() ; }

function deleteTestWiki()
{
  $constraints_sql = "WHERE title LIKE '" . TEST_WIKI_PREFIX . "%'" ;

  deleteWiki($constraints_sql) ;
}

function deleteWiki($constraints_sql = '')
{
  $log_msg = ($constraints_sql == '') ? 'all' : 'test-data' ;
  $query   = "SELECT id_wiki , title FROM wiki " . $constraints_sql ;

  // Check if 'wiki' record exists, delete if so
  if ($result = DB::$instance->query($query))
    if ($result->num_rows > 0)
      while ($row = $result->fetch_assoc())
      {
        $query = "DELETE FROM wiki WHERE id_wiki = '" . $row['id_wiki'] . "'" ;

        if (! QUIET ) printf(WIKI_LOG_FMT , $row['id_wiki'] , $row['title']) ;
        if (! DRYRUN) DB::$instance->query($query) ;
      }
    else { if (VERBOSE) printf(WIKI_ERR_FMT , $log_msg , " - no records found") ; }
  else printf(WIKI_ERR_FMT , $log_msg , " - ERROR" ) ;
}


## main entry ##

// logout and delete _all_ users - DANGER!
if (WIPE) deleteAllUsers() ;

// logout all known users defined by the test suite
else logoutTestUsers() ;

// ensure that test users exist and have permissions
manageTestUsers() ;

// delete _all_ hardware - DANGER!
if (WIPE) deleteAllHardware() ;

// delete all known contrived devices defined by the test suite
else deleteTestHardware() ;

// delete _all_ tickets - DANGER!
if (WIPE) deleteAllIssues() ;

// delete all known contrived tickets defined by the test suite
else deleteTestIssues() ;

// delete _all_ wiki articles - DANGER!
if (WIPE) deleteAllWiki() ;

// delete all known contrived wiki articles defined by the test suite
else deleteTestWiki() ;
