<?php
    
    class Movie {
        public string $name;
        public string $regista;
        public int $anno_uscita;

        function __construct(string $_name, string $_regista, int $_anno_uscita) {
            $this -> name = $_name;
            $this -> regista = $_regista;
            $this -> anno_uscita = $_anno_uscita;
        }
        
        public function getAnnoUscita () {
            return $this -> anno_uscita;
        }
    }

    

    $inception = new Movie ("Inception", "Christopher Nolan", 2010);
    $interstellar = new Movie ("Interstellar", "Christopher Nolan", 2014);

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
        echo $inception -> name;
        echo $interstellar -> anno_uscita;
    ?>
</body>
</html>