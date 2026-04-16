<?php
    trait Rate {
        public int $rate;

        public function getRate() {
            return $this -> rate;
        }
    }
    
    class Genre {
        public string $nome;
        public string $descrizione;

        public function __construct(string $_nome, string $_descrizione) {
            $this -> nome = $_nome;
            $this -> descrizione = $_descrizione;
        }
    }



    class Movie {
        public string $nome;
        public string $regista;
        public int $anno_uscita;
        public array $genre;
        use Rate;

        function __construct(string $_nome, string $_regista, int $_anno_uscita, Genre $_genre) {
            $this -> nome = $_nome;
            $this -> regista = $_regista;
            $this -> anno_uscita = $_anno_uscita;
        }
        
        public function getAnnoUscita () {
            return $this -> anno_uscita;
        }
    }

    $sci_fi = new Genre ("Sci-fi", "Genere narrativo che esplora concetti scientifici e tecnologici speculativi, spesso ambientato nel futuro o in contesti spaziali. Affronta temi come viaggi interstellari, buchi neri, dimensioni alternative, intelligenza artificiale e l'impatto della tecnologia sull'umanità. Può mescolarsi con avventura, dramma o thriller.");
    $psi_thriller = new Genre ("Thriller psicologico", "Genere che fonde elementi del thriller (suspense, tensione, colpi di scena) con l'esplorazione della psiche umana. I conflitti sono principalmente interiori o mentali, con protagonisti che devono confrontarsi con i propri ricordi, sogni, paure o frammentazioni della personalità. L'ambientazione è spesso onirica o distorta, e la tensione deriva dalla difficoltà di distinguere realtà e illusione.");

    $inception = new Movie ("Inception", "Christopher Nolan", 2010, $sci_fi);
    $interstellar = new Movie ("Interstellar", "Christopher Nolan", 2014, $psi_thriller);

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo $inception -> nome;
        echo $interstellar -> anno_uscita;
    ?>
</body>
</html>