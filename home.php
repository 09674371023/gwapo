

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" type="text/css" href="home.css">
  
</head>
<body>
    <header>
        <nav>
            <h2>Note<span>It<span>!</h2>
            <ul>
                <li><a href="#" class="active">HOME</a></li>
                <li><a href="register.php">REGISTER</a></li>
                <li><a href="signin.php">SIGN IN</a></li>
            </ul>
        </nav>
    </header>
    
    <img src="images/picture.png" class="picture" alt="NoteIt! Image">
    
    <div class="container">
        <h1>Note<span>It<span>!</h1>
        <p>Meet NoteIt!, the modernized app that makes<br>
            note-taking a breeze. Jot down ideas<br>
            effortlessly, organize them with ease, and<br>
            retrieve information lightning-fast. Its<br>
            customized formatting options and ideal<br>
            sharing capabilities make NoteIt! an<br>
            indispensable tool for maximizing your<br>
            efficiency.</p>
        <a href="signin.html"><button class="buttom">SIGN IN</button></a>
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
            background-image: linear-gradient(to top,rgb(33, 79, 70), white);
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

        .container {
            background: rgba(255, 255, 255, 0.336);
            width: 400px;
            max-width: 800px;
            text-align: center;
            padding: 20px;
            margin: 90px 0;
            height: auto;
            position: absolute;
            top: 20%;
            right: 250px; /* Move it to the right side */
        }

        h1 span {
            color: #00c098;
        }

        h1 {
            font-weight: 900;
            font-size: 40px;
            margin-bottom: 10px;
        }

        h1 span span {
            font-size: 50px;
            font-family: 'Segoe UI', sans-serif;
        }

        .container p {
            line-height: 30px;
            font-size: 16px;
        }

        .buttom {
            display: inline-block;
            text-decoration: none;
            padding: 10px 50px;
            color: white;
            background-color: #00c098;
            border-radius: 0px;
            font-size: 14px;
            border: #b0c7c2;
            margin: 10px;
        }

        .buttom:hover {
            color: rgb(65, 65, 160);
        }

        .picture {
            position: absolute;
            margin-left: 500px;
            transform: translateX(-50%);
            top: 100px;
            height: auto;
            max-width: 400px;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .container {
                max-width: 90%;
                padding: 15px;
                top: 15%;
                right: 5%; /* Adjust for smaller screens */
            }

            h1 {
                font-size: 30px;
            }

            .buttom {
                padding: 10px 40px;
                font-size: 12px;
            }

            nav ul {
                flex-direction: column;
                text-align: center;
            }

            nav ul li {
                margin: 10px 0;
            }

            .picture {
                position: relative;
                top: 10%;
                margin-left: 0;
                transform: none;
                width: 80%;
            }
        }

        @media (max-width: 480px) {
            h2 {
                font-size: 24px;
            }

            h1 {
                font-size: 26px;
            }

            .container {
                width: 90%;
                padding: 15px;
                right: 5%;
                top: 80%;
            }

            .buttom {
                width: 100%;
                padding: 12px 0;
                font-size: 14px;
            }

            nav {
                padding: 10px;
            }

            nav ul li {
                margin: 8px 0;
            }

            .picture {
                width: 100%;
                height: 250px;
                margin-left: 0;
            }
        }
    </style>
