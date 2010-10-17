<?php

//function to set the error reporting parameters

function ErrorReporting() {
	if (RUNTIME_CONFIGURATION === true)
	{
		error_reporting(ERROR_REPORTING_DIRECTIVE);
		if (DISPLAY_ERRORS === 'On') {
			ini_set('display_errors','On');
		} else {
			ini_set('display_errors','Off');
		}

		if (ERROR_REPORTING_FILE === true)
		{
			if (LOG_ERROR_FILE === 'default')
			{
				ini_set('error_log',ROOT.DS.'Logs/Errors.log');
			} else {
				ini_set('error_log',LOG_ERROR_FILE);
			}
		}
	}
}
