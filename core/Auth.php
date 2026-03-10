<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	User authentication (auth) and password related functions and utils./*%br%*/
	
	Home of wrapper functions for /*%a href='https://www.php.net/manual/en/ref.password.php'%*/PHP password hashing functions/*%/a%*/ but automatically using system configurations and additional options.
/*%/docs%*/

/*%docs
	map="$rel_pkg/configs"
	title='Configuration options'
	%*/
	/*%configs base='core.Auth'%*/
		/*%config name='get' type='callable' default=null%*/
			Any valid callable (string, function, etc) that will be used to fetch user data./*%br%*/
			This function should return an array with user data.
			/*%warning%*/When custom-handling auth check, if successful, it is recommended to manually remove user password from user data./*%/warning%*/
		/*%/config%*/
		/*%config name='update' type='callable' default=null%*/
			Any valid callable (string, function, etc) that will be used to update user activity.
		/*%/config%*/
		/*%config name='check' type='callable' default='jwt'%*/
			Any valid callable (string, function, etc) that will be used to check auth./*%br%*//*%br%*/
			/*%info%*/
				Default value is /*%php%*/'jwt'/*%/php%*/, which is a special value case to use embedded JWT functionalities.
			/*%/info%*/
			This function should return a new user auth keep-alive token.
		/*%/config%*/
		/*%config name='requires_auth' type='array' default=[]%*/
			Array of /*%php%*/rule => exceptions/*%/php%*/ to determine if an authenticated user is required for a determined action.
		/*%/config%*/
		/*%config name='no_user_activity' type='array' default=[]%*/
			Array of /*%php%*/rule => exceptions/*%/php%*/ to determine if user activity should not be recorded for a determined action (by default /*%em%*/everything will be recorded/*%/em%*/).
		/*%/config%*/
		/*%config name='rule_check_options' type='array' default=[]%*/
			Additional custom options to feed /*%php%*/fn_rules_check/*%/php%*/ when checking /*%em%*/required-auth/*%/em%*/ and /*%em%*/record user activity/*%/em%*/.
		/*%/config%*/
		
		/*%config name='password_hash' type='array'%*/
			Array of options for password hashing related functions.
			/*%configs base_rel='password_hash'%*/
				/*%config name='algo' type=['int','boolean'] default=false%*/
					Algorithm to use when hashing passwords, when this value is default /*%php%*/false/*%/php%*/ then it will use /*%php%*/PASSWORD_DEFAULT/*%/php%*/.
				/*%/config%*/
				/*%config name='pre_merge_options' type='boolean' default=false%*/
					Wether to use provided options as base options that may get overriden by configurations, or merge provided at the end overriding any system configuration (/*%em%*/default behavior/*%/em%*/).
				/*%/config%*/
				/*%config name='options' type='array' default=[]%*/
					Array of additional options for hashing functions./*%br%*/
					Check /*%a href='https://www.php.net/manual/en/ref.password.php'%*/PHP password hashing functions/*%/a%*/ for details.
				/*%/config%*/
			/*%/configs%*/
		/*%/config%*/
		
		/*%config name='jwt' type='array'%*/
			Array of options for handling auth through JWTs (JSON Web Tokens)./*%br%*/
			These options are only used if config /*%php%*/'core.Auth.check'/*%/php%*/ has special (and default) value /*%php%*/'jwt'/*%/php%*/.
			/*%configs base_rel='jwt'%*/
				/*%config name='expiration' type='int' default=86400%*/
					Expiration time of for tokens, /*%em%*/expressed in seconds/*%/em%*/.
				/*%/config%*/
				/*%config name='secret' type='string' default=''%*/
					Secret key to use when encoding/decoding JWTs.
				/*%/config%*/
			/*%/configs%*/
		/*%/config%*/
	/*%/configs%*/
/*%/docs%*/

/*%_API_PKG_NAME_%*/::reqVendor('PHP-JWT');
use \Firebase\JWT\JWT;

/*%_API_PKG_NAME_%*/::reqCore('Rules');

