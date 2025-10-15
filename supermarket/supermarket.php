<?php

$table = '';
$table2 = '';
if (isset($_POST['b1'])) {
    // if (!(empty($_POST['name']) || empty($_POST['quantity']))) {
    $table .= "
    <form method='post'>
    <table border=3>
        <thead>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
       </thead>
       <tbody>";
    for ($rows = 1; $rows <= $_POST['quantity']; $rows++) {
        $table .= "<tr>
                <td><input type='text' name='n{$rows}'></td>
                <td><input type='number' name='p{$rows}'></td>
                <td><input type='number' name='q{$rows}'></td>
            </tr>";
    }

    $table .=
        " </tbody>
      </table>
      <input type='hidden' name='quantity' value={$_POST['quantity']}>
      <input type='hidden' name='name' value={$_POST['name']}>
      <input type='hidden' name='city' value={$_POST['city']}>
      
      <button name='b2'>Go To Invoice</button></form>";
}

// }

if (isset($_POST['b2'])) {
    $total = 0;
    $table2 .= "<table border=3>
        <thead>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Sub Total</th>
       </thead>
       <tbody>";
    for ($i = 1; $i <= $_POST['quantity']; $i++) {
        $price = !empty($_POST['p' . $i]) ? (float)$_POST['p' . $i] : 0;
        $qty   = !empty($_POST['q' . $i]) ? (int)$_POST['q' . $i] : 0;
        $subtotal = $price * $qty;

        $total += $subtotal;
        $table2 .= " <tr>
        <td>{$_POST['n' .$i]}</td>
        <td>{$price}</td>
        <td>{$qty}</td>
        <td>$subtotal</td>
        </tr>";
    }
    switch ($_POST['city']) {
        case 'Mansoura':
            $deliveryFees = 0;
            break;
        case 'Cairo':
            $deliveryFees = 30;
            break;
        case 'Alexandria':
            $deliveryFees = 50;
            break;

        default:
            $deliveryFees = 100;
            break;
    }
    if ($total < 1000) {
        $discountPercentage = 0;
    } elseif ($total >= 1000 && $total < 3000) {
        $discountPercentage = 10;
    } elseif ($total >= 3000 && $total < 4500) {
        $discountPercentage = 15;
    } else {
        $discountPercentage = 20;
    }
    $discountValue = ($total * $discountPercentage) / 100;
    $totalAfterDiscount = $total - $discountValue;
    $netTotal = $totalAfterDiscount + $deliveryFees;


    $table2 .= "<tr>
       <td colspan=2>Client Name</td>
       <td colspan=2>{$_POST['name']}</td>
       </tr>
       <tr>
       <td colspan=2>City</td>
       <td colspan=2>{$_POST['city']}</td>
       </tr>
       <tr>
       <td colspan=2>Total</td>
       <td colspan=2>{$total} <b>EGP</b></td>
       </tr>
       <tr>
       <td colspan=2>Discout Percentage</td>
       <td colspan=2>{$discountPercentage}<b>%</b></td>
       </tr>
       <tr>
       <td colspan=2>Discout Value</td>
       <td colspan=2>{$discountValue} <b>EGP</b></td>
       </tr>
       <tr>
       <td colspan=2>Total After Discount</td>
       <td colspan=2>{$totalAfterDiscount} <b>EGP</b></td>
       </tr>
       <tr>
       <td colspan=2>Delivery</td>
       <td colspan=2>{$deliveryFees} <b>EGP</b></td>
       </tr>
       <tr>
       <td colspan=2>Net Total</td>
       <td colspan=2>{$netTotal} <b>EGP</b></td>
       </tr>";

    $table2 .= "</tbody></table>";
}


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
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 30px;
        }

        form {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
        }

        input,
        select,
        button {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ced4da;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 90%;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        table thead {
            background: #007bff;
            color: white;
            text-align: center;
        }

        table th,
        table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #dee2e6;
        }

        table tbody tr:nth-child(even) {
            background: #f2f2f2;
        }

        table tfoot td {
            font-weight: bold;
            background: #e9ecef;
        }
    </style>

</head>

<body>
    <form action="" method="post">
        <h1>Supermarket</h1><br>
        <label for=""><b>Your Name</b></label><br>
        <input type="text" name="name" value="<?= isset($_POST['name']) ? $_POST['name'] : '' ?>">
        <?= (isset($_POST['b1']) && empty($_POST['name'])) ? '<div class="alert alert-danger">Please Enter Your Name</div>' : '' ?>
        <br><br>
        <label for=""><b>Choose Your City</b></label>
        <select name="city" id="city">
            <option <?= (isset($_POST['city']) && $_POST['city'] == 'Mansoura') ? 'selected' : '' ?> value="Mansoura">Mansoura</option>
            <option <?= (isset($_POST['city']) && $_POST['city'] == 'Cairo') ? 'selected' : '' ?> value="Cairo">Cairo</option>
            <option <?= (isset($_POST['city']) && $_POST['city'] == 'Alexandria') ? 'selected' : '' ?> value="Alexandria">Alexandria</option>
            <option <?= (isset($_POST['city']) && $_POST['city'] == 'Other') ? 'selected' : '' ?> value="Other">Other</option>
        </select><br><br>
        <label for=""><b>Quantity:</b></label><br>
        <input type="number" name="quantity" value="<?= isset($_POST['quantity']) ? $_POST['quantity'] : '' ?>">
        <?= (isset($_POST['b1']) && empty($_POST['quantity'])) ? '<div class="alert alert-danger">Please Enter Quantity</div>' : '' ?><br><br>
        <button name="b1">Enter Products</button>
    </form>

    <?= (!(empty($_POST['name']) || empty($_POST['quantity']))) ? $table : '' ?>
    <?= isset($table2) ? $table2 : '' ?>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>