<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Funções Essenciais do PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            padding: 20px;
        }
        h1 {
            background-color: #6a0dad;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
        }
        h2 {
            background-color: #4a0080;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            margin-top: 30px;
        }
        .funcao {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px 20px;
            margin-top: 10px;
        }
        .funcao h3 {
            color: #6a0dad;
            margin-top: 0;
        }
        .resultado {
            background-color: #f3e5ff;
            border: 1px solid #ce93d8;
            padding: 10px;
            border-radius: 5px;
            margin-top: 8px;
        }
        .codigo {
            background-color: #2d2d2d;
            color: #f8f8f2;
            padding: 10px 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 0.9em;
            margin-top: 8px;
            white-space: pre;
        }
        .label {
            color: #888;
            font-size: 0.85em;
            margin-top: 6px;
        }
    </style>
</head>
<body>

<h1>Funções Essenciais do PHP</h1>

<?php

// ============================================================
// FUNÇÕES DE STRINGS
// ============================================================
?>
<h2>Funções de Strings</h2>

<!-- strlen -->
<div class="funcao">
    <h3>1. strlen()</h3>
    <p class="label">Conta o número de caracteres em uma string.</p>
    <div class="codigo">$texto = "Olá, mundo!";
strlen($texto);</div>
    <?php
    $texto = "Olá, mundo!";
    echo "<div class='resultado'>";
    echo "Texto: <strong>$texto</strong><br>";
    echo "Número de caracteres: <strong>" . strlen($texto) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- str_replace -->
<div class="funcao">
    <h3>2. str_replace()</h3>
    <p class="label">Substitui todas as ocorrências de uma string por outra.</p>
    <div class="codigo">$frase = "Eu gosto de maçã.";
str_replace("maçã", "banana", $frase);</div>
    <?php
    $frase = "Eu gosto de maçã.";
    $nova_frase = str_replace("maçã", "banana", $frase);
    echo "<div class='resultado'>";
    echo "Original: <strong>$frase</strong><br>";
    echo "Após substituição: <strong>$nova_frase</strong>";
    echo "</div>";
    ?>
</div>

<!-- substr -->
<div class="funcao">
    <h3>3. substr()</h3>
    <p class="label">Retorna uma parte de uma string.</p>
    <div class="codigo">$email = "contato@exemplo.com";
substr($email, 8);   // domínio
substr($email, 0, 7); // usuário</div>
    <?php
    $email = "contato@exemplo.com";
    $dominio = substr($email, 8);
    $usuario = substr($email, 0, 7);
    echo "<div class='resultado'>";
    echo "E-mail: <strong>$email</strong><br>";
    echo "Domínio (a partir do índice 8): <strong>$dominio</strong><br>";
    echo "Usuário (7 primeiros caracteres): <strong>$usuario</strong>";
    echo "</div>";
    ?>
</div>

<!-- strtolower -->
<div class="funcao">
    <h3>4. strtolower()</h3>
    <p class="label">Converte uma string para letras minúsculas.</p>
    <div class="codigo">$texto = "Isso É Um TESTE";
strtolower($texto);</div>
    <?php
    $texto = "Isso É Um TESTE";
    echo "<div class='resultado'>";
    echo "Original: <strong>$texto</strong><br>";
    echo "Minúsculas: <strong>" . strtolower($texto) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- strtoupper -->
<div class="funcao">
    <h3>5. strtoupper()</h3>
    <p class="label">Converte uma string para letras maiúsculas.</p>
    <div class="codigo">$texto = "Isso É Um TESTE";
strtoupper($texto);</div>
    <?php
    $texto = "Isso É Um TESTE";
    echo "<div class='resultado'>";
    echo "Original: <strong>$texto</strong><br>";
    echo "Maiúsculas: <strong>" . strtoupper($texto) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- ucfirst -->
<div class="funcao">
    <h3>6. ucfirst()</h3>
    <p class="label">Converte o primeiro caractere para maiúsculo.</p>
    <div class="codigo">$nome = "joão";
ucfirst($nome);</div>
    <?php
    $nome = "joão";
    echo "<div class='resultado'>";
    echo "Original: <strong>$nome</strong><br>";
    echo "Com primeira letra maiúscula: <strong>" . ucfirst($nome) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- trim -->
