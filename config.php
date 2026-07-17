<?php
/**
 * config.php
 * -----------
 * Central database connection file using PDO.
 *
 * Why PDO?
 * - Supports prepared statements out of the box, which protects every
 *   query in this app from SQL injection.
 * - Lets us catch connection/query errors cleanly with try/catch instead
 *   of letting raw MySQL errors leak to the user.
 */

$DB_HOST = 'localhost';
$DB_NAME = 'vehicle_service_db';
$DB_USER = 'root';     // change to your MySQL username
$DB_PASS = '';         // change to your MySQL password

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions instead of silent failures
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Friendly error page instead of exposing raw DB credentials/errors
    http_response_code(500);
    die("
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 80px auto;
                    padding: 20px; border: 1px solid #f5c2c7; background: #f8d7da;
                    color: #842029; border-radius: 8px;'>
            <h3>Database Connection Failed</h3>
            <p>The application could not connect to the database. Please check:</p>
            <ul>
                <li>Is MySQL running?</li>
                <li>Are the credentials in <code>config.php</code> correct?</li>
                <li>Does the database <code>vehicle_service_db</code> exist? (Run <code>database/schema.sql</code>.)</li>
            </ul>
        </div>
    ");
}
