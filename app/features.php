<?php

declare(strict_types=1);

require_once __DIR__ . '/database/connection.php';

$statement = $database->query('SELECT * FROM features');

$features = $statement->fetchAll(PDO::FETCH_ASSOC);
