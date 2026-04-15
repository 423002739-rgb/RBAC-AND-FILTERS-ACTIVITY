<?php

// app/Models/UserModel.php (FIXED & UPDATED)

namespace App\Models;

use App\Models\ApplicationModel;

class UserModel extends ApplicationModel
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $allowedFields = [
        'name', 'email', 'password',
        'role_id', 'student_id', 'course', 
        'year_level', 'section', 'phone', 
        'address', 'profile_image'
    ];

    protected $returnType = 'array';

    // ── Validation ──────────────────────────────────────────
    protected $validationRules = [
        'name'     => 'required|min_length[2]|max_length[100]',
        'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[8]',
    ];

    // ── Custom methods ────────────────────────────────────────

    public function findByEmail(string $email): ?array
    {
        // Pinalitan ang username -> email
        return $this->where('email', $email)->first();
    }

    public function findByEmailWithRole(string $email): ?array
    {
        return $this->db->table('users u')
            ->select('u.*, r.name AS role_name')
            ->join('roles r', 'r.id = u.role_id', 'left')
            ->where('u.email', $email) // Pinalitan ang username -> email
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRowArray() ?: null;
    }

    public function findWithRole(int $id): ?array
    {
        return $this->db->table('users u')
            ->select('u.*, r.name AS role_name, r.label AS role_label')
            ->join('roles r', 'r.id = u.role_id', 'left')
            ->where('u.id', $id)
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRowArray();
    }

    public function getAllWithRoles(): array
    {
        return $this->db->table('users u')
            ->select('u.id, u.name, u.email, u.created_at, 
                      r.name AS role_name, r.label AS role_label,
                      u.course, u.student_id, u.phone, u.address') 
            ->join('roles r', 'r.id = u.role_id', 'left')
            ->where('u.deleted_at IS NULL')
            ->orderBy('u.name', 'ASC') // Pinalitan ang fullname -> name
            ->get()
            ->getResultArray();
    }

    public function updateProfile(int $userId, array $data): bool
    {
        return $this->update($userId, $data);
    }

    /**
     * Return all users with the 'student' role.
     * Fixed: Inalis ang join sa 'students' table dahil nasa 'users' table na ang details.
     */
    public function getStudents(): array
    {
        return $this->db->table('users u')
            ->select('u.id, u.name, u.email, u.created_at,
                      r.name AS role_name, r.label AS role_label,
                      u.course, u.student_id, u.year_level, u.section, 
                      u.phone, u.address')
            ->join('roles r', 'r.id = u.role_id', 'left')
            ->where('u.deleted_at IS NULL')
            ->where('r.name', 'student')
            ->orderBy('u.name', 'ASC') // Pinalitan ang fullname -> name
            ->get()
            ->getResultArray();
    }

    public function getStudentById(int $id): ?array
    {
        return $this->db->table('users u')
            ->select('u.id, u.name, u.email, u.created_at,
                      r.name AS role_name, r.label AS role_label,
                      u.course, u.student_id, u.year_level, u.section, 
                      u.phone, u.address')
            ->join('roles r', 'r.id = u.role_id', 'left')
            ->where('u.id', $id)
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRowArray() ?: null;
    }

    public function unassignRole(int $roleId): void
    {
        $this->db->table('users')
            ->where('role_id', $roleId)
            ->update(['role_id' => null]);
    }
}