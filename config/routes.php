<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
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

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Task routes. The URLs match the other sandboxes instead of CakePHP's
         * default /tasks/view/{id} style. HTML forms send PATCH and DELETE
         * through FormHelper's hidden `_method` field. `/tasks/new` must come
         * before `/tasks/{id}`.
         */
        $builder->connect('/', 'Tasks::index', ['_name' => 'tasks:index']);
        $builder->get('/tasks/new', 'Tasks::add', 'tasks:new');
        $builder->post('/tasks', 'Tasks::add', 'tasks:create');
        $builder->get('/tasks/{id}', 'Tasks::view', 'tasks:view')->setPass(['id']);
        $builder->get('/tasks/{id}/edit', 'Tasks::edit', 'tasks:edit')->setPass(['id']);
        $builder->connect('/tasks/{id}', 'Tasks::edit', ['_name' => 'tasks:update'])
            ->setMethods(['PATCH', 'PUT'])
            ->setPass(['id']);
        $builder->delete('/tasks/{id}', 'Tasks::delete', 'tasks:delete')->setPass(['id']);

        // Health check: 200 when the application boots (see HealthController).
        $builder->get('/up', ['controller' => 'Health', 'action' => 'show'], 'health');
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
