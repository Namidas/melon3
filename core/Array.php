<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Array related functions, utils and wrappers./*%br%*/
	Home of array-manipulation concepts like /*%em%*/selectors/*%/em%*/ and /*%em%*/vars/*%/em%*/.
	
	/*%docs_section title='Selectors'%*/
		Looking (and working) like CSS class selectors, representation of the map of assoc array keys to follow in order to find a value, joined into a single string usually (and by default) glued by a single dot (/*%php%*/'.'/*%/php%*/)./*%br%*//*%br%*/
		
		For instance, given the following array:
		/*%php class='solo'%*/Array(
	'some' => 'value',
	'nested' => Array(
		'member_1' => true,
		'member_2' => Array(
			'another_nested_level' => false
		)
	)
)/*%/php%*/
		You could access the deepest member /*%php%*/'another_nested_level'/*%/php%*/ using the function /*%php%*/fn_array_get/*%/php%*/ with the selector /*%php%*/'nested.member_2.another_nested_level'/*%/php%*/, like this:
		/*%php class='solo'%*/fn_array_get('nested.member_2.another_nested_level',$source,'some-default-value')/*%/php%*//*%br%*//*%br%*/
		
		Selectors can also be represented as an array of strings (besides a single string) with members being each /*%i%*/step/*%/i%*/ on the map./*%br%*/
		For instance...
		/*%php class='solo'%*///the string selector...
'my.selector'
		
//...is the equal to the array selector..
['my','selector']/*%/php%*/

		This is the only way of properly resolving selectors that include the separator as part of the key itself.
		
		/*%warning%*/
			Be careful when using arrays containing keys using the current separator (usually the /*%php%*/'.'/*%/php%*/ dot)./*%br%*/
			For instance the assoc array key /*%php%*/'my.key'/*%/php%*/ can not be resolved (and is not equal to) the selector /*%php%*/'my.key'/*%/php%*/, you would need to use the array selector /*%php%*/['my.key']/*%/php%*/ instead.
		/*%/warning%*/
		
		Selectors and related functions are quite simple and yet porwerful tools to work with arrays, /*%em%*/and it is also important to notice/*%/em%*/ that most of the related functions also accept default values when the given selector can not be resolved.
		
	/*%/docs_section%*/
	
	/*%docs_section title='Vars'%*/
		Var are another way of representing arrays
		/*%todo%*/documentar bien que son VARS/*%/todo%*/
	/*%/docs_section%*/
/*%/docs%*/

/*%docs
	map="$rel_pkg/configs"
	title='Configuration options'
	%*/
	/*%configs base='core.Array'%*/
		/*%config name='force_array_selector' type='boolean' default=true%*/
			Used by /*%a map=$rel_pkg|cat:'/fn_array_to_vars'%*/fn_array_to_vars/*%/a%*/ to determine if array selectors should be forced.
		/*%/config%*/
		/*%config name='selector_glue' type='string' default='.'%*/
			Glue used to implode/explode selector variables, generally (and by default) a single dot (/*%php%*/'.'/*%/php%*/).
		/*%/config%*/
	/*%/configs%*/
/*%/docs%*/

/*%capture name='constant_definition'%*/
define('_ARRAY_DEFAULT_CONFIG_',Array(
	'force_array_selector' => true,
	'selector_glue' => '.'
));/*%/capture%*/
/*%$constant = '_ARRAY_DEFAULT_CONFIG_'%*/
/*%$currentMap = "$rel_pkg/$constant"%*/
/*%docs
	map=$currentMap
	type='constant'
	%*/
	Default /*%em%*//*%$rel_pkg%*//*%/em%*/ configuration options.
	/*%php class="solo"%*//*%$smarty.capture.constant_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.constant_definition%*/



/*%capture name='constant_definition'%*/
define('_ARRAY_UNSET_VALS_FALSE_','_ARRAY_UNSET_VALS_FALSE_DEFAULT_');/*%/capture%*/
/*%$constant = '_ARRAY_UNSET_VALS_FALSE_'%*/
/*%$currentMap = "$rel_pkg/$constant"%*/
/*%docs
	map=$currentMap
	type='constant'
	%*/
	Used by /*%a map=$rel_pkg|cat:'/fn_array_unset_vals'%*/fn_array_unset_vals/*%/a%*/ (check that function for details).
	/*%php class="solo"%*//*%$smarty.capture.constant_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.constant_definition%*/

