<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Style (CSS,SASS,LESS,etc) related functions and helpers.
/*%/docs%*/

/*%$function = 'fn_styles_parse'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Returns the parsed version of provided source./*%br %*/
	If it is a parseable language (like SASS) it will first try to do the proper parsing.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='string'%*/
			Path of the file to fetch the contents from or string with contents./*%br %*/
			If it is not readable file then it will throw an /*%em%*/'sys.style_parse.no_file'/*%/em%*/ exception, with code /*%em%*/666/*%/em%*/./*%br %*/
			It can also be a string in the format of /*%php%*/'string:{content}'/*%/php%*/ to use this value as raw content.
		/*%/docs_param%*/
		/*%docs_param name='\$options' type='array' default=[] %*/
			An array of options to configure parser behavior. See /*%a map=$currentMap|cat:'\$options:details'%*/below/*%/a%*/ for details.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_section
		name='\$options:details'
		title='The *\$options* param'
		%*/
		Associative array of options to configure parser behavior./*%br %*/
		Available options:/*%br %*/
		/*%docs_params%*/
			/*%docs_param name='include_env' type='boolean' default=false %*/
				Prepends environment variables to the contents of the styles (see: /*%a map="$rel_pkg/fn_styles_get_env/"%*/fn_styles_get_env/*%/a%*/ for more on this).
			/*%/docs_param%*/
			/*%docs_param name='type' type=['boolean','string','callable'] default=false %*/
				Defines type/handler (string, callable, etc) to use with /*%a map=$currentMap|cat:'\$source'%*/$source/*%/a%*/, when set to /*%php%*/false/*%/php%*/ it will try to fetch the type from /*%a map=$currentMap|cat:'\$source'%*/$source/*%/a%*/ extension./*%br %*/
				Available types:
				/*%docs_params%*/
					/*%docs_param name='css' type='string' %*/
						Outputs the raw content of the file, environment is prepended as CSS vars on /*%code lang='css'%*/:root/*%/code%*/ selector.
					/*%/docs_param%*/
					
					/*%docs_param name='scss' type='string' %*/
						Compiles with SCSS and outputs the results, environment is passed down as SCSS map as well as CSS vars.
					/*%/docs_param%*/
					
					/*%docs_param name='tpl' type='string' %*/
						Compiles with /*%a map="core/RenderEngine/"%*/RenderEngine/*%/a%*/ (by default using Smarty) and returns the results (see below for more info).
					/*%/docs_param%*/
					
					/*%docs_param name='callable' type='string' %*/
						Returns the result of calling /*%php%*/$type($source,$options)/*%/php%*/, it is /*%em%*/important to note/*%/em%*/ that any and all checks (for instance, readability of file path) or logic must be handled by the callable.
					/*%/docs_param%*/
				/*%/docs_params%*/
			/*%/docs_param%*/
			/*%docs_param name='renderer_config' type=['boolean','array'] default=false %*/
				Associative array of options for the renderer (only if using templates as the type), mostly useful for custom assigns./*%br %*/
				For instance:/*%br %*/
/*%php class='solo' %*/'renderer_config' => [
	'assigns' => [
		'foo_assign' => 'my_value'
	]
]/*%/php%*//*%br %*/
				Keep in mind that this option member (/*%php%*/$options['renderer_config']/*%/php%*/) is removed from the /*%php%*/$options/*%/php%*/ variable passed down to the renderer.
			/*%/docs_param%*/
		/*%/docs_params%*/
		
		/*%docs_section
			link="type:css:details"
			title='The *CSS* type'
			%*/
			Takes the raw content from /*%a map=$currentMap|cat:'\$source'%*/$source/*%/a%*/ and prepends the environment (when /*%php%*/$options['include_env']/*%/php%*/ is /*%php%*/true/*%/php%*/) with format:
/*%code lang='css' class='solo'%*/:root {
	--env-{key}: {value};
}/*%/code%*/
		/*%/docs_section%*/
		
		/*%docs_section
			link="type:scss:details"
			title='The *SCSS* type'
			%*/
			Compiles the content from /*%a map=$currentMap|cat:'\$source'%*/$source/*%/a%*/ with SASS parser (by default SCSSPHP), before parsing it prepends the environment (when /*%php%*/$options['include_env']/*%/php%*/ is /*%php%*/true/*%/php%*/) as CSS vars (check type /*%a map=$currentMap|cat:'\$options:details/type:css:details'%*/'CSS'/*%/a%*/ for details) and a SASS map variable /*%code lang='scss'%*/$env/*%/code%*/ with format:
