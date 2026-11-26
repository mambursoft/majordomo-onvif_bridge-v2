<?php
$dictionary=array(
'ONVIF_BRIDGE_ENDPOINT'=>'API endpoint',
'ONVIF_BRIDGE_METHOD'=>'HTTP method',
'ONVIF_BRIDGE_TOKEN'=>'Access token',
'ONVIF_BRIDGE_REGION'=>'Region / route',
'ONVIF_BRIDGE_TRACKING'=>'Tracking number',
'ONVIF_BRIDGE_PAYLOAD'=>'POST payload template',
'ONVIF_BRIDGE_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'ONVIF_BRIDGE_LAST'=>'Last result',
'ONVIF_BRIDGE_PROFILE_TOKEN'=>'ONVIF profile token',
'ONVIF_BRIDGE_RTSP_URL'=>'RTSP URL',
'ONVIF_BRIDGE_EVENTS_MODE'=>'Events mode',
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}