/*%capture name='constant_definition'%*/
define('_ARRAY_NOT_SET_','_ARRAY_NOT_SET_DEFAULT_');/*%/capture%*/
/*%$constant = '_ARRAY_NOT_SET_'%*/
/*%$currentMap = "$rel_pkg/$constant"%*/
/*%docs
	map=$currentMap
	type='constant'
	%*/
	Used by getters as /*%em%*//*%i%*/undefined/*%/i%*//*%/em%*/ value.
	/*%php class="solo"%*//*%$smarty.capture.constant_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.constant_definition%*/


/*%$function = 'fn_array_filter_trim'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns a copy of /*%php%*/$source/*%/php%*/ where empty strings (and /*%php%*/null/*%/php%*/ values when /*%php%*/$filterNull/*%/php%*/ is /*%php%*/true/*%/php%*/) have been removed.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$source' type='array'%*/
			Source array to filter.
		/*%/docs_param%*/
		/*%docs_param name='\$filterNull' type='boolean' default=true%*/
			Wether to also filter (or not) null values.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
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


/*%$function = 'fn_array_map_keys'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns an array with all selector maps for all the given members of the source array.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$source' type='array'%*/
			Source array to map selectors from.
		/*%/docs_param%*/
		/*%docs_param name='\$baseMap' type='string' default=''%*/
			Base map to prepend to extracted selectors.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_examples%*/
		/*%docs_example title='Extracting an associative array selectors'%*/
			Given the following source array:
			/*%docs_example_src%*/$source = Array(
	'some' => 'value',
	'nested' => Array(
		'member_1' => true,
		'member_2' => Array(
			'another_nested_level' => false
		)
	)
);/*%/docs_example_src%*/

		/*%docs_example_src%*/fn_array_map_keys($source)/*%/docs_example_src%*/
		
		Would return...
		
		/*%docs_example_src%*/Array(
	'some',
	'nested.member_1',
	'nested.member_2.another_nested_level'
)/*%/docs_example_src%*/

	And...
	
	/*%docs_example_src%*/fn_array_map_keys($source,'base-selector')/*%/docs_example_src%*/
		
		Would return...
		
		/*%docs_example_src%*/Array(
	'base-selector.some',
	'base-selector.nested.member_1',
	'base-selector.nested.member_2.another_nested_level'
)/*%/docs_example_src%*/
		/*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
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

/*%$function = 'fn_array_map_keys_with'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Same as /*%a map=$rel_pkg|cat:'/fn_array_map_keys'%*/fn_array_map_keys/*%/a%*/ but using a callback handler to cycle through elements.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$source' type='array'%*/
			Source array to map selectors from.
		/*%/docs_param%*/
		/*%docs_param name='\$callback' type='callable'%*/
			Any valid callable to handle elements, see /*%a map=$currentMap|cat:'\$callback:details'%*/below/*%/a%*/ for more details.
		/*%/docs_param%*/
		/*%docs_param name='\$baseMap' type='string' default=''%*/
			Base map to prepend to extracted selectors.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_section name='\$callback:details' title='The callback handler'%*/
		This callable recieves the following parameters:
		/*%docs_params%*/
			/*%docs_param name='\$map' type='string'%*/
				Current selector map.
			/*%/docs_param%*/
			/*%docs_param name='\$key' type='string'%*/
				Current source array iterated key.
			/*%/docs_param%*/
			/*%docs_param name='\$value' type='mixed'%*/
				Current source array iterated value.
			/*%/docs_param%*/
			/*%docs_param name='\$depth' type='number'%*/
				Current depth level.
				/*%info%*/
					This value is /*%em%*/1/*%/em%*/ based, that is /*%em%*/the first level of the source array will be /*%b%*/1/*%/b%*/, not /*%b%*/0/*%/b%*//*%/em%*/./*%br%*//*%br%*/
					This value will always be the same as /*%php%*/count(explode('.',$map))/*%/php%*/.
				/*%/info%*/
			/*%/docs_param%*/
		/*%/docs_params%*/
		
		This callback is expected to return an array with two members:
		/*%docs_params%*/
			/*%docs_param name='[0] / \$addMap' type='boolean'%*/
				Wether the current selector should be added to the results or not.
			/*%/docs_param%*/
			/*%docs_param name='[1] / \$recursive' type='boolean'%*/
				Wether the current value should be processed recursively (or not) and added to the results.
			/*%/docs_param%*/
		/*%/docs_params%*/
	/*%/docs_section%*/
	
	/*%docs_examples%*/
		/*%docs_example title='Maping selectors only for boolean values'%*/
			In this example we only want to map selectors to any boolean value.
			/*%docs_example_src%*/$selectors = fn_array_map_keys_with($source,function($map,$key,$value){
	return [
		is_bool($value),
		//make sure we map nested elements/selectors as well...
		true
	];
});/*%/docs_example_src%*/
		/*%/docs_example%*/
		/*%docs_example title='Maping selectors only up to the second nested level'%*/
			/*%docs_example_src%*/$selectors = fn_array_map_keys_with($source,function($map,$key,$value,$depth){
	return [
		//map anything
		true,
		//but only keep recursion if $depth <= 2
		$depth <= 2
	];
});/*%/docs_example_src%*/
		/*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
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


/*%$function = 'fn_array_from_selectors'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Takes an /*%em%*/n/*%/em%*/ amount of param arrays in the format of /*%php%*/selector => value/*%/php%*/ and returns all of them on a single associative array.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='...' type='array'%*/
			/*%em%*/N/*%/em%*/ amount of param arrays in the format of /*%php%*/selector => value/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_examples%*/
		/*%docs_example title='Converting from selectors to associative array'%*/
			Given the following source array of /*%php%*/selector => value/*%/php%*/:
			/*%docs_example_src%*/$source = Array(
	'some' => 'value',
	'nested.member_1' => true,
	'nested.member_2.another_nested_level' => false
)/*%/docs_example_src%*/

			Then, running:
			
			/*%docs_example_src%*/fn_array_from_selectors($source)/*%/docs_example_src%*/
			
			Would return...

			/*%docs_example_src%*/Array(
	'some' => 'value',
	'nested' => Array(
		'member_1' => true,
		'member_2' => Array(
			'another_nested_level' => false
		)
	)
);/*%/docs_example_src%*/
		/*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
function fn_array_from_selectors()
{
	$output = Array();
	$args = func_get_args();
	if(!empty($args)) foreach($args as $arg)
		foreach($arg as $k => $v)
			fn_array_set($k,$v,$output);
	return $output;
}


/*%$function = 'fn_array_to_vars'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns the source arrays merged and converted into /*%em%*/vars/*%/em%*/, which are associative arrays with two members, /*%php%*/'selector'/*%/php%*/ (holding the selector on the original source) and /*%php%*/'value'/*%/php%*/ (holding the actual value).
	/*%docs_params type='function'%*/
		/*%docs_param name='...' type='array'%*/
			/*%em%*/N/*%/em%*/ amount of arrays to be converted to vars.
		/*%/docs_param%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/.
			/*%info%*/This param /*%b%*/must/*%/b%*/ either be the last or penultimate param, right after the source arrays./*%/info%*/
		/*%/docs_param%*/
		/*%docs_param name='\$forceArraySelector' type='boolean' default=true%*/
			This function takes array keys and checks if /*%php%*/$glue/*%/php%*/ is part of it (and internally sets /*%php%*/$hasGlue/*%/php%*/)./*%br%*//*%br%*/
			
			When /*%php%*/$forceArraySelector/*%/php%*/ and /*%php%*/$hasGlue/*%/php%*/ are both /*%php%*/true/*%/php%*/ array selectors in the form of /*%php%*/[$key]/*%/php%*/ will be used on var member /*%php%*/'selector'/*%/php%*/./*%br%*//*%br%*/
			
			Otherwise array /*%php%*/$key/*%/php%*/ is used as-in for var member /*%php%*/'selector'/*%/php%*/.
			
			/*%info%*/This param /*%b%*/must/*%/b%*/ be the last param, right after the /*%php%*/$glue/*%/php%*/ param./*%/info%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%*warning%*/
		Be careful when using arrays containing keys using the current separator (usually the /*%php%*/'.'/*%/php%*/ dot)./*%br%*//*%br%*/
		For instance the assoc array key /*%php%*/'my.key'/*%/php%*/ will be returned untouched but considered a /*%em%*/selector/*%/em%*/, so if you are later on converting that /*%em%*/var/*%/em%*/ back into an assoc array, you would get /*%php%*/'key'/*%/php%*/ nested into /*%php%*/'my'/*%/php%*/ (instead of a single key  /*%php%*/'my.key'/*%/php%*/ like on the original array).
	/*%/warning*%*/
