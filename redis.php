<?php
require 'vendor/autoload.php';

// Hna ghadi n7etto les infos dyal Upstash mn be3d
$redis = new Predis\Client([
    'scheme' => 'tls',
    'host'   => 'noted-tarpon-84372.upstash.io',
    'port'   => 6379,
    'password' => 'gQAAAAAAAUmUAAIncDFkNTVkNzY0NTJmOTg0ODMzODY5MzQ4YWI1Mzg0OTQ5MHAxODQzNzI',
]);
// Code sghir bach n-testiw wach l'connexion khdama
try {
    $redis->set('test_leila', 'Connexion mzyana!');
    //echo "Mabrouk! " . $redis->get('test_leila');
} catch (Exception $e) {
    //echo "Kayn mochkil: " . $e->getMessage();
}
?>