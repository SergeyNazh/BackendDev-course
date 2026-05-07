<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles.css">
    <title>Лабораторная №2</title>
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
                <li>
                    <a href="page1.php">Страница 1</a>
                </li>
            </ul>
        </nav>
    </header>
    <main>
        <?php
            $url = "http://www.example.com";
            $headers = get_headers($url);
            $headersString = "";

            foreach ($headers as $header) {
                $headersString .= $header . ";\n";
            }

            echo "<textarea id=\"headers-area\">$headersString</textarea>"
        ?>
    </main>
    <footer>
        <div class="footer">
            <h2>Собрать сайт из двух страниц.</h2>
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
    <script>
        const headersArea = document.getElementById("headers-area");

        function resizeOnInput() {
            headersArea.style.height = "";
            headersArea.style.height = `${headersArea.scrollHeight}px`;
            headersArea.style.overflow = "hidden";
        }

        headersArea.addEventListener("input", resizeOnInput);
        resizeOnInput();
    </script>
</body>
</html>