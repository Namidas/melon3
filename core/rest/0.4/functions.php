<?php

/*%license %*/

/*%$rel_pkg = 'core/Rest'%*/

/*%_API_PKG_NAME_%*/::reqCore('Hooks');

/*%capture name='global_definition'%*/
$GLOBALS['REST_CURRENT_UID'] = null;
/*%/capture%*/
/*%$global = 'REST_CURRENT_UID'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	%*/
	UID of the current rest request./*%br%*/
	This is used to identy the request on the rest history.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%capture name='global_definition'%*/
$GLOBALS['REST_CLIENT_CONFIG'] = Array();
/*%/capture%*/
/*%$global = 'REST_CLIENT_CONFIG'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	%*/
	Current rest request client configuration.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
	
	/*%todo%*/esta esta al pedo y esto no funciona mas asi tampoco, fijarse la logica de carga del cliente en core.Client/*%/todo%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%capture name='global_definition'%*/
$GLOBALS['REST_INIT'] = false;
/*%/capture%*/
/*%$global = 'REST_INIT'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	%*/
	Indicates if the REST config for the current request has been loaded.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%$function = 'fn_rest'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return=['array','null']
	%*/
	Exec a call to a rest API via /*%php%*/curl/*%/php%*/./*%br%*//*%br%*/
	If the provided /*%a map=$currentMap|cat:'\$url'%*/$url/*%/a%*/ is the same as /*%php%*/Config::get('rest_url')/*%/php%*/ (or boolean /*%php%*/false/*%/php%*/) then the environment is configured with the rest of the provided params and /*%a map="$rel_pkg/fn_rest_init_exec"%*/fn_rest_init_exec/*%/a%*/ is called instead (as if it was an incoming REST request) and /*%php%*/null/*%/php%*/ is returned.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$method' type='string'%*/
			Request method (GET, POST, PUT, DELETE, etc).
		/*%/docs_param%*/
		/*%docs_param name='\$controller' type='string'%*/
			Recieving endpoint/controller name.
		/*%/docs_param%*/
		/*%docs_param name='\$action' type='string'%*/
			Endpoint/controller action name.
		/*%/docs_param%*/
		/*%docs_param name='\$data' type='array' default=[]%*/
			Associative array of data to be appended to the request.
		/*%/docs_param%*/
		/*%docs_param name='\$headers' type='array' default=[]%*/
			Extra headers for the request.
		/*%/docs_param%*/
		/*%docs_param name='\$url' type=['boolean','string'] default=false%*/
			URL for the request, when set to /*%php%*/false/*%/php%*/ it will use /*%php%*/Config::get('rest_url')/*%/php%*/ instead.
		/*%/docs_param%*/
		/*%docs_param name='\$auth' type='boolean' default=false%*/
			Whether to append or not current user auth tokens./*%br%*/
			If set to /*%php%*/true/*%/php%*/ but there is no current user data, it will throw an exception /*%em%*/'rest.no_auth_append'/*%/em%*/ with code /*%em%*/123/*%/em%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	This function returns an array with the following members:
	
	/*%docs_params%*/
		/*%docs_param name='0' type='array'%*/
			/*%em%*/Response/*%/em%*/ data (converted from raw response to array through /*%php%*/json_encode/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='1' type='string'%*/
			/*%em%*/Final URL/*%/em%*/ used for the REST request.
		/*%/docs_param%*/
		/*%docs_param name='2' type='string'%*/
			/*%em%*/Raw response data/*%/em%*/ as a string.
		/*%/docs_param%*/
	/*%/docs_params%*/
	The recommended usage is: /*%php%*/list($response,$url,$rawData) = fn_rest(...)/*%/php%*/.
/*%/docs%*/
function fn_rest($method,$controller,$action,$data=Array(),$headers=Array(),$url=false,$auth=false)
{
	$restURL = $url !== false ? $url : Config::get('rest_url');
	if($restURL === Config::get('rest_url'))
	{
		//it's the same base domain
		/*%_API_PKG_NAME_%*/::reqCore('Array');
		$baseSettings = Config::get('rest_settings');
		fn_array_set('baseParams.controller',$controller,$baseSettings);
		fn_array_set('baseParams.action',$action,$baseSettings);
		$baseSettings['controllerName'] = $controller;
		$baseSettings['args'] = $data;
		return fn_rest_init_exec($baseSettings);
	}
	
	if($auth && !$GLOBALS['CURRENT_USER']) throw new Exception('rest.no_auth_append',123);
	$restSettings = Config::getD('rest_settings.baseParams');
	if($auth) $headers[] = 'Authorization: ' . Config::getD('rest_settings.baseParams.authorization');
	$restURL = $url !== false ? $url : Config::get('rest_url');
	$url = $restURL . '?client=' . $restSettings['client'] .'&lang=' . $restSettings['lang'] . "&controller={$controller}&action={$action}";
	//__vdump($url);
	$ch = curl_init($url);
	curl_setopt($ch,CURLOPT_CUSTOMREQUEST,$method);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_BINARYTRANSFER,1);
	
	if(!empty($data))
	{
		$payload = json_encode($data);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload );
		$headers[] = 'Content-Type:application/json';
	}
	
	switch($method)
	{
		case 'POST':
			break;
	}
	
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	
	$rawData=curl_exec($ch);
	curl_close ($ch);
	//__vdump($rawData);
	try {
		$response = json_decode($rawData,true);
	}
	catch(Exception $e)
	{
		//die("---- tuve una excepcion en FileSystem::rest");
	}
	return Array($response,$url,$rawData);
}


