<?php
header('Content-Type: application/json');
// Darouri require bach ykon 3ndna l'accès l $redis
require 'redis.php'; 

try {
    // 1. Njibo ga3 les clés li kytbdaw b "likes:" mn Redis
    $keys = $redis->keys('likes:*');
    $all_likes = [];

    // 2. Ndouzo 3la kol club w njibo l'3adad dyal likes dyalo
    foreach ($keys as $key) {
        // likes:1 -> rj3oha ghir ID (1)
        $id = str_replace('likes:', '', $key);
        $all_likes[$id] = (int)$redis->get($key);
    }

    // 3. Nsifto l'natija l JavaScript (app.js)
    echo json_encode($all_likes);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>