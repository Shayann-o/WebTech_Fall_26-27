
<?php

function validateFormName($name)
{
    if ($name == "") {
        return "Name is required";
    }

    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        return "Name can contain only letters and spaces";
    }

    return "";
}

function validateFormEmail($email)
{
    if ($email == "") {
        return "E-mail is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid e-mail address";
    }

    return "";
}

function validateFormWebsite($website)
{
    if ($website != "" && !filter_var($website, FILTER_VALIDATE_URL)) {
        return "Enter a valid website URL";
    }

    return "";
}

function validateFormGender($gender)
{
    if ($gender == "") {
        return "Please select a gender";
    }

    return "";
}


$name = "";
$email = "";
$website = "";
$comment = "";
$gender = "";

$nameError = "";
$emailError = "";
$websiteError = "";
$genderError = "";
$successMessage = "";


if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $website = trim($_POST["website"] ?? "");
    $comment = trim($_POST["comment"] ?? "");
    $gender = $_POST["gender"] ?? "";

    $nameError = validateFormName($name);
    $emailError = validateFormEmail($email);
    $websiteError = validateFormWebsite($website);
    $genderError = validateFormGender($gender);

    if (
        $nameError == "" &&
        $emailError == "" &&
        $websiteError == "" &&
        $genderError == ""
    ) {
        $successMessage = "Form submitted successfully!";
    }
}

?>
