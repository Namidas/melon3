<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Rules and Exceptions related functions./*%br%*/
	For the sake of simplicity this documentation will mostly refer to rules, but both (rules and exceptions) internally are/work just the same except that one flags a subject as valid (/*%em%*/rules/*%/em%*/) and the other one flags the same subject as invalid (/*%em%*/exceptions/*%/em%*/)./*%br%*//*%br%*/
	
	/*%em%*/Subjects/*%/em%*/ are (exclusively for now) strings that need to 'pass' these sets of rules and/or exceptions and this is done via different regexes (automatically constructed from the rules)./*%br%*//*%br%*/
	
	/*%em%*/Rules/*%/em%*/ are plain string or regexes to check against the subject.
/*%/docs%*/



/*%$global = '__rule_all_regex__'%*/
/*%$currentMap = "$rel_pkg/$global"%*/
/*%docs
	map="$rel_pkg/$global"
	type='global'
	%*/
	Global regex to determine an /*%em%*/all/any/*%/em%*/ value./*%br%*/
	No real reason to change (or use) this./*%br%*//*%br%*/
	
	Accessed, of course, via the /*%php%*/$GLOBALS/*%/php%*/ as /*%php%*/$GLOBALS['__rule_all_regex__']/*%/php%*/.
/*%/docs%*/
//$GLOBALS['__rule_all__'] = '/\*+((([\/]$)|$))/';
//$GLOBALS['__rule_all__'] = '*';
$GLOBALS['__rule_all_regex__'] = '/.+/';


/*%$function = 'fn_rules_check'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Checks if the provided subject passess the given set of rules./*%br%*/
	This functions returns an array with the boolean result at index 0 and an associative array with details on the rules that passed the check and the exceptions that did not, so it is highly recommended to use with /*%php%*/list($result,$details)/*%/php%*/./*%br%*/
	Check /*%a map="$rel_pkg/fn_rules_eval/result:details/"%*/fn_rules_eval/*%/a%*/ for more information on the results details member.
	/*%docs_params type='function'%*/
		/*%docs_param name='\$subject' type=['string','array']%*/
			Array of strings (or a single raw string) representing subjects to check against the provided rules.
		/*%/docs_param%*/
		/*%docs_param name='\$rules' type=['string','array']%*/
			Rule or array of rules to check./*%br%*/
			When this value is a string, then it is treated as a single rule without exceptions./*%br%*/
			When this value is an array, then each array key is treated as rule and the corresponding array value is treated as an exception (or array of exceptions).
		/*%/docs_param%*/
		/*%docs_param name='\$opts' type='array' default=[]%*/
			Array of configuration options for the function./*%br%*/
			These are actually the options (internally) passed down to /*%a map="$rel_pkg/fn_rules_eval"%*/fn_rules_eval/*%/a%*/ so be sure to check /*%a map=$rel_pkg|cat:'/fn_rules_eval/\$opts'%*/those options/*%/a%*/.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_rules_check($subject,$rules,$opts=Array())
{
	$debug = false;
	
	//__vdump("fn_rules_check","check",$check,"-----","rules => exceptions",$rules);
	
	if($debug) __vdump("fn_rules_check",$subject,$rules,"opts",$opts);
	
	$result = false;
	$data = Array(
		'rules' => Array(),
		'exceptions' => Array(),
	);
	
	if($debug) __vdump("RULES",$rules);
	
	if(is_string($subject)) $subject = [$subject];
	if(is_string($rules)) $rules = [$rules => []];
	
	foreach($rules as $rule => $exceptions)
	{
		if(is_string($rule)) $rule = [$rule];
		if(is_string($exceptions)) $exceptions = [$exceptions];
		
		if($debug) __vdump("- empiezo a chequear",$ruleKey,$args,"exceptions",$ruleException,"--",$action,"---");
		
		$tempRes = fn_rules_eval($subject,$rule,$opts);
		if($tempRes !== false)
		{
			if($debug) __vdump("TRUE SOBRE RULE KEY");
			$data['rules'] = $tempRes;
			$result = true;
		}
		else if($debug) __vdump("*** todo bien con esta regla");
		
		if($debug) __vdump("pre-res de reglas:" . ($deny? "true":"false"));
		
		if($debug) __vdump("CHECKEE TODAS LAS REGLAS Y EL RESULTADO ES DENY",$deny);
		
		if($result)
		{
			if($debug) if(!empty($exceptions)) __vdump("CHEQUEO EXCEPTIONS",$ruleException);
			$tempRes = fn_rules_eval($subject,$exceptions,$opts);
			if($tempRes !== false)
			{
				if($debug) __vdump("TRUE SOBRE RULE EXCEPTIONS");
				$data['exceptions'] = $tempRes;
				$result = false;
			}
			
			if($debug) __vdump("res despues de las excepciones:" . ($deny? "true":"false")."\n\n\n");
		}
	}
	if($debug) __vdump("FIN",$result,$data);
	return Array($result,$data);
}


