<?php


declare(strict_types=1);

require_once __DIR__ . '/database/connection.php';

$errors = [];

function validateInput(mixed $input): ?string
{
    // Prevent errors if the form sends an array instead of a string.
    if (!is_string($input)) {
        return null;
    }
    $trimmed_input = trim($input);

    if ($trimmed_input === '') {

        return null;
    } else {
        return $trimmed_input;
    }
}

function validateDate(string $date): ?DateTimeImmutable
{
    $converted_date = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

    if ($converted_date === false || $converted_date->format('Y-m-d') !== $date) {
        return null;
    } else {
        return $converted_date;
    }
}

//
if (isset($_POST['guest_username'], $_POST['check_in'], $_POST['check_out'], $_POST['room_id'])) {
    $guest_username = validateInput($_POST['guest_username']);
    $check_in = validateInput($_POST['check_in']);
    $check_out = validateInput($_POST['check_out']);
    $room_id = validateInput($_POST['room_id']);

    if ($guest_username === null) {
        $errors[] = "Username is missing or invalid";
    }

    if ($check_in === null) {
        $errors[] = "Check-in is missing";
    }

    if ($check_out === null) {
        $errors[] = "Check-out is missing";
    }

    if ($room_id === null) {
        $errors[] = "Choose a room!";
    }
} else {
    $errors[] = "Required booking information is missing";
}


if (empty($errors)) {

    $check_in_date = validateDate($check_in);
    $check_out_date = validateDate($check_out);

    if ($check_in_date === null) {
        $errors[] = "Invalid check-in date";
    }

    if ($check_out_date === null) {
        $errors[] = "Invalid check-out date";
    }

    if (empty($errors)) {

        $min_date = new DateTimeImmutable('2027-01-01');
        $max_date = new DateTimeImmutable('2027-01-31');


        if ($check_in_date < $min_date || $check_in_date > $max_date) {
            $errors[] = "Check-in must be within January 2027";
        }

        if ($check_out_date < $min_date || $check_out_date > $max_date) {
            $errors[] = "Check-out must be within January 2027";
        }

        if ($check_out_date <= $check_in_date) {
            $errors[] = "Check-out must be after check-in";
        }
    }

    if (empty($errors)) {


        $date_difference = $check_in_date->diff($check_out_date);

        $nights = $date_difference->days;


        $statement = $database->prepare('SELECT * FROM rooms WHERE id = :room_id');
        $statement->execute([
            ':room_id' => $room_id
        ]);

        $room = $statement->fetch(PDO::FETCH_ASSOC);

        if ($room === false) {
            $errors[] = "Invalid room selection";
        } else {
            $room_cost = $nights * $room['price_per_night'];
            
        }
    }
}

