<?php
// All SQL about posts and registrations
class Post
{
    private $pdo;

    // Used by every SELECT: the post + author name + number of registrations
    private $select = "SELECT posts.*, users.name AS author,
        (SELECT COUNT(*) FROM registrations WHERE post_id = posts.id AND status <> 'Rejected') AS taken,
        (SELECT COUNT(*) FROM registrations WHERE post_id = posts.id AND status = 'Pending') AS pending
        FROM posts JOIN users ON users.id = posts.user_id ";

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    private function run($sql, $values = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt;
    }

    // ---------- Posts ----------

    public function find($id)
    {
        return $this->run($this->select . "WHERE posts.id = ?", [$id])->fetch();
    }

    public function all()
    {
        return $this->run($this->select . "ORDER BY posts.id DESC")->fetchAll();
    }

    public function byUser($userId)
    {
        return $this->run($this->select . "WHERE user_id = ? ORDER BY posts.id DESC", [$userId])->fetchAll();
    }

    // Visible posts only. "" for $type means all types.
    public function search($text, $type)
    {
        $like = "%" . $text . "%";
        $sql = $this->select . "WHERE posts.status = 'Visible' AND (title LIKE ? OR body LIKE ?)
                                AND (type = ? OR ? = '') ORDER BY posts.id DESC";
        return $this->run($sql, [$like, $like, $type, $type])->fetchAll();
    }

    // $p is the checked array from PostController->save()
    public function create($userId, $p)
    {
        $sql = "INSERT INTO posts (user_id, type, title, body, date, seats, place, category, company, link, file)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->run($sql, [$userId, $p["type"], $p["title"], $p["body"], $p["date"], $p["seats"], $p["place"], $p["category"], $p["company"], $p["link"], $p["file"]]);
    }

    public function update($id, $p)
    {
        $sql = "UPDATE posts SET type = ?, title = ?, body = ?, date = ?, seats = ?, place = ?, category = ?, company = ?, link = ?, file = ? WHERE id = ?";
        $this->run($sql, [$p["type"], $p["title"], $p["body"], $p["date"], $p["seats"], $p["place"], $p["category"], $p["company"], $p["link"], $p["file"], $id]);
    }

    public function setStatus($id, $status)
    {
        $this->run("UPDATE posts SET status = ? WHERE id = ?", [$status, $id]);
    }

    public function delete($id)
    {
        $this->run("DELETE FROM posts WHERE id = ?", [$id]);
    }

    // ---------- Registrations ----------

    public function register($postId, $studentId, $note)
    {
        $this->run("INSERT INTO registrations (post_id, student_id, note) VALUES (?, ?, ?)", [$postId, $studentId, $note]);
    }

    public function myRegistration($postId, $studentId)
    {
        return $this->run("SELECT * FROM registrations WHERE post_id = ? AND student_id = ?", [$postId, $studentId])->fetch();
    }

    // For the student's list
    public function registrationsOfStudent($studentId)
    {
        $sql = "SELECT registrations.*, posts.title, posts.type, posts.date FROM registrations
                JOIN posts ON posts.id = post_id WHERE student_id = ? ORDER BY registrations.id DESC";
        return $this->run($sql, [$studentId])->fetchAll();
    }

    // For the mentor or NGO that owns the post
    public function registrationsOfPost($postId)
    {
        $sql = "SELECT registrations.*, users.name FROM registrations
                JOIN users ON users.id = student_id WHERE post_id = ? ORDER BY registrations.id";
        return $this->run($sql, [$postId])->fetchAll();
    }

    // Changes the status only if the post belongs to $ownerId
    public function setRegistrationStatus($id, $status, $ownerId)
    {
        $sql = "UPDATE registrations SET status = ? WHERE id = ? AND post_id IN (SELECT id FROM posts WHERE user_id = ?)";
        $this->run($sql, [$status, $id, $ownerId]);
    }

    public function cancelRegistration($id, $studentId)
    {
        $this->run("DELETE FROM registrations WHERE id = ? AND student_id = ? AND status <> 'Rejected'", [$id, $studentId]);
    }
}
