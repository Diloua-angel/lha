<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions</title>
</head>
<body>
    <?php 
        $note = 18;
        if($note < 10)
            {
                echo 'Echec';
            }  
            elseif($note >=10 && $note< 12)
            {
                echo 'Passable';
            }
            elseif($note >=12 && $note< 14)
            {
                echo 'Assez bien';
            }
            elseif($note >= 14 && $note< 16)
            {
                echo 'Bien';
            }
            elseif($note >=16 && $note< 18)
            {
                echo 'Tres bien';
            }
            elseif($note >= 18 )
            {
                echo 'Excellent';
            }


    ?>
</body>
</html>