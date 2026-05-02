# OAuth2 Torrent Upload  
### OAuth2 Authentication + Event Emission + Secure Torrent Upload via Ascoos OS Kernel 1.0.0

![License](https://img.shields.io/badge/license-AGL--F-blue.svg?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge)
![Ascoos OS](https://img.shields.io/badge/Ascoos%20OS-Kernel%201.0.0-darkred?style=for-the-badge)
![Category](https://img.shields.io/badge/Category-Authentication-darkgreen?style=for-the-badge)

---

## Overview

This repository contains the **oauth2-torrent-upload** case study for **Ascoos OS Kernel 1.0.0**.

It demonstrates a complete authentication + decentralized file‑sharing workflow:

- OAuth2 authentication with remote API validation  
- Event emission on success/failure  
- Secure torrent file creation  
- Upload to a P2P node via socket (SFTP‑like)  
- Full integration with Ascoos OS Kernel handlers:
  - `TOAuth2Handler`
  - `TEventHandler`
  - `TTorrentFileHandler`
  - `TSocketHandler`
  - `TCurlHandler`

Everything runs **natively**, without frameworks, without external libraries, and without dependencies.

---

## Features

- OAuth2 authentication with remote API validation  
- Event-driven architecture (success/failure hooks)  
- Automatic token generation  
- Torrent file creation (metadata + embedded content)  
- Secure P2P upload using raw socket communication  
- Logging support via Ascoos OS logger  
- Zero dependencies — powered entirely by Ascoos OS Kernel

---

## File Structure

```
/oauth2-torrent-upload
│
├── oauth2_torrent_upload.php   # Main case study file
├── LICENSE.md                  # AGL-F License
├── README.md                   # English documentation
└── README-GR.md                # Greek documentation
```

---

## Requirements

- **PHP 8.4+**
- **Ascoos OS Kernel 1.0.0**
- Write access to:
  - `$AOS_TMP_DATA_PATH`
  - `$AOS_LOGS_PATH`

---

## Running the Case Study

```bash
php oauth2_torrent_upload.php
```

If authentication succeeds, the script will:

1. Emit an `auth.oauth.success` event  
2. Generate an OAuth2 token  
3. Create a torrent file  
4. Upload it to a P2P node via socket  
5. Print the server response  

---

## OAuth2 Authentication (Snippet)

```php
$oauth = new TOAuth2Handler($properties);
$oauth->setEventHandler($eventHandler);

if ($oauth->authenticate(['access_token' => 'xyz123', 'provider' => 'x'])) {
    echo "OAuth authenticated!\n";
    $token = $oauth->generateToken();
}
```

---

## Event Handling (Snippet)

```php
$eventHandler->register('module', 'auth.oauth.success',
    fn($creds) => error_log("OAuth success: " . json_encode($creds))
);

$eventHandler->register('module', 'auth.oauth.failed',
    fn($creds, $errors) => error_log("OAuth failed: " . json_encode($errors))
);
```

---

## Torrent File Creation (Snippet)

```php
$torrent = new TTorrentFileHandler();
$torrentData = [
    'name' => 'secure_share.torrent',
    'files' => ['data.txt' => 'OAuth protected content']
];

$torrent->createTorrentFile(
    $AOS_TMP_DATA_PATH . '/secure_share.torrent',
    $torrentData
);
```

---

## Secure P2P Upload (Snippet)

```php
$socket = new TSocketHandler();
$socket->createSocket(AF_INET, SOCK_STREAM, SOL_TCP);
$socket->connectSocket('p2p.example.com', 22);

$socket->sendData(
    "UPLOAD_TORRENT:" . $token . ":" .
    file_get_contents($AOS_TMP_DATA_PATH . '/secure_share.torrent')
);

$response = $socket->receiveData(1024);
echo "Torrent upload response: $response\n";
```

---

## Architecture Diagram (Conceptual)

```
[ OAuth2 Client ]
       |
       v
[ TOAuth2Handler ] ---> emits events ---> [ TEventHandler ]
       |
       v
[ Token Generation ]
       |
       v
[ TTorrentFileHandler ] ---> creates torrent
       |
       v
[ TSocketHandler ] ---> uploads to P2P node
```

---

## License

This project is licensed under the **AGL-F License**.

---

## Author

**Drogidis Christos**  
Creator of Ascoos OS  
[https://github.com/ascoos](https://github.com/ascoos)