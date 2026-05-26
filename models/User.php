<?php

require_once __DIR__ . '/Model.php';

class User extends Model
{
    public function findByEmail(string $email)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (PDOException $e) {
            return false;
        }
    }
    
    public function findById(int $id)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (PDOException $e) {
            return false;
        }
    }
    
    public function findByName(string $name)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE name = :name");
            $stmt->execute(['name' => $name]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (PDOException $e) {
            return false;
        }
    }

    public function createUser(string $name, string $email, string $password_hash) : bool
    {
        try {
            $request = "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)";
            $stmt = $this->pdo->prepare($request);
            return $stmt->execute([
                'name' => $name, 
                'email' => $email, 
                'password_hash' => $password_hash
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function updateUser(int $id, string $name, string $email) : bool
    {
        try {
        $stmt = $this->pdo->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
        return $stmt->execute(['id' => $id, 'name' => $name, 'email' => $email]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteUser(int $id) : bool
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}