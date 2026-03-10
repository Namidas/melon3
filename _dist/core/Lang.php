<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */





define('_LANG_DEFAULT_CONFIG_',Array(
	'die_on_error' => true,
	'add_path' => false,
	'paths' => [],
	
	//make nested groups of translations using keys as selectors 'some.nested'
	'group' => true,
));


function fn_lang_parse_file($filePath,$templateData=Array(),$config=Array())
{
	$config = fn_lang_get_config($config);
	
	M3::reqVendor('Intl');
	M3::reqCore('String');
	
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
