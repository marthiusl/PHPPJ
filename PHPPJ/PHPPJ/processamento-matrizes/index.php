<?php 
$boletim = [ 
["Ana Silva", 8.5, 7.0, 9.0], 
["Carlos Maia", 5.0, 6.5, 4.5], 
["Beatriz Lima", 9.0, 9.5, 10.0], 
["João Souza", 4.0, 5.0, 5.5], 
["Mariana Vaz", 7.5, 8.0, 8.5] 
]; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Processamento de Matrizes</title>
</head>
<body>
    <div class="container mt-5">
        <h3 class="text-primary">Boletim da Turma</h3>
        <table class="table table-bordered table striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Nome do Aluno</th>
                    <th>1º BIM</th>
                    <th>2º BIM</th>
                    <th>3º BIM</th>
                    <th>Média</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    for ($i = 0; $i < count($boletim); $i++) {
                        $somaNotas = 0;
                        echo"<tr>";

                        echo"<td><strong>" . $boletim[$i][0] . "</strong></td>";

                        for ($j = 1; $j <= 3; $j++) {
                            echo "<td>" . $boletim[$i][$j] . "</td>";
                        }
                    }
                ;?>
            </tbody>
        </table>
    </div>


    
</body>
</html>