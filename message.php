<?php
/**
 * Message Handler - OpenAI API Communication
 * 
 * This script handles user messages and communicates with OpenAI's API
 * to generate AI responses. Uses Server-Sent Events (SSE) for real-time
 * streaming of the chatbot's response.
 * 
 * @package UPSAHealthBot
 * @author Benjamin Kusiemsem
 */

// Disable caching for real-time event streaming
header( "Cache-Control: no-cache" );
if( ob_get_level() ) ob_end_clean();

$settings = require( __DIR__ . "/settings.php" );

require( __DIR__ . "/database.php" );
require( __DIR__ . "/autoload.php" );

session_start();

$db = get_db();
$conversation_class = get_conversation_class( $db );

// Retrieve chat ID and user ID
$chat_id = intval( $_REQUEST['chat_id'] );
$user_id = $_SESSION['user_id']; // Get authenticated user ID from session

// Try to find existing conversation
$conversation = $conversation_class->find( $chat_id, $user_id, $db );

// Create new conversation if it doesn't exist
if( ! $conversation ) {
    $conversation = new $conversation_class( $db );
    $conversation->set_title( "Untitled chat" );
    $conversation->set_user_id($user_id);
    $conversation->save();
}

// Load conversation history for context
$context = $conversation->get_messages();

// Initialize conversation with system message if it's a new chat
if( empty( $context ) && ! empty( $settings['system_message'] ) ) {
    $system_message = [
        "role" => "system",
        "content" => $settings['system_message'],
    ];

    $context[] = $system_message;
    $conversation->add_message( $system_message );
}

// Handle user message submission (via AJAX POST)
if( isset( $_POST['message'] ) ) {
    $message = [
        "role" => "user",
        "content" => $_POST['message'],
    ];

    // Save user message to conversation
    $conversation->add_message( $message );

    // Return conversation ID and exit (AJAX will call again for AI response)
    echo $conversation->get_id();
    exit;
}

// Set content type for Server-Sent Events streaming
header( "Content-type: text/event-stream" );

$error = null;

// Create AI completion request and stream response
try {
    // Initialize ChatGPT wrapper with API key
    $chatgpt = new ChatGPT( $settings['api_key'] );

    // Configure AI model (default: gpt-3.5-turbo)
    if( isset( $settings['model'] ) ) {
        $chatgpt->set_model( $settings['model'] );
    }

    // Set additional parameters (temperature, max_tokens, etc.)
    if( isset( $settings['params'] ) ) {
        $chatgpt->set_params( $settings['params'] );
    }

    // Build conversation context from message history
    foreach( $context as $message ) {
        switch( $message['role'] ) {
            case "user":
                $chatgpt->umessage( $message['content'] );
                break;
            case "assistant":
                $chatgpt->amessage( $message['content'] );
                break;
            case "system":
                $chatgpt->smessage( $message['content'] );
                break;
        }
    }
    
    // Stream AI response in real-time using SSE
    $response_text = $chatgpt->stream( StreamType::Event )->content;
} catch ( Exception $e ) {
    $error = "Sorry, there was an unknown error in the OpenAI request";
}

if( $error !== null ) {
    $response_text = $error;
    echo "data: " . json_encode( ["content" => $error] ) . "\n\n";
    flush();
}

$assistant_message = [
    "role" => "assistant",
    "content" => $response_text,
];

$conversation->add_message( $assistant_message );

echo "event: stop\n";
echo "data: stopped\n\n";
