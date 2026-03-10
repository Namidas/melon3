<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */



define('_ARRAY_DEFAULT_CONFIG_',Array(
	'force_array_selector' => true,
	'selector_glue' => '.'
));



define('_ARRAY_UNSET_VALS_FALSE_','_ARRAY_UNSET_VALS_FALSE_DEFAULT_');

define('_ARRAY_NOT_SET_','_ARRAY_NOT_SET_DEFAULT_');


function fn_array_filter_trim($source,$filterNull=true)
{
	$debug = false;
	if($debug) __vdump("FILTER TRIM SOURCE",$source);
	return array_filter($source,function($it) { 
		if(!is_string($it))
		{
			if($it === null) return $filterNull ? false : true;
			else return true;
		}
		return trim($it) !== '';  });
}


function fn_array_map_keys($source,$baseMap='')
{
	$currentMap = trim($baseMap) !== '' ? "{$baseMap}." : '';
	$maps = [];
	$sourceKeys = array_keys($source);
	if(!empty($sourceKeys))
		foreach($sourceKeys as $i => $k)
		{
			$v = $source[$k];
			$map = "{$currentMap}{$k}";
			$maps[] = $map;
			if(gettype($v) === 'array')
				$maps = array_merge($maps,fn_array_map_keys($v,$map));
		}
	return $maps;
}

function fn_array_map_keys_with($source,$callback,$baseMap='')
{
	if(trim($baseMap) !== '')
	{
		$currentLVL = count(explode('.',$baseMap));
		$currentMap = "{$baseMap}.";
	}
	else
	{
		$currentMap = '';
		$currentLVL = 0;
	}
	
	$maps = [];
	$sourceKeys = array_keys($source);
	
	if(!empty($sourceKeys))
		foreach($sourceKeys as $i => $k)
		{
			$v = $source[$k];
			$map = "{$currentMap}{$k}";
			list($addMap,$recursive) = call_user_func_array($callback,[$map,$k,$v,$currentLVL+1]);
			//__vdump("para $map",$addMap,$recursive);
			if($addMap) $maps[] = $map;
			if(gettype($v) === 'array' && $recursive)
				$maps = array_merge($maps,fn_array_map_keys_with($v,$callback,$map));
		}
	return $maps;
}


function fn_array_from_selectors()
{
	$output = Array();
	$args = func_get_args();
	if(!empty($args)) foreach($args as $arg)
		foreach($arg as $k => $v)
			fn_array_set($k,$v,$output);
	return $output;
}


function fn_array_to_vars()
{
	$output = Array();
	$args = func_get_args();
	$aq = func_num_args();
	
	$forceArraySelector = Config::getD('core.Array.force_array_selector',_ARRAY_DEFAULT_CONFIG_['force_array_selector']);
	if($aq >= 3)
		if(is_bool($args[$aq-1]))
		{
			$forceArraySelector = array_pop($args);
			$aq--;
		}
		
	$glue = false;
	if($aq >= 2)
		if(is_string($args[$aq-1]))
		{
			$glue = array_pop($args);
			$aq--;
		}
	$glue = fn_array_selector_glue($glue);
	
	
	if($aq) foreach($args as $arg)
	{
		foreach($arg as $k => $v)
		{
			$hasGlue = strpos($k,$glue) !== false;
			if($forceArraySelector === true && $hasGlue === true)
				//$selector = explode($glue,$k);
				$selector = [$k];
			else $selector = $k;
			if(!is_array($v)) $output[] = Array('selector' => $selector , 'value' => $v);
			else
			{
				$vars = fn_array_to_vars($v,$glue,$forceArraySelector);
				foreach($vars as &$entry)
					$entry['selector'] = array_merge(
						is_array($selector) ? $selector : [],
						is_array($entry['selector']) ? $entry['selector'] : [$entry['selector']]
					);
				unset($entry);
				$output = array_merge($output,$vars);
			}
		}
	}
	return $output;
}


function fn_array_from_vars()
{
	$output = Array();
	$args = func_get_args();
	$aq = func_num_args();
	
	$glue = false;
	if($aq >= 2)
		if(is_string($args[$aq-1]))
		{
			$glue = array_pop($args);
			$aq--;
		}
	$glue = fn_array_selector_glue($glue);

	if($aq) 
		foreach($args as $arg) 
			foreach($arg as $var) 
				fn_array_set($var['selector'],$var['selector'],$output,$glue);
	return $output;
}


