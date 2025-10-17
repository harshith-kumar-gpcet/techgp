<?php

$db_file = __DIR__ . '/techgp.db';

try {
    $conn = new PDO("sqlite:$db_file");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $conn->exec("
        CREATE TABLE IF NOT EXISTS user (
            user_id INTEGER PRIMARY KEY AUTOINCREMENT,
            fullname VARCHAR(50) NOT NULL,
            email VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            username VARCHAR(20) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            role VARCHAR(20) DEFAULT 'student'
        );
        
        CREATE TABLE IF NOT EXISTS courses (
            course_id INTEGER PRIMARY KEY AUTOINCREMENT,
            course_title VARCHAR(100) NOT NULL,
            course_description TEXT NOT NULL,
            is_published TINYINT(1) NOT NULL DEFAULT 1,
            instructor_id INTEGER,
            FOREIGN KEY (instructor_id) REFERENCES user(user_id)
        );
        
        CREATE TABLE IF NOT EXISTS modules (
            module_id INTEGER PRIMARY KEY AUTOINCREMENT,
            course_id INTEGER,
            module_title VARCHAR(100),
            module_order INTEGER,
            FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
        );
        
        CREATE TABLE IF NOT EXISTS lessons (
            lesson_id INTEGER PRIMARY KEY AUTOINCREMENT,
            module_id INTEGER,
            lesson_title VARCHAR(100),
            video_link VARCHAR(500),
            lesson_order INTEGER,
            FOREIGN KEY (module_id) REFERENCES modules(module_id) ON DELETE CASCADE
        );
        
        CREATE TABLE IF NOT EXISTS enrollment (
            enroll_id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            course_id INTEGER,
            enroll_date DATE,
            state VARCHAR(50) DEFAULT 'in_progress',
            FOREIGN KEY (user_id) REFERENCES user(user_id),
            FOREIGN KEY (course_id) REFERENCES courses(course_id)
        );
        
        CREATE TABLE IF NOT EXISTS lesson_progress (
            progress_id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            lesson_id INTEGER NOT NULL,
            completed TINYINT(1) DEFAULT 0,
            completed_date DATETIME,
            UNIQUE(user_id, lesson_id),
            FOREIGN KEY (user_id) REFERENCES user(user_id),
            FOREIGN KEY (lesson_id) REFERENCES lessons(lesson_id)
        );
        
        CREATE TABLE IF NOT EXISTS module_progress (
            progress_id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            module_id INTEGER NOT NULL,
            completed TINYINT(1) DEFAULT 0,
            completed_date DATETIME,
            UNIQUE(user_id, module_id),
            FOREIGN KEY (user_id) REFERENCES user(user_id),
            FOREIGN KEY (module_id) REFERENCES modules(module_id)
        );
        
        CREATE TABLE IF NOT EXISTS assesment (
            assesment_id INTEGER PRIMARY KEY AUTOINCREMENT,
            course_id INTEGER,
            title TEXT,
            FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
        );
        
        CREATE TABLE IF NOT EXISTS question (
            question_id INTEGER PRIMARY KEY AUTOINCREMENT,
            assesment_id INTEGER,
            question TEXT,
            optionA TEXT,
            optionB TEXT,
            optionC TEXT,
            optionD TEXT,
            correctoption VARCHAR(2),
            FOREIGN KEY (assesment_id) REFERENCES assesment(assesment_id) ON DELETE CASCADE
        );
        
        CREATE TABLE IF NOT EXISTS grade (
            grade_id INTEGER PRIMARY KEY AUTOINCREMENT,
            enroll_id INTEGER,
            assesment_id INTEGER,
            score INTEGER,
            attempt_number INTEGER DEFAULT 1,
            submitted_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (assesment_id) REFERENCES assesment(assesment_id),
            FOREIGN KEY (enroll_id) REFERENCES enrollment(enroll_id)
        );
        
        CREATE TABLE IF NOT EXISTS certificates (
            certificate_id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            course_id INTEGER,
            generated_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            file_path VARCHAR(500),
            grade_score INTEGER,
            FOREIGN KEY (user_id) REFERENCES user(user_id),
            FOREIGN KEY (course_id) REFERENCES courses(course_id)
        );
        
        CREATE TABLE IF NOT EXISTS profile (
            profile_id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            first_name VARCHAR(50),
            last_name VARCHAR(50),
            dob DATE,
            university_name VARCHAR(100),
            university_rollno VARCHAR(100),
            student_mobileno VARCHAR(15),
            permanent_address VARCHAR(1000),
            email VARCHAR(100),
            FOREIGN KEY (user_id) REFERENCES user(user_id)
        );
    ");
    
    $stmt = $conn->query("SELECT COUNT(*) FROM user WHERE role = 'admin'");
    $admin_count = $stmt->fetchColumn();
    
    if ($admin_count == 0) {
        $admin_password = password_hash('admin123', PASSWORD_BCRYPT);
        $conn->exec("INSERT INTO user (fullname, email, password, username, phone, role) 
                     VALUES ('Admin User', 'admin@techgp.com', '$admin_password', 'admin', '0000000000', 'admin')");
        echo "✅ Admin user created! Email: admin@techgp.com, Password: admin123\n";
    }
    
    echo "✅ Database setup completed successfully!\n";
    
} catch(PDOException $e) {
    echo "❌ Database setup failed: " . $e->getMessage() . "\n";
}
?>
