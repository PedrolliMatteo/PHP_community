<?php

    //classe per gestire il database e fare i metodi usando Gatto

    require_once("gatto.php");


    class Database
    {
        private PDO $pdo;

        // construct -> connessione al database
        public function __construct()
        {
            $this->pdo = new PDO(
                "mysql:host=db;dbname=scuola;charset=utf8mb4",
                getenv("DB_USER"),
                getenv("DB_PASSWORD")
            );
        }

        public function getGatti()
        { 
            $sql = "SELECT nome, livello, tipo_attacco FROM Gatto ORDER BY nome";
            $query = $this->pdo->query($sql);

            // i gatti diventano array associativi (righe)
            $righe = $query->fetchAll(PDO::FETCH_ASSOC);

            $gatti = [];
            foreach ($righe as $riga)
            {
                $gatti[] = new Gatto($riga);
            }

            return $gatti;
        }

        public function getGatto(string $nome)
        { 
            $sql = "SELECT * FROM Gatto WHERE nome = ?";
            $query = $this->pdo->prepare($sql);
            $query->execute([$nome]);

            $riga = $query->fetchAll(PDO::FETCH_ASSOC);
            $prova = new Gatto($riga);

            return $prova;
        }

        public function insertGatto(Gatto $gatto)
        {
            $sql = "INSERT INTO Gatto (nome, livello, tipo_attacco)
                    VALUES (?, ?, ?)";
            $query = $this->pdo->prepare($sql);

            // inserisce i dati al posto dei punti interrogativi.
            $query->execute([
                $gatto->nome, 
                $gatto->livello, 
                $gatto->tipo_attacco
            ]);
        }

        public function modifyGatto(Gatto $gatto, $nomeVecchio)
        {
            $sql = "UPDATE Gatto SET nome = ?, livello = ?, tipo_attacco = ? WHERE nome = ?";
            $query = $this->pdo->prepare($sql);

            $query->execute([
                $gatto->nome, 
                $gatto->livello, 
                $gatto->tipo_attacco,
                $nomeVecchio
            ]);
        }

        public function deleteGatto(string $nome)
        {
            $sql = "DELETE FROM Gatto WHERE nome = ?";
            $query = $this->pdo->prepare($sql);

            $query->execute([$nome]);
        }
    }

?>