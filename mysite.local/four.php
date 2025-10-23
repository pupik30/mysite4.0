<?php
session_start();

// Проверка на наличие куки
if (isset($_COOKIE['user_key'])) {
    echo '<h2>Вы вошли в систему</h2>';
    echo '<a href="logout.php">Выход</a>';
} else {
    // Это суперглобальный массив, который содержит информацию о методе HTTP-запроса, использованном для доступа к текущей странице. Он может принимать значения GET, POST, и другие.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = isset($_POST['login']) ? $_POST['login'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : ''; //?? Вернутзначение слева если оно не Нулл, а если нулл то справа


        if ($login === 'user' && $password === 'password') {
            // cookieеее
            setcookie('user_key', 'your_special_key', time() + 3600, "/"); // 1 час хранения
            header('Location: index.php'); // Перенаправляем index.php
            exit();
        } else {
            echo '<p style="color:red;">Неверные данные ((</p>';
        }
    }
    ?>
<!--         -->
<!--<body>-->
<!--//Создание формы-->
<!--    <form method="POST">-->
<!--        <label for="login">Логин:</label>-->
<!--        <input type="text" id="login" name="login" required><br>-->
<!---->
<!--        <label for="password">Пароль:</label>-->
<!--        <input type="password" id="password" name="password" required><br>-->
<!---->
<!--        <button type="submit">Войти</button>-->
<!--    </form>-->
<!--</body>-->
<!---->
<?php
//
//// Получаем IP-адрес посетителя
//$ipaddress = $_SERVER['REMOTE_ADDR'];
//
//if (!isset($_SESSION['user_ip'])) {
//$_SESSION['user_ip'] = $ipaddress;
//
//$page = "http://{$_SERVER['HTTP_HOST']}{$_SERVER['PHP_SELF']}";
//
//
//
//// Предполагаем, что переменные $db, $date уже определены
//// $db - соединение с базой данных
//// $date - текущая дата в формате "YYYY-MM-DD"
//
//// Проверяем, есть ли запись для текущей даты
//$res = mysqli_query($_SERVER, "SELECT `hosts`, `views` FROM `visits` WHERE `date`='$2025-10-15'");
//$row = mysqli_fetch_assoc($res);
//
//// Если записи нет, создаем новую
//if (!$row) {
//    $views = 1;
//    $hosts = 1;
//    mysqli_query($_SERVER, "INSERT INTO `visits` (`date`, `views`, `hosts`) VALUES ('$2025-10-15', '$views', '$hosts')");
//} else {
//    // Если запись есть, увеличиваем просмотры
//    $views = $row['views'] + 1;
//
//    ?><!-- -->