<div class="funcao">
    <h3>7. trim()</h3>
    <p class="label">Remove espaços do início e do fim de uma string.</p>
    <div class="codigo">$entrada = "   olá   ";
trim($entrada);</div>
    <?php
    $entrada = "   olá   ";
    $limpo = trim($entrada);
    echo "<div class='resultado'>";
    echo "Original (com espaços): <strong>'$entrada'</strong><br>";
    echo "Após trim: <strong>'$limpo'</strong>";
    echo "</div>";
    ?>
</div>

<!-- explode -->
<div class="funcao">
    <h3>8. explode()</h3>
    <p class="label">Divide uma string em um array usando um delimitador.</p>
    <div class="codigo">$data = "29-10-2025";
$partes = explode("-", $data);</div>
    <?php
    $data = "29-10-2025";
    $partes = explode("-", $data);
    echo "<div class='resultado'>";
    echo "Data original: <strong>$data</strong><br>";
    echo "Dia: <strong>" . $partes[0] . "</strong><br>";
    echo "Mês: <strong>" . $partes[1] . "</strong><br>";
    echo "Ano: <strong>" . $partes[2] . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- implode -->
<div class="funcao">
    <h3>9. implode()</h3>
    <p class="label">Junta os elementos de um array em uma string.</p>
    <div class="codigo">$array = ["Maçã", "Banana", "Laranja"];
implode(", ", $array);</div>
    <?php
    $array = ["Maçã", "Banana", "Laranja"];
    $lista = implode(", ", $array);
    echo "<div class='resultado'>";
    echo "Array: <strong>['Maçã', 'Banana', 'Laranja']</strong><br>";
    echo "Após implode: <strong>$lista</strong>";
    echo "</div>";
    ?>
</div>

<!-- strpos -->
<div class="funcao">
    <h3>10. strpos()</h3>
    <p class="label">Encontra a posição da primeira ocorrência de uma substring.</p>
    <div class="codigo">$frase = "O gato subiu no telhado.";
strpos($frase, "gato");</div>
    <?php
    $frase = "O gato subiu no telhado.";
    $posicao = strpos($frase, "gato");
    echo "<div class='resultado'>";
    echo "Frase: <strong>$frase</strong><br>";
    if ($posicao !== false) {
        echo "A palavra 'gato' foi encontrada na posição: <strong>$posicao</strong>";
    } else {
        echo "A palavra 'gato' não foi encontrada.";
    }
    echo "</div>";
    ?>
</div>

<!-- sprintf -->
<div class="funcao">
    <h3>11. sprintf()</h3>
    <p class="label">Retorna uma string formatada.</p>
    <div class="codigo">$nome = "Maria";
$idade = 30;
sprintf("O nome dela é %s e ela tem %d anos.", $nome, $idade);</div>
    <?php
    $nome = "Maria";
    $idade = 30;
    $texto = sprintf("O nome dela é %s e ela tem %d anos.", $nome, $idade);
    echo "<div class='resultado'>";
    echo "Resultado: <strong>$texto</strong>";
    echo "</div>";
    ?>
</div>

<?php
// ============================================================
// FUNÇÕES NUMÉRICAS E MATEMÁTICAS
// ============================================================
?>
<h2>Funções Numéricas e Matemáticas</h2>

<!-- number_format -->
<div class="funcao">
    <h3>1. number_format()</h3>
    <p class="label">Formata um número com casas decimais e separadores.</p>
    <div class="codigo">$preco = 1250.75;
number_format($preco, 2, ',', '.');</div>
    <?php
    $preco = 1250.75;
    echo "<div class='resultado'>";
    echo "Formato brasileiro: <strong>R$ " . number_format($preco, 2, ',', '.') . "</strong><br>";
    echo "Formato simples: <strong>" . number_format($preco) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- round -->
<div class="funcao">
    <h3>2. round()</h3>
    <p class="label">Arredonda um número para o inteiro mais próximo.</p>
    <div class="codigo">round(4.3);
round(4.7);
round(2.3456, 2);</div>
    <?php
    echo "<div class='resultado'>";
    echo "round(4.3) = <strong>" . round(4.3) . "</strong><br>";
    echo "round(4.7) = <strong>" . round(4.7) . "</strong><br>";
    echo "round(2.3456, 2) = <strong>" . round(2.3456, 2) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- ceil -->
