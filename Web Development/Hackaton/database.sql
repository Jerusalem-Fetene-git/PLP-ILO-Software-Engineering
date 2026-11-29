CREATE DATABASE IF NOT EXISTS mekatet_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mekatet_db;

-- 1. Users (Refugees, Employers, Mentors)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('refugee', 'employer', 'mentor') NOT NULL DEFAULT 'refugee',
    origin_country VARCHAR(100) DEFAULT 'Sudan',
    ethiopia_location VARCHAR(120) DEFAULT 'Addis Ababa',
    company_name VARCHAR(150) NULL,
    languages VARCHAR(255) DEFAULT 'English, Arabic',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Skills Passports (Track 1: Credential Verification & TVET/ETA Mapping)
CREATE TABLE skills_passports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    profession VARCHAR(150) NOT NULL,
    years_exp INT DEFAULT 1,
    prior_credential VARCHAR(255) DEFAULT 'Foreign Degree (Paperwork Missing/Unauthenticated)',
    ethiopian_tvet_equivalent VARCHAR(150) NOT NULL,
    evidence_summary TEXT,
    ai_verified_score INT DEFAULT 0,
    competency_tags JSON,
    strengths TEXT,
    gaps_to_bridge TEXT,
    passport_slug VARCHAR(120) NOT NULL UNIQUE,
    is_verified TINYINT(1) DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. AI Assessments History
CREATE TABLE assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    profession VARCHAR(150) NOT NULL,
    questions_json JSON NOT NULL,
    answers_json JSON NOT NULL,
    ai_feedback_json JSON NOT NULL,
    score INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Legal & Financial Compliance Records (Track 2: Directive 1019/2024 & Fayda)
CREATE TABLE compliance_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    has_rrs_id TINYINT(1) DEFAULT 0,
    has_fayda_id TINYINT(1) DEFAULT 0,
    fayda_last4 VARCHAR(4) DEFAULT '',
    has_tin TINYINT(1) DEFAULT 0,
    has_bank_telebirr TINYINT(1) DEFAULT 0,
    readiness_score INT DEFAULT 0,
    action_plan_json JSON,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Opportunities (Track 3: ILO R-208 Apprenticeships, Local & Remote Roles)
