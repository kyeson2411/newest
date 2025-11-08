-- ============================================
-- JOBFINDER SAMPLE DATA
-- Password for all accounts: test123
-- ============================================

-- Password hash for "test123" (bcrypt)
-- This hash is verified to work with password_verify()
-- Hash: $2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy

-- ============================================
-- APPLICANTS (Job Seekers)
-- ============================================

-- Applicant 1: Maria Santos (Web Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('maria.santos@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(1, 'Maria', 'Santos', '+63 917 123 4567', 'Manila, Philippines', 'Passionate web developer with 3 years of experience in full-stack development. Specialized in PHP, JavaScript, and MySQL. Looking for opportunities to grow and contribute to innovative projects.', 'intermediate', 30000, 50000, 'two_weeks');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(1, 4, 'advanced', 3.0),    -- PHP
(1, 1, 'advanced', 3.0),    -- JavaScript
(1, 11, 'intermediate', 2.5), -- HTML
(1, 12, 'intermediate', 2.5), -- CSS
(1, 13, 'intermediate', 2.0), -- React
(1, 16, 'intermediate', 2.0), -- Node.js
(1, 21, 'advanced', 3.0),    -- MySQL
(1, 31, 'intermediate', 1.5); -- Git

-- Applicant 2: Juan Dela Cruz (Full Stack Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('juan.delacruz@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(2, 'Juan', 'Dela Cruz', '+63 918 234 5678', 'Quezon City, Philippines', 'Senior full-stack developer with 6 years of experience. Expert in modern web technologies including React, Vue.js, and Laravel. Passionate about building scalable applications.', 'senior', 60000, 90000, 'immediate');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(2, 1, 'expert', 6.0),      -- JavaScript
(2, 4, 'expert', 5.0),      -- PHP
(2, 13, 'expert', 4.0),     -- React
(2, 14, 'advanced', 3.0),   -- Vue.js
(2, 17, 'advanced', 4.0),   -- Laravel
(2, 21, 'expert', 6.0),     -- MySQL
(2, 22, 'intermediate', 2.0), -- PostgreSQL
(2, 28, 'advanced', 3.0),   -- AWS
(2, 30, 'advanced', 4.0),   -- Docker
(2, 31, 'expert', 6.0);     -- Git

-- Applicant 3: Ana Reyes (UI/UX Designer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('ana.reyes@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(3, 'Ana', 'Reyes', '+63 919 345 6789', 'Makati, Philippines', 'Creative UI/UX designer with 4 years of experience. Proficient in Figma, Adobe XD, and design systems. Love creating beautiful and user-friendly interfaces.', 'intermediate', 35000, 55000, 'one_month');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(3, 34, 'advanced', 4.0),   -- Adobe Photoshop
(3, 35, 'advanced', 4.0),   -- Adobe Illustrator
(3, 36, 'expert', 3.0),     -- Figma
(3, 37, 'advanced', 3.0),   -- Sketch
(3, 38, 'expert', 4.0),     -- UI/UX Design
(3, 11, 'intermediate', 3.0), -- HTML
(3, 12, 'intermediate', 3.0); -- CSS

-- Applicant 4: Carlos Mendoza (Python Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('carlos.mendoza@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(4, 'Carlos', 'Mendoza', '+63 920 456 7890', 'Cebu City, Philippines', 'Data-focused Python developer with expertise in Django and machine learning. 5 years of experience building data-driven applications.', 'senior', 55000, 80000, 'flexible');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(4, 2, 'expert', 5.0),      -- Python
(4, 18, 'expert', 4.0),     -- Django
(4, 51, 'advanced', 3.0),   -- Machine Learning
(4, 50, 'advanced', 4.0),   -- Data Analysis
(4, 22, 'advanced', 3.0),   -- PostgreSQL
(4, 21, 'intermediate', 2.0), -- MySQL
(4, 31, 'advanced', 5.0);   -- Git

-- Applicant 5: Sofia Garcia (Junior Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('sofia.garcia@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(5, 'Sofia', 'Garcia', '+63 921 567 8901', 'Davao City, Philippines', 'Fresh graduate with strong foundation in web development. Eager to learn and contribute to a dynamic team. Completed several projects during internship.', 'entry', 18000, 28000, 'immediate');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(5, 11, 'intermediate', 1.0), -- HTML
(5, 12, 'intermediate', 1.0), -- CSS
(5, 1, 'intermediate', 1.0),  -- JavaScript
(5, 4, 'beginner', 0.5),     -- PHP
(5, 21, 'beginner', 0.5),    -- MySQL
(5, 13, 'beginner', 0.5);    -- React

-- Applicant 6: Ramon Diaz (Full Stack Developer)
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('ramon.diaz@email.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'applicant', 1, 1, NOW());

INSERT INTO applicant_profiles (user_id, first_name, last_name, phone, location, bio, experience_level, expected_salary_min, expected_salary_max, availability) VALUES
(6, 'Ramon', 'Diaz', '+63 922 678 9012', 'Polomolok, South Cotabato, Philippines', 'Experienced full-stack developer with 4 years in the field. Specialized in PHP, Laravel, and modern JavaScript frameworks. Passionate about creating efficient and scalable web applications. Based in Polomolok and open to remote opportunities.', 'intermediate', 35000, 55000, 'two_weeks');

INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level, years_of_experience) VALUES
(6, 4, 'advanced', 4.0),    -- PHP
(6, 17, 'advanced', 3.0),   -- Laravel
(6, 1, 'advanced', 4.0),    -- JavaScript
(6, 13, 'intermediate', 2.0), -- React
(6, 21, 'advanced', 4.0),   -- MySQL
(6, 11, 'advanced', 4.0),   -- HTML
(6, 12, 'advanced', 4.0),   -- CSS
(6, 31, 'intermediate', 3.0); -- Git

-- ============================================
-- EMPLOYERS (Companies)
-- ============================================

-- Employer 1: TechHub Manila
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('hr@techhubmanila.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(7, 'TechHub Manila', 'Leading technology solutions provider in the Philippines. We specialize in web and mobile application development, serving clients across Southeast Asia. Our team of 50+ developers works on cutting-edge projects using the latest technologies.', 'https://techhubmanila.com', '51-200', 'Technology', 'Makati City, Philippines', 'Patricia Santos', '+63 2 8888 1234');

-- Employer 2: Digital Innovations Inc
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('careers@digitalinnovations.ph', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(8, 'Digital Innovations Inc', 'Fast-growing startup focused on e-commerce solutions and digital marketing. We create innovative platforms that help businesses grow online. Join our energetic team of 30 professionals!', 'https://digitalinnovations.ph', '11-50', 'Technology', 'BGC, Taguig, Philippines', 'Michael Tan', '+63 2 7777 5678');

-- Employer 3: Creative Design Studio
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('jobs@creativedesignstudio.ph', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(9, 'Creative Design Studio', 'Award-winning design agency specializing in branding, web design, and digital experiences. We work with local and international clients to create stunning visual solutions.', 'https://creativedesignstudio.ph', '11-50', 'Design', 'Quezon City, Philippines', 'Isabella Cruz', '+63 2 9999 4321');

-- Employer 4: DataTech Solutions
INSERT INTO users (email, password, user_type, is_active, profile_completed, created_at) VALUES
('recruitment@datatechsolutions.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy', 'employer', 1, 1, NOW());

INSERT INTO employer_profiles (user_id, company_name, company_description, company_website, company_size, industry, location, contact_person, phone) VALUES
(10, 'DataTech Solutions', 'Data analytics and AI solutions company helping businesses make data-driven decisions. We build custom machine learning models and analytics platforms for enterprises.', 'https://datatechsolutions.com', '51-200', 'Technology', 'Cebu Business Park, Cebu, Philippines', 'Roberto Fernandez', '+63 32 234 5678');

-- ============================================
-- JOBS (Posted by Employers) - All in PHP
-- ============================================

-- Job 1: Senior PHP Developer (TechHub Manila)
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(1, 1, 'Senior PHP Developer', 
'We are looking for an experienced PHP Developer to join our growing team. You will be responsible for developing high-quality web applications and collaborating with our talented team of developers.',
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
'senior', 'full-time', 'Makati City, Philippines', 'hybrid', 60000, 90000, 'PHP', 
'• Health insurance (HMO)
• 15 days paid vacation leave
• Performance bonuses
• Flexible working hours
• Remote work options
• Learning and development budget
• Company events and team building', 
DATE_ADD(CURDATE(), INTERVAL 30 DAY), 2, 'active', DATE_SUB(NOW(), INTERVAL 5 DAY));

-- Add skills for Job 1
INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(1, 4, 1, 'expert'),      -- PHP (Required)
(1, 17, 1, 'advanced'),   -- Laravel (Required)
(1, 21, 1, 'advanced'),   -- MySQL (Required)
(1, 1, 1, 'intermediate'), -- JavaScript (Required)
(1, 31, 0, 'intermediate'), -- Git
(1, 13, 0, 'intermediate'); -- React

-- Job 2: Full Stack Developer (TechHub Manila)
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(1, 1, 'Full Stack Web Developer', 
'Join our team as a Full Stack Developer! Work on exciting projects using modern technologies. Perfect opportunity for developers who love both frontend and backend development.',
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
'intermediate', 'full-time', 'Makati City, Philippines', 'hybrid', 40000, 60000, 'PHP',
'• HMO coverage
• 13th month pay
• Annual salary increase
• Flexible schedule
• Work from home setup
• Free snacks and coffee',
DATE_ADD(CURDATE(), INTERVAL 45 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 3 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(2, 4, 1, 'advanced'),     -- PHP (Required)
(2, 1, 1, 'advanced'),     -- JavaScript (Required)
(2, 13, 1, 'intermediate'), -- React (Required)
(2, 21, 1, 'intermediate'), -- MySQL (Required)
(2, 11, 1, 'intermediate'), -- HTML (Required)
(2, 12, 1, 'intermediate'); -- CSS (Required)

-- Job 3: Frontend Developer (Digital Innovations)
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(2, 1, 'Frontend Developer (React)', 
'We''re seeking a talented Frontend Developer to create amazing user experiences. If you''re passionate about React and modern web technologies, we want to hear from you!',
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
'intermediate', 'full-time', 'BGC, Taguig, Philippines', 'remote', 35000, 55000, 'PHP',
'• Competitive salary
• Remote work flexibility
• Health insurance
• Annual bonus
• Learning allowance
• Modern equipment provided',
DATE_ADD(CURDATE(), INTERVAL 25 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 7 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(3, 13, 1, 'advanced'),    -- React (Required)
(3, 1, 1, 'advanced'),     -- JavaScript (Required)
(3, 11, 1, 'intermediate'), -- HTML (Required)
(3, 12, 1, 'intermediate'), -- CSS (Required)
(3, 31, 0, 'beginner');    -- Git

-- Job 4: UI/UX Designer (Creative Design Studio)
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(3, 8, 'UI/UX Designer', 
'Creative Design Studio is looking for a talented UI/UX Designer to join our award-winning team. Create beautiful and functional designs for web and mobile applications.',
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
'intermediate', 'full-time', 'Quezon City, Philippines', 'hybrid', 38000, 58000, 'PHP',
'• HMO with dependent coverage
• Creative work environment
• Latest design tools and software
• Flexible hours
• Hybrid work setup
• Professional development opportunities',
DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 4 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(4, 36, 1, 'advanced'),    -- Figma (Required)
(4, 38, 1, 'expert'),      -- UI/UX Design (Required)
(4, 34, 0, 'intermediate'), -- Adobe Photoshop
(4, 35, 0, 'intermediate'); -- Adobe Illustrator

-- Job 5: Junior Web Developer (Digital Innovations)
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(2, 1, 'Junior Web Developer', 
'Great opportunity for fresh graduates or entry-level developers! Join our team and grow your skills in a supportive environment. We provide mentorship and training.',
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
'entry', 'full-time', 'BGC, Taguig, Philippines', 'on-site', 20000, 30000, 'PHP',
'• Entry-level salary with growth potential
• Training and mentorship program
• Health insurance after probation
• 13th month pay
• Fun work environment
• Career advancement opportunities',
DATE_ADD(CURDATE(), INTERVAL 35 DAY), 2, 'active', DATE_SUB(NOW(), INTERVAL 2 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(5, 11, 1, 'intermediate'), -- HTML (Required)
(5, 12, 1, 'intermediate'), -- CSS (Required)
(5, 1, 1, 'beginner'),     -- JavaScript (Required)
(5, 4, 0, 'beginner'),     -- PHP
(5, 21, 0, 'beginner');    -- MySQL

-- Job 6: Python Developer (DataTech Solutions)
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(4, 1, 'Python Developer (Django)', 
'DataTech Solutions is seeking an experienced Python Developer to work on data analytics platforms. Join our team in Cebu and work with cutting-edge technologies!',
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
'senior', 'full-time', 'Cebu Business Park, Cebu, Philippines', 'hybrid', 55000, 80000, 'PHP',
'• Competitive salary package
• HMO with free dependent
• Annual performance bonus
• Relocation assistance (if needed)
• Modern office in Cebu
• Work-life balance',
DATE_ADD(CURDATE(), INTERVAL 40 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 6 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(6, 2, 1, 'expert'),       -- Python (Required)
(6, 18, 1, 'advanced'),    -- Django (Required)
(6, 22, 1, 'intermediate'), -- PostgreSQL (Required)
(6, 50, 0, 'intermediate'); -- Data Analysis

-- Job 7: WordPress Developer (TechHub Manila)
INSERT INTO jobs (employer_id, category_id, title, description, requirements, responsibilities, experience_level, employment_type, location, remote_option, salary_min, salary_max, salary_currency, benefits, application_deadline, positions_available, status, created_at) VALUES
(1, 1, 'WordPress Developer', 
'Looking for a WordPress expert to develop custom themes and plugins for our clients. Great opportunity to work on diverse projects.',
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
'intermediate', 'full-time', 'Makati City, Philippines', 'hybrid', 32000, 48000, 'PHP',
'• HMO coverage
• Quarterly bonuses
• Flexible working hours
• Remote work options
• Training opportunities
• Team activities',
DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1, 'active', DATE_SUB(NOW(), INTERVAL 8 DAY));

INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES
(7, 20, 1, 'advanced'),    -- WordPress (Required)
(7, 4, 1, 'advanced'),     -- PHP (Required)
(7, 11, 1, 'intermediate'), -- HTML (Required)
(7, 12, 1, 'intermediate'), -- CSS (Required)
(7, 1, 1, 'intermediate'); -- JavaScript (Required)

-- ============================================
-- UPDATE CURRENCY IN CONFIG (Note for user)
-- ============================================

-- Note: Update config/config.php to change default currency display
-- The formatSalary function can be modified to show ₱ symbol

SELECT '===========================================' AS '';
SELECT 'SAMPLE DATA INSERTED SUCCESSFULLY!' AS '';
SELECT '===========================================' AS '';
SELECT '' AS '';
SELECT 'LOGIN CREDENTIALS (Password: test123)' AS '';
SELECT '-------------------------------------------' AS '';
SELECT 'APPLICANTS:' AS '';
SELECT '  maria.santos@email.com - Intermediate Web Dev' AS '';
SELECT '  juan.delacruz@email.com - Senior Full Stack' AS '';
SELECT '  ana.reyes@email.com - UI/UX Designer' AS '';
SELECT '  carlos.mendoza@email.com - Python Developer' AS '';
SELECT '  sofia.garcia@email.com - Junior Developer' AS '';
SELECT '  ramon.diaz@email.com - Full Stack (Polomolok)' AS '';
SELECT '' AS '';
SELECT 'EMPLOYERS:' AS '';
SELECT '  hr@techhubmanila.com - TechHub Manila' AS '';
SELECT '  careers@digitalinnovations.ph - Digital Innovations' AS '';
SELECT '  jobs@creativedesignstudio.ph - Creative Design Studio' AS '';
SELECT '  recruitment@datatechsolutions.com - DataTech Solutions' AS '';
SELECT '' AS '';
SELECT '7 ACTIVE JOBS POSTED (All salaries in PHP)' AS '';
SELECT '===========================================' AS '';
