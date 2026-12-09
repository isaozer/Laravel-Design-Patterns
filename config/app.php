<?php

return [
 'name'=>env('APP_NAME','Laravel'), 'env'=>env('APP_ENV','production'), 'debug'=>(bool)env('APP_DEBUG',false), 'url'=>env('APP_URL','http://localhost'), 'timezone'=>'Europe/Istanbul', 'locale'=>env('APP_LOCALE','tr'), 'fallback_locale'=>env('APP_FALLBACK_LOCALE','en'), 'faker_locale'=>env('APP_FAKER_LOCALE','tr_TR'), 'key'=>env('APP_KEY'), 'cipher'=>'AES-256-CBC', 'previous_keys'=>[], 'maintenance'=>['driver'=>env('APP_MAINTENANCE_DRIVER','file'),'store'=>env('APP_MAINTENANCE_STORE','database')],
];
