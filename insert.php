<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserimento</title>
</head>
<body>

    <?php 
        require_once("navbar.php"); 
        require_once("db.php");
        require_once("gatto.php");
    ?>
    
    <br><br>

    <form action="insert.php" method="post">
        Inserimento gatto:
        <ul>
            <li>
                Nome: 
                <input type="text" name="nome">
            </li>
            <li>
                Livello:
                <input type="number" name="livello"> 
            </li>
            <li>
                Tipo di attacco: 
                <select name="tipo_attacco">
                    <option value="singolo">singolo</option>
                    <option value="area">area</option>
                </select>
            </li>
        </ul>
        <button type="submit">Invio</button>
    </form>

    <!-- inserimento gatto -->
    <?php
        // Esegue il codice quando viene inviato il form.
        if ($_SERVER["REQUEST_METHOD"] === "POST") 
        {
            // Legge i dati inseriti nel form.
            $nome = $_POST["nome"] ?? "";
            $livello = $_POST["livello"] ?? "";
            $tipo_attacco = $_POST["tipo_attacco"] ?? "";

            /*
            // Si collega al database MySQL.
            $pdo = new PDO(
                "mysql:host=db;dbname=scuola;",
                getenv("DB_USER"),
                getenv("DB_PASSWORD")
            );

            // Prepara la query di inserimento.
            $sql = "INSERT INTO Gatto (nome, livello, tipo_attacco)
                    VALUES (?, ?, ?)";
            $query = $pdo->prepare($sql);
            // Inserisce i dati al posto dei quattro punti interrogativi.
            $query->execute([$nome, $livello, $tipo_attacco]);
            */

            $db = new Database();

            // array associativo
            $gatto = new Gatto([
                "nome" => $nome,
                "livello" => $livello,
                "tipo_attacco" => $tipo_attacco
            ]);

            $db->insertGatto($gatto);

            // Evita di ripetere l'inserimento aggiornando il browser.
            header("Location: index.php?registrato=1");
            exit;
        }
    ?>

    
</body>
</html>