/*%code lang='scss' class='solo'%*/$env (
	{key}: {value},
)/*%/code%*/
		/*%/docs_section%*/
		
		/*%docs_section
			link="type:tpl:details"
			title='The *TPL* type'
			%*/
			Compiles /*%a map=$currentMap|cat:'\$source'%*/$source/*%/a%*/ and renders it with /*%a map="core/RenderEngine/"%*/RenderEngine/*%/a%*/ (by default Smarty), the renderer is passed down the following variables:
			/*%docs_params class="mb-sm"%*/
				/*%docs_param name='\$options' type='array' %*/
					The /*%php%*/$options/*%/php%*/ param passed down to /*%a map=$currentMap%*/fn_styles_parse/*%/a%*/.
				/*%/docs_param%*/
				/*%docs_param name='\$env' type='array' %*/
					The current environment in associative array form (empty array if not available).
				/*%/docs_param%*/
				/*%docs_param name='\$css_env' type='string' %*/
					Raw text of the env in the same format as type /*%a map=$currentMap|cat:'\$options:details/type:css:details'%*/'CSS'/*%/a%*/ (empty string if not available)
				/*%/docs_param%*/
				/*%docs_param name='\$scss_env' type='string' %*/
					Raw text of the env in the same format as type /*%a map=$currentMap|cat:'\$options:details/type:scss:details'%*/'SCSS'/*%/a%*/ (empty string if not available)
				/*%/docs_param%*/
			/*%/docs_params%*/

			When using templates, you must manually output/include the environment, if needed./*%br %*/
			The expected result is raw and valid CSS, so if you need any other functionality (like SCSS parsing) you'll need to handle that inside your template, for instance using melon3's default /*%code lang='smarty'%*/{style}/*%/code%*/ block for Smarty:
/*%code lang='smarty' class='solo'%*/{style lang='scss'}
/*%code lang='scss' class="faux-solo"%*/.some-selector
{
	color: red;
	&.in-blue
	{
		color: blue;
	}
}/*%/code%*//*%br%*/{/style}/*%/code%*/

			/*%em%*/It is also important to note/*%/em%*/ that the configured base path for templates used by /*%a map="core/RenderEngine/"%*/RenderEngine/*%/a%*/ is template path itself so any /*%em%*/include/*%/em%*/, /*%em%*/require/*%/em%*/ or file loading logic will need to use paths relative to the file being parsed.
		/*%/docs_section%*/
	/*%/docs_section%*/
/*%/docs%*/
function fn_styles_parse($source,$options=Array())
{
	/*%_API_PKG_NAME_%*/::reqCore('String');
	
	$debug = false;
	
	$options = array_merge(Array(
		'include_env' => false,
		'type' => false,
		'renderer_config' => false,
	),$options);
	
	$styles = '';

	$type = $options['type'];
	$callableType = is_callable($type);
	
	if($callableType)
		$styles = $type($source,$options);
	else
	{
		$stringer = 'string:';
		$stringerLen = strlen($stringer);
		if(fn_string_starts_with($source,$stringer))
		{
			$content = substr($source,$stringerLen);
			if($type === false) $type = 'css';
		}
		else
		{
			$fileInfo = pathinfo($source);
			if(!is_readable($source))
			{
				__vdump("FILEPATH: {$source}");
				__bpoint('---------------');
				throw new Exception('sys.style_parse.no_file',666);
			}
		
			if($type === false)
				$type = $fileInfo['extension'];
		
			$content = file_get_contents($source);
		}
		
		$env = Array();
		$textEnv = '';

		if($options['include_env'])
			list($env,$textEnv) = fn_styles_get_env($type);
		
		switch($type)
		{	
			case 'css':
				$styles = "{$textEnv}{$content}";
				break;
				
			case 'scss':
				/*%_API_PKG_NAME_%*/::reqVendor('scssphp');
				$scss = new ScssPhp\ScssPhp\Compiler();
				$styles = $scss->compile("{$textEnv}{$content}");
				break;
				
			case 'tpl':
				/*%_API_PKG_NAME_%*/::reqCore('RenderEngine');
				/*%_API_PKG_NAME_%*/::reqCore('JSON');
		
				$client = Array(
					'renderer' => Array(
						'template_dir' => Array($fileInfo['dirname'] . '/')
					),
				);
				
				$optionsRendererConfig = Array();
				if($options['renderer_config'] !== false)
				{
					$optionsRendererConfig = $options['renderer_config'];
					unset($options['renderer_config']);
				}
				
				$tplAssigns = Array('options' => $options);
				if($options['include_env'])
					$tplAssigns = array_merge($tplAssigns,Array(
						'env' => $env,
						'css_env' => $textEnv,
						'scss_env' => fn_styles_scss_encode($env)
					));
					
				$rConfig = RenderEngine::getRendererConfig($client,fn_array_merge_recursive(Array(
					'main_tpl' => $fileInfo['basename'],
					'assigns' => $tplAssigns
				),$optionsRendererConfig));
				
				$renderer = new RenderEngine($client,$rConfig);
				$styles = $renderer->fetch();
				break;
				
			default:
				throw new Exception("fn_styles_parseFile no handler '{$type}'");
				break;
		}
	}
	return $styles;
}