<div class="funcao">
    <h3>3. ceil()</h3>
    <p class="label">Arredonda sempre para cima.</p>
    <div class="codigo">ceil(4.3);
ceil(4.0);</div>
    <?php
    echo "<div class='resultado'>";
    echo "ceil(4.3) = <strong>" . ceil(4.3) . "</strong><br>";
    echo "ceil(4.0) = <strong>" . ceil(4.0) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- floor -->
<div class="funcao">
    <h3>4. floor()</h3>
    <p class="label">Arredonda sempre para baixo.</p>
    <div class="codigo">floor(4.7);
floor(4.0);</div>
    <?php
    echo "<div class='resultado'>";
    echo "floor(4.7) = <strong>" . floor(4.7) . "</strong><br>";
    echo "floor(4.0) = <strong>" . floor(4.0) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- abs -->
<div class="funcao">
    <h3>5. abs()</h3>
    <p class="label">Retorna o valor absoluto de um número.</p>
    <div class="codigo">$diferenca = 10 - 25; // -15
abs($diferenca);</div>
    <?php
    $diferenca = 10 - 25;
    echo "<div class='resultado'>";
    echo "10 - 25 = <strong>$diferenca</strong><br>";
    echo "abs($diferenca) = <strong>" . abs($diferenca) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- mt_rand -->
<div class="funcao">
    <h3>6. mt_rand()</h3>
    <p class="label">Gera um número inteiro aleatório.</p>
    <div class="codigo">mt_rand(1, 10);</div>
    <?php
    $aleatorio = mt_rand(1, 10);
    echo "<div class='resultado'>";
    echo "Número aleatório entre 1 e 10: <strong>$aleatorio</strong>";
    echo "</div>";
    ?>
</div>

<!-- max -->
<div class="funcao">
    <h3>7. max()</h3>
    <p class="label">Retorna o maior valor.</p>
    <div class="codigo">max(5, 10, 2, 8);
$notas = [7.5, 9.0, 6.2];
max($notas);</div>
    <?php
    $notas = [7.5, 9.0, 6.2];
    echo "<div class='resultado'>";
    echo "max(5, 10, 2, 8) = <strong>" . max(5, 10, 2, 8) . "</strong><br>";
    echo "Maior nota do array: <strong>" . max($notas) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- min -->
<div class="funcao">
    <h3>8. min()</h3>
    <p class="label">Retorna o menor valor.</p>
    <div class="codigo">min(5, 10, 2, 8);
$precos = [19.99, 15.50, 22.00];
min($precos);</div>
    <?php
    $precos = [19.99, 15.50, 22.00];
    echo "<div class='resultado'>";
    echo "min(5, 10, 2, 8) = <strong>" . min(5, 10, 2, 8) . "</strong><br>";
    echo "Menor preço do array: <strong>" . min($precos) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- pow -->
<div class="funcao">
    <h3>9. pow()</h3>
    <p class="label">Calcula uma potência.</p>
    <div class="codigo">pow(2, 3); // 2³</div>
    <?php
    echo "<div class='resultado'>";
    echo "pow(2, 3) = 2³ = <strong>" . pow(2, 3) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- sqrt -->
<div class="funcao">
    <h3>10. sqrt()</h3>
    <p class="label">Calcula a raiz quadrada.</p>
    <div class="codigo">sqrt(9);
sqrt(100);</div>
    <?php
    echo "<div class='resultado'>";
    echo "sqrt(9) = <strong>" . sqrt(9) . "</strong><br>";
    echo "sqrt(100) = <strong>" . sqrt(100) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- is_numeric -->
<div class="funcao">
    <h3>11. is_numeric()</h3>
    <p class="label">Verifica se o valor é um número ou string numérica.</p>
    <div class="codigo">is_numeric(123);
is_numeric("123.45");
is_numeric("Olá");</div>
    <?php
    echo "<div class='resultado'>";
    echo "is_numeric(123) = <strong>" . (is_numeric(123) ? 'true' : 'false') . "</strong><br>";
    echo "is_numeric(\"123.45\") = <strong>" . (is_numeric("123.45") ? 'true' : 'false') . "</strong><br>";
    echo "is_numeric(\"Olá\") = <strong>" . (is_numeric("Olá") ? 'true' : 'false') . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- is_int -->
<div class="funcao">
    <h3>12. is_int()</h3>
    <p class="label">Verifica se o valor é um número inteiro.</p>
    <div class="codigo">is_int(123);
