<?php

date_default_timezone_set("Asia/Dhaka");

try {
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$pdo->exec("CREATE DATABASE IF NOT EXISTS nexstep_db CHARACTER SET utf8mb4");
$pdo->exec("USE nexstep_db");


$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','org','mentor','admin') NOT NULL,
    univ VARCHAR(100) NOT NULL DEFAULT '',
    loc VARCHAR(100) NOT NULL DEFAULT '',
    skills VARCHAR(200) NOT NULL DEFAULT '',
    web VARCHAR(200) NOT NULL DEFAULT '',
    bio VARCHAR(1000) NOT NULL DEFAULT '',
    status ENUM('Active','Suspended') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(30) NOT NULL,
    title VARCHAR(100) NOT NULL,
    body VARCHAR(2000) NOT NULL,
    date DATETIME NULL,
    seats INT NULL,
    place VARCHAR(200) NOT NULL DEFAULT '',
    category VARCHAR(100) NOT NULL DEFAULT '',
    company VARCHAR(100) NOT NULL DEFAULT '',
    link VARCHAR(200) NOT NULL DEFAULT '',
    file VARCHAR(100) NOT NULL DEFAULT '',
    status ENUM('Visible','Hidden') NOT NULL DEFAULT 'Visible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    student_id INT NOT NULL,
    note VARCHAR(200) NOT NULL DEFAULT '',
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    UNIQUE (post_id, student_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS connections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    status ENUM('Pending','Accepted') NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS warnings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");


if ($pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() == 0) {

    $hash = password_hash("Web@1234", PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, univ, loc, skills, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(["Mahi Muqtadir", "mahi@gmail.com", $hash, "student", "AIUB", "Dhaka, Bangladesh", "PHP, JavaScript, MySQL", "Third-year CSE student who loves building web apps."]);
    $stmt->execute(["Green Bangladesh Foundation", "anabil@gmail.com", $hash, "org", "", "Dhaka, Bangladesh", "", "We plant trees and bring clean water to villages."]);
    $stmt->execute(["Shafin Ahmed", "shafin@gmail.com", $hash, "mentor", "AIUB", "Dhaka, Bangladesh", "Web, Career Coaching", "Happy to help students with their first jobs."]);
    $stmt->execute(["Anika Hossain Raisa", "anika@gmail.com", $hash, "admin", "", "Dhaka, Bangladesh", "", ""]);

    $date1 = date("Y-m-d", strtotime("+20 days")) . " 10:00";
    $date2 = date("Y-m-d", strtotime("+30 days")) . " 15:00";
    $stmt = $pdo->prepare("INSERT INTO posts (user_id, type, title, body, date, seats, place, company, link) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([2, "Volunteer", "Tree Plantation Drive", "Plant 500 saplings along the lake. Lunch provided.", $date1, 40, "Hatirjheel, Dhaka", "", ""]);
    $stmt->execute([2, "Seminar", "Clean Water Awareness Seminar", "How NGOs and students can bring safe water to villages.", $date2, null, "AIUB Auditorium", "", ""]);
    $stmt->execute([3, "Workshop", "Build Your First PHP + MySQL App", "A two-hour hands-on workshop. Bring a laptop.", $date2, 30, "Online (Google Meet)", "", ""]);
    $stmt->execute([3, "Internship / Job", "Junior Web Developer Internship", "3-month paid internship for final-year students.", null, null, "", "Tech Corp", "https://example.com/apply"]);
    $stmt->execute([3, "Career Tip", "5 Things Before Your First Interview", "Research the company and practise your answers aloud.", null, null, "", "", ""]);
}

echo "<h2>Setup complete</h2>Password for every demo account: <b>Web@1234</b><br><br>";
echo "Student: mahi@gmail.com<br>NGO: anabil@gmail.com<br>Mentor: shafin@gmail.com<br>Admin: anika@gmail.com<br><br>";
echo "<a href='index.php'>Open NexStep</a>";
