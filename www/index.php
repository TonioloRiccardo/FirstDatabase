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
    <div style="display: flex; align-items: center; gap: 10px;">
        <h3>Cerca:</h3>
        <form action="index.php" method="post">
            <input type="text" name="search">
            <select name="filter">
                <option value="nome">Nome</option>
                <option value="citta">Città</option>
            </select>
            <input type="submit" value="Cerca">
        </form>
    </div>
    <br>
    <div>
        <?php 
            $ristoranti = [];

            if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search']) && $_POST['search'] !== '') {
                $search = $_POST['search'];
                $filter = $_POST['filter'];

                if($filter === 'nome') {
                    $sql = "SELECT * FROM ristoranti WHERE nome LIKE ?";
                } else {
                    $sql = "SELECT * FROM ristoranti WHERE citta LIKE ?";
                }

                $query = $pdo->prepare($sql);
                $query->execute(["%$search%"]);
                $ristoranti = Ristorante::mapRistoranti($query->fetchAll(PDO::FETCH_ASSOC));
            }
            else {
                $sql = "SELECT * FROM ristoranti";
                $query = $pdo->prepare($sql);
                $query->execute();
                $ristoranti = Ristorante::mapRistoranti($query->fetchAll(PDO::FETCH_ASSOC));
            }

            if(count($ristoranti) > 0) {
                foreach($ristoranti as $ristorante) {
                    echo "<li>{$ristorante->getNome()} - {$ristorante->getCitta()} {$ristorante->getVia()} {$ristorante->getCivico()}</li>";
                }
            } else {
                echo "Nessun ristorante trovato.";
            }

        ?>
    </div>
</body>
</html>