/*%$function = 'fn_rules_eval'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Evaluates the given subject against the provided set of rules./*%br%*/
	This function either returns boolean /*%php%*/false/*%/php%*/ (if the check failed), or an associative array with /*%a link='result:details'%*/result details/*%/a%*/ (in the case of success)./*%br%*/
	/*%em%*/This function checks strings/*%/em%*/ not the pair rule/exception, if you need that, then use /*%a map="$rel_pkg/fn_rules_check"%*/fn_rules_check/*%/a%*/ instead.
	
	/*%docs_params type='function'%*/
		/*%docs_param name='\$subjects' type=['string','array']%*/
			Array of strings (or a single raw string) representing subjects to check against the provided rules.
		/*%/docs_param%*/
		/*%docs_param name='\$rules' type=['string','array']%*/
			Rule or array of rules to check./*%br%*/
			When this value is a string, then it is treated as a single rule without exceptions.
		/*%/docs_param%*/
		/*%docs_param name='\$opts' type='array' default=[]%*/
			Array of configuration options for the function./*%br%*/
			Check /*%a map="$rel_pkg/fn_rules_eval_get_opts"%*/fn_rules_eval_get_opts/*%/a%*/ for further details.
		/*%/docs_param%*/
	/*%/docs_params%*/
	
	/*%docs_section
		name='result:details'
		title='Rule check result details'
		%*/
		If the check fails, this function returns boolean /*%php%*/false/*%/php%*/./*%br%*/
		When successful, this functions returns an array with the following info:
		/*%docs_params%*/
			/*%docs_param name='rule' type='string'%*/
				Checked rule.
			/*%/docs_param%*/
			/*%docs_param name='subject' type='string'%*/
				Checked subject.
			/*%/docs_param%*/
			/*%docs_param name='matches' type='array'%*/
				Full list of regex matches.
			/*%/docs_param%*/
			/*%docs_param name='q' type='int'%*/
				Total amount of matches.
			/*%/docs_param%*/
		/*%/docs_params%*/
	/*%/docs_section%*/
/*%/docs%*/
function fn_rules_eval($subjects,$rules,$opts=Array())
{
	$opts = fn_rules_eval_get_opts($opts);
	
	$result = Array();
	
	$matchedOne = false;
	if(!empty($rules))
		foreach($rules as $rule)
		{
			if($matchedOne && $opts['match_first']) continue;
			foreach($subjects as $subject)
			{
				if($matchedOne && $opts['match_first']) continue;
				//__vdump("RULE",$rule,"SUBJECT",$subject);
				$match_func = 'preg_match';
				if($opts['match_all'] === true) $match_func .= '_all';
				$matches = Array();
				$match_func_args = Array(
					'/' . str_replace('/','\/',$rule) . '/',
					$subject,
					&$matches,
					$opts['flags'],
					$opts['offset']
				);
				$q = call_user_func_array($match_func,$match_func_args);
				//__vdump("regex result",$q);
				if($q)
				{
					$result[] = Array(
						'rule' => $rule,
						'subject' => $subject,
						'matches' => $matches,
						'amnt' => $q,
					);
					$matchedOne = true;
				}
			}
		}
	return empty($result) ? false : $result;
}


/*%$function = 'fn_rules_add'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	Appends the given rule and exceptions to the given target./*%br%*/
	If the rule already exists, then it only appends the exceptions to it.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$target' type='array'%*/
			Array of rules to append to.
		/*%/docs_param%*/
		/*%docs_param name='\$rule' type='string'%*/
			Rule to append to the list of rules or if it already exists, rule to append the exceptions to.
		/*%/docs_param%*/
		/*%docs_param name='\$exceptions' type='array' default=[]%*/
			Array of rule exceptions to append to the given rule.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_rules_add(&$target,$rule,$exceptions=Array())
{
	if(!isset($target[$rule]))
		$target[$rule] = Array();
	$target[$rule] = array_merge($target[$rule],$exceptions);
}


/*%$function = 'fn_rules_add_alt'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	Same as /*%a map="$rel_pkg/fn_rules_add"%*/fn_rules_add/*%/a%*/ only it takes an extra param /*%php%*/$alt/*%/php%*/ with an alternative rule to append if the main rule does not exist./*%br%*/
	Useful (for instance) to append global rules or exceptions, but only if the global rule exists.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$target' type='array'%*/
			Array of rules to append to.
		/*%/docs_param%*/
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
function fn_rules_add_alt(&$target,$rule,$alt,$exceptions=[])
{
	if($alt === false) return fn_rules_add($target,$rule,$exceptions);
	if(!isset($target[$rule])) return fn_rules_add($target,$alt,$exceptions);
}


/*%$function = 'fn_rules_add_global'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	Appends exceptions to the global rule (/*%em%*/matches anything/*%/em%*/), or appends the exceptions to the given /*%a link='\$alt'%*/alternative rule/*%/a%*/ if it is not yet defined.
	/*%docs_params type='function'%*/
		/*%docs_param name='&\$target' type='array'%*/
			Array of rules to append to.
		/*%/docs_param%*/
		/*%docs_param name='\$exceptions' type='array' default=[]%*/
			Array of rule exceptions to append to the given rule.
		/*%/docs_param%*/
		/*%docs_param name='\$alt' type=['boolean','string'] default=false%*/
			Alternative rule to append to./*%br%*/
			When this param is /*%php%*/false/*%/php%*/ then the global rule will be created on the fly.
		/*%/docs_param%*/
	/*%/docs_params%*/
