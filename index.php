<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Gincana SENAI</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>🏆 Gincana Esportiva SENAI</h1>

<div class="container">

<!-- CADASTRO TURMAS -->
<div class="card">
<h2>Cadastrar Turma</h2>
<form method="POST" action="salvar.php">
<input type="hidden" name="tipo" value="turma">

<select name="turma">
<option>9° ANO</option>
<option>1° EM</option>
<option>2° EM</option>
<option>3° EM</option>
</select>

<button>Cadastrar</button>
</form>
</div>

<!-- CADASTRO JOGOS -->
<div class="card">
<h2>Registrar Jogo</h2>
<form method="POST" action="salvar.php">

<input type="hidden" name="tipo" value="jogo">

Equipe 1:
<select name="equipe1">
<option>9° ANO</option>
<option>1° EM</option>
<option>2° EM</option>
<option>3° EM</option>
</select>

Equipe 2:
<select name="equipe2">
<option>9° ANO</option>
<option>1° EM</option>
<option>2° EM</option>
<option>3° EM</option>
</select>

Modalidade:
<input type="text" name="modalidade" required>

Vencedor:
<select name="vencedor">
<option>9° ANO</option>
<option>1° EM</option>
<option>2° EM</option>
<option>3° EM</option>
</select>

<button>Salvar</button>
</form>
</div>

</div>

<hr>

<!-- CLASSIFICAÇÃO -->
<h2>🏅 Classificação</h2>

<?php

if (!file_exists("dados.json")) {
    file_put_contents("dados.json", json_encode(["turmas"=>[], "jogos"=>[]]));
}

$dados = json_decode(file_get_contents("dados.json"), true);

$turmas = $dados["turmas"];
$jogos = $dados["jogos"];

$pontos = [];

// inicia pontos
foreach ($turmas as $t) {
    $pontos[$t] = 0;
}

// soma vitórias (CORRIGIDO)
foreach ($jogos as $jogo) {
    $vencedor = $jogo["vencedor"];
    
    // Se a turma não existir no array de pontos (não foi cadastrada antes), inicia com 0
    if (!isset($pontos[$vencedor])) {
        $pontos[$vencedor] = 0;
    }
    
    $pontos[$vencedor] += 1;
}

// ordena ranking
arsort($pontos);

// tabela
echo "<table>
<tr><th>Posição</th><th>Turma</th><th>Pontos</th></tr>";

$pos = 1;
foreach ($pontos as $turma => $p) {
    echo "<tr>
            <td>$pos</td>
            <td>$turma</td>
            <td>$p</td>
          </tr>";
    $pos++;
}

echo "</table>";
?>

<hr>

<!-- HISTÓRICO -->
<h2>📜 Jogos Registrados</h2>

<?php
foreach ($jogos as $j) {
    echo "<p>
    {$j['equipe1']} vs {$j['equipe2']} | {$j['modalidade']} |
    <strong>Vencedor: {$j['vencedor']}</strong>
    </p>";
}
?>

</body>
</html>