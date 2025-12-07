<?php
$key = "12345678901234567890123456789012";
$plainText = "";
$encryptedText = "";
$decryptedText = "";

if (isset($_POST['encrypt'])) {
    $plainText = $_POST['plain'];
    $iv = openssl_random_pseudo_bytes(12);
    $tag = '';
    $enc = openssl_encrypt($plainText, "aes-256-gcm", $key, OPENSSL_RAW_DATA, $iv, $tag);
    $encryptedText = base64_encode($iv . $tag . $enc);
}

if (isset($_POST['decrypt'])) {
    $encryptedText = $_POST['cipher'];
    $data = base64_decode($encryptedText, true);
    if ($data !== false && strlen($data) > 28) {
        $iv = substr($data, 0, 12);
        $tag = substr($data, 12, 16);
        $cipherRaw = substr($data, 28);
        $decryptedText = openssl_decrypt($cipherRaw, "aes-256-gcm", $key, OPENSSL_RAW_DATA, $iv, $tag);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AES-256-GCM Encryption</title>
<style>
    body { font-family: Arial, sans-serif; width: 700px; margin: 30px auto; }
    textarea { width: 100%; height: 120px; margin-top: 8px; }
    button { padding: 8px 16px; margin-top: 10px; margin-right: 10px; }
</style>
</head>
<body>

<h2>AES-256-GCM Encryption and Decryption Form</h2>

<form method="post">
    <label>Enter Text to Encrypt:</label>
    <textarea name="plain"><?php echo htmlspecialchars($plainText); ?></textarea><br>

    <button type="submit" name="encrypt">Encrypt</button>
    <button type="submit" name="decrypt">Decrypt</button><br><br>

    <label>Encrypted Text (Base64):</label>
    <textarea name="cipher"><?php echo htmlspecialchars($encryptedText); ?></textarea><br>

    <label>Decrypted Text:</label>
    <textarea><?php echo htmlspecialchars($decryptedText); ?></textarea>
</form>

</body>
</html>
