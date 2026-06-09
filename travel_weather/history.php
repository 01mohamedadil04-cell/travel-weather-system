<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search History</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:20px;
        }

        .container{
            width:80%;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        h1{
            text-align:center;
            color:#0077cc;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th{
            background:#0077cc;
            color:white;
            padding:12px;
        }

        td{
            padding:10px;
            text-align:center;
        }

        tr:nth-child(even){
            background:#f9f9f9;
        }

        a{
            text-decoration:none;
            color:white;
            background:#0077cc;
            padding:10px 15px;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Weather Search History</h1>

    <p>
        <a href="index.php">Back to Home</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>City</th>
            <th>Search Time</th>
        </tr>

        <?php

        $result = $conn->query("SELECT * FROM searches ORDER BY id DESC");

        if($result->num_rows > 0){

            while($row = $result->fetch_assoc()){

                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['city']."</td>";
                echo "<td>".$row['search_time']."</td>";
                echo "</tr>";
            }

        }else{

            echo "<tr>";
            echo "<td colspan='3'>No Search History Found</td>";
            echo "</tr>";

        }

        ?>

    </table>

</div>

</body>
</html>