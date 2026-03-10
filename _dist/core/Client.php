<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */



function fn_client_load($clientName)
{
	M3::reqCore('String');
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