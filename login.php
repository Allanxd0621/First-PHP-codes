<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - page</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="body">
         <div class="logPanel">
            <form method="POST">
                <h2>Welcome Back!</h2>
                <label for="usernameL">Username</label>
                <input type="text" name="usernameL" id="usernameL">
                <label for="passwordL">Password</label>
                <input type="password" name="passwordL" id="passwordL">
         <?php 

    if(isset($_POST['usernameL']) || isset($_POST['passwordL'])){

        if(empty($_POST['usernameL']) && empty($_POST['passwordL'])){

            echo'You forgot something';

        }else{
            header("Location: home.php");
            exit();
        }
      

    }
    
    ?>
                <button type="submit">Login</button>
                <p class="noAcc">Create Acc</p>
    
            </form>
    
         </div>
    </div>
    <script src="login.js">
    </script>
</body>
</html>