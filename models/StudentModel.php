<?php

require_once __DIR__ . "/../config/Database.php";

class StudentModel extends Database
{
    public function create(array $data): string
    {
        $query = "INSERT INTO students (name, email, grade) VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return "Error: " . $this->conn->error;
        }

        $stmt->bind_param(
            "sss",
            $data['name'],
            $data['email'],
            $data['grade']
        );

        if (!$stmt->execute()) {
            return "Error: " . $stmt->error;
        }

        return "New student created successfully";
    }

    public function read(): array
    {
        $query = "SELECT 
                    students.id,
                    students.name,
                    students.email,
                    students.grade,
                    GROUP_CONCAT(teachers.name SEPARATOR ', ') AS teacher_names
                FROM students
                LEFT JOIN student_teacher ON students.id = student_teacher.student_id
                LEFT JOIN teachers ON student_teacher.teacher_id = teachers.id
                GROUP BY students.id, students.name, students.email, students.grade";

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
                    students.id,
                    students.name,
                    students.email,
                    students.grade,
                    COUNT(student_teacher.teacher_id) AS teacher_count
                FROM students
                LEFT JOIN student_teacher 
                    ON students.id = student_teacher.student_id
                GROUP BY students.id, students.name, students.email, students.grade";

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

    public function getStudentDetail(int $id): ?array
    {
        $query = "SELECT 
                    students.id,
                    students.name,
                    students.email,
                    students.grade,
                    COUNT(student_teacher.teacher_id) AS total_teachers
                FROM students
                LEFT JOIN student_teacher 
                    ON students.id = student_teacher.student_id
                WHERE students.id = ?
                GROUP BY students.id, students.name, students.email, students.grade";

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

        $student = $result->fetch_assoc();

        return $student ?: null;
    }

    public function getAssignedStudents(int $id): array
    {
        $query = "SELECT 
                    students.id,
                    students.name,
                    students.grade
                FROM student_teacher
                INNER JOIN students 
                    ON students.id = student_teacher.student_id
                WHERE student_teacher.teacher_id = ?";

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
        $query = "UPDATE students SET name = ?, email = ?, grade = ? WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return "Error: " . $this->conn->error;
        }

        $stmt->bind_param(
            "sssi",
            $data['name'],
            $data['email'],
            $data['grade'],
            $data['id']
        );

        if (!$stmt->execute()) {
            return "Error: " . $stmt->error;
        }

        return "Student updated successfully";
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT * FROM students WHERE id = ?";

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

        $student = $result->fetch_assoc();

        return $student ?: null;
    }

    public function delete(int $id): string
    {
        $query = "DELETE FROM students WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return "Error: " . $this->conn->error;
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            return "Error: " . $stmt->error;
        }

        return "Student deleted successfully";
    }

    public function getCount(): int
    {
        $query = "SELECT COUNT(*) AS total FROM students";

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