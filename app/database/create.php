<?php

declare(strict_types=1);

$database = new PDO('sqlite:' . __DIR__ . '/database.db');

$database->exec("CREATE TABLE IF NOT EXISTS rooms(
                    id INTEGER PRIMARY KEY,
                    name TEXT NOT NULL,
                    type TEXT NOT NULL CHECK (type IN ('budget', 'standard', 'luxury')) UNIQUE,
                    price_per_night INTEGER NOT NULL CHECK (price_per_night > 0),
                    description TEXT,
                    image_path TEXT)"
                    );