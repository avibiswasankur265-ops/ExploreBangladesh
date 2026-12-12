<?php include "../control/guide_registration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>

    <title>Explore Bangladesh | Tour Guide Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

            <center>

                <h1>Tour Guide Registration</h1>

            </center>
            <br>
        <br><br>
        
            <form action="" method="post" id="guide-form" enctype="multipart/form-data" novalidate>
                <fieldset><legend>Personal Information</legend>
                    
                        <label for="full-name">Full Name:</label><br><input type="text" id="full-name" name="full_name"><br><br>
                        <label for="email">Email Address:</label><br><input type="email" id="email" name="email"><br><br>
                        <label for="phone">Phone Number:</label><br><input type="tel" id="phone" name="phone"><br><br>
                        Gender (optional):<br><input type="radio" id="male" name="gender" value="Male"><label for="male">Male</label> <input type="radio" id="female" name="gender" value="Female"><label for="female">Female</label> <input type="radio" id="other" name="gender" value="Other"><label for="other">Other</label><br><br>
                        <label for="district">Current District:</label><br><input type="text" id="district" name="district"><br><br>
                        <label for="address">Full Address:</label><br><textarea id="address" name="address" rows="3" cols="35"></textarea><br><br>
                    <br><br>
                </fieldset><br>
                <fieldset><legend>Account Information</legend>
                    
                        <label for="password">Password:</label><br><input type="password" id="password" name="password"><br><br>
                        <label for="confirm-password">Confirm Password:</label><br><input type="password" id="confirm-password" name="confirm_password"><br><br>
                    <br><br>
                </fieldset><br>
                <fieldset><legend>Professional Information</legend>
                    
                        <label for="experience">Years of Experience:</label><br><input type="number" id="experience" name="experience"><br><br>
                        <label for="languages">Languages Spoken:</label><br><input type="text" id="languages" name="languages" placeholder="e.g. Bangla, English"><br><br>
                        <label for="specialization">Specialization:</label><br><select id="specialization" name="specialization"><option value="">Choose specialization</option><option>Beach tourism</option><option>Hill and mountain tourism</option><option>Nature and wildlife tourism</option><option>Historical tourism</option><option>Cultural tourism</option><option>Adventure tourism</option><option>Other</option></select><br><br>
                    <br><br>
                </fieldset><br>
                <fieldset><legend>Service Information</legend>
                    
                        <label for="destinations">Districts or Destinations Covered:</label><br><textarea id="destinations" name="destinations" rows="3" cols="35"></textarea><br><br>
                        <label for="cost">Estimated Guiding Cost (BDT):</label><br><input type="number" id="cost" name="cost"><br><br>
                        <label for="duration">Tour Duration:</label><br><input type="text" id="duration" name="duration" placeholder="e.g. 1 day, 3 days"><br><br>
                        <label for="tourists">Maximum Number of Tourists:</label><br><input type="number" id="tourists" name="tourists"><br><br>
                        <label for="bio">Short Biography:</label><br><textarea id="bio" name="bio" rows="4" cols="35"></textarea><br><br>
                    <br><br>
                </fieldset><br>
                <fieldset><legend>Documents and Profile</legend>
                    
                        <label for="photo">Profile Photo:</label><br><input type="file" id="photo" name="photo" accept="image/*"><br><br>
                        <label for="identity">Identification Document (optional):</label><br><input type="file" id="identity" name="identity"><br><br>
                    <br><br>
                </fieldset>
                <div id="guide-message" class="validation-message"><?php echo htmlspecialchars($guideMessage); ?><br><?php foreach ($guideErrors as $error) { echo htmlspecialchars($error) . "<br>"; } ?></div>
                <p align="center"><input type="submit" name="submit" value="Submit Registration"> <input type="reset" value="Reset"></p>
            </form>
        <br><br>
        <p align="center"><a href="../Login/login.php">Login</a> | <a href="../Register/register.php">Registration Options</a> | <a href="../Homepage/View/homepage.php">Homepage</a></p><br><br>
    <br><br>
</body>
</html>
