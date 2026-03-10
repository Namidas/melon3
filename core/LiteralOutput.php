<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	LiteralOutput class and helpers.
/*%/docs%*/


/*%docs 
	map="$rel_pkg/LiteralOutput"
	type='class'
	%*/
	LiteralOutput class, construct instances providing the content text, or access it later via public /*%php%*/$text/*%/php%*/ member./*%br%*/
	This class simply works as a string wrapper to be later used with the core/JSON functions to avoid string wrapping./*%br%*//*%br%*/
	
	For instance...
	/*%php class='solo'%*///write some javascript on the fly...
$func = '() => \'hello world\'';
$funcLO = new LiteralOutput($func);
/*
you could also use the _loutput wrapper, like this...
$funcLO = _loutput($func);
*/

$obj = Array(
	'some_member' => 'u there?',
	'some_method' => $func,
	'some_method_code' => $funcLO,
);

echo json_encode($obj);
/* this is 'wrong', it would output 'some_method_code' as a string...
result:
{
	some_member: 'u there?',
	some_method: '() => \'hello world\'',
	some_method_code: '() => \'hello world\''
}*/

echo fn_json_encode($obj);
/* core/JSON/fn_json_encode recognizes instances of LiteralOutput and outputs them as unwrapped raw text...
result:
{
	some_member: 'u there?',
	some_method: '() => \'hello world\'',
	some_method_code: () => 'hello world'
}/*%/php%*/
	/*%todo%*/falta aca tener algo lindo para representar OOP/*%/todo%*/
/*%/docs%*/
class LiteralOutput
{
	public $text = '';
	
	public function __construct($text)
	{
		$this->text = $text;
	}
	
	public function __toString()
	{
		return $this->text;
	}
}

/*%docs 
	map="$rel_pkg/_loutput"
	type='function'
	return='LiteralOutput'
	%*/
	LiteralOutput class wrapper, returns a new instance with the given content.
	
	/*%php class='solo'%*/$instance = _loutput("'hello world'");
	
//is the same as...
$instance = new LiteralOutput("'hello world'");/*%/php%*/
/*%/docs%*/
function _loutput($text)
{
	return new LiteralOutput($text);
}

?>