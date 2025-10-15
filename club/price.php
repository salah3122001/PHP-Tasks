<?php
session_start();

?>



<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<link rel="stylesheet" href="style.css">  
</head>
  <body>
    <h1 style="text-align: center;">CHECKING PRICE</h1>
    <table class="table" border="2">
        <thead>
            <th>Subscriber</th>
            <th colspan="5"><?= $_SESSION['name']?></th>
            
        </thead>
        <tbody>
            
            <?php
            $clubSubscribion=($_SESSION['count'] *2500)+10000;
            $alltotal=$totalf=$totals=$totalv=$totalo=0;
            for ($i=1; $i <= $_SESSION['count'] ; $i++) { 
            $valuef=$values=$valuev=$valueo=0;
            
                if (isset($_POST['f'.$i])=='football') {
                $valuef=300;
                $totalf +=$valuef;
            }
            if(isset($_POST['s'.$i])=='swimming') {
                $values=250;
                $totals+=$values;
            }
            if (isset($_POST['v'.$i])=='volleyball') {
                $valuev=150;
                $totalv+=$valuev;
            }
            if (isset($_POST['o'.$i])=='others') {
                $valueo=100;
                $totalo+=$valueo;
            }

            
            $total=$valuef+$values+$valuev+$valueo;
            $alltotal += $total;
            
            
                ?>
                <tr>
                    <td><?=isset($_POST['n'.$i]) ? $_POST['n'.$i] : ''?></td>
                    
                    <td><?=isset($_POST['f'.$i]) ? $_POST['f'.$i] : ''?></td>
                    <td><?=isset($_POST['s'.$i]) ? $_POST['s'.$i] : ''?></td>
                    <td><?=isset($_POST['v'.$i]) ? $_POST['v'.$i] : ''?></td>
                    <td><?=isset($_POST['o'.$i]) ? $_POST['o'.$i] : ''?></td>
                    <td><?=$total?></td>
                </tr>
                
            <?php }
            ?>
            <tr><td colspan="5">Total Price</td><td><?= $alltotal?></td></tr>
            <tr><td colspan="5">Football Club</td><td><?= $totalf?></td></tr>
            <tr><td colspan="5">Swimming Club</td><td><?= $totals?></td></tr>
            <tr><td colspan="5">Volleyball Club</td><td><?= $totalv?></td></tr>
            <tr><td colspan="5">Other Activities  </td><td><?= $totalo?></td></tr>
            <tr><td colspan="5">Club Subscribion  </td><td><?= $clubSubscribion?></td></tr>
            <tr><td colspan="5">Final Total Price  </td><td><?= $clubSubscribion + $alltotal?></td></tr>
            
        </tbody>
    </table>
      
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>