<?php
/**
 * Front controller: every request starts here (D-Q12).
 */

require dirname(__DIR__) . '/app/bootstrap.php';

Session::start();
Lang::init();
Auth::init();

Router::dispatch(require dirname(__DIR__) . '/config/routes.php');
