<?php
include("../Assets/Connection/connection.php");

if(isset($_POST['btn_submit']))
{
	$name = $_POST['txt_name'];
	$email = $_POST['txt_email'];
	$password = $_POST['txt_pass'];
	$place = $_POST['sel_place'];
	$contact = $_POST['txt_contact'];
	$gender = $_POST['rdo_gender'];
	$dob = $_POST['txt_dob'];
	
	$photo = $_FILES['file_photo']['name'];
	$photoPath = $_FILES['file_photo']['tmp_name'];
	move_uploaded_file($photoPath,"../Assets/Files/User/UserPic/".$photo);
	
	$proof = $_FILES['file_proof']['name'];
	$proofPath = $_FILES['file_proof']['tmp_name'];
	move_uploaded_file($proofPath,"../Assets/Files/User/UserProof/".$proof);
	
	$insQry = "INSERT INTO tbl_user(user_name, user_email, user_password, place_id, user_contact, user_gender, user_dob, user_image, user_proof)
	           VALUES ('".$name."', '".$email."', '".$password."', '".$place."', '".$contact."', '".$gender."', '".$dob."', '".$photo."', '".$proof."')";
	if($Con->query($insQry))
	{
		echo "<script>alert('User Registered Successfully');window.location='User.php';</script>";
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rhythm Waves :: User Registration</title>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6d5dfc;
            --primary-light: #8a7dff;
            --primary-dark: #5a4fcf;
            --secondary: #ff7eb3;
            --text: #333344;
            --text-light: #666677;
            --background: #f8f9ff;
            --card: #ffffff;
            --border: #e1e5f2;
            --success: #4ade80;
            --error: #f87171;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text);
        }

        .main-container {
            background: var(--card);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(109, 93, 252, 0.1);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            display: flex;
            flex-direction: row;
            min-height: 700px;
            animation: fadeInUp 0.8s ease-out;
            position: relative;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo-icon {
            font-size: 2.5rem;
            margin-right: 15px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .lottie-container {
            width: 280px;
            height: 280px;
            margin: 30px 0;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
        }

        .left-panel h1 {
            font-size: 2.8em;
            margin-bottom: 15px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .left-panel p {
            font-size: 1.2em;
            opacity: 0.9;
            line-height: 1.6;
            max-width: 350px;
            margin-bottom: 30px;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .feature {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.15);
            padding: 10px 15px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            font-size: 0.9em;
        }

        .feature i {
            margin-right: 8px;
            font-size: 1.1em;
        }

        .right-panel {
            flex: 1.2;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
        }

        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .form-header h2 {
            font-size: 2.2em;
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .form-header p {
            color: var(--text-light);
            font-size: 1.1em;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 600;
            font-size: 0.95em;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #fafbfc;
            color: var(--text);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(109, 93, 252, 0.15);
        }

        .form-group.success input,
        .form-group.success select {
            border-color: var(--success);
        }

        .form-group.error input,
        .form-group.error select {
            border-color: var(--error);
        }

        .form-group .error-message {
            color: var(--error);
            font-size: 0.85em;
            margin-top: 5px;
            display: none;
        }

        .form-group.error .error-message {
            display: block;
        }

        .gender-group {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .gender-option {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 20px;
            background: #fafbfc;
            border: 2px solid var(--border);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
            font-weight: 500;
        }

        .gender-option input[type="radio"] {
            display: none;
        }

        .gender-option:hover {
            border-color: var(--primary-light);
            background: #f0f4ff;
        }

        .gender-option.selected {
            border-color: var(--primary);
            background: #f0f4ff;
            color: var(--primary);
            font-weight: 600;
        }

        .file-group {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-group input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        .file-group label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 20px;
            background: #fafbfc;
            border: 2px dashed var(--border);
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--text-light);
            font-weight: 500;
        }

        .file-group:hover label {
            border-color: var(--primary);
            background: #f0f4ff;
            color: var(--primary);
        }

        .file-name {
            margin-top: 8px;
            font-size: 0.85em;
            color: var(--text-light);
            display: none;
        }

        .file-group.has-file .file-name {
            display: block;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 8px 20px rgba(109, 93, 252, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(109, 93, 252, 0.4);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: var(--text-light);
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        @media (max-width: 968px) {
            .main-container {
                flex-direction: column;
                max-width: 600px;
                min-height: auto;
            }

            .left-panel {
                padding: 40px 30px;
                min-height: 300px;
            }

            .lottie-container {
                width: 180px;
                height: 180px;
            }

            .left-panel h1 {
                font-size: 2.2em;
            }

            .left-panel p {
                font-size: 1em;
            }

            .right-panel {
                padding: 40px 30px;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }

        @media (max-width: 480px) {
            .gender-group {
                flex-direction: column;
            }
            
            .features {
                flex-direction: column;
                align-items: center;
            }
            
            .feature {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="left-panel">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-music"></i>
                </div>
                <div class="logo-text">Rhythm Waves</div>
            </div>
            <div class="lottie-container">
                <lottie-player src="https://lottie.host/6de62f7d-f0c8-4019-bef0-c36774965512/ODETMZERib.json" background="transparent" speed="1" style="width: 100%; height: 100%;" loop autoplay></lottie-player>
            </div>
            <h1>Unlock Your Musical Potential</h1>
            <p>Join thousands of students learning instruments with expert guidance. Start your musical journey today!</p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-guitar"></i>
                    <span>Multiple Instruments</span>
                </div>
                <div class="feature">
                    <i class="fas fa-user-tie"></i>
                    <span>Expert Instructors</span>
                </div>
                <div class="feature">
                    <i class="fas fa-video"></i>
                    <span>Live & Recorded Lessons</span>
                </div>
            </div>
        </div>
        
        <div class="right-panel">
            <div class="form-header">
                <h2>Create Your Account</h2>
                <p>Join our community of music enthusiasts</p>
            </div>
            
            <form id="form1" name="form1" method="post" action="User.php" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="txt_name">Full Name</label>
                        <input type="text" name="txt_name" id="txt_name" required 
                               placeholder="Enter Your Full Name"
                               pattern="^[A-Z]+[a-zA-Z ]*$"
                               title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" />
                        <div class="error-message">Please enter a valid name (only letters and spaces, first letter capital)</div>
                    </div>

                    <div class="form-group">
                        <label for="txt_email">Email Address</label>
                        <input type="email" name="txt_email" id="txt_email" required placeholder="Enter Your Email" />
                        <div class="error-message">Please enter a valid email address</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="txt_pass">Password</label>
                    <input type="password" name="txt_pass" id="txt_pass" required placeholder="Enter Secure Password"
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                           title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    <div class="error-message">Password must contain at least 8 characters with uppercase, lowercase letters and a number</div>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <div class="gender-group">
                        <label class="gender-option" for="rdo_male">
                            <input type="radio" name="rdo_gender" id="rdo_male" value="Male" required />
                            <span class="gender-label">Male</span>
                        </label>
                        <label class="gender-option" for="rdo_female">
                            <input type="radio" name="rdo_gender" id="rdo_female" value="Female" />
                            <span class="gender-label">Female</span>
                        </label>
                        <label class="gender-option" for="rdo_other">
                            <input type="radio" name="rdo_gender" id="rdo_other" value="Other" />
                            <span class="gender-label">Other</span>
                        </label>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="txt_dob">Date of Birth</label>
                        <input type="date" name="txt_dob" id="txt_dob" required max="<?php echo date('Y-m-d'); ?>" />
                        <div class="error-message">Please select a valid date of birth</div>
                    </div>

                    <div class="form-group">
                        <label for="txt_contact">Contact Number</label>
                        <input type="text" name="txt_contact" id="txt_contact" required
                               placeholder="Enter Your Contact Number"
                               pattern="[6-9]{1}[0-9]{9}"
                               title="Phone number starting with 6-9 followed by 9 digits 0-9" />
                        <div class="error-message">Please enter a valid 10-digit phone number</div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="sel_state">State</label>
                        <select name="sel_state" id="sel_state" onchange="getDistrict(this.value)" required>
                            <option value="">--Select State--</option>
                            <?php
                                $selState = "SELECT * FROM tbl_state";
                                $resState = $Con->query($selState);
                                while($state = $resState->fetch_assoc())
                                {
                            ?>
                            <option value="<?php echo $state['state_id']; ?>"><?php echo $state['state_name']; ?></option>
                            <?php
                                }
                            ?>
                        </select>
                        <div class="error-message">Please select your state</div>
                    </div>

                    <div class="form-group">
                        <label for="sel_district">District</label>
                        <select name="sel_district" id="sel_district" onchange="getPlace(this.value)" required>
                            <option value="">--Select District--</option>
                        </select>
                        <div class="error-message">Please select your district</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="sel_place">Place</label>
                    <select name="sel_place" id="sel_place" required>
                        <option value="">--Select Place--</option>
                    </select>
                    <div class="error-message">Please select your place</div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="file_photo">Profile Image</label>
                        <div class="file-group" id="photo-group">
                            <input type="file" name="file_photo" id="file_photo" required accept="image/*" />
                            <label for="file_photo">
                                <i class="fas fa-camera"></i>
                                <span>Choose Profile Image</span>
                            </label>
                            <div class="file-name" id="photo-name"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="file_proof">User Proof (ID)</label>
                        <div class="file-group" id="proof-group">
                            <input type="file" name="file_proof" id="file_proof" required accept=".pdf,.jpg,.jpeg,.png" />
                            <label for="file_proof">
                                <i class="fas fa-file-upload"></i>
                                <span>Upload Proof Document</span>
                            </label>
                            <div class="file-name" id="proof-name"></div>
                        </div>
                    </div>
                </div>

                <button type="submit" name="btn_submit" id="btn_submit" class="submit-btn">
                    <i class="fas fa-user-plus"></i>
                    Register Now
                </button>
                
                <div class="login-link">
                    Already have an account? <a href="login.php">Sign In</a>
                </div>
            </form>
        </div>
    </div>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script>
        // Form validation and interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Password visibility toggle
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('txt_pass');
            
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
            
            // Gender selection styling
            const genderOptions = document.querySelectorAll('.gender-option');
            genderOptions.forEach(option => {
                option.addEventListener('click', function() {
                    genderOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });
            
            // File input display
            const photoInput = document.getElementById('file_photo');
            const proofInput = document.getElementById('file_proof');
            
            photoInput.addEventListener('change', function() {
                const fileName = this.files[0] ? this.files[0].name : '';
                document.getElementById('photo-name').textContent = fileName;
                document.getElementById('photo-group').classList.toggle('has-file', fileName !== '');
            });
            
            proofInput.addEventListener('change', function() {
                const fileName = this.files[0] ? this.files[0].name : '';
                document.getElementById('proof-name').textContent = fileName;
                document.getElementById('proof-group').classList.toggle('has-file', fileName !== '');
            });
            
            // Real-time validation
            const inputs = document.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });
                
                input.addEventListener('input', function() {
                    if (this.classList.contains('error')) {
                        validateField(this);
                    }
                });
            });
            
            function validateField(field) {
                const formGroup = field.closest('.form-group');
                
                if (field.checkValidity()) {
                    formGroup.classList.remove('error');
                    formGroup.classList.add('success');
                } else {
                    formGroup.classList.remove('success');
                    formGroup.classList.add('error');
                }
            }
            
            // Form submission
            const form = document.getElementById('form1');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                inputs.forEach(input => {
                    if (!input.checkValidity()) {
                        isValid = false;
                        validateField(input);
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    // Scroll to first error
                    const firstError = document.querySelector('.error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        });

        function getDistrict(stateId) {
            if (stateId) {
                $.ajax({
                    url: "../Assets/AjaxPages/AjaxDistrict.php?sid=" + stateId,
                    success: function(result) {
                        $("#sel_district").html(result);
                    }
                });
            } else {
                $("#sel_district").html('<option value="">--Select District--</option>');
            }
        }

        function getPlace(districtId) {
            if (districtId) {
                $.ajax({
                    url: "../Assets/AjaxPages/AjaxPlace.php?did=" + districtId,
                    success: function(result) {
                        $("#sel_place").html(result);
                    }
                });
            } else {
                $("#sel_place").html('<option value="">--Select Place--</option>');
            }
        }
    </script>
</body>
</html> 