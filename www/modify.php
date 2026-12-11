<?php
    require_once("db.php");

    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") 
    {
        //echo $_POST["nome"];
        if(isset($_POST["nome"]))
        {
            $gattoSelezionato = $db->getGatto($_POST["nome"]);
        }
        elseif(isset($_POST["nome2"]))
        {
            $gattoModificato = new Gatto([
                "nome" => $_POST["nome2"],
                "livello" => $_POST["livello2"],
                "tipo_attacco" => $_POST["tipo_attacco2"]
            ]);

            //devo fare richesta post con nuove info e creare gatto con nuove info
            $db->modifyGatto($gattoModificato, $gattoSelezionato->nome);

            header("Location: index.php");
            exit;
        }

    }
?>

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
    ?>

    <form action="modify.php" method="post">
        <ul>
            <li>
                Nome: 
                <input type="text" name="nome2" value="<?php echo $gattoSelezionato->nome; ?>">
            </li>
            <li>
                Livello:
                <input type="number" name="livello2" value="<?php echo $gattoSelezionato->livello; ?>"> 
            </li>
            <li>
                Tipo di attacco: 
                <select name="tipo_attacco2">
                    <?php 
                        if($gattoSelezionato->livello == "singolo") 
                        {
                            echo '<option value="singolo" selected>singolo</option>';
                            echo '<option value="area">area</option>';
                        }
                        else
                        {
                            echo '<option value="singolo">singolo</option>';
                            echo '<option value="area" selected>area</option>';
                        }
                    ?>
                    
                </select>
            </li>
        </ul>
        <button type="submit">Modifica</button>
    </form>

</body>
</html>