function fn_array_filter_keys(&$target,$accept=true,$deny=false)
{
	if(($accept === false && $deny === false) || ($accept === true && $deny === false)) return;
	$GLOBALS['_fn_array_filter_keys_temp_accept'] = $accept;
	$GLOBALS['_fn_array_filter_keys_temp_deny'] = $deny;
	$target = array_filter($target,function($key){
		$keep = false;
		$accept = $GLOBALS['_fn_array_filter_keys_temp_accept'];
		$deny = $GLOBALS['_fn_array_filter_keys_temp_deny'];
		
		if($accept !== false)
			if($accept === true) $keep = true;
			elseif(in_array($accept))
				$keep = true;
		
		if($deny !== false)
			if(in_array($key,$deny))
				$keep = false;
			elseif($accept === false)
					$keep = true;
			
		return $keep;
	},ARRAY_FILTER_USE_KEY);
	unset($GLOBALS['_fn_array_filter_keys_temp_accept']);
	unset($GLOBALS['_fn_array_filter_keys_temp_deny']);
}

/*function fn_array_filter_keys(&$array, $keys = array())
{ 
	// If array is empty or not an array at all, don't bother 
	// doing anything else. 
	if(empty($array) || (! is_array($array))) { 
		return false ;
	} 

	// If $keys is a comma-separated list, convert to an array. 
	if(is_string($keys)) { 
		$keys = explode(',', $keys); 
	} 

	// At this point if $keys is not an array, we can't do anything with it. 
	if(! is_array($keys)) { 
		return false; 
	} 

	// array_diff_key() expected an associative array. 
	$assocKeys = array(); 
	foreach($keys as $key) { 
		$assocKeys[$key] = true; 
	} 

	$array = array_diff_key($assocKeys,$array); 
	
	return true;
}*/
	

function fn_array_set($selector,$value,&$target,$glue=false)
{
	list($vars,$vq) = fn_array_selector_parse($selector,$glue);
	if($vq > 1)
	{
		if(!isset($target[$vars[0]])) $target[$vars[0]] = Array();
		if(!is_array($target[$vars[0]])) $target[$vars[0]] = Array($target[$vars[0]]);
		$current = &$target[$vars[0]];
		for($x = 1; $x < $vq - 1; $x++)
		{
			if(!isset($current[$vars[$x]])) $current[$vars[$x]] = Array();
			if(!is_array($current)) $current = Array($current);
			$current = &$current[$vars[$x]];
		}
		$current[$vars[$vq-1]] = $value;
		unset($current);
	}
	else $target[$vars[0]] = $value;
	
	return $value;
}



function __fn_array_merge_recursive()
{
	$args = func_get_args();
	$count = func_num_args();
	
	$output = Array();
	if($count) foreach($args as $array)
	{
		if(!is_array($array))
		{
			$output = $array;
			continue;
		}
		
		if(!empty($array))
		{
			foreach($array as $k => $v) if(is_string($k))
			{
				if(!isset($output[$k])) $output[$k] = $v;
				else $output[$k] = fn_array_merge_recursive($output[$k],$v);
			}
			else $output[] = $v;
		}
	}
	return $output;
}


function fn_array_unset_keys(&$array,$keys,$unsetValue=_ARRAY_UNSET_VALS_FALSE_)
{
	if($unsetValue === _ARRAY_UNSET_VALS_FALSE_)
		$array = array_diff_key($array, array_flip($keys));
	else foreach($array as $key => &$value)
		if(in_array($key,$keys))
			$value = $unsetValue;

	return $array;
}


function fn_array_unset_vals(&$array,$values,$unsetValue=_ARRAY_UNSET_VALS_FALSE_)
{
	if($unsetValue === _ARRAY_UNSET_VALS_FALSE_)
	{
		$GLOBALS['_fn_array_unset_vals_temp_values'] = $values;
		$array = array_filter($array,function($value,$key){
			return !in_array($value,$GLOBALS['_fn_array_unset_vals_temp_values']);
		},ARRAY_FILTER_USE_BOTH);
		unset($GLOBALS['_fn_array_unset_vals_temp_values']);
	}
	else foreach($array as $key => &$value)
		if(in_array($value,$values))
			$value = $unsetValue;
}


