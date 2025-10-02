<?php

    $hotels = [

        [
            'name' => 'Hotel Belvedere',
            'description' => 'Hotel Belvedere Descrizione',
            'parking' => true,
            'vote' => 4,
            'distance_to_center' => 10.4
        ],
        [
            'name' => 'Hotel Futuro',
            'description' => 'Hotel Futuro Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 2
        ],
        [
            'name' => 'Hotel Rivamare',
            'description' => 'Hotel Rivamare Descrizione',
            'parking' => false,
            'vote' => 1,
            'distance_to_center' => 1
        ],
        [
            'name' => 'Hotel Bellavista',
            'description' => 'Hotel Bellavista Descrizione',
            'parking' => false,
            'vote' => 5,
            'distance_to_center' => 5.5
        ],
        [
            'name' => 'Hotel Milano',
            'description' => 'Hotel Milano Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 50
        ],
    ];

    $parking_filter = isset($_GET["parking"]) ? filter_var($_GET["parking"], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null;
    $vote_filter = isset($_GET["vote"]) ? filter_var($_GET["vote"], FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE) : null;

    if ($parking_filter !== null) {
        $hotels = array_filter($hotels, function ($var) use ($parking_filter) { return ($var["parking"] == $parking_filter);});
    }

    if ($vote_filter !== null) {
        $hotels = array_filter($hotels, function ($var) use ($vote_filter) { return ($var["vote"] >= $vote_filter);});
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="text-center">
            <h1 class="mt-3">PHP Hotel</h1>
            <p>Stampare tutti i nostri hotel con tutti i dati disponibili</p>
        </div>

        <form action="./" method="GET">
            <div class="d-flex gap-3">
                <div class="col">
                    <div class="mb-3">
                        <label for="parkingInput" class="form-label">Con il parcheggio:</label>
                        <select
                            class="form-select form-select"
                            name="parking"
                            id="parkingInput"
                        >
                            <option value="null" <?php echo ($parking_filter === null) ? 'selected' : ''; ?>>Seleziona ...</option>
                            <option value="true" <?php echo ($parking_filter === true) ? 'selected' : ''; ?>>Sì</option>
                            <option value="false" <?php echo ($parking_filter === false) ? 'selected' : ''; ?>>No</option>
                        </select>
                    </div>
                
                
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="voteInput" class="form-label">Voto:</label>
                        <input
                            type="number"
                            name="vote"
                            id="voteInput"
                            class="form-control"
                            placeholder="Seleziona ..."
                            aria-describedby="helpId"
                            max="5"
                            min="1"
                            value="<?php echo ($vote_filter !== null) ? $vote_filter : ''; ?>"
                        />
                    </div>
                </div>
            </div>
            <div class="w-100 m-auto text-center">
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Invia
                </button>
            </div>
        </form>
        
        <hr>

        <?php if (count($hotels) == 0): ?>

        <div class="container text-center">
            <h2>Nessun risultato</h2>
        </div>

        <?php else: ?>

        <div
            class="table-responsive"
        >
            <table
                class="table"
            >
                <thead>
                    <tr>
                        <th scope="col"> </th>
                        <?php
                        foreach($hotels as $hotel) {
                            echo "<th scope=\"col\">" . $hotel["name"] . "</th>";
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <tr class="">
                        <td scope="row">Description</td>
                        <?php
                        foreach($hotels as $hotel) {
                            echo "<td>" . $hotel["description"] . "</td>";
                        }
                        ?>
                    </tr>
                    <tr class="">
                        <td scope="row">Parking</td>
                        <?php
                        foreach($hotels as $hotel) {
                            echo "<td>" . ($hotel["parking"] ? "Yes" : "No") . "</td>";
                        }
                        ?>
                    </tr>
                    <tr class="">
                        <td scope="row">Vote</td>
                        <?php
                        foreach($hotels as $hotel) {
                            echo "<td>" . $hotel["vote"] . "</td>";
                        }
                        ?>
                    </tr>
                    <tr class="">
                        <td scope="row">Distance to center</td>
                        <?php
                        foreach($hotels as $hotel) {
                            echo "<td>" . $hotel["distance_to_center"] . " km</td>";
                        }
                        ?>
                    </tr>
                </tbody>
            </table>
        </div>

        <?php endif; ?>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>