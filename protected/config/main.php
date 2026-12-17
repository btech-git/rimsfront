<?php

// uncomment the following to define a path alias
// Yii::setPathOfAlias('local','path/to/local-folder');
// This is the main Web application configuration. Any writable
// CWebApplication properties can be configured here.
return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'RIMS Front End',
    'timezone' => 'Asia/Jakarta',
    // preloading 'log' component
    'preload' => array('log'),
    // autoloading model and component classes
    'import' => array(
        'application.models.*',
        'application.components.*',
    ),
    'modules' => array(
        // uncomment the following to enable the Gii tool

        'gii' => array(
            'class' => 'system.gii.GiiModule',
            'password' => 'rims123',
            // If removed, Gii defaults to localhost only. Edit carefully to taste.
            'ipFilters' => array('127.0.0.1', '::1'),
        ),
        'frontEnd',
        'master',
        'attendance' => array(
            // Face distance at or below this counts as a match (face-api.js default 0.6, lower is stricter).
            'matchThreshold' => 0.5,
            // Reject clock in/out when GPS accuracy is worse than this (meters). 0 = never reject, just record and flag it.
            'maxLocationAccuracy' => 0,
            // Locations less accurate than this (meters) are flagged as approximate in the HR log.
            'warnLocationAccuracy' => 300,
            // RBAC items allowed to enroll faces and read reports (superusers always can).
            'adminRoles' => array('director', 'attendanceAdmin'),
            // The best face match must beat the next closest employee by this much, otherwise it is rejected as ambiguous.
            'identifyMargin' => 0.06,
            // Optional: lock the public clock page to approved devices. Open attendance/clock/index&key=<value> once on each device.
            'kioskKey' => '',
        ),
    ),
    // application components
    'components' => array(
        'user' => array(
            // enable cookie-based authentication
            'allowAutoLogin' => true,
        ),
        'authManager' => array(
            'class' => 'CDbAuthManager',
            'assignmentTable' => 'AuthAssignment2',
            'itemChildTable' => 'AuthItemChild2',
            'itemTable' => 'AuthItem2',
            
        ),
        // uncomment the following to enable URLs in path-format
        /*
          'urlManager'=>array(
          'urlFormat'=>'path',
          'rules'=>array(
          '<controller:\w+>/<id:\d+>'=>'<controller>/view',
          '<controller:\w+>/<action:\w+>/<id:\d+>'=>'<controller>/<action>',
          '<controller:\w+>/<action:\w+>'=>'<controller>/<action>',
          ),
          ),

          'db'=>array(
          'connectionString' => 'sqlite:'.dirname(__FILE__).'/../data/testdrive.db',
          ), */
        // uncomment the following to use a MySQL database
        'db' => array(
            'connectionString' => 'mysql:host=localhost;dbname=raperind_db',
            'emulatePrepare' => true,
            'username' => 'root',
            'password' => 'Strike*Force1',
            'charset' => 'utf8',
        ),
        'errorHandler' => array(
            // use 'site/error' action to display errors
            'errorAction' => 'site/error',
        ),
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(
                array(
                    'class' => 'CFileLogRoute',
                    'levels' => 'error, warning',
                ),
            // uncomment the following to show log messages on web pages
            /*
              array(
              'class'=>'CWebLogRoute',
              ),
             */
            ),
        ),
    ),
    // application-level parameters that can be accessed
    // using Yii::app()->params['paramName']
    'params' => array(
        // this is used in contact page
        'adminEmail' => 'webmaster@example.com',
    ),
);
