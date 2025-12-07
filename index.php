<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .container {
            max-width: 600px;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 3em;
            margin-bottom: 10px;
            color: #D83A4E;
        }
        p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }
        .social-icons {
            margin-top: 20px;
        }
        .social-icons a {
            text-decoration: none;
            color: #D83A4E;
            margin: 0 10px;
            font-size: 1.5em;
        }
        .subscribe-form {
            margin-top: 20px;
        }
        .subscribe-form input[type="email"] {
            padding: 10px;
            font-size: 1em;
            width: 70%;
            max-width: 300px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .subscribe-form input[type="submit"] {
            padding: 10px 20px;
            font-size: 1em;
            color: #fff;
            background-color: #D83A4E;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .subscribe-form input[type="submit"]:hover {
            background-color: #bf2e40;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Coming Soon</h1>
        <p>Our website is under construction. We'll be here soon with our new awesome site, subscribe to be notified.</p>
        <div class="subscribe-form">
            <input type="email" placeholder="Enter your email" required>
            <input type="submit" value="Notify Me">
        </div>
        <div class="social-icons">
            <a href="#"><img src="assets/images/facebook.png" alt="Facebook"></a>
            <a href="#"><img src="assets/images/twitter.png" alt="Twitter"></a>
            <a href="#"><img src="assets/images/instagram.png" alt="Instagram"></a>
        </div>
    </div>
</body>
</html>
