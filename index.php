<!DOCTYPE html>
<html>
<head>
    <title>PHP Conditional Statements</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 30px;
        }

        h1 {
            text-align: center;
        }

        .box {
            background-color: white;
            padding: 20px;
            margin: 20px auto;
            max-width: 700px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
        }
    </style>
</head>

<body>

    <h1>PHP Conditional Statements</h1>

    <div class="box">
        <h2>1. IF Statement</h2>

        <?php
        $age = 20;

        if ($age >= 18) {
            echo "Age: $age<br>";
            echo "You are 18 years old or above.";
        }
        ?>
    </div>


    <div class="box">
        <h2>2. IF...ELSE Statement</h2>

        <?php
        $number = 10;

        if ($number % 2 == 0) {
            echo "Number: $number<br>";
            echo "The number is EVEN.";
        } else {
            echo "Number: $number<br>";
            echo "The number is ODD.";
        }
        ?>
    </div>


    <div class="box">
        <h2>3. IF...ELSEIF...ELSE Statement</h2>

        <?php
        $grade = 85;

        echo "Grade: $grade<br>";

        if ($grade >= 90) {
            echo "Excellent!";
        } elseif ($grade >= 80) {
            echo "Very Good!";
        } elseif ($grade >= 75) {
            echo "Passed!";
        } else {
            echo "Failed.";
        }
        ?>
    </div>


    <div class="box">
        <h2>4. SWITCH Statement</h2>

        <?php
        $day = "Monday";

        echo "Selected day: $day<br>";

        switch ($day) {
            case "Monday":
                echo "Today is Monday.";
                break;

            case "Tuesday":
                echo "Today is Tuesday.";
                break;

            case "Wednesday":
                echo "Today is Wednesday.";
                break;

            case "Thursday":
                echo "Today is Thursday.";
                break;

            case "Friday":
                echo "Today is Friday.";
                break;

            default:
                echo "It is the weekend.";
        }
        ?>
    </div>

</body>
</html>