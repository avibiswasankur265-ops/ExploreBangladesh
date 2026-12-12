 <?php include "control/registration_control.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Bangladesh | Tour Guide Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header class="form-header">
            <p class="brand">Explore Bangladesh</p>
            <h1>Tour Guide Registration</h1>
            <p>Share your knowledge. Help travelers discover Bangladesh.</p>
        </header>

        <form action="" method="post" enctype="multipart/form-data">
            <p class="form-note">All fields are required unless marked optional.</p>

            <fieldset>
                <legend>Personal Information</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="full-name">Full Name</label>
                        <input type="text" id="full-name" name="full_name" autocomplete="name" value="<?php echo old('full_name'); ?>">
                        <?php showError($errors, 'full_name'); ?>
                    </div>
                    <div class="field">
                        <label for="email">Email Address</label>
                        <input type="text" id="email" name="email" autocomplete="email" value="<?php echo old('email'); ?>">
                        <?php showError($errors, 'email'); ?>
                    </div>
                    <div class="field">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" autocomplete="tel" value="<?php echo old('phone'); ?>">
                        <?php showError($errors, 'phone'); ?>
                    </div>
                    <div class="field">
                        <label for="district">Current District</label>
                        <input type="text" id="district" name="district" value="<?php echo old('district'); ?>">
                        <?php showError($errors, 'district'); ?>
                    </div>
                    <div class="field full-width">
                        <span id="gender-label" class="field-label">Gender <span class="optional">(optional)</span></span>
                        <div class="options" role="group" aria-labelledby="gender-label">
                            <label for="male"><input type="radio" id="male" name="gender" value="Male"<?php if (old('gender') == 'Male') { echo ' checked'; } ?>> Male</label>
                            <label for="female"><input type="radio" id="female" name="gender" value="Female"<?php if (old('gender') == 'Female') { echo ' checked'; } ?>> Female</label>
                            <label for="other"><input type="radio" id="other" name="gender" value="Other"<?php if (old('gender') == 'Other') { echo ' checked'; } ?>> Other</label>
                        </div>
                        <?php showError($errors, 'gender'); ?>
                    </div>
                    <div class="field full-width">
                        <label for="address">Full Address</label>
                        <textarea id="address" name="address" rows="3" cols="35" autocomplete="street-address"><?php echo old('address'); ?></textarea>
                        <?php showError($errors, 'address'); ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Account Information</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" autocomplete="new-password">
                        <?php showError($errors, 'password'); ?>
                    </div>
                    <div class="field">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" id="confirm-password" name="confirm_password" autocomplete="new-password">
                        <?php showError($errors, 'confirm_password'); ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Professional Information</legend>
                <div class="form-grid">
                    <div class="field">
                        <label for="experience">Years of Experience</label>
                        <input type="text" id="experience" name="experience" value="<?php echo old('experience'); ?>">
                        <?php showError($errors, 'experience'); ?>
                    </div>
                    <div class="field">
                        <label for="languages">Languages Spoken</label>
                        <input type="text" id="languages" name="languages" placeholder="e.g. Bangla, English" value="<?php echo old('languages'); ?>">
                        <?php showError($errors, 'languages'); ?>
                    </div>
                    <div class="field full-width">
                        <label for="specialization">Specialization</label>
                        <select id="specialization" name="specialization">
                            <option value="">Choose specialization</option>
                            <option<?php if (old('specialization') == 'Beach tourism') { echo ' selected'; } ?>>Beach tourism</option>
                            <option<?php if (old('specialization') == 'Hill and mountain tourism') { echo ' selected'; } ?>>Hill and mountain tourism</option>
                            <option<?php if (old('specialization') == 'Nature and wildlife tourism') { echo ' selected'; } ?>>Nature and wildlife tourism</option>
                            <option<?php if (old('specialization') == 'Historical tourism') { echo ' selected'; } ?>>Historical tourism</option>
                            <option<?php if (old('specialization') == 'Cultural tourism') { echo ' selected'; } ?>>Cultural tourism</option>
                            <option<?php if (old('specialization') == 'Adventure tourism') { echo ' selected'; } ?>>Adventure tourism</option>
                            <option<?php if (old('specialization') == 'Other') { echo ' selected'; } ?>>Other</option>
                        </select>
                        <?php showError($errors, 'specialization'); ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Service Information</legend>
                <div class="form-grid">
                    <div class="field full-width">
                        <label for="destinations">Districts or Destinations Covered</label>
                        <textarea id="destinations" name="destinations" rows="3" cols="35"><?php echo old('destinations'); ?></textarea>
                        <?php showError($errors, 'destinations'); ?>
                    </div>
                    <div class="field">
                        <label for="cost">Estimated Guiding Cost (BDT)</label>
                        <input type="text" id="cost" name="cost" value="<?php echo old('cost'); ?>">
                        <?php showError($errors, 'cost'); ?>
                    </div>
                    <div class="field">
                        <label for="duration">Tour Duration</label>
                        <input type="text" id="duration" name="duration" placeholder="e.g. 1 day, 3 days" value="<?php echo old('duration'); ?>">
                        <?php showError($errors, 'duration'); ?>
                    </div>
                    <div class="field full-width">
                        <label for="tourists">Maximum Number of Tourists</label>
                        <input type="text" id="tourists" name="tourists" value="<?php echo old('tourists'); ?>">
                        <?php showError($errors, 'tourists'); ?>
                    </div>
                    <div class="field full-width">
                        <label for="bio">Short Biography</label>
                        <textarea id="bio" name="bio" rows="4" cols="35"><?php echo old('bio'); ?></textarea>
                        <?php showError($errors, 'bio'); ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Documents and Profile</legend>
                <div class="form-grid">
                    <div class="field full-width">
                        <label for="photo">Profile Photo <span class="optional">(optional)</span></label>
                        <input type="file" id="photo" name="photo" accept="image/*">
                        <?php showError($errors, 'photo'); ?>
                    </div>
                    <div class="field full-width">
                        <label for="identity">Identification Document <span class="optional">(optional)</span></label>
                        <input type="file" id="identity" name="identity">
                        <?php showError($errors, 'identity'); ?>
                    </div>
                </div>
            </fieldset>

            <p id="successmessage">
                <?php echo htmlspecialchars($success); ?>
            </p>
            <div class="buttons">
                <input type="submit" name="reset" value="Reset">
                <input type="submit" name="submit_registration" value="Submit Registration">
            </div>
        </form>

        <nav class="footer-links" aria-label="Related pages">
            <a href="../Login/login.html">Login</a>
            <a href="../Register/register.html">Registration Options</a>
            <a href="../Homepage/View/homepage.html">Homepage</a>
        </nav>
    </main>
</body>
</html>