/*%/docs%*/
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


/*%$function = 'fn_array_from_vars'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns the source vars converted into an associative array.
	/*%docs_params type='function'%*/
		/*%docs_param name='...' type='array'%*/
			/*%em%*/N/*%/em%*/ amount of vars arrays to be converted into a single associative array.
		/*%/docs_param%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/.
			/*%info%*/This param /*%b%*/must/*%/b%*/ be the last param, right after the source arrays./*%/info%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%*warning%*/
		Be careful when using arrays containing keys using the current separator (usually the /*%php%*/'.'/*%/php%*/ dot)./*%br%*//*%br%*/
		For instance the assoc array key /*%php%*/'my.key'/*%/php%*/ will be returned untouched but considered a /*%em%*/selector/*%/em%*/, so if you are later on converting that /*%em%*/var/*%/em%*/ back into an assoc array, you would get /*%php%*/'key'/*%/php%*/ nested into /*%php%*/'my'/*%/php%*/ (instead of a single key  /*%php%*/'my.key'/*%/php%*/ like on the original array).
	/*%/warning*%*/
/*%/docs%*/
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


/*%$function = 'fn_array_filter_keys'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	Filters given keys (/*%php%*/$accept/*%/php%*/ / /*%php%*/$deny/*%/php%*/) on target array.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$target' type='array'%*/
			Target array to filter.
		/*%/docs_param%*/
		/*%docs_param name='\$accept' type=['array','boolean'] default=true%*/
			Array of keys to accept while filtering./*%br%*//*%br%*/
			
			When /*%php%*/true/*%/php%*/ (by default) all elements will pass the filter./*%br%*//*%br%*/
			
			When /*%php%*/false/*%/php%*/ filtered elements will depend on the value of /*%php%*/$deny/*%/php%*/ (see /*%a map=$currentMap|cat:'/\$deny'%*/below/*%/a%*/).
		/*%/docs_param%*/
		/*%docs_param name='\$deny' type=['array','boolean'] default=false%*/
			Array of keys to deny while filtering./*%br%*//*%br%*/
			
			When /*%php%*/false/*%/php%*/ (by default) it denies nothing.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%info%*/When /*%php%*/$accept === true && $deny === false/*%/php%*/ (default param values), or  /*%php%*/$accept === false && $deny === false/*%/php%*/: this function does nothing./*%/info%*/
