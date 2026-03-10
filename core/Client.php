<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Client application handling related functions and utils.
	/*%todo%*/volver a revisar TODO core/Client porque meti banda de cambios aca/*%/todo%*/
/*%/docs%*/


/*%$function = 'fn_client_load'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Loads the given client app handler and returns the base path to it and an array with all available config files on the cascade of paths./*%br%*//*%br%*/
	
	Paths are taken from the config /*%php%*/'client_path'/*%/php%*/, if that configuration is empty this function will throw a /*%php%*/'fn_client_load - no path'/*%/php%*/ exception./*%br%*//*%br%*/
	
	If there are more than one valid paths to load from, this function will always load the last one found (it performs an /*%php%*/array_reverse/*%/php%*/ on paths array)./*%br%*//*%br%*/
	
	Client paths can be absolute/explicit paths or string templates (run through /*%php%*/fn_string_template/*%/php%*/), when parsing templates the variable /*%php%*/'current_client_name'/*%/php%*/ is passed down as template data, along the full configuration (so you can use just any config variable in your templates)./*%br%*//*%br%*/
	
	Finally, if no valid path to the client loader can be found, this function will throw a /*%php%*/"fn_client_load({$clientName}) - client not found"/*%/php%*/ exception./*%br%*//*%br%*/
	
	This function /*%em%*/does not set, run or execute the client/*%/em%*/, it only phisically loads it and returns the path to it and config files (for further actions), use /*%a map=$rel_pkg|cat:'/fn_client_set'%*/fn_client_set/*%/a%*/ instead.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$clientName' type='string'%*/
			Name of the client to load.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%todo%*/esto carga BOOTS no config files para el client/*%/todo%*/
/*%/docs%*/
function fn_client_load($clientName)
{
	/*%_API_PKG_NAME_%*/::reqCore('String');
	$paths = Config::get('client_path',[]);
	$loaded = false;
	if(empty($paths)) throw new Exception('fn_client_load - no path');
	
	//always load the latest loader on the cascade of paths
	$loaderPaths = array_reverse($paths);
	$clientPath = '';
	$clientLoader = '';
	$clientConfigs = [];
	$clientBoots = [];
	foreach($loaderPaths as $path)
	{
		$tempPath = fn_string_template($path,Array(
			'current_client_name' => $clientName
		),Array('merge_config' => true));
		
		$bootPath = "{$tempPath}boot.php";
		if(is_readable($bootPath))
			$clientBoots[] = $bootPath;
		
		$configPath = "{$tempPath}config.php";
		if(is_readable($configPath))
			$clientConfigs[] = $configPath;
		
		if($loaded === true) continue;
		$clientLoader = "{$tempPath}index.php";
		//__vdump("CLIENT PATH AND LOADER",$path,$tempPath,$clientLoader);
		if(is_readable($clientLoader))
		{
			$loaded = true;
			$clientPath = $tempPath;
			//require_once($clientLoader);
			//return $clientPath;
		}
	}
	
	//if no loader found, throw exception
	if($loaded === false) throw new Exception("fn_client_load({$clientName}) - client not found");
	
	require_once($clientLoader);
	return Array(
		$clientPath,
		//remember we traversed paths in reverse order, so reverse boot arrays again...
		array_reverse($clientBoots),
		//remember we traversed paths in reverse order, so reverse config arrays again...
		array_reverse($clientConfigs)
	);
}


/*%$function = 'fn_client_set'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Loads and sets as current the given client app handler, returns the base client app config/manifest./*%br%*//*%br%*/
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$clientName' type='string'%*/
			Client app name to load and set.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	It first runs /*%php%*/fn_client_load/*%/php%*/ and then sets the following configurations:
	
	/*%docs_params%*/
		/*%docs_param name='current_client_name' type='string'%*/
			Current client name.
		/*%/docs_param%*/
		/*%docs_param name='current_client_shortname' type='string'%*/
			Current client short name, result of:
			/*%php class='solo'%*/str_replace('melon3.','',$clientName)/*%/php%*/
		/*%/docs_param%*/
		/*%docs_param name='current_client_path' type='string'%*/
			Current client path.
		/*%/docs_param%*/
		/*%docs_param name='current_client_url' type='string'%*/
			Current client URL, result of:
			/*%php class='solo'%*/str_replace(
	Config::get('base_path'),
	Config::get('base_url'),
	$clientPath
)/*%/php%*/
		/*%/docs_param%*/
		/*%docs_param name='client_config_paths' type='array'%*/
			Current client app configuration file paths.
		/*%/docs_param%*/
		/*%docs_param name='client_config' type='array'%*/
			Current client app configuration./*%br%*/
			This config is only set at the end of the process, after calling the hook /*%php%*/'client_app:get_client_config'/*%/php%*/, see below for more details.
			/*%todo%*/falta map below/*%/todo%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%todo%*/explicar como levanta las path/config.php y como altera los resultados/*%/todo%*/
	
	Client apps may have configurations of their own, those values are loaded and set by this function, in the following manner:
	
	/*%php class='solo'%*/foreach($_APP_CONFIG['config'] as $key => $val)
	Config::set($key,$val);/*%/php%*/
	
	This config is done only after calling the hook /*%php%*/'client_app:get_client_config'/*%/php%*/ (see below for more details) in which you can further customize the client app and configurations./*%br%*//*%br%*/
	
	/*%todo%*/avisar que mergea con Config::getD(['client_config',$clientName],[])/*%/todo%*/
	
	/*%todo%*/que devuelve aca exactamente? $_APP_CONFIG es el manifest?/*%/todo%*/
	
	/*%docs_hooking
		%*/
		/*%$hookName = 'client_app:get_client_config'%*/
		/*%docs_hook
			name=$hookName
			type='php'
			%*/
			Called right after loading and setting the client app and before any further actions are taken (like setting up client app configs).
			/*%docs_params type='php-hook' class='mb-sm'%*/
				/*%docs_param name='&\$_APP_CONFIG' type='array'%*/
					Current client app manifest.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_hook%*/
	/*%/docs_hooking%*/
