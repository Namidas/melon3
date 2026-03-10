<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */



M3::reqVendor('PHP-JWT');
use \Firebase\JWT\JWT;

M3::reqCore('Rules');

define('_AUTH_NO_CURRENT_USER_',null);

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
));


$GLOBALS['__auth_rule_all__'] = '*';


$GLOBALS['CURRENT_USER'] = _AUTH_NO_CURRENT_USER_;



function fn_auth_get_current_user()
{
	return $GLOBALS['CURRENT_USER'];
}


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


function fn_auth_password_verify($password,$hash)
{
	return password_verify($password,$hash);
}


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


function fn_auth_check($auth,$updateUserActivity=true,$config=[])
{
	$config = fn_auth_get_config($config);
	$handler = __arrg('check',$config,false);
	if($handler === false) throw new Exception('auth.no_check_handler',1);
	if($handler === 'jwt') $handler = 'fn_auth_check_jwt_auth';
	return call_user_func_array($handler,Array($auth,$updateUserActivity,$config));
}



function fn_auth_get($userData,$config=[])
{
	$config = fn_auth_get_config($config);
	$handler = __arrg('get',$config,false);
	if($handler === false) throw new Exception('auth.no_get_handler',2);
	return call_user_func_array($handler,Array($userData,$config));
}


function fn_auth_update_activity($userData,$config=[])
{
	$config = fn_auth_get_config($config);
	$handler = __arrg('update',$config,false);
	if($handler === false) throw new Exception('auth.no_update_activity_handler',3);
	return call_user_func_array($handler,Array($userData,$config));
}



function fn_auth_add_rule($rule,$exceptions=Array())
{
	$target = Config::getD('core.Auth.requires_auth');
	fn_rules_add($target,$rule,$exceptions);
	Config::setD('core.Auth.requires_auth',$target);
}


function fn_auth_add_rule_alt($rule,$alt,$exceptions)
{
	if($alt === false) return fn_auth_add_rule($rule,$exceptions);
	if(Config::getD(['core','Auth','requires_auth',$rule],false) === false)
		$rule = $alt;
	
	return fn_auth_add_rule($rule,$exceptions);
}


function fn_auth_add_global_rule($exceptions=Array(),$alt=false)
{
	$rule = $GLOBALS['__auth_rule_all__'];
	return fn_auth_add_rule_alt($rule,$alt,$exceptions);
}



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