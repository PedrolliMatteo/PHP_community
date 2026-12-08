<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comunità gattara</title>
</head>
<body>
    
    <?php 
        require_once("navbar.php"); 
        require_once("db.php");
    ?>

    <!-- nome, livello, vita, attacco, tipo di attacco, tempo di attacco, raggio di attacco, velocità, ricarica -->

    <?php           //RICHIESTA DATI

/*
        // Connessione al database.
        $pdo = new PDO(
            "mysql:host=db;dbname=scuola;charset=utf8mb4",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );

        // Seleziona tutti i gatti, senza leggere le password.
        $sql = "SELECT nome, livello, tipo_attacco FROM Gatto ORDER BY nome";

        $query = $pdo->query($sql);

        // Recupera i gatti come oggetti.
        $gatti = $query->fetchAll(PDO::FETCH_OBJ);
        */

        $db = new Database();

        $lista = $db->getGatti();
        

        if (count($lista) == 0) 
        {
            echo "<p>Nessun gatto registrato.</p>";
            return;
        }
        else
        {
            
    ?>

    <table style="border-spacing: 30px; text-align: left;">
        <tr><th>Nome</th><th>Livello</th><th>Tipo di attacco</th></tr>
        <?php   
            // Stampa i dati di ogni gatto.
            foreach ($lista as $gatto) 
            {
                echo "<tr><td>" . $gatto->nome . "</td>";
                echo "<td>" . $gatto->livello . "</td>";
                //echo "<p>Vita: " . htmlspecialchars($gatto->vita) . "</p>";
                //echo "<p>Attacco: " . htmlspecialchars($gatto->attacco) . "</p>";
                echo "<td>" . $gatto->tipo_attacco . "</td></tr>";
                //echo "<p>Tempo di attacco: " . htmlspecialchars($gatto->tempo_attacco) . "</p>";
                //echo "<p>Raggio di attacco: " . htmlspecialchars($gatto->raggio_attacco) . "</p>";
                //echo "<p>Velocità: " . htmlspecialchars($gatto->velocità) . "</p>";
                //echo "<p>Ricarica: " . htmlspecialchars($gatto->ricarica) . "</p>";
            }
        }
        ?>
    </table>

</body>
</html>