/*%capture name='constant_definition'%*/
define('_AUTH_NO_CURRENT_USER_',null);/*%/capture%*/
/*%$constant = '_AUTH_NO_CURRENT_USER_'%*/
/*%$currentMap = "$rel_pkg/$constant"%*/
/*%docs
	map=$currentMap
	type='constant'
	%*/
	No currently authenticated user on record.
	/*%php class="solo"%*//*%$smarty.capture.constant_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.constant_definition%*/

/*%capture name='constant_definition'%*/
define('_AUTH_DEFAULT_CONFIG_',Array(
	
	//handlers
	'get' => null,
	'check' => 'jwt',
	
	//rules sets
	'requires_auth' => [],
	'no_user_activity' => [],
	'rule_check_options' => [],
	
	//password hashing options
	'password_hash' => Array(
		'algo' => false,
		'pre_merge_options' => false,
		'options' => []
	),
	
	//JWT default handler options
	'jwt' => Array(
		'expiration' => 86400,
		'secret' => '',
	),
));/*%/capture%*/
/*%$constant = '_AUTH_DEFAULT_CONFIG_'%*/
/*%$currentMap = "$rel_pkg/$constant"%*/
/*%docs
	map=$currentMap
	type='constant'
	%*/
	Default /*%em%*//*%$rel_pkg%*//*%/em%*/ configuration options.
	/*%php class="solo"%*//*%$smarty.capture.constant_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.constant_definition%*/


/*%capture name='global_definition'%*/
$GLOBALS['__auth_rule_all__'] = '*';
/*%/capture%*/
/*%$global = '__auth_rule_all__'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	default='*'
	%*/
	Default rule to use as /*%em%*/all/*%/em%*/ values.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/

/*%capture name='global_definition'%*/
$GLOBALS['CURRENT_USER'] = _AUTH_NO_CURRENT_USER_;
/*%/capture%*/
/*%$global = 'CURRENT_USER'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map=$currentMap
	type='global'
	default='_AUTH_NO_CURRENT_USER_'|loutput
	%*/
	Currently authenticated user data.
	/*%php class='solo'%*//*%$smarty.capture.global_definition%*//*%/php%*/
/*%/docs%*/
/*%$smarty.capture.global_definition%*/


/*%$function = 'fn_auth_get_current_user'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return=['array','null']
	%*/
	Returns currently authenticated user data, /*%php%*/_AUTH_NO_CURRENT_USER_/*%/php%*/ if there is no current user.
/*%/docs%*/
function fn_auth_get_current_user()
{
	return $GLOBALS['CURRENT_USER'];
}


/*%$function = 'fn_auth_password_hash'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return=['string','null']
	%*/
	Returns the hashed version of the given password using the indicated algorithm and options./*%br%*/
	Essentially a configurable wrapper for /*%a href='https://www.php.net/manual/en/function.password-hash.php'%*/password_hash/*%/a%*/.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$password' type='string'%*/
			Source password to hash.
		/*%/docs_param%*/
		/*%docs_param name='\$algo' type='boolean' default=false%*/
			Algorithm to use when hashing./*%br%*/
			Check /*%a href='https://www.php.net/manual/en/function.password-hash.php'%*/PHP docs on password_hash/*%/a%*/ for more details./*%br%*//*%br%*/
			
			When this value is default /*%php%*/false/*%/php%*/ then it will try to use the algo defined on config /*%php%*/'core.Auth.password_hash.algo'/*%/php%*/, defaulting to /*%php%*/PASSWORD_DEFAULT/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='\$options' type='array' default=[]%*/
			Additional /*%a href='https://www.php.net/manual/en/function.password-hash.php'%*/password_hash/*%/a%*/ options./*%br%*//*%br%*/
			Final options object depends on the value of config /*%php%*/'core.Auth.password_hash.pre_merge_options'/*%/php%*/ (see below).
			/*%todo%*/falta map below/*%/todo%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_password_hash($password,$algo=false,$options=Array())
{
	if($algo === false)
		$algo = Config::getD('core.Auth.password_hash.algo',PASSWORD_DEFAULT);
	
	$preMergeOptions = Config::getD('core.Auth.password_hash.pre_merge_options',false);
	
	$options = array_merge(
		$preMergeOptions ? $options : Array(),
		Config::getD('core.Auth.password_hash.options',Array()),
		$preMergeOptions ? Array() : $options//,
	);
	
	return password_hash($password,$algo,$options);
}


/*%$function = 'fn_auth_password_verify'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='boolean'
	%*/
	Verifies that a password matches a hash./*%br%*/
	Essentially a configurable wrapper for /*%a href='https://www.php.net/manual/en/function.password-verify.php'%*/password_verify/*%/a%*/.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$password' type='string'%*/
			Source password to check.
		/*%/docs_param%*/
		/*%docs_param name='\$hash' type='string'%*/
			Hash created with /*%a href='https://www.php.net/manual/en/function.password-hash.php'%*/password_hash/*%/a%*/ (including ones generated with /*%a map=$rel_pkg|cat:'/fn_auth_password_hash'%*/fn_auth_password_hash/*%/a%*/).
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_password_verify($password,$hash)
{
	return password_verify($password,$hash);
}


