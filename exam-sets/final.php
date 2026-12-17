<?php
/**
 * Final exam: SQL and ERD. Thirteen assignments, shown on sable-maple-9143.php:
 * the page has a name nobody guesses, hand out the link at the start of the exam.
 *   1-4   easy    (4 points each):  two on one table, two with an INNER JOIN
 *   5-8   medium  (6 points each):  GROUP BY, INNER JOIN, WHERE, HAVING
 *   9-12  harder  (10 points each): told as a business question, without table
 *                                   or column names; subqueries, top 5
 *   13    ERD     (20 points):      a briefing only, 'feedback' => false: no
 *                                   verdict, graded by the teacher on
 *                                   exam-admin.php?set=final (model design: 7 tables)
 * Every task is given in English and in Dutch.
 * 100 points. Same exercise format as the lessons (see README "Adding or
 * editing exercises"); kept out of chapters/ so the course never shows them.
 * The queries are about the school database ('database' => 'school'), which the
 * students have not seen before; the table list and the diagram on the exam
 * page show that database.
 */

return [
    'title' => 'Exam: SQL and ERD',
    // Needed to log in; the teacher can change it or close the exam on exam-admin.php?set=final.
    'password' => 'Onyx-Willow-2381-Juniper',
    // The queries run on the school database (School.sql), not on Northwind: see README "Another database for an exam".
    'database' => 'school',
    // After Submit exam the student sees every model answer under their own answer.
    'show_solutions' => true,
    'intro' => '<p>Thirteen assignments, 100 points: twelve queries (1 to 4 are 4 points each, 5 to 8 are 6 points each, 9 to 12 are 10 points each) and one ERD (assignment 13, 20 points).</p>'
        . '<p><strong>Database:</strong> this exam uses the <strong>school</strong> database, not Northwind. The tables are in the left panel; the <strong>Diagram (ERD)</strong> button shows how they are linked.</p>'
        . '<p><strong>Queries:</strong> write one query per assignment and press <strong>Check</strong>. '
        . 'You may check as often as you like; your last checked query counts. '
        . 'Give the columns in the order the assignment asks; column names (aliases) are free. '
        . 'The order of the rows is free unless the assignment asks for one.</p>'
        . '<p><strong>ERD:</strong> assignment 13 has no automatic check. Your drawing is saved automatically and with <strong>Save</strong>.</p>'
        . '<hr class="lang">'
        . '<p lang="nl"><em>Nederlands:</em> Dertien opdrachten, 100 punten: twaalf query\'s (1 tot 4 elk 4 punten, 5 tot 8 elk 6 punten, 9 tot 12 elk 10 punten) en één ERD (opdracht 13, 20 punten). '
        . 'Elke opdracht staat er in het Engels en in het Nederlands.</p>'
        . '<p lang="nl"><strong>Databank:</strong> dit examen gebruikt de databank <strong>school</strong>, niet Northwind. De tabellen staan in het linkerpaneel; de knop <strong>Diagram (ERD)</strong> toont hoe ze verbonden zijn.</p>'
        . '<p lang="nl"><strong>Query\'s:</strong> schrijf één query per opdracht en druk op <strong>Check</strong>. '
        . 'Je mag zo vaak controleren als je wil; je laatst gecontroleerde query telt. '
        . 'Geef de kolommen in de volgorde die de opdracht vraagt; kolomnamen (aliassen) zijn vrij. '
        . 'De volgorde van de rijen is vrij, tenzij de opdracht er een vraagt.</p>'
        . '<p lang="nl"><strong>ERD:</strong> opdracht 13 heeft geen automatische controle. Je tekening wordt automatisch bewaard en met <strong>Save</strong>.</p>',
    'exercises' => [
        // ---- Easy ----
        [
            'title'    => 'Mid-sized courses',
            'points'   => 4,
            'task'     => '<p>Show the courses that are worth from 4 up to and including 6 credits.</p>'
                . '<p>Columns: course name, credits.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de vakken die van 4 tot en met 6 studiepunten waard zijn.</p>'
                . '<p lang="nl">Kolommen: naam van het vak, studiepunten.</p>',
            'solution' => "SELECT CourseName, Credits\nFROM Courses\nWHERE Credits BETWEEN 4 AND 6;",
        ],
        [
            'title'    => 'Students from three cities',
            'points'   => 4,
            'task'     => '<p>Show the students who live in Lier, Leuven or Mol.</p>'
                . '<p>Columns: first name, last name, city.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de studenten die in Lier, Leuven of Mol wonen.</p>'
                . '<p lang="nl">Kolommen: voornaam, achternaam, stad.</p>',
            'solution' => "SELECT FirstName, LastName, City\nFROM Students\nWHERE City IN ('Lier', 'Leuven', 'Mol');",
        ],
        [
            'title'    => 'Rooms and their campus',
            'points'   => 4,
            'task'     => '<p>Show every room together with the campus it is on.</p>'
                . '<p>Columns: room name, campus name.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon elk lokaal samen met de campus waarop het ligt.</p>'
                . '<p lang="nl">Kolommen: naam van het lokaal, naam van de campus.</p>',
            'solution' => "SELECT r.RoomName, c.CampusName\nFROM Rooms AS r\nINNER JOIN Campuses AS c ON c.CampusID = r.CampusID;",
        ],
        [
            'title'    => 'Electives and their department',
            'points'   => 4,
            'task'     => '<p>Show the elective courses, each with the department that offers it.</p>'
                . '<p>Columns: course name, department name.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de keuzevakken, elk met het departement dat het aanbiedt.</p>'
                . '<p lang="nl">Kolommen: naam van het vak, naam van het departement.</p>',
            'solution' => "SELECT c.CourseName, d.DepartmentName\nFROM Courses AS c\nINNER JOIN Departments AS d ON d.DepartmentID = c.DepartmentID\nWHERE c.Elective = 1;",
        ],
        // ---- Medium ----
        [
            'title'    => 'Cities with many students',
            'points'   => 6,
            'task'     => '<p>Show for every city the number of students who live there, but only the cities with <strong>more than 25</strong> students.</p>'
                . '<p>Columns: city, number of students.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon voor elke stad het aantal studenten dat er woont, maar alleen de steden met <strong>meer dan 25</strong> studenten.</p>'
                . '<p lang="nl">Kolommen: stad, aantal studenten.</p>',
            'solution' => "SELECT City, COUNT(*) AS Students\nFROM Students\nGROUP BY City\nHAVING COUNT(*) > 25;",
        ],
        [
            'title'    => 'Monday in the big rooms',
            'points'   => 6,
            'task'     => '<p>Show the lessons that are given on Monday in a room with a capacity of at least 30. Show each lesson with its course, its room and its teacher.</p>'
                . '<p>Columns: course name, room name, last name of the teacher.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de lessen die op Monday gegeven worden in een lokaal met een capaciteit van minstens 30. Toon elke les met haar vak, haar lokaal en haar docent.</p>'
                . '<p lang="nl">Kolommen: naam van het vak, naam van het lokaal, achternaam van de docent.</p>',
            'solution' => "SELECT c.CourseName, r.RoomName, t.LastName\nFROM Lessons AS l\nINNER JOIN Courses AS c ON c.CourseID = l.CourseID\nINNER JOIN Rooms AS r ON r.RoomID = l.RoomID\nINNER JOIN Teachers AS t ON t.TeacherID = l.TeacherID\nWHERE l.Weekday = 'Monday' AND r.Capacity >= 30;",
        ],
        [
            'title'    => 'Enrollments per department',
            'points'   => 6,
            'task'     => '<p>Show for every department the total number of enrollments in its courses, all academic years together.</p>'
                . '<p>Columns: department name, number of enrollments.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon voor elk departement het totale aantal inschrijvingen voor zijn vakken, alle academiejaren samen.</p>'
                . '<p lang="nl">Kolommen: naam van het departement, aantal inschrijvingen.</p>',
            'solution' => "SELECT d.DepartmentName, COUNT(*) AS Enrollments\nFROM Departments AS d\nINNER JOIN Courses AS c ON c.DepartmentID = d.DepartmentID\nINNER JOIN Enrollments AS e ON e.CourseID = c.CourseID\nGROUP BY d.DepartmentID, d.DepartmentName;",
        ],
        [
            'title'    => 'Popular courses in 2026',
            'points'   => 6,
            'task'     => '<p>Only look at the enrollments of academic year 2026. Show the courses with <strong>more than 40</strong> enrollments, and how many enrollments they have.</p>'
                . '<p>Columns: course name, number of enrollments.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Kijk alleen naar de inschrijvingen van academiejaar 2026. Toon de vakken met <strong>meer dan 40</strong> inschrijvingen, en hoeveel inschrijvingen ze hebben.</p>'
                . '<p lang="nl">Kolommen: naam van het vak, aantal inschrijvingen.</p>',
            'solution' => "SELECT c.CourseName, COUNT(*) AS Enrollments\nFROM Courses AS c\nINNER JOIN Enrollments AS e ON e.CourseID = c.CourseID\nWHERE e.AcademicYear = 2026\nGROUP BY c.CourseID, c.CourseName\nHAVING COUNT(*) > 40;",
        ],
        // ---- Harder: a business question, the student finds the tables and columns ----
        [
            'title'    => 'Large payments',
            'points'   => 10,
            'task'     => '<p><em>The finance office</em> wants to look at the large payments: every payment with an amount above the average amount of all payments, with the name of the student who paid.</p>'
                . '<p>Columns: payment id, first name, last name, amount.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> <em>De financiële dienst</em> wil de grote betalingen bekijken: elke betaling met een bedrag boven het gemiddelde bedrag van alle betalingen, met de naam van de student die betaalde.</p>'
                . '<p lang="nl">Kolommen: betalingsnummer, voornaam, achternaam, bedrag.</p>',
            'solution' => "SELECT p.PaymentID, s.FirstName, s.LastName, p.Amount\nFROM Payments AS p\nINNER JOIN Students AS s ON s.StudentID = p.StudentID\nWHERE p.Amount > (SELECT AVG(Amount) FROM Payments);",
        ],
        [
            'title'    => 'Never any mathematics',
            'points'   => 10,
            'task'     => '<p>The <em>Mathematics</em> department wants to promote its courses with students who do not know them yet. Which students never enrolled in a single course of the Mathematics department? Students without any enrollment count too.</p>'
                . '<p>Columns: first name, last name.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Het departement <em>Mathematics</em> wil zijn vakken promoten bij studenten die ze nog niet kennen. Welke studenten schreven zich nog nooit in voor een vak van het departement Mathematics? Studenten zonder enige inschrijving tellen ook mee.</p>'
                . '<p lang="nl">Kolommen: voornaam, achternaam.</p>',
            'solution' => "SELECT FirstName, LastName\nFROM Students\nWHERE StudentID NOT IN (\n  SELECT e.StudentID\n  FROM Enrollments AS e\n  INNER JOIN Courses AS c ON c.CourseID = e.CourseID\n  INNER JOIN Departments AS d ON d.DepartmentID = c.DepartmentID\n  WHERE d.DepartmentName = 'Mathematics'\n);",
        ],
        [
            'title'    => 'Top 5 students of 2025',
            'points'   => 10,
            'task'     => '<p><em>The director</em> wants to congratulate the five best students of academic year 2025. The best students are those with the highest average grade over everything they were enrolled in that year. Round the average to 2 decimals and put the best student first.</p>'
                . '<p>Columns: first name, last name, average grade. Exactly five rows, highest average first.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> <em>De directeur</em> wil de vijf beste studenten van academiejaar 2025 feliciteren. De beste studenten zijn die met het hoogste gemiddelde cijfer over alles waarvoor ze dat jaar ingeschreven waren. Rond het gemiddelde af op 2 decimalen en zet de beste student eerst.</p>'
                . '<p lang="nl">Kolommen: voornaam, achternaam, gemiddeld cijfer. Precies vijf rijen, hoogste gemiddelde eerst.</p>',
            'solution' => "SELECT s.FirstName, s.LastName, ROUND(AVG(e.Grade), 2) AS AvgGrade\nFROM Students AS s\nINNER JOIN Enrollments AS e ON e.StudentID = s.StudentID\nWHERE e.AcademicYear = 2025\nGROUP BY s.StudentID, s.FirstName, s.LastName\nORDER BY AvgGrade DESC\nLIMIT 5;",
            'ordered'  => true,
        ],
        [
            'title'    => 'Well-paid departments',
            'points'   => 10,
            'task'     => '<p><em>Human resources</em> wants to know which departments pay well: departments whose teachers earn on average more than the average salary of all teachers together. Round the average salary of the department to 2 decimals.</p>'
                . '<p>Columns: department name, average salary of the department.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> <em>De personeelsdienst</em> wil weten welke departementen goed betalen: departementen waarvan de docenten gemiddeld meer verdienen dan het gemiddelde loon van alle docenten samen. Rond het gemiddelde loon van het departement af op 2 decimalen.</p>'
                . '<p lang="nl">Kolommen: naam van het departement, gemiddeld loon van het departement.</p>',
            'solution' => "SELECT d.DepartmentName, ROUND(AVG(t.Salary), 2) AS AvgSalary\nFROM Departments AS d\nINNER JOIN Teachers AS t ON t.DepartmentID = d.DepartmentID\nGROUP BY d.DepartmentID, d.DepartmentName\nHAVING AVG(t.Salary) > (SELECT AVG(Salary) FROM Teachers);",
        ],
        // ---- ERD: a briefing only, no names, no verdict ----
        [
            'type'     => 'erd',
            'title'    => 'ERD: City library',
            'points'   => 20,
            'feedback' => false,
            'task'     => '<h3>English</h3>'
                . '<p>The <strong>city library</strong> needs a database.</p>'
                . '<p>The library has books. Of a book it keeps the title, the ISBN and the year it was published. '
                . 'Every book comes from one publisher, which has a name and a city. '
                . 'A book is written by one or more authors, and an author can write many books. Of an author the library keeps the first name and the last name.</p>'
                . '<p>The library usually owns several copies of the same book. Every copy stands on a shelf, which has a code such as B12.</p>'
                . '<p>People who want to borrow books become a member: first name, last name, e-mail address and the day they joined. '
                . 'A member borrows a copy on a certain day; the copy has to be back on a due date, and the library notes the day it really came back. '
                . 'Over the years a member borrows many copies, and the same copy is lent out again and again.</p>'
                . '<p>Design the database for this case. A complete design has entities with their attributes and data types, primary keys, foreign keys, '
                . 'and relationships with the right ends (one or many).</p>'
                . '<hr class="lang">'
                . '<h3 lang="nl">Nederlands</h3>'
                . '<div lang="nl">'
                . '<p>De <strong>stadsbibliotheek</strong> heeft een databank nodig.</p>'
                . '<p>De bibliotheek heeft boeken. Van een boek houdt ze de titel, het ISBN en het jaar van uitgave bij. Elk boek komt van één uitgeverij, die een naam en een stad heeft. Een boek is geschreven door één of meer auteurs, en een auteur kan veel boeken schrijven. Van een auteur houdt de bibliotheek de voornaam en de achternaam bij.</p>'
                . '<p>De bibliotheek heeft meestal meerdere exemplaren van hetzelfde boek. Elk exemplaar staat op een rek, dat een code heeft zoals B12.</p>'
                . '<p>Wie boeken wil lenen, wordt lid: voornaam, achternaam, e-mailadres en de dag van inschrijving. Een lid leent een exemplaar op een bepaalde dag; het exemplaar moet terug zijn op een vervaldatum, en de bibliotheek noteert de dag waarop het echt terugkwam. In de loop der jaren leent een lid veel exemplaren, en hetzelfde exemplaar wordt telkens opnieuw uitgeleend.</p>'
                . '<p>Ontwerp de databank voor deze casus. Een volledig ontwerp heeft entiteiten met hun attributen en datatypes, primaire sleutels, vreemde sleutels en relaties met de juiste uiteinden (één of veel).</p>'
                . '</div>',
            'solution' => "Publishers: PublisherID int PK, Name varchar, City varchar\n"
                . "+ Authors: AuthorID int PK, FirstName varchar, LastName varchar\n"
                . "Books: BookID int PK, Title varchar, ISBN varchar, PublishedYear int, PublisherID int > Publishers\n"
                . "+ BookAuthors: BookID int PK > Books, AuthorID int PK > Authors\n"
                . "Copies: CopyID int PK, Shelf varchar, BookID int > Books\n"
                . "Loans: LoanID int PK, LoanedOn date, DueOn date, ReturnedOn date, CopyID int > Copies, MemberID int > Members\n"
                . "Members: MemberID int PK, FirstName varchar, LastName varchar, Email varchar, JoinedOn date",
        ],
    ],
];
