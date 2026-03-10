<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Log write/read related functions.
/*%/docs%*/


/*%capture name='global_definition'%*/
$GLOBALS['LOG_FILE_LOADED'] = false;
/*%/capture%*/
/*%$global = 'LOG_FILE_LOADED'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	%*/
	Indicates if the log file has already been opened/created.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%_API_PKG_NAME_%*/::reqCore('Time');


/*%$function = 'fn_log_write'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	Output all given params as entries on the log file./*%br%*/
	If /*%php%*/$GLOBALS['LOG_FILE_LOADED']/*%/php%*/ is /*%php%*/false/*%/php%*/ it will then first run /*%a map=$rel_pkg|cat:'/fn_log_load'%*/fn_log_load/*%/a%*/.
	/*%docs_params%*/
		/*%docs_param name='...' type='mixed'%*/
			Any printable value to output.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_log_write()
{
	$args = func_get_args();
	if($GLOBALS['LOG_FILE_LOADED']) fn_log_load();
	
	$logFile = Config::get('base_path') . 'log.txt';
	$fh = fopen($logFile, 'a') or die('can\'t open log file');
	
	if(!empty($args))
		foreach($args as $arg)
			fwrite($fh,(is_string($arg) ? $arg : print_r($arg,true)) . "\n");
			
	fclose($fh);
}


/*%$function = 'fn_log_load'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	Loads/reload (create blank) the log file.
	/*%docs_params%*/
		/*%docs_param name='\$restart' type='boolean' default=false%*/
			When this param is /*%php%*/true/*%/php%*/ a new blank log file is created, otherwise contents will be appended to the current file.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_log_load($restart = false)
{
	if($GLOBALS['LOG_FILE_LOADED']) return;
	$GLOBALS['LOG_FILE_LOADED'] = true;
	if($restart === null) $restart = (bool)Config::get("log_always_clean",1);
	$logFile = Config::get("base_path") . "log.txt";
	$fh = fopen($logFile, $restart ? 'w' : 'r+') or die("can't open log file");
	fwrite($fh, "\n\n\n--------------------------------------------------------------\n - " . time() . " - " . fn_time_parse_date_template() . "- log start\n--------------------------------------------------------------\n");
	fclose($fh);
}

/*%todo%*/falta un poco mas de info aca, configs, saraza/*%/todo%*/

?>
