<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Variable print, output and encode related functions.
/*%/docs%*/


/*%$function = 'fn_std_array'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='object'
	%*/
	Returns the given base array as /*%php%*/(object)$base/*%/php%*/.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$base' type='array' default=[]%*/
			Value to encode.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_std_array($base=Array())
{
	return (object)$base;
}
	
	
/*%$function = 'fn_std_set'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='object'
	%*/
	Sets a value by key on target object.
	/*%docs_params type='function' %*/
		/*%docs_param name='&\$target' type='object'%*/
			Target object to set value on.
		/*%/docs_param%*/
		/*%docs_param name='\$key' type='string'%*/
			Member/key to set on target object.
		/*%/docs_param%*/
		/*%docs_param name='\$value' type='mixed'%*/
			Value to set.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%info%*/Internally does /*%php%*/$target->{$key} = $value;/*%/php%*/./*%/info%*/
/*%/docs%*/
function fn_std_set(&$target,$key,$value)
{
	$target->{$key} = $value;
}

/*%$function = 'fn_print_var'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Gets the string representation of the given source with the format specified by /*%php%*/$opts/*%/php%*/.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='mixed'%*/
			Value to encode.
		/*%/docs_param%*/
		/*%docs_param name='\$opts' type='array' default=[]%*/
			Options for the function, by default:
			/*%docs_params%*/
				/*%docs_param name='open_object' type='string' default='{'%*/
					String to mark down objects opening.
				/*%/docs_param%*/
				/*%docs_param name='close_object' type='string' default='}'%*/
					String to mark down objects closing.
				/*%/docs_param%*/
				/*%docs_param name='open_array' type='string' default='['%*/
					String to mark down arrays opening.
				/*%/docs_param%*/
				/*%docs_param name='close_array' type='string' default=']'%*/
					String to mark down arrays closing.
				/*%/docs_param%*/
				/*%docs_param name='pair_separator' type='string' default=': '%*/
					String to separate the pair key/value (array, object).
				/*%/docs_param%*/
				/*%docs_param name='separator' type='string' default=','%*/
					String to separate the different pairs (array, object).
				/*%/docs_param%*/
				/*%docs_param name='separator_last' type='boolean' default=false%*/
					Wether or not to append a trailing lone separator after the last pair.
				/*%/docs_param%*/
				/*%docs_param name='nest_base' type='boolean' default=true%*/
					Wether to ignore or not the source as nested.
				/*%/docs_param%*/
				
				/*%docs_param name='wrap_key' type='string' default="'"%*/
					String used to wrap pair keys.
				/*%/docs_param%*/
				/*%docs_param name='key_pre' type='string' default=''%*/
					String to prepend to pair keys.
				/*%/docs_param%*/
				/*%docs_param name='key_post' type='string' default=''%*/
					String to append to pair keys.
				/*%/docs_param%*/
				
				/*%docs_param name='pretty' type='boolean'%*/
					Wether to 'pretty print' results or not, by default this value is /*%php%*/!_PRODUCTION_/*%/php%*/.
				/*%/docs_param%*/
				/*%docs_param name='pretty_line_break' type='string' default="\ n"%*/
					String to use as line breaks (when 'pretty printing').
				/*%/docs_param%*/
				/*%docs_param name='pretty_tab' type='string' default=' '%*/
					String to use as depth indentation, usually (and by default) a single tab character.
				/*%/docs_param%*/
				/*%docs_param name='default_handler' type='callable' default='json_encode'%*/
					Any callable (string function name, function, etc) to handle value printing when it is not a special type (mainly, /*%a map='core/LiteralOutput/LiteralOutput'%*/LiteralOutput/*%/a%*/)./*%br%*/
					In most cases /*%php%*/json_encode/*%/php%*/ does the trick (and is the default handler).
				/*%/docs_param%*/
				/*%docs_param name='default_handler_args' type='array' default=[]%*/
					Additional arguments to pass down to the default handler.
				/*%/docs_param%*/
				
				
				/*%docs_param name='pretty_current_depth' type='int' default=512%*/
					Internal value holding parser current depth.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_examples%*/
		/*%docs_example title='Using fn_print_var to represent an array as a list of PHP variables'%*/
			/*%docs_example_src%*/$data = Array(
	'foo' => 'some-value',
	'hello' => 'world',
	'some' => Array(
		'nested' => 'value',
	)
);
		
