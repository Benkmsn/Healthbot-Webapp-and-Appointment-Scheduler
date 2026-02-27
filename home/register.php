<?php
/**
 * User Registration Handler
 * 
 * Processes new user registrations with profile picture upload.
 * Implements secure password hashing and input validation.
 * Checks for duplicate emails before creating accounts.
 * 
 * @package UPSAHealthBot
 * @author Benjamin Kusiemsem
 */

require '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate user input
    $firstname = filter_var($_POST['firstname']);
    $lastname = filter_var($_POST['lastname']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $message = array(); // Array to collect validation errors

    // Validate password match
    if ($password !== $confirm_password) {
        $message[] = 'Passwords do not match';
    }

    // Hash password using bcrypt (PASSWORD_DEFAULT)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Handle file upload
    $target_dir = "profile/images/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["avatar"]["name"]);
    $avatar_filename = basename($_FILES["avatar"]["name"]); // Store only the filename
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file is a actual image or fake image
    $check = getimagesize($_FILES["avatar"]["tmp_name"]);
    if($check === false) {
        $message[] = "File is not an image.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["avatar"]["size"] > 500000) {
        $message[] = "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    $allowed_formats = array("jpg", "jpeg", "png");
    if (!in_array($imageFileType, $allowed_formats)) {
        $message[] = "Sorry, only JPG, JPEG, & PNG files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $message[] = "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
            echo "The file ". htmlspecialchars( basename( $_FILES["avatar"]["name"])). " has been uploaded.";
        } else {
            $message[] = "Sorry, there was an error uploading your file.";
        }
    }

    // Check if email or name already exists in the database
    $stmt = get_db()->prepare("SELECT * FROM users WHERE email = ? OR firstname = ? OR lastname = ?");
    $stmt->execute([$email, $firstname, $lastname]);
    $user = $stmt->fetch();
    if ($user) {
        $message[] = "Email or name already exists.";
    }

    // Insert user data into database if no errors
    if (empty($message)) {
        try {
            $stmt = get_db()->prepare("INSERT INTO users (firstname, lastname, email, password, avatar) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$firstname, $lastname, $email, $hashed_password, $avatar_filename]); // Use the filename only
            // Redirect to login page
            header("Location: login.php");
            exit;
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="images/favicon.ico">
    <title>Register | UPSA Health Chatbot</title>
    <link rel="stylesheet" href="assets/css/bundle.css?v131">
    <link rel="stylesheet" href="assets/css/app.css?v131">
</head>

<body class="tyn-body">
    <div class="tyn-root">
        <div class="tyn-content tyn-auth tyn-auth-centered">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <div class="mb-3 text-center">
                            <a class="tyn-logo tyn-logo-sm" href="register.php">
                                <svg width="70px" height="70px" viewBox="-2.4 -2.4 28.80 28.80" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#e69119" stroke="#e69119" transform="rotate(0)matrix(1, 0, 0, 1, 0, 0)"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-2.4" y="-2.4" width="28.80" height="28.80" rx="14.4" fill="#2f436a" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.096"></g><g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <title>ic_fluent_bot_24_filled</title> <desc>Created with Sketch.</desc> <g id="🔍-Product-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="ic_fluent_bot_24_filled" fill="#e69119" fill-rule="nonzero"> <path d="M17.7530511,13.999921 C18.9956918,13.999921 20.0030511,15.0072804 20.0030511,16.249921 L20.0030511,17.1550008 C20.0030511,18.2486786 19.5255957,19.2878579 18.6957793,20.0002733 C17.1303315,21.344244 14.8899962,22.0010712 12,22.0010712 C9.11050247,22.0010712 6.87168436,21.3444691 5.30881727,20.0007885 C4.48019625,19.2883988 4.00354153,18.2500002 4.00354153,17.1572408 L4.00354153,16.249921 C4.00354153,15.0072804 5.01090084,13.999921 6.25354153,13.999921 L17.7530511,13.999921 Z M11.8985607,2.00734093 L12.0003312,2.00049432 C12.380027,2.00049432 12.6938222,2.2826482 12.7434846,2.64872376 L12.7503312,2.75049432 L12.7495415,3.49949432 L16.25,3.5 C17.4926407,3.5 18.5,4.50735931 18.5,5.75 L18.5,10.254591 C18.5,11.4972317 17.4926407,12.504591 16.25,12.504591 L7.75,12.504591 C6.50735931,12.504591 5.5,11.4972317 5.5,10.254591 L5.5,5.75 C5.5,4.50735931 6.50735931,3.5 7.75,3.5 L11.2495415,3.49949432 L11.2503312,2.75049432 C11.2503312,2.37079855 11.5324851,2.05700336 11.8985607,2.00734093 L12.0003312,2.00049432 L11.8985607,2.00734093 Z M9.74928905,6.5 C9.05932576,6.5 8.5,7.05932576 8.5,7.74928905 C8.5,8.43925235 9.05932576,8.99857811 9.74928905,8.99857811 C10.4392523,8.99857811 10.9985781,8.43925235 10.9985781,7.74928905 C10.9985781,7.05932576 10.4392523,6.5 9.74928905,6.5 Z M14.2420255,6.5 C13.5520622,6.5 12.9927364,7.05932576 12.9927364,7.74928905 C12.9927364,8.43925235 13.5520622,8.99857811 14.2420255,8.99857811 C14.9319888,8.99857811 15.4913145,8.43925235 15.4913145,7.74928905 C15.4913145,7.05932576 14.9319888,6.5 14.2420255,6.5 Z" id="🎨-Color"> </path> </g> </g> </g></svg>
                                <h2>UPSA Health Chatbot</h2>
                            </a>
                        </div>
                        <div class="card border-0">
                            <div class="p-4">
                                <h3>Create Account</h3>
                                <?php 
                                if (!empty($message)) {
                                    echo '<div class="message">';
                                    foreach ($message as $error) {
                                        echo $error . "<br>";
                                    }
                                    echo '</div>';
                                }
                                ?>

                                <form action="" method="post" enctype="multipart/form-data">
                                <div class="row g-3 gx-4">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="form-label" for="username">Enter Firstname</label>
                                            <div class="form-control-wrap">
                                                <input type="text" name="firstname" class="form-control" id="username" placeholder="firstname" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="form-label" for="username">Enter Lastname</label>
                                            <div class="form-control-wrap">
                                                <input type="text" name="lastname" class="form-control" id="username" placeholder="lastname" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">Email Address</label>
                                            <div class="form-control-wrap">
                                                <input type="text" name="email" class="form-control" id="email-address" placeholder="youremail@example.com" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="form-label" for="password">Password</label>
                                            <div class="form-control-wrap">
                                                <input type="password" name="password" class="form-control" id="password" placeholder="password">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="form-label" for="repeat-password">Password Repeat</label>
                                            <div class="form-control-wrap">
                                                <input type="password" name="confirm_password" class="form-control" id="repeat-password" placeholder="password again">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="form-label" for="avatar">Upload profile photo</label>
                                            <div class="form-control-wrap">
                                                <input type="file" name="avatar" class="form-control" id="avatar" accept="image/*">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="muteFor" id="privacy-term-agree" required>
                                            <label class="form-check-label" for="privacy-term-agree"> I agree with <a href="#">privacy policy &amp; terms</a>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit"name="submit" class="btn btn-primary w-100">Register</button> 
                                    </div>
                                </div><!-- .row -->
                            </form>
                            </div>
                        </div><!-- .card -->
                        <div class="text-center mt-4">
                            <p class="small">Already have an account? <a href="login.php">Login</a></p>
                        </div>
                    </div><!-- .col -->
                </div><!-- .row -->
            </div><!-- .container -->
        </div>

    </div>
    <script src="assets/js/bundle.js?v131"></script>
    <script src="assets/js/app.js?v131"></script>
</body>

</html>