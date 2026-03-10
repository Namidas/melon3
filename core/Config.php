<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Config related functions and utils, package with the static class Config.
	/*%todo%*/falta desarrollar la clase ConfigOption para cascadear/*%/todo%*/
/*%/docs%*/


/*%_API_PKG_NAME_%*/::reqCore('Array');

/*%$function = 'Config'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='class'
	%*/
	Static global class with getters and setters for working with configuration options.
	
	/*%docs_class_definition%*/
		/*%docs_class_member
			type='method-static'
			name='get'
			return='mixed'
			%*/
			Returns the current value for the given config option /*%php%*/$var/*%/php%*/./*%br%*/
			If the value does not exists it returns the provided default value instead./*%br%*//*%br%*/
			
			If /*%php%*/$var/*%/php%*/ is /*%php%*/null/*%/php%*/ then it returns the full config.
			
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$var' type='string' default=null%*/
					Name of the configuration option to fetch./*%br%*/
					When this value is /*%php%*/null/*%/php%*/ (default value) then it returns the full config.
				/*%/docs_param%*/
				/*%docs_param name='\$defaultValue' type='mixed' default=null%*/
					Default value to return if the config is not set.
				/*%/docs_param%*/
				/*%docs_param name='\$writeOnDefault' type='boolean' default=false%*/
					Wether to /*%em%*/write/*%/em%*/ or not the config (DB, hard file, etc) if it is not found and the default value is used.
					/*%todo%*/this param does nothing/*%/todo%*/
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='getD'
			return='mixed'
			%*/
			Same as /*%php%*/Config::get/*%/php%*/, but works with selectors instead of explicit members.
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$var' type=['string','array'] default=null%*/
					Selector of the configuration option to fetch./*%br%*/
				/*%/docs_param%*/
				/*%docs_param name='\$defaultValue' type='mixed' default=null%*/
					Default value to return if the config is not set.
				/*%/docs_param%*/
				/*%docs_param name='\$writeOnDefault' type='boolean' default=false%*/
					Wether to /*%em%*/write/*%/em%*/ or not the config (DB, hard file, etc) if it is not found and the default value is used.
					/*%todo%*/this param does nothing/*%/todo%*/
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='set'
			return='mixed'
			%*/
			Sets a configuration option, returns the value being set.
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$var' type='string'%*/
					Name of the configuration option to set.
				/*%/docs_param%*/
				/*%docs_param name='\$value' type='mixed' default=null%*/
					Value to set for the given configuration option name.
				/*%/docs_param%*/
				/*%docs_param name='\$write' type='boolean' default=false%*/
					Wether to automatically /*%em%*/write/*%/em%*/ or not the config (DB, hard file, etc) being set.
					/*%todo%*/this param does nothing/*%/todo%*/
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='setD'
			return='mixed'
			%*/
			Same as /*%php%*/Config::set/*%/php%*/, but works with selectors instead of explicit members.
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$var' type=['string','array']%*/
					Selector of the configuration option to set./*%br%*/
				/*%/docs_param%*/
				/*%docs_param name='\$value' type='mixed' default=null%*/
					Value to set for the given configuration option name.
				/*%/docs_param%*/
				/*%docs_param name='\$write' type='boolean' default=false%*/
					Wether to automatically /*%em%*/write/*%/em%*/ or not the config (DB, hard file, etc) being set.
					/*%todo%*/this param does nothing/*%/todo%*/
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='load'
			return='array'
			%*/
			Loads (and returns) the current configuration from database.
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='loadForUser'
			return='array'
			%*/
			Loads (and returns) the current user configuration from database.
		/*%/docs_class_member%*/
	/*%/docs_class_definition%*/
	
	/*%todo%*/
		esto hay que reescribirlo todo, que no use mas una variable como global, sino $GLOBALS, ademas el tema de usuario, ademas de cargar fisico o base de datos, etc./*%br%*//*%br%*/
		hay unas cuantas cosas aca para tocar, pero mucho se apoya en como es actualmente (especialmente esa global $__CONFIG) asique el dia que se toque esto, habra que tocar tanto mas
	/*%/todo%*/
/*%/docs%*/
class Config
{
	static function get($var = null,$defaultValue=null,$writeOnDefault=false)
	{
		global $__CONFIG;
		if($var == null) return $__CONFIG;
		if(!isset($__CONFIG[$var])) Config::set($var,$defaultValue,$writeOnDefault);
		//API::var_dump("CONFIG::GET",$var,$__CONFIG[$var]);
		return $__CONFIG[$var];
	}
	
	static function getD($var = null,$defaultValue=null)
	{
		global $__CONFIG;
		return __arrg($var,$__CONFIG,$defaultValue);
	}
	
	static function set($var,$value=null,$write=false)
	{
		global $__CONFIG;
		if(is_array($var))
		{
			$__CONFIG = array_merge($__CONFIG,$var);
			return $var;
		}
		else
		{
			$__CONFIG[$var] = $value;
			return $__CONFIG[$var];
		}
	}
	
	static function setD($var,$value)
	{
		global $__CONFIG;
		return __arrs($var,$value,$__CONFIG);
	}
	
	static function load()
	{
		global $CurrentUser, $__CONFIG;
		$gCFG = SQL::query("SELECT var,value FROM " . Config::get("sql_table_prefix") . "mconfigs WHERE user = 0",SQL::ARRAY_A);
		if(count($gCFG)) foreach($gCFG as $cfg) $__CONFIG[$cfg["var"]] = $cfg["value"];
		return $__CONFIG;
	}
	
	static function loadForUser()
	{
	}
}

/*%$function = 'ConfigOptions'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='class'
	%*/
	/*%todo%*/falta doc de clase ConfigOptions/*%/todo%*/
/*%/docs%*/

?>