fn_print_var($data,Array(
	//output 'anything nesteable' as variables as well (don't wrap nesting)...
	'open_object' => '',
	'close_object' => '',
	'open_array' => '',
	'close_array' => '',
	
	//separate as $variable = 'value'
	'pair_separator' => ' = ',
	
	//add the finishing semicolon after each variable
	'separator' => ';',
	
	//don't nest our base array...
	'nest_base' => false,
	
	//make sure we get the closing semicolon on the last variable
	'separate_last' => true,
	
	//don't wrap keys (because they are variables now)
	'wrap_key' => '',
	//but prepend a $ as PHP uses for variables...
	'key_pre' => '$',
	
	'pretty' => true
));/*%/docs_example_src%*/

	Would output...

	/*%docs_example_src%*/$foo = 'some-value';
$hello = 'world';
$some_nested = 'value';/*%/docs_example_src%*/
		/*%/docs_example%*/
		
		/*%todo%*/en realidad el codigo del ejemplo de arriba no funciona bien y habría que tocar un poco la funcion para esto/*%/todo%*/
	/*%/docs_examples%*/
/*%/docs%*/
function fn_print_var($source,$opts=Array())
{
	//__vdump("***print var");
	$opts = array_merge(Array(
		//these are default JSON configs
		'open_object' => '{',
		'close_object' => '}',
		'open_array' => '[',
		'close_array' => ']',
		'pair_separator' => ': ',
		'separator' => ',',
		'separate_last' => false,
		'nest_base' => true,
		
		'pretty' => !_PRODUCTION_,
		'pretty_line_break' => "\n",
		'pretty_tab' => '	',
		'pretty_current_depth' => false,
		
		'default_handler' => 'json_encode',
		'default_handler_args' => Array(),
		
		
		'wrap_key' => "'",
		'key_pre' => '',
		'key_post' => '',
	),$opts);
	
	$isBase = $opts['pretty_current_depth'] === false;
	if($isBase) $opts['pretty_current_depth'] = 513;
	
	$depthTab = '';
	$baseTab = $opts['pretty'] ? $opts['pretty_tab'] : '';
	$lineBreak = $opts['pretty'] ? $opts['pretty_line_break'] : '';
	
	//if(($isBase === true && $opts['nest_base'] === true) || !$isBase)
	//if($opts['pretty_current_depth'] !== 512)
		for($x = 0; $x < 512 - $opts['pretty_current_depth']; $x++) $depthTab .= $baseTab;
	
	$result = '';
	
	switch(gettype($source))
	{
		/*case 'boolean':
		case 'integer':
		case 'double':
		case 'string':
		case 'resource':
		case 'NULL':
		case 'unknown type':*/
			
		case 'array':
			$keys = array_keys($source);
			$keysCount = count($keys);
			$isObject = false;
			
			//$result = '';
			//if($depth < 512) $result .= "{$lineBreak}{$baseTab}{$depthTab}";
			
			foreach($keys as $k) if(gettype($k) === 'string') $isObject = true;
			$enclose = ($isBase === true && $opts['nest_base'] === true) || !$isBase;
			
			if($enclose)
			{
				if($isObject) $result .= "{$baseTab}{$depthTab}{$opts['open_object']}";
				//else $result .= "{$baseTab}{$depthTab}{$opts['open_array']}";
				else $result .= $opts['open_array'];
				$result .= $lineBreak;
			}
			
			$index = 0;
			foreach($source as $key => $value)
			{
				if($isObject) $result .= "{$baseTab}{$depthTab}{$opts['wrap_key']}{$opts['key_pre']}{$key}{$opts['key_post']}{$opts['wrap_key']}{$opts['pair_separator']}" . fn_print_var($value,array_merge($opts,Array('pretty_current_depth' => $opts['pretty_current_depth'] - 1)));
				else $result .= fn_print_var($value,array_merge($opts,Array('pretty_current_depth' => $opts['pretty_current_depth'] - 1)));
				if($index < $keysCount-1 || $opts['separate_last'] === true) $result .= "{$opts['separator']}{$lineBreak}";
				$index++;
			}
			
			if($enclose)
			{
				if($isObject) $result .= $opts['close_object'];
				else $result .= $opts['close_array'];
			}
			
			break;
			
		case 'object':
			switch(get_class($source))
			{
				case 'LiteralOutput':
					$result = $source->text;
					break;
				default:
					$result = call_user_func_array($opts['default_handler'],array_merge(Array($source),$opts['default_handler_args']));
					break;
			}
			break;
			
		case 'string':
			$result = "'{$source}'";
			break;
		
		default:
			$result = call_user_func_array($opts['default_handler'],array_merge(Array($source),$opts['default_handler_args']));
			break;
	}
	return $result;
}


