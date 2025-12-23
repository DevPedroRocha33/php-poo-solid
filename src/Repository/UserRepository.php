<?php
namespace App\Repository;

class UserRepository {
    private array $users = [
        ['id' => 1, 'name' => 'Pedro'],
        ['id' => 2, 'name' => 'Alice']
    ];

    public function findById(int $id): ?array {
        foreach($this->users as $user) {
            if ($user['id'] === $id) return $user;
        }
        return null;
    }

    public function all(): array {
        return $this->users;
    }
}
