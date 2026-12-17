<?php
/* Основные настройки */
define('DB_HOST', 'MySQL-8.4');
define('DB_LOGIN', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'gbook');
$db = mysqli_connect(DB_HOST, DB_LOGIN, DB_PASSWORD, DB_NAME, 3306);

if (!$db) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}
mysqli_set_charset($db, 'utf8mb4');
/* Основные настройки */

/* Сохранение записи в БД */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim(strip_tags($_POST['name']));
    $email = trim(strip_tags($_POST['email']));
    $msg = trim(strip_tags($_POST['msg']));
    $sql = "insert into msgs (name, email, msg)
            values ('$name', '$email', '$msg')";

    if (mysqli_query($db, $sql)) {
        echo 'Запись добавлена';
    } else {
        echo 'Ошибка добавления записи';
    }
}
/* Сохранение записи в БД */

/* Удаление записи из БД */
if (isset($_GET['del'])) {
    $del = (int)$_GET['del'];
    if ($del > 0) {
        $stmt = mysqli_prepare($db, "delete from msgs where id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'i', $del);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}
/* Удаление записи из БД */
?>
<h3>Оставьте запись в нашей Гостевой книге</h3>

<form method="post" action="<?= $_SERVER['REQUEST_URI']?>">
Имя: <br /><input type="text" name="name" /><br />
Email: <br /><input type="text" name="email" /><br />
Сообщение: <br /><textarea name="msg"></textarea><br />

<br />

<input type="submit" value="Отправить" />

</form>
<?php
/* Вывод записей из БД */
$sql = "select id, name, email, msg,
        UNIX_TIMESTAMP(datetime) as dt
        from msgs
        order by id desc";
$result = mysqli_query($db, $sql);
if ($result) {
    $count = mysqli_num_rows($result);
    echo '<p>Всего записей в гостевой книге: ' . $count . '</p>';
    while ($row = mysqli_fetch_assoc($result)) {
        $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8');
        $msg = nl2br(htmlspecialchars((string)$row['msg'], ENT_QUOTES, 'UTF-8'));
        $date = date('d-m-Y', (int)$row['dt']) . ' в ' . date('H:i', (int)$row['dt']);

        echo '<p>';
        echo '<a href="mailto:' . $email . '">' . $name . '</a> ';
        echo $date . ' написал<br />';
        echo $msg;
        echo '</p>';
        echo '<p align="right">';
        echo '<a href="index.php?id=gbook&del=' . (int)$row['id'] . '">Удалить</a>';
        echo '</p>';
    }
    mysqli_free_result($result);
}
mysqli_close($db);
/* Вывод записей из БД */
?>