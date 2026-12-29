
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <link rel="stylesheet" href="/Super_Hostel/public/css/profile.css">
</head>

<body>

    <div class="main">

        <h1>My Profile</h1>
        <p>View and manage your personal account information.</p>

        <div class="subtitle">

            <div class="sub-text">
                <h2>Super Hostel Management</h2>
                <p>
                    Your profile helps us provide better and
                    <br>
                    more personalized hostel services.
                </p>
            </div>

            <div class="image">
                <img src="/Super_Hostel/public/images/hostel.png"
                     alt="Hostel Building">
            </div>

        </div>

        <div class="profile-section">

            <div class="profile">

                <div class="avatar">
                    <h2 id="userAvatar">U</h2>
                </div>

                <h2 class="user-name" id="userName">Name</h2>

                <hr>

                <h3>Profile Information</h3>

                <label>Full Name:</label>
                <input type="text" id="displayName"
                    placeholder="Full Name" readonly>
                <br><br>

                <label>Email:</label>
                <input type="email" id="displayEmail"
                    placeholder="Email Address" readonly>
                <br><br>

                <label>Phone:</label>
                <input type="text" id="displayPhone"
                    placeholder="Phone Number" readonly>
                <br><br>

                <label>Gender:</label>
                <input type="text" id="displayGender"
                    placeholder="Gender" readonly>
                <br><br>

                <label>Date of Birth:</label>
                <input type="text" id="displayDob"
                    placeholder="Date of Birth" readonly>
                <br><br>

                <label>Address:</label>
                <input type="text" id="displayAddress"
                    placeholder="Address" readonly>
                <br><br>

            </div>

            <div class="editprofile">

                <h2>Edit Profile Information</h2>
                <p>Update your personal details.</p>

                <form action="#" method="post"
                    onsubmit="return validateForm()">

                    <label for="fullname">Full Name:</label>
                    <input type="text" id="fullname" name="fullname"
                        placeholder="Enter your full name">

                    <br><br>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email"
                        placeholder="Enter your email">

                    <br><br>

                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone"
                        placeholder="Enter your phone number">

                    <br><br>

                    <label>Gender:</label>

                    <input type="radio" id="male" name="gender" value="Male">
                    <label for="male">Male</label>

                    <input type="radio" id="female" name="gender" value="Female">
                    <label for="female">Female</label>

                    <input type="radio" id="other" name="gender" value="Other">
                    <label for="other">Other</label>

                    <br><br>

                    <label for="dob">Date of Birth:</label>
                    <input type="date" id="dob" name="dob">

                    <br><br>

                    <label for="address">Address:</label>
                    <textarea id="address" name="address"
                        placeholder="Enter your address"></textarea>

                    <br><br>

                    <p id="error" style="color: red;"></p>

                    <input type="submit" value="Save Changes">
                    <input type="reset" value="Reset">

                </form>

            </div>

        </div>

    </div>

    <script src="/Super_Hostel/public/js/profile.js"></script>

</body>
</html>
