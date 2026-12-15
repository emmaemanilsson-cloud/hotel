<?php

declare(strict_types=1);

$database = new PDO('sqlite:' . __DIR__ . '/database.db');

$database->exec("PRAGMA foreign_keys = ON");

$database->exec("CREATE TABLE IF NOT EXISTS rooms(
                    id INTEGER PRIMARY KEY,
                    name TEXT NOT NULL,
                    type TEXT NOT NULL CHECK (type IN ('budget', 'standard', 'luxury')) UNIQUE,
                    price_per_night INTEGER NOT NULL CHECK (price_per_night > 0),
                    description TEXT,
                    image_path TEXT)"
                    );

$database->exec("CREATE TABLE IF NOT EXISTS features(
                    id INTEGER PRIMARY KEY,
                    name TEXT NOT NULL,
                    activity TEXT NOT NULL CHECK (activity IN ('water', 'games', 'media', 'hotel-specific')),
                    tier TEXT NOT NULL CHECK (tier IN ('economy', 'basic', 'premium', 'superior')),
                    description TEXT,
                    image_path TEXT,
                    UNIQUE (activity, tier))"
                    );

$database->exec("CREATE TABLE IF NOT EXISTS bookings(
                    id INTEGER PRIMARY KEY,
                    room_id INTEGER NOT NULL,
                    guest_username TEXT NOT NULL,
                    check_in TEXT NOT NULL,
                    check_out TEXT NOT NULL,
                    total_cost INTEGER NOT NULL CHECK (total_cost > 0),
                    CHECK (check_in < check_out),
                    FOREIGN KEY (room_id) REFERENCES rooms(id))"
                    );

$database->exec("CREATE TABLE IF NOT EXISTS booking_features(
                    booking_id INTEGER NOT NULL,
                    feature_id INTEGER NOT NULL,
                    PRIMARY KEY (booking_id, feature_id),
                    FOREIGN KEY (booking_id) REFERENCES bookings(id),
                    FOREIGN KEY (feature_id) REFERENCES features(id))"
                    );                    