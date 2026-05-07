<?php
session_start();

if(!isset($_SESSION['history'])){
    $_SESSION['history'] = array();
    $_SESSION['iteration'] = 0;
}
$_SESSION['iteration']++;

function isnum($x){
    $x = trim((string)$x);
    if ($x === '') return false;
    
    
    if ($x[0] === '-' || $x[0] === '+') $x = substr($x, 1);
    if ($x === '') return false;
    if ($x[0] == '.') return false;
    if (strlen($x) > 1 && $x[0] == '0' && $x[1] != '.') return false;
    if ($x[strlen($x) - 1] == '.') return false;
   
    $point = false;
    for ($i = 0; $i < strlen($x); $i++) {
        if (!ctype_digit($x[$i]) && $x[$i] != '.') return false;
        if ($x[$i] == '.') {
            if ($point) return false;
            $point = true;
        }
    }
    return true;
}


function calculate($val)
{
    $val = trim($val);
    if ($val === '') return 'Пустое выражение';

    
    $val = str_replace(['pi', 'e'], [M_PI, M_E], $val);

    
    if (isnum($val)) return (float)$val;

    
    if ($val[0] === '-') {
        $val = '0' . $val;
    } 
    elseif ($val[0] === '+') {
        $val = substr($val, 1);
    }

    
    if (preg_match('/^(sqrt|ln|log)\((.+)\)$/', $val, $m)) {
        $arg = calculate($m[2]);
        if (is_string($arg)) return "Ошибка аргумента {$m[1]}";
        
        if ($m[1] === 'sqrt') {
            if ($arg < 0) return 'Ошибка аргумента sqrt';
            return sqrt($arg);
        }
        if ($m[1] === 'ln')  return log($arg);
        if ($m[1] === 'log') return log10($arg);
    }

    
    $start = strrpos($val, '(');
    if ($start !== false) {
        $end = strpos($val, ')', $start);
        if ($end === false) return 'Ошибка скобок';
        
        $inner = substr($val, $start + 1, $end - $start - 1);
        $res = calculate($inner);
        if (is_string($res)) return $res;
        
        $val = substr($val, 0, $start) . $res . substr($val, $end + 1);
        return calculate($val); 
    }

    
    $pos = -1;
    $len = strlen($val);
    for ($i = $len - 1; $i >= 0; $i--) {
        if (($val[$i] === '+' || $val[$i] === '-') && 
            
            ($i == 0 || !in_array($val[$i-1], ['+', '-', '*', '/', ':', '^', '(']))) {
            $pos = $i;
            break;
        }
    }

    if ($pos > 0) {
        $left  = calculate(substr($val, 0, $pos));
        $right = calculate(substr($val, $pos + 1));
        if (is_string($left) || is_string($right)) return 'Ошибка в операндах';
        
        return $val[$pos] === '+' ? $left + $right : $left - $right;
    }

    
    $pos = -1;
    for ($i = $len - 1; $i >= 0; $i--) {
        if (in_array($val[$i], ['*', '/', ':'])) {
            $pos = $i;
            break;
        }
    }
    if ($pos > 0) {
        $left  = calculate(substr($val, 0, $pos));
        $right = calculate(substr($val, $pos + 1));
        if (is_string($left) || is_string($right)) return 'Ошибка в операндах';
        
        if ($val[$pos] === '/' || $val[$pos] === ':') {
            if ($right == 0) return 'Деление на ноль';
            return $left / $right;
        }
        return $left * $right;
    }

    
    $pos = -1;
    for ($i = 0; $i < $len; $i++) {
        if ($val[$i] === '^') {
            $pos = $i;
            break;
        }
    }
    if ($pos > 0) {
        $left  = calculate(substr($val, 0, $pos));
        $right = calculate(substr($val, $pos + 1));
        if (is_string($left) || is_string($right)) return 'Ошибка в операндах';
        return pow($left, $right);
    }

    
    if (substr($val, -1) === '!') {
        $arg = calculate(substr($val, 0, -1));
        if (is_string($arg) || !is_numeric($arg) || $arg < 0 || floor($arg) != $arg) {
            return 'Ошибка факториала';
        }
        $f = 1;
        for ($i = 2; $i <= $arg; $i++) $f *= $i;
        return $f;
    }

    return 'Ошибка выражения';
}

