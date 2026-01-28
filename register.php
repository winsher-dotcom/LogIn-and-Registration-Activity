<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In and Registration Activity</title>
    <link rel="stylesheet" href="styles.css">
</head>


<body>
    <div class="form-box active" id="registration-form">
        <form action="process_register.php" method="post">
            <h2>Register</h2>
            <input type="text" name="LastName" placeholder="Last Name" required>
            <input type="text" name="FirstName" placeholder="First Name" required>
            <input type="text" name="MiddleName" placeholder="Middle Name" required>
            <input type="date" id="birthdate" name="birthdate">


            <div class="form-group gender-group">
                <p class="label">Please select your gender:</p>
                <div class="radio-group">
                    <label class="radio-item"><input type="radio" name="gender" value="male"> Male</label>
                    <label class="radio-item"><input type="radio" name="gender" value="female"> Female</label>
                    <label class="radio-item"><input type="radio" name="gender" value="other"> Other</label>
                </div>
            </div>


            <div class="form-group phone-group">
                <label class="label">Phone</label>
                <div class="phone-input">
                    <span class="country-code">+63</span>
                    <input type="tel" name="phone" pattern="[0-9]{10}" placeholder="9171234567" required>
                </div>
            </div>


            <input type="email" name="email" placeholder="Email" required>
            <input type="password" id="password" name="EnterPassword" placeholder="Enter password" required>
            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm password" required>
            <button type="submit" name="register">Register</button>
            <p>Already have an Account? <a href="index.php">Log in here</a></p>
        </form>
    </div>




    <script src="script.js"></script>
</body>
