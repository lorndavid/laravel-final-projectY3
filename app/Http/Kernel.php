<?php

protected $routeMiddleware = [
  // ...
  'role.guard' => \App\Http\Middleware\RoleGuard::class,
];
