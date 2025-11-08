========================================
SAMPLE DATA - QUICK START GUIDE
========================================

HOW TO IMPORT SAMPLE DATA:

1. First, import the main schema:
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Click "Import"
   - Choose: schema.sql
   - Click "Go"

2. Then, import the sample data:
   - Click "Import" again
   - Choose: sample_data.sql
   - Click "Go"

========================================
LOGIN CREDENTIALS
========================================

Password for ALL accounts: test123

APPLICANTS (Job Seekers):
--------------------------
1. maria.santos@email.com
   - Intermediate Web Developer
   - Skills: PHP, JavaScript, React, MySQL
   - Location: Manila
   - Salary: ₱30,000 - ₱50,000

2. juan.delacruz@email.com
   - Senior Full Stack Developer
   - Skills: JavaScript, PHP, React, Vue.js, Laravel
   - Location: Quezon City
   - Salary: ₱60,000 - ₱90,000

3. ana.reyes@email.com
   - UI/UX Designer
   - Skills: Figma, Adobe Creative Suite, UI/UX
   - Location: Makati
   - Salary: ₱35,000 - ₱55,000

4. carlos.mendoza@email.com
   - Python Developer
   - Skills: Python, Django, Machine Learning
   - Location: Cebu City
   - Salary: ₱55,000 - ₱80,000

5. sofia.garcia@email.com
   - Junior Developer (Entry Level)
   - Skills: HTML, CSS, JavaScript (Basic)
   - Location: Davao City
   - Salary: ₱18,000 - ₱28,000

EMPLOYERS (Companies):
----------------------
1. hr@techhubmanila.com
   Company: TechHub Manila
   Industry: Technology
   Location: Makati City
   Posted: 4 jobs

2. careers@digitalinnovations.ph
   Company: Digital Innovations Inc
   Industry: Technology
   Location: BGC, Taguig
   Posted: 2 jobs

3. jobs@creativedesignstudio.ph
   Company: Creative Design Studio
   Industry: Design
   Location: Quezon City
   Posted: 1 job

4. recruitment@datatechsolutions.com
   Company: DataTech Solutions
   Industry: Technology
   Location: Cebu Business Park
   Posted: 1 job

========================================
JOBS POSTED (All in PHP Currency)
========================================

1. Senior PHP Developer
   - TechHub Manila
   - Salary: ₱60,000 - ₱90,000
   - Required: PHP, Laravel, MySQL, JavaScript
   - Experience: Senior
   - MATCHES: Juan Dela Cruz

2. Full Stack Web Developer
   - TechHub Manila
   - Salary: ₱40,000 - ₱60,000
   - Required: PHP, JavaScript, React, MySQL
   - Experience: Intermediate
   - MATCHES: Maria Santos, Juan Dela Cruz

3. Frontend Developer (React)
   - Digital Innovations
   - Salary: ₱35,000 - ₱55,000
   - Required: React, JavaScript, HTML, CSS
   - Experience: Intermediate
   - MATCHES: Maria Santos, Juan Dela Cruz

4. UI/UX Designer
   - Creative Design Studio
   - Salary: ₱38,000 - ₱58,000
   - Required: Figma, UI/UX Design
   - Experience: Intermediate
   - MATCHES: Ana Reyes

5. Junior Web Developer
   - Digital Innovations
   - Salary: ₱20,000 - ₱30,000
   - Required: HTML, CSS, JavaScript
   - Experience: Entry Level
   - MATCHES: Sofia Garcia

6. Python Developer (Django)
   - DataTech Solutions
   - Salary: ₱55,000 - ₱80,000
   - Required: Python, Django, PostgreSQL
   - Experience: Senior
   - MATCHES: Carlos Mendoza

7. WordPress Developer
   - TechHub Manila
   - Salary: ₱32,000 - ₱48,000
   - Required: WordPress, PHP, HTML, CSS, JS
   - Experience: Intermediate
   - MATCHES: Maria Santos, Juan Dela Cruz

========================================
TESTING THE SMART MATCHING SYSTEM
========================================

Example Test Flow:

1. Login as Maria Santos (maria.santos@email.com)
   Password: test123
   
2. Go to Dashboard
   - You'll see 3-4 matched jobs
   - All jobs match her skills
   - Match percentages are displayed
   
3. View "Full Stack Web Developer" job
   - Shows 100% match (has all required skills)
   - See which skills you have
   - Apply for the job

4. Logout and login as Employer
   (hr@techhubmanila.com / test123)
   
5. Go to Applications
   - See Maria's application
   - Update status to "Interview"
   
6. Login back as Maria
   - See updated application status

========================================
CURRENCY DISPLAY
========================================

All salaries are now in Philippine Peso (₱):
- Database: salary_currency = 'PHP'
- Display: ₱ symbol (peso sign)
- Format: ₱30,000 - ₱50,000

The system now defaults to PHP currency.
You can still use USD, EUR, or GBP if needed.

========================================
NOTES
========================================

✓ All profiles are complete
✓ All applicants have skills added
✓ Jobs are actively posted
✓ Smart matching algorithm will work
✓ Realistic Philippine data
✓ Ready to test full workflow

========================================

Enjoy testing the JobFinder system! 🇵🇭
