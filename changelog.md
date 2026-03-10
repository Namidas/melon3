# melon3 / Version history

## v3.0.8.2.8  // 04.25.2024 > 09.12.2024

- added the **_\_PRODUCTION_\_** constant as mandatory (per project)
- "_libs_" are replaced/renamed by/to "_vendor_" (moving towards some sort of compatibility/implementation with/of composer)
    - "_/libs_" is no loger part of melon3 package (now: by default "_/vendor_" placed wherever)
	- "_API::reqLib($name)_" replaced by "*API::reqVendor('name@version', $options=Array(), &_$CONTEXT=null)*"
	- Changes (**absolutely**) everywhere because of this change
- complete overhaul on file structure (specially on _localhost_)
- totally revamped default project template, specially _config.php_ and file structure
- _API::version()_ now takes a param _$full=true_ to get the full or short version ("_3.x_" or "_x_" respectively)
- removed all the localhost logic of "*mods_gen*"
- "_libs/rest_" is now "_core/rest_"
- added global/common renderer options (merges with client-specific)
	- ended up removing this in favor of properly using the "_extends_"  option (for renderer configs) that includes '*' as one of the extensions (potentially, the first one), know your own framework, use things that are already there!
- added _core/RenderEngine.class.php_ (actually just cleaning code and special cases)
- rewritten both *core/Styles/fn_styles_array2scssmap*  and *core/JSON/fn_json_encode* to use *core/JSON/fn_print_var* instead of using their own logic (*fn_styles_array2scssmap* now renamed to *fn_styles_scss_encode*), this changed related to cleaning up the code and properly utilizing the tools already present in the framework
- added options 'separate_last', 'wrap_key', 'key_pre' and 'key_post' to *fn_print_var* options
- added core/Styles/fn_styles_css_encode (array to styles or variables)
- changed changelog file from a _TXT_ to _MD_
- changed the default value for the option '*pretty*' on fn_print_var to *!constant('_PRODUCTION_')* (by default will pretty print when not in production) (previously: *false*)
- *core/RenderEngine/extensions/style* got deprecated in past versions, but now it's back and more powerful than ever!
- renamed core/Styles/fn_styles_parseFile to fn_styles_parse
- now you can send raw content to fn_styles_parse() instead of just a filepath
- continued cleanning/conversion of double quotes into single quotes when string templates are not used.
- core/FileSystem/fn_filesystem_walkdir: added support for multiple globs *$options['glob']* using an array of strings (instead of plain *string*)
- core/FileSystem/fn_filesystem_walkdir: now *$options['dirs']* reffers to the globbed dirs, added *$options['step']* to call the callback on each walkdir steps
- core/FileSystem/fn_filesystem_walkdir: added *$initialBasePath*, *$options*, *$isDir* and *$isGlob* to the params of the callback function
- added *core/FileSystem/fn_filesystem_put_contents*, a function that wraps PHP's *file_put_contents* but does a path check first (and automatically creates it if it doesn't exist)
- added _core/RenderEngine->getRenderer()_ fetches current instance of renderer (by default a smarty), useful to add custom extensions
- removed all '.class' from cores filenames
- nuevas funciones de array y map with keys y saraza
- fn_filesystem_walkdir now takes a new option "base_path" that may replace param $base_path
- new *fn_filesystem_copydir*
- new *fn_filesystem_copy*, FileSystem::copy is now deprecated
- new *fn_string_normalize_path*
- fn_styles_css_encode $source can now be empty (and is by default)
- fn_styles_scss_encode $source can now be empty (and is by default)
- fn_url_remove_params $url can now be false to use current (as is so by default)
- fn_time_get_date_object is now fn_time_to_array
- added fn_time_from_array
- fn_time_parse_date_template is now fn_time_template
- new fn_array_filter_trim
- removed al hooking logic from fn_rest_set_client and moved it to fn_client_set
- deprecated param $reload for fn_rest_set_client
- moved/renamed $_REST_INIT into global $GLOBALS['REST_INIT'] and changed all related code
- added fn_rest_analize_url and fn_rest_get_settings
- added __lwr and __uppr
- added fn_auth_password_hash_benchmark
- added moduralization for core/Auth methods (check fn_auth_check)
- changed the way core/Auth can be customized (moved from using function prefixes, for instance to fetch user data, to plain straight forward callables, which can also be string function names)
- added configs for core.Array
- changes to fn_array_to_vars, now it has $glue and $forceArraySelector
- changes to concept and logic of core.Array.vars
- most of core/Array functions now take on additional configurations params, as well as available config core.Array
- changes on fn_array_filter_keys, now it takes both $accept and $deny
- fn_array_set now returns value instead of target
- fn_array_unset is now called fn_array_unset_keys, and now takes an additional param $unsetValue to rather reset the given keys instead of fully removing them (the former functionality of fn_array_unset_vals)
- new rewritten fn_array_unset to work with selectors (former functionality now part of fn_array_unset_keys)	
- fn_array_unset_vals now works exactly like fn_array_unset_keys but over a set of values (to unset) instead
- added fn_array_isset
- added wrapper __arri
- added fn_array_unsets (iterable fn_array_unset)
- added wrappers __arru and __arruu
- fn_array_append_value_prefix is now fn_array_prepend_value
- removed static class NArray and it's static methods are now fn_array_ functions:
	- fn_array_get
- static class API renamed to M3 (so API is free to use by any other implementation)
- added $once to API::reqVendor
- added fn_std_array and fn_std_set
- added trace_capture and trace_capture_each
- added core/Array/fn_array_key_exists
- added core/ConfigOptions
- added core/Array/... : fn_array_merge, fn_array_merge_recursive, ArrayReplace, ArrayPrepend
- should deprecate API::var_dump
- added client-specific automatic hooks and config core.Hooks.client_hooks (and related configs)


## v3.0.8.2.7  // 03.21.2024

- updated to PHP 8.2.12
- added version loader and manifest
- manifest with core and version definitions,
	- constants
		define('MELON3',true);
		define('MELON3_VERSION',$v);
		define('MELON3_FULLVERSION',$fv);