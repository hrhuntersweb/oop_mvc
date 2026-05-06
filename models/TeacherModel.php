<?php

require_once __DIR__ . "/../config/Database.php";

class TeacherModel extends Database
{
    public function create(array $data): string
    {
        $query = "INSERT INTO teachers (name, subject) VALUES (?, ?)";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return "Error: " . $this->conn->error;
        }

        $stmt->bind_param(
            "ss",
            $data['name'],
            $data['subject']
        );

        if (!$stmt->execute()) {
            return "Error: " . $stmt->error;
        }

        return "New teacher created successfully";
    }

    public function read(): array
    {
        $query = "SELECT 
                    teachers.id,
                    teachers.name,
                    teachers.subject,
                    GROUP_CONCAT(students.name SEPARATOR ', ') AS student_names
                FROM teachers
                LEFT JOIN student_teacher 
                    ON teachers.id = student_teacher.teacher_id
                LEFT JOIN students 
                    ON student_teacher.student_id = students.id
                GROUP BY teachers.id, teachers.name, teachers.subject";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return [];
        }

        if (!$stmt->execute()) {
            return [];
        }

        $result = $stmt->get_result();

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function readFrontEnd(): array
    {
        $query = "SELECT 
                    teachers.id,
                    teachers.name,
                    teachers.subject,
                    COUNT(student_teacher.student_id) AS student_count
                FROM teachers
                LEFT JOIN student_teacher 
                    ON teachers.id = student_teacher.teacher_id
                GROUP BY teachers.id, teachers.name, teachers.subject";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return [];
        }

        if (!$stmt->execute()) {
            return [];
        }

        $result = $stmt->get_result();

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTeacherDetail(int $id): ?array
    {
        $query = "SELECT 
                    teachers.id,
                    teachers.name,
                    teachers.subject,
                    COUNT(student_teacher.student_id) AS total_students
                FROM teachers
                LEFT JOIN student_teacher 
                    ON teachers.id = student_teacher.teacher_id
                WHERE teachers.id = ?
                GROUP BY teachers.id, teachers.name, teachers.subject";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            return null;
        }

        $result = $stmt->get_result();

        if (!$result) {
            return null;
        }

        $teacher = $result->fetch_assoc();

        return $teacher ?: null;
    }

    public function getAssignedTeachers(int $id): array
    {
        $query = "SELECT 
                    teachers.id,
                    teachers.name,
                    teachers.subject
                FROM student_teacher
                INNER JOIN teachers 
                    ON teachers.id = student_teacher.teacher_id
                WHERE student_teacher.student_id = ?";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            return [];
        }

        $result = $stmt->get_result();

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function update(array $data): string
    {
        $query = "UPDATE teachers SET name = ?, subject = ? WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return "Error: " . $this->conn->error;
        }

        $stmt->bind_param(
            "ssi",
            $data['name'],
            $data['subject'],
            $data['id']
        );

        if (!$stmt->execute()) {
            return "Error: " . $stmt->error;
        }

        return "Teacher updated successfully";
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT * FROM teachers WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            return null;
        }

        $result = $stmt->get_result();

        if (!$result) {
            return null;
        }

        $teacher = $result->fetch_assoc();

        return $teacher ?: null;
    }

    public function delete(int $id): string
    {
        $query = "DELETE FROM teachers WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return "Error: " . $this->conn->error;
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            return "Error: " . $stmt->error;
        }

        return "Teacher deleted successfully";
    }

    public function getCount(): int
    {
        $query = "SELECT COUNT(*) AS total FROM teachers";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return 0;
        }

        if (!$stmt->execute()) {
            return 0;
        }

        $result = $stmt->get_result();

        if (!$result) {
            return 0;
        }

        $row = $result->fetch_assoc();

        return (int) $row['total'];
    }
}