CREATE DATABASE IF NOT EXISTS phishguard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phishguard;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS lesson_completions;
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS lessons;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  username VARCHAR(40) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE courses (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(100) NOT NULL,
  title VARCHAR(160) NOT NULL,
  description TEXT NOT NULL,
  category VARCHAR(80) NOT NULL,
  level VARCHAR(40) NOT NULL DEFAULT 'Beginner',
  duration VARCHAR(40) NOT NULL DEFAULT '35 min',
  icon VARCHAR(20) NOT NULL DEFAULT '🛡️',
  accent VARCHAR(30) NOT NULL DEFAULT 'green',
  status ENUM('published','hidden','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_courses_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE lessons (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  course_id BIGINT UNSIGNED NOT NULL,
  lesson_order SMALLINT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  duration VARCHAR(30) NOT NULL DEFAULT '8 min',
  content LONGTEXT NOT NULL,
  key_takeaway VARCHAR(500) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_course_lesson_order (course_id, lesson_order),
  CONSTRAINT fk_lessons_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  course_id BIGINT UNSIGNED NOT NULL,
  enrolled_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_user_course (user_id, course_id),
  CONSTRAINT fk_enrollments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_enrollments_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE lesson_completions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  lesson_id BIGINT UNSIGNED NOT NULL,
  completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_user_lesson (user_id, lesson_id),
  CONSTRAINT fk_completions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_completions_lesson FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO courses (id, slug, title, description, category, level, duration, icon, accent, status) VALUES
(1, 'phishing-fundamentals', 'Phishing Fundamentals', 'Learn the anatomy of a phishing attack and the red flags hiding in plain sight.', 'Phishing', 'Beginner', '38 min', '🎣', 'green', 'published'),
(2, 'email-security-essentials', 'Email Security Essentials', 'Build practical habits for handling suspicious messages, links, and attachments.', 'Email security', 'Beginner', '45 min', '✉️', 'blue', 'published'),
(3, 'social-engineering', 'Social Engineering', 'Understand the human tactics attackers use to earn trust and create urgency.', 'Human risk', 'Beginner', '42 min', '🧠', 'purple', 'published');

INSERT INTO lessons (id, course_id, lesson_order, title, duration, content, key_takeaway) VALUES
(1, 1, 1, 'What phishing looks like', '8 min', 'Phishing is a form of social engineering in which an attacker pretends to be a trusted person or organization to persuade someone to reveal information, open a harmful attachment, or visit a deceptive website.\n\nMessages may arrive by email, text message, social media, or collaboration tools. The channel changes, but the goal is usually the same: get the recipient to act before checking whether the request is genuine.\n\nA message can look polished and still be fraudulent. Spelling mistakes are not required for a phishing attempt to be dangerous.', 'Pause when a message asks you to reveal information, open an attachment, or act urgently. Check the request using a trusted channel.'),
(2, 1, 2, 'Spot the warning signs', '12 min', 'Look for unexpected requests, unusual sender addresses, mismatched links, unexpected attachments, and pressure to act immediately. A familiar display name is not proof that the sender is genuine.\n\nBefore clicking, hover over a link on a computer or use the link preview on a mobile device. Compare the actual destination with the organization’s known website. Be cautious of misspelled domains, extra words, and unrelated web addresses.\n\nTreat unexpected invoices, password alerts, delivery notices, and document-sharing invitations carefully, especially when they ask you to sign in or provide payment details.', 'Check the sender address and the real link destination. Do not rely on the display name or message design.'),
(3, 1, 3, 'Verify before you respond', '9 min', 'When a message requests money, credentials, personal data, or a change to payment details, verify it independently. Use a phone number, bookmark, or contact method you already know—not the contact details supplied in the suspicious message.\n\nIf you are unsure, do not reply, click, download, or forward the message to colleagues. Report it through your organization’s approved security process. If you already interacted with it, report that promptly so the security team can help limit the impact.', 'Use a separate, trusted channel to verify unusual requests. Report suspicious messages instead of engaging with them.'),
(4, 2, 1, 'Handle links safely', '10 min', 'Unexpected links are a common way to send people to fake sign-in pages or harmful downloads. Read the full destination before opening a link. On a desktop, hover to preview it; on a phone, press and hold only when it is safe to preview the address.\n\nWhen a message claims that your account needs attention, open the service using a saved bookmark or type its known address yourself. Avoid signing in through a link in an unexpected message.', 'For account alerts, go directly to the service using a trusted bookmark or known address.'),
(5, 2, 2, 'Attachments and downloads', '12 min', 'An attachment can contain a harmful document, script, or link. Be cautious with unexpected files, even when the message appears to come from someone you know. Attackers sometimes impersonate coworkers or compromise real accounts.\n\nDo not enable macros or bypass security warnings just because a document tells you to. Confirm unexpected files with the sender through a separate channel and follow your organization’s malware-reporting procedure.', 'Never bypass a security warning or enable active content just because an attachment asks you to.'),
(6, 2, 3, 'Protect your account', '8 min', 'Use a unique password for each important service and enable multi-factor authentication wherever it is available. A password manager can help create and store strong, unique passwords.\n\nNever approve an unexpected multi-factor authentication prompt. Repeated prompts can be a sign that someone already knows your password and is trying to get you to approve their sign-in.', 'Use unique passwords and multi-factor authentication, and reject sign-in prompts you did not initiate.'),
(7, 3, 1, 'The psychology of urgency', '9 min', 'Social engineering relies on human reactions such as urgency, curiosity, fear, helpfulness, and respect for authority. An attacker may claim that an account will be closed, a delivery will be missed, or a senior leader needs immediate help.\n\nUrgency is a reason to slow down, not a reason to skip verification. Legitimate requests should withstand a reasonable check through a trusted channel.', 'When a request creates pressure, pause and verify it before acting.'),
(8, 3, 2, 'Impersonation and pretexting', '11 min', 'An impersonator may pretend to be a manager, vendor, technical support worker, or a colleague. They may use public information to make the story feel convincing. Pretexting is the use of a fabricated scenario to persuade someone to share information or take an action.\n\nConfirm unusual requests using contact information you already have. Do not treat a familiar name, profile picture, or writing style as sufficient proof of identity.', 'Verify identity independently, especially before sharing sensitive information or changing payment details.'),
(9, 3, 3, 'Build a verification habit', '10 min', 'A simple verification routine can interrupt many social engineering attempts: pause, identify what the person is asking for, check whether the request is expected, and confirm it using a trusted channel.\n\nIf something feels wrong, stop and ask your security team or supervisor for help. Reporting an attempted scam is useful even when you did not click anything.', 'Make independent verification a normal step for sensitive or unusual requests.');
