<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Localization/lang related functions, wrappers and helpers.
	/*%todo%*/falta avisar que default_locale defaultea a 'en-US'/*%/todo%*/
/*%/docs%*/


/*%docs
	map="$rel_pkg/configs"
	title='Configuration options'
	%*/
	/*%configs base='core.Lang'%*/
		/*%config name='die_on_error' type='boolean' default=true%*/
			Ignore/break on file load/parse errors.
		/*%/config%*/
		/*%config name='add_path' type='boolean' default=false%*/
			When this value is /*%php%*/true/*%/php%*/ the configured paths are prepended to the base file path, otherwise base file path is treated as a single absolute path.
		/*%/config%*/
		/*%config name='paths' type='array' default=[]%*/
			List of paths to prepend to base file path.
		/*%/config%*/
		/*%config name='group' type='boolean' default=true%*/
				When this value is /*%php%*/false/*%/php%*/ it will return the original results, otherwise it will return the result of /*%php%*/fn_array_from_selectors/*%/php%*/ which will convert results like:
				
				/*%php class='solo'%*/Array(
	'some.entry' => 'foo',
)/*%/php%*/
				
				Into...
				/*%php class='solo'%*/Array(
	'some' => Array(
		'entry' => 'foo',
	)
)/*%/php%*/

				/*%br%*//*%br%*/
				
				/*%em%*/Be careful when grouping/*%/em%*/ and entry IDs or you might lose values overriden by groups/arrays, for instance...
				/*%php class='solo'%*/Array(
	'section.main' => 'Main section',
	'section.main.excerpt' => 'Lorem ipsum...',
)/*%/php%*/
				
				Would be grouped as:
				/*%php class='solo'%*/Array(
	'section' => Array(
		'main' => Array(
			'excerpt' => 'Lorem ipsum...',
		),
	)
))/*%/php%*/
				Notice how we 'lost' the main section title, overriden by grouping the excerpt into the same key./*%br%*/
				Be sure to use something like this instead:
				
				/*%php class='solo'%*/Array(
	'section.main.title' => 'Main section',
	'section.main.excerpt' => 'Lorem ipsum...',
)/*%/php%*/

				Just the same, when grouping, make sure to not include the glue as part of the string ID, for instance, avoid using /*%php%*/'edit...'/*%/php%*/ and use something like /*%php%*/'edit_dots'/*%/php%*/ instead.
		/*%/config%*/
	/*%/configs%*/
/*%/docs%*/


/*%capture name='constant_definition'%*/
define('_LANG_DEFAULT_CONFIG_',Array(
	'die_on_error' => true,
	'add_path' => false,
	'paths' => [],
	
	//make nested groups of translations using keys as selectors 'some.nested'
	'group' => true,
));/*%/capture%*/
/*%$constant = '_LANG_DEFAULT_CONFIG_'%*/
/*%$currentMap = "$rel_pkg/$constant"%*/
/*%docs
	map=$currentMap
	type='constant'
	%*/
	Default /*%em%*//*%$rel_pkg%*//*%/em%*/ configuration options.
	/*%php class="solo"%*//*%$smarty.capture.constant_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.constant_definition%*/


/*%$function = 'fn_lang_parse_file'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return=['array','null']
	%*/
	Load the given PO file for the given params, returns all entries as an associative array./*%br%*/
	This core requires /*%em%*/vendor/Intl/*%/em%*/.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$filePath' type='string'%*/
			File path or string template.
		/*%/docs_param%*/
		/*%docs_param name='\$templateData' type='array' default=[]%*/
			Template data to use when parsing /*%php%*/$filePath/*%/php%*/.
			/*%php class='solo'%*/$templateData = array_merge(Array(
	'lang' => Config::get('lang',Config::get('default_locale','en-US')),
),$templateData);

$parsedPath = fn_string_template($filePath,$templateData);/*%/php%*/
		/*%/docs_param%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional configuration options, merged with config /*%php%*/'core.Lang'/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	Between /*%php%*/$filePath/*%/php%*/ and /*%php%*/$templateData/*%/php%*/ you can load either a specific/single file and/or multiple files, in which case entries cascade into the final result (check examples below)./*%br%*//*%br%*/
	
	/*%todo%*/falta el map a below examples/*%/todo%*/
	
	Note that current locale is added to /*%php%*/$templateData/*%/php%*/ as /*%php%*/'lang'/*%/php%*/ base on current configurations. As follows:
	
	/*%php class='solo'%*/$templateData = array_merge(Array(
	'lang' => Config::get('lang',Config::get('default_locale','en-US')),
),$templateData);/*%/php%*/
	
	If config /*%php%*/'core.Lang.die_on_error'/*%/php%*/ is /*%php%*/true/*%/php%*/ and it fails to load the file/s it will return an HTTP /*%em%*/400/*%/em%*/ response with an error message /*%em%*/'error.no_lang_file'/*%/em%*/ and error code /*%em%*/1/*%/em%*/./*%br%*//*%br%*/
	
	/*%docs_examples%*/
		All examples utilize these variables...
		/*%php class='solo'%*///set up some template data and configs...
$templateData = Array(
	'foo' => 'hello'
);

