<?php include "../control/business_registration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Explore Bangladesh | Business Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="site-header compact-header">
        <div class="container">
            <h1 id="main-heading">Business Registration</h1>
            <p class="tagline">Help travellers discover your hotel, resort, or restaurant.</p>
        </div>
    </header>

    <main class="container form-page">
        <section class="form-intro">
            <p >BUSINESS PARTNERS</p>
            <h2>Register your tourism business</h2>
            <p>Fill in the information below. Complete the sections that are relevant to your business type.</p>
        </section>

        <form novalidate action="" method="post" enctype="multipart/form-data" class="registration-form" id="business-form">
            <fieldset class="form-section">
                <legend>01 · Owner Information</legend>
                <div class="form-grid">
                    <div class="form-field"><label for="owner-name">Owner's Full Name *</label><input type="text" id="owner-name" name="owner_name" placeholder="Enter your full name"><p id="owner-name-error" class="validation-message"><?php echo $nameError; ?></p></div>
                    <div class="form-field"><label for="owner-email">Email Address *</label><input type="email" id="owner-email" name="owner_email" placeholder="you@example.com"><p id="owner-email-error" class="validation-message"><?php echo $emailError; ?></p></div>
                    <div class="form-field"><label for="owner-phone">Phone Number *</label><input type="tel" id="owner-phone" name="owner_phone" placeholder="01XXXXXXXXX"><p id="owner-phone-error" class="validation-message"><?php echo $phoneError; ?></p></div>
                    <div class="form-field"><label for="password">Password *</label><input type="password" id="password" name="password" placeholder="Create a password"><p id="business-password-error" class="validation-message"><?php echo $passwordError; ?></p></div>
                    <div class="form-field"><label for="confirm-password">Confirm Password *</label><input type="password" id="confirm-password" name="confirm_password" placeholder="Enter password again"><p id="confirm-password-error" class="validation-message"><?php echo $confirmError; ?></p></div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend>02 · Business Information</legend>
                <div class="form-grid">
                    <div class="form-field"><label for="business-name">Business Name *</label><input type="text" id="business-name" name="business_name" placeholder="Enter your business name"><p id="business-name-error" class="validation-message"><?php echo $businessNameError; ?></p></div>
                    <div class="form-field"><label for="business-type">Business Type *</label><select id="business-type" name="business_type"><option value="">Choose business type</option><option>Hotel</option><option>Resort</option><option>Restaurant</option><option>Other</option></select><p id="business-type-error" class="validation-message"><?php echo $businessTypeError; ?></p></div>
                    <div class="form-field full-width"><label for="address">Business Address *</label><textarea id="address" name="address" rows="3" placeholder="House, road, area, or nearby landmark"></textarea><p id="address-error" class="validation-message"><?php echo $addressError; ?></p></div>
                    <div class="form-field"><label for="district">District *</label><input type="text" id="district" name="district" placeholder="e.g. Cox's Bazar"><p id="district-error" class="validation-message"><?php echo $districtError; ?></p></div>
                    <div class="form-field"><label for="contact-number">Business Contact Number *</label><input type="tel" id="contact-number" name="contact_number" placeholder="01XXXXXXXXX"><p id="contact-number-error" class="validation-message"><?php echo $contactError; ?></p></div>
                    <div class="form-field"><label for="business-email">Business Email</label><input type="email" id="business-email" name="business_email" placeholder="business@example.com"><p id="business-email-error" class="validation-message"><?php echo $businessEmailError; ?></p></div>
                    <div class="form-field full-width"><label for="description">Business Description *</label><textarea id="description" name="description" rows="4" placeholder="Tell travellers about your business"></textarea><p id="description-error" class="validation-message"><?php echo $descriptionError; ?></p></div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend>03 · Service Information</legend>
                <p class="section-help">Complete the fields relevant to your business type.</p>
                <div class="form-grid">
                    <div class="form-field"><label for="room-types">Room Types (hotels/resorts)</label><input type="text" id="room-types" name="room_types" placeholder="e.g. Single, Double, Family"></div>
                    <div class="form-field"><label for="night-price">Estimated Price per Night (BDT)</label><input type="number" id="night-price" name="night_price" placeholder="e.g. 2500"></div>
                    <div class="form-field full-width"><label for="hotel-facilities">Hotel/Resort Facilities</label><textarea id="hotel-facilities" name="hotel_facilities" rows="3" placeholder="e.g. Wi-Fi, parking, breakfast"></textarea></div>
                    <div class="form-field"><label for="cuisine">Cuisine Type (restaurants)</label><input type="text" id="cuisine" name="cuisine" placeholder="e.g. Bangladeshi, Chinese"></div>
                    <div class="form-field"><label for="food-cost">Average Food Cost per Person (BDT)</label><input type="number" id="food-cost" name="food_cost" placeholder="e.g. 500"></div>
                    <div class="form-field"><label for="hours">Opening Hours</label><input type="text" id="hours" name="hours" placeholder="e.g. 9 AM - 10 PM"></div>
                    <div class="form-field full-width"><label for="restaurant-facilities">Restaurant Facilities</label><textarea id="restaurant-facilities" name="restaurant_facilities" rows="3" placeholder="e.g. Family seating, takeaway"></textarea></div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend>04 · Business Images</legend>
                <div class="form-grid">
                    <div class="form-field"><label for="business-photo">Business Logo or Photo</label><input type="file" id="business-photo" name="business_photo" accept="image/*"></div>
                    <div class="form-field"><label for="additional-photo">Additional Image (optional)</label><input type="file" id="additional-photo" name="additional_photo" accept="image/*"></div>
                </div>
            </fieldset>

            <p id="business-message" class="<?php if(empty($hasError)) echo 'success-message'; else echo 'validation-message'; ?>"><?php echo $message; ?></p>
            <div class="form-actions">
                <input class="button" type="submit" name="submit" value="Submit Registration">
                <input class="button" type="reset" value="Reset Form">
            </div>
        </form>

        <p class="page-links"><a href="../Homepage/View/homepage.php">← Homepage</a> <span>|</span> <a href="../Register/register.php">Registration Options</a> <span>|</span> <a href="../Login/login.php">Login</a></p>
    </main>

    <footer class="site-footer">
        <div class="container"><p>Explore Bangladesh · Helping local businesses connect with travellers.</p></div>
    </footer>
</body>
</html>
