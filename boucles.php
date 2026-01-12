<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boucles</title>
</head>
<body>
    <?php 
        $compteur = 1;

        while ($compteur <= 10) {
            echo  $compteur;
            $compteur++ ;
        }
        echo "nombres pairs";

        for ($compteur = 0 ; $compteur <= 20 ; $compteur++) 
            { 
                if($compteur % 2 == 0){
                    echo $compteur;
                }
            } 
    ?>
</body>
</html>