/*%/docs%*/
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
	

/*%$function = 'fn_array_set'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	Sets a value on target array using a selector.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$selector' type=['array','string']%*/
			Valid selector to set the new value.
		/*%/docs_param%*/
		/*%docs_param name='\$value' type='mixed'%*/
			Value to be set.
		/*%/docs_param%*/
		/*%docs_param name='&\$target' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	This function modifies /*%php%*/&$target/*%/php%*/ and returns /*%php%*/$value/*%/php%*/.
/*%/docs%*/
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



/*%$function = '__fn_array_merge_recursive'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	/*%todo%*/creeeeeeeeeeo que __fn_array_merge_recursive no tiene diferencia del default array_merge_recursive/*%/todo%*/
/*%/docs%*/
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


/*%$function = 'fn_array_unset_keys'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Remove the given keys on target or (un)set them to /*%php%*/$unsetValue/*%/php%*/./*%br%*//*%br%*/
	This function /*%em%*/modifies and returns/*%/em%*/ the source array.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$array' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$keys' type='array'%*/
			Array of keys to be removed from the target array.
		/*%/docs_param%*/
		/*%docs_param name='\$unsetValue' type='mixed' default=loutput('_ARRAY_UNSET_VALS_FALSE_')%*/
			When this param has value constant /*%php%*/_ARRAY_UNSET_VALS_FALSE_/*%/php%*/ (by default) keys are filtered/removed from target, otherwise keys are set to this value.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%info%*/Technically speaking, this function does not destroy variables (like /*%a href='https://www.php.net/manual/en/function.unset.php'%*/PHP unset/*%/a%*/ does), if /*%php%*/$unsetValue === _ARRAY_UNSET_VALS_FALSE_/*%/php%*/ it rather filters-out the given keys and resets them to a different value otherwise./*%/info%*/
