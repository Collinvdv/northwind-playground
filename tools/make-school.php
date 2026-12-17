<?php
/**
 * Writes School.sql: the "school" database, a second practice/exam database
 * next to Northwind with the same number of tables (13) and the same kind of
 * shapes: lookup tables, a table that points to itself (Teachers.ReportsTo),
 * link tables with a composite key (CourseTeachers, StudentClubs), a large
 * fact table (Enrollments), money (Payments, Salary), dates, booleans, NULLs.
 *
 *   php tools/make-school.php            (writes School.sql in the project root)
 *
 * The data is made up and the same on every run (fixed seed), so the model
 * answers of an exam keep returning the same rows. Change the seed or the
 * lists below, run again and re-import to get another data set.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Command line only.\n");
}

mt_srand(20261217);

function pick(array $list): mixed
{
    return $list[mt_rand(0, count($list) - 1)];
}

/** A date between two dates (inclusive), as Y-m-d. */
function dateBetween(string $from, string $to): string
{
    return date('Y-m-d', mt_rand(strtotime($from), strtotime($to)));
}

function sqlValue(mixed $v): string
{
    if ($v === null) {
        return 'NULL';
    }
    if (is_int($v) || is_float($v)) {
        return (string) $v;
    }
    return "'" . str_replace(["\\", "'"], ["\\\\", "''"], (string) $v) . "'";
}

/** INSERT statements for one table, 100 rows per statement. */
function inserts(string $table, array $columns, array $rows): string
{
    $out = '';
    foreach (array_chunk($rows, 100) as $chunk) {
        $out .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES\n";
        $out .= implode(",\n", array_map(fn(array $r) => '    (' . implode(', ', array_map('sqlValue', $r)) . ')', $chunk)) . ";\n";
    }
    return $out . "\n";
}

$firstNames = ['Emma', 'Noah', 'Louise', 'Arthur', 'Olivia', 'Liam', 'Mila', 'Jules', 'Marie', 'Adam', 'Elena', 'Lucas', 'Julia', 'Finn', 'Anna',
    'Mathis', 'Nora', 'Victor', 'Lotte', 'Vince', 'Ella', 'Leon', 'Fien', 'Stan', 'Hanne', 'Wout', 'Amber', 'Seppe', 'Lore', 'Robbe',
    'Yara', 'Milan', 'Sara', 'Daan', 'Laura', 'Thomas', 'Charlotte', 'Jonas', 'Elise', 'Simon', 'Ines', 'Bram', 'Zoë', 'Kobe', 'Lisa',
    'Ruben', 'Femke', 'Niels', 'Jana', 'Tibo', 'Amira', 'Youssef', 'Sofia', 'Mohamed', 'Lina', 'Ilias', 'Aya', 'Rayan', 'Noor', 'Senne'];
$lastNames = ['Peeters', 'Janssens', 'Maes', 'Jacobs', 'Mertens', 'Willems', 'Claes', 'Goossens', 'Wouters', 'De Smet', 'Dubois', 'Lambert',
    'Hermans', 'Van Damme', 'Michiels', 'De Backer', 'Smets', 'Martens', 'Vermeulen', 'Aerts', 'Lemmens', 'Pauwels', 'Segers', 'Hendrickx',
    'Verhoeven', 'Desmet', 'Claeys', 'Stevens', 'Van den Broeck', 'De Clercq', 'Cools', 'Bogaerts', 'Lenaerts', 'Geerts', 'Thys', 'Sterckx',
    'Verbeeck', 'Nijs', 'Van Hoof', 'Laenen', 'Dierckx', 'Vos', 'Bakker', 'Visser', 'De Vries', 'Jansen', 'El Amrani', 'Yilmaz', 'Schmidt', 'Moreau'];
// City, country, weight: most students live near a campus.
$places = [['Mechelen', 'Belgium', 16], ['Geel', 'Belgium', 14], ['Antwerpen', 'Belgium', 14], ['Turnhout', 'Belgium', 10], ['Lier', 'Belgium', 8],
    ['Leuven', 'Belgium', 6], ['Herentals', 'Belgium', 6], ['Mol', 'Belgium', 5], ['Brussel', 'Belgium', 4], ['Gent', 'Belgium', 3],
    ['Breda', 'Netherlands', 4], ['Eindhoven', 'Netherlands', 4], ['Tilburg', 'Netherlands', 2], ['Aachen', 'Germany', 2], ['Lille', 'France', 2]];
