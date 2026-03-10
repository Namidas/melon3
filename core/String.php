<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	String related functions and helpers.
/*%/docs%*/

/*%$function = 'fn_string_normalize_path'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Normalizes a path, essentially replaces all /*%php%*/\/*%/php%*/ with /*%php%*///*%/php%*/./*%br%*/
	It also adds a closing dash if needed.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$path' type='string'%*/
			Path to normalize.
		/*%/docs_param%*/
		/*%docs_param name='\$closeDash' type='boolean' default=true%*/
			Wether to add or not the closing dash for the path.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%docs_examples%*/
		/*%docs_example%*//*%php class='solo'%*/$windowsLikePath = 'Z:\my-project';
echo fn_string_normalize_path($windowsLikePath);

//would output (note that also the closing dash has been added)...
// 'z:/my-project/'

echo fn_string_normalize_path($windowsLikePath,false);

//would output (note that also the closing dash has NOT been added)...
// 'z:/my-project'/*%/php%*//*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
function fn_string_normalize_path($path,$closeDash=true)
{
	$norm = str_replace([
			'\\',
		],[
			'/',
		],$path);
	return $norm . ($closeDash ? (fn_string_ends_with($norm,'/') ? '' : '/') : '');
}


/*%$function = 'fn_string_camelize'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Returns the camelized version of the given string value.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='string'%*/
			String to camelize.
		/*%/docs_param%*/
		/*%docs_param name='\$options' type='array' default=[]%*/
			Array of configuration options./*%br%*/
			/*%em%*/Note/*%/em%*/ that this function also eliminates blank spaces./*%br%*/
			Available options:
			/*%docs_params%*/
				/*%docs_param name='camelizeFirst' type='boolean' default=false%*/
					Wether to uppercase (or not) the first word/letter as well.
				/*%/docs_param%*/
				/*%docs_param name='split' type='array' default=['-','_',' ']%*/
					Array of strings to be considered as word delimiters.
				/*%/docs_param%*/
				/*%docs_param name='separator' type='string'%*/
					Source value word delimiters are replace by this separator and then exploded into an array./*%br%*/
					Use whatever random string and just be sure that is not present in the source value to avoid erroneous results./*%br%*/
					Defaults to some random gibberish string.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%docs_examples%*/
		/*%docs_example%*//*%php class='solo'%*/$someString = 'some-test string';
echo fn_string_camelize($someString);
//would output...
// 'someTestString'

echo fn_string_camelize($someString,['camelizeFirst' => true]);
//would output...
// 'SomeTestString'/*%/php%*//*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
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


/*%$function = 'fn_string_starts_with'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='boolean'
	%*/
	Returns /*%php%*/true/*%/php%*/ if /*%php%*//*%a link='\$haystack'%*/$haystack/*%/a%*//*%/php%*/ /*%em%*/starts/*%/em%*/ with /*%php%*//*%a link='\$needle'%*/$needle/*%/a%*//*%/php%*/, /*%php%*/false/*%/php%*/ otherwise.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$haystack' type='string'%*/
			Source string to check.
		/*%/docs_param%*/
		/*%docs_param name='\$needle' type='string'%*/
			String to look for at the start of /*%a link='\$haystack'%*/$haystack/*%/a%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_string_starts_with($haystack,$needle)
{
	return strpos($haystack,$needle) === 0;
}


/*%$function = 'fn_string_ends_with'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='boolean'
	%*/
	Returns /*%php%*/true/*%/php%*/ if /*%php%*//*%a link='\$haystack'%*/$haystack/*%/a%*//*%/php%*/ /*%em%*/ends/*%/em%*/ with /*%php%*//*%a link='\$needle'%*/$needle/*%/a%*//*%/php%*/, /*%php%*/false/*%/php%*/ otherwise.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$haystack' type='string'%*/
			Source string to check.
		/*%/docs_param%*/
		/*%docs_param name='\$needle' type='string'%*/
			String to look for at the end of /*%a link='\$haystack'%*/$haystack/*%/a%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_string_ends_with($haystack,$needle)
{
	return strpos($haystack,$needle) === strlen($needle) - 1;
}


/*%$function = 'fn_string_prefix'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Returns /*%a link='\$string'%*/$string/*%/a%*/ prefixed by /*%a link='\$prefix'%*/$prefix/*%/a%*/ if it does not already start with it.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$string' type='string'%*/
			Source string to check.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String to prepend if it is not already present.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_string_prefix($string,$prefix)
{
	if(!fn_string_starts_with($string,$prefix))
		$string = "{$prefix}{$string}";
	return $string;
}


