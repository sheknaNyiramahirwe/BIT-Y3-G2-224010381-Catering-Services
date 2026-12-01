<?php
class User extends CateringModel
{
    public function findByEmail($email)
    {
        return $this->fetchOne('SELECT user_id, username, email, password_hash, role FROM users WHERE email = ? LIMIT 1', [$email]);
    }

    public function authenticate($email, $password)
    {
        if (!is_string($email) || !is_string($password)) {
            return null;
        }

        $user = $this->findByEmail(trim($email));
        if (!$user) {
            return null;
        }

        $storedPassword = $user['password_hash'];
        if (!password_verify($password, $storedPassword)) {
            return null;
        }
        if (password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
            $this->replacePasswordHash($user['user_id'], $storedPassword, $password);
        }

        unset($user['password_hash']);
        return $user;
    }

    private function replacePasswordHash($userId, $oldPassword, $newPassword)
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET password_hash = ? WHERE user_id = ? AND password_hash = ?'
        );
        $statement->execute([
            password_hash($newPassword, PASSWORD_DEFAULT),
            $userId,
            $oldPassword,
        ]);

        if ($statement->rowCount() !== 1) {
            throw new RuntimeException('The password could not be securely updated. Please try again.');
        }
    }

    public function all()
    {
        return $this->fetchAll('SELECT user_id, username, email, role, created_at FROM users ORDER BY created_at DESC');
    }

    public function find($id)
    {
        return $this->fetchOne('SELECT user_id, username, email, role FROM users WHERE user_id = ?', [$id]);
    }
}
