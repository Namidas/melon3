<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */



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

function _loutput($text)
{
	return new LiteralOutput($text);
}

?>