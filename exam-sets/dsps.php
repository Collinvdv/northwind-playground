<?php
/**
 * Exam DSPS, test 2: joins and subqueries. Four assignments, shown on
 * exam-dsps.php: two joins with GROUP BY, a correlated subquery and NOT EXISTS.
 * Monday 30 November 2026.
 * Same exercise format as the lessons (see README "Adding or editing
 * exercises"); kept out of chapters/ so the course never shows them.
 *
 * Unlike the other exams the column names count ('columns' => true): every
 * task gives the aliases to use. Every sorted task has a tie-breaker, so a
 * correct query never fails on the order of equal values.
 */

return [
    'title' => 'Test 2: joins and subqueries',
    // Needed to log in; the teacher can change it or close the exam on exam-admin.php?set=dsps.
    'password' => 'ilovebilal',
    'intro' => '<p>Four assignments. Write one query per assignment and press <strong>Check</strong>. '
        . 'You may check as often as you like; your last checked query counts.</p>'
        . '<p>Table names are case sensitive (<code>Orders</code>, <code>Employees</code>, <code>Products</code>, <code>Categories</code>, '
        . '<code>Customers</code>, <code>OrderDetails</code>); do not write <code>northwind.</code> in front of them. '
        . '<strong>Use exactly the column names (aliases) the assignment gives</strong>, in that order, and sort as it asks.</p>',
    'exercises' => [
        [
            'title'    => 'Orders per employee in 1997',
            'task'     => '<p><em>Team performance:</em> Sales Ops wants to see who handled the most orders last year to plan staffing.</p>'
                . '<p>For 1997 (based on <code>OrderDate</code>), list each employee and how many orders they handled. '
                . 'The full name is the <code>FirstName</code>, a space and the <code>LastName</code>. '
                . 'Sort by the number of orders, highest first; with an equal number by <code>EmployeeID</code> ascending.</p>'
                . '<p>Columns: <code>EmployeeID</code>, <code>FullName</code>, <code>AmountOrder</code>.</p>',
            'solution' => "SELECT O.EmployeeID,\n       CONCAT(E.FirstName, ' ', E.LastName) AS FullName,\n       COUNT(O.OrderID) AS AmountOrder\nFROM Orders O\nJOIN Employees E ON E.EmployeeID = O.EmployeeID\nWHERE YEAR(O.OrderDate) = 1997\nGROUP BY O.EmployeeID, E.FirstName, E.LastName\nORDER BY AmountOrder DESC, O.EmployeeID;",
            'ordered'  => true,
            'columns'  => true,
        ],
        [
            'title'    => 'Active products per category',
            'task'     => '<p><em>Assortment planning:</em> category managers want to know where the active assortment is largest.</p>'
                . '<p>List the categories and the number of products that are <em>not</em> discontinued (<code>Discontinued = 0</code>). '
                . 'Sort by the number of products, highest first; with an equal number by <code>CategoryID</code> ascending.</p>'
                . '<p>Columns: <code>CategoryID</code>, <code>CategoryName</code>, <code>AmountProduct</code>.</p>',
            'solution' => "SELECT C.CategoryID,\n       C.CategoryName,\n       COUNT(P.ProductID) AS AmountProduct\nFROM Products P\nJOIN Categories C ON P.CategoryID = C.CategoryID\nWHERE P.Discontinued = 0\nGROUP BY C.CategoryID, C.CategoryName\nORDER BY AmountProduct DESC, C.CategoryID;",
            'ordered'  => true,
            'columns'  => true,
        ],
        [
            'title'    => 'Above the category average',
            'task'     => '<p><em>Price positioning:</em> buyers want to spot products priced above their category\'s typical level.</p>'
                . '<p>Show the products whose <code>UnitPrice</code> is higher than the average <code>UnitPrice</code> of the products in their own category. '
                . 'Sort by <code>UnitPrice</code>, highest first; with an equal price by <code>ProductID</code> ascending.</p>'
                . '<p>Columns: <code>ProductID</code>, <code>ProductName</code>, <code>UnitPrice</code>.</p>',
            'solution' => "SELECT P.ProductID,\n       P.ProductName,\n       P.UnitPrice\nFROM Products P\nWHERE P.UnitPrice > (\n    SELECT AVG(P2.UnitPrice)\n    FROM Products P2\n    WHERE P2.CategoryID = P.CategoryID\n)\nORDER BY P.UnitPrice DESC, P.ProductID;",
            'ordered'  => true,
            'columns'  => true,
        ],
        [
            'title'    => 'Customers without orders in 1997',
            'task'     => '<p><em>Churn check:</em> account managers need the customers who were inactive last year.</p>'
                . '<p>Show the customers who placed <strong>no</strong> orders in 1997 (based on <code>OrderDate</code>). '
                . 'Sort by <code>CompanyName</code> ascending.</p>'
                . '<p>Columns: <code>CustomerID</code>, <code>CompanyName</code>.</p>',
            'solution' => "SELECT C.CustomerID,\n       C.CompanyName\nFROM Customers C\nWHERE NOT EXISTS (\n    SELECT 1\n    FROM Orders O\n    WHERE O.CustomerID = C.CustomerID\n      AND YEAR(O.OrderDate) = 1997\n)\nORDER BY C.CompanyName;",
            'ordered'  => true,
            'columns'  => true,
        ],
    ],
];
