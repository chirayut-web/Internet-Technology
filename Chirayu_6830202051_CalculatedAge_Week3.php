<!DOCTYPE html>
<html>

<body>

    <h2>Age calculations</h2>

    <?php
    $age = 19;
    $legalAge = 18;
    $calculatedAge = (10 + 9 - 1) * 2 / 2 + 1;

    echo "<p>My age is $age years.</p>";
    echo "<p>Age calculated: (10 + 9 - 1) * 2 / 2 + 1 = $calculatedAge years</p>";

    echo "<p>Legal age status: ";
    switch (true) {
        case $age == $legalAge:
            echo "You are exactly the legal age.";
            break;
        default:
            if ($age != $legalAge) {
                if ($age < $legalAge) {
                    echo "You are below the legal age.";
                } else if ($age > $legalAge) {
                    echo "You are above the legal age.";
                }
            }
            break;
    }
    echo "</p>";
    ?>

</body>

</html>