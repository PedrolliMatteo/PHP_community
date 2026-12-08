
<?php

    //classe con var e costruttore
    
    class Gatto
    {
        public $nome, $livello, $tipo_attacco;

        // (array $riga = []) se l'array può essere vuoto
        public function __construct(array $riga = []) 
        {
            // cerca la chiave "nome" nell'array associativo
            // ?? controlla che valore!=null e che esiste valore, 
            // in caso valore==null, allora valore=""
            $this->nome = $riga["nome"] ?? "";
            $this->livello = $riga["livello"] ?? 0;
            $this->tipo_attacco = $riga["tipo_attacco"] ?? "";
        }
    }

?>