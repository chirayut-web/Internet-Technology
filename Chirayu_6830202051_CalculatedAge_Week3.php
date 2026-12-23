<!DOCTYPE html>
<html>

<body>

    <h2>Age calculations</h2>

    <?php
    $age = 19;
    $legalAge = 18;
    $calculatedAge = (10 + 9 - 1) * 2 / 2 + 2 ** 2 % 3;

    echo "<p>My age is $age years.</p>";
    echo "<p>Age calculated: (10 + 9 - 1) * 2 / 2 + 2 ** 2 % 3 = $calculatedAge years</p>";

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

    echo "<h2>Logical Operators</h2>";
    echo "<p>Age reasonableness: ";
    switch (true) {
        case ($age < 0 or $age == 0):
            echo "An age of zero or less is not valid.";
            break;
        case $age > 200:
            echo "An age over 200 is not a realistic human age.";
            break;
        case ($age > 100 and $age <= 200):
            echo "This age is over 100. It is possible, but unusually high.";
            break;
        case ($age > 0 and $age <= 100):
            echo "This age is within a plausible human range.";
            break;
        default:
            echo "The age could not be evaluated.";
            break;
    }
    echo "</p>";
    ?>

</body>

</html>