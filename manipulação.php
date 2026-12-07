<?php

$num_tentativas = 0;
$min = (int) readline("informe o valor minimo do intervalo: ");
$max = (int) readline("agora o valor maximo: ");
$num_aleatorio = mt_rand($min, $max);

do {

    $chute = (int) readline("\ndigite um numero: ");
    if ($chute < $min || $chute > $max) {
        print("tem que estar entre o min e o max\n");
    }

    $num_tentativas++;

    if ($chute == $num_aleatorio) {
        print("you win :D \n");
    } 
    else {
        print("loser, ");

        if ($chute < $num_aleatorio) {
            print("o valor do chute eh baixo \n");
        } else {
            print("o valor do chute eh alto \n");
        }
    }
} while ($chute != $num_aleatorio);