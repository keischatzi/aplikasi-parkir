<?php

return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'My Web App',

    'components' => array(

        // DATABASE
        'db' => array(
            'connectionString' => 'mysql:host=mysql-ahmadsaviqfirda.alwaysdata.net;dbname=nama_database',
            'emulatePrepare' => true,
            'username' => 'ahmadsaviqfirda',
            'password' => 'PASSWORD_KAMU', // isi password database disini
            'charset' => 'utf8',
        ),

        // URL MANAGER (optional)
        'urlManager' => array(
            'urlFormat' => 'path',
            'showScriptName' => false,
        ),

        // ERROR HANDLER
        'errorHandler' => array(
            'errorAction' => 'site/error',
        ),

        // LOG
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(
                array(
                    'class' => 'CFileLogRoute',
                    'levels' => 'error, warning',
                ),
            ),
        ),
    ),

    'params' => array(
        'adminEmail' => 'kamu@email.com',
    ),
);