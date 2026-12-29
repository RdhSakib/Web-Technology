
<?php
require_once "config/database.php";

class Course {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT courses.*, users.name AS instructor
             FROM courses
             LEFT JOIN users ON courses.instructor_id=users.id
             WHERE courses.status='approved'
             ORDER BY courses.id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare(
            "SELECT courses.*, users.name AS instructor
             FROM courses
             LEFT JOIN users ON courses.instructor_id=users.id
             WHERE courses.id=?"
        );

        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($title, $description, $category, $instructor) {
        $stmt = $this->conn->prepare(
            "INSERT INTO courses(title,description,category,instructor_id)
             VALUES(?,?,?,?)"
        );

        return $stmt->execute([
            $title, $description, $category, $instructor
        ]);
    }

    public function update($id, $title, $description, $category) {
        $stmt = $this->conn->prepare(
            "UPDATE courses SET title=?,description=?,category=?
             WHERE id=?"
        );

        return $stmt->execute([
            $title, $description, $category, $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM courses WHERE id=?"
        );

        return $stmt->execute([$id]);
    }

    public function getInstructorCourses($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM courses WHERE instructor_id=?"
        );

        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
