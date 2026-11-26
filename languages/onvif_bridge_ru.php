<?php
$dictionary=array(
'ONVIF_BRIDGE_ENDPOINT'=>'Адрес API',
'ONVIF_BRIDGE_METHOD'=>'HTTP-метод',
'ONVIF_BRIDGE_TOKEN'=>'Токен доступа',
'ONVIF_BRIDGE_REGION'=>'Регион / маршрут',
'ONVIF_BRIDGE_TRACKING'=>'Номер отправления',
'ONVIF_BRIDGE_PAYLOAD'=>'Шаблон POST-запроса',
'ONVIF_BRIDGE_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'ONVIF_BRIDGE_LAST'=>'Последний результат',
'ONVIF_BRIDGE_PROFILE_TOKEN'=>'Токен профиля ONVIF',
'ONVIF_BRIDGE_RTSP_URL'=>'RTSP-адрес потока',
'ONVIF_BRIDGE_EVENTS_MODE'=>'Режим событий',
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}