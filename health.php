<?php require 'config/database.php';
header('Content-Type: application/json');
try{ db()->query('SELECT 1 FROM users LIMIT 1'); echo json_encode(['status'=>'ok','php'=>PHP_VERSION]); }
catch(Throwable $x){ http_response_code(503); echo json_encode(['status'=>'database unavailable']); }
