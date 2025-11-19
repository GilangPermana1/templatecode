<?php
$message = "";
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $message = "Halo, $name! Pesanmu telah diterima.";

    // Simpan ke file
    $file = fopen("data/contact.txt", "a");
    fwrite($file, "Nama: $name\n");
    fclose($file);
}


echo "<h1>Contact Form</h1>";
echo '<form method="POST" action="">
        Nama: <input type="text" name="name" required>
        <button type="submit" name="submit">Kirim</button>
      </form>';

if($message != ""){
    echo "<p>$message</p>";
}

echo '<a href="?page=home">Home</a> | <a href="?page=about">Tentang</a>';
?>