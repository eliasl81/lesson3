
1️⃣ دوال الوقت والتاريخ (Date and Time)
تُستخدم هذه الدوال لجلب الوقت الحالي أو تنسيقه حسب الحاجة.
 * دالة date(): لتنسيق التاريخ والوقت.
 * دالة time(): تجلب الوقت الحالي كطابع زمني (Timestamp).
 * دالة strtotime(): تحول النص إلى تاريخ.
<!-- end list -->
<?php
// تحديد المنطقة الزمنية (مثلاً القاهرة)
date_default_timezone_set('Africa/Cairo');

echo "تاريخ اليوم: " . date("Y/m/d") . "<br>"; // مخرجات مثل: 2025/12/25
echo "الوقت الحالي: " . date("h:i:s a") . "<br>"; // مخرجات مثل: 05:30:15 pm

// تحويل نص إلى تاريخ
$nextWeek = strtotime("+1 week");
echo "تاريخ الأسبوع القادم: " . date("Y-m-d", $nextWeek);
?>

2️⃣ دوال التعامل مع الملفات (File Handling)
تمكنك PHP من إنشاء، قراءة، والكتابة داخل الملفات على السيرفر.
 * دالة fopen(): لفتح ملف.
 * دالة fwrite(): للكتابة داخل الملف.
 * دالة fread(): للقراءة من الملف.
 * دالة fclose(): لإغلاق الملف (مهم جداً لتوفير موارد النظام).
<!-- end list -->
<?php
$file_name = "example.txt";

// 1. فتح الملف للكتابة (w تعني write)
$file = fopen($file_name, "w") or die("غير قادر على فتح الملف!");
$txt = "أهلاً بك في دورة PHP\n";
fwrite($file, $txt);
fclose($file);

// 2. قراءة الملف (r تعني read)
$file = fopen($file_name, "r");
echo fread($file, filesize($file_name));
fclose($file);
?>

3️⃣ طرق الاتصال بقاعدة البيانات (MySQL Connection)
هناك طريقتان رئيسيتان للاتصال، والأفضل هي PDO لأنها تدعم أنواعاً مختلفة من قواعد البيانات وأكثر أماناً.
أ- الطريقة الحديثة (PDO - PHP Data Objects)
<?php
$host = "localhost";
$db   = "my_database";
$user = "root";
$pass = "";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    
    // ضبط وضع الأخطاء لإظهار الاستثناءات
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "تم الاتصال بنجاح باستخدام PDO";
} catch (PDOException $e) {
    echo "فشل الاتصال: " . $e->getMessage();
}
?>

ب- الطريقة التقليدية (MySQLi)
<?php
$conn = mysqli_connect("localhost", "root", "", "my_database");

if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}
echo "تم الاتصال بنجاح باستخدام MySQLi";
?>