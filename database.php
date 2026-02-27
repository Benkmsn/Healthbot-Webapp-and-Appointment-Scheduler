<?php
/**
 * Database Connection and Conversation Factory
 * 
 * This file provides utility functions for database connectivity
 * and conversation handler instantiation based on storage type.
 * 
 *
 */

/**
 * Establishes and returns a PDO database connection
 * 
 * Creates a MySQL database connection using settings from settings.php.
 * Returns null if session-based storage is configured instead of SQL.
 * 
 * @return PDO|null Database connection or null for session storage
 * @throws PDOException If database connection fails
 */
function get_db(): PDO|null {
    $settings = require( __DIR__ . "/settings.php" );

    // Return null if using session-based storage (no DB needed)
    if( $settings['storage_type'] === "session" ) {
        return null;
    }

    // Create PDO connection with DSN from settings
    $db = new PDO(
        $settings["db"]["dsn"],
        $settings["db"]["username"] ?? null,
        $settings["db"]["password"] ?? null
    );

    // Enable exception mode for better error handling
    $db->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

    return $db;
}

/**
 * Factory function to instantiate the appropriate conversation handler
 * 
 * Returns either SessionConversation or SQLConversation based on 
 * the storage_type setting. This implements the Strategy pattern
 * for flexible conversation storage.
 * 
 * @param PDO|null $db Database connection (can be null for session storage)
 * @return ConversationInterface Instance of conversation handler
 */
function get_conversation_class( $db ): ConversationInterface {
    $settings = require( __DIR__ . "/settings.php" );

    // Map storage types to their respective classes
    $conversation_class = [
        "session" => SessionConversation::class,
        "sql" => SQLConversation::class,
    ];

    // Instantiate and return the appropriate conversation handler
    return new $conversation_class[$settings['storage_type']]( $db );
}
