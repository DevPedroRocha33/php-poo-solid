<?php
namespace App\Service;

use App\Repository\UserRepository;

class UserService {
    private UserRepository $repo;

    public function __construct(UserRepository $repo) {
        $this->repo = $repo;
    }

    public function getUser(int $id): array {
        $user = $this->repo->findById($id);
        if (!$user) throw new \Exception("User not found");
        return $user;
    }

    public function listUsers(): array {
        return $this->repo->all();
    }
}