/*%$function = 'fn_json_encode'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Pre-configured for JSON format wrapper function of /*%a map=$rel_pkg|cat:'/fn_print_var'%*/fn_print_var/*%/a%*/./*%br%*/
	This function works like /*%php%*/json_encode/*%/php%*/ except compatible with /*%a map='core/LiteralOutput/LiteralOutput'%*/LiteralOutput/*%/a%*/.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='mixed'%*/
			Value to encode.
		/*%/docs_param%*/
		/*%docs_param name='\$flags' type='int' default=0%*/
			Bitmask flags, see /*%a href='https://www.php.net/manual/en/function.json-encode.php'%*/PHP docs/*%/a%*/ for more details.
		/*%/docs_param%*/
		/*%docs_param name='\$depth' type='int' default=512%*/
			Max depth, see /*%a href='https://www.php.net/manual/en/function.json-encode.php'%*/PHP docs/*%/a%*/ for more details.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	Internally it uses /*%a map=$rel_pkg|cat:'/fn_print_var'%*/fn_print_var/*%/a%*/ and all it does is pass down additional args since /*%a map=$rel_pkg|cat:'/fn_print_var'%*/fn_print_var/*%/a%*/ is by default pre-configured to work with JSON):
	
	/*%php class='solo'%*/fn_print_var($source,['default_handler_args' => [$flags,$depth]])/*%/php%*/
/*%/docs%*/
function fn_json_encode($source,$flags = 0,$depth = 512)
{
	return fn_print_var($source,['default_handler_args' => [$flags,$depth]]);
}


/*%$function = 'fn_var_export'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Pre-configured for PHP code format wrapper function of /*%a map=$rel_pkg|cat:'/fn_print_var'%*/fn_print_var/*%/a%*/./*%br%*/
	This function works like /*%php%*/var_print/*%/php%*/ except compatible with /*%a map='core/LiteralOutput/LiteralOutput'%*/LiteralOutput/*%/a%*/.
	/*%docs_params type='function' %*/
		/*%docs_param name='\$source' type='mixed'%*/
			Value to encode.
		/*%/docs_param%*/
		/*%docs_param name='\$return' type='boolean' default=false%*/
			Return or print result, see /*%a href='https://www.php.net/manual/en/function.var-export.php'%*/PHP docs/*%/a%*/ for more details.
		/*%/docs_param%*/
		/*%docs_param name='\$brackets' type='boolean' default=false%*/
			When this value is /*%php%*/true/*%/php%*/ it will use the brackets notation /*%php%*/[ ... ]/*%/php%*/, otherwise it will use /*%php%*/Array( .... )/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='\$extraOptions' type='array' default=[]%*/
			Extra options to pass down to /*%a map=$rel_pkg|cat:'/fn_print_var'%*/fn_print_var/*%/a%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	Internally does:
	
	/*%php class='solo'%*/fn_print_var($source,array_merge(Array(
	'open_object' => $brackets ? '[' : 'Array(',
	'close_object' => $brackets ? ']' : ')',
	'open_array' => $brackets ? '[' : 'Array(',
	'close_array' => $brackets ? ']' : ')',
	'pair_separator' => ' => ',
	'default_handler' => 'var_export',
	'default_handler_args' => [$return]
),$extraOptions))/*%/php%*/
/*%/docs%*/
function fn_var_export($source,$return=false,$brackets=false,$extraOptions=[],$debug=false)
{
	$printConfig = array_merge(Array(
		'open_object' => $brackets ? '[' : 'Array(',
		'close_object' => $brackets ? ']' : ')',
		'open_array' => $brackets ? '[' : 'Array(',
		'close_array' => $brackets ? ']' : ')',
		'pair_separator' => ' => ',
		'default_handler' => 'var_export',
		'default_handler_args' => [true]
	),$extraOptions);
	$res = fn_print_var($source,$printConfig);
	
	if($debug === true)
	{
		__vdump("","","--- fn_var_export debug START",$res);
		die("--- fn_var_export debug END");
	}
	
	if($return === true) return $res;
	echo $res;
}

?>