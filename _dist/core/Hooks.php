<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */



$GLOBALS['_HOOKS'] = [];



function fn_hooks_set($hookName,$handler)
{
	if(!isset($GLOBALS['_HOOKS'][$hookName])) $GLOBALS['_HOOKS'][$hookName] = Array();
	if(!in_array($handler,$GLOBALS['_HOOKS'][$hookName]))
		$GLOBALS['_HOOKS'][$hookName][] = $handler;
	else
	{
		__vdump("--- intentando setear un mismo hook más de una vez",$hookName,$handler);
		die();
	}
}


function fn_hooks_get($hookName)
{
	if(!isset($GLOBALS['_HOOKS'][$hookName])) return false;
	$handlers = &$GLOBALS['_HOOKS'][$hookName];
	return $handlers;
}


function fn_hooks_call($hookName,&$args=Array())
{
	$handlers = fn_hooks_get($hookName);
	if(empty($handlers)) return false;
	
	$returns = Array();
	if(!empty($handlers)) foreach($handlers as $handler)
		$returns[] = call_user_func_array($handler,$args);

	$autoClient = Config::getD('core.Hooks.client_hooks',false);
	$client = Config::get('current_client_name',false);
	$autoClientFormat = Config::getD('core.Hooks.client_hooks_format','#{hook}@#{current_client_name}');
	if($autoClient === true && $client !== false)
	{
		$clientHookName = fn_string_template($autoClientFormat,Array(
			'hook' => $hookName
		),Array(
			'merge_config' => true
		));
		fn_hooks_call($clientHookName,$args);
	}

	return $returns;
}
?>