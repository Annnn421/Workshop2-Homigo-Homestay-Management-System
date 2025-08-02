<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color:rgb(196, 196, 222);
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            margin: 10px;
            font-size: 1.2rem;
            color: #fff;
            background-color:rgb(93, 169, 96);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-crash {
            background-color:rgb(195, 92, 84);
        }
        .btn-recover {
            background-color: #2196f3;
        }
        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <h1>Homigo Management System</h1>
    <p>Click a button to perform an operation:</p>
    <a href="backup_func.php?action=backup" class="btn">Backup</a>
    <a href="recovery.php?action=recover" class="btn btn-recover">Recover</a>
    
</body>
</html>
