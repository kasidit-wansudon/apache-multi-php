<?php
/**
 * จำลอง Laravel app — แสดง PHP version + ทดสอบ MySQL connection
 * บน server จริง: ตรงนี้จะเป็น Laravel framework เต็ม
 */

echo "<h1>🚀 OWAY — Laravel (PHP " . PHP_VERSION . ")</h1>";
echo "<hr>";

// แสดง PHP info
echo "<h2>PHP Info</h2>";
echo "<table border='1' cellpadding='8' style='border-collapse:collapse'>";
echo "<tr><td><b>PHP Version</b></td><td>" . PHP_VERSION . "</td></tr>";
echo "<tr><td><b>Zend Engine</b></td><td>" . zend_version() . "</td></tr>";
echo "<tr><td><b>Server</b></td><td>" . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . "</td></tr>";
echo "<tr><td><b>Document Root</b></td><td>" . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "</td></tr>";

// PHP 8.4 features
echo "<tr><td><b>Fibers</b></td><td>" . (class_exists('Fiber') ? '✅ รองรับ' : '❌ ไม่รองรับ') . "</td></tr>";
echo "<tr><td><b>Enums</b></td><td>" . (function_exists('enum_exists') ? '✅ รองรับ' : '❌ ไม่รองรับ') . "</td></tr>";
echo "<tr><td><b>Readonly Properties</b></td><td>" . (PHP_VERSION_ID >= 80100 ? '✅ รองรับ' : '❌ ไม่รองรับ') . "</td></tr>";
echo "</table>";

// ทดสอบ MySQL connection — DB เดียวกับ Zend 2!
echo "<h2>MySQL Connection (DB เดียวกับ Zend 2!)</h2>";
try {
    $pdo = new PDO(
        'mysql:host=mysql;port=3306;dbname=mex_sellin;charset=utf8mb4',
        'oway',
        'oway_secret'
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT VERSION() as ver, NOW() as now_time");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<p style='color:green'>✅ เชื่อมต่อ MySQL สำเร็จ! (DB เดียวกับ Zend 2)</p>";
    echo "<table border='1' cellpadding='8' style='border-collapse:collapse'>";
    echo "<tr><td><b>MySQL Version</b></td><td>" . $row['ver'] . "</td></tr>";
    echo "<tr><td><b>Server Time</b></td><td>" . $row['now_time'] . "</td></tr>";
    echo "<tr><td><b>Database</b></td><td>mex_sellin</td></tr>";
    echo "</table>";

    // แสดงตารางทั้งหมด
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if ($tables) {
        echo "<h3>ตารางใน Database (เห็นเหมือนกับ Zend 2!)</h3><ul>";
        foreach ($tables as $t) {
            echo "<li>$t</li>";
        }
        echo "</ul>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ เชื่อมต่อ MySQL ไม่ได้: " . $e->getMessage() . "</p>";
}
