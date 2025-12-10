<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$botToken = "8271872807:AAFCjfJQq7U-j8CNlbRKK6Q9upJcc6F7kJI";

// ←←← اینجا آیدی عددی خودت رو حتماً بذار (به @userinfobot بفرست تا بده)
$adminId = 8592420156;   // ← عوض کن

$api = "https://api.telegram.org/bot".$botToken;
$update = json_decode(file_get_contents("php://input"), true) ?: [];

// اگر چیزی نیومد فقط ok برگردون
if (empty($update)) {
    die('ok');
}

$chat_id   = $update['message']['chat']['id'] ?? null;
$text      = trim($update['message']['text'] ?? "");
$first_name= $update['message']['from']['first_name'] ?? "کاربر";

if (!$chat_id) die('ok');

if ($text === "/start") {
    $msg = "سلام $first_name عزیز 🌹\n\nبرای دریافت فایل ویژه و دسترسی به کانال VIP، لطفاً نام کامل و شماره تلفن خودت رو در یک پیام بفرست.\n\nمثال:\nعلی رضایی\n09121234567";
    file_get_contents($api."/sendMessage?chat_id=$chat_id&text=".urlencode($msg));
    die('ok');
}

if ($text !== "" && $text !== "/start") {
    $thankMsg = "ممنون $first_name جان ✅\nلینک کانال VIP برات ارسال شد 👇\n\nhttps://t.me/+-F-xRlwVth03OTVk"; // ← لینک واقعی خودت رو بذار
    file_get_contents($api."/sendMessage?chat_id=$chat_id&text=".urlencode($thankMsg));

    // ارسال لید به تو (اگر آیدی اشتباه باشه دیگه اسکریپت نمی‌پره)
    if ($adminId && $adminId > 1000000) {
        $adminText = "لید جدید 🔥\n$text\nنام: $first_name\nآیدی: ".$update['message']['from']['id'];
        file_get_contents($api."/sendMessage?chat_id=$adminId&text=".urlencode($adminText));
    }
}

die('ok');
?>
