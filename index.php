<?php

require __DIR__ . '/vendor/autoload.php';

use Bref\Context\Context;

return function ($event, Context $context) {
    $host = getenv('DB_HOST');

    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        getenv('DB_MASTER_USER'),
        getenv('DB_MASTER_PASSWORD'),
        [PDO::MYSQL_ATTR_SSL_CA => __DIR__ . '/global-bundle.pem']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $statements = [
        "CREATE DATABASE IF NOT EXISTS db_auth",
        "CREATE DATABASE IF NOT EXISTS db_booking",
        "CREATE DATABASE IF NOT EXISTS db_inventory",

        "CREATE USER IF NOT EXISTS 'svc_auth'@'%' IDENTIFIED BY '" . getenv('DB_AUTH_PASSWORD') . "' REQUIRE SSL",
        "ALTER USER 'svc_auth'@'%' IDENTIFIED BY '" . getenv('DB_AUTH_PASSWORD') . "' REQUIRE SSL",
        "CREATE USER IF NOT EXISTS 'svc_booking'@'%' IDENTIFIED BY '" . getenv('DB_BOOKING_PASSWORD') . "' REQUIRE SSL",
        "ALTER USER 'svc_booking'@'%' IDENTIFIED BY '" . getenv('DB_BOOKING_PASSWORD') . "' REQUIRE SSL",
        "CREATE USER IF NOT EXISTS 'svc_inventory'@'%' IDENTIFIED BY '" . getenv('DB_INVENTORY_PASSWORD') . "' REQUIRE SSL",
        "ALTER USER 'svc_inventory'@'%' IDENTIFIED BY '" . getenv('DB_INVENTORY_PASSWORD') . "' REQUIRE SSL",
        "CREATE USER IF NOT EXISTS 'svc_migrate'@'%' IDENTIFIED BY '" . getenv('DB_MIGRATE_PASSWORD') . "' REQUIRE SSL",
        "ALTER USER 'svc_migrate'@'%' IDENTIFIED BY '" . getenv('DB_MIGRATE_PASSWORD') . "' REQUIRE SSL",

        "GRANT ALL PRIVILEGES ON db_auth.* TO 'svc_auth'@'%'",
        "GRANT ALL PRIVILEGES ON db_booking.* TO 'svc_booking'@'%'",
        "GRANT ALL PRIVILEGES ON db_inventory.* TO 'svc_inventory'@'%'",

        "GRANT ALL PRIVILEGES ON db_auth.* TO 'svc_migrate'@'%'",
        "GRANT ALL PRIVILEGES ON db_booking.* TO 'svc_migrate'@'%'",
        "GRANT ALL PRIVILEGES ON db_inventory.* TO 'svc_migrate'@'%'",

        "FLUSH PRIVILEGES",
    ];

    $results = [];
    foreach ($statements as $sql) {
        $pdo->exec($sql);
        $results[] = "OK: $sql";
    }

    return ['status' => 'success', 'log' => $results];
};