/*%/docs%*/
function fn_array_unset_keys(&$array,$keys,$unsetValue=_ARRAY_UNSET_VALS_FALSE_)
{
	if($unsetValue === _ARRAY_UNSET_VALS_FALSE_)
		$array = array_diff_key($array, array_flip($keys));
	else foreach($array as $key => &$value)
		if(in_array($key,$keys))
			$value = $unsetValue;

	return $array;
}


/*%$function = 'fn_array_unset_vals'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	Remove the given values on target.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$array' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$values' type='array'%*/
			Array of values to be removed from the target array.
		/*%/docs_param%*/
		/*%docs_param name='\$unsetValue' type='mixed' default=loutput('_ARRAY_UNSET_VALS_FALSE_')%*/
			When this param has value constant /*%php%*/_ARRAY_UNSET_VALS_FALSE_/*%/php%*/ (by default) values are filtered/removed from target, otherwise values are set to this value.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%info%*/Technically speaking, this function does not destroy variables (like /*%a href='https://www.php.net/manual/en/function.unset.php'%*/PHP unset/*%/a%*/ does), if /*%php%*/$unsetValue === _ARRAY_UNSET_VALS_FALSE_/*%/php%*/ it rather filters-out the given values and resets them to a different value otherwise./*%/info%*/
/*%/docs%*/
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


/*%$function = 'fn_array_unset'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	Remove the given selector on target array or reset it to /*%php%*/$unsetValue/*%/php%*/./*%br%*//*%br%*/
	
	Returns /*%php%*/null/*%/php%*/ if the selector cannot be resolved, the removed value (or /*%php%*/$unsetValue/*%/php%*/ when in use) otherwise.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$selector' type=['array','string']%*/
			Valid selector to remove from target.
		/*%/docs_param%*/
		/*%docs_param name='&\$target' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='\$unsetValue' type='mixed' default=loutput('_ARRAY_UNSET_VALS_FALSE_')%*/
			When this param has value constant /*%php%*/_ARRAY_UNSET_VALS_FALSE_/*%/php%*/ (by default) keys are filtered/removed from target, otherwise keys are set to this value.
		/*%/docs_param%*/
		/*%*docs_param name='\$offset' type=['number','boolean'] default=false%*/
			Offset of variables on selector.
		/*%/docs_param*%*/
	/*%/docs_params%*/
	
	/*%info%*/This function destroys variables (using /*%a href='https://www.php.net/manual/en/function.unset.php'%*/PHP unset/*%/a%*/) when /*%php%*/$unsetValue === _ARRAY_UNSET_VALS_FALSE_/*%/php%*/ (by default), and resets them to a different value otherwise./*%/info%*/
/*%/docs%*/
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

/*%$function = 'fn_array_unsets'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Remove the given selectors on target array or reset it to /*%php%*/$unsetValue/*%/php%*/./*%br%*//*%br%*/
	
	Returns an array with a return value for each selector, with values /*%php%*/null/*%/php%*/ if the selector cannot be resolved, the removed value (or /*%php%*/$unsetValue/*%/php%*/ when in use) otherwise.
	
	/*%info%*/This function is actually just a wrapper of /*%a map=$rel_pkg|cat:'/fn_array_unset'%*/fn_array_unset/*%/a%*/ that iterates over a list of selectors (instead of using a single one)./*%/info%*/
	/*%docs_params type='function'%*/
		/*%docs_param name='\$selectors' type='array'%*/
			List of valid selectors to remove from target.
		/*%/docs_param%*/
		/*%docs_param name='&\$target' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='\$unsetValue' type='mixed' default=loutput('_ARRAY_UNSET_VALS_FALSE_')%*/
			When this param has value constant /*%php%*/_ARRAY_UNSET_VALS_FALSE_/*%/php%*/ (by default) keys are filtered/removed from target, otherwise keys are set to this value.
		/*%/docs_param%*/
		/*%*docs_param name='\$offset' type=['number','boolean'] default=false%*/
			Offset of variables on selector.
		/*%/docs_param*%*/
	/*%/docs_params%*/
	
	/*%info%*/This function destroys variables (using /*%a href='https://www.php.net/manual/en/function.unset.php'%*/PHP unset/*%/a%*/) when /*%php%*/$unsetValue === _ARRAY_UNSET_VALS_FALSE_/*%/php%*/ (by default), and resets them to a different value otherwise./*%/info%*/