/*%$function = 'fn_auth_password_needs_rehash'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return=['string','null']
	%*/
	This function checks to see if the supplied hash implements the algorithm and options provided. If not, it is assumed that the hash needs to be rehashed./*%br%*/
	Essentially a configurable wrapper for /*%a href='https://www.php.net/manual/en/function.password-needs-rehash.php'%*/password_needs_rehash/*%/a%*/.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$hash' type='string'%*/
			Hash created with /*%a href='https://www.php.net/manual/en/function.password-hash.php'%*/password_hash/*%/a%*/ (including ones generated with /*%a map=$rel_pkg|cat:'/fn_auth_password_hash'%*/fn_auth_password_hash/*%/a%*/).
		/*%/docs_param%*/
		/*%docs_param name='\$algo' type='boolean' default=false%*/
			Algorithm to use when checking the hash./*%br%*/
			Check /*%a href='https://www.php.net/manual/en/function.password-needs-rehash.php'%*/PHP docs on password_needs_rehash/*%/a%*/ for more details./*%br%*//*%br%*/
			
			When this value is default /*%php%*/false/*%/php%*/ then it will try to use the algo defined on config /*%php%*/'core.Auth.password_hash.algo'/*%/php%*/, defaulting to /*%php%*/PASSWORD_DEFAULT/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='\$options' type='array' default=[]%*/
			Additional /*%a href='https://www.php.net/manual/en/function.password-needs-rehash.php'%*/password_needs_rehash/*%/a%*/ options./*%br%*//*%br%*/
			Final options object depends on the value of config /*%php%*/'core.Auth.password_hash.pre_merge_options'/*%/php%*/ (see below).
			/*%todo%*/falta map below/*%/todo%*/
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_password_needs_rehash($hash,$algo=false,$options=Array())
{
	if($algo === false)
		$algo = Config::getD('core.Auth.password_hash.algo',PASSWORD_DEFAULT);
	
	$preMergeOptions = Config::getD('core.Auth.password_hash.pre_merge_options',false);
	
	$options = array_merge(
		$preMergeOptions ? $options : Array(),
		Config::getD('core.Auth.password_hash.options',Array()),
		$preMergeOptions ? Array() : $options//,
	);
	
	return password_needs_rehash($hash,$algo,$options);
}