/*%$function = 'fn_styles_get_env'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns an associative array with the current environment variables, and the string representation of style definitions on the selected format./*%br%*/
	Use with /*%php%*/list()/*%/php%*/ like: /*%php%*/list($arrEnv,$txtEnv) = fn_styles_get_env(...)/*%/php%*/./*%br%*/
	The default base environment is:
/*%php class="solo"%*/Array(
	'version' => /*%_API_PKG_NAME_%*/::version(),
	'base_url' => Config::get('base_url'),
	'common_assets_url' => Config::get('common_assets_url','undef')
)/*%/php%*/
	/*%docs_params type='function' %*/
		/*%docs_param name='\$env' type=['string','array'] default=[]%*/
			Associative array with extra variables to append to the environment./*%br%*/
			When this param is a /*%php%*/string/*%/php%*/, then it is used as /*%php%*/'type'/*%/php%*/ for /*%a map=$currentMap|cat:'/\$options'%*/$options/*%/a%*/ (you can still pass down additional options with the /*%a map=$currentMap|cat:'/\$options'%*/$options/*%/a%*/ param and therefore override this value as well), useful when you do not need any additional env vars (or options) and you can just do /*%php%*/fn_styles_get_env('scss')/*%/php%*/ (for instance, to fetch the env in SCSS format).
		/*%/docs_param%*/
		/*%docs_param name='\$options' type=['string','array'] default=[] %*/
			Associative array of options for the function./*%br%*/
			When this param is a /*%php%*/string/*%/php%*/, then this param is automatically reset as /*%php%*/$options = ['type' => $options]/*%/php%*/, useful when you have additional env variables but do not need additional options, so you can do something like /*%php%*/fn_styles_get_env($customEnv,'scss')/*%/php%*/ (for instance, to fetch the env in SCSS format).
			Available options:
			/*%docs_params%*/
				/*%docs_param name='css_vars' type='boolean' default=false %*/
					Wether to include (or not) the /*%code lang='css'%*/:root/*%/code%*/ CSS variables in the text output.
				/*%/docs_param%*/
				/*%docs_param name='scss_map' type='boolean' default=false %*/
					Wether to include (or not) the /*%code lang='scss'%*/$env/*%/code%*/ SCSS map in the text output.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_hooking
		%*/
		/*%$hookName = 'styles:get_env.pre'%*/
		/*%docs_hook
			name=$hookName
			type='php'
			%*/
			Called right before the actual processing/rendering of the text environment a good entry point for mods and plugins to append/change CSS environment variables.
			/*%docs_params type='php-hook' class='mb-sm'%*/
				/*%docs_param name='&\$env' type='array'%*/
					Current environment as an associative array.
				/*%/docs_param%*/
				/*%docs_param name='\$options' type='array'%*/
					Options array passed down to /*%a map=$currentMap%*/fn_styles_get_env/*%/a%*/.
				/*%/docs_param%*/
			/*%/docs_params%*/
			This hook is quite useful, for instance in situations where you need to URLs as variables inside your styles, for instance if you were using themes and you need a var with the URL specific to the theme (instead of the public base URL), you could do something like this:/*%br%*/
/*%php class='solo'%*/fn_hooks_set('styles:get_env.pre',function(&$env,$options){
	$env['theme_url'] = Config::get('themes_url') . 'my-theme-url/';
})/*%/php%*/
		/*%/docs_hook%*/
	/*%/docs_hooking%*/
/*%/docs%*/
function fn_styles_get_env($env=Array(),$options=Array())
{
	/*%_API_PKG_NAME_%*/::reqCore('Hooks');
	$debug = false;
	
	/*%_API_PKG_NAME_%*/::reqCore('RenderEngine');
	/*%_API_PKG_NAME_%*/::reqCore('JSON');
	
	if($debug) __vdump("fn_styles_get_env","env",$env,"options",$options);
	
	$typeEnv = false;
	if(is_string($env))
	{
		$typeEnv = $env;
		$env = Array();
	}
	elseif(is_string($options))
	{
		$typeEnv = $options;
		$options = Array();
	}
	
	if($debug) __vdump("fn_styles_get_env","typeEnv",$typeEnv);
	
	if($typeEnv !== false) switch($typeEnv)
	{
		case 'css':
			$options['css_vars'] = true;
			break;
			
		case 'scss':
			$options = array_merge(Array(
				//'scss_vars' => true,
				'scss_map' => true,
				'css_vars' => true,
			),$options);
			break;
			
		case 'tpl':
			$options = array_merge(Array(
				//'scss_vars' => true,
				'scss_map' => false,
				'css_vars' => true,
			),$options);
			break;
	}
	
	$options = array_merge(Array(
		//'scss_vars' => false,
		'css_vars' => false,
		'scss_map' => false,
	),$options);
	
	$env = array_merge(Array(
		'version' => /*%_API_PKG_NAME_%*/::version(),
		'base_url' => Config::get('base_url'),
		'common_assets_url' => Config::get('common_assets_url','undef'),
	),$env);
	
	if($debug) __vdump("fn_styles_get_env pre parse","env",$env,"options",$options);
	
	$_HOOK_ARGS = Array(
		//'env' => &$env,
		//'options' => $options
		&$env,
		$options
	);
	fn_hooks_call('styles:get_env.pre',$_HOOK_ARGS);
	
	$textEnv = fn_styles_parse(dirname(__FILE__) . '/assets/styles/env.scss.tpl',Array(
		'renderer_config' => Array(
			'assigns' => Array(
				'options' => $options,
				'env' => $env,
			)
		)));
		
	//__vdump("text env?",$textEnv);
	
	return Array(
		$env,
		$textEnv
	);
}


