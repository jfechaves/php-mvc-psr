<?php

declare(strict_types=1);

return [
    'GET|/' => \App\Mvc\Controller\VideoListController::class,
    'GET|/novo-video' => \App\Mvc\Controller\VideoFormController::class,
    'POST|/novo-video' => \App\Mvc\Controller\NewVideoController::class,
    'GET|/editar-video' => \App\Mvc\Controller\VideoFormController::class,
    'POST|/editar-video' => \App\Mvc\Controller\EditVideoController::class,
    'GET|/remover-video' => \App\Mvc\Controller\DeleteVideoController::class,
    'GET|/login' => \App\Mvc\Controller\LoginFormController::class,
    'POST|/login' => \App\Mvc\Controller\LoginController::class,
    'GET|/logout' => \App\Mvc\Controller\LogoutController::class,
    'GET|/videos-json' => \App\Mvc\Controller\JsonVideoListController::class,
    'POST|/videos' => \App\Mvc\Controller\NewJsonVideoController::class,
];
