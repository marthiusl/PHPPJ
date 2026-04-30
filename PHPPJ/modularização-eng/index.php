<?php
// Banco de dados em memória do Sistema Escolar
$boletim = [
 ["Ana Silva", 8.5, 7.0, 9.0],
 ["Carlos Maia", 5.0, 6.5, 4.5],
 ["Beatriz Lima", 9.0, 9.5, 10.0],
 ["João Souza", 4.0, 5.0, 5.5],
 ["Mariana Vaz", 7.5, 8.0, 8.5]
];

//Função 1: Responsável exclusivamente por calcular a matemática da média
function calcularMediaAluno($nota1, $nota2, $nota3) {
    $soma = $nota1 + $nota2 + $nota3;
    $media = $soma / 3;

    //A função DEVOLVE o resultado, não imprime na tela
    return $media;
}
//Função 2: Responsável por analisar a média e devolver a formatação visual HTML
function verificarStatusAprovacao($mediaCalculada) {
    if ($mediaCalculada >= 7.0) {
        return "<span style='color: green; font-weight: bold;'>Aprovado</span>";
    } else {
        return "<span style='color: red; font-weight: bold;'>Reprovado</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Professor - Sistema Escolar</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #f4f4f4; }
        .coluna-nome { text-align: left; }
    </style>
</head>
<body>

    <h2>Boletim Geral da Turma</h2>

    <table>
        <thead>
            <tr>
                <th class="coluna-nome">Nome do Aluno</th>
                <th>1° Bimestre</th>
                <th>2° Bimestre</th>
                <th>3° Bimestre</th>
                <th>Média Final</th>
                <th>Situação</th>
            </tr>
        </thead>
        <tbody>
            <?php
            //Laço externo: Percorre as linhas (os alunos)
            for ($i = 0; $i < count($boletim); $i++) {

                //Extraindo os dados da matriz para facilitar a leitura do código

                $nome = $boletim[$i][0];
                $n1 = $boletim[$i][1];
                $n2 = $boletim[$i][2];
                $n3 = $boletim[$i][3];

                //Invocando as funções que criamos no Nível 2
                $mediaDoAluno = calcularMediaAluno($n1, $n2, $n3);
                $statusHTML = verificarStatusAprovacao($mediaDoAluno);
            ?>
            <tr>
                <td class="coluna-nome"> <?php echo $nome; ?> </td>
                <td> <?php echo number_format($n1, 1, ',', '.'); ?> </td>
                <td> <?php echo number_format($n2, 1, ',', '.'); ?> </td>
                <td> <?php echo number_format($n3, 1, ',', '.'); ?> </td>

                <td> <strong><?php echo number_format($mediaDoAluno, 1, ',', '.'); ?></strong> </td>
                <td> <?php echo $statusHTML; ?> </td>
            </tr>
        <?php
            }//Fechamento do laço for principal
        ?>
        </tbody>
    </table>
    
</body>
</html>

