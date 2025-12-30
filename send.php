<?php
// بيانات المرسل من form (POST)
$data = [
    "id"     => $_POST['id'] ?? '',
    "nom"    => $_POST['nom'] ?? '',
    "prenom" => $_POST['prenom'] ?? '',
    "email"  => $_POST['email'] ?? '',
    "phone"  => $_POST['phone'] ?? ''
];

$webhook_url = "https://affillink12.app.n8n.cloud/webhook-test/form-submit";

// إرسال البيانات باستخدام cURL
$ch = curl_init($webhook_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    echo "تم الإرسال بنجاح!<br>الرد من n8n:<br><pre>" . htmlspecialchars($response) . "</pre>";
}

curl_close($ch);
?>
