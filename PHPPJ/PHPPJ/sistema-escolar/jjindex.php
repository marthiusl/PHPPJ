<?php 
// Declarando uma Matriz (Array Multidimensional) 
$boletim = [ 
// [0]Nome, [1]Nota1, [2]Nota2, [3]Nota3 
["Ana Silva",8.5, 7.0, 9.0], // Linha 0 
["Carlos Maia", 5.0, 6.5, 4.5], // Linha 1 
["Beatriz Lima",  9.0, 9.5, 10.0], // Linha 2 
["João Souza", 4.0, 5.0, 5.5], // Linha 3 
["Mariana Vaz", 7.5, 8.0, 8.5] // Linha 4
]; 
?> 

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Teste de Coordenadas da Matriz</h2>
        <ul>
            <li>A aluna <?php echo $boletim[2][0]; ?> tirou <?php echo $boletim[2][3]; ?> no 3° Bimestre.</li>

            <li>O aluno <?php echo $boletim[1][0]; ?> tirou <?php echo $boletim[1][1]; ?> no 1º Bimestre.</li>
        </ul>
    </div>

    <div class="container mt-5">
        <h3 class="text-primary">Boletim Geral da Turma</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Nome do Aluno</th>
                    <th>1º Bim</th>
                    <th>2º Bim</th>
                    <th>3º Bim</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //LAÇO EXTERNO (Linhas): Percorre os 5 alunos
                for ($i = 0; $i < count($boletim); $i++) {
                    
                    //Variável para acumular as notas APENAS do aluno atual
                    $somaNotas = 0;
                    
                    //Abre a linha da tabela HTML para o aluno atual
                    echo "<tr>";

                    //Imprime manualmente a Coluna 0 (O Nome) em negrito
                    echo"<td><strong>" . $boletim[$i][0] . "</strong></td>";

                    //LAÇO INTERNO (Colunas): Começa em 1 (pula o nome) e vai até 3 (as 3 notaas)
                    for ($j = 1; $j < 3; $j++) {

                        //imprime a célula (<tb>) com o dado exato daquela [linha][coluna]
                        echo "<td>" . $boletim[$i][$j] . "</td>";

                        //Acumula a nota na soma
                        $somaNotas = $somaNotas + $boletim[$i][$j];
                    } //Fim do laço interno($j)
                    
                    //O Laço de notas terminou. Agora calculamos a média do aluno
                    $media = $somaNotas / 3;

                    //Imprime a célula da Média usando number_format para ficar com 1 casa decimal
                    echo "<td class='fw-bold text-primary'>" . number_format($media, 1, ',', '.') . "</td>";

                    //Regra de Negócio: Status do Aluno
                    if ($media >= 7.0) {
                        echo "<td class='text-success fw-bold'>Aprovado</td>";
                    } else {
                        echo "<td class='text-danger fw-bold'>Reprovado</td>";
                    }

                    //Fecha a linha da tabela HTML antes de passar para o próximo aluno
                    echo "</tr>";
                } //Fim do laço externo ($i)
                ?>
            </tbody>
        </table>
    </div>

    <div class="container mt-5">
        <h3 class="text-primary">Média Geral da Turma</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>1º Bim</th>
                    <th>2º Bim</th>
                    <th>3º Bim</th>
                </tr>
            </thead>
            <tbody>
                <?php
                for($j = 1; $j < 3; $j++) {

                    $somaDaTurma = 0;

                    $somaDaTurma = $somaDaTurma + $media;

                    $mediaDaTurma = $somaDaTurma / count($boletim);

                    echo $mediaDaTurma;

                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>