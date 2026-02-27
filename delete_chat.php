<?php
require( __DIR__ . "/database.php" );
require( __DIR__ . "/autoload.php" );

session_start();

$db = get_db();
$conversation_class = get_conversation_class( $db );

if( ! isset( $_POST['chat_id'] ) ) {
    die( "ERROR: No chat_id provided" );
}


$chat_id = intval( $_POST['chat_id'] );
$user_id = $_SESSION['user_id']; // Retrieve the user_id from the session

$conversation = $conversation_class->find( $chat_id, $user_id, $db );

if( $conversation ) {
    $conversation->delete();

    echo "DELETED";
} else {
    echo "ERROR";
}