/*%/docs%*/
function fn_rules_add_global(&$target,$exceptions=Array(),$alt=false)
{
	$rule = $GLOBALS['__rule_all_regex__'];
	return fn_rules_add_alt($target,$rule,$alt,$exceptions);
}


/*%$function = 'fn_rules_eval_get_opts'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	Returns the default eval options for rules checks merged with the given custom options (if any).
	/*%docs_params type='function'%*/
		/*%docs_param name='\$opts' type='array' default=[]%*/
			Array of custom options.
		/*%/docs_param%*/
	/*%/docs_params%*/
	The default returned array is as follows:
	/*%docs_params%*/
		/*%docs_param name='flags' type='int' default=0%*/
			Used by /*%a href='https://www.php.net/manual/en/function.preg-match.php'%*/preg_match/*%/a%*/ and /*%a href='https://www.php.net/manual/en/function.preg-match-all.php'%*/preg_match_all/*%/a%*/, check those for further details.
		/*%/docs_param%*/
		/*%docs_param name='offset' type='int' default=0%*/
			Used by /*%a href='https://www.php.net/manual/en/function.preg-match.php'%*/preg_match/*%/a%*/ and /*%a href='https://www.php.net/manual/en/function.preg-match-all.php'%*/preg_match_all/*%/a%*/, check those for further details.
		/*%/docs_param%*/
		/*%docs_param name='match_all' type='boolean' default=false%*/
			Whether to match a single result or all of them, in the end wheter to use /*%php%*/preg_match/*%/php%*/ or /*%php%*/preg_match_all/*%/php%*/.
		/*%/docs_param%*/
		/*%docs_param name='match_first' type='boolean' default=true%*/
			Wether to ignore any other rule/exception after finding a first match./*%br%*/
			In general, you would use /*%php%*/true/*%/php%*/ for rules (no need to check any more after a successful match) and /*%php%*/false/*%/php%*/ when checking for exceptions (you want to make sure that /*%em%*/no/*%/em%*/ exception matches the subject)./*%br%*/
			On the other hand, you would only care about this option if you are evaluating rules/exceptions manually with /*%a map="$rel_pkg/fn_rules_eval"%*/fn_rules_eval/*%/a%*/, when using /*%a map="$rel_pkg/fn_rules_check"%*/fn_rules_check/*%/a%*/ this will be configured and done automatically.
		/*%/docs_param%*/
	/*%/docs_params%*/
	These default options get merged with /*%php%*/Config::getD('core.Rules.eval_opts',[])/*%/php%*/ (so you can override default options through the project config) and then merged with the param /*%php%*/$opts/*%/php%*/ for further specific customizations.
/*%/docs%*/
function fn_rules_eval_get_opts($opts=Array())
{
	return array_merge(Array(
		'flags' => 0,
		'offset'=> 0,
		
		'match_all' => false,
		'match_first' => true,
	),Config::getD('core.Rules.eval_opts',[]),$opts);
}


/*%$function = 'fn_rules_construct_subjects'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	return='array'
	%*/
	/*%todo%*/DOCUMENT THIS/*%/todo%*/
/*%/docs%*/
function fn_rules_construct_subjects(/*$val1,$separator1,$val2,$separator2,.....*/)
{
	$debug = false;
	
	$res = [];
	$args = func_get_args();
	
	if($debug) __vdump("CONSTRUCT CHECKS",$args);
	
	fn_rules_construct_subjects_loop($args,$checks,$res);
	if($debug) __vdump("construct checks END",$res);
	
	return $res;
}


/*%$function = 'fn_rules_construct_subjects_loop'%*/
/*%$currentMap = "$rel_pkg/$function"%*/
/*%docs
	map="$rel_pkg/$function"
	type='function'
	%*/
	/*%todo%*/DOCUMENT THIS/*%/todo%*/
/*%/docs%*/
function fn_rules_construct_subjects_loop(&$args,&$checks,&$res,$baseCheck='')
{
	$argCount = empty($args) ? 0 : count($args);
	if($argCount < 1) return $res;
	
	$value = array_shift($args);
	$separator = empty($args) ? '' : array_shift($args);
	$emptySeparator = $separator === '';
	$lastArg = empty($args);
	
	if(!is_array($value)) $value = [$value];	
	foreach($value as $val)
	{
		$currCheck = "{$baseCheck}{$val}";
		$res[] = $currCheck;
		if(!$emptySeparator)
		{
			$currCheck = "{$baseCheck}{$val}{$separator}";
			$res[] = $currCheck;
		}
		if(!$lastArg) fn_rules_construct_subjects_loop($args,$checks,$res,$currCheck);
	}
}

?>