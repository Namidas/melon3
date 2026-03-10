<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Request response helper functions and globals.
/*%/docs%*/

/*%capture name='global_definition'%*/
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
/*%/capture%*/
/*%$global = 'DEFAULT_RESPONSE'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	%*/
	Global values for a successful request response.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%capture name='global_definition'%*/
$GLOBALS['DEFAULT_ERROR_RESPONSE'] = array_merge($GLOBALS['DEFAULT_RESPONSE'],Array(
	'error' => true,
	'error_no' => 0,
	'error_msg' => 'error.undefined',
));
/*%/capture%*/
/*%$global = 'DEFAULT_ERROR_RESPONSE'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	%*/
	Global values for an error request response.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%$function = 'default_response'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Returns the default successful response array merged with any given data provided.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$response' type='array'%*/
			Array of custom response data.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function default_response($response=Array())
{
	return array_merge($GLOBALS['DEFAULT_RESPONSE'],$response,Array(
		"user_jwt" => Config::get("current_user_jwt"),
		"user_activity_duration" => (float)Config::get("user_activity_duration",-1),
		"user_activity_start" => Config::get("user_activity_start",-1),
	));
}


/*%$function = 'default_error_response'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Returns the default error response array merged with any given data provided.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$response' type='array'%*/
			Array of custom response data.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function default_error_response($response=Array())
{
	return array_merge($GLOBALS['DEFAULT_ERROR_RESPONSE'],$response);
}

/*%$function = 'exception_data'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns an array with exception data, including the source exception previous throwable (if any).
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$exception' type='Exception'%*/
			Exception to extract data from.
		/*%/docs_param%*/
		/*%docs_param name='\$trace' type=['boolean','null'] default=null%*/
			Wether to include or not exception trace information (file, line, trace)./*%br%*//*%br%*/
			When this value is /*%php%*/null/*%/php%*/ (by default) then it is automatically set to /*%php%*/!_PRODUCTION_/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	This function returns the following associative array:
	
	/*%docs_params%*/
		/*%docs_param name='message' type='string'%*/
			Exception message.
		/*%/docs_param%*/
		/*%docs_param name='code' type='integer'%*/
			Exception code.
		/*%/docs_param%*/
		/*%docs_param name='typeof' type='string'%*/
			Type of exception (/*%php%*/get_class($exception)/*%/php%*/).
		/*%/docs_param%*/
		/*%docs_param name='previous' type=['boolean','array']%*/
			If no previous throwable data can be found this member is /*%php%*/false/*%/php%*/, an array of information otherwise.
		/*%/docs_param%*/
		/*%docs_param name='file' type='string'%*/
			When /*%php%*/$trace === true/*%/php%*/ it contains the file path where the exception was thrown, otherwise this member is not included.
		/*%/docs_param%*/
		/*%docs_param name='line' type='integer'%*/
			When /*%php%*/$trace === true/*%/php%*/ it contains the line number where the exception was thrown, otherwise this member is not included.
		/*%/docs_param%*/
		/*%docs_param name='trace' type='array'%*/
			When /*%php%*/$trace === true/*%/php%*/ it contains array with the backtrace when the exception was thrown, otherwise this member is not included.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%info%*/This function recursivelly checks for previous throwable information./*%/info%*/
/*%/docs%*/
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