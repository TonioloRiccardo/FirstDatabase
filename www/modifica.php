<?php 
    require_once 'ristorante.php';
    
    if(!isset($pdo)) {
        $pdo = new PDO(
            "mysql:host=db;dbname=scuola",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );
    }
    

    if($_SERVER["REQUEST_METHOD"] === "POST") {
        if(isset($_POST["modify"]) && $_POST["modify"] == "true") {
            $id = $_POST["id"];
            $nome = $_POST["nome"];
            $citta = $_POST["citta"];
            $via = $_POST["via"];
            $civico = $_POST["civico"];

            $sql = "SELECT * FROM ristoranti WHERE id = ? LIMIT 1"; 
            $stmt = $pdo->prepare($sql); 
            $stmt->execute([$id]);
            $modRistorante = Ristorante::mapRistoranti($stmt->fetchAll(PDO::FETCH_ASSOC)); 

            $finalNme = $nome != "" ? $nome : $modRistorante[0]->getNome();
            $finalCitta = $citta != "" ? $citta : $modRistorante[0]->getCitta();
            $finalVia = $via != "" ? $via : $modRistorante[0]->getVia();
            $finalCivico = $civico != "" ? $civico : $modRistorante[0]->getCivico();

            $sql = "UPDATE ristoranti SET nome = ?, citta = ?, via = ?, civico = ? WHERE id = ?";
            $query = $pdo->prepare($sql);
            $query->execute([$finalNme, $finalCitta, $finalVia, $finalCivico, $id]);

            $_POST["modify"] = "false";
            $id = null;
        }
        else {
            $id = $_POST["id"];
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I più buoni ristoranti d'Italia - Modifica</title>
</head>
<body>
    <div>
        <h1>I più buoni ristoranti d'Italia</h1>
    </div>
    <form action="index.php">
        <input type="submit" value="Torna alla lista">
    </form>
    <br>
    <h2>Modifica un ristorante</h2>
        <?php 
            $sql = "SELECT * FROM ristoranti";
            $query = $pdo->query($sql);
            $ristoranti = Ristorante::mapRistoranti($query->fetchAll(PDO::FETCH_ASSOC));
        ?>
        <?php for($i = 0; $i < count($ristoranti); $i++): ?>
            <div style="display: flex; gap: 20px;">
                <?php if($id != null && $id == $ristoranti[$i]->getId() && $_POST["modify"] == "false"): ?>
                    <form action="modifica.php" method="post" style="display: flex; gap: 20px;">
                        <input type="hidden" name="modify" value="true">
                        <input type="hidden" name="id" value="<?php echo $ristoranti[$i]->getId(); ?>">
                        <input type="text" name="nome" placeholder="<?php echo $ristoranti[$i]->getNome(); ?>">
                        <input type="text" name="citta" placeholder="<?php echo $ristoranti[$i]->getCitta(); ?>">
                        <input type="text" name="via" placeholder="<?php echo $ristoranti[$i]->getVia(); ?>">
                        <input type="number" name="civico" placeholder="<?php echo $ristoranti[$i]->getCivico(); ?>">
                        <button type="submit">MODIFICA</button>
                    </form>
                <?php else: ?>
                    <form action="modifica.php" method="post" style="display: flex; gap: 20px;">
                        <?php echo "<li>{$ristoranti[$i]->getNome()} - {$ristoranti[$i]->getCitta()} {$ristoranti[$i]->getVia()} {$ristoranti[$i]->getCivico()}</li>"; ?>
                        <input type="hidden" name="modify" value="false">
                        <button type="submit" name="id" value="<?php echo $ristoranti[$i]->getId(); ?>">Modifica</button>
                    </form> 
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </form>
</body>
</html>