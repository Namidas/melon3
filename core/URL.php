<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	URL related functions and helpers, the two most important ones are probably /*%a link='fn_url_from_path'%*/fn_url_from_path/*%/a%*/ and /*%a link='fn_url_to_path'%*/fn_url_to_path/*%/a%*/.
/*%/docs%*/

/*%$function = 'fn_url_from_path'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='string'
	%*/
	Replaces /*%php%*/Config::get('base_path')/*%/php%*/ with /*%php%*/Config::get('base_url')/*%/php%*/ on the given value./*%br%*/
	Also replaces blank spaces with /*%php%*/'%20'/*%/php%*/./*%br%*/
	Useful in situations like programatically creating images where you would probably get a file path and not a public file URL.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$path' type='string'%*/
			Path to convert.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%docs_examples%*/
		/*%docs_example%*/
			/*%php class='solo'%*//*Assuming the following config...
Array(
	'base_url' => 'http://www.my-project.com/',
	'base_path' => 'Z:/my-project/'
)*/

$somePath = 'Z:/my-project/some_path/some file.foo';
echo fn_url_from_path($somePath);

//would output...
// 'http://www.my-project.com/some_path/some%20file.foo'/*%/php%*/
		/*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
function fn_url_from_path($path) { return str_replace(' ','%20',str_replace(Config::get('base_path'),Config::get('base_url'),$path)); }

	
/*%$function = 'fn_url_to_path'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='string'
	%*/
	Replaces /*%php%*/Config::get('base_url')/*%/php%*/ with /*%php%*/Config::get('base_path')/*%/php%*/ on the given value./*%br%*/
	Also replaces /*%php%*/'%20'/*%/php%*/ into blank spaces.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$url' type='string'%*/
			URL to convert.
		/*%/docs_param%*/
	/*%/docs_params%*/
	/*%docs_examples%*/
		/*%docs_example%*//*Assuming the following config...
Array(
	'base_url' => 'http://www.my-project.com/',
	'base_path' => 'Z:/my-project/'
)*/

$someURL = 'http://www.my-project.com/some_path/some%20file.foo';
echo fn_url_to_path($someURL);

//would output...
// 'Z:/my-project/some_path/some file.foo'/*%/docs_example%*/
	/*%/docs_examples%*/
/*%/docs%*/
function fn_url_to_path($url) { return str_replace('%20',' ',str_replace(Config::get('base_url'),Config::get('base_path'),$url)); }


/*%$function = 'fn_url_get_current'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='string'
	%*/
	Returns the current URL.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$includeParams' type='boolean' default=true%*/
			Whether to include query params or not.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_url_get_current($includeParams=true)
{
	$pageURL = 'http';
	 if (@$_SERVER['HTTPS'] == 'on') {$pageURL .= 's';}
	 $pageURL .= '://';
	 if ($_SERVER['SERVER_PORT'] != '80') {
	  $pageURL .= $_SERVER['SERVER_NAME'].':'.$_SERVER['SERVER_PORT'].$_SERVER['REQUEST_URI'];
	 } else {
	  $pageURL .= $_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
	 }
	 
	 if(!$includeParams)
		$pageURL = fn_url_remove_params($pageURL);
	 
	 return $pageURL;
}
	
/*%$function = 'fn_url_get_params'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Returns query params (as an associative array) of the given URL.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$url' type=['boolean','string'] default=false%*/
			URL to get params from./*%br%*/
			If this value is boolean /*%php%*/false/*%/php%*/ then it uses /*%php%*/$_SERVER['REQUEST_URI']/*%/php%*/ as the value.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_url_get_params($url = false)
{
	if($url === false) $_SERVER['REQUEST_URI'];
	$parts = parse_url($url);
	$query = Array();
	@parse_str($parts['query'],$query);
	return $query;
}

/*%$function = 'fn_url_remove_params'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='string'
	%*/
	Returns the given URL without query params.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$url' type=['boolean','string'] default=false%*/
			URL to get remove from./*%br%*/
			If this value is boolean /*%php%*/false/*%/php%*/ then it uses /*%php%*/$_SERVER['REQUEST_URI']/*%/php%*/ as the value.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_url_remove_params($url=false)
{
	if($url === false) $_SERVER['REQUEST_URI'];
	$start = strpos($url,'?');
	 if($start !== -1)
		 $url = substr($url,0,$start);
	return $url;
}

?>