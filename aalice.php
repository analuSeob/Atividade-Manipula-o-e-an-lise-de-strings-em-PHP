<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

//6-
print("6- o livro tem " . round(strlen($livro) / 1024, ). " kilobytes \n\n");
print("6- o livro tem " . mb_strlen($livro) . " caracteres. \n\n"); 

//7-Para reflexão: por que a quantidade de bytes e a quantidade de caracteres são diferentes?
//pq um caracter pode ter mais de um byte

//8-
print ("8- o livro tem " . substr_count($livro, "\n") . " linhas. \n\n"); 

//9-
$numeroAlices = substr_count($livro, "Alice");
print("9- \"Alice\" aparece $numeroAlices vezes.\n\n");

//10-
//a)
$numeroAlices = substr_count($livro, "alice");
print("10a- \"alice\" aparece $numeroAlices vezes. \n\n");

//b)
$livroMinusculizado = mb_strtolower($livro);

$numeroAlices = substr_count($livroMinusculizado, "alice");
print("10b- \"alice\" aparece $numeroAlices vezes. \n\n");

//oque mudou
//a palavra "alice" em mínusculo, agora passa a ter também em letras maíusculas. 

//11-
$sufixoMente = substr_count($livro, "mente");
print("11- o sufixo \"mente\" aparece $sufixoMente vezes.\n\n");

//12-
$quantidadeReiSubstr = substr_count($livroMinusculizado, "rei");
$quantidadeReiReg = preg_match_all("/\brei\b/ui", $livro);
print("12- usando substr_count: $quantidadeReiSubstr. usando preg_match_all: $quantidadeReiReg\n\n ");

//13 
$personagens = [
    "chapeleiro" => substr_count($livro, "chapeleiro"),
    "coelho" => substr_count($livro, "coelho"),
    "gato" => substr_count($livro, "gato"),
    "lagarta" => substr_count($livro, "lagarta"),
    "duquesa" => substr_count($livro, "duquesa"),
    "lebre" => substr_count($livro, "lebre"),
    "grifo" => substr_count($livro, "grifo"),
    "tartaruga" => substr_count($livro, "tartaruga"),
];
arsort($personagens);
print("13- personagem" . chr(9) . "citações\n");
foreach ($personagens as $nome => $quantidade){
    print("13- " . $nome . chr(9) . number_format($quantidade, 0, ',', '.') . "\n");
}

//14-

$livroLImpo = str_replace(["\n", "\t", ";", ".", ",", "!", "?",], " ", $livro);
$livroExplodido = explode(" ", $livroLImpo);

$maiorPalavra = ""; 

foreach ($livroExplodido as $palavra) {
    if(mb_strlen($palavra) > mb_strlen($maiorPalavra)) {
        $maiorPalavra = $palavra;
    }
}

print("14- a maior palavra é: $maiorPalavra\n\n");

//15-

$exclamacoes = substr_count($livro, '!');
$interrogacoes = substr_count($livro, '?');

if ($exclamacoes > $interrogacoes) {
    print("15- O livro é mais exclamativo. Total de exclamações: " . number_format($exclamacoes, 0, ',', '.') . " | Total de interrogações: " . number_format($interrogacoes, 0, ',', '.'));
} elseif ($interrogacoes > $exclamacoes) {
    print("15- O livro é mais interrogativo. Total de interrogações: " . number_format($interrogacoes, 0, ',', '.') . " | Total de exclamações: " . number_format($exclamacoes, 0, ',', '.'));
} else {
    print("15- A quantidade de exclamações e interrogações é igual: " . number_format($exclamacoes, 0, ',', '.'));
}