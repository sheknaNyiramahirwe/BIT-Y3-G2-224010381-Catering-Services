<?php
class AuthController
{
    private $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new User($pdo);
    }

    public function authenticate($email, $password)
    {
        return $this->users->authenticate($email, $password);
    }

    public function users()
    {
        return $this->users->all();
    }

    public function user($id)
    {
        return $this->users->find($id);
    }
}