/*%/docs%*/
function fn_array_unsets($selectors,&$target,$glue=false,$unsetValue=_ARRAY_UNSET_VALS_FALSE_/*,$offset=false*/)
{
	$res = [];
	foreach($selectors as $selector)
		$res[] = fn_array_unset($selector,$target,$glue,$unsetValue/*,$offset*/);
	return $res;
}


/*%$function = 'fn_array_isset'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='boolean'
	%*/
	Checks if a selector is set on source array and returns /*%php%*/true/*%/php%*/, /*%php%*/false/*%/php%*/ otherwise.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$selector' type=['array','string']%*/
			Valid selectors to search on source.
		/*%/docs_param%*/
		/*%docs_param name='\$source' type='array'%*/
			Target array.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_array_isset($selector,$array)
{
	return __arrg($selector,$array,_ARRAY_NOT_SET_) !== _ARRAY_NOT_SET_;
}


/*%$function = 'fn_array_remove_key_prefix'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Removes a key prefix from target array keys.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$target' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String prefix to remove from target keys.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%info%*/This function modifies and returns /*%php%*/&$target/*%/php%*/./*%/info%*/
/*%/docs%*/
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


/*%$function = 'fn_array_remove_key_prefix_ret'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	This function does the same as /*%a map=$rel_pkg|cat:'/fn_array_remove_key_prefix'%*/fn_array_remove_key_prefix/*%/a%*/ but without modifying the source array.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$source' type='array'%*/
			Source array.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String prefix to remove from source keys.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_array_remove_key_prefix_ret($source,$prefix)
{
	return fn_array_remove_key_prefix($source,$prefix);
}


/*%$function = 'fn_array_append_key_prefix'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Append a key prefix to target array keys.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$target' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String prefix to append to target keys.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%info%*/This function modifies and returns /*%php%*/&$target/*%/php%*/./*%/info%*/
/*%/docs%*/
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


/*%$function = 'fn_array_prepend_value'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Prepend a value to target array values.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$target' type='array'%*/
			Target array.
		/*%/docs_param%*/
		/*%docs_param name='\$prefix' type='string'%*/
			String prepend to target values.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%info%*/This function modifies and returns /*%php%*/&$target/*%/php%*/./*%/info%*/
/*%/docs%*/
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
/*%$function = 'fn_array_set_keys_from_value'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	/*%todo%*/no tengo idea como funciona fn_array_set_keys_from_value/*%/todo%*/
/*%/docs%*/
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


/*%$function = 'fn_array_get'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Get value for the given selector on source array, or /*%php%*/$defaultValue/*%/php%*/ if does not exists.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$selector' type=['array','string']%*/
			Valid selector to get the value.
		/*%/docs_param%*/
		/*%docs_param name='\$source' type='array'%*/
			Source array.
		/*%/docs_param%*/
		/*%docs_param name='\$defaultValue' type='mixed' default=null%*/
			Default value to return if the selector cannot be resolved.
		/*%/docs_param%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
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


/*%$function = 'fn_array_selector_parse'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Parses a valid selector and returns it on array form.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$selector' type=['array','string']%*/
			Selector to parse.
		/*%/docs_param%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	This functions returns a three members array:
	/*%docs_params%*/
		/*%docs_param name='0 / \$final' type='array'%*/
			The resulting selector in array form.
		/*%/docs_param%*/
		/*%docs_param name='1 / \$size' type='int'%*/
			The amount of variables forming the result selector.
		/*%/docs_param%*/
		/*%docs_param name='2 / \$glue' type='string'%*/
			The final glue used for parsing (obtained from provided with /*%php%*/$glue = fn_array_selector($glue)/*%/php%*/).
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	Recommended usage:
	/*%php class='solo'%*/list($selector,$size,$glue) = fn_array_selector_parse($origSelector,$origGlue)/*%/php%*/
/*%/docs%*/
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


