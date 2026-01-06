<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (strlen($name) < 3) {
        echo "<p style='color:red;'>Error: Nama minimal 3 karakter.</p>";
        echo "<a href='index.php'>Kembali ke Form</a>";
        exit;
    }

    if (strlen($message) < 10) {
        echo "<p style='color:red;'>Error: Pesan minimal 10 karakter.</p>";
        echo "<a href='index.php'>Kembali ke Form</a>";
        exit;
    }

    echo "<p style='color:green;'>Terima kasih <strong>$name</strong>, pesan Anda: <em>$message</em> telah diterima.</p>";
    echo "<a href='index.php'>Kembali ke Form</a>";
} else {
    echo "<p style='color:red;'>Invalid request method.</p>";
    echo "<a href='index.php'>Kembali ke Form</a>";
}
?>