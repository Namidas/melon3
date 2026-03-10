<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */


function fn_styles_parse($source,$options=Array())
{
	M3::reqCore('String');
	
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
				M3::reqVendor('scssphp');
				$scss = new ScssPhp\ScssPhp\Compiler();
				$styles = $scss->compile("{$textEnv}{$content}");
				break;
				
			case 'tpl':
				M3::reqCore('RenderEngine');
				M3::reqCore('JSON');
		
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


function fn_styles_get_env($env=Array(),$options=Array())
{
	M3::reqCore('Hooks');
	$debug = false;
	
	M3::reqCore('RenderEngine');
	M3::reqCore('JSON');
	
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
		'version' => M3::version(),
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


function fn_styles_css_encode($source,$options=Array())
{
	M3::reqCore('JSON');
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


function fn_styles_scss_encode($source,$options=Array())
{
	M3::reqCore('JSON');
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