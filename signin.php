<?php
session_start(); // This should be at the top of your file

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "noteit";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate form input
    if (empty($username) || empty($password)) {
        $error_message = "Username and Password are required!";
    } else {
        // Prepare and execute SQL query to fetch the user data
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $db_username, $db_password);

        if ($stmt->num_rows > 0) {
            $stmt->fetch();
            
            // Verify the password
            if (password_verify($password, $db_password)) {
                // Start session and set user ID in session
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;

                // Redirect to notes page after successful login
                header("Location: notes.php");
                exit(); // Make sure to stop the script execution after redirect
            } else {
                $error_message = "Invalid password!";
            }
        } else {
            $error_message = "No user found with that username!";
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" type="text/css" href="signin.css">
</head>
<header>      
    <nav>
        <h2>Note<span>It<span>!</h2>
        <ul>
            <li><a href="home.php">HOME</a></li>
            <li><a href="register.php">REGISTER</a></li>
            <li><a href="signin.php" class="active">SIGN IN</a></li>
        </ul>
    </nav>
</header>
<body>
    <div class="wrapper">
        <h1>Note<span>It<span>!</h1>
        <form method="POST" action="signin.php">
            <div class="us">
                <p>Username</p>
                <input type="text" name="username" class="input" required>
            </div>
            <div class="passs">
                <p>Password</p>
                <input type="password" name="password" class="input" required>
            </div>
            <div class="forgot">
                <section>
                    <div class="sigx">
                        <input type="checkbox" id="check">
                        <label for="check">Sign Me In</label>
                    </div>
                </section>
                <section>
                    <a href="#">Forgot Password?</a>
                </section>
            </div>
            <div>
                <button class="sign" type="submit">SIGN IN</button>
            </div>

            <?php if (isset($error_message)) { ?>
                <div class="error-message">
                    <p style="color:red;"><?php echo $error_message; ?></p>
                </div>
            <?php } ?>
        </form>
    </div>
</body>
</html>

<style>
   
   * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-image: linear-gradient(to top,rgb(40, 72, 66), white);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
            position: relative;
            margin: 0;
        }

        a {
            text-decoration: none;
        }

        nav a:hover,
        nav a.active {
            color: rgb(65, 65, 160);
            text-decoration: underline;
        }

        nav {
            display: flex;
            padding: 10px 0;
            align-items: center;
            justify-content: space-between;
            margin: 20px;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            color: black;
            font-size: 15px;
            font-weight: 600;
        }

        h2 span {
            color: #00c098;
        }

        h2 {
            font-weight: 900;
            font-size: 30px;
        }

        h2 span span {
            font-size: 35px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
.wrapper{
    background: rgba(255, 255, 255, 0.336);
    width: 400px;
    height: 400px;
    position: relative;
    margin: 0 auto;
    border-radius: 30px;
    box-shadow: 5px 3px 5px 5px gray;
}
.wrapper p{
    margin-left: 20px;
}
h1 span{
    color:  #00c098;
}
h1{
font-weight: 900;
font-size: 40px;
margin-bottom: 30px;
text-align: center;
}
h1 span span{
    font-size: 50px;
    font-family: 'Segoe UI', sans-serif;
}  
.input{
   padding: 7px;
   margin-top: 10px;
   margin-left: 20px;
   width: 340px;  border-radius: 5px;
   outline: none;
   margin-bottom: 10px;
   border-style: ridge;
   border-width: 1px;
}
.forgot{
 display: flex;
justify-content: space-between;
margin-top: 10px;
 
}
.sigx{
    margin-left: 20px;
}
.sign{
    position: absolute;
    text-decoration: none;
    padding: 10px 30px;
    color: white;
    background-color:  #00c098;
    font-size: 12px;
    outline: none;
    border:  #00c098;
    bottom: 10px;
    width: 350px ;
    right: 25px;
    bottom: 40px;
    border-radius: 5px;
}
section a{
   text-decoration: underline;
   margin-right: 20px;
}
.us{
    color: gray;
}
button:hover{
    color: rgb(65, 65, 160);
}
@media (max-width: 750px) {
  .wrapper{
    width: 300px;
    height: 350px;
    position: absolute;
    margin-left: 150px;
    margin-top: 60px; 
    font-size: 12px;
}
h1{
font-weight: 900;
font-size: 20px;
margin-bottom: 30px;
text-align: center;
}
h1 span span{
    font-size: 30px;
    font-family: 'Segoe UI', sans-serif;
}  
.wrapper p{
    margin-left: 40px;
}
.input{
   padding: 5px;
   margin-top: 10px;
   width: 200px; 
   border-radius: 5px;
   outline: none;
   margin-left: 40px;
   margin-bottom: 10px;
   border-style: ridge;
   border-width: 1px;
}
.forgot{
 margin-top: 10px;
 margin-right: 20px;
}
.sigx{
    margin-left: 40px;
}
.sign{
    position: absolute;
    font-size: 12px;
    bottom: 30px;
    width: 220px ;
    border-radius: 5px;
    left: 40px;

}
}
</style>