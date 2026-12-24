<?php
require_once __DIR__ . "/includes/auth.php";
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validCsrfToken()) {
        http_response_code(400);
        exit("Invalid request");
    }
    if (isset($_POST["reset"]) && $_POST["reset"] === "yes") {
        setcookie("table_view", "", array(
            "expires" => time() - 3600,
            "path" => "/week07/",
            "secure" => false,
            "httponly" => true,
            "samesite" => "Lax"
        ));
        header("Location: products.php", true, 303);
        exit;
    }
    if (
        isset($_POST["table_view"]) &&
        is_string($_POST["table_view"]) &&
        in_array($_POST["table_view"], array("normal", "compact"), true)
    ) {
        setcookie("table_view", $_POST["table_view"], array(
            "expires" => time() + (7 * 24 * 60 * 60),
            "path" => "/week07/",
            "secure" => false,
            "httponly" => true,
            "samesite" => "Lax"
        ));
        header("Location: products.php", true, 303);
        exit;
    } else {
        $message = "รูปแบบไม่ถูกต้อง";
    }
}
$pageTitle = "ตั้งค่า";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";
?>
<main>
    <h1>ตั้งค่าการแสดงผล</h1>
    <?php if ($message !== "") { ?>
        <p class="error"><?php echo escapeHtml($message); ?></p>
    <?php } ?>
    <form method="post" action="preferences.php">
        <input type="hidden" name="csrf_token" value="<?php echo escapeHtml($_SESSION["csrf_token"]); ?>">
        <label>รูปแบบตาราง
            <select name="table_view">
                <option value="normal">Normal</option>
                <option value="compact">Compact</option>
            </select>
        </label>
        <button type="submit">บันทึก</button>
    </form>
    <form method="post" action="preferences.php">
        <input type="hidden" name="csrf_token" value="<?php echo escapeHtml($_SESSION["csrf_token"]); ?>">
        <button type="submit" name="reset" value="yes">คืนค่าเริ่มต้น</button>
    </form>
</main>
<?php
require __DIR__ . "/includes/footer.php";