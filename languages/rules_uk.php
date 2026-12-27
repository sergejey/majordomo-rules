<?php


$dictionary=array(

'RULES'=>'Правила',
'CONDITIONS'=>'Умови',
'ACTIONS'=>'Дії',
'IF'=>'ЯКЩО',
'THEN'=>'ТОДІ',
'AND'=>'І',
'OR'=>'АБО',
'ACTIVE'=>'Активно',
'CONDITION'=>'Умова',
'VALUE_UPDATED'=>'[значення оновилося]',
'RULES_ADVANCED_CONDITION'=>'Розширена умова',
'RULES_CONDITION_TYPE'=>'Тип умови:',
/* end module names */

);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
