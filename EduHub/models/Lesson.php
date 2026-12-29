
<?php
require_once "config/database.php";

class Lesson {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getByCourse($course) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM lessons WHERE course_id=? ORDER BY id"
        );

        $stmt->execute([$course]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($course, $title, $content, $video) {
        $stmt = $this->conn->prepare(
            "INSERT INTO lessons(course_id,title,content,video_url)
             VALUES(?,?,?,?)"
        );

        return $stmt->execute([
            $course, $title, $content, $video
        ]);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM lessons WHERE id=?"
        );

        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $title, $content, $video) {
        $stmt = $this->conn->prepare(
            "UPDATE lessons
             SET title=?, content=?, video_url=?
             WHERE id=?"
        );

        return $stmt->execute([$title, $content, $video, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM lessons WHERE id=?"
        );

        return $stmt->execute([$id]);
    }
}
?>
