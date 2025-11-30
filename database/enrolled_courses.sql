CREATE TABLE IF NOT EXISTS `enrolled_courses` (
  `enroll_id` int(11) NOT NULL AUTO_INCREMENT,
  `stu_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enroll_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`enroll_id`),
  FOREIGN KEY (`stu_id`) REFERENCES `student`(`stu_id`),
  FOREIGN KEY (`course_id`) REFERENCES `course`(`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 