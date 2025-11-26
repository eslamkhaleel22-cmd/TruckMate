<?php
// تعديل بياناتك هنا
$TO_EMAIL = "example@gmail.com";  // البريد المراد إرسال التقرير له
$FROM_EMAIL = "no-reply@yourdomain.com"; 
$SUBJECT = "📊 تقرير المصروفات اليومي";

// ربط API الخاص بك
$apiUrl = "http://localhost/MyExpenses/api.php?action=list_all";

$data = json_decode(file_get_contents($apiUrl), true);

if (!$data['success']) {
    die("خطأ عند جلب البيانات");
}

$incomes = $data["incomes"];
$expenses = $data["expenses"];
$fixed = $data["fixed"];

$today = date("Y-m-d");

$todayIncome = array_filter($incomes, fn($i) => $i["date"] == $today);
$todayExpenses = array_filter($expenses, fn($e) => $e["date"] == $today);
$todayFixed = array_filter($fixed, fn($f) => $f["date"] == $today);

// حساب المبالغ
$totalIncome = array_sum(array_column($todayIncome, "amount"));
$totalExpenses = array_sum(array_column($todayExpenses, "amount"));

foreach ($todayFixed as $f) {
    if ($f["paid"]) $totalExpenses += $f["amount"];
}

// الباقي اليوم
$balance = $totalIncome - $totalExpenses;

// تجهيز نص التقرير
$body = "🔥 تقرير يوم " . $today . "\n\n";

$body .= "💰 الدخل اليوم: " . number_format($totalIncome, 2) . " $\n";
$body .= "💸 المصروفات اليوم: " . number_format($totalExpenses, 2) . " $\n";
$body .= "📌 الباقي: " . number_format($balance, 2) . " $\n\n";

$body .= "====================\n";
$body .= "تفاصيل المصاريف:\n";
$body .= "====================\n";

if (count($todayExpenses) == 0 && count($todayFixed) == 0) {
    $body .= "لا يوجد مصاريف اليوم.\n";
}

foreach ($todayExpenses as $e) {
    $body .= "- {$e['type']} : {$e['amount']} \$\n";
}

foreach ($todayFixed as $f) {
    $status = $f["paid"] ? "✔️ مدفوع" : "❌ غير مدفوع";
    $body .= "- {$f['type']} : {$f['amount']} \$ ($status)\n";
}

// تجهيز الهيدر الخاص بالإيميل
$headers = "From: $FROM_EMAIL\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// إرسال البريد
if (mail($TO_EMAIL, $SUBJECT, $body, $headers)) {
    echo "تم إرسال التقرير اليومي بنجاح إلى $TO_EMAIL";
} else {
    echo "فشل في إرسال البريد";
}
?>
