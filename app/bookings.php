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



//Check-in



   // $check_in_date = DateTimeImmutable::createFromFormat('!Y-m-d', $check_in);






    //guest, checkin, check out, room id, (features) gör en funktion där jag tar emot stringen namn eller datum. trimmar, kollar om det är en string. gör alla kollar i den, gör en funktion som kollar. skippa is_string. lägg all kontroll och tvättning i samma. iom att de kommer ge tillbaka samma.
    //Sedan gör separata feldata beroende ppå vad man vill ha tillbaka