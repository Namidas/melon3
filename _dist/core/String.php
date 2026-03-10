<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */


function fn_string_normalize_path($path,$closeDash=true)
{
	$norm = str_replace([
			'\\',
		],[
			'/',
		],$path);
	return $norm . ($closeDash ? (fn_string_ends_with($norm,'/') ? '' : '/') : '');
}


function fn_string_camelize($source,$options=Array())
{
	$options = Array(
		'camelizeFirst' => false,
		'split' => ['-','_',' '],
		'separator' => '****////////***************'
	);
	
	$words = explode($options['separator'],str_replace($options['split'],$options['separator'],$source));
	$words = fn_array_filter_trim($words);
	if(empty($words)) return '';
	$firstWord = array_shift($words);
	$words = array_map('ucfirst', $words);
	if($options['camelizeFirst'] === true) $firstWord = ucfirst($firstWord);
	return $firstWord . implode('',$words);
}


function fn_string_starts_with($haystack,$needle)
{
	return strpos($haystack,$needle) === 0;
}


function fn_string_ends_with($haystack,$needle)
{
	return strpos($haystack,$needle) === strlen($needle) - 1;
}


function fn_string_prefix($string,$prefix)
{
	if(!fn_string_starts_with($string,$prefix))
		$string = "{$prefix}{$string}";
	return $string;
}


function fn_string_prefix_array($array,$prefix,$ignore=false)
{
	$arrayIgnore = is_array($ignore);
	foreach($array as &$string)
	{
		if($ignore !== false)
			if($arrayIgnore)
			{
				if(in_array($string,$ignore)) continue;
			}
			else if(fn_string_starts_with($string,$ignore))
				continue;
		$string = fn_string_prefix($string,$prefix);
	}
	return $array;
}


function fn_string_unprefix($source,$prefix,$prefixLength=false)
{
	if($prefixLength === false) $prefixLength = strlen($prefix);
	if(fn_string_starts_with($source,$prefix))
		$source = substr($source,$prefixLength);
	return $source;
}


function fn_string_unprefix_array($array,$prefix)
{
	$prefixLength = strlen($prefix);
	foreach($array as &$string)
		$string = fn_string_unprefix($string,$prefix,$prefixLength);
	return $array;
}


function fn_string_serialize($value,$base64Encode=true)
{
	if($base64Encode) return base64_encode(serialize($value));
	else return serialize($value);
}


function fn_string_unserialize($value,$base64Decode=true)
{
	if($base64Decode) return unserialize(base64_decode($value));
	else return unserialize($value);
}


function fn_string_slug($str,$lang=false,$replace=array(), $delimiter='-')
{
	$useSpecial = false;
	if($lang) if(in_array($lang,Array('cn'))) $useSpecial = true;
	if($useSpecial)
	{
		$re = '/(\\s|\\'.$delimiter.')+/mu';
		$str2 = @trim($str);
		$subst = $delimiter;
		$result = preg_replace($re, $subst, $str2);
		return $result;
	}
	else
	{	
		setlocale(LC_ALL, 'en_US.UTF8');
		//
		if( !empty($replace) ) {
			$str = str_replace((array)$replace, ' ', $str);
		}
		$clean = iconv('UTF-8', 'ASCII//TRANSLIT', $str);	
		$clean=strip_tags($clean);
		$clean = preg_replace('/[^a-zA-Z0-9\/_|+ -]/', '', $clean);
		$clean = strtolower(trim($clean, '-'));
		$clean = preg_replace('/[\/_|+ -]+/', $delimiter, $clean);
	}
	return $clean;
}


function fn_string_template($tpl,$data=Array(),$config=Array())
{
	//__vdump("templ",$tpl,$data);
	$config = array_merge(Array(
		'debug' => false,
		'merge_config' => false,
		'var_get' => 'auto',
		'clean' => false,
	),$config);
	
	//__vdump("fn_string_template",$tpl,"string data",$data);
	
	if($config['merge_config'])
		$data = array_merge(Config::get(),$data);
	
	preg_match_all('/#{(.[^}]*)}/',$tpl,$templateVariables);
	//__vdump("FOUND TEMPLATE VARIABLES",$templateVariables);
	if(count($templateVariables) > 1)
		if(!empty($templateVariables[1])) foreach($templateVariables[1] as $tplVar)
		{
			$value = null;
			//__vdump("---- {$tplVar}");
			switch($config['var_get'])
			{
				case 'dictionary':
					$value = __arrg($tplVar,$data,null);
					break;
					
				case 'static':
					$value = isset($data[$tplVar]) ? $data[$tplVar] : null;
					break;
					
				case 'auto':
					//if($config['debug']) __vdump("entro por acá");
					$expl = explode('.',$tplVar);
					//if($config['debug']) __vdump($expl);
					if(count($expl) > 1) $value = __arrg($tplVar,$data,null);
					else $value = isset($data[$tplVar]) ? $data[$tplVar] : null;
					//if($config['debug']) __vdump($value);
					break;
			}
			
			if(!is_string($value)) $value = $config['clean'] ? '' : '#{' . $tplVar . '}';
			//if($config['debug']) __vdump("--- tiro replace",'#{' . $tplVar . '}',$value);
			//__vdump("VALUE {$tplVar}",$value);
			/*if(trim($value) != '' || $config['clean'])*/ $tpl = str_replace('#{' . 
			$tplVar . '}',
			$value
			,$tpl);
		}
	
	//if($config['debug']) __vdump("matches",$templateVariables);
	
	if($config['clean'])
		$tpl = preg_replace('/#\{.*?\}/', '', $tpl);
	
	return $tpl;
}


function __uppr($str) { return mb_strtoupper($str,'UTF-8'); }


function __lwr($str) { return mb_strtolower($str,'UTF-8'); }

?>