/*%$function = 'fn_auth_password_hash_benchmark'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='int'
	%*/
	/*%info%*/This function is a modified version of code taken from /*%a href='https://www.php.net/manual/en/function.password-hash.php'%*/password_hash/*%/a%*/ documentation examples./*%/info%*/
	
	This code will benchmark your server to determine how high of a cost you can afford./*%br%*/
	You want to set the highest cost that you can without slowing down you server too much. 8-10 is a good baseline, and more is good if your servers are fast enough./*%br%*//*%br%*/
	
	/*%em%*/This function aims (by default) for ≤ 50 milliseconds stretching time/*%/em%*/, which is a good baseline for systems handling interactive logins.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$baseCost' type='int' default=8%*/
			Start cost to use when running the benchmark.
		/*%/docs_param%*/
		/*%docs_param name='\$timeTarget' type='float' default=0.05%*/
			Maximum time the cost test can take in microseconds (by default /*%php%*/0.05/*%/php%*/, 50 milliseconds).
		/*%/docs_param%*/
		/*%docs_param name='\$algo' type=['boolean','int'] default=false%*/
			Algorithm to use when checking the hash./*%br%*/
			Check /*%a href='https://www.php.net/manual/en/function.password-hash.php'%*/PHP docs on password_hash/*%/a%*/ for more details./*%br%*//*%br%*/
			
			When this value is default /*%php%*/false/*%/php%*/ then it will try to use the algo defined on config /*%php%*/'core.Auth.password_hash.algo'/*%/php%*/, defaulting to /*%php%*/PASSWORD_DEFAULT/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='\$fn_auth' type='boolean' default=true%*/
			When this value is /*%php%*/true/*%/php%*/, the function /*%php%*/fn_auth_password_hash/*%/php%*/ will be benchmarked, /*%php%*/password_hash/*%/php%*/ otherwise.
		/*%/docs_param%*/
		/*%docs_param name='\$testString' type='string' default='test'%*/
			Test string to to hash.
		/*%/docs_param%*/
		/*%docs_param name='\$print' type='string' default='false'%*/
			Wether to output or return the benchmark result.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_password_hash_benchmark($baseCost=8,$timeTarget=0.05,$algo=false,$fn_auth=true,$testString='test')
{
	//$timeTarget = 0.05; // 50 milliseconds 
	$cost = $baseCost - 1;
	
	if($algo === false)
		$algo = Config::getD('core.Auth.password_hash.algo',PASSWORD_DEFAULT);
	
	$func = 'password_hash';
	if($fn_auth === true) $func = "fn_auth_{$func}";
	
	do {
		$cost++;
		$start = microtime(true);
		call_user_func_array($func,Array($testString, $algo, ["cost" => $cost]));
		$end = microtime(true);
	} while (($end - $start) < $timeTarget);

	if($print === true) echo "Appropriate Cost Found: " . $cost;
	return $cost;
}


/*%$function = 'fn_auth_get_config'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	Returns /*%em%*/core/Auth/*%/em%*/ configuration, merged with aliases and additional options.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional config options to append.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_get_config($config=Array())
{
	$fromConfig = Config::getD('core.Auth',[]);
	
	$config = array_merge(
		_AUTH_DEFAULT_CONFIG_,
		$fromConfig,
		$config,
		Array(
			'requires_auth' => array_merge(
				_AUTH_DEFAULT_CONFIG_['requires_auth'],
				isset($fromConfig['requires_auth']) ? $fromConfig['requires_auth'] : [],
				isset($config['requires_auth']) ? $config['requires_auth'] : [],
			),
			'no_user_activity' => array_merge(
				_AUTH_DEFAULT_CONFIG_['no_user_activity'],
				isset($fromConfig['no_user_activity']) ? $fromConfig['no_user_activity'] : [],
				isset($config['no_user_activity']) ? $config['no_user_activity'] : [],
			),
		)
	);
	
	return $config;
}


