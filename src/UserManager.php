<?php

class userManager {
    private array $users = [];

    public function addUser(User $user): void {
        $this->users[] = $user;
    }

    public function findByEmail(string $email): ?User {
        foreach ($this->users as $user){
            if ($user->getByEmail() === $email){
                return $user;
            }
        }
        return null;
    }
    
    public function getAdmins(): array {
        $admins = [];
        foreach ($this->users as $user){
            if ($user->getRole() === "Admin"){
                $admins[] = $user;
            }
        }
        return $admins;
    }

}