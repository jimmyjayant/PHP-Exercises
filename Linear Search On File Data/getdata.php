<?php
$str = $_GET['str'];

$str = strtolower($str);
$fc = substr($str, 0, 1);
$fc = strtolower($fc);

switch($fc)
{
    case 'a':
        $file = 'names/a.txt';
        break;

    case 'b':
        $file = 'names/b.txt';
        break;

    case 'c':
        $file = 'names/c.txt';
        break;

    case 'd':
        $file = 'names/d.txt';
        break;

    case 'e':
        $file = 'names/e.txt';
        break;

    case 'f':
        $file = 'names/f.txt';
        break;

    case 'g':
        $file = 'names/g.txt';
        break;

    case 'h':
        $file = 'names/h.txt';
        break;

    case 'i':
        $file = 'names/i.txt';
        break;

    case 'j':
        $file = 'names/j.txt';
        break;

    case 'k':
        $file = 'names/k.txt';
        break;

    case 'l':
        $file = 'names/l.txt';
        break;

    case 'm':
        $file = 'names/m.txt';
        break;

    case 'n':
        $file = 'names/n.txt';
        break;

    case 'o':
        $file = 'names/o.txt';
        break;

    case 'p':
        $file = 'names/p.txt';
        break;

    case 'q':
        $file = 'names/q.txt';
        break;

    case 'r':
        $file = 'names/r.txt';
        break;

    case 's':
        $file = 'names/s.txt';
        break;

    case 't':
        $file = 'names/t.txt';
        break;

    case 'u':
        $file = 'names/u.txt';
        break;

    case 'v':
        $file = 'names/v.txt';
        break;

    case 'w':
        $file = 'names/w.txt';
        break;

    case 'x':
        $file = 'names/x.txt';
        break;

    case 'y':
        $file = 'names/y.txt';
        break;

    case 'z':
        $file = 'names/z.txt';
        break;
}

$fp = fopen($file, "r");

while(!feof($fp))
{
    $original_word = fgets($fp);
    $string = strtolower(substr($original_word, 0, -1));
    
    if($string == $str)
    {
        echo "Result Found:- " . $original_word;
        die();
    }
}

echo "No Result Found";
?>