/*%$function = 'fn_auth_check'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	/*%info%*/This function /*%em%*/does nothing/*%/em%*/ by itself and instead returns the result of calling the /*%em%*/check/*%/em%*/ handler./*%/info%*/
	Check auth for given data.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$auth' type='mixed'%*/
			Auth data to check.
		/*%/docs_param%*/
		/*%docs_param name='\$updateUserActivity' type='boolean' default=true%*/
			Wether to record (or not) user activity.
		/*%/docs_param%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional config options to append.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_check($auth,$updateUserActivity=true,$config=[])
{
	$config = fn_auth_get_config($config);
	$handler = __arrg('check',$config,false);
	if($handler === false) throw new Exception('auth.no_check_handler',1);
	if($handler === 'jwt') $handler = 'fn_auth_check_jwt_auth';
	return call_user_func_array($handler,Array($auth,$updateUserActivity,$config));
}



/*%$function = 'fn_auth_get'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='mixed'
	%*/
	/*%info%*/This function /*%em%*/does nothing/*%/em%*/ by itself and instead returns the result of calling the /*%em%*/get/*%/em%*/ handler./*%/info%*/
	Fetch user data./*%br%*/
	/*%info%*/This function does not expect any specific data format for param /*%php%*/$userData/*%/php%*/, which is generated during the execution of the /*%em%*/check/*%/em%*/ handler./*%/info%*/
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$userData' type='mixed'%*/
			Available user data.
		/*%/docs_param%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional config options to append.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_get($userData,$config=[])
{
	$config = fn_auth_get_config($config);
	$handler = __arrg('get',$config,false);
	if($handler === false) throw new Exception('auth.no_get_handler',2);
	return call_user_func_array($handler,Array($userData,$config));
}


/*%$function = 'fn_auth_update_activity'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	return='array'
	%*/
	/*%info%*/This function /*%em%*/does nothing/*%/em%*/ by itself and instead returns the result of calling the /*%em%*/update/*%/em%*/ handler./*%/info%*/
	Update user activity for the given user data./*%br%*/
	/*%info%*/This function does not expect any specific data format for param /*%php%*/$userData/*%/php%*/, which is generated during the execution of the /*%em%*/get/*%/em%*/ handler./*%/info%*/
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$userData' type='mixed'%*/
			Available user data.
		/*%/docs_param%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional config options to append.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_update_activity($userData,$config=[])
{
	$config = fn_auth_get_config($config);
	$handler = __arrg('update',$config,false);
	if($handler === false) throw new Exception('auth.no_update_activity_handler',3);
	return call_user_func_array($handler,Array($userData,$config));
}



/*%$function = 'fn_auth_add_rule'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	/*%info%*/This is a wrapper function of /*%php%*/fn_rules_add/*%/php%*/ to specifically work with rules registered at config /*%php%*/'core.Auth.requires_auth'/*%/php%*/ as the param /*%php%*/$target/*%/php%*/./*%/info%*/
	Append a new rule and/or exceptions to the /*%em%*/requires auth/*%/em%*/ registry.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$rule' type='mixed'%*/
			Rule to append exceptions to (gets created if it does not exists).
		/*%/docs_param%*/
		/*%docs_param name='\$exceptions' type='array' default=[]%*/
			Rule exceptions.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_add_rule($rule,$exceptions=Array())
{
	$target = Config::getD('core.Auth.requires_auth');
	fn_rules_add($target,$rule,$exceptions);
	Config::setD('core.Auth.requires_auth',$target);
}


/*%$function = 'fn_auth_add_rule_alt'%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='function'
	%*/
	Same as /*%a map="$rel_pkg/fn_auth_add_rule"%*/fn_auth_add_rule/*%/a%*/ only it takes an extra param /*%php%*/$alt/*%/php%*/ with an alternative rule to append if the main rule does not exist./*%br%*/
	Useful (for instance) to append global rules or exceptions, but only if the global rule exists.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$rule' type='string'%*/
			Main rule to append to the list of rules or if it already exists, rule to append the exceptions to.
		/*%/docs_param%*/
		/*%docs_param name='\$alt' type='string'%*/
			Alternative rule to append to, this one will be used if /*%a map=$currentMap|cat:'\$rule'%*/$rule/*%/a%*/ is not defined on /*%a map=$currentMap|cat:'&\$target'%*/$target/*%/a%*/.
		/*%/docs_param%*/
		/*%docs_param name='\$exceptions' type='array' default=[]%*/
			Array of rule exceptions to append to the given rule.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_add_rule_alt($rule,$alt,$exceptions)
{
	if($alt === false) return fn_auth_add_rule($rule,$exceptions);
	if(Config::getD(['core','Auth','requires_auth',$rule],false) === false)
		$rule = $alt;
	
	return fn_auth_add_rule($rule,$exceptions);
}