/*%$function = 'fn_array_selector_glue'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='string'
	%*/
	Returns the in-use selector glue.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$glue' type=['string','boolean'] default=false%*/
			String to be used as selector glue./*%br%*/
			When /*%php%*/false/*%/php%*/ it will default to config /*%php%*/'core.Array.selector_glue'/*%/php%*/, returns the original value otherwise.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_array_selector_glue($glue=false)
{
	$base = Config::get('core',null);
	if($base === null) $base = _ARRAY_DEFAULT_CONFIG_;
	elseif(isset($base['Array'])) $base = $base['Array'];
	else $base = _ARRAY_DEFAULT_CONFIG_;
	return $glue === false ? $base['selector_glue'] : $glue;
}



/*aliases*/
/*%$function = '__arrg'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	Alias of /*%a map=$rel_pkg|cat:'/fn_array_get'%*/fn_array_get/*%/a%*/, check that for further details.
/*%/docs%*/
function __arrg() { return call_user_func_array('fn_array_get',func_get_args()); }

/*%$function = '__arrs'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	Alias of /*%a map=$rel_pkg|cat:'/fn_array_set'%*/fn_array_set/*%/a%*/, check that for further details.
/*%/docs%*/
function __arrs($var,$value,&$target) { return fn_array_set($var,$value,$target); }

/*%$function = '__arri'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='boolean'
	%*/
	Alias of /*%a map=$rel_pkg|cat:'/fn_array_isset'%*/fn_array_isset/*%/a%*/, check that for further details.
/*%/docs%*/
function __arri() { return call_user_func_array('fn_array_isset',func_get_args()); }

/*%$function = '__arru'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	Alias of /*%a map=$rel_pkg|cat:'/fn_array_unset'%*/fn_array_unset/*%/a%*/, check that for further details.
/*%/docs%*/
function __arru($selector,&$target,$glue=false,$unsetValue=_ARRAY_UNSET_VALS_FALSE_/*,$offset=false*/)
{ return fn_array_unset($selector,$target,$glue,$unsetValue/*,$offset=false*/); }

/*%$function = '__arruu'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Alias of /*%a map=$rel_pkg|cat:'/fn_array_unsets'%*/fn_array_unsets/*%/a%*/, check that for further details.
/*%/docs%*/
function __arruu() { return call_user_func_array('fn_array_unsets',func_get_args()); }
//function __arrlast(&$from,$asReff=false) { return NArray::getLast($from,$asReff); }


/*%$function = 'fn_array_key_exists'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Checks if a set of required fields (keys) are present on the source array./*%br%*/
	This function is the same as (and uses) /*%a href='https://www.php.net/manual/en/function.array-key-exists.php'%*/array_key_exists/*%/a%*/ with the difference of taking a set of keys instead of a single key and also returning the list of missing keys (not just the boolean result of the check).
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$required' type='array'%*/
			Array of PHP valid array keys to check.
		/*%/docs_param%*/
		/*%docs_param name='\$source' type='array'%*/
			Source array to check.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	This function returns the following array:
	
	/*%docs_params%*/
		/*%docs_param name='[0] / \$success' type='boolean'%*/
			Wether all required fields are present on the source array or not.
		/*%/docs_param%*/
		/*%docs_param name='[1] / \$missing' type='array'%*/
			Array of keys that are missing from the source array (empty if successful check).
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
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


/*%$function = 'fn_array_merge'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	/*%todo%*/falta documentar fn_array_merge/*%/todo%*/
/*%/docs%*/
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


/*%$function = 'fn_array_merge_recursive'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	/*%todo%*/falta documentar fn_array_merge_recursive/*%/todo%*/
/*%/docs%*/
function fn_array_merge_recursive()
{
	return call_user_func_array('fn_array_merge',array_merge(func_get_args(),[true]));
}


/*%$function = 'ArrayReplace'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='class'
	%*/
	/*%todo%*/falta documentar ArrayReplace/*%/todo%*/
/*%/docs%*/
class ArrayReplace extends ArrayIterator
{
}

/*%$function = 'ArrayPrepend'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='class'
	%*/
	/*%todo%*/falta documentar ArrayPrepend/*%/todo%*/
/*%/docs%*/
class ArrayPrepend extends ArrayIterator
{
}

?>