$placeBag = [];
foreach ($places as $i => [, , $weight]) {
    $placeBag = array_merge($placeBag, array_fill(0, $weight, $i));
}

// ---------------------------------------------------------------------------
// Lookup tables
// ---------------------------------------------------------------------------

$departments = [
    [1, 'Information Technology', 'A'], [2, 'Business', 'B'], [3, 'Languages', 'B'], [4, 'Mathematics', 'A'],
    [5, 'Sciences', 'C'], [6, 'Health Care', 'D'], [7, 'Engineering', 'C'], [8, 'Arts and Design', 'E'],
];

$campuses = [
    [1, 'Campus De Vest', 'Mechelen', 'Zandpoortvest 60'], [2, 'Campus Geel', 'Geel', 'Kleinhoefstraat 4'],
    [3, 'Campus Sanderus', 'Antwerpen', 'Molenstraat 8'], [4, 'Campus Turnhout', 'Turnhout', 'Campus Blairon 800'],
];

$programs = [
    [1, 'Applied Computer Science', 'Bachelor', 3, 1157.20], [2, 'Business Management', 'Bachelor', 3, 1157.20],
    [3, 'Nursing', 'Bachelor', 4, 1157.20], [4, 'Electromechanics', 'Bachelor', 3, 1157.20],
    [5, 'Interior Design', 'Bachelor', 3, 1284.60], [6, 'Biomedical Laboratory Technology', 'Bachelor', 3, 1157.20],
    [7, 'Programming', 'Associate', 2, 771.50], [8, 'Accounting Administration', 'Associate', 2, 771.50],
    [9, 'Internet of Things', 'Associate', 2, 771.50], [10, 'International Business', 'Bachelor', 3, 1412.00],
];

$clubs = [
    [1, 'Chess Club', 'Games', 15.00], [2, 'Football Team', 'Sport', 40.00], [3, 'Debating Society', 'Culture', 10.00],
    [4, 'Photography Club', 'Culture', 25.00], [5, 'Running Club', 'Sport', 20.00], [6, 'Coding Club', 'Technology', 0.00],
    [7, 'Board Game Night', 'Games', 5.00], [8, 'Theatre Group', 'Culture', 30.00], [9, 'Robotics Team', 'Technology', 35.00],
];

// ---------------------------------------------------------------------------
// Rooms: about ten per campus
// ---------------------------------------------------------------------------

$rooms = [];
$roomId = 0;
foreach ($campuses as [$campusId, , $city]) {
    $letter = $city[0];
    foreach ([1, 2, 3] as $floor) {
        for ($n = 1; $n <= ($campusId === 4 ? 2 : 3); $n++) {
            $type = pick(['Classroom', 'Classroom', 'Classroom', 'Lab', 'Auditorium']);
            $capacity = ['Classroom' => pick([24, 30, 36, 40, 48]), 'Lab' => pick([16, 20, 24]), 'Auditorium' => pick([90, 120, 180, 250])][$type];
            $rooms[] = [++$roomId, sprintf('%s%d.%02d', $letter, $floor, $n), $type, $capacity, $type === 'Auditorium' || mt_rand(1, 100) <= 70 ? 1 : 0, $campusId];
        }
    }
}

// ---------------------------------------------------------------------------
// Teachers: one director, a head per department, the others report to their head
// ---------------------------------------------------------------------------

