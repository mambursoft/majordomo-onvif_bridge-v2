<?php
$dictionary=array(
'ONVIF_BRIDGE_ENDPOINT'=>'Адреса API',
'ONVIF_BRIDGE_METHOD'=>'HTTP-метод',
'ONVIF_BRIDGE_TOKEN'=>'Токен доступу',
'ONVIF_BRIDGE_REGION'=>'Регіон / маршрут',
'ONVIF_BRIDGE_TRACKING'=>'Номер відправлення',
'ONVIF_BRIDGE_PAYLOAD'=>'Шаблон POST-запиту',
'ONVIF_BRIDGE_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'ONVIF_BRIDGE_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}