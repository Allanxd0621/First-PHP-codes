<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up with Php</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="body">
        <div class="signPanel">
            <form method="POST">
                <h2>Sign Up</h2>
                <label for="usernameS">Username</label>
                <input type="text" name="usernameS" id="usernameS">
                <label for="passwordS">Password</label>
                <input type="password" name="passwordS" id="passwordS">
                <button type="submit">Submit</button>
            </form>
    <?php 
        if(isset($_POST['usernameS'])){

            if(empty($_POST['usernameS']) || empty($_POST['passwordS'])){
                echo'Please provide necessary Information';

            }else{
                //temporary since we dont have data base yet
                header("Location: login.php "); //equivalent of window.location href in javascript
                exit();
            }



        }


        ?>
        </div>
    </div>
    
    <script src="script.js">

    </script>
</body>
</html>