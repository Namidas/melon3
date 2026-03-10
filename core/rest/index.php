<?php

/*%license %*/

/*%$rel_pkg = 'core/Rest'%*/
/*%docs 
	map="$rel_pkg/"
	%*/
	Rest related functions and utilities./*%br%*/
	Upon initialization of this core the function /*%a map="$rel_pkg/fn_rest_check_history_table"%*/fn_rest_check_history_table/*%/a%*/ is run, which checks for rest history database table and creates it if it does not exist.
/*%/docs%*/

require_once(dirname(__file__) . '/latest.php');

?>