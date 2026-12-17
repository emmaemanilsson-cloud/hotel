<?php

declare(strict_types=1);

require_once __DIR__ . '/connection.php';

$database->exec("INSERT OR IGNORE INTO rooms (name, type, price_per_night)
                    VALUES ('Io', 'budget', 2),
                            ('Callisto', 'standard', 4),
                            ('Ganymede', 'luxury', 6)");

$database->exec("INSERT OR IGNORE INTO features (name, activity, tier)
                VALUES ('Sunrise Yoga', 'hotel-specific', 'economy'),
                        ('Coral Reef Diving', 'water', 'basic'),
                        ('Desert Stargazing', 'hotel-specific', 'basic'),
                        ('Elara Spa Package', 'hotel-specific', 'premium' )");