/*%$function = 'fn_string_prefix_array'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns an array with all entries of /*%a link='\$array'%*/$array/*%/a%*/ prefixed by /*%a link='\$prefix'%*/$prefix/*%/a%*/ when the value does not already start with it./*%br%*/
	It is the same as /*%a map="$rel_pkg/fn_string_prefix"%*/fn_string_prefix/*%/a%*/ except it iterates over an array of strings instead of a single string.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$array' type='array'%*/
			Array of strings to check.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String to prepend if it is not already present.
		/*%/docs_param%*/
		/*%docs_param name='\$ignore' type=['string','array','boolean'] default=false%*/
			Keys to ignore./*%br%*//*%br%*/
			When this param is boolean /*%php%*/false/*%/php%*/ no keys are ignored./*%br%*//*%br%*/
			When this param is a string, then any key starting with that value will be ignored./*%br%*//*%br%*/
			When this param is an array of strings, any key present on that array will be ignored.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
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


/*%$function = 'fn_string_unprefix'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Returns the unprefixed (removed from position 0) version of the source string.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='string'%*/
			String to check.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String to remove if it is present.
		/*%/docs_param%*/
		/*%docs_param name='\$prefixLength' type='boolean' default=false%*/
			Length of /*%a map=$currentMap|cat:'\$prefx'%*/$prefix/*%/a%*/, if /*%php%*/false/*%/php%*/ then it is calculated on demand./*%br%*/
			This param is useful when running the function inside a loop (for instance internally on /*%a map="$rel_pkg/fn_string_unprefix_array"%*/fn_string_unprefix_array/*%/a%*/, so it does not calculate the length of the same prefix multiple times).
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_string_unprefix($source,$prefix,$prefixLength=false)
{
	if($prefixLength === false) $prefixLength = strlen($prefix);
	if(fn_string_starts_with($source,$prefix))
		$source = substr($source,$prefixLength);
	return $source;
}


/*%$function = 'fn_string_unprefix_array'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns an array with all entries of /*%a link='\$array'%*/$array/*%/a%*/ unprefixed ofy /*%a link='\$prefix'%*/$prefix/*%/a%*/ when the value does start with it./*%br%*/
	It is the same as /*%a map="$rel_pkg/fn_string_uprefix"%*/fn_string_uprefix/*%/a%*/ except it iterates over an array of strings instead of a single string.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$array' type='array'%*/
			Array of strings to check.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String to remove if it is present.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_string_unprefix_array($array,$prefix)
{
	$prefixLength = strlen($prefix);
	foreach($array as &$string)
		$string = fn_string_unprefix($string,$prefix,$prefixLength);
	return $array;
}


/*%$function = 'fn_string_serialize'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Returns the serialized version of /*%a link='\$value'%*/$value/*%/a%*/./*%br%*/
	It internally uses, but difers from, PHP's /*%a href='https://www.php.net/manual/en/function.serialize.php'%*/serialize/*%/a%*/ in the fact that it will by default also base64 encode the serialized string, to avoid problems while storing the string somewhere else (like a SQL table)./*%br%*/
	/*%docs_params type='function' %*/
		/*%docs_param name='\$value' type='mixed'%*/
			Value to serialize.
		/*%/docs_param%*/
		/*%docs_param name='\$base64Encode' type='boolean' default=true%*/
			Wether to base64 encode (or not) the serialized value./*%br%*/
			Using /*%php%*/false/*%/php%*/ will convert this function in nothing but a wrapper of /*%php%*/serialize($value)/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_string_serialize($value,$base64Encode=true)
{
	if($base64Encode) return base64_encode(serialize($value));
	else return serialize($value);
}