function fn_array_unset($selector,&$target,$glue=false,$unsetValue=_ARRAY_UNSET_VALS_FALSE_/*,$offset=false*/)
{
	/*if($unsetValue === _ARRAY_UNSET_VALS_FALSE_)
		$array = array_diff_key($array, array_flip($keys));
	else foreach($array as $key => &$value)
		if(in_array($key,$keys))
			$value = $unsetValue;*/
	
	if($unsetValue !== _ARRAY_UNSET_VALS_FALSE_)
	{
		if(__arri($selector,$target))
			return __arrs($selector,$target,$unsetValue);
		else return null;
	}
	
	list($arrayVars,$varCount) = fn_array_selector_parse($selector,$glue);
	
	/*if($offset !== false)
	{
		$varCount = count($arrayVars);
		if($varCount - abs($offset) <= 0) $offset = 0;
		if($offset) array_splice($arrayVars,$offset);
		$varCount = count($arrayVars);
	}*/
	
	if($varCount)
	{
		if(!isset($target[$arrayVars[0]])) return null;
		$val = &$target[$arrayVars[0]];
		
		if($varCount === 1)
		{
			unset($target[$arrayVars[0]]);
			return $val;
		}
		
		for($x=1;$x<$varCount;$x++)
		{
			if(!isset($val[$arrayVars[$x]])) return null;
			else
			{
				if($x === $varCount - 1)
				{
					$temp = $val[$arrayVars[$x]];
					unset($val[$arrayVars[$x]]);
					$val = $temp;
				}
				else $val = &$val[$arrayVars[$x]];
			}
		}
		return $val;
	}
	return null;
}

function fn_array_unsets($selectors,&$target,$glue=false,$unsetValue=_ARRAY_UNSET_VALS_FALSE_/*,$offset=false*/)
{
	$res = [];
	foreach($selectors as $selector)
		$res[] = fn_array_unset($selector,$target,$glue,$unsetValue/*,$offset*/);
	return $res;
}


function fn_array_isset($selector,$array)
{
	return __arrg($selector,$array,_ARRAY_NOT_SET_) !== _ARRAY_NOT_SET_;
}


function fn_array_remove_key_prefix(&$target,$prefix)
{
	/*$keys = array_keys($array);
	$values = array_values($array);
	$prefixLength = strlen($prefix);
	foreach($keys as &$key)
		$key = fn_string_unprefix($key,$prefix,$prefixLength);
		//if(strpos($key,$prefix) === 0)
			//$key = substr($key,strlen($prefix));

	$array = array_combine($keys,$values);
	return $array;*/
	$target = array_combine(
		fn_string_unprefix_array(array_keys($target),$prefix),
		array_values($target)
	);
	
	return $target;
}


function fn_array_remove_key_prefix_ret($source,$prefix)
{
	return fn_array_remove_key_prefix($source,$prefix);
}


function fn_array_append_key_prefix(&$target,$prefix)
{
	$keys = array_keys($target);
	$values = array_values($target);
	foreach($keys as &$key)
		if(strpos($key,$prefix) !== 0)
			$key = "{$prefix}{$key}";

	$target = array_combine($keys,$values);
	return $target;
}


function fn_array_prepend_value(&$target,$prefix)
{
	$keys = array_keys($target);
	$values = array_values($target);
	foreach($values as &$value)
		if(is_string($value))
			if(strpos($value,$prefix) !== 0)
				$value = "{$prefix}{$value}";

	$target = array_combine($keys,$values);
	return $target;
}

/*
	set array keys from a nested (or not) value using a selector
*/
//static function setKeyFromValue($array,$selector) { return NArray::setKeysFromValue($array,$selector); }
function fn_array_set_keys_from_value($array,$selector)
{
	$final = Array();
	$ind = 0;
	if(!empty($array)) foreach($array as $it)
	{
		$keyVal = __arrg($selector,$it,null);
		if($keyVal === null)
		{
			$ind++;
			$keyVal = "missing-value-for-key-{$ind}";
		}
		$final[$keyVal] = $it;
	}
	return $final;
}


