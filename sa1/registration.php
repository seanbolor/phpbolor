<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Registration Form</h1>
        
        <?php
        $errors = array();
        $formData = array();
        $success = false;

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            if (empty($_POST["firstName"]) || empty($_POST["lastName"])) {
                $errors["name"] = "Full name is required";
            } else {
                $formData["firstName"] = test_input($_POST["firstName"]);
                $formData["lastName"] = test_input($_POST["lastName"]);
                $formData["middleName"] = test_input($_POST["middleName"]);
            }

            if (empty($_POST["gender"])) {
                $errors["gender"] = "Gender is required";
            } else {
                $formData["gender"] = test_input($_POST["gender"]);
            }

            if (empty($_POST["dob"])) {
                $errors["dob"] = "Date of Birth is required";
            } else {
                $formData["dob"] = test_input($_POST["dob"]);
            }

            $formData["address"] = test_input($_POST["address"] ?? "");
            $formData["city"] = test_input($_POST["city"] ?? "");
            $formData["postalCode"] = test_input($_POST["postalCode"] ?? "");
            $formData["phone"] = test_input($_POST["phone"] ?? "");
            $formData["email"] = test_input($_POST["email"] ?? "");

            $formData["previousSchool"] = test_input($_POST["previousSchool"] ?? "");
            $formData["previousSchoolBoard"] = test_input($_POST["previousSchoolBoard"] ?? "");
            $formData["lastDateAttended"] = test_input($_POST["lastDateAttended"] ?? "");
            $formData["languageInstruction"] = test_input($_POST["languageInstruction"] ?? "");
            $formData["yearCompleted"] = test_input($_POST["yearCompleted"] ?? "");
            $formData["gradeAtPreviousSchool"] = test_input($_POST["gradeAtPreviousSchool"] ?? "");
            $formData["entryType"] = test_input($_POST["entryType"] ?? "");
            $formData["currentYearLevel"] = test_input($_POST["currentYearLevel"] ?? "");

            if (empty($errors)) {
                $success = true;
            }
        }

        function test_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
        ?>

        <?php if ($success): ?>
            <div class="success">
                <h2>✓ Registration Successful!</h2>
                
                <h3>Personal Information</h3>
                <p><strong>First Name:</strong> <?php echo $formData["firstName"]; ?></p>
                <p><strong>Last Name:</strong> <?php echo $formData["lastName"]; ?></p>
                <p><strong>Middle Name:</strong> <?php echo $formData["middleName"]; ?></p>
                <p><strong>Gender:</strong> <?php echo $formData["gender"]; ?></p>
                <p><strong>Date of Birth:</strong> <?php echo $formData["dob"]; ?></p>
                <p><strong>Address:</strong> <?php echo $formData["address"]; ?></p>
                <p><strong>City:</strong> <?php echo $formData["city"]; ?></p>
                <p><strong>Postal Code:</strong> <?php echo $formData["postalCode"]; ?></p>
                <p><strong>Phone Number:</strong> <?php echo $formData["phone"]; ?></p>
                <p><strong>Email:</strong> <?php echo $formData["email"]; ?></p>
                
                <h3>Education Attainment</h3>
                <p><strong>Previous School:</strong> <?php echo $formData["previousSchool"]; ?></p>
                <p><strong>School Board/Municipality:</strong> <?php echo $formData["previousSchoolBoard"]; ?></p>
                <p><strong>Last Date Attended:</strong> <?php echo $formData["lastDateAttended"]; ?></p>
                <p><strong>Year Completed:</strong> <?php echo $formData["yearCompleted"]; ?></p>
                <p><strong>Grade at Previous School:</strong> <?php echo $formData["gradeAtPreviousSchool"]; ?></p>
                <p><strong>Language of Instruction:</strong> <?php echo $formData["languageInstruction"]; ?></p>
                <p><strong>Entry Type:</strong> <?php echo $formData["entryType"]; ?></p>
                <p><strong>Current Year Level:</strong> <?php echo $formData["currentYearLevel"]; ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <!-- Personal Information Section -->
            <div class="form-section">
                <div class="section-header">Personal Information</div>
                <div class="form-row">
                    <div class="form-col-3">
                        <label for="lastName">Last Name:</label>
                        <input type="text" name="lastName" id="lastName" value="<?php echo $formData["lastName"] ?? ''; ?>">
                    </div>
                    <div class="form-col-3">
                        <label for="firstName">First Name:</label>
                        <input type="text" name="firstName" id="firstName" value="<?php echo $formData["firstName"] ?? ''; ?>">
                    </div>
                    <div class="form-col-3">
                        <label for="middleName">Middle Name:</label>
                        <input type="text" name="middleName" id="middleName" value="<?php echo $formData["middleName"] ?? ''; ?>">
                    </div>
                </div>
                <span class="error"><?php echo $errors["name"] ?? ''; ?></span>

                <div class="form-row">
                    <div class="form-col-2">
                        <label for="gender">Gender:</label>
                        <div class="radio-group">
                            <input type="radio" name="gender" id="male" value="Male" <?php echo (isset($formData["gender"]) && $formData["gender"] == "Male") ? "checked" : ""; ?>>
                            <label for="male" class="inline-label">Male</label>
                            <input type="radio" name="gender" id="female" value="Female" <?php echo (isset($formData["gender"]) && $formData["gender"] == "Female") ? "checked" : ""; ?>>
                            <label for="female" class="inline-label">Female</label>
                        </div>
                        <span class="error"><?php echo $errors["gender"] ?? ''; ?></span>
                    </div>
                    <div class="form-col-2">
                        <label for="dob">Date of Birth:</label>
                        <input type="date" name="dob" id="dob" value="<?php echo $formData["dob"] ?? ''; ?>">
                        <span class="error"><?php echo $errors["dob"] ?? ''; ?></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col-2">
                        <label for="address">Address:</label>
                        <input type="text" name="address" id="address" value="<?php echo $formData["address"] ?? ''; ?>">
                    </div>
                    <div class="form-col-2">
                        <label for="city">City:</label>
                        <input type="text" name="city" id="city" value="<?php echo $formData["city"] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col-2">
                        <label for="postalCode">Postal Code:</label>
                        <input type="text" name="postalCode" id="postalCode" value="<?php echo $formData["postalCode"] ?? ''; ?>">
                    </div>
                    <div class="form-col-2">
                        <label for="phone">Phone Number:</label>
                        <input type="text" name="phone" id="phone" value="<?php echo $formData["phone"] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col-2">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" value="<?php echo $formData["email"] ?? ''; ?>">
                    </div>
                </div>
            </div>

            <!-- Education Attainment Section -->
            <div class="form-section">
                <div class="section-header">Education Attainment</div>
                <div class="form-row">
                    <div class="form-col-2">
                        <label for="previousSchool">Name of Previous School:</label>
                        <input type="text" name="previousSchool" id="previousSchool" value="<?php echo $formData["previousSchool"] ?? ''; ?>">
                    </div>
                    <div class="form-col-2">
                        <label for="previousSchoolBoard">Municipality:</label>
                        <input type="text" name="previousSchoolBoard" id="previousSchoolBoard" value="<?php echo $formData["previousSchoolBoard"] ?? ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col-2">
                        <label for="lastDateAttended">Last Date Attended:</label>
                        <input type="date" name="lastDateAttended" id="lastDateAttended" value="<?php echo $formData["lastDateAttended"] ?? ''; ?>">
                    </div>
                    <div class="form-col-2">
                        <label for="yearCompleted">Year Completed:</label>
                        <input type="text" name="yearCompleted" id="yearCompleted" value="<?php echo $formData["yearCompleted"] ?? ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col-2">
                        <label for="languageInstruction">Language of Instruction:</label>
                        <select name="languageInstruction" id="languageInstruction">
                            <option value="">Select Language</option>
                            <option value="English" <?php echo (isset($formData["languageInstruction"]) && $formData["languageInstruction"] == "English") ? "selected" : ""; ?>>English</option>
                            <option value="Tagalog" <?php echo (isset($formData["languageInstruction"]) && $formData["languageInstruction"] == "Tagalog") ? "selected" : ""; ?>>Tagalog</option>
                            <option value="Other" <?php echo (isset($formData["languageInstruction"]) && $formData["languageInstruction"] == "Other") ? "selected" : ""; ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col-2">
                        <label for="gradeAtPreviousSchool">Grade at Previous School:</label>
                        <input type="text" name="gradeAtPreviousSchool" id="gradeAtPreviousSchool" value="<?php echo $formData["gradeAtPreviousSchool"] ?? ''; ?>">
                    </div>
                    <div class="form-col-2">
                        <label for="entryType">Entry Type:</label>
                        <input type="text" name="entryType" id="entryType" value="<?php echo $formData["entryType"] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col-2">
                        <label for="currentYearLevel">Current Year Level:</label>
                        <input type="text" name="currentYearLevel" id="currentYearLevel" value="<?php echo $formData["currentYearLevel"] ?? ''; ?>">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Submit Registration</button>
                <button type="reset" class="btn-reset">Clear Form</button>
            </div>
        </form>
    </div>
</body>
</html>
