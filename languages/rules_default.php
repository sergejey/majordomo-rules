<?php


$dictionary=array(

'RULES'=>'Rules',
'CONDITIONS'=>'Conditions',
'ACTIONS'=>'Actions', 
'IF'=>'IF',
'THEN'=>'THEN',
'AND'=>'AND',
'OR'=>'OR',
'ACTIVE'=>'Active',
'CONDITION'=>'Condition',
'VALUE_UPDATED'=>'[value updated]',

'RULES_ADVANCED_CONDITION'=>'Advanced condition',
'RULES_CONDITION_TYPE'=>'CONDITION_TYPE:',
	'RULES_LOG_ERROR_IN_CODE' => 'Error in rule code: %s',
	'RULES_LOG_ERROR_EXCEPTION' => 'Error: exception %s, %s.',
/* end module names */



);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
