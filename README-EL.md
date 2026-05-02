# OAuth2 Torrent Upload  
### OAuth2 Πιστοποίηση + Εκπομπή Γεγονότων + Ασφαλές Torrent Upload μέσω Ascoos OS Kernel 1.0.0

![License](https://img.shields.io/badge/license-AGL--F-blue.svg?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge)
![Ascoos OS](https://img.shields.io/badge/Ascoos%20OS-Kernel%201.0.0-darkred?style=for-the-badge)
![Category](https://img.shields.io/badge/Κατηγορία-Αυθεντικοποίηση-darkgreen?style=for-the-badge)

---

## Επισκόπηση

Το repository περιέχει το case study **oauth2-torrent-upload** για το **Ascoos OS Kernel 1.0.0**.

Το παράδειγμα υλοποιεί ένα πλήρες workflow αυθεντικοποίησης και αποκεντρωμένης κοινής χρήσης:

- OAuth2 πιστοποίηση με απομακρυσμένη API επικύρωση  
- Εκπομπή γεγονότων (success/fail)  
- Δημιουργία torrent αρχείου  
- Ασφαλές ανέβασμα σε P2P κόμβο μέσω socket  
- Πλήρης ενσωμάτωση με:
  - `TOAuth2Handler`
  - `TEventHandler`
  - `TTorrentFileHandler`
  - `TSocketHandler`
  - `TCurlHandler`

Όλα εκτελούνται **native**, χωρίς frameworks και χωρίς εξωτερικές βιβλιοθήκες.

---

## Χαρακτηριστικά

- OAuth2 αυθεντικοποίηση με remote validation  
- Event-driven αρχιτεκτονική  
- Αυτόματη δημιουργία token  
- Δημιουργία torrent αρχείου με ενσωματωμένα δεδομένα  
- Ασφαλές P2P upload μέσω raw socket  
- Logging μέσω Ascoos OS  
- Zero dependencies

---

## Δομή Αρχείων

```
/oauth2-torrent-upload
│
├── oauth2_torrent_upload.php   # Κύριο αρχείο case study
├── LICENSE.md                  # AGL-F License
├── README.md                   # Αγγλική τεκμηρίωση
└── README-EL.md                # Ελληνική τεκμηρίωση
```

---

## Απαιτήσεις

- **PHP 8.4+**
- **Ascoos OS Kernel 1.0.0**
- Πρόσβαση εγγραφής στα:
  - `$AOS_TMP_DATA_PATH`
  - `$AOS_LOGS_PATH`

---

## Εκτέλεση

```bash
php oauth2_torrent_upload.php
```

Αν η αυθεντικοποίηση πετύχει:

1. Εκπέμπεται `auth.oauth.success`  
2. Δημιουργείται token  
3. Δημιουργείται torrent αρχείο  
4. Γίνεται upload σε P2P κόμβο  
5. Εμφανίζεται η απάντηση του server  

---

## OAuth2 Πιστοποίηση (Snippet)

```php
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
```

---

## Δημιουργία Torrent (Snippet)

```php
$torrentData = [
    'name' => 'secure_share.torrent',
    'files' => ['data.txt' => 'OAuth protected content']
];
```

---

## Ασφαλές P2P Upload (Snippet)

```php
$socket->sendData(
    "UPLOAD_TORRENT:" . $token . ":" .
    file_get_contents($AOS_TMP_DATA_PATH . '/secure_share.torrent')
);
```

---

## Αρχιτεκτονική (Conceptual)

```
[ OAuth2 Client ]
       |
       v
[ TOAuth2Handler ] ---> events ---> [ TEventHandler ]
       |
       v
[ Token ]
       |
       v
[ TTorrentFileHandler ]
       |
       v
[ TSocketHandler ] ---> P2P Upload
```

---

## Άδεια

Το project διανέμεται υπό την **AGL-F License**.

---

## Συγγραφέας

**Δρογκίδης Χρήστος**  
Δημιουργός του Ascoos OS  
[https://www.ascoos.com](https://www.ascoos.com)