<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 40px 20px;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        form {
            background: white;
            max-width: 400px;
            margin: 0 auto 30px auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 6px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        input:focus {
            border-color: #3498db;
            outline: none;
        }

        button {
            width: 95%;
            padding: 10px;
            margin-top: 10px;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button[type="submit"] {
            background-color: #3498db;
            color: white;
        }

        button[type="submit"]:hover {
            background-color: #380969;
        }

        button[onclick] {
            background-color: #330702;
            color: white;
        }

        button[onclick]:hover {
            background-color: #c0392b;
        }

        h3 {
            background: white;
            max-width: 400px;
            margin: 8px auto;
            padding: 10px;
            border-radius: 4px;
            border-left: 4px solid #3498db;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            font-size: 16px;
            font-weight: 500;
        }
    </style>
</head>
<body style= "Text-align: center;">
    <h1>Social Science Major</h1>
    <form method="POST">
        <input type="text" placeholder="student name" name="name"><br>
        <input type="number" placeholder="Khmer (0-125%)" name="khmer" required><br>
        <input type="number" placeholder="Math (0-75%)" name="math" required><br>
        <input type="number" placeholder="Environmental science (0-50%)" name="en" required><br>
        <input type="number" placeholder="History (0-75%)" name="history" required><br>
        <input type="number" placeholder="Geography (0-75%)" name="geo" required><br>
        <input type="number" placeholder="Moral civics (0-75%)" name="moral" required><br>
        <input type="number" placeholder="English (0-50%)" name="english" required><br>
        <button type= "submit"> Grade</button><br>
        <button onclick="window.location.href='index.php'">Back to home</button>
    </form>
    <?php
    function sub_grade($score){
     if($score>=90) $gr="A";
        elseif($score>=80) $gr="B";
        elseif($score>=70) $gr="C";
        elseif($score>=60) $gr="D";
        elseif($score>=50) $gr="E";
        else $gr="F";
        return ($gr);
    }
    if ($_SERVER["REQUEST_METHOD"]=="POST"){
        $name=$_POST["name"];
        $khmer=$_POST["khmer"];
        $khgr=sub_grade(($khmer*100)/125);
        $math=$_POST["math"];
        $mathgr=sub_grade(($math*100)/75);
        $en=$_POST["en"];
        $engr=sub_grade(($en*100)/50);
        $history=$_POST["history"];
        $hisgr=sub_grade(($history*100)/75);
        $geo=$_POST["geo"];
        $geogr=sub_grade(($geo*100)/75);
        $moral=$_POST["moral"];
        $morgr=sub_grade(($moral*100)/75);
        $english=$_POST["english"];
        $enggr=sub_grade(($english*100)/50);
        if ($english>25) $english-=25;
        else $englisheng=0;
        $total_score=$khmer+$math+$en+$history+$geo+$moral+$english;
        $total_grade= sub_grade(($total_score*100)/428);
     echo"<h1>BACII SCORES</h1>";
     echo "<h3>Name: $name</h3>";
     echo "<h3>Khmer: $khmer Grade: $khgr</h3>";
     echo "<h3>Math:$math Grade:$mathgr</h3>";
     echo "<h3>Environmental Science: $en Grade: $engr</h3>";
     echo "<h3>History: $history Grade:$hisgr</h3>";
     echo "<h3>Geography: $geo Grade: $geogr</h3>";
     echo "<h3>Moral Civics: $moral Grade: $morgr</h3>";
     echo "<h3>english: $english Grade:$enggr</h3>";
     echo "<h3>Total_score: $total_score</h3>";
     echo "<h3>Grade: $total_grade</h3>";
    }
    ?>
</body>
</html>