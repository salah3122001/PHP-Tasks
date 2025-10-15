<?php
session_start();
$phonePattern = "/^01[0-2,5,9]{1}[0-9]{8}$/";
if (isset($_POST['gotosurvey'])) {
    if (!preg_match($phonePattern, $_POST['phone'])) {
        $error = 'Check Your Phone Number';
    } else {
        $_SESSION['phone'] = $_POST['phone'];
        header("location: review.php");
    }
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
    <div class="card p-5 text-center" style="width:400px;">
        <h2 class="mb-4">Welcome to Hospital Survey</h2>
        <form method="post">
            <div class="form-group">
                <label>Please Enter Your Phone Number</label>
                <input type="text" name="phone" class="form-control text-center" required>
                <?php if (isset($error)) : ?>
                    <div class="alert alert-danger mt-2"><?= $error ?></div>
                <?php endif; ?>

            </div>
            <button class="btn btn-custom btn-block" name="gotosurvey">Go To Survey</button>
        </form>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>