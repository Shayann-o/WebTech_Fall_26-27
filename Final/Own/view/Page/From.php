
<?php
include "../../Control/Formvalidation.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Design/From.css">
    <title>PHP Form Validation</title>
</head>

<body>

    <h1>PHP Form Validation Example</h1>

    <p class="required-note">* required field</p>

    <form method="post" action="">

        <label for="name">Name</label>
        <input type="text" id="name" name="name"
               value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameError; ?></span>
        <br><br>

        <label for="email">E-mail</label>
        <input type="text" id="email" name="email"
               value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $emailError; ?></span>
        <br><br>

        <label for="website">Website</label>
        <input type="text" id="website" name="website"
               value="<?php echo htmlspecialchars($website); ?>">
        <span class="error"><?php echo $websiteError; ?></span>
        <br><br>

        <label for="comment">Comment</label>
        <textarea id="comment" name="comment"><?php
            echo htmlspecialchars($comment);
        ?></textarea>
        <br><br>

        <label>Gender</label>

        <input type="radio" id="female" name="gender" value="Female"
            <?php if ($gender == "Female") echo "checked"; ?>>
        <label for="female">Female</label>

        <input type="radio" id="male" name="gender" value="Male"
            <?php if ($gender == "Male") echo "checked"; ?>>
        <label for="male">Male</label>

        <input type="radio" id="other" name="gender" value="Other"
            <?php if ($gender == "Other") echo "checked"; ?>>
        <label for="other">Other</label>

        <span class="error"><?php echo $genderError; ?></span>

        <br><br>

        <input type="submit" id="submit" value="Submit">

    </form>

    <?php
    if ($successMessage != "") {
        echo "<p class='success'>$successMessage</p>";
    }
    ?>

</body>
</html>