/*%$function = 'fn_string_unserialize'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	Returns the userialized version of /*%a link='\$value'%*/$value/*%/a%*/./*%br%*/
	It internally uses, but difers from, PHP's /*%a href='https://www.php.net/manual/en/function.unserialize.php'%*/unserialize/*%/a%*/ in the fact that it will by default also base64 decode the unserialized string, to avoid problems while storing the string somewhere else (like a SQL table)./*%br%*/
	/*%docs_params type='function' %*/
		/*%docs_param name='\$value' type='mixed'%*/
			Value to unserialize.
		/*%/docs_param%*/
		/*%docs_param name='\$base64Decode' type='boolean' default=true%*/
			Wether to base64 decode (or not) the unserialized value./*%br%*/
			Using /*%php%*/false/*%/php%*/ will convert this function in nothing but a wrapper of /*%php%*/unserialize($value)/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_string_unserialize($value,$base64Decode=true)
{
	if($base64Decode) return unserialize(base64_decode($value));
	else return unserialize($value);
}


/*%$function = 'fn_string_slug'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Returns the URL slug version of the provided string.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$str' type='string'%*/
			String to convert to slug
		/*%/docs_param%*/
		/*%docs_param name='\$lang' type=['boolean','string'] default=false%*/
			If this is a string (non boolean /*%php%*/false/*%/php%*/) then it checks if it is contained in a list of special languages (it assumes /*%php%*/$lang/*%/php%*/ is a language code), and if that is the case runs the conversion through a different regex with different modifiers (/mu).
		/*%/docs_param%*/
		/*%docs_param name='\$replace' type='array' default=[]%*/
			Array of strings to be removed from the slug./*%br%*/
			Actually these values get replaced with a blank space, which later gets replaced with a /*%php%*/-/*%/php%*/, effectivelly removing these strings.
		/*%/docs_param%*/
		/*%docs_param name='\$delimiter' type='string' default='-'%*/
			Glue string to join the parts of the slug.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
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


/*%$function = 'fn_string_template'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Replaces all template variables (if any) with the corresponding values./*%br%*/
	The format used is /*%php%*/'#{var-name}'/*%/php%*/.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$tpl' type='string'%*/
			Template string.
		/*%/docs_param%*/
		/*%docs_param name='\$data' type='array' default=[]%*/
			Array of values/variables to replace on the template.
		/*%/docs_param%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Array of configurations for the function./*%br%*/
			Available options:
			/*%docs_params%*/
				/*%docs_param name='debug' type='boolean' default=false%*/
					Wether to output debug information.
				/*%/docs_param%*/
				/*%docs_param name='merge_config' type='boolean' default=false%*/
					Wether to merge the current config with /*%a map=$currentMap|cat:'/\$data'%*/$data/*%/a%*/.
				/*%/docs_param%*/
				/*%docs_param name='var_get' type='string' default='auto'%*/
					Method used to get values from /*%a map=$currentMap|cat:'/\$data'%*/$data/*%/a%*/./*%br%*/
					/*%docs_params%*/
						/*%docs_param name='static'%*/
							Will try to fetch the value directly from /*%a map=$currentMap|cat:'/\$data'%*/$data/*%/a%*/ using the variable name, like /*%php%*/$data[$varName]/*%/php%*/.
						/*%/docs_param%*/
						/*%docs_param name='dictionary'%*/
							Will try to fetch the value from /*%a map=$currentMap|cat:'/\$data'%*/$data/*%/a%*/ using the variable name as a dictionary selector, like /*%php%*/__arrg($varName,$data)/*%/php%*/./*%br%*/
							This method uses /*%a map='core/Array/__arrg'%*/__arrg/*%/a%*/, a wrapper of /*%a map='core/Array/fn_array_get'%*/fn_array_get/*%/a%*/.
						/*%/docs_param%*/
						/*%docs_param name='auto'%*/
							Will try to automatically detect which method to use./*%br%*/
							/*%em%*/This is the default behavior/*%/em%*/.
						/*%/docs_param%*/
					/*%/docs_params%*/
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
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


/*%$function = '__uppr'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Helper function, returns /*%php%*/mb_strtoupper($str,'UTF-8')/*%/php%*/.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$str' type='string'%*/
			Value to uppercase.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function __uppr($str) { return mb_strtoupper($str,'UTF-8'); }


/*%$function = '__lwr'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Helper function, returns /*%php%*/mb_strtolower($str,'UTF-8')/*%/php%*/.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$str' type='string'%*/
			Value to lowercase.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function __lwr($str) { return mb_strtolower($str,'UTF-8'); }

?>