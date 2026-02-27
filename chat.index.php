<?php
$settings = require( __DIR__ . "/settings.php" );
require( __DIR__ . "/database.php" );
require( __DIR__ . "/autoload.php" );

session_start();

$db = get_db();
$conversation_class = get_conversation_class( $db );

$chat_id = intval( $_GET['chat_id'] ?? 0 );
$user_id = $_SESSION['user_id']; // Retrieve the user_id from the session

$conversation = $conversation_class->find( $chat_id, $user_id, $db );

if( ! $conversation ) {
    $chat_id = 0;
}

$new_chat = ! $chat_id;

$base_uri = $settings['base_uri'] ?? "";

if( $base_uri != "" ) {
    $base_uri = rtrim( $base_uri, "/" ) . "/";
}

$speech_enabled = isset( $settings['speech_enabled'] ) && $settings['speech_enabled'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="home/images/favicon.ico">
    <link rel="stylesheet" href="<?php echo $base_uri; ?>assets/css/mystyle.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/stackoverflow-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/showdown@2.1.0/dist/showdown.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Bot Conversation | UPSA Health Chatbot</title>
    <script>
        let base_uri = '<?php echo $base_uri; ?>';
        let chat_id = <?php echo intval( $chat_id ); ?>;
        let new_chat = <?php echo $new_chat ? "true" : "false"; ?>;
        let speech_enabled = <?php echo $speech_enabled ? "true" : "false"; ?>;
    </script>

</head>
<body>
    <nav id="sidebar">
        <div class="float-top">
            <div class="sidebar-controls">
                <button class="new-chat"><i class="fa fa-plus"></i> New chat</button>
                <button class="hide-sidebar"><i class="fa fa-chevron-left"></i></button>
            </div>
            <ul class="conversations">
                <?php
                $user_id = $_SESSION['user_id'];
                $chats = $conversation_class->get_chats( $user_id );

                foreach( $chats as $chat ) {
                    $id = $chat->get_id();
                    ?>
                    <li class="">
                        <button class="conversation-button" data-id="<?php echo htmlspecialchars( $id ); ?>"><i class="fa fa-message fa-regular"></i> <span class="title-text"><?php echo htmlspecialchars( $chat->get_title() ); ?></span></button>
                        <div class="fade"></div>
                        <div class="edit-buttons">
                            <!-- <button><i class="fa fa-edit"></i></button> -->
                            <button class="delete" data-id="<?php echo htmlspecialchars( $id ); ?>"><i class="fa fa-trash"></i></button>
                        </div>
                    </li>
                    <?php
                }
                ?>
            </ul>
        </div>
        <div class="user-menu">
        <?php
            $userId = $_SESSION['user_id'];
            $db = get_db();
            $stmt = $db->prepare("SELECT firstname, lastname, avatar FROM users WHERE id = :id");
            $stmt->bindParam(':id', $userId);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $initials = substr($user['firstname'], 0, 1) . ' ' . substr($user['lastname'], 0, 1);
        ?>
        
        <button>
        <div class="user-info">
            <img class="user-icon" src="home/profile/images/<?php echo $user['avatar']; ?>" alt="image" >
            <?php echo $user['firstname'] ?> <?php echo $user['lastname'] ?>
        </div>
        </button>
            <ul>
                <li><a href="logout.php"><button><i class='fa fa-power-off'></i> Log out</button></a></li>
            </ul>

        </div>
    </nav>
    <main>
        <div class="view conversation-view <?php echo $chat_id ? "show" : ""; ?>" id="chat-messages">
            <div class="model-name">
                <i class="fa fa-bolt"></i> UPSA AI  POWERED HEALTH CHATBOT 🤖
            </div>
            <?php
            $chat_history = $chat_id ? $conversation->get_messages( $chat_id, $db ) : [];

            foreach( $chat_history as $chat_message ) {
                if( $chat_message["role"] === "system" ) {
                    continue;
                }
                $role = htmlspecialchars( $chat_message['role'] );

                if( $role === "assistant" ) {
                    $user_icon_class = "upsa_bot";
                    $user_icon_path = "assets/bot.png";
                } else {
                    $user_icon_class = "";
                    $user_icon_path = "home/profile/images/".$user['avatar'];
                }
                ?>
                <div class="<?php echo $role; ?> message">
                    <div class="identity">
                        <img class="<?php echo $user_icon_class; ?> user-icon" src="<?php echo $user_icon_path ?>">
                    </div>
                    <div class="content">
                        <?php echo htmlspecialchars( $chat_message['content'] ); ?>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
        <div class="view new-chat-view <?php echo $chat_id ? "" : "show"; ?>">
            <div class="model-selector" onclick="alert('Model selector not implemented yet :(');">
            
            </div>

            <div class="logo">
                <svg width="70px" height="70px" viewBox="-2.4 -2.4 28.80 28.80" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#e69119" stroke="#e69119" transform="rotate(0)matrix(1, 0, 0, 1, 0, 0)"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-2.4" y="-2.4" width="28.80" height="28.80" rx="14.4" fill="#2f436a" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.096"></g><g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <title>ic_fluent_bot_24_filled</title> <desc>Created with Sketch.</desc> <g id="🔍-Product-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="ic_fluent_bot_24_filled" fill="#e69119" fill-rule="nonzero"> <path d="M17.7530511,13.999921 C18.9956918,13.999921 20.0030511,15.0072804 20.0030511,16.249921 L20.0030511,17.1550008 C20.0030511,18.2486786 19.5255957,19.2878579 18.6957793,20.0002733 C17.1303315,21.344244 14.8899962,22.0010712 12,22.0010712 C9.11050247,22.0010712 6.87168436,21.3444691 5.30881727,20.0007885 C4.48019625,19.2883988 4.00354153,18.2500002 4.00354153,17.1572408 L4.00354153,16.249921 C4.00354153,15.0072804 5.01090084,13.999921 6.25354153,13.999921 L17.7530511,13.999921 Z M11.8985607,2.00734093 L12.0003312,2.00049432 C12.380027,2.00049432 12.6938222,2.2826482 12.7434846,2.64872376 L12.7503312,2.75049432 L12.7495415,3.49949432 L16.25,3.5 C17.4926407,3.5 18.5,4.50735931 18.5,5.75 L18.5,10.254591 C18.5,11.4972317 17.4926407,12.504591 16.25,12.504591 L7.75,12.504591 C6.50735931,12.504591 5.5,11.4972317 5.5,10.254591 L5.5,5.75 C5.5,4.50735931 6.50735931,3.5 7.75,3.5 L11.2495415,3.49949432 L11.2503312,2.75049432 C11.2503312,2.37079855 11.5324851,2.05700336 11.8985607,2.00734093 L12.0003312,2.00049432 L11.8985607,2.00734093 Z M9.74928905,6.5 C9.05932576,6.5 8.5,7.05932576 8.5,7.74928905 C8.5,8.43925235 9.05932576,8.99857811 9.74928905,8.99857811 C10.4392523,8.99857811 10.9985781,8.43925235 10.9985781,7.74928905 C10.9985781,7.05932576 10.4392523,6.5 9.74928905,6.5 Z M14.2420255,6.5 C13.5520622,6.5 12.9927364,7.05932576 12.9927364,7.74928905 C12.9927364,8.43925235 13.5520622,8.99857811 14.2420255,8.99857811 C14.9319888,8.99857811 15.4913145,8.43925235 15.4913145,7.74928905 C15.4913145,7.05932576 14.9319888,6.5 14.2420255,6.5 Z" id="🎨-Color"> </path> </g> </g> </g></svg>
            </div>
            <div class="logo">
                <span>UPSA Health Chatbot</span>
                <div class="logo-intro">
                <h6>How can I help you today?</h6>
                </div>
            </div>
        </div>
        <div id="message-form">
            <div class="message-wrapper">
                <textarea id="message" rows="1" placeholder="Send a message"></textarea>
                <button id="send-button"><i class="fa fa-paper-plane"></i></button>
            </div>
            <div class="disclaimer">&copy;2024. UPSA HEALTH CHATBOT</div>
        </div>
    </main>
    <script src="<?php echo $base_uri; ?>assets/js/script.js"></script>
    <script src="<?php echo $base_uri; ?>assets/js/ui-script.js"></script>
</body>
</html>
