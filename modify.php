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
            <form action="modify.php" method="post">
                <td>
                    <button type="submit" name="nome" value="<?php echo $gatto->nome ?>">modifica</button>
                </td>     
            </form>   
            <?php
            }
        }
        ?>
    </table>
    

</body>
</html>