$teachers = [];
$usedNames = [];
$newName = function () use (&$usedNames, $firstNames, $lastNames): array {
    do {
        $name = [pick($firstNames), pick($lastNames)];
    } while (isset($usedNames[implode(' ', $name)]));
    $usedNames[implode(' ', $name)] = true;
    return $name;
};
$teacherRow = function (int $id, string $title, int $department, ?int $reportsTo, int $minSalary, int $maxSalary) use ($newName, $places): array {
    [$first, $last] = $newName();
    return [$id, $first, $last, $title, dateBetween('1962-01-01', '1996-12-31'), dateBetween('2004-09-01', '2026-02-01'),
        $places[mt_rand(0, 9)][0], round(mt_rand($minSalary * 100, $maxSalary * 100) / 100, 2), $department, $reportsTo];
};
$teachers[] = $teacherRow(1, 'Director', 2, null, 6800, 7200);
$heads = [];
foreach ($departments as [$departmentId]) {
    $id = count($teachers) + 1;
    $heads[$departmentId] = $id;
    $teachers[] = $teacherRow($id, 'Head of Department', $departmentId, 1, 5200, 6100);
}
// More teachers in the big departments.
foreach ([1 => 5, 2 => 4, 3 => 3, 4 => 2, 5 => 3, 6 => 4, 7 => 3, 8 => 2] as $departmentId => $n) {
    for ($i = 0; $i < $n; $i++) {
        $title = pick(['Lecturer', 'Lecturer', 'Lecturer', 'Senior Lecturer', 'Assistant']);
        [$min, $max] = ['Lecturer' => [3600, 4700], 'Senior Lecturer' => [4500, 5400], 'Assistant' => [2900, 3500]][$title];
        $teachers[] = $teacherRow(count($teachers) + 1, $title, $departmentId, $heads[$departmentId], $min, $max);
    }
}

// ---------------------------------------------------------------------------
// Courses
// ---------------------------------------------------------------------------

$courseNames = [
    1 => ['Programming Basics', 'Databases', 'Web Development', 'Networks', 'Operating Systems', 'Cyber Security', 'Data Science', 'Software Testing', 'Cloud Computing', 'Mobile Apps'],
    2 => ['Marketing', 'Accounting', 'Business Law', 'Economics', 'Human Resources', 'Project Management', 'Entrepreneurship', 'Logistics'],
    3 => ['Business English', 'French for Beginners', 'German for Beginners', 'Spanish for Beginners', 'Communication Skills', 'Academic Writing'],
    4 => ['Statistics', 'Calculus', 'Linear Algebra', 'Discrete Mathematics', 'Financial Mathematics'],
    5 => ['Chemistry', 'Physics', 'Biology', 'Microbiology', 'Laboratory Techniques', 'Environmental Science'],
    6 => ['Anatomy', 'Pharmacology', 'Nursing Care', 'Health Psychology', 'First Aid', 'Medical Ethics', 'Nutrition'],
    7 => ['Electronics', 'Mechanics', 'Automation', 'Technical Drawing', 'Thermodynamics', 'Embedded Systems', 'Robotics'],
    8 => ['Drawing', 'Colour Theory', 'Design History', '3D Modelling', 'Furniture Design', 'Portfolio'],
];
$courses = [];
foreach ($courseNames as $departmentId => $names) {
    foreach ($names as $name) {
        $courses[] = [count($courses) + 1, $name, pick([3, 3, 4, 4, 5, 6, 6, 8, 9]), pick([1, 2]), mt_rand(1, 100) <= 25 ? 1 : 0, $departmentId];
    }
}
$courseDepartment = array_column($courses, 5, 0);

// Which departments a program takes its courses from (the first is its own).
$programDepartments = [1 => [1, 4, 3], 2 => [2, 3, 4], 3 => [6, 5, 3], 4 => [7, 4, 5], 5 => [8, 3, 2], 6 => [5, 6, 4], 7 => [1, 4], 8 => [2, 4], 9 => [1, 7], 10 => [2, 3]];

// ---------------------------------------------------------------------------
// CourseTeachers: one or two teachers of the course's department; a few teachers teach nothing
// ---------------------------------------------------------------------------

$teachersOfDepartment = [];
foreach ($teachers as $t) {
    if ($t[0] !== 1) {
        $teachersOfDepartment[$t[8]][] = $t[0];
    }
}
$idle = [15, 27, 33];   // teachers without a course (for "who teaches nothing" questions)
$courseTeachers = [];
$teachersOfCourse = [];
foreach ($courses as [$courseId, , , , , $departmentId]) {
    $candidates = array_values(array_diff($teachersOfDepartment[$departmentId], $idle));
    shuffle($candidates);
    foreach (array_slice($candidates, 0, mt_rand(1, 100) <= 35 ? 2 : 1) as $teacherId) {
        $courseTeachers[] = [$courseId, $teacherId];
        $teachersOfCourse[$courseId][] = $teacherId;
    }
}
sort($courseTeachers);

