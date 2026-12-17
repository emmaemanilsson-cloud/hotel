<?php

require_once __DIR__ . '/database/connection.php';

$statement = $database->query('SELECT * FROM rooms');

$rooms = $statement->fetchAll(PDO::FETCH_ASSOC);