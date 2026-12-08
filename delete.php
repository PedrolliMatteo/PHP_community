
<?php

    require_once("db.php");

    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") 
    {
        $nomeDaEliminare = $_POST["nome"] ?? "";

        if ($nomeDaEliminare !== "")
        {
            $db->deleteGatto($nomeDaEliminare);
        }

        header("Location: delete.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminazione</title>
</head>
<body>
    
    <?php require_once("navbar.php"); ?>

    <?php         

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
        <tr><th>Nome</th><th>Livello</th><th>Tipo di attacco</th><th> </th></tr>
        <?php   
            foreach ($lista as $gatto) 
            {
                echo "<tr>";
                echo "<td>" . $gatto->nome . "</td>";
                echo "<td>" . $gatto->livello . "</td>";
                echo "<td>" . $gatto->tipo_attacco . "</td>";
            ?>
            <form action="delete.php" method="post" onsubmit=" confirm('Vuoi davvero eliminare <?php echo $gatto->nome ?>?') ">
                <td>
                    <button type="submit" name="nome" value="<?php echo $gatto->nome ?>">elimina</button>
                </td>     
            </form>   
            <?php
            }
        }
        ?>
    </table>
    
</body>
</html>