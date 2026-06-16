<?php
include("db.php");

if(isset($_POST['send']))
{
    $name =
        mysqli_real_escape_string(
            $conn,
            $_POST['name']
        );

    $email =
        mysqli_real_escape_string(
            $conn,
            $_POST['email']
        );

    $message =
        mysqli_real_escape_string(
            $conn,
            $_POST['message']
        );

    mysqli_query($conn,"
        INSERT INTO
        contact_messages(
            name,
            email,
            message
        )
        VALUES(
            '$name',
            '$email',
            '$message'
        )
    ");

    echo "<script>
        alert('Message Sent');
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
</head>
<body>

<h1>Contact Us</h1>

<form method="POST">

<input
type="text"
name="name"
placeholder="Your Name"
required>

<br><br>

<input
type="email"
name="email"
placeholder="Email"
required>

<br><br>

<textarea
name="message"
rows="5"
cols="40"
placeholder="Message"
required></textarea>

<br><br>

<button name="send">
Send Message
</button>

</form>

</body>
</html>