// ---------------------------------------------------------------------------
// Lessons: one or two weekly lessons per course
// ---------------------------------------------------------------------------

$lessons = [];
foreach ($courses as [$courseId]) {
    for ($i = 0, $n = mt_rand(1, 2); $i < $n; $i++) {
        $room = pick($rooms);
        $lessons[] = [count($lessons) + 1, $courseId, $room[0], pick($teachersOfCourse[$courseId]),
            pick(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']), pick(['08:30:00', '10:30:00', '13:30:00', '15:30:00']), pick([60, 90, 120, 120, 180])];
    }
}

// ---------------------------------------------------------------------------
// Students
// ---------------------------------------------------------------------------

$students = [];
for ($id = 1; $id <= 320; $id++) {
    [$first, $last] = [pick($firstNames), pick($lastNames)];
    [$city, $country] = $places[pick($placeBag)];
    $start = pick([2024, 2024, 2025, 2025, 2025, 2026, 2026, 2026]);   // the academic year they started
    $email = strtolower(preg_replace('/[^a-z]/i', '', iconv('UTF-8', 'ASCII//TRANSLIT', $first)) . '.' . preg_replace('/[^a-z]/i', '', $last)) . $id . '@student.school.example';
    $students[] = [$id, $first, $last, dateBetween(($start - 24) . '-01-01', ($start - 18) . '-08-31'), $city, $country, $email,
        mt_rand(1, 100) <= 15 ? null : sprintf('04%02d %02d %02d %02d', mt_rand(55, 99), mt_rand(0, 99), mt_rand(0, 99), mt_rand(0, 99)),
        dateBetween("$start-06-15", "$start-09-25"), mt_rand(1, 10)];
}

// ---------------------------------------------------------------------------
// Enrollments: per academic year a handful of courses; grades (out of 20) for finished years
// ---------------------------------------------------------------------------

$unusedCourses = [18, 34, 55];          // courses nobody ever takes
$noEnrollments = array_flip([7, 58, 121, 199, 240, 266, 301, 317]);   // students who registered but never enrolled
$enrollments = [];
foreach ($students as $s) {
    if (isset($noEnrollments[$s[0]])) {
        continue;
    }
    $startYear = (int) substr($s[8], 0, 4);
    $level = mt_rand(70, 150) / 10;    // how good this student is
    $taken = [];
    for ($year = $startYear; $year <= 2026; $year++) {
        $pool = [];
        foreach ($programDepartments[$s[9]] as $i => $departmentId) {
            foreach ($courses as $c) {
                if ($c[5] === $departmentId && !in_array($c[0], $unusedCourses, true) && !isset($taken[$c[0]])) {
                    $pool = array_merge($pool, array_fill(0, $i === 0 ? 3 : 1, $c[0]));
                }
            }
        }
        $pool = array_values(array_unique($pool) + $pool);
        shuffle($pool);
        foreach (array_slice(array_values(array_unique($pool)), 0, mt_rand(3, 6)) as $courseId) {
            $taken[$courseId] = true;
            $grade = $year === 2026 ? null : max(2, min(19, round($level + mt_rand(-45, 45) / 10)));
            // Half points now and then.
            if ($grade !== null && mt_rand(1, 100) <= 30 && $grade < 19) {
                $grade += 0.5;
            }
            $enrollments[] = [$s[0], $courseId, $year, dateBetween("$year-09-01", "$year-10-10"), $grade];
        }
    }
}
usort($enrollments, fn($a, $b) => [$a[3], $a[0], $a[1]] <=> [$b[3], $b[0], $b[1]]);
foreach ($enrollments as $i => &$e) {
    array_unshift($e, $i + 1);
}
unset($e);

// ---------------------------------------------------------------------------
// StudentClubs: a third of the students is in one to three clubs; club 9 has no members yet
// ---------------------------------------------------------------------------

$studentClubs = [];
foreach ($students as $s) {
    if (mt_rand(1, 100) > 38) {
        continue;
    }
    $ids = range(1, 8);
    shuffle($ids);
    foreach (array_slice($ids, 0, pick([1, 1, 1, 2, 2, 3])) as $clubId) {
        $studentClubs[] = [$s[0], $clubId, dateBetween($s[8], '2026-11-30')];
    }
}
sort($studentClubs);

// ---------------------------------------------------------------------------
// Payments: the tuition fee per academic year, in one, two or three parts; some still owe money
// ---------------------------------------------------------------------------

$tuition = array_column($programs, 4, 0);
$payments = [];
foreach ($students as $s) {
    for ($year = (int) substr($s[8], 0, 4); $year <= 2026; $year++) {
        if (mt_rand(1, 100) <= 6) {
            continue;   // nothing paid yet for this year
        }
        $parts = pick([1, 1, 2, 2, 3]);
        $paid = mt_rand(1, 100) <= 12 ? $parts - 1 : $parts;   // a part still open
        for ($i = 0; $i < $paid; $i++) {
            $payments[] = [$s[0], round($tuition[$s[9]] / $parts, 2), date('Y-m-d', strtotime(dateBetween("$year-09-05", "$year-10-05") . ' +' . ($i * 2) . ' months')),
                pick(['Bank transfer', 'Bank transfer', 'Bank transfer', 'Card', 'Card', 'Cash'])];
        }
    }
}
$payments = array_values(array_filter($payments, fn($p) => $p[2] <= '2026-12-15'));
usort($payments, fn($a, $b) => [$a[2], $a[0]] <=> [$b[2], $b[0]]);
foreach ($payments as $i => &$p) {
    array_unshift($p, $i + 1);
}
unset($p);

// ---------------------------------------------------------------------------
// The dump
// ---------------------------------------------------------------------------

$sql = <<<'SQL'
# ---------------------------------------------------------------------- #
# School database: a made-up university college.                         #
# Generated by tools/make-school.php; do not edit by hand.               #
# 13 tables, no views. Import: mysql -u root -p < School.sql             #
# On shared hosting: delete the CREATE DATABASE and USE lines, or select #
# the database in phpMyAdmin before importing.                           #
# ---------------------------------------------------------------------- #

CREATE DATABASE IF NOT EXISTS school CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `Payments`, `StudentClubs`, `Clubs`, `Enrollments`, `Lessons`, `CourseTeachers`, `Courses`,
    `Students`, `Programs`, `Teachers`, `Rooms`, `Campuses`, `Departments`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `Departments` (
    `DepartmentID` INTEGER NOT NULL AUTO_INCREMENT,
    `DepartmentName` VARCHAR(40) NOT NULL,
    `Building` VARCHAR(1) NOT NULL,
    CONSTRAINT `PK_Departments` PRIMARY KEY (`DepartmentID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Campuses` (
    `CampusID` INTEGER NOT NULL AUTO_INCREMENT,
    `CampusName` VARCHAR(40) NOT NULL,
    `City` VARCHAR(30) NOT NULL,
    `Address` VARCHAR(60),
    CONSTRAINT `PK_Campuses` PRIMARY KEY (`CampusID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Rooms` (
    `RoomID` INTEGER NOT NULL AUTO_INCREMENT,
    `RoomName` VARCHAR(10) NOT NULL,
    `RoomType` VARCHAR(20) NOT NULL,
    `Capacity` INTEGER NOT NULL,
    `HasProjector` BOOLEAN NOT NULL DEFAULT 0,
    `CampusID` INTEGER NOT NULL,
    CONSTRAINT `PK_Rooms` PRIMARY KEY (`RoomID`),
    CONSTRAINT `FK_Rooms_Campuses` FOREIGN KEY (`CampusID`) REFERENCES `Campuses` (`CampusID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Teachers` (
    `TeacherID` INTEGER NOT NULL AUTO_INCREMENT,
    `FirstName` VARCHAR(30) NOT NULL,
    `LastName` VARCHAR(30) NOT NULL,
    `Title` VARCHAR(30) NOT NULL,
    `BirthDate` DATE,
    `HireDate` DATE NOT NULL,
    `City` VARCHAR(30),
    `Salary` DECIMAL(10,2) NOT NULL,
    `DepartmentID` INTEGER NOT NULL,
    `ReportsTo` INTEGER,
    CONSTRAINT `PK_Teachers` PRIMARY KEY (`TeacherID`),
    CONSTRAINT `FK_Teachers_Departments` FOREIGN KEY (`DepartmentID`) REFERENCES `Departments` (`DepartmentID`),
    CONSTRAINT `FK_Teachers_Teachers` FOREIGN KEY (`ReportsTo`) REFERENCES `Teachers` (`TeacherID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Programs` (
    `ProgramID` INTEGER NOT NULL AUTO_INCREMENT,
    `ProgramName` VARCHAR(50) NOT NULL,
    `Degree` VARCHAR(20) NOT NULL,
    `DurationYears` INTEGER NOT NULL,
    `Tuition` DECIMAL(10,2) NOT NULL,
    CONSTRAINT `PK_Programs` PRIMARY KEY (`ProgramID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Students` (
    `StudentID` INTEGER NOT NULL AUTO_INCREMENT,
    `FirstName` VARCHAR(30) NOT NULL,
    `LastName` VARCHAR(30) NOT NULL,
    `BirthDate` DATE NOT NULL,
    `City` VARCHAR(30) NOT NULL,
    `Country` VARCHAR(30) NOT NULL,
    `Email` VARCHAR(80) NOT NULL,
    `Phone` VARCHAR(20),
    `RegistrationDate` DATE NOT NULL,
    `ProgramID` INTEGER NOT NULL,
    CONSTRAINT `PK_Students` PRIMARY KEY (`StudentID`),
    CONSTRAINT `FK_Students_Programs` FOREIGN KEY (`ProgramID`) REFERENCES `Programs` (`ProgramID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX `LastName` ON `Students` (`LastName`);
CREATE INDEX `City` ON `Students` (`City`);

CREATE TABLE `Courses` (
    `CourseID` INTEGER NOT NULL AUTO_INCREMENT,
    `CourseName` VARCHAR(40) NOT NULL,
    `Credits` INTEGER NOT NULL,
    `Semester` INTEGER NOT NULL,
    `Elective` BOOLEAN NOT NULL DEFAULT 0,
    `DepartmentID` INTEGER NOT NULL,
    CONSTRAINT `PK_Courses` PRIMARY KEY (`CourseID`),
    CONSTRAINT `FK_Courses_Departments` FOREIGN KEY (`DepartmentID`) REFERENCES `Departments` (`DepartmentID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `CourseTeachers` (
    `CourseID` INTEGER NOT NULL,
    `TeacherID` INTEGER NOT NULL,
    CONSTRAINT `PK_CourseTeachers` PRIMARY KEY (`CourseID`, `TeacherID`),
    CONSTRAINT `FK_CourseTeachers_Courses` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`),
    CONSTRAINT `FK_CourseTeachers_Teachers` FOREIGN KEY (`TeacherID`) REFERENCES `Teachers` (`TeacherID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Lessons` (
    `LessonID` INTEGER NOT NULL AUTO_INCREMENT,
    `CourseID` INTEGER NOT NULL,
    `RoomID` INTEGER NOT NULL,
    `TeacherID` INTEGER NOT NULL,
    `Weekday` VARCHAR(10) NOT NULL,
    `StartTime` TIME NOT NULL,
    `Minutes` INTEGER NOT NULL,
    CONSTRAINT `PK_Lessons` PRIMARY KEY (`LessonID`),
    CONSTRAINT `FK_Lessons_Courses` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`),
    CONSTRAINT `FK_Lessons_Rooms` FOREIGN KEY (`RoomID`) REFERENCES `Rooms` (`RoomID`),
    CONSTRAINT `FK_Lessons_Teachers` FOREIGN KEY (`TeacherID`) REFERENCES `Teachers` (`TeacherID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Enrollments` (
    `EnrollmentID` INTEGER NOT NULL AUTO_INCREMENT,
    `StudentID` INTEGER NOT NULL,
    `CourseID` INTEGER NOT NULL,
    `AcademicYear` INTEGER NOT NULL,
    `EnrollmentDate` DATE NOT NULL,
    `Grade` DECIMAL(4,1),
    CONSTRAINT `PK_Enrollments` PRIMARY KEY (`EnrollmentID`),
    CONSTRAINT `FK_Enrollments_Students` FOREIGN KEY (`StudentID`) REFERENCES `Students` (`StudentID`),
    CONSTRAINT `FK_Enrollments_Courses` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX `AcademicYear` ON `Enrollments` (`AcademicYear`);

CREATE TABLE `Clubs` (
    `ClubID` INTEGER NOT NULL AUTO_INCREMENT,
    `ClubName` VARCHAR(40) NOT NULL,
    `Category` VARCHAR(20) NOT NULL,
    `YearlyFee` DECIMAL(10,2) NOT NULL DEFAULT 0,
    CONSTRAINT `PK_Clubs` PRIMARY KEY (`ClubID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `StudentClubs` (
    `StudentID` INTEGER NOT NULL,
    `ClubID` INTEGER NOT NULL,
    `JoinDate` DATE NOT NULL,
    CONSTRAINT `PK_StudentClubs` PRIMARY KEY (`StudentID`, `ClubID`),
    CONSTRAINT `FK_StudentClubs_Students` FOREIGN KEY (`StudentID`) REFERENCES `Students` (`StudentID`),
    CONSTRAINT `FK_StudentClubs_Clubs` FOREIGN KEY (`ClubID`) REFERENCES `Clubs` (`ClubID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Payments` (
    `PaymentID` INTEGER NOT NULL AUTO_INCREMENT,
    `StudentID` INTEGER NOT NULL,
    `Amount` DECIMAL(10,2) NOT NULL,
    `PaymentDate` DATE NOT NULL,
    `Method` VARCHAR(20) NOT NULL,
    CONSTRAINT `PK_Payments` PRIMARY KEY (`PaymentID`),
    CONSTRAINT `FK_Payments_Students` FOREIGN KEY (`StudentID`) REFERENCES `Students` (`StudentID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SQL;

$sql .= inserts('Departments', ['DepartmentID', 'DepartmentName', 'Building'], $departments);
$sql .= inserts('Campuses', ['CampusID', 'CampusName', 'City', 'Address'], $campuses);
$sql .= inserts('Rooms', ['RoomID', 'RoomName', 'RoomType', 'Capacity', 'HasProjector', 'CampusID'], $rooms);
// The director first: the others point to an existing row.
$sql .= inserts('Teachers', ['TeacherID', 'FirstName', 'LastName', 'Title', 'BirthDate', 'HireDate', 'City', 'Salary', 'DepartmentID', 'ReportsTo'], $teachers);
$sql .= inserts('Programs', ['ProgramID', 'ProgramName', 'Degree', 'DurationYears', 'Tuition'], $programs);
$sql .= inserts('Students', ['StudentID', 'FirstName', 'LastName', 'BirthDate', 'City', 'Country', 'Email', 'Phone', 'RegistrationDate', 'ProgramID'], $students);
$sql .= inserts('Courses', ['CourseID', 'CourseName', 'Credits', 'Semester', 'Elective', 'DepartmentID'], $courses);
$sql .= inserts('CourseTeachers', ['CourseID', 'TeacherID'], $courseTeachers);
$sql .= inserts('Lessons', ['LessonID', 'CourseID', 'RoomID', 'TeacherID', 'Weekday', 'StartTime', 'Minutes'], $lessons);
$sql .= inserts('Enrollments', ['EnrollmentID', 'StudentID', 'CourseID', 'AcademicYear', 'EnrollmentDate', 'Grade'], $enrollments);
$sql .= inserts('Clubs', ['ClubID', 'ClubName', 'Category', 'YearlyFee'], $clubs);
$sql .= inserts('StudentClubs', ['StudentID', 'ClubID', 'JoinDate'], $studentClubs);
$sql .= inserts('Payments', ['PaymentID', 'StudentID', 'Amount', 'PaymentDate', 'Method'], $payments);

$file = dirname(__DIR__) . '/School.sql';
file_put_contents($file, $sql);
printf("%s written: %d teachers, %d students, %d courses, %d lessons, %d enrollments, %d club memberships, %d payments.\n",
    basename($file), count($teachers), count($students), count($courses), count($lessons), count($enrollments), count($studentClubs), count($payments));
