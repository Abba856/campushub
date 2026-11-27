INSERT IGNORE INTO institutions(id,name,code,status) VALUES(1,'Campus University','CAMPUS','active');
INSERT IGNORE INTO roles(id,name,description) VALUES(1,'super_admin','System-wide administrator'),(2,'institution_admin','Institutional administrator'),(3,'lecturer','Lecturer'),(4,'student','Student');
INSERT IGNORE INTO permissions(name,description) VALUES('institutions.manage','Manage institutions'),('users.manage','Manage institution users'),('posts.moderate','Moderate posts'),('announcements.manage','Manage announcements'),('files.manage','Manage institution files'),('read:campus','Read campus resources');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r CROSS JOIN permissions p WHERE r.name='super_admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.name IN ('users.manage','posts.moderate','announcements.manage','files.manage','read:campus') WHERE r.name='institution_admin';
INSERT IGNORE INTO faculties(id,institution_id,name,status) VALUES(1,1,'Science & Technology','active'),(2,1,'Humanities','active');
INSERT IGNORE INTO departments(id,institution_id,faculty_id,name,status) VALUES(1,1,1,'Computer Science','active'),(2,1,1,'Information Technology','active');
INSERT IGNORE INTO courses(id,institution_id,department_id,name,code,status) VALUES(1,1,1,'BSc Computer Science','CS','active');
-- Password for demo accounts: Password123!
INSERT IGNORE INTO users(id,institution_id,identification_number,full_name,email,password_hash,status,email_verified_at) VALUES(1,1,'ADM-0001','Campus Administrator','admin@campushub.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','active',CURRENT_TIMESTAMP),(2,1,'STU-2026-0142','Amara Okafor','amara.okafor@campushub.edu','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','active',CURRENT_TIMESTAMP),(3,1,'LEC-0001','Dr. Maya Chen','maya.chen@campushub.edu','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','active',CURRENT_TIMESTAMP);
INSERT IGNORE INTO user_roles(user_id,role_id,institution_id) VALUES(1,1,1),(2,4,1),(3,3,1);
