<?php

require_once __DIR__ . "/../config/Database.php";

class AssignmentModel extends Database
{
    public function getStudents(): array
    {
        $query = "SELECT id, name FROM students ORDER BY name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTeachers(): array
    {
        $query = "SELECT id, name FROM teachers ORDER BY name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAssignments(): array
    {
        $query = "SELECT
                    st.student_id,
                    st.teacher_id,
                    s.name AS student_name,
                    s.grade,
                    t.name AS teacher_name,
                    t.subject
                FROM student_teacher st
                JOIN students s ON st.student_id = s.id
                JOIN teachers t ON st.teacher_id = t.id
                ORDER BY st.student_id DESC, st.teacher_id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function assign(int $student_id, int $teacher_id): string
    {
        if ($student_id <= 0 || $teacher_id <= 0) {
            return "Student və teacher seçilməlidir";
        }

        $check = $this->conn->prepare(
            "SELECT 1 FROM student_teacher WHERE student_id = ? AND teacher_id = ?"
        );

        $check->bind_param("ii", $student_id, $teacher_id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            return "This teacher is already assigned to this student";
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO student_teacher (student_id, teacher_id) VALUES (?, ?)"
        );

        $stmt->bind_param("ii", $student_id, $teacher_id);

        if ($stmt->execute()) {
            return "Teacher assigned successfully";
        }

        return "Error: " . $this->conn->error;
    }

    public function getCount(): int
    {
        $query = "SELECT COUNT(*) AS total FROM student_teacher";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return (int)$row['total'];
    }
}