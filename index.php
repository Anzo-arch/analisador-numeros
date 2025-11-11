<!DOCTYPE html>
<html>
<head>
    <title>Analisador de Números Reais</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        input, button {
            padding: 12px;
            margin: 5px 0;
            width: 100%;
            box-sizing: border-box;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        input:focus {
            outline: none;
            border-color: #007bff;
        }
        
        button {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.3);
        }
        
        .btn-voltar {
            background: linear-gradient(135deg, #6c757d, #545b62);
        }
        
        .result {
            background: #f8f9fa;
            padding: 25px;
            margin-top: 25px;
            border-radius: 10px;
            border-left: 5px solid #28a745;
        }
        
        .analysis-section {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .analysis-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .section-title {
            color: #155724;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .property-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .property-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .property-name {
            font-weight: bold;
            color: #555;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .property-value {
            font-size: 16px;
            color: #333;
            font-weight: bold;
        }
        
        .property-value.true {
            color: #28a745;
        }
        
        .property-value.false {
            color: #dc3545;
        }
        
        .number-display {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            color: #155724;
            margin: 20px 0;
            padding: 20px;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border-radius: 10px;
        }
        
        .error {
            background: #f8d7da;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            border-left: 5px solid #dc3545;
            color: #721c24;
            text-align: center;
        }
        
        .warning {
            background: #fff3cd;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            border-left: 5px solid #ffc107;
            color: #856404;
            text-align: center;
        }
        
        .binary-display {
            font-family: 'Courier New', monospace;
            background: #2d3748;
            color: #68d391;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            margin: 10px 0;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
        }
        
        .button-group button {
            flex: 1;
        }
        
        .math-operations {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }
        
        .math-op {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        
        .math-op-value {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔍 Analisador de Números Reais</h2>
        <div class="subtitle">Insira um número para analisar suas propriedades matemáticas</div>
        
        <form method="POST">
            <div class="form-group">
                <label for="numero">🔢 Digite um número real:</label>
                <input type="text" id="numero" name="numero" 
                       placeholder="Ex: 3.14, -42, 0, 2.71828, 1000.50"
                       value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>" required>
            </div>
            
            <div class="button-group">
                <button type="submit">🔍 Analisar Número</button>
                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])): ?>
                <button type="button" class="btn-voltar" onclick="limparCampos()">↺ Nova Análise</button>
                <?php endif; ?>
            </div>
        </form>

        <?php
        // FUNÇÕES DE ANÁLISE
        function analisarNumero($numero) {
            $analise = [];
            
            // Conversão para float
            $numero_float = floatval($numero);
            $analise['valor_numerico'] = $numero_float;
            $analise['string_original'] = $numero;
            
            // Informações Básicas
            $analise['sinal'] = ($numero_float >= 0) ? 'Positivo' : 'Negativo';
            $analise['valor_absoluto'] = abs($numero_float);
            $analise['sinal_num'] = ($numero_float >= 0) ? 1 : -1;
            
            // Propriedades Matemáticas
            $analise['e_inteiro'] = (intval($numero_float) == $numero_float);
            $analise['e_par'] = ($analise['e_inteiro'] && intval($numero_float) % 2 == 0);
            $analise['e_primo'] = isPrimo($numero_float);
            $analise['e_racional'] = isRacional($numero);
            $analise['e_decimal'] = (strpos($numero, '.') !== false);
            $analise['e_zero'] = ($numero_float == 0);
            $analise['e_infinito'] = is_infinite($numero_float);
            $analise['e_nan'] = is_nan($numero_float);
            
            // Partes do Número
            $partes = explode('.', $numero);
            $analise['parte_inteira'] = intval($numero_float);
            $analise['parte_decimal'] = $numero_float - $analise['parte_inteira'];
            $analise['casas_decimais'] = (isset($partes[1])) ? strlen($partes[1]) : 0;
            
            // Representações
            $analise['notacao_cientifica'] = sprintf("%e", $numero_float);
            $analise['binario_inteiro'] = decbin(abs($analise['parte_inteira']));
            $analise['hexadecimal'] = dechex(abs($analise['parte_inteira']));
            
            // Operações Matemáticas
            $analise['quadrado'] = pow($numero_float, 2);
            $analise['cubo'] = pow($numero_float, 3);
            $analise['raiz_quadrada'] = ($numero_float >= 0) ? sqrt($numero_float) : 'N/A (número negativo)';
            $analise['raiz_cubica'] = ($numero_float >= 0) ? pow($numero_float, 1/3) : -pow(abs($numero_float), 1/3);
            $analise['inverso'] = ($numero_float != 0) ? 1 / $numero_float : 'Indefinido (divisão por zero)';
            $analise['logaritmo_natural'] = ($numero_float > 0) ? log($numero_float) : 'N/A';
            $analise['logaritmo_base10'] = ($numero_float > 0) ? log10($numero_float) : 'N/A';
            $analise['exponencial'] = exp($numero_float);
            $analise['seno'] = sin($numero_float);
            $analise['cosseno'] = cos($numero_float);
            $analise['tangente'] = tan($numero_float);
            
            // Classificação
            $analise['classificacao'] = classificarNumero($numero_float, $analise);
            
            return $analise;
        }
        
        function isPrimo($num) {
            if (!is_int($num) || $num <= 1) return false;
            if ($num == 2) return true;
            if ($num % 2 == 0) return false;
            
            for ($i = 3; $i <= sqrt($num); $i += 2) {
                if ($num % $i == 0) return false;
            }
            return true;
        }
        
        function isRacional($num_str) {
            return is_numeric($num_str) && !is_nan(floatval($num_str));
        }
        
        function classificarNumero($num, $analise) {
            if ($analise['e_nan']) return 'Não é um número (NaN)';
            if ($analise['e_infinito']) return 'Infinito';
            if ($analise['e_zero']) return 'Zero';
            if ($analise['e_inteiro']) {
                if ($analise['e_primo']) return 'Número primo';
                if ($num < 0) return 'Inteiro negativo';
                return 'Inteiro positivo';
            }
            return 'Número real decimal';
        }
        
        // PROCESSAMENTO DO FORMULÁRIO
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $numero_input = $_POST['numero'];
            
            // VALIDAÇÃO
            if (is_numeric($numero_input)) {
                $analise = analisarNumero($numero_input);
                $numero_float = $analise['valor_numerico'];
                
                echo "<div class='result'>";
                
                // NÚMERO DIGITADO
                echo "<div class='number-display'>";
                echo $analise['string_original'];
                echo "</div>";
                
                // CLASSIFICAÇÃO
                echo "<div class='analysis-section'>";
                echo "<div class='section-title'>📊 Classificação</div>";
                echo "<div class='property-card'>";
                echo "<div class='property-name'>Tipo do Número</div>";
                echo "<div class='property-value'>" . $analise['classificacao'] . "</div>";
                echo "</div>";
                echo "</div>";
                
                // PROPRIEDADES BÁSICAS
                echo "<div class='analysis-section'>";
                echo "<div class='section-title'>🔧 Propriedades Básicas</div>";
                echo "<div class='property-grid'>";
                
                $propriedades_basicas = [
                    'Valor numérico' => $analise['valor_numerico'],
                    'Sinal' => $analise['sinal'],
                    'Valor absoluto' => $analise['valor_absoluto'],
                    'É inteiro?' => $analise['e_inteiro'] ? 'Sim' : 'Não',
                    'É decimal?' => $analise['e_decimal'] ? 'Sim' : 'Não',
                    'É zero?' => $analise['e_zero'] ? 'Sim' : 'Não',
                    'Parte inteira' => $analise['parte_inteira'],
                    'Parte decimal' => $analise['parte_decimal'],
                    'Casas decimais' => $analise['casas_decimais']
                ];
                
                foreach ($propriedades_basicas as $nome => $valor) {
                    echo "<div class='property-card'>";
                    echo "<div class='property-name'>$nome</div>";
                    echo "<div class='property-value'>$valor</div>";
                    echo "</div>";
                }
                echo "</div>";
                echo "</div>";
                
                // PROPRIEDADES MATEMÁTICAS
                echo "<div class='analysis-section'>";
                echo "<div class='section-title'>🎯 Propriedades Matemáticas</div>";
                echo "<div class='property-grid'>";
                
                $propriedades_matematicas = [
                    'É par?' => $analise['e_par'] ? 'Sim' : 'Não',
                    'É primo?' => $analise['e_primo'] ? 'Sim' : 'Não',
                    'É racional?' => $analise['e_racional'] ? 'Sim' : 'Não',
                    'É infinito?' => $analise['e_infinito'] ? 'Sim' : 'Não',
                    'É NaN?' => $analise['e_nan'] ? 'Sim' : 'Não'
                ];
                
                foreach ($propriedades_matematicas as $nome => $valor) {
                    $classe = ($valor == 'Sim') ? 'true' : 'false';
                    echo "<div class='property-card'>";
                    echo "<div class='property-name'>$nome</div>";
                    echo "<div class='property-value $classe'>$valor</div>";
                    echo "</div>";
                }
                echo "</div>";
                echo "</div>";
                
                // REPRESENTAÇÕES
                echo "<div class='analysis-section'>";
                echo "<div class='section-title'>🔠 Representações</div>";
                echo "<div class='property-grid'>";
                
                echo "<div class='property-card'>";
                echo "<div class='property-name'>Notação científica</div>";
                echo "<div class='property-value'>" . $analise['notacao_cientifica'] . "</div>";
                echo "</div>";
                
                echo "<div class='property-card'>";
                echo "<div class='property-name'>Binário (parte inteira)</div>";
                echo "<div class='binary-display'>" . $analise['binario_inteiro'] . "</div>";
                echo "</div>";
                
                echo "<div class='property-card'>";
                echo "<div class='property-name'>Hexadecimal (parte inteira)</div>";
                echo "<div class='property-value'>" . $analise['hexadecimal'] . "</div>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
                
                // OPERAÇÕES MATEMÁTICAS
                echo "<div class='analysis-section'>";
                echo "<div class='section-title'>🧮 Operações Matemáticas</div>";
                echo "<div class='math-operations'>";
                
                $operacoes = [
                    'x²' => $analise['quadrado'],
                    'x³' => $analise['cubo'],
                    '√x' => $analise['raiz_quadrada'],
                    '³√x' => $analise['raiz_cubica'],
                    '1/x' => $analise['inverso'],
                    'ln(x)' => $analise['logaritmo_natural'],
                    'log₁₀(x)' => $analise['logaritmo_base10'],
                    'eˣ' => $analise['exponencial'],
                    'sin(x)' => round($analise['seno'], 4),
                    'cos(x)' => round($analise['cosseno'], 4),
                    'tan(x)' => round($analise['tangente'], 4)
                ];
                
                foreach ($operacoes as $operacao => $valor) {
                    echo "<div class='math-op'>";
                    echo "<div class='property-name'>$operacao</div>";
                    echo "<div class='math-op-value'>$valor</div>";
                    echo "</div>";
                }
                echo "</div>";
                echo "</div>";
                
                echo "</div>"; // Fim do result
                
            } else {
                echo "<div class='error'>";
                echo "<p>❌ Por favor, digite um número válido!</p>";
                echo "<p><small>Exemplos: 3.14, -42, 0, 2.71828, 1000.50</small></p>";
                echo "</div>";
            }
        }
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #e9ecef; border-radius: 8px; font-size: 12px; text-align: center;">
            <strong>💡 Dicas:</strong> 
            • Analise números inteiros, decimais, positivos e negativos<br>
            • Veja propriedades matemáticas avançadas<br>
            • Explore diferentes representações numéricas
        </div>
    </div>

    <script>
        function limparCampos() {
            document.querySelector('input[name="numero"]').value = '';
            document.querySelector('input[name="numero"]').focus();
            document.querySelector('input[name="numero"]').scrollIntoView({behavior: 'smooth'});
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('input[name="numero"]').focus();
        });
    </script>
</body>
</html>