/*%/docs%*/
function fn_client_set($clientName)
{
	list($clientPath,$clientBootPaths,$clientConfigPaths) = fn_client_load($clientName);
	
	//__vdump("FN_CLIENT_SET",$clientName);
	
	Config::set('current_client_name',$clientName);
	Config::set('current_client_path',$clientPath);
	Config::set('current_client_url',str_replace(Config::get('base_path'),Config::get('base_url'),$clientPath));
	Config::set('client_config_paths',$clientConfigPaths);
	Config::set('client_boot_paths',$clientBootPaths);
	Config::set('current_client_shortname',str_replace('melon3.','',$clientName));
	
	//todo esto movido a fn_client_load_config
	/*
	$_APP_CONFIG = array_merge(Array(
		//'routes' => Array(),
		//'menu' => Array(),
		//'components' => Array(),
		//'styles' => Array(),
		'config' => Array(),
		'lang' => Array(),
		//'options' => Array(),
	),Config::getD(['client_config',$clientName],[]));*/
	
	$_CLIENT_CONFIG = Array();
	if(!empty($clientConfigPaths))
		foreach($clientConfigPaths as $cfgPath)
			require($cfgPath);
			
	$sysConfigs = __arru('config',$_CLIENT_CONFIG);
	if(is_array($sysConfigs))
		foreach($sysConfigs as $key => $val)
			Config::set($key,$val);
			
	Config::set('current_client_config',$_CLIENT_CONFIG);
		
	$_HOOK_ARGS = Array(
		$clientName,
	);
	fn_hooks_call('client:set',$_HOOK_ARGS);

	$_HOOK_ARGS = Array(
	);
	fn_hooks_call("client:{$clientName}:set",$_HOOK_ARGS);
	
	
	
	
	/*$_HOOK_ARGS = Array(
		'_APP_CONFIG' => &$_APP_CONFIG,
	);
	fn_hooks_call('client_app:get_client_config',$_HOOK_ARGS);
	
	foreach($_APP_CONFIG['config'] as $key => $val)
		Config::set($key,$val);
	
	Config::set('client_config',array_merge(Config::get('client_config',Array()),array_keys($_APP_CONFIG['config'])));
	
	return $_APP_CONFIG;*/
}


/*%$function = 'fn_client_boot_current'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	/*%todo%*/falta doquear fn_client_boot_current y cambiar la documentacion de la carga de cliente (que actualmente dice que carga la config)/*%/todo%*/
/*%/docs%*/
function fn_client_boot_current()
{
	$clientName = Config::get('current_client_name');
	
	$_APP_CONFIG = /*array_merge(*/Array(
		//'routes' => Array(),
		//'menu' => Array(),
		//'components' => Array(),
		//'styles' => Array(),
		'config' => Config::getD('current_client_config.app',[]),
		'lang' => Array(),
		//'options' => Array(),
	)/*,Config::getD(['client_config',$clientName],[]))*/;
	
	$clientBootPaths = Config::get('client_boot_paths',[]);

	if(!empty($clientBootPaths))
	{
		$baseBoot = array_shift($clientBootPaths);
		require_once($baseBoot);
	}
			
	$_HOOK_ARGS = Array(
		$clientName,
		&$_APP_CONFIG,
	);
	fn_hooks_call('client:boot',$_HOOK_ARGS);

	$_HOOK_ARGS = Array(
		&$_APP_CONFIG,
	);
	fn_hooks_call("client:{$clientName}:boot",$_HOOK_ARGS);
	
	//Config::set('client_config',array_merge(Config::get('client_config',Array()),array_keys($_APP_CONFIG['config'])));
	fn_hooks_call("client:boot:post",$_HOOK_ARGS);
	
	return $_APP_CONFIG;
}

?>