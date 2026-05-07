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
                    <h1>Домашняя работа: Hello, World!<h1>
                </li>
            </ul>
        </nav>
    </header>
    <main>
        <?php
        function parseAndDisplay($expression) {
            $opeartion = null;
            $firstOperand = null;
            $secondOperand = null;
            $result = null;
            $strLen = strlen($expression);
            $index = 0;
            $numLen = 0;
            for (; $index < $strLen; $index++) {
                $char = $expression[$index];
                if ($char >= '0' && $char <= '9') {
                    $numLen++;
                }
                else switch($char) {
                    case '+':
                    case '-':
                    case '/':
                    case '*':
                        $opeartion = $char;
                    default:
                        if ($numLen > 0) {
                            $tempString = substr($expression, $index - $numLen, $numLen);
                            if ($firstOperand == null) {
                                $firstOperand = (int)$tempString;
                            }
                            else if ($secondOperand == null) {
                                $secondOperand = (int)$tempString;
                            }
                            else {
                                $result = (int)$tempString;
                            }
                            $numLen = 0;
                        }

                        if (ctype_alpha($char)) {
                            if ($firstOperand == null) {
                                $firstOperand = $char;
                            }
                            else {
                                $secondOperand = $char;
                            }
                        }
                        break;
                }
            }

            if ($numLen > 0) {
                $tempString = substr($expression, $index - $numLen, $numLen);
                $result = (int)$tempString;
            }

            $foundValue;

            switch ($opeartion) {
                case '+':
                $foundValue = is_numeric($firstOperand) ? $result - $firstOperand : $result - $secondOperand;
                break;
                case '-':
                $foundValue = is_numeric($firstOperand) ? $firstOperand - $result : $secondOperand + $result;
                break;
                case '/':
                $foundValue = is_numeric($firstOperand) ? $firstOperand / $result : $secondOperand * $result;
                break;
                case '*':
                $foundValue = is_numeric($firstOperand) ? $result / $firstOperand : $result / $secondOperand;
                break;
            }

            echo "$firstOperand $opeartion $secondOperand = $result; Found value = $foundValue";
        }

        $pattern = "/(X|\d*)\s*(\+|-|\*|\/)\s*(X|\d*)\s*=\s*(\d*)/";
        $expression = "10 + X = 33";
        $matches = [];

        if (preg_match($pattern, $expression, $matches)) {
            $firstOperand = $matches[1];
            $secondOperand = $matches[3];
            $opeartion = $matches[2];
            $result = $matches[4];
            $foundValue;

            switch ($opeartion) {
                case '+':
                $foundValue = is_numeric($firstOperand) ? (int)$result - (int)$firstOperand : (int)$result - (int)$secondOperand;
                break;
                case '-':
                $foundValue = is_numeric($firstOperand) ? (int)$firstOperand - (int)$result : (int)$secondOperand + (int)$result;
                break;
                case '/':
                $foundValue = is_numeric($firstOperand) ? (int)$firstOperand / (int)$result : (int)$secondOperand * (int)$result;
                break;
                case '*':
                $foundValue = is_numeric($firstOperand) ? (int)$result / (int)$firstOperand : (int)$result / (int)$secondOperand;
                break;
            }
            
            echo "$firstOperand $opeartion $secondOperand = $result; Found value = $foundValue";
        }
        else {
            echo "Error";
        }
    ?>
    </main>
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