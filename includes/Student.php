<?php
/**
 * 学生模型类
 */

class Student {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * 获取所有学生
     */
    public function getAll($page = 1, $limit = 10, $search = '') {
        $offset = ($page - 1) * $limit;
        
        if (!empty($search)) {
            $sql = "SELECT * FROM students 
                    WHERE student_id LIKE :search 
                    OR name LIKE :search 
                    OR class_name LIKE :search 
                    OR major LIKE :search
                    ORDER BY id DESC 
                    LIMIT :limit OFFSET :offset";
            $stmt = $this->pdo->prepare($sql);
            $searchParam = "%{$search}%";
            $stmt->bindValue(':search', $searchParam, PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        } else {
            $sql = "SELECT * FROM students ORDER BY id DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * 获取学生总数
     */
    public function getTotalCount($search = '') {
        if (!empty($search)) {
            $sql = "SELECT COUNT(*) as count FROM students 
                    WHERE student_id LIKE :search 
                    OR name LIKE :search 
                    OR class_name LIKE :search 
                    OR major LIKE :search";
            $stmt = $this->pdo->prepare($sql);
            $searchParam = "%{$search}%";
            $stmt->bindValue(':search', $searchParam, PDO::PARAM_STR);
        } else {
            $sql = "SELECT COUNT(*) as count FROM students";
            $stmt = $this->pdo->prepare($sql);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'];
    }

    /**
     * 根据ID获取学生
     */
    public function getById($id) {
        $sql = "SELECT * FROM students WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * 根据学号获取学生
     */
    public function getByStudentId($student_id) {
        $sql = "SELECT * FROM students WHERE student_id = :student_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':student_id', $student_id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * 添加学生
     */
    public function add($data) {
        $sql = "INSERT INTO students (student_id, name, gender, birth_date, phone, email, address, class_name, major, enrollment_year, status) 
                VALUES (:student_id, :name, :gender, :birth_date, :phone, :email, :address, :class_name, :major, :enrollment_year, :status)";
        $stmt = $this->pdo->prepare($sql);
        
        $stmt->bindValue(':student_id', $data['student_id'], PDO::PARAM_STR);
        $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
        $stmt->bindValue(':gender', $data['gender'], PDO::PARAM_STR);
        $stmt->bindValue(':birth_date', $data['birth_date'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':phone', $data['phone'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':email', $data['email'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':address', $data['address'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':class_name', $data['class_name'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':major', $data['major'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':enrollment_year', $data['enrollment_year'] ?: null, PDO::PARAM_INT);
        $stmt->bindValue(':status', $data['status'] ?: 1, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * 更新学生信息
     */
    public function update($id, $data) {
        $sql = "UPDATE students SET 
                student_id = :student_id,
                name = :name,
                gender = :gender,
                birth_date = :birth_date,
                phone = :phone,
                email = :email,
                address = :address,
                class_name = :class_name,
                major = :major,
                enrollment_year = :enrollment_year,
                status = :status
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':student_id', $data['student_id'], PDO::PARAM_STR);
        $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
        $stmt->bindValue(':gender', $data['gender'], PDO::PARAM_STR);
        $stmt->bindValue(':birth_date', $data['birth_date'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':phone', $data['phone'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':email', $data['email'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':address', $data['address'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':class_name', $data['class_name'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':major', $data['major'] ?: null, PDO::PARAM_STR);
        $stmt->bindValue(':enrollment_year', $data['enrollment_year'] ?: null, PDO::PARAM_INT);
        $stmt->bindValue(':status', $data['status'] ?: 1, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * 删除学生
     */
    public function delete($id) {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * 检查学号是否存在
     */
    public function checkStudentIdExists($student_id, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as count FROM students WHERE student_id = :student_id AND id != :exclude_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':student_id', $student_id, PDO::PARAM_STR);
            $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        } else {
            $sql = "SELECT COUNT(*) as count FROM students WHERE student_id = :student_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':student_id', $student_id, PDO::PARAM_STR);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
}
