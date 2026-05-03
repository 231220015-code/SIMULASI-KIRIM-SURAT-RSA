<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ==============================
// SETUP ALICE (TANPA CONFIG LARAGON)
// ==============================

$config = [
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
];

$res = openssl_pkey_new($config);

// CEK ERROR
if ($res === false) {
    echo "<h3>ERROR OPENSSL:</h3>";
    while ($err = openssl_error_string()) {
        echo $err . "<br>";
    }
    exit;
}

// Ambil private key
openssl_pkey_export($res, $privateKey);

// Ambil public key
$publicKeyDetails = openssl_pkey_get_details($res);
$publicKey = $publicKeyDetails["key"];


// ==============================
// INPUT PESAN
// ==============================

$pesan_asli = isset($_POST['pesan']) ? $_POST['pesan'] : "Halo Alice, ini pesan rahasia dari Bob!";


// ==============================
// ENKRIPSI (BOB)
// ==============================

openssl_public_encrypt($pesan_asli, $ciphertext, $publicKey);
$cipher_base64 = base64_encode($ciphertext);


// ==============================
// DEKRIPSI (ALICE)
// ==============================

openssl_private_decrypt(base64_decode($cipher_base64), $decrypted, $privateKey);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simulasi RSA</title>
</head>
<body style="font-family: Arial; text-align:center; background:#111; color:white; padding:20px;">

<h1>🔐 Simulasi Kirim Surat RSA</h1>

<form method="POST">
    <input type="text" name="pesan" value="<?= htmlspecialchars($pesan_asli) ?>" style="width:60%; padding:10px;">
    <button type="submit">Kirim</button>
</form>

<h2>🔑 Public Key Alice</h2>
<pre><?= htmlspecialchars($publicKey) ?></pre>

<h2>📦 Ciphertext (Base64)</h2>
<pre><?= htmlspecialchars($cipher_base64) ?></pre>

<h2>📨 Hasil Dekripsi (Alice)</h2>
<h3 style="color:lime;"><?= htmlspecialchars($decrypted) ?></h3>

</body>
</html>