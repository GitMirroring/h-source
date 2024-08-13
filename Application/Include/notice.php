<?php

// h-source, a web software to build a community of people that want to share their hardware information.
//
// Copyright (C) 2010  Antonio Gallo <tonicucoz@yahoo.com>
// Copyright (C) 2024  bill-auger    <bill-auger@programmer.net>
//
// This file is part of h-source
//
// h-source is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// h-source is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with h-source.  If not, see <http://www.gnu.org/licenses/>.


if (!defined('EG')) die('Direct access not allowed!');


class Notice
{
  # generic notice
  public static function Notice($msgs , $css = 'notice')
  {
    if ($msgs != '')
    {
      # TODO: this implemetation is a kludge to compensate
      #       for notices which are still accumulated as a single $notice string
      // echo "<div class='$css'>" ;
      // echo "* " . preg_replace("/\n/" , "<br/>* " , trim($msgs)) ;
      // echo "</div>" ;


      # TODO: this implemetation is a kludge to compensate
      #       for notices which are still accumulated as a single $notice string
      #       and for many notices which still have emebdded HTML/CSS
      foreach (explode("\n" , $msgs) as $msg)
      {
        $msg = trim($msg) ;

        if (preg_match("/^<div class=['\"]([^'\"]+)['\"]>/" , $msg , $matches))
        {
          $css = $matches[1] ;
          preg_match("/^<div[^>]+>(.+)<\/div>$/" , $msg , $matches) ;
          $msg = $matches[1] ;
        }

        if ($msg != '') echo "<div class='$css'>* $msg<br/></div>" ;
      }
    }
  }

  # static news per Config.xml
  public static function News($msgs)
  {
    // FIXME: these texts are wrapped in an explicit div per ModBase::wrapDiv()
    foreach (explode('\n' , $msgs) as $msg)
      echo preg_replace("/<div class='box_module'>/" , "<div class='notice'>* " , $msg) ;
  }

  // license notice for hardware and wiki pages and the XML dump file
  public static function LicenseNotice($format = 'web')
  {
    $raw_notice = gtext("All hardware information is published under the CC0 license. Anyone is free to copy, modify, publish, use, sell, or distribute the data for any purpose.") ;
    $web_notice = preg_replace('/CC0/' , "<a href='/Public/CC0_1.0_Universal.txt'>CC0 1.0 Universal</a>" , $raw_notice) ;

    if ($format == 'web') echo   $web_notice ;
    else                  return $raw_notice ;
  }

  // license notice for hardware and wiki submission forms and for the h-client
  public static function SubmissionLicenseNotice($format = 'notice')
  {
    $raw_notice    = gtext("Any data submitted by you will be published under the CC0 license, so that is may be freely shared. Do not send any if you can not or will not comply with this requirement.") ;
    $web_notice    = preg_replace('/CC0/' , "<a href='/Public/CC0_1.0_Universal.txt'>CC0 1.0 Universal</a>" , $raw_notice) ;
    $pretty_notice = "<div id='submission_license_notice'>"              .
                     "<b>" . gtext("License information") . "</b>:<br/>" .
                     $web_notice                                         .
                     "</div>"                                            ;

    if     ($format == 'notice') echo   $pretty_notice ;
    elseif ($format == 'web'   ) echo   $web_notice ;
    else                         return $raw_notice ;
  }

  // license notice for hardware and wiki submission forms for anonymous visitors
  public static function SubmissionAnonymousNotice()
  {
    $anonymous_msg = gtext("You are not a registered user or you have not logged in. "                                         .
                           "Your contribution won't be published until an administrator approves it. "                         .
                           "If you want your contributions to be automatically published please log in or create an account.") ;

    echo "<div class='not_logged_license'>$anonymous_msg</div>" ;
  }

  public static function SubmissionNotice($msg)
  {
    echo "<div class='box_module_how_to_compile'>$msg</div>" ;
  }

  public static function SubmissionPendingNotice()
  {
    echo "<div class='revision_alert'>" ;
    echo gtext('Thanks for your contribution!') . "<br />" ;
    echo gtext('The device page has to be approved by an administrator of the website') ;
    echo "</div>" ;
  }

  public static function MandatoryLoginNotice($redirect_path , $msg , $lang = 'en')
  {
    $login_path = "/users/login/$lang?redirect=/$redirect_path" ;

    echo "<div class='talk_login_notice'>"                                 .
         "<a name='form'>"        . gtext("You have to") . " "             .
         "<a href='$login_path'>" . gtext("login"      ) . "</a> $msg</a>" .
         "</div>"                                                          ;
  }

  public static function MandatoryFieldsNotice($should_pad = false)
  {
    $mandatory_msg = gtext("Fields marked with <b>*</b> are mandatory") ;

    echo "<div class='mandatory_fields_notice" . ($should_pad ? '_padded' : '') . "'>" .
         "$mandatory_msg</div>"                                                        ;
  }
}
