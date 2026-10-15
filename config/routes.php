<?php
/**
 * Routes configuration
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * DashedRoute inflects the dashed URL segments to the camelBacked action
     * names (e.g. /sobre-su-obra -> FrontendController::sobreSuObra()).
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Frontend', 'action' => 'index']);
        $builder->connect('/{action}', ['controller' => 'Frontend']);
        $builder->connect('/{action}/', ['controller' => 'Frontend']);
        $builder->connect('/{action}/{slug}', ['controller' => 'Frontend'])->setPass(['slug']);
        // $builder->connect('/{page}', ['controller' => 'Frontend', 'action' => 'pages'])->setPass(['page']);

        // $builder->connect('/pages/*', ['controller' => 'Pages', 'action' => 'display']);

        $builder->fallbacks(DashedRoute::class);
    });

    $routes->prefix('Admin', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Users', 'action' => 'index']);
        $builder->setExtensions(['json', 'xml']);
        // All routes here will be prefixed with `/admin`
        // And have the prefix => Admin route element added.
        $builder->fallbacks(DashedRoute::class);
    });
};
