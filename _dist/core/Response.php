<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */


$GLOBALS['DEFAULT_RESPONSE'] = Array(

	'status' => false,
	'status_message' => false,
	'status_type' => false,
	'data' => Array(),

	//error
	'error' => false,
	'error_no' => -1,
	'error_msg' => '',
	'error_data' => Array(),
	
	'redirect' => false,
);



$GLOBALS['DEFAULT_ERROR_RESPONSE'] = array_merge($GLOBALS['DEFAULT_RESPONSE'],Array(
	'error' => true,
	'error_no' => 0,
	'error_msg' => 'error.undefined',
));



function default_response($response=Array())
{
	return array_merge($GLOBALS['DEFAULT_RESPONSE'],$response,Array(
		"user_jwt" => Config::get("current_user_jwt"),
		"user_activity_duration" => (float)Config::get("user_activity_duration",-1),
		"user_activity_start" => Config::get("user_activity_start",-1),
	));
}


function default_error_response($response=Array())
{
	return array_merge($GLOBALS['DEFAULT_ERROR_RESPONSE'],$response);
}

function exception_data($exception,$trace=null)
{
	if($trace === null) $trace = !_PRODUCTION_;
	
	$typeof = get_class($exception);
	$previous = $exception->getPrevious();
	
	$data = Array(
		'message' => $exception->getMessage(),
		'code' => $exception->getCode(),
		'typeof' => $typeof,
		'previous' => false,
	);
	
	if($trace === true)
	{
		/*$args = array_merge($args,Array(
				'file' => $e->getFile(),
				'line' => $e->getLine(),
				'trace' => $e->getTrace(),
			));*/
		$data['file'] = $exception->getFile();
		$data['line'] = $exception->getLine();
		$data['trace'] = $exception->getTrace();
	}
	
	if($previous !== null)
		$data['previous'] = exception_data($previous,$trace);
	
	return $data;
}

?>