<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Hooks are code-level injection entry points, they essentially work as OOP events./*%br%*/
	You can set up hooks (or /*%i%*/'attach a listener to an event'/*%/i%*/) which gets called when the hook is executed (like /*%i%*/'an event being triggered'/*%/i%*/).
/*%/docs%*/

/*%docs
	map="$rel_pkg/configs"
	title='Configuration options'
	%*/
	/*%configs base='core.Hooks'%*/
		/*%config name='client_hooks' type='boolean' default=false%*/
			Wether to automatically call a client-specific hook for any hook called./*%br%*/
			This is quite useful when working with multiple client apps and needing to do general and client-specific processes./*%br%*//*%br%*/
			If this value is /*%php%*/false/*%/php%*/, in your hook handler function you would need to something like...
			/*%php class='solo'%*/fn_hooks_set('some:hook',function($someData) {
	//...do something general/global
	switch(Config::get('current_client_name'))
	{
		case 'some-client':
			//...do something specific to the 'some-client' client app
			break;
	}
});/*%/php%*/
			But when using client-specific automatic hooks, you could do...
			/*%php class='solo'%*/fn_hooks_set('some:hook',function($someData) {
	//...do something general/global
});

fn_hooks_set('some:hook@some-client',function($someData) {
	//...do something specific to the 'some-client' client app
});/*%/php%*/
		Of course, you could ignore and not use either hook (general and/or client-specific).
		/*%/config%*/
		/*%config name='client_hooks_format' type='string' default='#{hook}@#{current_client_name}'%*/
			String template format to use for the client-specific hook name./*%br%*/
			Templates are processed with /*%a map='core/String/fn_string_template'%*/fn_string_template/*%/a%*/ in the following manner:
			/*%php class='solo'%*/$clientHookName = fn_string_template(Config::getD('core.Hooks.client_hooks_format'),Array(
	'hook' => $origHookName
),Array(
	'merge_config' => true
));/*%/php%*/
		/*%/config%*/
	/*%/configs%*/
/*%/docs%*/

/*%capture name='global_definition'%*/
$GLOBALS['_HOOKS'] = [];
/*%/capture%*/
/*%$global = '_HOOKS'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	%*/
	List of registered hook handlers, indexed by hook name.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%$function = 'fn_hooks_set'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	Appends a new handler to the given hook./*%br%*/
	In OOP, this action would be like /*%i%*/'attaching an event listener'/*%/i%*/.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$hookName' type='string'%*/
			Name of the hook to append the handler to.
		/*%/docs_param%*/
		/*%docs_param name='\$handler' type='callable'%*/
			Any callable to be executed when the hook is triggered./*%br%*/
			Can be a string with a function name, an abstract function, etc.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_examples%*/
		/*%docs_example title='Hooking to styles environment'%*/
			For instance, /*%a map='core/Styles/fn_styles_get_env'%*/fn_styles_get_env/*%/a%*/ calls the hook /*%php%*/'styles:get_env.pre'/*%/php%*/ right before parsing the enviroment values, so you can hook to it to append custom values:
			/*%docs_example_src%*/fn_hooks_set('styles:get_env.pre',function(&$env,$options) {
	$env['custom_value'] => 'some-custom-value';
})/*%/docs_example_src%*/
		/*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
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


/*%$function = 'fn_hooks_get'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return=['array','boolean']
	%*/
	Gets the list of handlers attached to the given hook name or false if none has been registered yet.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$hookName' type='string'%*/
			Name of the hook to fetch the list of handlers from.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_hooks_get($hookName)
{
	if(!isset($GLOBALS['_HOOKS'][$hookName])) return false;
	$handlers = &$GLOBALS['_HOOKS'][$hookName];
	return $handlers;
}


/*%$function = 'fn_hooks_call'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Calls/executes all handlers attached to the given hook name./*%br%*/
	In OOP, this action would be like /*%i%*/'trigger an event listeners'/*%/i%*/.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$hookName' type='string'%*/
			Name of the hook to execute handlers.
		/*%/docs_param%*/
		/*%docs_param name='&\$args' type='array' default=[]%*/
			Array of arguments to pass down as parameters to the handler function.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_examples%*/
		/*%docs_example title='Hooking to styles environment'%*/
			For instance, /*%a map='core/Styles/fn_styles_get_env'%*/fn_styles_get_env/*%/a%*/ calls the hook /*%php%*/'styles:get_env.pre'/*%/php%*/ right before parsing the enviroment values, and this is how that is done:
			/*%docs_example_src%*/$_HOOK_ARGS = Array(
	'env' => &$env,
	'options' => $options
);
fn_hooks_call('styles:get_env.pre',$_HOOK_ARGS);/*%/docs_example_src%*/
		Notice that /*%php%*/$env/*%/php%*/ is passed down by reference, and /*%php%*/$options/*%/php%*/ by value instead./*%br%*/
		Definition order, wether its a reference or a value, /*%em%*/affect handler function definition/*%/em%*/.
		/*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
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