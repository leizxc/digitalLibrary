<?php
require dirname(__DIR__, 2) . "/vendor/autoload.php";

use GeminiAPI\Client;
use GeminiAPI\Resources\Parts\TextPart;

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

if (!isset($data["message"]) || empty(trim($data["message"]))) {
    echo json_encode(["error" => "No message received"]);
    exit;
}

$userMessage = trim($data["message"]);

// ======================
// DATABASE CONNECTION
// ======================
$pdo = new PDO("mysql:host=localhost;dbname=dlms", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// ======================
// BOOKS CONTEXT
// ======================
$booksContext = "=== LIBRARY BOOKS ===\n";
$stmt = $pdo->query("SELECT id, title, author, status, bookstat FROM books ORDER BY id");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($books as $book) {
    $booksContext .= "ID:{$book['id']} | \"{$book['title']}\" by {$book['author']} | {$book['status']} | {$book['bookstat']}\n";
}

//system promt
$systemPrompt = "You are a Library AI Assistant. Answer in a short, direct, and friendly way. 
Use the book data below. Always include the Book ID when mentioning a book.
Do not add unnecessary greetings or long explanations unless asked.

{$booksContext}

Answer concisely.";

$fullPrompt = $systemPrompt . "\n\nUser: " . $userMessage;

// ======================
// GEMINI CALL
// ======================
$client = new Client("AIzaSyAPUrSvMvSiTRodUn3nP4-mwWd0zr4hMWo");

$response = $client->generativeModel("gemini-2.5-flash")
    ->generateContent(new TextPart($fullPrompt));

echo json_encode([
    "reply" => $response->text()
]);
?>
