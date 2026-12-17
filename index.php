<?php
require_once __DIR__ . '/app/features.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL ELARA</title>
</head>

<body>
    <main>
        <h2 class="heading-form">Book your stay</h2>
        <form action="/app/bookings.php" method="POST">
            <label for="guest_username">username</label>
            <input id="guest_username" type="text" name="guest_username" placeholder="username" required>

            <label for="check_in">Check in</label>
            <input id="check_in" type="date" min="2027-01-01" max="2027-01-30" name="check_in" required>
            <label for="check_out">Check out</label>
            <input id="check_out" type="date" min="2027-01-02" max="2027-01-31" name="check_out" required>

            <label for="room_id">Choose your room here</label>
            <select id="room_id" name="room_id" required>
                <option value="">Choose your room</option>
                <option value="1">Io - Budget</option>
                <option value="2">Callisto - Standard</option>
                <option value="3">Ganymede - Luxury</option>
            </select>
            <fieldset>
                <legend>Enhance your stay</legend>
                <?php foreach ($features as $feature) : ?>
                <input type="checkbox" id="feature-<?php echo $feature['id'] ?>" name="features[]" value="<?php echo $feature['id'] ?>" />
                <label for="feature-<?php echo $feature['id'] ?>"><?php echo htmlspecialchars($feature['name']) ?></label>
                <?php endforeach ?>

            </fieldset>

        </form>


    </main>

</body>

</html>