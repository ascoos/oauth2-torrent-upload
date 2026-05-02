<?php
/*
dobu {
    file:id(`SEC000106`),name(`oauth2-torrent-upload`) {
        ascoos {
            logo {`
                  __ _  ___  ___ ___   ___   ___     ___   ___
                 / _` |/  / / __/ _ \ / _ \ /  /    / _ \ /  /
                | (_| |\  \| (_| (_) | (_) |\  \   | (_) |\  \
                 \__,_|/__/ \___\___/ \___/ /__/    \___/ /__/
            `},
            name {`ASCOOS OS`},
            version {`1.0.0`},
        },
        example {
            case-study {`oauth2-torrent-upload`},
            source {`oauth2_torrent_upload.php`},
            category:langs {
                en {`Authentication`},
                el {`Αυθεντικοποίηση`}
            },
            desc:langs {
                en {`Performs OAuth2 authentication with remote API validation, emits events on success/fail, and uploads a torrent file to a secure P2P network – integrating TOAuth2Handler, TEventHandler, TTorrentFileHandler, and TSocketHandler for Web5 decentralized sharing.`},
                el {`Εκτελεί πιστοποίηση OAuth2 με απομακρυσμένη επικύρωση API, εκπέμπει γεγονότα σε επιτυχία/αποτυχία, και ανεβάζει αρχείο torrent σε ασφαλές P2P δίκτυο – ενσωματώνοντας TOAuth2Handler, TEventHandler, TTorrentFileHandler και TSocketHandler για αποκεντρωμένη κοινή χρήση Web5.`}
            },
            author {`Drogidis Christos`},
            sincePHP {`8.4.0`}
        }
    }
}
*/
declare(strict_types=1);

use ASCOOS\OS\Kernel\Auth\OAuth2\TOAuth2Handler;
use ASCOOS\OS\Kernel\Curl\TCurlHandler;
use ASCOOS\OS\Kernel\Arrays\Events\TEventHandler;
use ASCOOS\OS\Kernel\Files\Torrents\TTorrentFileHandler;
use ASCOOS\OS\Kernel\Net\TSocketHandler;

global $AOS_TMP_DATA_PATH, $AOS_LOGS_PATH;

$properties = [
    'logs' => ['useLogger' => true, 'dir' => $AOS_LOGS_PATH],
    'curl' => ['url' => 'https://api.x.com/validate', 'method' => 'POST']
];

$eventHandler = new TEventHandler();
$eventHandler->register('module', 'auth.oauth.success', fn($creds) => error_log("OAuth success: " . json_encode($creds)));
$eventHandler->register('module', 'auth.oauth.failed', fn($creds, $errors) => error_log("OAuth failed: " . json_encode($errors)));

$oauth = new TOAuth2Handler($properties);
$oauth->setEventHandler($eventHandler);
$curl = new TCurlHandler($properties['curl']['url'], $properties, $properties['curl']['method']);
$oauth->properties['curl'] = $curl;

try {
    if ($oauth->authenticate(['access_token' => 'xyz123', 'provider' => 'x'])) {
        echo "OAuth authenticated!\n";
        $token = $oauth->generateToken();
        
        // Create and upload torrent file.
        $torrent = new TTorrentFileHandler();
        $torrentData = ['name' => 'secure_share.torrent', 'files' => ['data.txt' => 'OAuth protected content']];
        $torrent->createTorrentFile($AOS_TMP_DATA_PATH . '/secure_share.torrent', $torrentData);
        
        // Upload via socket (SFTP-like).
        $socket = new TSocketHandler();
        $socket->createSocket(AF_INET, SOCK_STREAM, SOL_TCP);
        $socket->connectSocket('p2p.example.com', 22);
        $socket->sendData("UPLOAD_TORRENT:" . $token . ":" . file_get_contents($AOS_TMP_DATA_PATH . '/secure_share.torrent'));
        $response = $socket->receiveData(1024);
        echo "Torrent upload response: $response\n";
        
        $socket->closeSocket();
        $socket->Free();
        $torrent->Free();
    } else {
        print_r($oauth->getErrors());
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

$oauth->logout();
$oauth->Free();
$eventHandler->Free();
$curl->Free();
?>