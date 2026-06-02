<?php
/**
 * Seed Script
 * Creates initial data for the School ERP system
 */

require_once __DIR__ . '/../config.php';

$db = Database::getInstance();

echo "Starting database seeding...\n";

// Check if super admin already exists
$superAdmin = $db->fetchOne(
    "SELECT * FROM users WHERE email = ?",
    ['admin@schoolerp.com']
);

if ($superAdmin) {
    echo "Super admin already exists. Skipping user creation.\n";
} else {
    // Get super admin role
    $role = $db->fetchOne("SELECT id FROM roles WHERE name = 'super_admin'");
    
    if (!$role) {
        echo "Error: super_admin role not found. Please run schema.sql first.\n";
        exit(1);
    }
    
    // Create super admin user
    $userData = [
        'tenant_id' => null, // Super admin has no tenant
        'role_id' => $role['id'],
        'first_name' => 'Super',
        'last_name' => 'Admin',
        'email' => 'admin@schoolerp.com',
        'password' => Security::hashPassword('admin123'),
        'phone' => '',
        'status' => 'active',
        'email_verified_at' => date('Y-m-d H:i:s')
    ];
    
    try {
        $userId = $db->insert('users', $userData);
        echo "Super admin user created successfully.\n";
        echo "Email: admin@schoolerp.com\n";
        echo "Password: admin123\n";
        echo "Please change the password after first login.\n";
    } catch (Exception $e) {
        echo "Error creating super admin: " . $e->getMessage() . "\n";
        exit(1);
    }
}

// Create a sample tenant
$sampleTenant = $db->fetchOne(
    "SELECT * FROM tenants WHERE slug = ?",
    ['demo-school']
);

if ($sampleTenant) {
    echo "Sample tenant already exists. Skipping tenant creation.\n";
} else {
    $tenantData = [
        'name' => 'Demo School',
        'slug' => 'demo-school',
        'domain' => 'demo.localhost',
        'email' => 'info@demonschool.com',
        'phone' => '+234-123-456-7890',
        'address' => '123 Education Street, Lagos, Nigeria',
        'primary_color' => '#4F46E5',
        'secondary_color' => '#10B981',
        'status' => 'active'
    ];
    
    try {
        $tenantId = $db->insert('tenants', $tenantData);
        echo "Sample tenant created successfully.\n";
        
        // Create branch admin for the sample tenant
        $branchAdminRole = $db->fetchOne("SELECT id FROM roles WHERE name = 'branch_admin'");
        
        $branchAdminData = [
            'tenant_id' => $tenantId,
            'role_id' => $branchAdminRole['id'],
            'first_name' => 'Branch',
            'last_name' => 'Admin',
            'email' => 'branchadmin@demonschool.com',
            'password' => Security::hashPassword('branch123'),
            'phone' => '',
            'status' => 'active',
            'email_verified_at' => date('Y-m-d H:i:s')
        ];
        
        $db->insert('users', $branchAdminData);
        echo "Branch admin created for sample tenant.\n";
        echo "Email: branchadmin@demonschool.com\n";
        echo "Password: branch123\n";
        
    } catch (Exception $e) {
        echo "Error creating sample tenant: " . $e->getMessage() . "\n";
    }
}

// Create sample faculty
$tenantId = $db->fetchOne("SELECT id FROM tenants WHERE slug = 'demo-school'")['id'] ?? null;

if ($tenantId) {
    $faculty = $db->fetchOne(
        "SELECT * FROM faculties WHERE tenant_id = ? AND code = ?",
        [$tenantId, 'SCI']
    );
    
    if (!$faculty) {
        $facultyData = [
            'tenant_id' => $tenantId,
            'name' => 'Faculty of Science',
            'code' => 'SCI',
            'description' => 'Faculty of Science and Technology',
            'status' => 'active'
        ];
        
        $db->insert('faculties', $facultyData);
        echo "Sample faculty created.\n";
    }
    
    // Create sample department
    $facultyId = $db->fetchOne("SELECT id FROM faculties WHERE tenant_id = ? AND code = 'SCI'", [$tenantId])['id'] ?? null;
    
    if ($facultyId) {
        $department = $db->fetchOne(
            "SELECT * FROM departments WHERE tenant_id = ? AND code = ?",
            [$tenantId, 'CS']
        );
        
        if (!$department) {
            $deptData = [
                'tenant_id' => $tenantId,
                'faculty_id' => $facultyId,
                'name' => 'Computer Science',
                'code' => 'CS',
                'description' => 'Department of Computer Science',
                'status' => 'active'
            ];
            
            $db->insert('departments', $deptData);
            echo "Sample department created.\n";
        }
    }
    
    // Create sample program
    $deptId = $db->fetchOne("SELECT id FROM departments WHERE tenant_id = ? AND code = 'CS'", [$tenantId])['id'] ?? null;
    
    if ($deptId) {
        $program = $db->fetchOne(
            "SELECT * FROM programs WHERE tenant_id = ? AND code = ?",
            [$tenantId, 'BSC-CS']
        );
        
        if (!$program) {
            $programData = [
                'tenant_id' => $tenantId,
                'department_id' => $deptId,
                'name' => 'B.Sc Computer Science',
                'code' => 'BSC-CS',
                'duration_years' => 4,
                'description' => 'Bachelor of Science in Computer Science',
                'status' => 'active'
            ];
            
            $db->insert('programs', $programData);
            echo "Sample program created.\n";
        }
    }
    
    // Create sample class
    $programId = $db->fetchOne("SELECT id FROM programs WHERE tenant_id = ? AND code = 'BSC-CS'", [$tenantId])['id'] ?? null;
    
    if ($programId) {
        $class = $db->fetchOne(
            "SELECT * FROM classes WHERE tenant_id = ? AND name = ?",
            [$tenantId, '100 Level']
        );
        
        if (!$class) {
            $classData = [
                'tenant_id' => $tenantId,
                'program_id' => $programId,
                'name' => '100 Level',
                'section' => 'A',
                'academic_year' => '2024/2025',
                'capacity' => 50,
                'status' => 'active'
            ];
            
            $db->insert('classes', $classData);
            echo "Sample class created.\n";
        }
    }
    
    // Create sample subjects
    $subjects = [
        ['Introduction to Computer Science', 'CS101', 3],
        ['Programming Fundamentals', 'CS102', 4],
        ['Mathematics for Computing', 'MTH101', 3],
        ['Data Structures', 'CS201', 4],
        ['Database Systems', 'CS301', 3]
    ];
    
    foreach ($subjects as $subject) {
        $existing = $db->fetchOne(
            "SELECT * FROM subjects WHERE tenant_id = ? AND code = ?",
            [$tenantId, $subject[1]]
        );
        
        if (!$existing) {
            $subjectData = [
                'tenant_id' => $tenantId,
                'name' => $subject[0],
                'code' => $subject[1],
                'credits' => $subject[2],
                'status' => 'active'
            ];
            
            $db->insert('subjects', $subjectData);
        }
    }
    echo "Sample subjects created.\n";
}

echo "\nSeeding completed successfully!\n";
