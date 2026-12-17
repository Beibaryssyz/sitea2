<?
class User extends UserAbstract
{
    public $name;
    public $login;
    public $password;
    public static $count = 0;
    public function __construct($name, $login, $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;
        if (get_class($this) == 'User') {
            User::$count++;
        }
    }
    public function showInfo()
    {
        echo 'Имя: ' . $this->name . '<br>';
        echo 'Логин: ' . $this->login . '<br><br>';
    }
    public function __destruct()
    {
        echo 'Пользователь ' . $this->login . ' удален<br>';
    }
}