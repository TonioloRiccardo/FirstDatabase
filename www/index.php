<?php 
    require_once 'ristorante.php';

    $pdo = new PDO(
        "mysql:host=db;dbname=scuola",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I più buoni ristoranti d'Italia</title>
</head>
<body>
    <div>
        <h1>I più buoni ristoranti d'Italia</h1>
    </div>
    <div style="display: flex; gap: 10px;">
        <form action="inserisci.php">
            <input type="submit" value="Aggiungi ristorante">
        </form>
        <form action="eliminazione.php">
            <input type="submit" value="Elimina ristorante">
        </form>
        <form action="modifica.php">
            <input type="submit" value="Modifica ristorante">
        </form>
    </div>
    <br>
    <div>
        <?php 
            $sql = "SELECT * FROM ristoranti";
            $query = $pdo->query($sql);
            $ristoranti = Ristorante::mapRistoranti($query->fetchAll(PDO::FETCH_ASSOC));

            foreach($ristoranti as $ristorante) {
                echo "<li>{$ristorante->getNome()} - {$ristorante->getCitta()} {$ristorante->getVia()} {$ristorante->getCivico()}</li>";
            }
        ?>
    </div>
</body>
</html>