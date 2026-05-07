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
                    <a href="page2.php">Страница 2</a>
                </li>
            </ul>
        </nav>
    </header>
    <main>
        <form id="form" method="post" action="https://httpbin.org/post">
            <h2>Форма обратной связи</h2>
            <label for="name">
                <input id="name" name="name" placeholder="Имя пользователя" required/>
            </label>
            <label for="email">
                <input type="email" id="email" name="email" placeholder="E-mail" required/>
            </label>
            <label for="type">
                <select id="type" name="type" required>
                    <option value="" disabled selected hidden>Тип обращения</option>
                    <option value="Жалоба">Жалоба</option>
                    <option value="Предложение">Предложение</option>
                    <option value="Благодарность">Благодарность</option>
                </select>
            </label>
            <label for="description">
                <textarea id="description" name="description" placeholder="Текст обращения" required></textarea>
            </label>
            <fieldset>
                <legend>
                    Тип ответа
                </legend>
                <input type="checkbox" name="response-type" value="sms">Смс</label>
                <input type="checkbox" name="response-type" value="email">E-mail</label>
            </fieldset>
            <input type="submit" value="Отправить">
        </form>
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
</body>
</html>