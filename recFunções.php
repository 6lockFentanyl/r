<?php
function numeroPerfeito($n)
{
    $divisores = 0;
    for ($i = 1; $i < $n; $i++) {
        if ($n % $i == 0) {
            $divisores += $i;
        }
    }
    if ($n == $divisores) {
        return true;
    } else {
        return false;
    }
}

do {
    $num = readline("Diga um número: ");
    if (numeroPerfeito($num)) {
        print "O número é perfeito!\n";
    } else {
        print "O número não é perfeito\n";
    }
} while ($num >= 2);
