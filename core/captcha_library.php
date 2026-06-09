<?php session_start(); ob_start(); 

header('Content-Type: image/svg+xml');

$_SESSION['_libraria_'] = sha1(md5(date("Y-m-d H:i:s.u").'captcha'));
$caracteres = substr(md5(sha1(date("Y-m-d H:i:s.u"))),0,6); 
$code1 = strtoupper(substr(str_shuffle($caracteres),0,6));
$_SESSION[$_SESSION['_libraria_']]=$code1; 

$largeur = 120;
$hauteur = 40;

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<svg xmlns="http://www.w3.org/2000/svg" width="<?php echo $largeur; ?>" height="<?php echo $hauteur; ?>" viewBox="0 0 <?php echo $largeur; ?> <?php echo $hauteur; ?>">
    <rect width="100%" height="100%" fill="#ffffff" />
    <?php
    // Add some random lines to obfuscate
    for($i=0; $i<10; $i++) {
        $rgb = substr(md5(rand()), 0, 6);
        $x1 = rand(0, $largeur);
        $y1 = rand(0, $hauteur);
        $x2 = rand(0, $largeur);
        $y2 = rand(0, $hauteur);
        echo '<line x1="'.$x1.'" y1="'.$y1.'" x2="'.$x2.'" y2="'.$y2.'" stroke="#'.$rgb.'" stroke-width="2" opacity="0.5"/>';
    }

    // Add the text characters
    $x = 15;
    for($i=0; $i<strlen($code1); $i++) {
        $char = $code1[$i];
        $y = rand(25, 30);
        $rot = rand(-30, 30);
        $rgb = substr(md5(rand()), 0, 6);
        echo '<text x="'.$x.'" y="'.$y.'" font-family="sans-serif" font-size="22" font-weight="bold" fill="#'.$rgb.'" transform="rotate('.$rot.' '.$x.' '.$y.')">'.$char.'</text>';
        $x += 16;
    }
    ?>
</svg>