/*%$function = 'fn_auth_add_global_rule'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	/*%info%*/This is a wrapper function for /*%php%*/fn_auth_add_rule_alt/*%/php%*/ using /*%php%*/$GLOBALS['__auth_rule_all__']/*%/php%*/ as param /*%php%*/$rule/*%/php%*/./*%/info%*/
	Appends exceptions to the global rule (/*%em%*/matches anything/*%/em%*/), or appends the exceptions to the given /*%a link='\$alt'%*/alternative rule/*%/a%*/ if it is not yet defined.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$exceptions' type='array' default=[]%*/
			Array of rule exceptions to append to the given rule.
		/*%/docs_param%*/
		/*%docs_param name='\$alt' type=['boolean','string'] default=false%*/
			Alternative rule to append to./*%br%*/
			When this param is /*%php%*/false/*%/php%*/ then the global rule will be created on the fly.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_auth_add_global_rule($exceptions=Array(),$alt=false)
{
	$rule = $GLOBALS['__auth_rule_all__'];
	return fn_auth_add_rule_alt($rule,$alt,$exceptions);
}



/*%$function = 'fn_auth_check_if_is_required'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='boolean'
	%*/
	Construct rules subjects and checks them agains the set of rules at config /*%php%*/'core.Auth.requires_auth'/*%/php%*/.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$controllers' type=['array','string']%*/
			String controller name or array set of controller names to check.
		/*%/docs_param%*/
		/*%docs_param name='\$action' type=['array','string']%*/
			String action name or array set of action names to check.
		/*%/docs_param%*/
		/*%docs_param name='\$args' type='array' default=[]%*/
			Additional arguments converted to and passed down as query parameters.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	This function uses /*%a map='core/Rules/fn_rules_construct_subjects'%*/fn_rules_construct_subjects/*%/a%*/ to construct check subjects, the argument passed down to it are:
	
	/*%ol%*/
		/*%li%*//*%php%*/$controllers/*%/php%*//*%/li%*/
		/*%li%*//*%php%*/'/'/*%/php%*/ (used as controller/action separator)/*%/li%*/
		/*%li%*//*%php%*/$action/*%/php%*//*%/li%*/
		/*%li%*//*%php%*/'/'/*%/php%*/ (used as rule finisher and/or arguments separator, if any)/*%/li%*/
		/*%li%*//*%php%*/'&' . http_build_query($args)/*%/php%*/ (additional query arguments, prepended with /*%php%*/'&'/*%/php%*/, if any)/*%/li%*/
	/*%/ol%*/
	
	Constructed subjects are then checked with /*%a map='core/Rules/fn_rules_construct_subjects'%*/fn_rules_check/*%/a%*/ using /*%php%*/$subjects/*%/php%*/, /*%php%*/Config::getD('core.Auth.requires_auth',[])/*%/php%*/ and /*%php%*/Config::getD('core.Auth.rule_check_options',[])/*%/php%*/ as function params./*%br%*//*%br%*/
	
	Returns /*%php%*/true/*%/php%*/ if an authenticated user is needed (for the given options), /*%php%*/false/*%/php%*/ otherwise.
/*%/docs%*/
function fn_auth_check_if_is_required($controllers,$action,$args=Array())
{
	$debug = false;
	
	if($debug) __vdump("FN AUTH CHECK IF IS REQUIRED",$controllers,$action);
	
	$rules = Config::getD('core.Auth.requires_auth',[]);
	$deny = false;
	
	if($debug) __vdump("RULES",$rules);
	
	if(!is_array($controllers)) $controllers = [$controllers];
	$checks = Array();
	
	$callArgs = Array(
		$controllers,
		'/',
		$action,
		'/'
	);
	if(count($args)) $callArgs[] = '&' . http_build_query($args);
	$checks = call_user_func_array('fn_rules_construct_subjects',$callArgs);
	
	if($debug) __vdump("CHECK AUTH","checks",$checks,"rules",$rules);
	
	list($result) = fn_rules_check($checks,$rules,Config::getD('core.Auth.rule_check_options',[]));
	return $result;
}





