<?php

$boletim = [
    //[0]Nome, [1]Nota1, [2]Nota2, [3]Nota3
    ["Ana Silva", 8.5, 7.0, 9.0],       // Linha 0
    ["Carlos Maia", 8.5, 7.0, 9.0],     // Linha 1
    ["Beatriz Lima",  9.0, 9.5, 10.0],  // Linha 2
    ["João Souza", 4.0, 5.0, 5.5],      // Linha 3
    ["Mariana Vaz", 7.5, 8.0, 8.5]      // Linha 4
]
?>

<!DOCTYPE html>
<html lang="pt-bt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
</head>
<body>
    <div class="container mt-4">
        <h2>Teste de Coordenadas da Matriz</h2>
        <ul>
            <li>A aluna <?php echo $boletim[2][0]; ?> tirou <?php echo $boletim[2][3]; ?> no 3° Bimestre.</li>

            <li>O aluno <?php echo $boletim[1][0]; ?> tirou <?php echo $boletim[1][1]; ?> no 3° Bimestre.</li>
        </ul>
    </div>

    <div class="container mt-5">
        <h3 class="text-primary">Boletim Geral da Turma</h3>
        <table class="table table-bordered table striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Nome do Aluno</th>
                    <th>1º Bim</th> 
                    <th>2º Bim</th> 
                    <th>3º Bim</th>
                    <th>Média</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $somaDaTurma = 0;
                    $maiorMedia = 0;
                    $nomeMelhorAluno = "";
                    $recuperacao = false;

                    // Percorre os alunos (Linhas) 
                    for ($i=0; $i < count($boletim); $i++){
                        // Variável para acumular as notas APENAS do aluno atual
                        $somaNotas = 0;

                        echo "<tr>";
                        // Imprime manualmente a Coluna 0 (O Nome) em negrito 
                        echo "<td><strong>" . $boletim[$i][0] . "</strong></td>";

                        // Laço Interno customizado: Começa em 1 (pula o nome) e vai até 3 (as três notas) 
                        for ($j = 1; $j <= 3; $j++){
                            echo "<td>" . $boletim[$i][$j] . "</td>";

                            $somaNotas += $boletim[$i][$j];
                        }
                        // O Laço de notas terminou. Agora calculamos a média do aluno: 
                        $media = $somaNotas / 3;

                        $somaDaTurma += $media;

                        // Imprime a célula da Média usando number_format para ficar com 1 casa decimal 
                        echo "<td class='fw-bold text-primary'>" . number_format($media, 1, ',', '.') . "</td>"; 
                        
                        if ($media >= 7.0){
                            echo "<td class='text-success fw-bold'>Aprovado</td>";
                        } else { 
                            echo "<td class='text-danger fw-bold'>Reprovado</td>"; 
                        }
                        echo "</tr>";

                        if ($media > $maiorMedia){
                            $maiorMedia = $media;
                            $nomeMelhorAluno = $boletim[$i][0];
                        }
                    }
                ?>
            </tbody>
        </table>
        <div>
            <?php $mediaTurma = $somaDaTurma / (count($boletim))?>
            <h3 class="text-primary">Média Geral da Turma: <?= number_format($mediaTurma, 1, ',', '.'); ?></h3>
            <br>
        </div>
        <div>
            <h3 class="text-primary">Pódio</h3>
            <p>O aluno com a maior média foi: <?= $nomeMelhorAluno; ?></p>
            <p>Sua média foi: <?= number_format($maiorMedia, 1, ',', '.') ?></p>
        </div>
    </div>
    <div class="container mt-5">
        <h3 class="text-primary">Recuperação</h3>
            <table class="table table-bordered table striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Nome do Aluno</th>
                        <th>1º Bim</th> 
                        <th>2º Bim</th> 
                        <th>3º Bim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        for ($i=0; $i < count($boletim); $i++):
                            $recuperacao = false;

                            for ($j=1; $j <= 3; $j++){
                                if ($boletim[$i][$j] < 6.0){
                                    $recuperacao = true;
                                    break;
                                }
                            }

                            if ($recuperacao == true): 
                    ?>

                            <tr>
                                <td class='fw-bold text-primary'><?= $boletim[$i][0];?></td>
                                <td class='fw-bold text-primary'><?= $boletim[$i][1];?></td>
                                <td class='fw-bold text-primary'><?= $boletim[$i][2];?></td>
                                <td class='fw-bold text-primary'><?= $boletim[$i][3];?></td>
                                <td class='fw-bold text-primary'>recuperação</td>
                            </tr>

                            <?php endif; ?>
                        <?php endfor; ?>
                </tbody>
            </table>
    </div>
</body>
</html>