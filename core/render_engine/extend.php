<?php

/*%_API_PKG_NAME_%*/::reqCore('LiteralOutput');

$modifiers = Array(
	'encode' => 'smarty_modifier_encode',
	'_loutput' => '_loutput',

	'call_user_func_array' => 'call_user_func_array',

	'str_replace' => 'str_replace',
	'is_string' => 'is_string',

	'fn_std_array' => 'fn_std_array',
	'get_object_vars' => 'get_object_vars',
	'__arrg' => '__arrg',
	'array_implode' => 'implode',
	'ksort' => function($array,$flags=SORT_REGULAR) { ksort($array,$flags); return $array; },
	'array_merge' => 'array_merge',
	'array_unique' => 'array_unique',
	'fn_array_unset_keys' => function ($array,$keys,$unsetValue=_ARRAY_UNSET_VALS_FALSE_)
									{ return fn_array_unset_keys($array,$keys,$unsetValue); }
);

$blocks = Array(
	'style' => 'smarty_block_style'
);

foreach($modifiers as $k => $v)
	$this->smarty->registerPlugin(Smarty\Smarty::PLUGIN_MODIFIER, $k, $v);
	
foreach($blocks as $k => $v)
	$this->smarty->registerPlugin(Smarty\Smarty::PLUGIN_BLOCK, $k, $v);

?>