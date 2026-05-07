<?php

$arquivo = "dados.json";

// cria arquivo se não existir
if (!file_exists($arquivo)) {
    $base = ["turmas"=>[], "jogos"=>[]];
    file_put_contents($arquivo, json_encode($base));
}

$dados = json_decode(file_get_contents($arquivo), true);

// CADASTRAR TURMA
if ($_POST["tipo"] == "turma") {

    $turma = $_POST["turma"];

    if (!in_array($turma, $dados["turmas"])) {
        $dados["turmas"][] = $turma;
    }
}

// CADASTRAR JOGO
if ($_POST["tipo"] == "jogo") {

    // validação simples
    if ($_POST["equipe1"] == $_POST["equipe2"]) {
        die("Erro: equipes iguais!");
    }

    $jogo = [
        "equipe1" => $_POST["equipe1"],
        "equipe2" => $_POST["equipe2"],
        "modalidade" => $_POST["modalidade"],
        "vencedor" => $_POST["vencedor"]
    ];

    $dados["jogos"][] = $jogo;
}

// SALVAR COM FOPEN
$fp = fopen($arquivo, "w");
fwrite($fp, json_encode($dados, JSON_PRETTY_PRINT));
fclose($fp);

header("Location: index.php");