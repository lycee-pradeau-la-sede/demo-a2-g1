<?php
// Serveur PHP (port 8000) - API REST
// Lancement : php -S localhost:8000 server.php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $path === '/api/hello') {
    echo json_encode(['from' => 'php', 'message' => 'Bonjour depuis PHP']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $path === '/api/node') {
    // PHP interroge Node
    $reponse = file_get_contents('http://localhost:3000/api/hello');
    echo json_encode(['from' => 'php', 'node_a_repondu' => json_decode($reponse)]);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}