/*%$function = 'fn_rest_set_client_config'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Loads and sets (if it is not already loaded) the client config for the provided client name on the global /*%php%*/$GLOBALS['REST_CLIENT_CONFIG'][$client]/*%/php%*/./*%br%*/
	The set client is considered to be the /*%em%*/current client app/*%/em%*/ both specifically for /*%php%*/core/Rest/*%/php%*/ and globally since, internally, /*%a map='core/Client/fn_client_set'%*/fn_client_set/*%/a%*/ is called.
	This function returns the app config returned by /*%a map='core/Client/fn_client_set'%*/fn_client_set/*%/a%*/.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$client' type='string'%*/
			Name of the client app to set./*%br%*/
			Check /*%a map='core/Client/fn_client_set'%*/fn_client_set/*%/a%*/ for details on hooks, configurations being set and potential errors.
		/*%/docs_param%*/
		/*%docs_param name='\$reload' type='boolean' default=false deprecated=true deprecated_v='3.0.8.2.8'%*/
			Force reload the client if it is loaded.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_rest_set_client_config($client,$reload=false)
{
	//__vdump("fn_rest_set_client_config",$client);
	
	if(isset($GLOBALS['REST_CLIENT_CONFIG'][$client]))
		return $GLOBALS['REST_CLIENT_CONFIG'][$client];
	
	//__vdump("continuo");
	/*%_API_PKG_NAME_%*/::reqCore('Client');
	$_APP_CONFIG = fn_client_set($client);
	
	$GLOBALS['REST_CLIENT_CONFIG'][$client] = $_APP_CONFIG;
	
	return $_APP_CONFIG;
}


/*%$function = 'fn_rest_get_settings'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Gets the parsed rest settings./*%br%*/
	/*%docs_params type='function'%*/
		/*%docs_param name='\$_REST_SETTINGS' type='array' default=[]%*/
			Additional settings.
		/*%/docs_param%*/
		/*%docs_param name='\$extract' type='boolean' default=false%*/
			Wether or not to extract params from the current URL.
		/*%/docs_param%*/
		/*%docs_param name='\$merge' type='boolean' default=true%*/
			Wether or not to merge results with config /*%php%*/'rest_settings'/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	Merge order is /*%php%*/extracted/*%/php%*/ >> /*%php%*/Config::get('rest_settings')/*%/php%*/ >> /*%php%*/$_REST_SETTINGS/*%/php%*/, /*%php%*/baseParams/*%/php%*/ and /*%php%*/args/*%/php%*/ are array-merged, while all other values get overriden./*%br%*//*%br%*/
	
	This function returns the array:
	
	/*%docs_params%*/
		/*%docs_param name='baseParams' type='array' default=[]%*/
			Base params (usually fetched with /*%a map=$rel_pkg|cat:'/fn_rest_analize_url'%*//*%php%*/fn_rest_analize_url(false,true)/*%/php%*//*%/a%*/).
		/*%/docs_param%*/
		/*%docs_param name='controllerName' type=['string','boolean'] default=false%*/
			Current controller name to handle the request.
		/*%/docs_param%*/
		/*%docs_param name='protocol' type=['string','boolean'] default=false%*/
			Current request protocol.
		/*%/docs_param%*/
		/*%docs_param name='args' type='array' default=[]%*/
			Additional arguments (if any).
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_rest_get_settings($_REST_SETTINGS=Array(),$extract=false,$merge=true)
{
	$settings = Array(
		'baseParams' => [],
		'controllerName' => false,
		'protocol' => false,
		'args' => [],
	);
	
	if($extract === true)
	{
		list ($settings['baseParams'],$settings['args']) = fn_rest_analize_url(false,true);
		$settings['controllerName'] = __arrg('baseParams.controller',$settings,false);
		$settings['protocol'] = $_SERVER['REQUEST_METHOD'];
	}
	
	$settings = array_merge(
		$settings,
		$merge === true ? Config::get('rest_settings',[]) : [],
		$_REST_SETTINGS,
		Array(
			'baseParams' => array_merge(
					$settings['baseParams'],
					$merge === true ? Config::get('rest_settings.baseParams',[]) : [],
					__arrg('baseParams',$_REST_SETTINGS,[])
				),
			'args' => array_merge(
					$settings['args'],
					$merge === true ? Config::get('rest_settings.args',[]) : [],
					__arrg('args',$_REST_SETTINGS,[])
				)
		)
	);
	
	
	return $settings;
}

