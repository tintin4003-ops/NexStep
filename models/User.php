<?php
// All SQL about users, connections and warnings
class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Prepared statement: the values are never part of the SQL text
    private function run($sql, $values = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt;
    }

    // ---------- Users ----------

    public function find($id)
    {
        return $this->run("SELECT * FROM users WHERE id = ?", [$id])->fetch();
    }

    public function findByEmail($email)
    {
        return $this->run("SELECT * FROM users WHERE email = ?", [$email])->fetch();
    }

    // "" for $role means all roles. Admins are never listed.
    public function search($text, $role)
    {
        $like = "%" . $text . "%";
        $sql = "SELECT * FROM users WHERE role <> 'admin'
                AND (name LIKE ? OR email LIKE ? OR skills LIKE ? OR univ LIKE ?)
                AND (role = ? OR ? = '') ORDER BY name";
        return $this->run($sql, [$like, $like, $like, $like, $role, $role])->fetchAll();
    }

    public function create($name, $email, $password, $role)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->run("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)", [$name, $email, $hash, $role]);
    }

    public function update($id, $name, $email, $univ, $loc, $skills, $web, $bio)
    {
        $sql = "UPDATE users SET name = ?, email = ?, univ = ?, loc = ?, skills = ?, web = ?, bio = ? WHERE id = ?";
        $this->run($sql, [$name, $email, $univ, $loc, $skills, $web, $bio, $id]);
    }

    public function setPassword($id, $password)
    {
        $this->run("UPDATE users SET password = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function setStatus($id, $status)
    {
        $this->run("UPDATE users SET status = ? WHERE id = ? AND role <> 'admin'", [$status, $id]);
    }

    public function delete($id)
    {
        $this->run("DELETE FROM users WHERE id = ? AND role <> 'admin'", [$id]);
    }

    // ---------- Connections ----------

    public function connections($id)
    {
        $sql = "SELECT users.*, connections.id AS connection_id FROM connections
                JOIN users ON users.id = IF(sender_id = ?, receiver_id, sender_id)
                WHERE (sender_id = ? OR receiver_id = ?) AND connections.status = 'Accepted'";
        return $this->run($sql, [$id, $id, $id])->fetchAll();
    }

    // Requests that other people sent to this user
    public function requests($id)
    {
        $sql = "SELECT users.*, connections.id AS connection_id FROM connections
                JOIN users ON users.id = sender_id
                WHERE receiver_id = ? AND connections.status = 'Pending'";
        return $this->run($sql, [$id])->fetchAll();
    }

    public function findConnection($a, $b)
    {
        $sql = "SELECT * FROM connections WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)";
        return $this->run($sql, [$a, $b, $b, $a])->fetch();
    }

    public function connect($senderId, $receiverId)
    {
        $this->run("INSERT INTO connections (sender_id, receiver_id) VALUES (?, ?)", [$senderId, $receiverId]);
    }

    public function acceptConnection($id, $userId)
    {
        $this->run("UPDATE connections SET status = 'Accepted' WHERE id = ? AND receiver_id = ?", [$id, $userId]);
    }

    public function removeConnection($id, $userId)
    {
        $this->run("DELETE FROM connections WHERE id = ? AND (sender_id = ? OR receiver_id = ?)", [$id, $userId, $userId]);
    }

    // ---------- Warnings ----------

    public function allWarnings()
    {
        $sql = "SELECT warnings.*, users.name FROM warnings JOIN users ON users.id = user_id ORDER BY warnings.id DESC";
        return $this->run($sql)->fetchAll();
    }

    public function warnings($userId)
    {
        return $this->run("SELECT * FROM warnings WHERE user_id = ? ORDER BY id DESC", [$userId])->fetchAll();
    }

    public function addWarning($userId, $message)
    {
        $this->run("INSERT INTO warnings (user_id, message) VALUES (?, ?)", [$userId, $message]);
    }

    public function deleteWarning($id)
    {
        $this->run("DELETE FROM warnings WHERE id = ?", [$id]);
    }
}