/*%$function = 'fn_styles_css_encode'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Takes an associative array and encodes it as CSS props (separated by /*%php%*/';'/*%/php%*/), returned as string./*%br%*/
	Wrapper/helper function of /*%a map='core/JSON/fn_print_var'%*/fn_print_var/*%/a%*/ preconfigured for this specific format.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='array' default=[]%*/
			Associative array of /*%em%*/key/values/*%/em%*/ to encode as CSS /*%em%*/property/value/*%/em%*/./*%br%*/
			These options are merged with the default ones which are as follow:
/*%php class='solo'%*/Array(
	'open_object' => '',
	'close_object' => '',
	'open_array' => '',
	'close_array' => '',
	'wrap_key' => '',
	'separator' => ';',
	'separate_last' => true,
)/*%/php%*/
		/*%/docs_param%*/
		/*%docs_param name='\$options' type=['boolean','array'] default=[]%*/
			Additional custom options for /*%a map='core/JSON/fn_print_var'%*/fn_print_var/*%/a%*/./*%br%*/
			This param can have the special value /*%php%*/true/*%/php%*/ (/*%php%*/boolean/*%/php%*/), appends /*%php%*/'key_pre' => '--'/*%/php%*/ to default /*%php%*/$options/*%/php%*/, this way /*%php%*/$source/*%/php%*/ props names are written down as CSS variables.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_styles_css_encode($source,$options=Array())
{
	/*%_API_PKG_NAME_%*/::reqCore('JSON');
	if($options === true) $options = ['key_pre' => '--'];
	if(!is_array($options)) $options = [$options];
	$options = array_merge(Array(
		'open_object' => '',
		'close_object' => '',
		'open_array' => '',
		'close_array' => '',
		'wrap_key' => '',
		'separator' => ';',
		'separate_last' => true,
	),$options);
	
	return fn_print_var($source,$options);
}


/*%$function = 'fn_styles_scss_encode'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Takes an associative array and encodes it as SCSS map (returned as string)./*%br%*/
	Wrapper/helper function of /*%a map='core/JSON/fn_print_var'%*/fn_print_var/*%/a%*/ preconfigured for this specific format.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='array' default=[]%*/
			Associative array of /*%em%*/key/values/*%/em%*/ to encode as SCSS map /*%em%*/property/value/*%/em%*/./*%br%*/
			These options are merged with the default ones which are as follow:
/*%php class='solo'%*/Array(
	'open_object' => '(',
	'close_object' => ')',
	'open_array' => '(',
	'close_array' => ')',
	'wrap_key' => '',
)/*%/php%*/
		/*%/docs_param%*/
		/*%docs_param name='\$options' type=['boolean','array'] default=[]%*/
			Additional custom options for /*%a map='core/JSON/fn_print_var'%*/fn_print_var/*%/a%*/./*%br%*/
			This param can have the special value /*%php%*/true/*%/php%*/ (/*%php%*/boolean/*%/php%*/), in which case props are output as separate SCSS variables instead of single map (format /*%code lang='scss'%*/${key}: {value}/*%/code%*/).
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_styles_scss_encode($source,$options=Array())
{
	/*%_API_PKG_NAME_%*/::reqCore('JSON');
	if($options === true) 
	{
		$res = [];
		foreach($source as $key => $val)
			$res[] = "\${$key}: " . fn_print_var($val) . ';';
		return implode("\n",$res);
	}
	if(!is_array($options)) $options = [$options];
	$result = fn_print_var($source,array_merge(Array(
		'open_object' => '(',
		'close_object' => ')',
		'open_array' => '(',
		'close_array' => ')',
		'wrap_key' => '',
	),$options));
	return trim($result);
}

?>