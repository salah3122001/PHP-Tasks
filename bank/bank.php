<?php



//  if loan years < 3  then tax 10%     else  tax 15%

//  tax =loan amount *10%                     //   how much is the tax
// interstrate =tax*loan years               

// loanafterinterest=interestrate+loanamount
// monthly=yougetback/(loanyears*12)   //    how much yoy pay every month



$table = "";

if ($_POST) {
    $errors = [];
    $username = $_POST['username'];
    $loanamount = intval($_POST['loanamount']);
    $loanyears = intval($_POST['loanyears']);
    if (empty($username)) {
        $errors['username'] = "<div class='alert alert-danger'>username is Required</div>";
    }
    if (empty($loanamount)) {
        $errors['loanamount'] = "<div class='alert alert-danger'>loanamount is Required</div>";
    }
    if (empty($loanyears)) {
        $errors['loanyears'] = "<div class='alert alert-danger'>loanyears is Required</div>";
    }
    if (isset($loanamount) && isset($loanyears)) {

        if ($loanyears < 3) {
            $tax = $loanamount * 0.1;
        } else {
            $tax = $loanamount * 0.15;
        }
        if ($loanyears == 0) {
            $loanyears = 1;
        }

        $interestrate = $tax * $loanyears;
        $loanafterinterest = $interestrate + $loanamount;
        $monthly = $loanafterinterest / ($loanyears * 12);

        if (!(empty($loanamount) || empty($loanyears))) {
            $table .= "<table border=2 class='table'>
        <thead>
            <th>interest rate</th>
             <th>loan after interest</th> 
            <th>monthly</th>
        </thead>
        <tbody>
            <tr>
                <td>{$interestrate}</td>
                <td>{$loanafterinterest}</td>
                <td>{$monthly}</td>
            </tr>
        </tbody>
    </table>";
        }




        //     $table .="<table>
        //     <thead>
        //         <th>interest rate</th>
        //         <th>loan after interest</th>
        //         <th>monthly</th>
        //     </thead>
        //     <tbody>
        //         <tr>";
        //         $table .="<td>";
        //         echo $interestrate;
        //            $table .= "</td>";
        //            $table .="<td>";
        //         echo $loanafterinterest;
        //            $table .= "</td>";
        //            $table .="<td>";
        //         echo $monthly;
        //            $table .= "</td>";
        //         $table .="
        //         </tr>
        //     </tbody>
        // </table>";

    }

    // $loanamount='';
    //         $loanyears='';
}

// $loanamount='';
//         $loanyears='';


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
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 50px 0;
        }

        form {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            font-weight: bold;
            margin-top: 10px;
        }

        input[type="text"],
        input[type="number"] {
            margin-bottom: 15px;
        }

        button {
            margin-top: 10px;
            width: 100%;
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }

        table.table {
            margin-top: 30px;
            background: #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        table th {
            background-color: #343a40;
            color: white;
        }

        table td {
            background-color: #f1f1f1;
        }
    </style>
</head>

<body>
    <form method="post">

        <label for="username">username</label><br>
        <input type="text" name="username" value="<?php if (isset($username)) {
                                                        echo $username;
                                                    } ?>">

        <br>

        <label for="loanamount">loanamount</label><br>
        <input type="number" name="loanamount" value="<?php if (isset($loanamount)) {
                                                            echo $loanamount;
                                                        } ?>"><?php if (isset($errors['loanamount'])) {
                                                                    echo $errors['loanamount'];
                                                                } ?>
        <br>
        <label for="loanyears">loanyears</label><br>
        <input type="number" name="loanyears" value="<?php if (isset($loanyears)) {
                                                            echo $loanyears;
                                                        } ?>"><?php if (isset($errors['loanyears'])) {
                                                                    echo $errors['loanyears'];
                                                                } ?>
        <br>
        <button name="calculate">calculate</button>


        <?= $table ?>

    </form>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>