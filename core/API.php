<?php

/*%license %*/

/*%docs 
	map="$rel_pkg/"
	%*/
	Home of the main melon3 API: the static class /*%em%*//*%_API_PKG_NAME_%*//*%/em%*/.
/*%/docs%*/

/*%$function = _API_PKG_NAME_%*/
/*%$currentMap = "$rel_pkg/$function/"%*/
/*%docs
	map=$currentMap
	type='class'
	%*/
	Global static class with utils and info on the current /*%em%*/melon3/*%/em%*/ installation and implementation.
	
	/*%docs_class_definition%*/
		/*%docs_class_member
			type='method-static'
			name='version'
			return='string'
			%*/
			Returns /*%em%*/melon3/*%/em%*/ version.
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$full' type='boolean' default=true%*/
					When /*%php%*/true/*%/php%*/ it returns constant /*%php%*/MELON3_FULLVERSION/*%/php%*/ (currently /*%em%*//*%_PROJECT_FULLVERSION_%*//*%/em%*/), constant /*%php%*/MELON3_VERSION/*%/php%*/ otherwise (currently /*%em%*//*%_PROJECT_VERSION_%*//*%/em%*/).
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='reqCore'
			%*/
			Loads a melon3 core package.
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$cores' type=['string','array']%*/
					Core/s to load./*%br%*/
					Either a string with a single core package name, or an array of strings with multiple core packages names to load.
				/*%/docs_param%*/
			/*%/docs_params%*/
			/*%docs_examples%*/
				/*%docs_example title='Load a single core package'%*/
					/*%docs_example_src%*//*%_API_PKG_NAME_%*/::reqCore('String')/*%/docs_example_src%*/
				/*%/docs_example%*/
				/*%docs_example title='Load multiple core packages'%*/
					/*%docs_example_src%*//*%_API_PKG_NAME_%*/::reqCore(['String','Array'])/*%/docs_example_src%*/
				/*%/docs_example%*/
			/*%/docs_examples%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='reqVendor'
			%*/
			Loads a vendor library (outsourced)./*%br%*/
			This function uses paths from config /*%php%*/'vendor_path'/*%/php%*/ and loads the first one found from top to bottom.
			/*%php class='solo'%*/$paths = Config::get('vendor_path');/*%/php%*//*%br%*//*%br%*/
			
			When /*%php%*/$paths/*%/php%*/ is empty it throws a /*%php%*/'/*%_API_PKG_NAME_%*/::reqVendor / No vendor path'/*%/php%*/ exception, with code /*%php%*/1/*%/php%*/./*%br%*//*%br%*/
			
			When no valid loader path con be found  it throws a /*%php%*/"/*%_API_PKG_NAME_%*/::reqVendor({$baseName}) - not found"/*%/php%*/ exception, with code /*%php%*/2/*%/php%*/.
			
			/*%todo%*/hacer que esto sea más compatible con composer/*%/todo%*/
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$baseName' type='string'%*/
					Vendor to load./*%br%*/
					Can be in the form of /*%em%*/name/*%b%*/@/*%/b%*/version/*%/em%*/ to require a specific version.
				/*%/docs_param%*/
				/*%docs_param name='\$options' type='array' default=[]%*/
					Additional options that will be available to the vendor loader through the variable /*%php%*/$options/*%/php%*/.
				/*%/docs_param%*/
				/*%docs_param name='&\$_CONTEXT' type='mixed' default=null%*/
					Loading context, available to the vendor loader through the variable /*%php%*/$_CONTEXT/*%/php%*/.
				/*%/docs_param%*/
				/*%docs_param name='\$once' type='boolean' default=true%*/
					Wether to load using /*%php%*/require_once/*%/php%*/ (when /*%php%*/true/*%/php%*/, by default) or /*%php%*/require/*%/php%*/ (when /*%php%*/false/*%/php%*/)
				/*%/docs_param%*/
			/*%/docs_params%*/
			/*%docs_examples%*/
				/*%docs_example title='Load a vendor package'%*/
					/*%docs_example_src%*//*%_API_PKG_NAME_%*/::reqVendor('smarty')/*%/docs_example_src%*/
				/*%/docs_example%*/
				/*%docs_example title='Load a vendor with version number'%*/
					/*%docs_example_src%*//*%_API_PKG_NAME_%*/::reqVendor('some-vendor@3.2');/*%/docs_example_src%*/
					/*%docs_example_src%*//*%_API_PKG_NAME_%*/::reqVendor('another-vendor@latest');/*%/docs_example_src%*/
				/*%/docs_example%*/
			/*%/docs_examples%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='trace'
			%*/
			Prints a /*%em%*/templated/*%/em%*/ version of the given data, something of a /*%i%*/pretty/*%/i%*/ version of /*%php%*//*%_API_PKG_NAME_%*/::var_dump/*%/php%*/./*%br%*//*%/br%*/
			Template data taken from config /*%php%*/'core.API.trace_template'/*%/php%*/.
			
			/*%docs_params type='method-static'%*/
				/*%docs_param name='...' type='mixed'%*/
					Any number of arguments with data to be print.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='trace_tpl'
			%*/
			Prints a /*%em%*/templated/*%/em%*/ version of the given data, something of a /*%i%*/pretty/*%/i%*/ version of /*%php%*//*%_API_PKG_NAME_%*/::var_dump/*%/php%*/./*%br%*//*%/br%*/
			Template data always assumed to be the last param provided.
			
			/*%docs_params type='method-static'%*/
				/*%docs_param name='...' type='mixed'%*/
					Any number of arguments with data to be print.
				/*%/docs_param%*/
				/*%docs_param name='\$template' type=['string','array']%*/
					Template data to be used./*%br%*//*%br%*/
					When this value is a string aosdija osdijasd
					When an array tiene un $type
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
		
		/*%docs_class_member
			type='method-static'
			name='trace_capture'
			%*/
			Same as /*%a map=$rel_pkg|cat:'/'|cat:_API_PKG_NAME_|cat:'/trace'%*//*%_API_PKG_NAME_%*/::trace/*%/a%*/ but returns the output as a string instead of actually printing it.
			/*%docs_params type='method-static'%*/
				/*%docs_param name='...' type='mixed'%*/
					Any number of arguments with data to be print and captured.
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
	
		/*%docs_class_member
			type='method-static'
			name='trace_render'
			%*/
			Renders the trace content for the given key and value./*%br%*/
			This functions runs recursively on any iterable data.
			/*%info%*/This function prints the given html template templateHelper function of /*%a map=$rel_map|cat:'/'|cat:_API_PKG_NAME_|cat:'/trace'%*//*%_API_PKG_NAME_%*/::trace/*%/a%*/, use that instead./*%/info%*/
			/*%docs_params type='method-static'%*/
				/*%docs_param name='\$key' type='string'%*/
					Current data key.
				/*%/docs_param%*/
				/*%docs_param name='\$value' type='mixed'%*/
					Current data content.
				/*%/docs_param%*/
				/*%docs_param name='\$prep' type='integer' default=0%*/
					Current depth level (internal).
				/*%/docs_param%*/
				/*%docs_param name='\$header' type='boolean' default=false%*/
					Wether to take header into account on margin values (internal).
					/*%todo%*/que carajos?/*%/todo%*/
				/*%/docs_param%*/
			/*%/docs_params%*/
		/*%/docs_class_member%*/
	/*%/docs_class_definition%*/
	/*%todo%*/terminar de documentar y reescribir API/*%/todo%*/
