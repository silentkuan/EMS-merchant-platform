<?php
// Every admin page except the sign-in needs an employee of this shop.
if (basename($_SERVER['SCRIPT_NAME']) !== 'login.php'
    && (($_SESSION['ADMIN_LOGIN'] ?? '') !== 'yes' || (string) ($_SESSION['ADMIN_MERCHANT'] ?? '') !== (string) ($merchant_id ?? ''))) {
    header('Location: login.php?merchant_name=' . urlencode($_GET['merchant_name'] ?? ''));
    exit;
}
