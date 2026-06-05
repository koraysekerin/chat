<?php
// Sayfanın kendi adını dinamik alalım (action için)
$self = htmlspecialchars($_SERVER['PHP_SELF']);
$file = "m.txt";

if (isset($_POST['n']) && isset($_POST['m'])) {
    $n = htmlspecialchars($_POST['n']);
    $m = htmlspecialchars($_POST['m']);
    // Eski telefonlarda boş veri gitmesin diye kontrol
    if(!empty($n) && !empty($m)) {
        file_put_contents($file, "$n: $m\n", FILE_APPEND);
    }
    
    // Post-Redirect-Get kalıbı: Sayfa yenilendiğinde mesaj tekrar gitmesin diye
    header("Location: $self");
    exit();
}
?>
<!DOCTYPE html PUBLIC "-//WAPFORUM//DTD XHTML Mobile 1.0//EN" "http://www.wapforum.org/DTD/xhtml-mobile10.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Chat</title>
</head>
<body>

<b>CHAT</b><br /><br />

<form action="<?php echo $self; ?>" method="post">
    Name:<br />
    <input type="text" name="n" /><br />
    Msg:<br />
    <input type="text" name="m" /><br />
    <input type="submit" value="Send" />
</form>

<br />-----<br />

<div>
<?php
if (file_exists($file)) {
    // pre yerine nl2br kullanarak eski ekranlarda satır taşmasını engelledik
    $content = file_get_contents($file);
    echo nl2br(htmlspecialchars($content));
}
?>
</div>

</body>
</html>