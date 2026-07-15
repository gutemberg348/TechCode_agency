<?php
require_once dirname(__DIR__).'/config.php';
(new App\Controllers\PanelController())->index();
