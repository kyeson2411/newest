-- ============================================
-- JOBFINDER SAMPLE DATA - POLOMOLOK, SOUTH COTABATO
-- Password for all accounts: test123
-- ============================================

-- Password hash for "test123" (bcrypt)
-- Hash: $2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy

-- ============================================
-- APPLICANTS (Job Seekers) - All from Polomolok Area
-- ============================================

-- Applicant 1: Maria Santos (Web Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('maria.santos@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(1, 'Maria', 'Santos', '+63 917 123 4567', 'Polomolok, South Cotabato, Philippines', 'Passionate web developer with 3 years of experience in full-stack development. Specialized in PHP, JavaScript, and MySQL. Based in Polomolok and looking for opportunities to grow.', 'intermediate', 30000, 50000, 'two_weeks');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(1, 4, 'advanced', 3.0), (1, 1, 'advanced', 3.0), (1, 11, 'intermediate', 2.5), (1, 12, 'intermediate', 2.5),
(1, 13, 'intermediate', 2.0), (1, 16, 'intermediate', 2.0), (1, 21, 'advanced', 3.0), (1, 31, 'intermediate', 1.5);

-- Applicant 2: Juan Dela Cruz (Full Stack Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('juan.delacruz@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(2, 'Juan', 'Dela Cruz', '+63 918 234 5678', 'Polomolok, South Cotabato, Philippines', 'Senior full-stack developer with 6 years of experience. Expert in modern web technologies including React, Vue.js, and Laravel. Proud to serve South Cotabato.', 'senior', 60000, 90000, 'immediate');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(2, 1, 'expert', 6.0), (2, 4, 'expert', 5.0), (2, 13, 'expert', 4.0), (2, 14, 'advanced', 3.0),
(2, 17, 'advanced', 4.0), (2, 21, 'expert', 6.0), (2, 22, 'intermediate', 2.0), (2, 28, 'advanced', 3.0),
(2, 30, 'advanced', 4.0), (2, 31, 'expert', 6.0);

-- Applicant 3: Ana Reyes (UI/UX Designer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('ana.reyes@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(3, 'Ana', 'Reyes', '+63 919 345 6789', 'Polomolok, South Cotabato, Philippines', 'Creative UI/UX designer with 4 years of experience. Proficient in Figma, Adobe XD, and design systems. Creating beautiful interfaces for Polomolok businesses.', 'intermediate', 35000, 55000, 'one_month');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(3, 34, 'advanced', 4.0), (3, 35, 'advanced', 4.0), (3, 36, 'expert', 3.0), (3, 37, 'advanced', 3.0),
(3, 38, 'expert', 4.0), (3, 11, 'intermediate', 3.0), (3, 12, 'intermediate', 3.0);

-- Applicant 4: Carlos Mendoza (Python Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('carlos.mendoza@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(4, 'Carlos', 'Mendoza', '+63 920 456 7890', 'Polomolok, South Cotabato, Philippines', 'Data-focused Python developer with Django and machine learning expertise. 5 years building data-driven applications for South Cotabato.', 'senior', 55000, 80000, 'flexible');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(4, 2, 'expert', 5.0), (4, 18, 'expert', 4.0), (4, 51, 'advanced', 3.0), (4, 50, 'advanced', 4.0),
(4, 22, 'advanced', 3.0), (4, 21, 'intermediate', 2.0), (4, 31, 'advanced', 5.0);

-- Applicant 5: Sofia Garcia (Junior Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('sofia.garcia@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(5, 'Sofia', 'Garcia', '+63 921 567 8901', 'Polomolok, South Cotabato, Philippines', 'Fresh graduate with strong foundation in web development. Eager to contribute to the growing tech scene in Polomolok.', 'entry', 18000, 28000, 'immediate');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(5, 11, 'intermediate', 1.0), (5, 12, 'intermediate', 1.0), (5, 1, 'intermediate', 1.0),
(5, 4, 'beginner', 0.5), (5, 21, 'beginner', 0.5), (5, 13, 'beginner', 0.5);

-- Applicant 6: Ramon Diaz (Full Stack Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('ramon.diaz@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(6, 'Ramon', 'Diaz', '+63 922 678 9012', 'Polomolok, South Cotabato, Philippines', 'Experienced full-stack developer with 4 years in PHP, Laravel, and JavaScript. Creating efficient web applications in Polomolok.', 'intermediate', 35000, 55000, 'two_weeks');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(6, 4, 'advanced', 4.0), (6, 17, 'advanced', 3.0), (6, 1, 'advanced', 4.0), (6, 13, 'intermediate', 2.0),
(6, 21, 'advanced', 4.0), (6, 11, 'advanced', 4.0), (6, 12, 'advanced', 4.0), (6, 31, 'intermediate', 3.0);

-- ============================================
-- EMPLOYERS (Companies) - All Based in Polomolok
-- ============================================

-- Employer 1: TechHub Polomolok
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('hr@techhubpolomolok.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(7, 'TechHub Polomolok', 'Leading technology solutions provider in South Cotabato. We specialize in web and mobile application development, serving clients across Mindanao. Our team of 50+ developers works on cutting-edge projects. Proud to be based in Polomolok!', 'https://techhubpolomolok.com', '51-200', 'Technology', 'Polomolok, South Cotabato, Philippines', 'Patricia Santos', '+63 83 552 1234');

-- Employer 2: Digital Innovations Polomolok
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('careers@digitalinnovations-polomolok.ph', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(8, 'Digital Innovations Polomolok', 'Fast-growing startup focused on e-commerce and digital marketing for agricultural and local businesses. We create platforms that help businesses grow. Join our team of 30 professionals!', 'https://digitalinnovations-polomolok.ph', '11-50', 'Technology', 'Polomolok, South Cotabato, Philippines', 'Michael Tan', '+63 83 552 5678');

-- Employer 3: Creative Design Studio Polomolok
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('jobs@creativedesignstudio-polomolok.ph', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(9, 'Creative Design Studio Polomolok', 'Award-winning design agency in South Cotabato specializing in branding, web design, and digital experiences. We work with local and regional clients to create stunning visual solutions.', 'https://creativedesignstudio-polomolok.ph', '11-50', 'Design', 'Polomolok, South Cotabato, Philippines', 'Isabella Cruz', '+63 83 552 4321');

-- Employer 4: DataTech Solutions South Cotabato
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('recruitment@datatechsolutions-socot.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(10, 'DataTech Solutions South Cotabato', 'Data analytics and AI solutions company helping agricultural and commercial businesses make data-driven decisions. We build custom machine learning models and analytics platforms for enterprises in Polomolok.', 'https://datatechsolutions-socot.com', '51-200', 'Technology', 'Polomolok, South Cotabato, Philippines', 'Roberto Fernandez', '+63 83 552 8901');

-- ============================================
-- JOBS (Posted by Employers) - All in Polomolok
-- ============================================

-- Job 1: Senior PHP Developer
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(1, 1, 'Senior PHP Developer', 
'We are looking for an experienced PHP Developer to join our growing team in Polomolok. You will be responsible for developing high-quality web applications and collaborating with our talented team of developers.',
'• 5+ years of PHP development experience
• Strong knowledge of Laravel framework
• Experience with MySQL and database optimization
• Proficiency in JavaScript and modern frontend frameworks
• Bachelor''s degree in Computer Science or related field
• Excellent problem-solving skills',
'• Develop and maintain web applications using PHP and Laravel
• Write clean, maintainable code following best practices
• Collaborate with frontend developers and designers
• Optimize application performance and database queries
• Participate in code reviews and mentor junior developers
• Troubleshoot and debug applications',
'senior', 'full-time', 'Polomolok, South Cotabato, Philippines', 'hybrid', 60000, 90000, 'PHP', 
'• Health insurance (HMO)
• 15 days paid vacation leave
• Performance bonuses
• Flexible working hours
• Remote work options
• Learning and development budget
• Company events and team building', 
DATE_ADD(CURDATE(), INTERVAL 30 DAY), 2, 'active', DATE_SUB(NOW(), INTERVAL 5 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(1, 4, 1, 'expert'), (1, 17, 1, 'advanced'), (1, 21, 1, 'advanced'), (1, 1, 1, 'intermediate'), (1, 31, 0, 'intermediate'), (1, 13, 0, 'intermediate');

-- Job 2: Full Stack Developer
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(1, 1, 'Full Stack Web Developer', 
'Join our team as a Full Stack Developer in Polomolok! Work on exciting projects using modern technologies. Perfect opportunity for developers who love both frontend and backend development.',
'• 3+ years of full-stack development experience
• Strong proficiency in PHP and JavaScript
• Experience with React or Vue.js
• Knowledge of RESTful APIs
• Familiarity with Git and version control
• Good communication skills',
'• Build responsive web applications
• Develop both client and server-side components
• Create and maintain RESTful APIs
• Work with MySQL databases
• Ensure application security and data protection
• Collaborate with cross-functional teams',
'intermediate', 'full-time', 'Polomolok, South Cotabato, Philippines', 'hybrid', 40000, 60000, 'PHP',
'• HMO coverage
• 13th month pay
• Annual salary increase
• Flexible schedule
• Work from home setup
• Free snacks and coffee',
DATE_ADD(CURDATE(), INTERVAL 45 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 3 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(2, 4, 1, 'advanced'), (2, 1, 1, 'advanced'), (2, 13, 1, 'intermediate'), (2, 21, 1, 'intermediate'), (2, 11, 1, 'intermediate'), (2, 12, 1, 'intermediate');

-- Job 3: Frontend Developer
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(2, 1, 'Frontend Developer (React)', 
'We''re seeking a talented Frontend Developer to create amazing user experiences for businesses in South Cotabato. If you''re passionate about React and modern web technologies, we want to hear from you!',
'• 2+ years of React experience
• Strong JavaScript fundamentals
• Proficiency in HTML5 and CSS3
• Experience with responsive design
• Knowledge of modern frontend tools
• Team player with good communication',
'• Develop user-facing features using React
• Build reusable components and libraries
• Translate designs into high-quality code
• Optimize applications for maximum speed
• Collaborate with backend developers
• Stay updated with emerging technologies',
'intermediate', 'full-time', 'Polomolok, South Cotabato, Philippines', 'remote', 35000, 55000, 'PHP',
'• Competitive salary
• Remote work flexibility
• Health insurance
• Annual bonus
• Learning allowance
• Modern equipment provided',
DATE_ADD(CURDATE(), INTERVAL 25 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 7 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(3, 13, 1, 'advanced'), (3, 1, 1, 'advanced'), (3, 11, 1, 'intermediate'), (3, 12, 1, 'intermediate'), (3, 31, 0, 'beginner');

-- Job 4: UI/UX Designer
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(3, 8, 'UI/UX Designer', 
'Creative Design Studio Polomolok is looking for a talented UI/UX Designer to join our award-winning team. Create beautiful and functional designs for web and mobile applications serving South Cotabato businesses.',
'• 3+ years of UI/UX design experience
• Expert in Figma or Adobe XD
• Strong portfolio showcasing design work
• Understanding of user-centered design principles
• Knowledge of design systems
• Excellent visual design skills',
'• Design user interfaces for web and mobile apps
• Create wireframes, prototypes, and mockups
• Conduct user research and usability testing
• Develop and maintain design systems
• Collaborate with developers and stakeholders
• Present design concepts and rationale',
'intermediate', 'full-time', 'Polomolok, South Cotabato, Philippines', 'hybrid', 38000, 58000, 'PHP',
'• HMO with dependent coverage
• Creative work environment
• Latest design tools and software
• Flexible hours
• Hybrid work setup
• Professional development opportunities',
DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 4 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(4, 36, 1, 'advanced'), (4, 38, 1, 'expert'), (4, 34, 0, 'intermediate'), (4, 35, 0, 'intermediate');

-- Job 5: Junior Web Developer
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(2, 1, 'Junior Web Developer', 
'Great opportunity for fresh graduates or entry-level developers in Polomolok! Join our team and grow your skills in a supportive environment. We provide mentorship and training.',
'• Bachelor''s degree in Computer Science or related field
• Basic knowledge of HTML, CSS, and JavaScript
• Understanding of PHP or willingness to learn
• Familiarity with MySQL
• Eagerness to learn and improve
• Good problem-solving skills',
'• Assist in developing web applications
• Write and maintain code under supervision
• Learn from senior developers
• Fix bugs and improve existing features
• Participate in team meetings
• Document code and processes',
'entry', 'full-time', 'Polomolok, South Cotabato, Philippines', 'on-site', 20000, 30000, 'PHP',
'• Entry-level salary with growth potential
• Training and mentorship program
• Health insurance after probation
• 13th month pay
• Fun work environment
• Career advancement opportunities',
DATE_ADD(CURDATE(), INTERVAL 35 DAY), 2, 'active', DATE_SUB(NOW(), INTERVAL 2 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(5, 11, 1, 'intermediate'), (5, 12, 1, 'intermediate'), (5, 1, 1, 'beginner'), (5, 4, 0, 'beginner'), (5, 21, 0, 'beginner');

-- Job 6: Python Developer
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(4, 1, 'Python Developer (Django)', 
'DataTech Solutions is seeking an experienced Python Developer to work on data analytics platforms for agricultural and business sectors in South Cotabato. Join our team in Polomolok!',
'• 4+ years of Python development experience
• Strong knowledge of Django framework
• Experience with PostgreSQL or MySQL
• Understanding of RESTful APIs
• Familiarity with data processing
• Bachelor''s degree in Computer Science',
'• Develop backend services using Python and Django
• Build and maintain data processing pipelines
• Create RESTful APIs for frontend consumption
• Optimize database queries and performance
• Write unit tests and documentation
• Collaborate with data scientists',
'senior', 'full-time', 'Polomolok, South Cotabato, Philippines', 'hybrid', 55000, 80000, 'PHP',
'• Competitive salary package
• HMO with free dependent
• Annual performance bonus
• Transportation allowance
• Modern office in Polomolok
• Work-life balance',
DATE_ADD(CURDATE(), INTERVAL 40 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 6 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(6, 2, 1, 'expert'), (6, 18, 1, 'advanced'), (6, 22, 1, 'intermediate'), (6, 50, 0, 'intermediate');

-- Job 7: WordPress Developer
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(1, 1, 'WordPress Developer', 
'Looking for a WordPress expert to develop custom themes and plugins for our clients in Polomolok and South Cotabato. Great opportunity to work on diverse projects.',
'• 2+ years of WordPress development experience
• Strong PHP skills
• Experience with theme and plugin development
• Knowledge of WordPress best practices
• HTML, CSS, and JavaScript proficiency
• Understanding of responsive design',
'• Develop custom WordPress themes and plugins
• Customize existing themes and plugins
• Optimize website performance
• Ensure website security
• Troubleshoot and fix bugs
• Maintain client websites',
'intermediate', 'full-time', 'Polomolok, South Cotabato, Philippines', 'hybrid', 32000, 48000, 'PHP',
'• HMO coverage
• Quarterly bonuses
• Flexible working hours
• Remote work options
• Training opportunities
• Team activities',
DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 8 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(7, 20, 1, 'advanced'), (7, 4, 1, 'advanced'), (7, 11, 1, 'intermediate'), (7, 12, 1, 'intermediate'), (7, 1, 1, 'intermediate');

-- ============================================
-- SUMMARY
-- ============================================

SELECT '===========================================' AS '';
SELECT 'SAMPLE DATA INSERTED SUCCESSFULLY!' AS '';
SELECT 'POLOMOLOK, SOUTH COTABATO EDITION' AS '';
SELECT '===========================================' AS '';
SELECT '' AS '';
SELECT 'LOGIN CREDENTIALS (Password: test123)' AS '';
SELECT '-------------------------------------------' AS '';
SELECT 'APPLICANTS (All from Polomolok):' AS '';
SELECT '  maria.santos@email.com - Intermediate Web Dev' AS '';
SELECT '  juan.delacruz@email.com - Senior Full Stack' AS '';
SELECT '  ana.reyes@email.com - UI/UX Designer' AS '';
SELECT '  carlos.mendoza@email.com - Python Developer' AS '';
SELECT '  sofia.garcia@email.com - Junior Developer' AS '';
SELECT '  ramon.diaz@email.com - Full Stack Developer' AS '';
SELECT '' AS '';
SELECT 'EMPLOYERS (All in Polomolok):' AS '';
SELECT '  hr@techhubpolomolok.com - TechHub Polomolok' AS '';
SELECT '  careers@digitalinnovations-polomolok.ph - Digital Innovations' AS '';
SELECT '  jobs@creativedesignstudio-polomolok.ph - Creative Design Studio' AS '';
SELECT '  recruitment@datatechsolutions-socot.com - DataTech Solutions' AS '';
SELECT '' AS '';
SELECT '7 ACTIVE JOBS POSTED (All in Polomolok, South Cotabato)' AS '';
SELECT '===========================================' AS '';
