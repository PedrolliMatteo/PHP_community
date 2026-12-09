<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica</title>
</head>
<body>
    
    <?php 
        require_once("navbar.php"); 
        require_once("db.php");
    ?>

    <?php

        $db = new Database();

        if ($_SERVER["REQUEST_METHOD"] === "POST") 
        {
            echo $_POST["nome"];
            $gattoSelezionato = $db->getGatto($_POST["nome"]);

            //questo non va, quindi getGatto() non va
            echo $gattoSelezionato->nome . " ";
            echo $gattoSelezionato->livello . " ";
            echo $gattoSelezionato->tipo_attacco;

            //devo fare richesta post con nuove info e creare gatto con nuove info
            $db->modifyGatto($gattoModificato, $gattoSelezionato->nome);

            header("Location: index.php");
            exit;
        }
    ?>

</body>
</html>