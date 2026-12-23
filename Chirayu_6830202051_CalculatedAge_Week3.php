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

    echo "<h2>Logical Operators</h2>";
    switch (true) {
        case $age == $legalAge:
            $legalAgeStatus = "You are exactly the legal age.";
            if ($age < 0 or $age == 0) {
                $ageReasonableness = "An age of zero or less is not valid.";
            } else if ($age > 200) {
                $ageReasonableness = "An age over 200 is not a realistic human age.";
            } else if ($age > 100 and $age <= 200) {
                $ageReasonableness = "This age is over 100. It is possible, but unusually high.";
            } else {
                $ageReasonableness = "This age is within a plausible human range.";
            }
            break;
        case ($age < 0 or $age == 0):
            $legalAgeStatus = "You are below the legal age.";
            $ageReasonableness = "An age of zero or less is not valid.";
            break;
        case $age > 200:
            $legalAgeStatus = "You are above the legal age.";
            $ageReasonableness = "An age over 200 is not a realistic human age.";
            break;
        case ($age > 100 and $age <= 200):
            if ($age < $legalAge) {
                $legalAgeStatus = "You are below the legal age.";
            } else {
                $legalAgeStatus = "You are above the legal age.";
            }
            $ageReasonableness = "This age is over 100. It is possible, but unusually high.";
            break;
        case ($age > 0 and $age <= 100):
            if ($age < $legalAge) {
                $legalAgeStatus = "You are below the legal age.";
            } else {
                $legalAgeStatus = "You are above the legal age.";
            }
            $ageReasonableness = "This age is within a plausible human range.";
            break;
        default:
            $legalAgeStatus = "The age could not be evaluated.";
            $ageReasonableness = "The age could not be evaluated.";
            break;
    }
    echo "<p>Legal age status: $legalAgeStatus</p>";
    echo "<p>Age reasonableness: $ageReasonableness</p>";
    ?>

</body>

</html>