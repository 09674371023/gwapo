<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "noteit";

$conn = new mysqli($servername, $username, $password, $database);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize error message
$error_message = "";

// If the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];

    // Check if username already exists
    $sql_check_username = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql_check_username);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Username already exists, set error message
        $error_message = "Username already exists! Please choose a different username.";
    } else {
        // Check if email already exists
        $sql_check_email = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql_check_email);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Email already exists, set error message
            $error_message = "Email is already registered! Please enter a different email.";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert data into the database if username and email are unique
            $sql = "INSERT INTO users (name, age, email, username, password, gender) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $name, $age, $email, $username, $hashed_password, $gender);

            if ($stmt->execute()) {
                // After successful registration, redirect to the sign-in page
                header("Location: signin.php");
                exit();
            } else {
                $error_message = "Error: " . $stmt->error;
            }
        }
    }

    // Close the prepared statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="register.css">
</head>
<header>      
    <nav>
        <h2>Note<span>It</span>!</h2>
        <ul>
            <li><a href="home.php">HOME</a></li>
            <li><a href="register.php" class="active">REGISTER</a></li>
            <li><a href="signin.php">SIGN IN</a></li>
        </ul>
    </nav>
</header>

<body>
    <img src="images/picture.png" class="picture">
    <div class="wrapper">
        <h1>Note<span>It!</span></h1>       
        <h3>Registration <span>Form</span></h3>

        <!-- Display error messages if any -->
        <?php if (!empty($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="boxes">
            <form action="register.php" method="POST">
                <p>Name:</p>
                <input type="text" name="name" class="box" required>
                <p>Age:</p>
                <input type="text" name="age" class="box" required>
                <p>Email:</p>
                <input type="email" name="email" class="box" required>
                <p>Username:</p>
                <input type="text" name="username" class="box" required>
                <p>Password:</p>
                <input type="password" name="password" class="box" required>
                <section>
                    <p>Gender:</p>
                    <div class="checki">
                        <input type="radio" name="gender" id="male" value="Male">
                        <label for="male">Male</label>
                        <input type="radio" name="gender" id="female" value="Female">
                        <label for="female">Female</label>
                    </div>
                </section>
                <div>
                    <button class="sign" type="submit">REGISTER</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<style>
    .error {
        color: red;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 20px;
    }
    * {
       margin: 0;
       padding: 0;
       box-sizing: border-box;
       font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
   }

   body {
       background-image: linear-gradient(to top,rgb(18, 53, 46), white);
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
.picture{
position: absolute;
margin-left: 200px;
height: 400px;
top: 200px;
}
.wrapper{
background: rgba(255, 255, 255, 0.336);
width: 400px;
height:600px;
margin-left: 700px;
margin-top: 20px; 
position: absolute;
border-radius: 30px;
box-shadow: 5px 3px 5px 5px gray;
}
.wrapper p{
margin: 10px 100px;
color: gray;
}
h1 span{
color:  #00c098;
}
h1{
font-weight: 900;
font-size: 40px;
margin-bottom: 0px;
text-align: center;
}
h1 span span{
font-size: 50px;
font-family: 'Segoe UI', sans-serif;
}  
h3{
text-align: center;
font-size: 30px;
color: #00c098;
}
h3 span{
color: white;
-webkit-text-stroke: 1px #00c098;

}
.box{
padding: 5px;
width: 200px; 
border-radius: 5px;
outline: none;
margin: 0 100px;
border-style: ridge;
border-width: 1px;
}
.checki{
margin: 0 100px;
color: gray;
}
.sign{
position: relative;
text-decoration: none;
padding: 10px 30px;
color: white;
background-color:  #00c098;
border-radius: 0px;
font-size: 12px;
outline: none;
border:  #00c098;
bottom: -20px;
width: 200px ;
right: -100px;
border-radius: 5px;
}
button:hover{
color: rgb(65, 65, 160);
}
@media (max-width: 750px){
  .picture{
   position: absolute;
   margin-left: 0px;
   height: 250px;
   top: 150px;
}
.wrapper{
   background-color: white;
   width: 200px;
   height: 500px;
   margin-left: 50px;
   margin-top: 300px; 
   position: absolute;
   border-radius: 30px;
   box-shadow: 5px 3px 5px 3px gray;
}
.wrapper p{
   margin-left: 20px;
   margin-bottom: 10px;
   font-size: 12px;
   color: gray;
}
h1 span{
   color:  #00c098;
}
h1{
font-weight: 900;
font-size: 20px;
margin-bottom: 0px;
text-align: center;
}
h1 span span{
   font-size: 25px;
   font-family: 'Segoe UI', sans-serif;
}  
h3{
   text-align: center;
   font-size: 15px;
   color: #00c098;
}
h3 span{
color: white;
-webkit-text-stroke: 1px #00c098;

}
.box{
   padding: 3px;
   width: 100px; 
   border-radius: 5px;
   outline: none;
   margin-left: 20px;
   margin-bottom: 0px;
   border-style: ridge;
   border-width: 1px;
}
.box--2{
  position: absolute;
  top: 90px;
  left: 150px;
}
.checki{
   font-size: 12px;
   margin-left: 50px;
}
.sign{
    position: relative;
    text-decoration: none;
    padding: 10px 30px;
    color: white;
    background-color:  #00c098;
    font-size: 12px;
    outline: none;
    border:  #00c098;
    width: 100px ;
    right: -50px;
    border-radius: 5px;
    margin-top: -10px;
}
}

</style>