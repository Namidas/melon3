<?php

$distPath = __DIR__ . '/_dist/';
$docsPath = __DIR__ . '/../docs/';
$path = __DIR__ . '/';
//__vdump(glob("{$path}_dist/*.*"));

$v = '0.8.2.8';
$fv = "3.{$v}";

define('_PROJECT_TITLE_','melon3');
define('_PROJECT_NAME_','melon3');
define('_PROJECT_VERSION_',$v);
define('_PROJECT_FULLVERSION_',$fv);
define('_API_PKG_NAME_','M3');

$GLOBALS['_build'] = Array(
	'title' => _PROJECT_TITLE_,
	'name' => _PROJECT_NAME_,
	'version' => _PROJECT_FULLVERSION_,
	
	'build_source' => $path,
	'build_path' => $distPath,
	
	//globals for compiler smarty
	'smarty' => Array(
		'assigns' => Array(),
	),
	
	'compile' => Array(
		Array(
			'from' => Array(
				'glob' => '*.php',
				'dirs' => false,
				'step' => false,
				'base_path' => $path,
			)
		),
		
		"{$path}_build_inc/docs.php"
	),
	
	'compile_exclude' => Array(
		__DIR__ . '/_build.php',
		Array(
			'from' => Array(
				'glob' => ['_dist/*','_dist/*/*.*'],
				'dirs' => true, //set to true to copy empty dirs
				'files' => true,
				'step' => false,
				'base_path' => $path,
			)
		),
	),
	
	'copy' => Array(
		Array(
			'from' => Array(
				//'glob' => '*.php',
				'glob' => '*.*',
				'dirs' => false, //set to true to copy empty dirs
				'files' => true,
				'step' => false,
				'base_path' => $path,
			)
		),
	),
	
	'copy_exclude' => Array(
		Array(
			'from' => Array(
				'glob' => [
					'_*',
				],
				'dirs' => true, //set to true to copy empty dirs
				'files' => true,
				'step' => false,
				'base_path' => $path,
			)
		),
		//Array(
//			'from' => Array(
				//'glob' => [
//					'_dist/*.*',
					//'_dist/*/*.*'
					//'_dist/*.*',
					//'_dist/*/*.*'
				//],
				//'dirs' => true, //set to true to copy empty dirs
				//'files' => true,
				//'step' => false,
				//'base_path' => $path,
			//)
		//),
	),
	
	'compilers' => Array(
		'php' => Array(
			'handler' => 'fn_pkg_compile_smarty',
			'assigns' => Array(
				//I could have specific assigns here, but we'll use the global ones for smarty (above)
			)
		),
		'scss' => Array(),
	),
	
	'docs' => Array(
		'path' => $docsPath,
		//'build_path' =>  __DIR__ . '/_build_inc/',
		//'build_source' => 
		'formats' => Array(
			'html' => [
				//'single_file' => true,
				//'multiple_files' => true,
			],
		),
		
		'copy' => Array(
			Array(
				'from' => __DIR__ . '/_build_inc/docs_assets/',
				'to' => "{$docsPath}assets/",
			)
		),
		
		'compile' => Array(
			Array(
				'from' => Array(
					'glob' => '*.scss',
					'dirs' => false,
					'step' => false,
					'base_path' => "{$path}_build_inc/",
				),
				'to' => '#{path}/#{filename}.css'
			),
		),
	),
);

$_BUILD = &$GLOBALS['_build'];

?>