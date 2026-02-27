<?php 
/**
 * User Login Authentication
 * 
 * Handles user login by verifying credentials against the database.
 * Uses password_verify() for secure password checking with bcrypt.
 * Establishes session upon successful authentication.
 * 
 * @package UPSAHealthBot
 * @author Benjamin Kusiemsem
 */

require '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user input
    $email = filter_var($_POST['email']);
    $password = $_POST['password'];

    $message = array(); // Array to store error messages

    // Query database for user with provided email
    $db = get_db();
    $stmt = $db->prepare("SELECT id, email, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Verify password using bcrypt hash comparison
        if (password_verify($password, $user['password'])) {
            // Authentication successful - create session
            session_start();
            $_SESSION['user_id'] = $user['id'];
            
            // Redirect to main chatbot interface
            header("Location: ../chat.index.php");
            exit;
        } else {
            // Password incorrect
            $message[] = 'Invalid email or password';
        }
    } else {
        // User not found (same error message for security)
        $message[] = 'Invalid email or password';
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
    <title>Login | UPSA HEALTH CHATBOT</title>
    <link rel="stylesheet" href="assets/css/bundle.css?v131">
    <link rel="stylesheet" href="assets/css/app.css?v131">
</head>

<body class="tyn-body">
    <div class="tyn-root">
        <div class="tyn-content tyn-auth tyn-auth-centered">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-lg-5 col-md-7 col-sm-9">
                        <div class="my-3 text-center">
                            <a class="tyn-logo tyn-logo-sm" href="../index.php">
                                <svg width="70px" height="70px" viewBox="-2.4 -2.4 28.80 28.80" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#e69119" stroke="#e69119" transform="rotate(0)matrix(1, 0, 0, 1, 0, 0)"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-2.4" y="-2.4" width="28.80" height="28.80" rx="14.4" fill="#2f436a" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.096"></g><g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <title>ic_fluent_bot_24_filled</title> <desc>Created with Sketch.</desc> <g id="🔍-Product-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="ic_fluent_bot_24_filled" fill="#e69119" fill-rule="nonzero"> <path d="M17.7530511,13.999921 C18.9956918,13.999921 20.0030511,15.0072804 20.0030511,16.249921 L20.0030511,17.1550008 C20.0030511,18.2486786 19.5255957,19.2878579 18.6957793,20.0002733 C17.1303315,21.344244 14.8899962,22.0010712 12,22.0010712 C9.11050247,22.0010712 6.87168436,21.3444691 5.30881727,20.0007885 C4.48019625,19.2883988 4.00354153,18.2500002 4.00354153,17.1572408 L4.00354153,16.249921 C4.00354153,15.0072804 5.01090084,13.999921 6.25354153,13.999921 L17.7530511,13.999921 Z M11.8985607,2.00734093 L12.0003312,2.00049432 C12.380027,2.00049432 12.6938222,2.2826482 12.7434846,2.64872376 L12.7503312,2.75049432 L12.7495415,3.49949432 L16.25,3.5 C17.4926407,3.5 18.5,4.50735931 18.5,5.75 L18.5,10.254591 C18.5,11.4972317 17.4926407,12.504591 16.25,12.504591 L7.75,12.504591 C6.50735931,12.504591 5.5,11.4972317 5.5,10.254591 L5.5,5.75 C5.5,4.50735931 6.50735931,3.5 7.75,3.5 L11.2495415,3.49949432 L11.2503312,2.75049432 C11.2503312,2.37079855 11.5324851,2.05700336 11.8985607,2.00734093 L12.0003312,2.00049432 L11.8985607,2.00734093 Z M9.74928905,6.5 C9.05932576,6.5 8.5,7.05932576 8.5,7.74928905 C8.5,8.43925235 9.05932576,8.99857811 9.74928905,8.99857811 C10.4392523,8.99857811 10.9985781,8.43925235 10.9985781,7.74928905 C10.9985781,7.05932576 10.4392523,6.5 9.74928905,6.5 Z M14.2420255,6.5 C13.5520622,6.5 12.9927364,7.05932576 12.9927364,7.74928905 C12.9927364,8.43925235 13.5520622,8.99857811 14.2420255,8.99857811 C14.9319888,8.99857811 15.4913145,8.43925235 15.4913145,7.74928905 C15.4913145,7.05932576 14.9319888,6.5 14.2420255,6.5 Z" id="🎨-Color"> </path> </g> </g> </g></svg>
                                <h2>UPSA Health Chatbot</h2>
                            </a>
                        </div>
                        <div class="card border-0">
                            <div class="p-4">
                                <h3>Login</h3>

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
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">Email Address</label>
                                            <div class="form-control-wrap">
                                                <input type="text" name="email" class="form-control" id="email-address" placeholder="youremail@example.com" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label d-flex" for="password">Password</label>
                                            <div class="form-control-wrap">
                                                <input type="password" name="password" class="form-control" id="password" placeholder="password" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100">Login</button>
                                    </div>
                                </div><!-- .row -->
                                </form>
                            </div>

                        </div><!-- .card -->
                        <div class="text-center mt-4">
                            <p class="small">Don't have an account? <a href="register.php">Register</a></p>
                        </div>
                    </div><!-- .col -->
                </div><!-- .row -->
            </div><!-- .container -->
        </div>
        
    <script src="assets/js/bundle.js?v131"></script>
    <script src="assets/js/app.js?v131"></script>
</body>

</html>