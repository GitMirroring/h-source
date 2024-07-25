#! /usr/bin/php
<?php

// created by Antonio Gallo and P. J. McDermott
// this script is in the Public Domain
// Copyright (C) 2012 Antonio Gallo  <tonicucoz@yahoo.com>
// Copyright (C) 2012 P.J. McDermott <patrick.mcdermott@libiquity.com>
// Copyright (C) 2016 Ian Gilfillan  <ian@greenman.co.za>
// Copyright (C) 2024 bill-auger     <bill-auger@gnu.org>


include("connect.php"  ) ;
include("functions.php") ;


// Accepts the following arguments:
// -s - safe    - show the inserts/updates without actually making them
// -u - update  - update the vendors from the 'pciids' and 'linux-usb' projects
// -v - verbose - show the inserts/updates as they are made
define('OPTIONS' , getopt('suv')) ;
define('CHANGE'  , array_key_exists('s' , OPTIONS) ? 0 : 1) ;
define('UPDATE'  , array_key_exists('u' , OPTIONS) ? 1 : 0) ;
define('VERBOSE' , array_key_exists('v' , OPTIONS) ? 1 : 0) ;


function updateIds()
{
  exec("wget pciids.sourceforge.net/v2.2/pci.ids -O pci.ids") ;
  exec("wget http://www.linux-usb.org/usb.ids -O usb.ids") ;
}

function syncData($ids_file , $bus)
{
  $ids_fp = fopen(dirname(__FILE__) . '/' . $ids_file , 'r') ;

  # usb.ids does not have 'ffff  Illegal Vendor ID';
  # but the test suite expects it, and uses it for test data
  while (($line = fgets($ids_fp)) !== false ||
         ($line = 'ffff  Illegal Vendor ID') )
  {
    if (preg_match('/^([0-9a-f]{4})\s+(.*)\s*$/' , $line , $matches) == 1)
    {
      $vendor_id  =                        $matches[1]   ;
      $full_name  = sanitizeDb(decode_soft($matches[2])) ;
      $clean_name = sanitizeDb(decode(     $matches[2])) ;

      // Check if record exists, insert if not
      $query  = "SELECT vendorid FROM vendors " ;
      $query .= "WHERE vendorid = '$vendor_id' AND bus = '$bus'" ;
      if (($result = DB::$instance->query($query)) && $result->num_rows == 0)
      {
        // insert
        $query  = "INSERT INTO vendors (bus , vendorid , clean_name , full_name) " ;
        $query .= "VALUES ( '$bus' , '$vendor_id' , '$clean_name' , '$full_name' ) ;" ;
        if (VERBOSE) echo "\n Adding record: $bus $vendor_id $clean_name $full_name" ;
        if (CHANGE ) DB::$instance->query($query) ;
      }

      // Check if record has changed, update if so
      $query  = "SELECT vendorid , clean_name , full_name FROM vendors " ;
      $query .= "WHERE vendorid = '$vendor_id' AND bus = '$bus' AND " ;
      $query .= "(BINARY clean_name != '$clean_name' OR BINARY full_name != '$full_name')" ;
      if (($result = DB::$instance->query($query)) && $result->num_rows == 1)
      {
        // update
        $row    = $result->fetch_assoc() ;
        $query  = "UPDATE vendors SET clean_name = '$clean_name' , full_name = '$full_name' " ;
        $query .= "WHERE vendorid = '$vendor_id' AND bus = '$bus' ;" ;
        if (VERBOSE)
        {
          echo "\n Updating record - old value: $bus " . $row['clean_name'] . " " . $row['full_name'] ;
          echo "\n Updating record - new value: $bus $clean_name $full_name" ;
        }
        if (CHANGE) DB::$instance->query($query) ;
      }
    }
  }

  fclose($ids_fp) ;
}


if (UPDATE) updateIds() ;

//insert the PCI vendors
syncData('pci.ids' , 'PCI') ;

//insert the USB vendors
syncData('usb.ids' , 'USB') ;
