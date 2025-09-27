// tina explained mo toh
<!DOCTYPE html> <!-- Ito ang DOCTYPE declaration. Sinasabi nito sa browser na ang document ay HTML5. 
                   Importante ito para alam ng browser kung anong rules at standards ang susundin. -->

<html> <!-- Simula ng HTML document -->
<head> <!-- Head section ng HTML. Lahat ng meta info, title ng page, at CSS ay dito nilalagay. -->

    <title>Student Grade Calculator</title> <!-- Title ng page. Lalabas ito sa tab ng browser. -->

    <style> <!-- Internal CSS. Ginagamit para mag-style ng elements sa loob ng page. -->
        .error { /* Gumagawa tayo ng CSS class na "error". Ito ang gagamitin sa error messages. */
            font-weight: bold; /* Ginagawang bold ang text ng error message. */
            color: black;      /* Ang kulay ng error message ay gagawin nating black. */
            margin-bottom: 15px; /* Naglalagay ng space sa ilalim ng error message para hindi dikit. */
        }
    </style>
</head>

<body> <!-- Start ng visible content ng page. Lahat ng makikita ng user ay nasa loob ng <body>. -->

    <h2>Student Grade Calculator</h2> <!-- Heading ng page. Level 2 heading kaya medyo malaki ang font. -->

    <?php
    // PHP Section para sa logic (validation at processing).

    // Variable na magtatago ng error message. Sa umpisa walang laman.
    $errorMsg = "";

    // Kinukuha ang values galing sa form gamit ang $_POST.
    // isset() ay ginagamit para i-check kung may value na dumating mula sa form.
    // Kung wala pa, gagawin natin siyang empty string ("") para hindi mag-error.
    $name = isset($_POST['student_name']) ? $_POST['student_name'] : "";
    $math = isset($_POST['math']) ? $_POST['math'] : "";
    $science = isset($_POST['science']) ? $_POST['science'] : "";
    $english = isset($_POST['english']) ? $_POST['english'] : "";
    $history = isset($_POST['history']) ? $_POST['history'] : "";
    $art = isset($_POST['art']) ? $_POST['art'] : "";

    // I-check lang kung pinindot ang button na "Calculate".
    if (isset($_POST['calculate'])) {
        // Ginagawa nating array lahat ng grades para madali silang i-loop at i-validate.
        $grades = [$math, $science, $english, $history, $art]; 

        // By default, assume natin walang error.
        $error = false; 

        // Loop sa lahat ng grades para i-validate isa-isa.
        foreach ($grades as $g) {
            if ($g === "") { // Kung may subject na walang laman
                $error = true; // Mark as error
                $errorMsg = "Error: All fields required, grades must be 65-100.";
            } elseif (!is_numeric($g)) { // Kung may subject na hindi number ang input
                $error = true;
                $errorMsg = "Error: All fields required, grades must be 65-100.";
            } elseif ($g < 65 || $g > 100) { // Kung hindi pasok sa 65-100 range ang grade
                $error = true;
                $errorMsg = "Error: All fields required, grades must be 65-100.";
            }
        }

        // I-check kung walang laman ang pangalan ng student.
        if ($name == "") {
            $error = true;
            $errorMsg = "Error: All fields required, grades must be 65-100.";
        }

        // Kung may error, ipakita ang error message sa taas ng form.
        if ($error && $errorMsg != "") {
            echo "<div class='error'>$errorMsg</div>";
        }
    }
    ?>

    <!-- HTML Form kung saan mag-iinput ang user ng pangalan at grades -->
    <form method="post"> <!-- method="post" ibig sabihin hindi makikita sa URL ang data, mas secure. -->

        Student Name: 
        <!-- Input field para sa pangalan ng student -->
        <!-- Ang value="" ay sinet gamit ang PHP para kahit mag-refresh o magkamali, hindi mawawala ang ininput na data. -->
        <input type="text" name="student_name" placeholder="Enter student name" 
               value="<?php echo htmlspecialchars($name); ?>"><br><br>

        <!-- <br> ay line break. Nagdadagdag ng bagong linya sa page. 
             Dalawang <br><br> kaya dalawang spaces ang idadagdag. -->

        Subject grades (0-100)<br><br> <!-- Instruction text para sa grades section. -->

        Mathematics: 
        <input type="text" name="math" placeholder="Enter Mathematic grade" 
               value="<?php echo htmlspecialchars($math); ?>"><br>

        Science: 
        <input type="text" name="science" placeholder="Enter Science grade" 
               value="<?php echo htmlspecialchars($science); ?>"><br>

        English: 
        <input type="text" name="english" placeholder="Enter English grade" 
               value="<?php echo htmlspecialchars($english); ?>"><br>

        History: 
        <input type="text" name="history" placeholder="Enter History grade" 
               value="<?php echo htmlspecialchars($history); ?>"><br>

        Art: 
        <input type="text" name="art" placeholder="Enter Art grade" 
               value="<?php echo htmlspecialchars($art); ?>"><br><br>

        <!-- Button para i-submit ang form. Kapag pinindot, magsesend ng POST data pabalik sa page. -->
        <input type="submit" name="calculate" value="Calculate">
    </form>


    // dennis nogoy explained mo toh
    <?php
    // Ito ay tatakbo lang kapag na-click ang "Calculate" at walang error sa inputs.
    if (isset($_POST['calculate']) && !$error) {
        // I-add lahat ng subject grades.
        $total = $math + $science + $english + $history + $art; 

        // Icompute ang average (divide by 5 kasi may 5 subjects).
        $average = $total / 5; 

        // Conversion ng numeric average papunta sa letter grade.
        if ($average >= 90) {
            $letter = "1.00"; // Excellent
        } elseif ($average >= 80) {
            $letter = "1.50"; // Very Good
        } elseif ($average >= 70) {
            $letter = "2.00"; // Good
        } elseif ($average >= 65) {
            $letter = "3.00"; // Passing grade
        } else {
            $letter = "5.00"; // Bagsak
        }

        // Determine kung pasado o bagsak.
        // Ginagamit ang ternary operator (? :)
        $status = ($average >= 65) ? "Pass" : "Fail";

        // I-output ang result section sa browser.
        echo "<h3>Result</h3>"; // Heading ng result section
        echo "<b>Student Report Card</b><br><br>"; // Title ng report card
        echo "Student Name<br>"; // Label para sa pangalan
        echo $name . "<br>"; // Actual student name na input ng user

        echo "<hr>"; // Horizontal line divider para maghiwalay ng sections
        echo "<b>Individual Subject grades</b><br><br>"; // Heading ng subject grades
        echo "Mathematics: " . $math . "<br>"; // Ipakita ang math grade
        echo "Science: " . $science . "<br>"; // Ipakita ang science grade
        echo "English: " . $english . "<br>"; // Ipakita ang english grade
        echo "History: " . $history . "<br>"; // Ipakita ang history grade
        echo "Art: " . $art . "<br>"; // Ipakita ang art grade

        echo "<hr>"; // Another horizontal line divider
        echo "<b>Summary</b><br><br>"; // Heading ng summary
        echo "Average: " . $average . " %<br>"; // Average grade
        echo "Letter Grade: " . $letter . "<br>"; // Letter grade conversion
        echo "Status: " . $status . "<br>"; // Pass or Fail status
    }
    ?>
</body>
</html> <!-- End ng HTML document -->
