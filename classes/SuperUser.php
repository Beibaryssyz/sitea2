<?
interface IAuthorizeUser
{
    public function auth($login, $password);
}
class SuperUser extends User implements ISuperUser, IAuthorizeUser
{
    public $role;
    public static $count = 0;
    public function __construct($name, $login, $password, $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
        SuperUser::$count++;
    }
    public function showInfo()
    {
        echo 'Имя: ' . $this->name . '<br>';
        echo 'Логин: ' . $this->login . '<br>';
        echo 'Роль: ' . $this->role . '<br><br>';
    }
    public function getInfo()
    {
        return [
            'name' => $this->name,
            'login' => $this->login,
            'password' => $this->password,
            'role' => $this->role
        ];
    }
    public function auth($login, $password)
    {
        if ($this->login == $login && $this->password == $password) {
            return true;
        } else {
            return false;
        }
    }
}