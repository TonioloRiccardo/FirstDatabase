<?php 
    $pdo = new PDO(
        "mysql:host=db;dbname=scuola",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );

    if($_SERVER["REQUEST_METHOD"] === "POST") {
        $nome = $_POST["nome"];
        $citta = $_POST["citta"];
        $via = $_POST["via"];
        $civico = $_POST["civico"];

        $sql = "INSERT INTO ristoranti (nome, citta, via, civico) VALUES (?, ?, ?, ?)";
        $query = $pdo->prepare($sql);
        $query->execute([$nome, $citta, $via, $civico]);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <input type="text" name="nome" placeholder="Nome del ristorante">
        <input type="text" name="citta" placeholder="Città">
        <input type="text" name="via" placeholder="Via">
        <input type="number" name="civico" placeholder="Civico">
        <button type="submit">Aggiungi Ristorante</button>
    </form>

    <div>
        <h2>Ristoranti</h2>
        <?php 
    
            $sql = "SELECT * FROM ristoranti";
            $query = $pdo->query($sql);
            $ristoranti = $query->fetchAll(PDO::FETCH_ASSOC);

            foreach($ristoranti as $ristorante) {
                echo "<p>{$ristorante['nome']} - {$ristorante['citta']} - {$ristorante['via']} - {$ristorante['civico']}</p>";
            }
        ?>
    </div>
</body>
</html>