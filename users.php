<?
spl_autoload_register(function ($className) {
    require_once __DIR__ . '/classes/' . $className . '.php';
});

$user1 = new User('Сыздык Бейбарыс', 'beibarys', '12345');
$user2 = new User('Амер Ахметов', 'amer', '676767');
$user3 = new User('Елеман Ахметов', 'eleman', '54321');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();
$user = new SuperUser('Дамир Орзалы', 'admin', 'admin67', 'Администратор');
$user->showInfo();

echo '<h3>Информация о суперпользователе:</h3>';
echo '<pre>';
print_r($user->getInfo());
echo '</pre>';
echo '<h3>Проверка авторизации:</h3>';
print_r($user->auth('admin', 'admin67'));

echo '<h3>Количество пользователей:</h3>';
echo 'Всего обычных пользователей: ' . User::$count . '<br>';
echo 'Всего суперпользователей: ' . SuperUser::$count . '<br>';
?>