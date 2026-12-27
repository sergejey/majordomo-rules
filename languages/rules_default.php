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

/* end module names */


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