$res = '';
if (isset($_POST['val']) && $_POST['iteration'] + 1 == $_SESSION['iteration']) {
    $input = str_replace(' ', '', $_POST['val']);
    $res = calculate($input);
    $_SESSION['history'][] = $_POST['val'] . ' = ' . $res;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles.css">
    <title>Лабораторная №1</title>
</head>
<body>
    <header>
        <nav id="nav-bar">
            <ul>
                <li>
                    <img id="nav-bar-logo" src="images/mospolytech-logo-black.svg"/>
                </li>
                <li>
                    <h1>Домашняя работа: Hello, World!</h1>
                </li>
            </ul>
        </nav>
    </header>
    <main>
        <?php if($res !== '') echo '<h3>Результат: '.$res.'</h3>'; ?>
        
        <form method='POST'>
            <div style='margin-bottom:10px'>Поддержка: ^ sqrt() ln() log() ! pi e отрицательные числа</div>
            <input type='text' id='val' name='val' required placeholder='Например: -2^3+sqrt(16)+ln(e)+5!'>
            
            <div style='display:grid;grid-template-columns:repeat(5,1fr);gap:5px;margin-top:10px'>
                <button type='button' onclick="add('7')">7</button>
                <button type='button' onclick="add('8')">8</button>
                <button type='button' onclick="add('9')">9</button>
                <button type='button' onclick="add('/')">/</button>
                <button type='button' onclick="add('sqrt(')">√</button>
                
                <button type='button' onclick="add('4')">4</button>
                <button type='button' onclick="add('5')">5</button>
                <button type='button' onclick="add('6')">6</button>
                <button type='button' onclick="add('*')">*</button>
                <button type='button' onclick="add('^')">^</button>
                
                <button type='button' onclick="add('1')">1</button>
                <button type='button' onclick="add('2')">2</button>
                <button type='button' onclick="add('3')">3</button>
                <button type='button' onclick="add('-')">-</button>
                <button type='button' onclick="add('ln(')">ln</button>
                
                <button type='button' onclick="add('0')">0</button>
                <button type='button' onclick="add('.')">.</button>
                <button type='button' onclick="add('+')">+</button>
                <button type='button' onclick="add('log(')">log</button>
                <button type='button' onclick="add('!')">!</button>
                
                <button type='button' onclick="add('(')">(</button>
                <button type='button' onclick="add(')')">)</button>
                <button type='button' onclick="add('pi')">π</button>
                <button type='button' onclick="add('e')">e</button>
                <button type='button' onclick="clr()">C</button>
            </div>
            
            <input type='hidden' name='iteration' value='<?=$_SESSION['iteration']?>'>
            <button type='submit'>Вычислить</button>
        </form>

        <div class='history'>
            <h4>История вычислений</h4>
            <?php 
            
            foreach($_SESSION['history'] as $item) {
                echo $item . '<br>';
            }
            ?>
        </div>
    </main>
    <script>
        function add(v) 
        { 
            document.getElementById('val').value += v; 
        }
        function clr() { 
            document.getElementById('val').value = ''; 
        }
    </script>
    <footer>
        <div class="footer">
            <h2>Создать веб-страницу с динамическим контентом. Загрузить код в удаленный репозиторий.</h2>
            <p>251-321 Нажесткин Сергей Алексеевич</p>
            <div class="footer-sections">
                <div class="footer-section">
                    <p>Тема 1. Ознакомление. Настройка окружения.</p>
                    <a href="/Lab1/index.php">2.1.Домашняя работа: Hello, World!</a>
                    <a href="/Lab2/page1.php">4.1. Домашняя работа: Feedback Form.</a>
                </div>
                <div class="footer-section">
                    <p>Тема 2.Язык программирования PHP.</p>
                    <a href="/Lab3/index.php">1.2. Домашняя работа: Solve the equation.</a>
                    <a href="/Lab4/index.php">2.2. Домашняя работа: Calculator.</a>
                    <a href="#">5.1.Домашняя работа: "Notebook".</a>
                </div>
                <div class="footer-section">
                    <p>Тема 3. Framework на языке PHP.</p>
                    <a href="#">1.1. Домашняя работа.</a>
                    <a href="#">2.1.Домашняя работа с роутингом.</a>
                    <a href="#">2.2. Домашняя работа с представлением.</a>
                    <a href="#">3.1.Домашняя работа.</a>
                    <a href="#">4.1. Домашняя работа.</a>
                    <a href="#">6. Итоговая работа.</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>