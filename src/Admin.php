<?php

class Admin extends User {

    private array $permissions = [];

    public function __construct(
        $id,
        string $name,
        string $email,
        string $password,
        string $permissionsString = ""
    ) {

        parent::__construct($id, $name, $email, $password);

        if ($permissionsString) {
            $this->permissions = array_map(
                'trim',
                explode(",", $permissionsString)
            );
        }
    }

    public function addPermission(string $permission): void {

        if (!in_array($permission, $this->permissions)) {
            $this->permissions[] = $permission;
        }
    }

    public function hasPermission(string $permission): bool {
        return in_array($permission, $this->permissions);
    }

    public function getRole(): string {
        return "Admin";
    }

    public function getLabel(): string {
        return "Admin: " . $this->name;
    }
}