/*%/docs%*/
class /*%_API_PKG_NAME_%*/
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
		if(empty($paths)) throw new Exception('/*%_API_PKG_NAME_%*/::reqVendor / No vendor path',1);
		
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
			throw new Exception("/*%_API_PKG_NAME_%*/::reqVendor({$baseName}) - not found",2);
	}
	
	
	static function trace()
	{
		$args = func_get_args();
		if(count($args)) foreach($args as $k => $v) /*%_API_PKG_NAME_%*/::trace_render($k,$v,0,true,Config::getD('core.API.trace_template'));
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
		
		$wrapper_open = /*%_API_PKG_NAME_%*/::trace_render_item('wrapper.open',$templateData,$tplAssigns);
		$content = /*%_API_PKG_NAME_%*/::trace_render_item('entry',$templateData,$tplAssigns);
		echo "<p class='trace" . (!$prep?" first":"") . "' style='margin-left:" . ($prep*12) . "px;margin-top:" . $mt . "px;border-left:" . $prep*$prep . "px solid #63ac80'>";
		if(!$header) echo "[<span class='key'>" . $k . "</span>] ";
		
		
		
		
		if(is_array($v))
		{
			echo '<span class="value">';
			echo "<i>ARRAY [" . count($v) . "]</i></p>";
			echo "</span>";
			if(count($v)) foreach($v as $kk => $vv) /*%_API_PKG_NAME_%*/::trace_render($kk,$vv,$prep+1);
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
			else /*%_API_PKG_NAME_%*/::trace_render_item_handle($data,$tplAssigns);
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

function __vdump() { return call_user_func_array("/*%_API_PKG_NAME_%*/::var_dump",func_get_args()); }
function __pvdump() { return call_user_func_array("/*%_API_PKG_NAME_%*/::pre_var_dump",func_get_args()); }
function __trace() { return call_user_func_array("/*%_API_PKG_NAME_%*/::trace",func_get_args()); }
function __comment() { return call_user_func_array("/*%_API_PKG_NAME_%*/::comment",func_get_args()); }

function __bpoint() { return call_user_func_array("/*%_API_PKG_NAME_%*/::var_dump",array_merge(
	[
		'---------- (start) BREAK POINT',
		'--params start'
	],func_get_args(),
	['-- params end','--- backtrace start'],
	debug_backtrace(),["---------- (end) BREAK POINT"])); }

?>