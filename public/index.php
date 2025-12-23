<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Repository\UserRepository;
use App\Service\UserService;

$repo = new UserRepository();
$service = new UserService($repo);

print_r($service->listUsers());
print_r($service->getUser(1));
