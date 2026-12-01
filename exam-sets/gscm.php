<?php
/**
 * Exam GSCM: INNER JOIN. Six assignments, shown on exam-gscm.php: two plain
 * joins, two joins with WHERE, two joins with GROUP BY.
 * Same exercise format as the lessons (see README "Adding or editing
 * exercises"); kept out of chapters/ so the course never shows them.
 * Only inner joins: no LEFT JOIN. Other assignments than exam-sets/inner-join.php.
 */

return [
    'title' => 'Exam: INNER JOIN',
    // Needed to log in; the teacher can change it or close the exam on exam-admin.php?set=gscm.
    'password' => 'gscm2026',
    'intro' => '<p>Six assignments. The last two also need <code>GROUP BY</code>. Write one query per assignment and press <strong>Check</strong>. '
        . 'You may check as often as you like; your last checked query counts. '
        . 'Every assignment needs one or more <code>INNER JOIN</code>s. '
        . 'Give the columns in the order the assignment asks; column names (aliases) are free.</p>',
    'exercises' => [
        [
            'title'    => 'Products and their supplier',
            'task'     => '<p>Show the <code>ProductName</code> of every product together with the <code>CompanyName</code> of the supplier that delivers it.</p>'
                . '<p>Columns: product name, supplier name.</p>',
            'solution' => "SELECT p.ProductName, s.CompanyName\nFROM Products AS p\nINNER JOIN Suppliers AS s ON s.SupplierID = p.SupplierID;",
        ],
        [
            'title'    => 'Orders, customers and employees',
            'task'     => '<p>Show every order: the <code>OrderID</code>, the <code>CompanyName</code> of the customer who placed it '
                . 'and the <code>LastName</code> of the employee who took it.</p>'
                . '<p>Columns: order id, customer name, employee last name.</p>',
            'solution' => "SELECT o.OrderID, c.CompanyName, e.LastName\nFROM Orders AS o\nINNER JOIN Customers AS c ON c.CustomerID = o.CustomerID\nINNER JOIN Employees AS e ON e.EmployeeID = o.EmployeeID;",
        ],
        [
            'title'    => 'Expensive seafood',
            'task'     => '<p>Show the products of the category <code>Seafood</code> with a <code>UnitPrice</code> of <strong>more than 20</strong>: '
                . 'the <code>ProductName</code>, the <code>UnitPrice</code> and the <code>CategoryName</code>.</p>'
                . '<p>Columns: product name, unit price, category name.</p>',
            'solution' => "SELECT p.ProductName, p.UnitPrice, c.CategoryName\nFROM Products AS p\nINNER JOIN Categories AS c ON c.CategoryID = p.CategoryID\nWHERE c.CategoryName = 'Seafood' AND p.UnitPrice > 20;",
        ],
        [
            'title'    => 'Speedy Express to France',
            'task'     => '<p>Show the orders of 1997 (based on <code>OrderDate</code>) that were shipped to <code>France</code> (<code>ShipCountry</code>) '
                . 'by the shipper <code>Speedy Express</code>: the <code>OrderID</code>, the <code>OrderDate</code> and the <code>CompanyName</code> of the customer. '
                . 'Look in the diagram which column of <code>Orders</code> points to <code>Shippers</code>.</p>'
                . '<p>Columns: order id, order date, customer name.</p>',
            'solution' => "SELECT o.OrderID, o.OrderDate, c.CompanyName\nFROM Orders AS o\nINNER JOIN Shippers AS s ON s.ShipperID = o.ShipVia\nINNER JOIN Customers AS c ON c.CustomerID = o.CustomerID\nWHERE s.CompanyName = 'Speedy Express' AND o.ShipCountry = 'France' AND YEAR(o.OrderDate) = 1997;",
        ],
        [
            'title'    => 'Products per supplier country',
            'task'     => '<p>Show for every <code>Country</code> of the suppliers the number of products that suppliers from that country deliver.</p>'
                . '<p>Columns: country, number of products.</p>',
            'solution' => "SELECT s.Country, COUNT(*) AS Products\nFROM Suppliers AS s\nINNER JOIN Products AS p ON p.SupplierID = s.SupplierID\nGROUP BY s.Country;",
        ],
        [
            'title'    => 'Shippers in 1997',
            'task'     => '<p>Only look at orders placed in 1997 (based on <code>OrderDate</code>). Show for every shipper the <code>CompanyName</code>, '
                . 'the number of orders it shipped and the total <code>Freight</code> of those orders, rounded to 2 decimals.</p>'
                . '<p>Columns: shipper name, number of orders, total freight.</p>',
            'solution' => "SELECT s.CompanyName, COUNT(*) AS Orders, ROUND(SUM(o.Freight), 2) AS Freight\nFROM Shippers AS s\nINNER JOIN Orders AS o ON o.ShipVia = s.ShipperID\nWHERE YEAR(o.OrderDate) = 1997\nGROUP BY s.ShipperID, s.CompanyName;",
        ],
    ],
];