is_int(123.45);
is_int("123");</div>
    <?php
    echo "<div class='resultado'>";
    echo "is_int(123) = <strong>" . (is_int(123) ? 'true' : 'false') . "</strong><br>";
    echo "is_int(123.45) = <strong>" . (is_int(123.45) ? 'true' : 'false') . "</strong><br>";
    echo "is_int(\"123\") = <strong>" . (is_int("123") ? 'true' : 'false') . " (é string!)</strong>";
    echo "</div>";
    ?>
</div>

<!-- is_float -->
<div class="funcao">
    <h3>13. is_float()</h3>
    <p class="label">Verifica se o valor é um número decimal.</p>
    <div class="codigo">is_float(123.45);
is_float(123);</div>
    <?php
    echo "<div class='resultado'>";
    echo "is_float(123.45) = <strong>" . (is_float(123.45) ? 'true' : 'false') . "</strong><br>";
    echo "is_float(123) = <strong>" . (is_float(123) ? 'true' : 'false') . "</strong>";
    echo "</div>";
    ?>
</div>

<?php
// ============================================================
// FUNÇÕES DE ARRAY
// ============================================================
?>
<h2>Funções Essenciais de Array</h2>

<!-- count -->
<div class="funcao">
    <h3>1. count()</h3>
    <p class="label">Retorna o número de elementos em um array.</p>
    <div class="codigo">$frutas = ["Maçã", "Banana", "Laranja"];
count($frutas);</div>
    <?php
    $frutas = ["Maçã", "Banana", "Laranja"];
    echo "<div class='resultado'>";
    echo "Número de frutas: <strong>" . count($frutas) . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- array_push -->
<div class="funcao">
    <h3>2. array_push()</h3>
    <p class="label">Adiciona elementos ao final do array.</p>
    <div class="codigo">$lista = ["Arroz", "Feijão"];
array_push($lista, "Macarrão", "Óleo");</div>
    <?php
    $lista = ["Arroz", "Feijão"];
    array_push($lista, "Macarrão", "Óleo");
    echo "<div class='resultado'>";
    echo "Array após array_push: <strong>[" . implode(", ", $lista) . "]</strong>";
    echo "</div>";
    ?>
</div>

<!-- array_pop -->
<div class="funcao">
    <h3>3. array_pop()</h3>
    <p class="label">Remove e retorna o último elemento do array.</p>
    <div class="codigo">$lista = ["Arroz", "Feijão", "Macarrão"];
array_pop($lista);</div>
    <?php
    $lista = ["Arroz", "Feijão", "Macarrão"];
    $ultimo = array_pop($lista);
    echo "<div class='resultado'>";
    echo "Último item removido: <strong>$ultimo</strong><br>";
    echo "Array restante: <strong>[" . implode(", ", $lista) . "]</strong>";
    echo "</div>";
    ?>
</div>

<!-- array_shift -->
<div class="funcao">
    <h3>4. array_shift()</h3>
    <p class="label">Remove e retorna o primeiro elemento do array.</p>
    <div class="codigo">$lista = ["Arroz", "Feijão", "Macarrão"];
array_shift($lista);</div>
    <?php
    $lista = ["Arroz", "Feijão", "Macarrão"];
    $primeiro = array_shift($lista);
    echo "<div class='resultado'>";
    echo "Primeiro item removido: <strong>$primeiro</strong><br>";
    echo "Array restante: <strong>[" . implode(", ", $lista) . "]</strong>";
    echo "</div>";
    ?>
</div>

<!-- array_key_exists -->
<div class="funcao">
    <h3>5. array_key_exists()</h3>
    <p class="label">Verifica se uma chave existe no array.</p>
    <div class="codigo">$config = ['usuario' => 'admin', 'senha' => '123'];
array_key_exists('usuario', $config);</div>
    <?php
    $config = ['usuario' => 'admin', 'senha' => '123'];
    echo "<div class='resultado'>";
    if (array_key_exists('usuario', $config)) {
        echo "A chave <strong>'usuario'</strong> existe no array. ✅";
    }
    echo "</div>";
    ?>
</div>

<!-- in_array -->
<div class="funcao">
    <h3>6. in_array()</h3>
    <p class="label">Verifica se um valor existe no array.</p>
    <div class="codigo">$permissoes = ['ler', 'escrever', 'executar'];
