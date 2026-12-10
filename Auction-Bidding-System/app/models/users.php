<?php
declare(strict_types=1);

class Users
{
    public function __construct(private PDO $database) {}

    public function create(array $user): int
    {
        $statement = $this->database->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)');
        $statement->execute(['username' => $user['username'], 'email' => $user['email'], 'password_hash' => $user['password_hash'], 'role' => $user['role']]);
        return (int) $this->database->lastInsertId();
    }

    public function updateById(int $userId, array $user): bool
    {
        $statement = $this->database->prepare('UPDATE users SET username = :username, email = :email, password_hash = :password_hash, role = :role WHERE user_id = :user_id');
        return $statement->execute(['username' => $user['username'], 'email' => $user['email'], 'password_hash' => $user['password_hash'], 'role' => $user['role'], 'user_id' => $userId]);
    }

    public function getEmailAndPasswordById(int $userId): array|false
    {
        $statement = $this->database->prepare('SELECT email, password_hash FROM users WHERE user_id = :user_id');
        $statement->execute(['user_id' => $userId]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function getByEmail(string $email): array|false
    {
        $statement = $this->database->prepare('SELECT user_id, username, email, role FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => trim($email)]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteById(int $userId): bool
    {
        $statement = $this->database->prepare('DELETE FROM users WHERE user_id = :user_id');
        return $statement->execute(['user_id' => $userId]);
    }
}