function fn_array_get($selector,$source,$defaultValue=null/*,$offset=false*//*,$asArray=false*/,$glue=false)
{
	//__vdump("-- inicio __arrg",$selector);
	list($arrayVars,$varCount,$glue) = fn_array_selector_parse($selector,$glue);
	
	/*if($offset !== false)
	{
		$varCount = count($arrayVars);
		if($varCount - abs($offset) <= 0) $offset = 0;
		if($offset) array_splice($arrayVars,$offset);
	}
	$varCount = count($arrayVars);*/
	
	if($varCount)
	{
		$base = @$source[$arrayVars[0]];
		$val = $base === null ? $defaultValue : $base;
		
		if($base === null || $varCount == 1)
			//if($asArray && !is_array($val)) return !$offset ? $source : Array($var => $val);
			/*if($asArray && !is_array($val)) return $source;
			else*/ return $val;

		
		for($x=1;$x<$varCount;$x++)
		{
			
			if(!isset($val[$arrayVars[$x]])) return $defaultValue;
			else $val = $val[$arrayVars[$x]];
		}
		
		//if($asArray && !is_array($val)) $val = $source;
		return $val;
	}
	return $defaultValue;
}


function fn_array_selector_parse($selector,$glue=false)
{
	$glue = fn_array_selector_glue($glue);
	$final = is_array($selector) ? $selector : explode($glue,$selector);
	return Array(
		$final,
		count($final),
		$glue
	);
}


function fn_array_selector_glue($glue=false)
{
	$base = Config::get('core',null);
	if($base === null) $base = _ARRAY_DEFAULT_CONFIG_;
	elseif(isset($base['Array'])) $base = $base['Array'];
	else $base = _ARRAY_DEFAULT_CONFIG_;
	return $glue === false ? $base['selector_glue'] : $glue;
}



/*aliases*/
function __arrg() { return call_user_func_array('fn_array_get',func_get_args()); }

function __arrs($var,$value,&$target) { return fn_array_set($var,$value,$target); }

function __arri() { return call_user_func_array('fn_array_isset',func_get_args()); }

function __arru($selector,&$target,$glue=false,$unsetValue=_ARRAY_UNSET_VALS_FALSE_/*,$offset=false*/)
{ return fn_array_unset($selector,$target,$glue,$unsetValue/*,$offset=false*/); }

function __arruu() { return call_user_func_array('fn_array_unsets',func_get_args()); }
//function __arrlast(&$from,$asReff=false) { return NArray::getLast($from,$asReff); }


function fn_array_key_exists($required,$source)
{
	/*$success = true;
	$failed = Array();
	$optsString = implode(' ',array_keys($source));
	
	foreach($required as $rule)
	{
		preg_match("/{$rule}/",$optsString,$matches);
		if(empty($matches))
		{
			$success = false;
			$failed[] = $rule;
		}
	}
	return Array(
		$success,
		$failed
	);*/

	$success = true;
	$missing = Array();

	foreach($required as $req)
		if(!array_key_exists($req,$source))
		{
			$success = false;
			$missing[] = $req;
		}

	return Array(
		$success,
		$missing
	);
}


function fn_array_merge()
{
	$args = func_get_args();
	$res = array_shift($args);
	$recursive = is_bool($args[count($args)-1]) ? array_pop($args) : false;
	//$recursive = true;
	
	$debug = false;

	if(!is_iterable($res))
		throw new Exception("--- no es iterable");

	if(empty($args))
		throw new Exception("--- no hay nada que mergear");

	foreach($args as $arrayIndex => $array)
	{
		if(!is_iterable($array))
			throw new Exception("--- no es iterable argumento " . ($arrayIndex+1));

		foreach($array as $key => $value)
		{
			$realValue = is_iterable($value) ? iterator_to_array($value) : $value;
			$isIntKey = is_int($key);
			$exists = isset($res[$key]);
			$iterableSource = $exists ? is_iterable($res[$key]) : false;
			$iterableValue = is_iterable($realValue);
			
			//if $isIntKey then it's a "list" and we should always push
			if($isIntKey)
			{
				$res[] = $realValue;
				continue;
			}

			if(!$exists || !$iterableSource || !$iterableValue || !$recursive)
			{
				$res[$key] = $realValue;
				continue;
			}
			
			//let's do some recursion here...
			$type = gettype($value);
			switch($type)
			{
				case 'object':
					switch(get_class($value))
					{
						case 'ArrayReplace':
							$res[$key] = $realValue;
							break;

						case 'ArrayPrepend':
							$res[$key] = fn_array_merge($realValue,$res[$key],true);
							break;
					}
					break;
					
				default:
					$res[$key] = fn_array_merge($res[$key],$realValue,true);
					break;
			}
		}
	}
	
	return $res;
}


function fn_array_merge_recursive()
{
	return call_user_func_array('fn_array_merge',array_merge(func_get_args(),[true]));
}


class ArrayReplace extends ArrayIterator
{
}

class ArrayPrepend extends ArrayIterator
{
}

?>