/*%$function = 'fn_rest_analize_url'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Analizes the given (or current) URL for REST settings params./*%br%*/
	Also checks authorization headers.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$url' type=['array','boolean'] default=false%*/
			URL to fetch params from (if /*%php%*/false/*%/php%*/ it uses the current URL instead).
			/*%todo%*/falta map al "below"/*%/todo%*/
		/*%/docs_param%*/
		/*%docs_param name='\$auth' type='boolean' default=false%*/
			Wether or not to check request headers for authorization data to override the one fetched from params (if any).
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	This function returns a two member array with base params and additional arguments, use like;
	
	/*%php%*/list($baseParams,$args) = fn_rest_analize_url()/*%/php%*/
	
	This function expects these params (from now on /*%php%*/$baseParams/*%/php%*/) as part of the request URL:
	
	/*%docs_params%*/
		/*%docs_param name='client' type='string' default=false required=true%*/
			Requesting client name./*%br%*/
			Throws a /*%php%*/'rest.no_client'/*%/php%*/ exception, with code /*%php%*/124/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='lang' type='string' default=false%*/
			Current request language code.
		/*%/docs_param%*/
		/*%docs_param name='controller' type='string' default=false%*/
			Current controller to handle the request.
		/*%/docs_param%*/
		/*%docs_param name='action' type='string' default=false%*/
			Current action to execute.
		/*%/docs_param%*/
		
		/*%docs_param name='authorization' type='string' default=false%*/
			Auth credentials./*%br%*/
			This value gets automatically replaced by request authorization headers when /*%php%*/$auth/*%/php%*/ is /*%php%*/true/*%/php%*/ (and is the prefered method).
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_rest_analize_url($url=false,$auth=false)
{
	$baseParamKeys = Array(
		'client',
		'lang',
		'authorization',
		
		'controller',
		'action',
	);
	$baseParams = array_fill_keys($baseParamKeys,false);

	$args = $url !== false ? fn_url_get_params($url) : $_GET;

	foreach($baseParamKeys as $key)
	{
		if(isset($args[$key]))
		{
			$baseParams[$key] = $args[$key];
			unset($args[$key]);
		}
	}
	
	$baseParams['client_shortname'] = str_replace('melon3.','',$baseParams['client']);

	if($auth === true)
	{
		$_REQUEST_HEADERS = apache_request_headers();

		if(isset($_REQUEST_HEADERS['Authorization']))
			$baseParams['authorization'] = $_REQUEST_HEADERS['Authorization'] === 'null' ? null : $_REQUEST_HEADERS['Authorization'];
		else if(isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION']))
			$baseParams['authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
	}
	
	if($baseParams['authorization'] === false)
		$baseParams['authorization'] = null;
	
	return Array(
		$baseParams,
		$args
	);
}



/*%$function = 'fn_rest_init'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Inits the current/provided REST API request./*%br%*/
	Sets /*%php%*/$GLOBALS['REST_INIT']/*%/php%*/ to /*%php%*/true/*%/php%*/ upon initialization, if this value is already /*%php%*/true/*%/php%*/ then this function returns without doing anything./*%br%*//*%br%*/
	
	After initialization it calls /*%a map=$rel_pkg|cat:'/fn_rest_set_client_config'%*//*%php%*/fn_rest_set_client_config($_REST_SETTINGS['baseParams']['client'])/*%/php%*//*%/a%*/./*%br%*//*%br%*/
	
	If /*%php%*/lang/*%/php%*/ is present on the resulting /*%php%*/$_REST_SETTINGS/*%/php%*/ then it sets the config /*%php%*/'lang'/*%/php%*/ accordingly.
	
	If config /*%php%*/'core.Rest.history'/*%/php%*/ is set to /*%php%*/true/*%/php%*/ then it will call /*%a map=$rel_pkg|cat:'/fn_rest_history_entry_current'%*//*%php%*/fn_rest_history_entry_current($_REST_SETTINGS)/*%/php%*//*%/a%*/./*%br%*//*%br%*/
	
	Before returning, this function calls the hook /*%php%*/'rest:init:after'/*%/php%*/./*%br%*//*%br%*/
	
	Returns the final merged /*%php%*/$_REST_SETTINGS/*%/php%*/, also available through the config /*%php%*/'rest_settings'/*%/php%*/.
	
	/*%todo%*/
		Probably gonna rewrite the whole thing using a canned lib./*%br%*/
		For the time being this function always returns an HTTP code 200 with a blank response when the request protocol is OPTIONS.
	/*%/todo%*/
	
	/*%todo%*/
		Chequear las excepciones que puede devolver esta funcion, tiene try/catch anidados.
	/*%/todo%*/
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$_REST_SETTINGS' type='array' default=[]%*/
			Additional REST settings, if /*%a map=$currentMap|cat:'/\$parseSettings'%*/$parseSettings/*%/a%*/ is /*%php%*/true/*%/php%*/ then it gets merged with the ones extracted from the request itself (see below).
			/*%todo%*/falta map al "below"/*%/todo%*/
		/*%/docs_param%*/
		/*%docs_param name='\$parseSettings' type='boolean' default=true%*/
			Wether to parse (or not) rest settings (extract from url, merge, etc)./*%br%*/
			Useful to avoid double parsing for instance when running /*%a map=$rel_pkg|cat:'/fn_rest_exec_current'%*/fn_rest_exec_current/*%/a%*/ right afterwards./*%br%*/
			When this value is /*%php%*/false/*%/php%*/ it uses /*%a map=$currentMap|cat:'/\$_REST_SETTINGS'%*/$_REST_SETTINGS/*%/a%*/ as-is, parses them otherwise.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_section
		name='\request:details'
		title='Request details'
		%*/
		
		This function expects these params as part of the request URL:
	
		/*%docs_params%*/
			/*%docs_param name='client' type='string' default=false required=true%*/
				Requesting client name./*%br%*/
				Throws a /*%php%*/'rest.no_client'/*%/php%*/ exception, with code /*%php%*/124/*%/php%*/.
			/*%/docs_param%*/
			/*%docs_param name='lang' type='string' default=false%*/
				Current request language code.
			/*%/docs_param%*/
			/*%docs_param name='controller' type='string' default=false%*/
				Current controller to handle the request.
			/*%/docs_param%*/
			/*%docs_param name='action' type='string' default=false%*/
				Current action to execute.
			/*%/docs_param%*/
			
			/*%docs_param name='authorization' type='string' default=false%*/
				Auth credentials./*%br%*/
				This value gets automatically replaced by request authorization headers when present (and is the prefered method).
			/*%/docs_param%*/
		/*%/docs_params%*/
		
		These values are extracted and overriden with the /*%a map=$currentMap|cat:'/\$_REST_SETTINGS'%*/$_REST_SETTINGS/*%/a%*/ param values (if any) except for /*%php%*/baseParams/*%/php%*/ and the additional args which get merged (see /*%a map=$currentMap|cat:'/\$_REST_SETTINGS:details'%*/below/*%/a%*/ for details).
	/*%/docs_section%*/
	
	/*%docs_section
		name='\$_REST_SETTINGS:details'
		title='The *\$_REST_SETTINGS* param'
		%*/
		/*%docs_params%*/
			/*%docs_param name='baseParams' type='array'%*/
				Array of base request params (see above).
				/*%todo%*/falta map en este above/*%/todo%*/
			/*%/docs_param%*/
			/*%docs_param name='controllerName' type='string'%*/
				Current controller name.
			/*%/docs_param%*/
			/*%docs_param name='protocol' type='string'%*/
				Request protocol  name (GET,POST,DELETE,OPTIONS,etc).
			/*%/docs_param%*/
			/*%docs_param name='args' type='array'%*/
				Additional URL params (if any).
			/*%/docs_param%*/
		/*%/docs_params%*/
	
		Request-extracted params get overriden by the ones present in /*%a map=$currentMap|cat:'\$_REST_SETTINGS'%*/$_REST_SETTINGS/*%/a%*/ (if any), except for /*%php%*/baseParams/*%/php%*/ and any additional arguments which get merged instead of replaced./*%br%*//*%br%*/
		
		Sets the config /*%php%*/'rest_settings'/*%/php%*/ with the resulting /*%php%*/$_REST_SETTINGS/*%/php%*/ value.
	/*%/docs_section%*/
	
	/*%docs_hooking
		%*/
		/*%$hookName = 'rest:init:after'%*/
		/*%docs_hook
			name=$hookName
			type='php'
			%*/
			Called right after initialization of the REST request, before returning /*%php%*/$_REST_SETTINGS/*%/php%*/.
			/*%docs_params type='php-hook' class='mb-sm'%*/
				/*%docs_param name='\$_REST_SETTINGS' type='array'%*/
					Current final /*%php%*/$_REST_SETTINGS/*%/php%*/.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_hook%*/
	/*%/docs_hooking%*/
/*%/docs%*/
function fn_rest_init($_REST_SETTINGS=Array(),$parseSettings=true)
{
	$_REST_SETTINGS_FINAL = $parseSettings === true ? fn_rest_get_settings($_REST_SETTINGS,true) : $_REST_SETTINGS;
	try
	{
		//DB::addHook('run_failed','fn_rest_response_exception_db_handler');
		$config = fn_rest_get_config();
		
		if($GLOBALS['REST_INIT'] === true) return true;
		
		try {
		
			$method = $_SERVER['REQUEST_METHOD'];
			if ($method == "OPTIONS") {
				//header('Access-Control-Allow-Origin: *');
				//header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method,Access-Control-Request-Headers, Authorization");
				http_response_code(200);
				die();
			}
			
			 // Allow from any origin
			/*if (isset($_SERVER['HTTP_ORIGIN'])) {
				// Decide if the origin in $_SERVER['HTTP_ORIGIN'] is one
				// you want to allow, and if so:
				header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
				header('Access-Control-Allow-Credentials: true');
				//header('Access-Control-Max-Age: 86400');    // cache for 1 day
			}
			
			// Access-Control headers are received during OPTIONS requests
			if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
				
				if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
					// may also be using PUT, PATCH, HEAD etc
					header("Access-Control-Allow-Methods: GET, POST, DELETE, PUT, OPTIONS");
				
				if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
					header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
			
				exit(0);
		}*/

			if($_REST_SETTINGS_FINAL['baseParams']['lang'] !== false) if(trim($_REST_SETTINGS_FINAL['baseParams']['lang']) !== '') Config::set('lang',$_REST_SETTINGS_FINAL['baseParams']['lang']);

			if($_REST_SETTINGS_FINAL['baseParams']['client'] !== false)
			{
			}
			else throw new Exception('rest.no_client',124);

			Config::set('rest_settings',$_REST_SETTINGS_FINAL);

			fn_rest_set_client_config($_REST_SETTINGS_FINAL['baseParams']['client']);
			
			$GLOBALS['REST_INIT'] = true;
			
		} catch (Exception $e) {
			echo 'Exception: ',  $e->getMessage(), "\n";
		}
		
		if($config['history'])
			fn_rest_history_entry_current($_REST_SETTINGS_FINAL);
		
		$_HOOK_ARGS = Array(
			'_REST_SETTINGS' => $_REST_SETTINGS_FINAL
		);
		fn_hooks_call('rest:init:after',$_HOOK_ARGS);
	} catch(Exception $e)
	{
		fn_rest_response_exception($e);
	}
	
	return $_REST_SETTINGS_FINAL;
}


/*%$function = 'fn_rest_exec_current'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='mixed'
	%*/
	Executes the current REST API request with settings.
	
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$_REST_SETTINGS' type='array' default=[]%*/
			Additional REST settings.
		/*%/docs_param%*/
		/*%docs_param name='\$parseSettings' type='boolean' default=true%*/
			Wether to parse (or not) rest settings (extract from url, merge, etc)./*%br%*/
			Useful to avoid double parsing for instance when running after /*%a map=$rel_pkg|cat:'/fn_rest_init'%*/fn_rest_init/*%/a%*/./*%br%*/
			When this value is /*%php%*/false/*%/php%*/ it uses /*%a map=$currentMap|cat:'/\$_REST_SETTINGS'%*/$_REST_SETTINGS/*%/a%*/ as-is, parses them otherwise.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	It will load and execute the module/controller indicated by the /*%php%*/'controllerName'/*%/php%*/ setting./*%br%*/
	
	If it fails to load it will return an HTTP /*%em%*/400/*%/em%*/ response with an error message /*%em%*/'error.005.controller_load_failed'/*%/em%*/ and error code /*%em%*/5/*%/em%*/./*%br%*//*%br%*/
	
	This function /*%em%*/automatically checks access/auth rules/*%/em%*/ and effectively allows or denyes access./*%br%*/
	If the current request path/controller/etc requires an authenticated user (not public) and fails auth (or accessed as-if a public resource), it will return an HTTP /*%em%*/401/*%/em%*/ response with an error message /*%em%*/'error.006.requires_auth'/*%/em%*/ and error code /*%em%*/6/*%/em%*/./*%br%*//*%br%*/
	
	This function will then dynamically call a handler function passing down the protocol and both /*%php%*/'baseParams'/*%/php%*/ and /*%php%*/'args'/*%/php%*/ rest settings as params.
	
	/*%php class='solo'%*/$funcName = "fn_{$modName}_handle_rest";
$res = call_user_func_array($funcName,Array(strtoupper($_SERVER['REQUEST_METHOD']),$baseParams,$args));/*%/php%*/

	Notice that we are using the /*%em%*/mod name/*%/em%*/ instead of the controller name, which could be an alias for a mod (this gets automatically resolved when trying to load the specific mod)./*%br%*//*%br%*/
	
	If the handler function can not be called, it will return an HTTP /*%em%*/400/*%/em%*/ response with an error message /*%em%*/'error.004.unsupported_method'/*%/em%*/ and error code /*%em%*/4/*%/em%*/.
	
	/*%php class='solo'%*/fn_rest_response(400,default_error_response(Array(
'error_no' => 4,
'error_msg' => 'error.004.unsupported_method',
'error_data' => Array(
	'action' => @$baseParams['action'],
	'controller' => $controllerName,
	'orig_action' => @$_GET["action"],
)/*%/php%*/
	
	/*%todo%*/chequear excepciones/*%/todo%*/
	
	/*%docs_section
		name='\handler:details'
		title='Handler function details'
		%*/
		
		This function will handle (and must produce) the controller-specific response to the current REST API request, named using the format /*%php%*/$funcName = "fn_{$modName}_handle_rest"/*%/php%*/./*%br%*//*%br%*/
		Like this:
		
		/*%php class='solo'%*/$funcName = "fn_{$modName}_handle_rest";
$res = call_user_func_array($funcName,Array(strtoupper($_SERVER['REQUEST_METHOD']),$baseParams,$args));/*%/php%*/

		So for instance, for a mod called /*%em%*/users/*%/em%*/, you would need to define a function like this:
		
		/*%php class='solo'%*/fn_users_handle_rest($method,$baseParams,$args)
{
	//do something...
}/*%/php%*/

		Typically, you will want to organize your logic/code by request method, action, ...etc, so a more complete example could be...
		
		/*%php class='solo'%*/function fn_users_handle_rest($method,$config,$args)
{
	$args = func_get_args();
	$method = strtolower(array_shift($args));
	
	$funcName = __FUNCTION__ . "_{$method}";
	//for instance 'fn_users_handle_rest_get'
	
	if(function_exists($funcName))
		return call_user_func_array($funcName,$args);
	else return false;
}

function fn_users_handle_rest_get($config,$args)
{
	if(isset($config['action'])) switch($config['action'])
	{
		case 'some-action':
			fn_rest_response(200,default_response(Array(
				'status' => 1,
				'data' => //some data...
			)));
			break;
			
		//notice that we'll handle the unknown/no-action scenario as well...
		default:
			fn_rest_response(400,default_error_response(Array(
				'error_no' => 2,
				'error_msg' => 'gen.error.unknown_action',
				'error_data' => Array(
					'action' => @$config['action'],
					'orig_action' => @$_POST["action"],
				)
			)));
			break;
	}
	else
	{
		//finally handle the 'no action at all' scenario...
		fn_rest_response(400,default_error_response(Array(
			'error_no' => 1,
			'error_msg' => 'error.no_action',
		)));
	}
}/*%/php%*/

	/*%/docs_section%*/
/*%/docs%*/
function fn_rest_exec_current($_REST_SETTINGS=Array(),$parseSettings=true)
{
	$config = fn_rest_get_config();
	try
	{
		$rest = $parseSettings === true ? fn_rest_get_settings($_REST_SETTINGS,true) : $_REST_SETTINGS;
		
		$controllerName = $rest['controllerName'];

		if($controllerName === false) fn_rest_response(400,default_error_response(Array(
					'error_no' => 5,
					'error_msg' => 'error.005.controller_load_failed',
					'error_data' => Array(
						'controller' => $controllerName,
					)
				)));
		
		$modManifest = Mods::get($controllerName);

		if(!$modManifest) fn_rest_response(400,default_error_response(Array(
					'error_no' => 5,
					'error_msg' => 'error.005.controller_load_failed',
					'error_data' => Array(
						'controller' => $controllerName,
					)
				)));

		$controllers = [$controllerName];
		$args = $rest['args'];
		$baseParams = $rest['baseParams'];
		
		$checks = Array();	
		$callArgs = Array(
			$controllers,
			'/',
			$baseParams['action'],
			'/'
		);
		if(count($args)) $callArgs[] = '&' . http_build_query($args);
		$checks = call_user_func_array('fn_rules_construct_subjects',$callArgs);
		$authConfig = fn_auth_get_config();
		$updateUserActivity_rules = $authConfig['no_user_activity'];
		list($updateUserActivity) = fn_rules_check($checks,$updateUserActivity_rules,__arrg('user_activity.rule_check_options',$config,[]));

		$authRes = fn_auth_check($baseParams['authorization'],$updateUserActivity);
		$requiresAuth = fn_auth_check_if_is_required($controllerName,(string)$baseParams['action'],Config::getD('rest_settings.args',Array()));
		if($requiresAuth)
		{
			if(!$authRes) fn_rest_response(401,default_error_response(Array(
				'error_no' => 6,
				'error_msg' => 'error.006.requires_auth',
			)));
		}

		switch($_SERVER['REQUEST_METHOD'])
		{
			case 'POST':
				$_POST = (array)json_decode(file_get_contents('php://input'),true);
				break;
		}

		//if($baseParams["action"] == 'fetch_base') __vdump('rest_' . strtoupper($_SERVER['REQUEST_METHOD']),$controllerName,Array($baseParams,$args));
		$funcName = "fn_{$modManifest['name']}_handle_rest";
		$res = false;
		if(function_exists($funcName))
			$res = call_user_func_array($funcName,Array(strtoupper($_SERVER['REQUEST_METHOD']),$baseParams,$args));

		if(!$res)	fn_rest_response(400,default_error_response(Array(
			'error_no' => 4,
			'error_msg' => 'error.004.unsupported_method',
			'error_data' => Array(
				'action' => @$baseParams['action'],
				'controller' => $controllerName,
				'orig_action' => @$_GET["action"],
			)
		)));
	} catch(Exception $e)
	{
		fn_rest_response_exception($e);
	}
}


/*%$function = 'fn_rest_init_exec'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='mixed'
	%*/
	Inits and executes the current REST API request with settings.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$_REST_SETTINGS' type='array' default=[]%*/
			Additional REST settings.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	It will first call /*%a map=$rel_pkg|cat:'/fn_rest_init'%*/fn_rest_init/*%/a%*/ and then /*%a map=$rel_pkg|cat:'/fn_rest_exec_current'%*/fn_rest_exec_current/*%/a%*/, like this:
	
	/*%php class='solo'%*///parse settings
$_REST_SETTINGS = fn_rest_get_settings($_REST_SETTINGS,true);

//use false on both functions to avoid re-parsing the settings
fn_rest_init($_REST_SETTINGS,false);
fn_rest_exec_current($_REST_SETTINGS,false);/*%/php%*/
/*%/docs%*/
function fn_rest_init_exec($_REST_SETTINGS=Array())
{
	//parse settings
	$_REST_SETTINGS = fn_rest_get_settings($_REST_SETTINGS,true);
	
	//use false on both functions to avoid re-parsing the settings
	fn_rest_init($_REST_SETTINGS,false);
	fn_rest_exec_current($_REST_SETTINGS,false);
}


/*%$function = 'fn_rest_response'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	Outputs the HTTP response for the given params.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$code'%*/
			Response code.
		/*%/docs_param%*/
		/*%docs_param name='\$response'%*/
			Response data/details.
			/*%todo%*/esto tiene una estructura, detallarla/*%/todo%*/
		/*%/docs_param%*/
		/*%docs_param name='\$headers' type='array' default=[]%*/
			Additional response headers.
		/*%/docs_param%*/
		/*%docs_param name='\$options' type='array' default=[]%*/
			Function configuration options, see below.
			/*%todo%*/falta el map below/*%/todo%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	If config /*%php%*/'core.Rest.history'/*%/php%*/ is set to /*%php%*/true/*%/php%*/ then it will update the proper history entry, like...

	/*%php class='solo'%*/$update = Array(
	'rest_response_text' => $encodedResponse,
	'rest_response_code' => $code,			
	'rest_response_encoded' => (string)(int)$options['encode'],
	'rest_user_id' => $_CURRENT_USER ? $_CURRENT_USER['id'] : 0,
	'rest_user_name' => $_CURRENT_USER ? $_CURRENT_USER['name'] : '',
	'rest_user_type' => $_CURRENT_USER ? $_CURRENT_USER['table'] : '',
);/*%/php%*/
	
	It will then encode the response (if /*%php%*/$options['encode']/*%/php%*/ is /*%php%*/true/*%/php%*/), call the hook /*%php%*/'rest:response'/*%/php%*/ and finally output headers and response itself.
	
	/*%docs_section
		name='\$options:details'
		title='The *$options* param'
		%*/
		
		Associative array with configuration options for the function:
	
		/*%docs_params%*/
			/*%docs_param name='encode' type='boolean' default=false%*/
				Wether to /*%php%*/json_encode/*%/php%*/ the response or not.
			/*%/docs_param%*/
		/*%/docs_params%*/
	/*%/docs_section%*/
	
	/*%docs_hooking
		%*/
		/*%$hookName = 'rest:response'%*/
		/*%docs_hook
			name=$hookName
			type='php'
			%*/
			Called right before outputing headers and response data.
			/*%docs_params type='php-hook' class='mb-sm'%*/
				/*%docs_param name='&\$code'%*/
					Response code.
				/*%/docs_param%*/
				/*%docs_param name='&\$response'%*/
					Raw response data (typically an associative array).
				/*%/docs_param%*/
				/*%docs_param name='&\$encodedResponse'%*/
					JSON encoded response data (if /*%php%*/$options['encode']/*%/php%*/ is /*%php%*/false/*%/php%*/ then it will hold the same value as /*%php%*/$response/*%/php%*/).
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_hook%*/
	/*%/docs_hooking%*/
/*%/docs%*/
function fn_rest_response($code,$response,$headers=Array(),$options=Array())
{
	$options = array_merge(Array(
		'encode' => true,
	),$options);
	
	$_CURRENT_USER = fn_auth_get_current_user();
	$config = fn_rest_get_config();
	
	if(is_array($response)) $response['rest_uid'] = $GLOBALS['REST_CURRENT_UID'];
	$encodedResponse = $options['encode'] ? json_encode($response) : $response;
	if($config['history'])
	{
		$update = Array(
			'rest_response_text' => $encodedResponse,
			'rest_response_code' => $code,			
			'rest_response_encoded' => (string)(int)$options['encode'],
			'rest_user_id' => $_CURRENT_USER ? $_CURRENT_USER['id'] : 0,
			'rest_user_name' => $_CURRENT_USER ? $_CURRENT_USER['name'] : '',
			'rest_user_type' => $_CURRENT_USER ? $_CURRENT_USER['table'] : '',
		);
		
		$result = DB::update(SQL::tableName('rest_history'),$update,'rest_uid = %i',$GLOBALS['REST_CURRENT_UID']);
		
		
		/*$table = SQL::tableName('rest_history');
		$args = array_merge(
			Array("UPDATE {$table} SET {$table}.rest_response_text = %s, {$table}.rest_response_code = %i, {$table}.rest_user_id = %i, {$table}.rest_user_name = %s, {$table}.rest_user_type = %s WHERE {$table}.rest_uid = %i"),
			array_values($update),
			Array($GLOBALS['REST_CURRENT_UID'])
		);
		call_user_func_array("DB::query",$args);
		fn_log_write("- actualizo al terminar el request",$args,$GLOBALS['REST_CURRENT_UID']);*/
		//sleep(2);
		//__vdump("SAVE REST RESPONSE",$update);
		//__vdump($result);
	}
	
	$_HOOK_ARGS = Array(
		&$code,
		&$response,
		&$encodedResponse
	);
	fn_hooks_call('rest:response',$_HOOK_ARGS);
	
	if(!empty($headers))
		foreach($headers as $header)
			header($header);
	http_response_code($code);
	die($encodedResponse);
}


/*%$function = 'fn_rest_check_history_table'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	If config /*%php%*/'core.Rest.history'/*%/php%*/ is set to /*%php%*/true/*%/php%*/ then it will check if the rest history DB table /*%em%*/rest_history/*%/em%*/ exists, automaticallly creates it otherwise.
/*%/docs%*/
function fn_rest_check_history_table()
{
	$config = fn_rest_get_config();
	if($config['history'])
	{
		$tables = DB::tableList();
		if(!in_array('rest_history',$tables))
			fn_sql_run_file_once(dirname(__FILE__) . '/assets/sql/table.rest_history.sql');
	}
}


/*%$function = 'fn_rest_history_entry_current'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	Inserts the current REST API request (extracted from config /*%php%*/'rest_settings'/*%/php%*/) into the rest history./*%br%*/
	Also sets the global value /*%php%*/'REST_CURRENT_UID'/*%/php%*/ to the entry insert ID.
/*%/docs%*/
function fn_rest_history_entry_current()
{
	$restSettings = Config::get('rest_settings');

	/*%_API_PKG_NAME_%*/::reqCore('URL');

	$table = SQL::tableName('rest_history');
	$row = Array(
		'protocol' => $restSettings['protocol'],
		'url' => fn_url_get_current(),
		'controller' => $restSettings['controllerName'],
		'action' => $restSettings['baseParams']['action'],
		'client' => $restSettings['baseParams']['client'],
		'lang' => $restSettings['baseParams']['lang'],
		'app_route' => __arrg('args.app_route',$restSettings,''),
		'args' => json_encode($restSettings['args']),
		'response_code' => 400,
		//'response_text' => json_encode(Array()),
	);
	
	//API::reqCore('Log');
	//fn_log_write("- creo entrada history log",$row);
	
	fn_array_append_key_prefix($row,'rest_');
	DB::insert($table,$row);
	$GLOBALS['REST_CURRENT_UID'] = DB::insertId();
}


/*%$function = 'fn_rest_get_config'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Returns the default config merged with the one defined on main configuration (/*%php%*/'core.Rest'/*%/php%*/)./*%br%*/
	Default values:
	
	/*%docs_params%*/
		/*%docs_param name='history' type='boolean' default=false%*/
			Write rest history into DB.
		/*%/docs_param%*/
		/*%docs_param name='user_activity' type='array' default=[]%*/
			User activity related configurations.
			/*%docs_params%*/
				/*%docs_param name='rule_check_options' type='array' default=[]%*/
					List of access rules, when succesful user activity will be recorded into DB.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_rest_get_config()
{
	return array_merge(Array(
		'history' => false,
		
		'user_activity' => Array(
			'rule_check_options' => Array(
			)
		),
	),Config::getD('core.Rest',[]));
}


/*%$function = 'fn_rest_response_exception'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='boolean'
	%*/
	/*%todo%*/queda sin doquear fn_rest_response_exception y fn_rest_response_exception_db_handler/*%/todo%*/
/*%/docs%*/
function fn_rest_response_exception($e)
{
	/*%_API_PKG_NAME_%*/::reqCore('Response');
	
	$error_no = 0;
	$error_msg = 'error.000.rest_exception_catch';
	$typeof = get_class($e);
	
	$args = exception_data($e);
			
	switch($typeof)
	{
		case 'mysqli_sql_exception':
			$error_no = 3;
			$error_msg = 'error.003.mysql_exception_catch';
			break;
	}
	
	$error = Array(
		'error_no' => $error_no,
		'data' => $args,
		'error_msg' => $error_msg,
	);
	
	fn_rest_response(400,default_error_response($error));
}


function fn_rest_response_exception_db_handler($hash)
{
    $query = $hash['query'];
    $runtime = $hash['runtime']; // runtime in ms
    $error = $hash['error']; // error message
    $Exception = $hash['exception']; // this exception will be thrown after hooks run

    echo "QUERY: $query ($runtime ms)\n";
    echo "ERROR: $error\n";
}


?>