/*%$function = 'fn_auth_check_jwt_auth'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return=['string','boolean']
	%*/
	/*%info%*/
		This is the embeded default JWT auth checker, called by /*%a map=$rel_pkg|cat:'/fn_auth_check'%*/fn_auth_check/*%/a%*/ when config /*%php%*/'core.Auth.check'/*%/php%*/ has special value /*%php%*/'jwt'/*%/php%*/./*%br%*//*%br%*/
		This function requires /*%em%*/vendor/PHP-JWT/*%/em%*/.
	/*%/info%*/
	
	Checks validity of the given JWT /*%php%*/$token/*%/php%*/.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$token' type=['string','null'] default=null%*/
			JWT token to check.
		/*%/docs_param%*/
		/*%docs_param name='\$updateUserActivity' type='boolean' default=true%*/
			Wether user activity should be recorded or not.
		/*%/docs_param%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional configuration options (merged with /*%php%*/'core.Auth'/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	Sets /*%php%*/$GLOBALS['CURRENT_USER']/*%/php%*/ with fetched user data and returns a keep-alive token if the check is succesful, /*%php%*/_AUTH_NO_CURRENT_USER_/*%/php%*/ and /*%php%*/false/*%/php%*/ otherwise.
/*%/docs%*/
function fn_auth_check_jwt_auth($token=null,$updateUserActivity=true,$config=[])
{
	$newToken = false;
	
	$config = fn_auth_get_config($config);
	$jwtConfig = __arrg('jwt',$config,__arrg('jwt',_AUTH_DEFAULT_CONFIG_,[]));
	if($token != null)
	{
		try {
			$decoded = JWT::decode($token,__arrg('secret',$jwtConfig,''), array('HS256'));
			$dataArray = json_decode(json_encode($decoded->data),true);
			list($user,$tokenizable) = fn_auth_get($dataArray);

			if($updateUserActivity) fn_auth_update_activity($user,$config);
			$newToken = fn_auth_get_user_jwt($tokenizable,$config); 
			
			$GLOBALS['CURRENT_USER'] = $user;
		}
		catch (Exception $e){
			throw new Exception('auth.jwt_check_error',4,$e);
		}
	}

	if($newToken === false)
	{
		$GLOBALS['CURRENT_USER'] = _AUTH_NO_CURRENT_USER_;
		return false;
	}
	return $newToken;
}


/*%$function = 'fn_auth_get_user_jwt'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='string'
	%*/
	/*%info%*/
		This is the embeded default JWT token getter/generator, called by /*%a map=$rel_pkg|cat:'/fn_auth_check'%*/fn_auth_check/*%/a%*/ when config /*%php%*/'core.Auth.check'/*%/php%*/ has special value /*%php%*/'jwt'/*%/php%*/./*%br%*//*%br%*/
		This function requires /*%em%*/vendor/PHP-JWT/*%/em%*/.
	/*%/info%*/
	
	Returns a valid JWT token for the given /*%php%*/$userData/*%/php%*/.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$userData' type='mixed'%*/
			User data to encode a token from.
		/*%/docs_param%*/
		/*%docs_param name='\$config' type='array' default=[]%*/
			Additional configuration options (merged with /*%php%*/'core.Auth'/*%/php%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%todo%*/la config 'current_user_jwt' se setea aca pero esto tendría que estar en la otra funcion/*%/todo%*/
/*%/docs%*/
function fn_auth_get_user_jwt($userData,$config=[])
{
	$config = fn_auth_get_config($config);
	$jwtConfig = __arrg('jwt',$config,__arrg('jwt',_AUTH_DEFAULT_CONFIG_,[]));
	
	$issued_at = time();
	$expiration_time = $issued_at + __arrg('expiration',$jwtConfig,0)/1000;
	$issuer = Config::get('base_url');
	
	$token = array(
	   'iat' => $issued_at,
	   'exp' => $expiration_time,
	   'iss' => $issuer,
	   'data' => $userData,
	);
	$jwt = JWT::encode($token, __arrg('secret',$jwtConfig,''));
	Config::set('current_user_jwt',$jwt);
	return $jwt;
}

?>