in_array('escrever', $permissoes);</div>
    <?php
    $permissoes = ['ler', 'escrever', 'executar'];
    echo "<div class='resultado'>";
    if (in_array('escrever', $permissoes)) {
        echo "O valor <strong>'escrever'</strong> está no array. ✅";
    }
    echo "</div>";
    ?>
</div>

<!-- array_merge -->
<div class="funcao">
    <h3>7. array_merge()</h3>
    <p class="label">Mescla dois ou mais arrays.</p>
    <div class="codigo">$array1 = ["a", "b"];
$array2 = ["c", "d"];
array_merge($array1, $array2);</div>
    <?php
    $array1 = ["a", "b"];
    $array2 = ["c", "d"];
    $resultado = array_merge($array1, $array2);
    echo "<div class='resultado'>";
    echo "Array mesclado: <strong>[" . implode(", ", $resultado) . "]</strong>";
    echo "</div>";
    ?>
</div>

<!-- array_keys -->
<div class="funcao">
    <h3>8. array_keys()</h3>
    <p class="label">Retorna todas as chaves do array.</p>
    <div class="codigo">$capitais = ['Brasil' => 'Brasília', 'Portugal' => 'Lisboa'];
array_keys($capitais);</div>
    <?php
    $capitais = ['Brasil' => 'Brasília', 'Portugal' => 'Lisboa'];
    $paises = array_keys($capitais);
    echo "<div class='resultado'>";
    echo "Chaves (países): <strong>[" . implode(", ", $paises) . "]</strong>";
    echo "</div>";
    ?>
</div>

<!-- array_values -->
<div class="funcao">
    <h3>9. array_values()</h3>
    <p class="label">Retorna todos os valores do array.</p>
    <div class="codigo">$capitais = ['Brasil' => 'Brasília', 'Portugal' => 'Lisboa'];
array_values($capitais);</div>
    <?php
    $capitais = ['Brasil' => 'Brasília', 'Portugal' => 'Lisboa'];
    $cidades = array_values($capitais);
    echo "<div class='resultado'>";
    echo "Valores (cidades): <strong>[" . implode(", ", $cidades) . "]</strong>";
    echo "</div>";
    ?>
</div>

<?php
// ============================================================
// FUNÇÕES DE DATA E HORA
// ============================================================
?>
<h2>Funções de Data e Hora (DateTime)</h2>

<!-- new DateTime -->
<div class="funcao">
    <h3>1. new DateTime()</h3>
    <p class="label">Cria um objeto de data e hora.</p>
    <div class="codigo">$agora = new DateTime();
$natal = new DateTime('2025-12-25');</div>
    <?php
    $agora = new DateTime();
    $natal = new DateTime('2025-12-25');
    echo "<div class='resultado'>";
    echo "Agora: <strong>" . $agora->format('d/m/Y H:i:s') . "</strong><br>";
    echo "Natal: <strong>" . $natal->format('d/m/Y') . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- format -->
<div class="funcao">
    <h3>2. format()</h3>
    <p class="label">Formata o objeto DateTime em uma string legível.</p>
    <div class="codigo">$agora->format('d/m/Y H:i:s');
$agora->format('Y-m-d H:i:s');</div>
    <?php
    $agora = new DateTime();
    echo "<div class='resultado'>";
    echo "Formato Brasileiro: <strong>" . $agora->format('d/m/Y H:i:s') . "</strong><br>";
    echo "Formato Banco de Dados: <strong>" . $agora->format('Y-m-d H:i:s') . "</strong>";
    echo "</div>";
    ?>
</div>

<!-- modify -->
<div class="funcao">
    <h3>3. modify()</h3>
    <p class="label">Altera a data adicionando ou subtraindo tempo.</p>
    <div class="codigo">$hoje->modify('+10 days');
$hoje->modify('-1 month');</div>
    <?php
    $hoje = new DateTime();
    $original = $hoje->format('d/m/Y');
    $hoje->modify('+10 days');
    $mais10 = $hoje->format('d/m/Y');
    $hoje->modify('-1 month');
    $menos1mes = $hoje->format('d/m/Y');
    echo "<div class='resultado'>";
    echo "Hoje: <strong>$original</strong><br>";
    echo "Daqui a 10 dias: <strong>$mais10</strong><br>";
    echo "Um mês antes disso: <strong>$menos1mes</strong>";
    echo "</div>";
    ?>