$baseLangPath = 'Z:/my_project/lang/';
$config = Array(
	'paths' => Array(
		$baseLangPath,
		"{$baseLangPath}users/",
	)
);/*%/php%*/
		
		/*%docs_example
			title='Load an absolute path'
			%*/
			Notice how we set the config /*%php%*/'add_path'/*%/php%*/ to /*%php%*/false/*%/php%*/, otherwise /*%php%*/$filePath/*%/php%*/ will be treated as relative to the config /*%php%*/'paths'/*%/php%*/.
			/*%docs_example_src%*/$res = fn_lang_parse_file('Z:/some_path/my_file.po',[],['add_path' => false]);/*%/docs_example_src%*/
		/*%/docs_example%*/
		
		/*%docs_example
			title='Load a relative path'
			%*/
			When using relative paths /*%em%*//*%i%*/all/*%/i%*//*%/em%*/ paths from config will be loaded.
			/*%docs_example_src%*/$res = fn_lang_parse_file('my_file.po',[],$config);/*%/docs_example_src%*/
			
			On config we have 2 paths defined:			
			/*%ol%*/
				/*%li%*//*%php%*/'Z:/my_project/lang/'/*%/php%*//*%/li%*/
				/*%li%*//*%php%*/'Z:/my_project/lang/users/'/*%/php%*//*%/li%*/
			/*%/ol%*/
			
			So it will try to load these 2 paths for /*%php%*/'my_file.po'/*%/php%*/:
			/*%ol%*/
				/*%li%*//*%php%*/'Z:/my_project/lang/my_file.po'/*%/php%*//*%/li%*/
				/*%li%*//*%php%*/'Z:/my_project/lang/users/my_file.po'/*%/php%*//*%/li%*/
			/*%/ol%*/
		/*%/docs_example%*/
		
		/*%docs_example
			title='Using string templates instead of explicit paths...'
			%*/
			If, for instance, /*%php%*/'lang'/*%/php%*/ is /*%php%*/'en-US'/*%/php%*/, then:/*%br%*//*%br%*/
			
			/*%docs_example_src%*/$res = fn_lang_parse_file('Z:/some_path/lang/#{lang}/my_file.po',$templateData,array_merge($config,['add_path' => false]));/*%/docs_example_src%*/
			Will try to load the absolute path /*%php%*/'Z:/some_path/lang/en-US/my_file.po'/*%/php%*/./*%br%*//*%br%*/
			
			/*%docs_example_src%*/$res = fn_lang_parse_file('my_file.#{lang}.#{foo}.po',$templateData,$config);/*%/docs_example_src%*/
			Will try to load /*%php%*/'my_file.en-US.hello.po'/*%/php%*/ on all available paths./*%br%*//*%br%*/
			
			/*%docs_example_src%*/$res = fn_lang_parse_file('#{lang}/my_file.po',$templateData,$config);/*%/docs_example_src%*/
			Will try to load /*%php%*/'en-US/my_file.po'/*%/php%*/ on all available paths./*%br%*//*%br%*/
		/*%/docs_example%*/
	/*%/docs_examples%*/
	/*%todo%*/esta funcion esta tirando un fn_rest_response para errores o saraza, y deberia tirar una excepcion o error response...algo, throw new exception potencialmente/*%/todo%*/
/*%/docs%*/
function fn_lang_parse_file($filePath,$templateData=Array(),$config=Array())
{
	$config = fn_lang_get_config($config);
	
	/*%_API_PKG_NAME_%*/::reqVendor('Intl');
	/*%_API_PKG_NAME_%*/::reqCore('String');
	
	$templateData = array_merge(Array(
		//'base_path' => Config::get('lang_path'),
		'lang' => Config::get('lang',Config::get('default_locale','en-US')),
	),$templateData);
	
	$parsedPath = fn_string_template($filePath,$templateData);
	$noFile = false;
	
	/*__vdump(
		"parsePoFile",
		$filePath,
		$config,
		$templateData,
		"default_locale",
		Config::get('default_locale'),
		"parsedPath: {$parsedPath}"
	);*/
	
	if($config['add_path'])
	{
		$available = FileSystem::getPathIf([$config['paths'],$parsedPath]);
		//__vdump("AVAILABLE",$available,$config['paths'],$parsedPath);
		if(empty($available)) $noFile = true;
	}
	else if(!is_readable($parsedPath)) $noFile = true;
		else $available = [$parsedPath];
	
	if($noFile &&  $config['die_on_error'])
	{
		M3::reqCore('Response');
		fn_rest_response(400,
		default_error_response(Array(
			'error_no' => 1,
			'error_msg' => 'error.no_lang_file',
			'data' => Array(
				'path' => $filePath,
				'parsed' => $parsedPath,
			)
		)));
	}
	
	$langData = Array();
	foreach($available as $path)
	{
		$langArray = Intl::parse_po_file($path);
		$langFileHeaders = array_shift($langArray);
		if(!empty($langArray)) foreach($langArray as $ld) if(isset($ld["msgid"]))
			$langData[$ld["msgid"]] = $ld["msgstr"];
	}
	
	//__vdump("mando a groupear",$langData);
	if($config['group']) $langData = fn_array_from_selectors($langData);
	//__vdump("groupeado",$langData);
	return $langData;
}


/*%$function = 'fn_lang_get_config'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Fetches the merged config, merge order is: /*%a map=$rel_pkg|cat:'/config-options'%*//*%em%*/default config/*%/em%*//*%/a%*/ >> /*%php%*/Config::getD('core.Lang')/*%/php%*/ >> /*%php%*/$config/*%/php%*/
	/*%docs_params type='function'%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional config options to append/override.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	See /*%a map=$rel_pkg|cat:'/config-options'%*/Config options/*%/a%*/ for further details on available configs.
/*%/docs%*/
function fn_lang_get_config($config=Array())
{
	$fromConfig = Config::getD('core.Lang',[]);
	return array_merge(
		_LANG_DEFAULT_CONFIG_,
		$fromConfig,
		$config,
		Array(
			'paths' => array_merge(
				_LANG_DEFAULT_CONFIG_['paths'],
				isset($fromConfig['paths']) ? $fromConfig['paths'] : [],
				isset($config['paths']) ? $config['paths'] : [],
			)
		)
	);
}

?>
