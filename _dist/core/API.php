<?php

/* here goes the license, check  smarty_tag_license on melon3_builder */


class M3
{
	static function version($full=true)
	{
		$_VERSION = constant($full ? 'MELON3_FULLVERSION' :'MELON3_VERSION');
		return $_VERSION;
	}
	
	static function reqCore($cores)
	{
		$corePath = dirname(__FILE__). '/';
		if(is_string($cores))
			$cores = [$cores];
		
		foreach($cores as $coreName)
			switch($coreName)
			{
				/*case 'RenderEngine':
					require_once(dirname(__FILE__) . '/render_engine/RenderEngine.php');
					break;*/
				default:
					$file = "{$coreName}.php";
					require_once($file);
					break;
			}
	}
	
	static function reqVendor($baseName,$options=Array(),&$_CONTEXT=null,$once=true)
	{
		$name = $baseName;
		$spl = explode('@',$name);
		$_VERSION = false;
		if(count($spl) > 1)
		{
			$name = $spl[0];
			$_VERSION = $spl[1];
		}
		
		$paths = Config::get('vendor_path',[]);
		if(empty($paths)) throw new Exception('M3::reqVendor / No vendor path',1);
		
		//load the first found (from the top, on the cascade of paths)
		$paths = array_reverse($paths);
		
		$loaded = false;
		foreach($paths as $path)
		{
			if($loaded) continue;
			$filePath = "{$path}{$name}/autoload.php";
			//__vdump("vendor {$baseName} / {$filePath}",$name,$_VERSION);
			if(is_readable($filePath))
			{
				if($once === true) require_once($filePath);
				else require($filePath);
				$loaded = true;
			}
		}
		
		if(!$loaded)
			throw new Exception("M3::reqVendor({$baseName}) - not found",2);
	}
	
	
	static function trace()
	{
		$args = func_get_args();
		if(count($args)) foreach($args as $k => $v) M3::trace_render($k,$v,0,true,Config::getD('core.API.trace_template'));
	}

	static function trace_render($key,$value,$templateData,$print=true,$prep=0,$header=false)
	{
		$k = $key; $v = $value;
		$mt = $header ? 5 : 0;
		
		$tplAssigns = Array(
			'first' => !$prep,
			'key' => $key,
			'value' => $value,
			'header' => $header,
			'print' => $print,
			'css' => Array(
				'margin-left' => $prep*12,
				'margin-top' => $mt,
				'border-left-width' => $prep*$prep
			)
		);
		
		$wrapper_open = M3::trace_render_item('wrapper.open',$templateData,$tplAssigns);
		$content = M3::trace_render_item('entry',$templateData,$tplAssigns);
		echo "<p class='trace" . (!$prep?" first":"") . "' style='margin-left:" . ($prep*12) . "px;margin-top:" . $mt . "px;border-left:" . $prep*$prep . "px solid #63ac80'>";
		if(!$header) echo "[<span class='key'>" . $k . "</span>] ";
		
		
		
		
		if(is_array($v))
		{
			echo '<span class="value">';
			echo "<i>ARRAY [" . count($v) . "]</i></p>";
			echo "</span>";
			if(count($v)) foreach($v as $kk => $vv) M3::trace_render($kk,$vv,$prep+1);
		}
		else
		{
			echo '<span class="value">';
			if(is_string($v) || is_numeric($v)) echo htmlspecialchars($v);
			else if(is_bool($v)) echo $v ? "true" : "false";
			echo "</span>";
			echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class='type'>| " . gettype($v) . " (" . strlen((string)$v) . ")</span>";
			echo "</p>";
		}
	}
	
	static function trace_render_item($name,$templateData,$tplAssigns)
	{
		$is_string = is_string($templateData);
		$res = '';
		
		$print_string = function($templateData,$tplAssigns)
		{
			return fn_string_template($templateData,$tplAssigns);
		};
		
		if($is_string) return $print_string($templateData,$tplAssigns);
		else
		{
			$data =  __arrg($name,$templateData,'');
			if(is_string($data)) return $print_string($data,$tplAssigns);
			else M3::trace_render_item_handle($data,$tplAssigns);
		}
		return $is_string ?  : __arrg($name,$templateData,''); echo "<p class='trace" . (!$prep?" first":"") . "' style='margin-left:" . ($prep*12) . "px;margin-top:" . $mt . "px;border-left:" . $prep*$prep . "px solid #63ac80'>";
	}
	
	static function trace_render_item_handle($data,$assigns)
	{
		$handler = __arru('handler',$data,false,'string');
		if($handler === false || $handler === 'string')
			return fn_string_template($data,$assigns);
		elseif(is_callable($handler)) return call_user_func_array($handler,[$data,$assigns]);
		else switch($handler)
		{
			case 'tpl':
				break;
		}
	}
	
	static function comment()
	{
		echo "<!--\n";
		$args = func_get_args();
		if(count($args)) foreach($args as $k => $v) var_dump($v);
		echo "\n-->";
	}

	static function pre_var_dump()
	{
		?><pre style="background-color: white;font-size:14px;color: black;line-height:120%;"><?php
		/*$args = func_get_args();
		if(count($args)) foreach($args as $k => $v) var_dump($v);*/
		call_user_func_array("API::var_dump",func_get_args());
		?></pre><?php
	}

	static function var_dump()
	{
		$args = func_get_args();
		if(count($args)) foreach($args as $k => $v) var_dump($v);
	}
	
	
	
	static function templateString($tpl,$data,$debug=false)
	{
		foreach($data as $k => $v) if(!is_array($v))
		{
			//API::trace($k,$v,$tpl);
			$tpl = @str_replace("#{".$k."}",$v,$tpl);
		}
		if($debug) API::trace($tpl,$data);
		return preg_replace('/#\{.*?\}/', '', $tpl);
	}
}

function __vdump() { return call_user_func_array("M3::var_dump",func_get_args()); }
function __pvdump() { return call_user_func_array("M3::pre_var_dump",func_get_args()); }
function __trace() { return call_user_func_array("M3::trace",func_get_args()); }
function __comment() { return call_user_func_array("M3::comment",func_get_args()); }

function __bpoint() { return call_user_func_array("M3::var_dump",array_merge(
	[
		'---------- (start) BREAK POINT',
		'--params start'
	],func_get_args(),
	['-- params end','--- backtrace start'],
	debug_backtrace(),["---------- (end) BREAK POINT"])); }

?>