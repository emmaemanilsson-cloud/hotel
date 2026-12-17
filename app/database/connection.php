<?php

declare(strict_types=1);

$database = new PDO('sqlite:' . __DIR__ . '/database.db');

$database->exec("PRAGMA foreign_keys = ON");