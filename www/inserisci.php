<?php 
    require_once 'ristorante.php';
    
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
    <title>I più buoni ristoranti d'Italia - Inserimento</title>
</head>
<body>
    <div>
        <h1>I più buoni ristoranti d'Italia</h1>
    </div>
    <form action="index.php">
        <input type="submit" value="Torna alla lista">
    </form>
    <br>
    <h2>Inserisci un nuovo ristorante</h2>
    <form action="inserisci.php" method="post">
        <input type="text" name="nome" placeholder="Nome del ristorante">
        <input type="text" name="citta" placeholder="Città">
        <input type="text" name="via" placeholder="Via">
        <input type="number" name="civico" placeholder="Civico">
        <button type="submit">Aggiungi Ristorante</button>
    </form>
</body>
</html>