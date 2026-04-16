<?php
header('Content-Type: application/json'); // Bach n-jawbo JS b JSON
require 'redis.php'; // Bach n-stkhdmo l'connexion li saybti

if (isset($_GET['club_id'])) {
    $clubId = $_GET['club_id'];
    
    // N-zido +1 l'likes dyal had l'club f Redis
    // 'likes:1' , 'likes:2' etc.
    $nouveauNombre = $redis->incr("likes:$clubId");
    
    // N-jawbo JavaScript b l'3adad l'jdid
    echo json_encode([
        'status' => 'success',
        'nouveau_nombre' => $nouveauNombre
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No ID provided']);
}