<?php
session_start();


$questions = [
    "Are you satisfied with the level of cleanliness ?",
    "Are you satisfied with the service prices ?",
    "Are you satisfied with the nursing service ?",
    "Are you satisfied with the level of the doctor ?",
    "Are you satisfied with the calmness in the hospital ?"
];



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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            background: #4e54c8;
            color: white;
            border-radius: 30px;
            padding: 10px 30px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #3a3fba;
            transform: translateY(-3px);
        }

        h1,
        h2,
        h3,
        label {
            color: #333;
            font-weight: 600;
        }

        table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background: #4e54c8;
            color: white;
            text-align: center;
        }

        td {
            text-align: center;
            vertical-align: middle;
        }
    </style>

</head>

<body>
    <div class="card p-4" style="width: 800px;">
        <h2 class="text-center mb-4">Hospital Survey</h2>
        <form action="result.php" method="post">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Bad <br>0</th>
                        <th>Good <br>3</th>
                        <th>Very Good <br>5</th>
                        <th>Excellent <br>10</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $key => $value) { ?>
                        <tr>
                            <td><?= $value ?></td>
                            <td><input type="radio" name="q<?= $key ?>" value="0" required></td>
                            <td><input type="radio" name="q<?= $key ?>" value="3"></td>
                            <td><input type="radio" name="q<?= $key ?>" value="5"></td>
                            <td><input type="radio" name="q<?= $key ?>" value="10"></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="text-center">
                <button class="btn btn-custom mt-3" name="result">Show Result</button>
            </div>
        </form>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>