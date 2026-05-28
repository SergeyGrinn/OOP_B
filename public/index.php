<?php

require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/Admin.php';
require_once __DIR__ . '/../src/UserManager.php';

try {
    //User object creation
$user1 = new User(1, "John Code", "john.code@example.com", "password123");

$user2 = new User(3, "Alice Debuggers", "alice.debug@example.net", "debugpass");
    
$admin = new Admin(
    1,
    "Alice Admin",
    "alice.admin@example.com",
    "adminpassword",
    "edit, delete"
);

//Adding permissions to admin
$admin->addPermission("manage_users");
$admin->addPermission("edit_content");
$admin->addPermission("view_reports");

//Output
echo "User - " . $user1->getLabel() . " ||| Role: " . $user1->getRole() . "<br>";
echo "User - " . $user2->getLabel() . " ||| Role: " . $user2->getRole() . "<br>";
echo "Admin - " . $admin->getLabel() . " ||| Role: " . $admin->getRole() . "<br>";

echo "Admin permission: " . ($admin->hasPermission("manage_users") ? "true" : "false") . "<br>";
echo "Admin permission: " . ($admin->hasPermission("create_content") ? "true" : "false") . "<br>";

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();
}