CREATE TABLE opportunities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employer_id INT NOT NULL,
    company_name VARCHAR(150) NOT NULL,
    title VARCHAR(180) NOT NULL,
    opp_type ENUM('apprenticeship', 'full_time', 'remote_contract') DEFAULT 'apprenticeship',
    location VARCHAR(120) NOT NULL,
    required_skills VARCHAR(255) NOT NULL,
    stipend_etb VARCHAR(80) NOT NULL,
    duration_weeks INT DEFAULT 12,
    ilo_r208_compliant TINYINT(1) DEFAULT 1,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Applications
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    opportunity_id INT NOT NULL,
    refugee_id INT NOT NULL,
    match_score INT DEFAULT 75,
    status ENUM('pending', 'shortlisted', 'accepted') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_app (opportunity_id, refugee_id),
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE,
    FOREIGN KEY (refugee_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- SEED REALISTIC ETHIOPIAN DEMO DATA
-- Password for all demo accounts: demo1234
-- ==========================================
INSERT INTO users (id, full_name, email, password_hash, role, origin_country, ethiopia_location, company_name, languages) VALUES
(1, 'Tariq Al-Mansoor', 'tariq@mekatet.et', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'refugee', 'Sudan', 'Addis Ababa (Bole)', NULL, 'Arabic, English, Basic Amharic'),
(2, 'Selamawit Tekle', 'selamawit@mekatet.et', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'refugee', 'Eritrea', 'Addis Ababa (Kirkos)', NULL, 'Tigrinya, Amharic, English'),
(3, 'Abdi Hassan', 'abdi@mekatet.et', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'refugee', 'Somalia', 'Jigjiga (Somali Region)', NULL, 'Somali, English, Arabic'),
(4, 'Dawit Bekele', 'hr@habeshabuild.et', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer', 'Ethiopia', 'Addis Ababa', 'Habesha Build & Engineering PLC', 'Amharic, English'),
(5, 'Rahel Tesfaye', 'talent@addispay.et', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer', 'Ethiopia', 'Addis Ababa', 'AddisPay FinTech Solutions', 'Amharic, English'),
(6, 'Dr. Liban Farah', 'jobs@hornhealth.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer', 'Ethiopia', 'Jigjiga', 'Horn Humanitarian Health Partners', 'Somali, Amharic, English');

INSERT INTO skills_passports (user_id, profession, years_exp, prior_credential, ethiopian_tvet_equivalent, evidence_summary, ai_verified_score, competency_tags, strengths, gaps_to_bridge, passport_slug, is_verified) VALUES
(1, 'Civil & Structural Engineer', 6, 'B.Sc. Civil Engineering (University of Khartoum - Originals Lost)', 'ETA Bachelor Equivalence / MoLS TVET Level V', '6 years supervising reinforced concrete structures and drainage infrastructure.', 89, '["Structural Load Analysis", "AutoCAD", "Concrete Mix Design", "Site QA/QC", "Bill of Quantities"]', 'Strong command of seismic-resilient concrete ratios and site safety protocols.', 'Familiarize with Ethiopian Building Code Standard (EBCS) seismic zone norms.', 'tariq-civil-eth-01', 1),
(2, 'Full-Stack Software Developer', 4, 'B.Sc. Computer Science (Asmara - Unauthenticated Copy)', 'ETA Bachelor Equivalence / MoLS IT Level IV-V', 'Built REST APIs, React dashboards, and mobile payment integrations.', 93, '["JavaScript", "PHP", "MySQL", "REST APIs", "Tailwind CSS", "Payment Gateways"]', 'Clean database normalization and strong security awareness for fintech integrations.', 'Gain hands-on familiarity with EthSwitch and Telebirr merchant APIs.', 'selamawit-dev-eth-02', 1),
(3, 'Registered Clinical Nurse', 5, 'Diploma in Nursing (Mogadishu)', 'MoLS Health Extension / Nursing TVET Level IV', '5 years emergency triage, maternal care, and immunization tracking.', 84, '["Patient Triage", "Maternal Care", "Vaccination Cold-Chain", "Public Health", "Medical Records"]', 'Excellent community triage workflow and maternal health emergency protocols.', 'Complete Ethiopian Health Professionals Licensing orientation.', 'abdi-nurse-eth-03', 1);

INSERT INTO compliance_records (user_id, has_rrs_id, has_fayda_id, fayda_last4, has_tin, has_bank_telebirr, readiness_score, action_plan_json) VALUES
(1, 1, 1, '4829', 1, 1, 100, '["All core Ethiopian onboarding steps complete. Eligible for formal employment under Directive No. 1019/2024."]'),
(2, 1, 1, '9104', 1, 1, 100, '["All core Ethiopian onboarding steps complete. Ready for immediate fintech contracting or full-time onboarding."]'),
(3, 1, 0, '', 0, 0, 25, '["Visit RRS/NIDP Fayda integration desk in Jigjiga to obtain your 12-digit Fayda Digital ID.", "Use your Fayda ID to register a TIN with the Regional Revenue Bureau.", "Open a Commercial Bank of Ethiopia (CBE) or Telebirr account (Fayda mandatory since Jan 2026)."]');

INSERT INTO opportunities (employer_id, company_name, title, opp_type, location, required_skills, stipend_etb, duration_weeks, ilo_r208_compliant, description) VALUES
(4, 'Habesha Build & Engineering PLC', 'Junior Site Structural Engineer (Returnship)', 'apprenticeship', 'Addis Ababa (Bole)', 'Structural Load Analysis, AutoCAD, Concrete Mix Design, Site QA/QC', '14,000 ETB / month', 12, 1, '12-week ILO R-208 structured returnship mentoring displaced engineers on Ethiopian Building Code Standards (EBCS) with pathway to full-time contract.'),
(5, 'AddisPay FinTech Solutions', 'Backend & Payment Integration Developer', 'full_time', 'Addis Ababa / Hybrid', 'PHP, MySQL, JavaScript, REST APIs, Payment Gateways', '28,000 ETB / month', 24, 1, 'Build scalable Telebirr and CBE Birr merchant connectors. Open to recognized refugees holding Fayda ID & TIN under Directive 1019/2024.'),
(6, 'Horn Humanitarian Health Partners', 'Community Health & Triage Fellow', 'apprenticeship', 'Jigjiga (Somali Region)', 'Patient Triage, Maternal Care, Public Health, Medical Records', '12,500 ETB / month', 16, 1, 'Support host and displaced community clinics in Somali Region with structured clinical mentorship.'),
(5, 'AddisPay FinTech Solutions', 'Remote QA & Data Operations Analyst', 'remote_contract', 'Remote (Ethiopia-wide)', 'JavaScript, MySQL, Medical Records, Bill of Quantities', '18,000 ETB / month', 12, 1, 'Flexible remote contract paid monthly via Telebirr or CBE bank transfer.');

INSERT INTO applications (opportunity_id, refugee_id, match_score, status) VALUES
(1, 1, 94, 'shortlisted'),
(2, 2, 96, 'accepted'),
(3, 3, 91, 'pending');