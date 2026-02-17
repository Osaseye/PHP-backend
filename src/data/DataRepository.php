<?php
require_once dirname(__DIR__) . '/config/Database.php';

// DataRepository: Centralized data access layer for database queries
class DataRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all group members with their courses
     */
    public function getMembers()
    {
        // Get all members
        $memberSql = "SELECT id, matric_number, name FROM members ORDER BY id";
        $members = $this->db->queryAll($memberSql);
        
        // Get courses for each member
        foreach ($members as &$member) {
            $coursesSql = "SELECT courses.code, courses.title FROM courses INNER JOIN member_courses ON courses.id = member_courses.course_id WHERE member_courses.member_id = " . intval($member['id']);
            $member['courses'] = $this->db->queryAll($coursesSql);
        }
        
        return $members;
    }

    /**
     * Get all employees with calculated payroll info
     */
    public function getPayroll()
    {
        $sql =  "SELECT id, employee_id, first_name, last_name, position, department, 
                        hours_worked, hourly_rate, deductions,
                        (hours_worked * hourly_rate) as gross_pay,
                        (hours_worked * hourly_rate - deductions) as net_pay
                FROM employees 
                ORDER BY id";
        
        return $this->db->queryAll($sql);
    }

    /**
     * Get GPA data for all members
     */
    public function getGPA()
    {
        $sql = "SELECT gpa.id, members.name, gpa.gpa, gpa.semester
                FROM gpa
                INNER JOIN members ON gpa.member_id = members.id
                ORDER BY gpa.id";
        
        return $this->db->queryAll($sql);
    }

    /**
     * Get personal details for all members
     */
    public function getPersonalDetails()
    {
        $sql = "SELECT personal_details.id, members.name, personal_details.blood_group, personal_details.state_of_origin, 
                        personal_details.phone_number, personal_details.hobbies
                FROM personal_details
                INNER JOIN members ON personal_details.member_id = members.id
                ORDER BY personal_details.id";
        
        $details = $this->db->queryAll($sql);
        
        // Convert hobbies string to array
        foreach ($details as &$detail) {
            $detail['hobbies'] = !empty($detail['hobbies']) ? explode(',', $detail['hobbies']) : [];
        }
        
        return $details;
    }

    /**
     * Get a single employee's payroll info
     */
    public function getEmployeePayroll($employeeId)
    {
        $sql = "SELECT id, employee_id, first_name, last_name, position, department,
                        hours_worked, hourly_rate, deductions,
                        (hours_worked * hourly_rate) as gross_pay,
                        (hours_worked * hourly_rate - deductions) as net_pay
                FROM employees 
                WHERE id = " . intval($employeeId);
        
        return $this->db->queryRow($sql);
    }

    /**
     * Search payroll by employee ID or name
     */
    public function searchPayroll($query)
    {
        $escaped = $this->db->escape($query);
        
        $sql = "SELECT id, employee_id, first_name, last_name, position, department,
                        hours_worked, hourly_rate, deductions,
                        (hours_worked * hourly_rate) as gross_pay,
                        (hours_worked * hourly_rate - deductions) as net_pay
                FROM employees 
                WHERE employee_id LIKE '%$escaped%' 
                   OR first_name LIKE '%$escaped%' 
                   OR last_name LIKE '%$escaped%'
                ORDER BY employee_id";
        
        return $this->db->queryAll($sql);
    }

    // ========== CRUD OPERATIONS FOR ADMIN PANEL ==========

    /**
     * Add a new employee
     */
    public function addEmployee($data)
    {
        $sql = "INSERT INTO employees (employee_id, first_name, last_name, position, department, hours_worked, hourly_rate, deductions)
                VALUES ('{$this->db->escape($data['employee_id'])}',
                        '{$this->db->escape($data['first_name'])}',
                        '{$this->db->escape($data['last_name'])}',
                        '{$this->db->escape($data['position'])}',
                        '{$this->db->escape($data['department'])}',
                        " . intval($data['hours_worked']) . ",
                        " . floatval($data['hourly_rate']) . ",
                        " . floatval($data['deductions']) . ")";
        
        $this->db->query($sql);
        return $this->db->lastInsertId();
    }

    /**
     * Update an employee
     */
    public function updateEmployee($id, $data)
    {
        $sql = "UPDATE employees SET
                employee_id = '{$this->db->escape($data['employee_id'])}',
                first_name = '{$this->db->escape($data['first_name'])}',
                last_name = '{$this->db->escape($data['last_name'])}',
                position = '{$this->db->escape($data['position'])}',
                department = '{$this->db->escape($data['department'])}',
                hours_worked = " . intval($data['hours_worked']) . ",
                hourly_rate = " . floatval($data['hourly_rate']) . ",
                deductions = " . floatval($data['deductions']) . "
                WHERE id = " . intval($id);
        
        $this->db->query($sql);
        return $this->db->affectedRows();
    }

    /**
     * Delete an employee
     */
    public function deleteEmployee($id)
    {
        $sql = "DELETE FROM employees WHERE id = " . intval($id);
        $this->db->query($sql);
        return $this->db->affectedRows();
    }

    /**
     * Update member details
     */
    public function updateMember($id, $data)
    {
        $sql = "UPDATE members SET
                name = '{$this->db->escape($data['name'])}',
                matric_number = '{$this->db->escape($data['matric_number'])}'
                WHERE id = " . intval($id);
        
        $this->db->query($sql);
        return $this->db->affectedRows();
    }

    /**
     * Update GPA
     */
    public function updateGPA($memberId, $gpa)
    {
        $sql = "UPDATE gpa SET gpa = " . floatval($gpa) . " WHERE member_id = " . intval($memberId);
        $this->db->query($sql);
        return $this->db->affectedRows();
    }

    /**
     * Update personal details
     */
    public function updatePersonalDetails($memberId, $data)
    {
        $hobbies = is_array($data['hobbies']) ? implode(',', $data['hobbies']) : $data['hobbies'];
        
        $sql = "UPDATE personal_details SET
                blood_group = '{$this->db->escape($data['blood_group'])}',
                state_of_origin = '{$this->db->escape($data['state_of_origin'])}',
                phone_number = '{$this->db->escape($data['phone_number'])}',
                hobbies = '{$this->db->escape($hobbies)}'
                WHERE member_id = " . intval($memberId);
        
        $this->db->query($sql);
        return $this->db->affectedRows();
    }

    /**
     * Get all members for admin (without courses)
     */
    public function getAllMembers()
    {
        $sql = "SELECT m.id, m.matric_number, m.name FROM members m ORDER BY m.id";
        return $this->db->queryAll($sql);
    }

    /**
     * Get all employees for admin
     */
    public function getAllEmployees()
    {
        $sql = "SELECT id, employee_id, first_name, last_name, position, department, 
                        hours_worked, hourly_rate, deductions,
                        (hours_worked * hourly_rate) as gross_pay,
                        (hours_worked * hourly_rate - deductions) as net_pay
                FROM employees ORDER BY id";
        
        return $this->db->queryAll($sql);
    }

    /**
     * Get member with personal details and GPA
     */
    public function getMemberWithDetails($memberId)
    {
        $memberSql = "SELECT id, matric_number, name FROM members WHERE id = " . intval($memberId);
        $member = $this->db->queryRow($memberSql);

        if (!$member) return null;

        $gpaSql = "SELECT gpa FROM gpa WHERE member_id = " . intval($memberId);
        $gpaData = $this->db->queryRow($gpaSql);
        $member['gpa'] = $gpaData['gpa'] ?? 0;

        $personalSql = "SELECT blood_group, state_of_origin, phone_number, hobbies FROM personal_details WHERE member_id = " . intval($memberId);
        $personalData = $this->db->queryRow($personalSql);
        $member['personal'] = $personalData ?? [];

        return $member;
    }
}
?>
