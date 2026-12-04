<?php 
    require_once 'ristorante.php';
    
    $pdo = new PDO(
        "mysql:host=db;dbname=scuola",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );

    if($_SERVER["REQUEST_METHOD"] === "POST") {
        $id = $_POST["id"];

        $sql = "DELETE FROM ristoranti WHERE id = ?";
        $query = $pdo->prepare($sql);
        $query->execute([$id]);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I più buoni ristoranti d'Italia - Eliminazione</title>
</head>
<body>
    <div>
        <h1>I più buoni ristoranti d'Italia</h1>
    </div>
    <form action="index.php">
        <input type="submit" value="Torna alla lista">
    </form>
    <br>
    <h2>Elimina un ristorante</h2>
    <form action="eliminazione.php" method="post">
        <?php 
            $sql = "SELECT * FROM ristoranti";
            $query = $pdo->query($sql);
            $ristoranti = Ristorante::mapRistoranti($query->fetchAll(PDO::FETCH_ASSOC));
        ?>
        <?php for($i = 0; $i < count($ristoranti); $i++): ?>
            <div style="display: flex; gap: 20px;">
                <?php echo "<li>{$ristoranti[$i]->getNome()} - {$ristoranti[$i]->getCitta()} {$ristoranti[$i]->getVia()} {$ristoranti[$i]->getCivico()}</li>"; ?>
                <button type="submit" name="id" value="<?php echo $ristoranti[$i]->getId(); ?>">Elimina</button>
            </div>
        <?php endfor; ?>
    </form>
</body>
</html>