<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */



$GLOBALS['LOG_FILE_LOADED'] = false;



M3::reqCore('Time');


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

/*%todo map="/todo/" link=false name=false class=['todo'] title="TODO" title_class=[] render_template=false%*/falta un poco mas de info aca, configs, saraza/*%/todo%*/
?>
