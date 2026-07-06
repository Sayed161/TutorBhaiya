-- ============================================================
-- FILE: update_db.sql (Database updates for Course details/buying)
-- ============================================================

-- Add columns if they do not exist
ALTER TABLE courses ADD COLUMN price DECIMAL(10,2) DEFAULT 0.00;
ALTER TABLE courses ADD COLUMN description TEXT;
ALTER TABLE courses ADD COLUMN what_learn TEXT;
ALTER TABLE courses ADD COLUMN roadmap TEXT;

-- Create enrollments table
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    price_paid DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_course (user_id, course_id)
);

-- Populate rich data for existing courses
UPDATE courses SET 
    price = 49.99,
    description = 'Master the basics of programming from scratch. This course covers variables, loops, functions, and object-oriented programming concepts using modern languages.',
    what_learn = 'Understand core programming logic & syntax\nLearn OOP design principles\nWrite clean, readable code\nSolve algorithmic problems',
    roadmap = 'Phase 1: Programming Basics & Logic\nPhase 2: Data Structures & OOP\nPhase 3: Building Real-World Applications'
WHERE id = 1;

UPDATE courses SET 
    price = 79.99,
    description = 'Deep dive into database design, advanced SQL querying, transaction management, indexing, query optimization, and NoSQL databases.',
    what_learn = 'Design normalized database schemas\nWrite complex SQL queries & joins\nOptimize query performance with indexing\nUnderstand ACID properties and transactions',
    roadmap = 'Phase 1: Relational Modeling & Normalization\nPhase 2: Advanced SQL & Indexing\nPhase 3: NoSQL Databases & Query Tuning'
WHERE id = 2;

UPDATE courses SET 
    price = 39.99,
    description = 'Prepare for your IELTS writing test with expert strategies, vocabulary, sample essays, and feedback on task response, coherence, and grammar.',
    what_learn = 'Structure academic essays successfully\nUse high-band vocabulary and expressions\nUnderstand writing descriptors & marking criteria\nWrite reports for diagrams and charts',
    roadmap = 'Phase 1: Task 1 Writing Strategies\nPhase 2: Task 2 Essay Writing\nPhase 3: Practice & Essay Evaluation'
WHERE id = 3;

UPDATE courses SET 
    price = 99.99,
    description = 'A comprehensive A-Level math course covering algebra, calculus, vectors, trigonometry, and probability. Perfect for exam prep.',
    what_learn = 'Solve complex algebraic equations\nApply differential and integral calculus\nWork with vectors and matrices\nAnalyze statistics & probability distributions',
    roadmap = 'Phase 1: Pure Mathematics Foundations\nPhase 2: Trigonometry & Calculus\nPhase 3: Mechanics, Statistics & Exam Prep'
WHERE id = 4;

UPDATE courses SET 
    price = 149.99,
    description = 'Go from zero to a job-ready full stack developer. Learn HTML, CSS, JavaScript, React, Node.js, Express, and database integration.',
    what_learn = 'Build responsive frontends with React\nDevelop RESTful APIs with Node & Express\nImplement user auth and database sync\nDeploy production-grade applications',
    roadmap = 'Phase 1: Frontend Development (HTML/CSS/JS/React)\nPhase 2: Backend & Database (Node/Express/SQL)\nPhase 3: Full-Stack Integration & Deployment'
WHERE id = 5;

UPDATE courses SET 
    price = 59.99,
    description = 'Cover the fundamental concepts of O-Level Physics, including mechanics, waves, thermodynamics, electromagnetism, and nuclear physics.',
    what_learn = 'Master physical quantities and measurement\nAnalyze forces, energy, and work\nUnderstand light & sound wave mechanics\nApply electricity & magnetism principles',
    roadmap = 'Phase 1: General Physics & Mechanics\nPhase 2: Thermal Physics & Waves\nPhase 3: Electromagnetism & Modern Physics'
WHERE id = 6;

UPDATE courses SET 
    price = 69.99,
    description = 'Explore classic and contemporary English literature. Analyze themes, characters, structures, and literary devices in prominent novels, plays, and poetry.',
    what_learn = 'Analyze literary themes and structures\nUnderstand context, narrative styles & poetry forms\nWrite high-scoring critical analysis essays\nInterpret complex literary devices',
    roadmap = 'Phase 1: Poetry & Short Stories Analysis\nPhase 2: Classic Drama & Plays\nPhase 3: Novel Studies & Literary Criticism'
WHERE id = 7;
