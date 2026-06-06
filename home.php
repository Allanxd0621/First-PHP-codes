<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - page</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="editProfile.css">
</head>
<body>
    <!--
    reviewing my javascript skills
-->
<?php 
         if(isset($_POST['editName']) || isset($_POST['editBio'])){

                if(isset($_POST['editName'])){
                    $editName = $_POST['editName']; //if there is something inputted put it in the $editname variable 
                }

        }
            
     ?>

<div class="body">
 <header>
    <img src="" alt="" class="profileHeader">
    <input type="text" name="searchBar" id="searchBar" placeholder="Search..">
 </header>
 <div class="profilePanel">
    
    <div class="profilePanelHeader">
        <p id="editProfile">Edit Profile</p>
        <img src="" alt="" class="profilePicture">
        <button id="backProfileBtn">←</button>
    </div>
    <div class="profileInfo">
        <h2 class="profileName"><?php echo $editName; ?></h2>
        <p class="profileBio">wejwewefwefoiwejfowefwef</p>
    </div>
    </div>

        <div class="editProfilePanel">
            <form method="POST">
                <h2 class="editTitle" >Edit your Profile</h2>
                <button id="backEditBtn">x</button>
                <label for="editName">Username</label>
                <br>
                <input type="text" name="editName" id="editName" class="editInput">
                <br>
                <br>
                <label for="editBio">Bio</label>
                <br>
                <input type="text" name="editBio" id="editBio" class="editInput">
                <br> <br>
                <label for="editPfp">Upload your Profile</label>
                <br> <br>
                <input type="file" name="editPfp" id="editPfp">

                <br><br>
                <button type="submit">Save Profile</button>
                
                
            </form>
        
        </div>


    <nav class="navBar">
    
    </nav>

</div>

<script src="profile.js"></script>
</body>
</html>