</div>

<!-- diff -->
<div class="funcao">
    <h3>4. diff()</h3>
    <p class="label">Calcula a diferença entre duas datas.</p>
    <div class="codigo">$nasc = new DateTime('1990-05-15');
$hoje->diff($nasc);</div>
    <?php
    $nasc = new DateTime('1990-05-15');
    $hoje = new DateTime();
    $intervalo = $hoje->diff($nasc);
    echo "<div class='resultado'>";
    echo "Nascimento: <strong>15/05/1990</strong><br>";
    echo "Idade calculada: <strong>" . $intervalo->y . " anos</strong><br>";
    echo "Total em dias: <strong>" . $intervalo->days . " dias</strong>";
    echo "</div>";
    ?>
</div>

<!-- createFromFormat -->
<div class="funcao">
    <h3>5. DateTime::createFromFormat()</h3>
    <p class="label">Cria um DateTime a partir de um formato personalizado.</p>
    <div class="codigo">$data = '20/03/2026';
DateTime::createFromFormat('d/m/Y', $data);</div>
    <?php
    $data_string = '20/03/2026';
    $data_obj = DateTime::createFromFormat('d/m/Y', $data_string);
    echo "<div class='resultado'>";
    echo "String original: <strong>$data_string</strong><br>";
    echo "Ano: <strong>" . $data_obj->format('Y') . "</strong><br>";
    echo "Formato completo: <strong>" . $data_obj->format('d/m/Y') . "</strong>";
    echo "</div>";
    ?>
</div>

<?php
// ============================================================
// EXEMPLO COMPLETO
// ============================================================
?>
<h2>Exemplo Completo — Relatório de Cliente</h2>

<div class="funcao">
    <h3>Combinando várias funções</h3>
    <div class="codigo">// Dados brutos
$dados_brutos = [
    'nome'    => '   josé da silva   ',
    'email'   => 'JOSE.SILVA@EMAIL.COM',
    'nasc'    => '15/05/1990',
    'compras' => '120.50, 80.00, 15.75, 250.00, 99.90'
];</div>
    <?php
    $dados_brutos = [
        'nome'    => '   josé da silva   ',
        'email'   => 'JOSE.SILVA@EMAIL.COM',
        'nasc'    => '15/05/1990',
        'compras' => '120.50, 80.00, 15.75, 250.00, 99.90'
    ];

    $nome_limpo     = trim($dados_brutos['nome']);
    $nome_lower     = strtolower($nome_limpo);
    $nome_formatado = ucwords($nome_lower);
    $email_limpo    = strtolower($dados_brutos['email']);
    $compras_array  = explode(',', $dados_brutos['compras']);

    $hoje            = new DateTime();
    $data_nascimento = DateTime::createFromFormat('d/m/Y', $dados_brutos['nasc']);
    $intervalo       = $hoje->diff($data_nascimento);
    $idade           = $intervalo->y;

    $total_de_compras  = count($compras_array);
    $valor_total_gasto = array_sum($compras_array);
    $maior_compra      = max($compras_array);
    $menor_compra      = min($compras_array);
    $media_gasto       = round($valor_total_gasto / $total_de_compras, 2);

    echo "<div class='resultado'>";
    echo "<strong>--- RELATÓRIO DO CLIENTE ---</strong><br><br>";
    echo "👤 Nome: <strong>$nome_formatado</strong><br>";
    echo "📧 E-mail: <strong>$email_limpo</strong><br>";
    echo "🎂 Idade: <strong>$idade anos</strong><br><br>";
    echo "<strong>--- ESTATÍSTICAS DE COMPRAS ---</strong><br><br>";
    echo "Total de pedidos: <strong>$total_de_compras</strong><br>";
    echo "Valor total gasto: <strong>R$ " . number_format($valor_total_gasto, 2, ',', '.') . "</strong><br>";
    echo "Média por pedido: <strong>R$ " . number_format($media_gasto, 2, ',', '.') . "</strong><br>";
    echo "Maior compra: <strong>R$ " . number_format($maior_compra, 2, ',', '.') . "</strong><br>";
    echo "Menor compra: <strong>R$ " . number_format($menor_compra, 2, ',', '.') . "</strong>";
    echo "</div>";
    ?>
</div>

</body>
</html>