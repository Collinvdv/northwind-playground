<?php
/**
 * Test exam (practice for the final exam): SQL and ERD. Thirteen assignments,
 * shown on exam-final-test.php. The same shape as exam-sets/final.php, but on
 * Northwind, with other questions and another ERD case, so the students can
 * practise the format without seeing the real exam or the school tables.
 *   1-4   easy    (4 points each):  two on one table, two with an INNER JOIN
 *   5-8   medium  (6 points each):  GROUP BY, INNER JOIN, WHERE, HAVING
 *   9-12  harder  (10 points each): told as a business question, without table
 *                                   or column names; subqueries, top 5
 *   13    ERD     (20 points):      a briefing only, 'feedback' => false: no
 *                                   verdict (model design: 7 tables)
 *   14    written (10 points):      CREATE TABLE for a given ERD
 *   15-17 written (5 points each):  INSERT, UPDATE, DELETE on Northwind
 * 14-17 are 'type' => 'write': stored as text, never run (the database is
 * read-only), no verdict. They were added while students were working on the
 * test exam, so they stand at the end: answers are stored by assignment number.
 * Every task is given in English and in Dutch. 125 points.
 */

return [
    'title' => 'Test exam: SQL and ERD',
    // Needed to log in; the teacher can change it or close the exam on exam-admin.php?set=final-test.
    'password' => 'finaltest',
    // After Submit exam the student sees every model answer under their own answer.
    'show_solutions' => true,
    // ... and whether each query was correct, with the score. During the exam there is no verdict ('feedback' => false).
    'show_results' => true,
    // A student may take this exam as often as they like (0 = no limit): after Submit there is a "Start again" button.
    'attempts' => 0,
    // No verdict on any assignment: Save stores the answer and shows the student's own result, never right or wrong.
    'feedback' => false,
    'intro' => '<p>This is a <strong>test exam</strong>: it does not count. Seventeen assignments, 125 points: twelve queries (1 to 4 are 4 points each, 5 to 8 are 6 points each, 9 to 12 are 10 points each), one ERD (assignment 13, 20 points) and four written assignments (14 is 10 points, 15 to 17 are 5 points each). '
        . 'After <strong>Submit exam</strong> you see which queries were correct, your score and the solutions, and you can start again as often as you like. An assignment you saved turns blue in the list on the left.</p>'
        . '<p><strong>Queries:</strong> write one query per assignment and press <strong>Save</strong>. You see the result of your own query, but <strong>not whether it is correct</strong>. '
        . 'You may save as often as you like; what is in the editor when you submit counts. '
        . 'Give the columns in the order the assignment asks; column names (aliases) are free. '
        . 'The order of the rows is free unless the assignment asks for one.</p>'
        . '<p><strong>ERD:</strong> assignment 13 has no automatic check. Your drawing is saved automatically and with <strong>Save</strong>.</p>'
        . '<p><strong>Written (new):</strong> assignments 14 to 17 ask for statements that change the database: CREATE TABLE, INSERT, UPDATE and DELETE. The database is read-only, so they are <strong>not run</strong> and there is no check: write them as well as you can and press <strong>Save</strong>.</p>'
        . '<hr class="lang">'
        . '<p lang="nl"><em>Nederlands:</em> Dit is een <strong>proefexamen</strong>: het telt niet mee. Zeventien opdrachten, 125 punten: twaalf query\'s (1 tot 4 elk 4 punten, 5 tot 8 elk 6 punten, 9 tot 12 elk 10 punten), één ERD (opdracht 13, 20 punten) en vier schrijfopdrachten (14 is 10 punten, 15 tot 17 elk 5 punten). '
        . 'Elke opdracht staat er in het Engels en in het Nederlands. Na <strong>Submit exam</strong> zie je welke query\'s juist waren, je score en de oplossingen, en je kan zo vaak opnieuw beginnen als je wil. Een opdracht die je bewaard hebt, wordt blauw in de lijst links.</p>'
        . '<p lang="nl"><strong>Query\'s:</strong> schrijf één query per opdracht en druk op <strong>Save</strong>. Je ziet het resultaat van je eigen query, maar <strong>niet of ze juist is</strong>. '
        . 'Je mag zo vaak bewaren als je wil; wat in de editor staat wanneer je indient, telt. '
        . 'Geef de kolommen in de volgorde die de opdracht vraagt; kolomnamen (aliassen) zijn vrij. '
        . 'De volgorde van de rijen is vrij, tenzij de opdracht er een vraagt.</p>'
        . '<p lang="nl"><strong>ERD:</strong> opdracht 13 heeft geen automatische controle. Je tekening wordt automatisch bewaard en met <strong>Save</strong>.</p>'
        . '<p lang="nl"><strong>Schrijfopdrachten (nieuw):</strong> opdrachten 14 tot 17 vragen statements die de databank wijzigen: CREATE TABLE, INSERT, UPDATE en DELETE. De databank is alleen-lezen, dus ze worden <strong>niet uitgevoerd</strong> en er is geen controle: schrijf ze zo goed mogelijk en druk op <strong>Save</strong>.</p>',
    'exercises' => [
        // ---- Easy ----
        [
            'title'    => 'Mid-priced products',
            'points'   => 4,
            'task'     => '<p>Show the products that cost from 20 up to and including 50.</p>'
                . '<p>Columns: product name, unit price.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de producten die van 20 tot en met 50 kosten.</p>'
                . '<p lang="nl">Kolommen: productnaam, eenheidsprijs.</p>',
            'solution' => "SELECT ProductName, UnitPrice\nFROM Products\nWHERE UnitPrice BETWEEN 20 AND 50;",
        ],
        [
            'title'    => 'Southern customers',
            'points'   => 4,
            'task'     => '<p>Show the customers from Spain, Italy or Portugal.</p>'
                . '<p>Columns: company name, city, country.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de klanten uit Spain, Italy of Portugal.</p>'
                . '<p lang="nl">Kolommen: bedrijfsnaam, stad, land.</p>',
            'solution' => "SELECT CompanyName, City, Country\nFROM Customers\nWHERE Country IN ('Spain', 'Italy', 'Portugal');",
        ],
        [
            'title'    => 'Territories and their region',
            'points'   => 4,
            'task'     => '<p>Show every territory together with the region it belongs to.</p>'
                . '<p>Columns: description of the territory, description of the region.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon elk territorium samen met de regio waartoe het behoort.</p>'
                . '<p lang="nl">Kolommen: omschrijving van het territorium, omschrijving van de regio.</p>',
            'solution' => "SELECT t.TerritoryDescription, r.RegionDescription\nFROM Territories AS t\nINNER JOIN Region AS r ON r.RegionID = t.RegionID;",
        ],
        [
            'title'    => 'Discontinued products and their supplier',
            'points'   => 4,
            'task'     => '<p>Show the discontinued products, each with the supplier that delivered it.</p>'
                . '<p>Columns: product name, company name of the supplier.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de producten die uit het assortiment zijn, elk met de leverancier die het leverde.</p>'
                . '<p lang="nl">Kolommen: productnaam, bedrijfsnaam van de leverancier.</p>',
            'solution' => "SELECT p.ProductName, s.CompanyName\nFROM Products AS p\nINNER JOIN Suppliers AS s ON s.SupplierID = p.SupplierID\nWHERE p.Discontinued = 1;",
        ],
        // ---- Medium ----
        [
            'title'    => 'Countries with many customers',
            'points'   => 6,
            'task'     => '<p>Show for every country the number of customers in it, but only the countries with <strong>more than 5</strong> customers.</p>'
                . '<p>Columns: country, number of customers.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon voor elk land het aantal klanten in dat land, maar alleen de landen met <strong>meer dan 5</strong> klanten.</p>'
                . '<p lang="nl">Kolommen: land, aantal klanten.</p>',
            'solution' => "SELECT Country, COUNT(*) AS Customers\nFROM Customers\nGROUP BY Country\nHAVING COUNT(*) > 5;",
        ],
        [
            'title'    => 'Products to reorder',
            'points'   => 6,
            'task'     => '<p>Show the products that have to be reordered: products of which the number of units in stock is lower than the reorder level. Show each product with its supplier and its category.</p>'
                . '<p>Columns: product name, company name of the supplier, category name.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon de producten die bijbesteld moeten worden: producten waarvan het aantal stuks in voorraad lager is dan het bestelniveau. Toon elk product met zijn leverancier en zijn categorie.</p>'
                . '<p lang="nl">Kolommen: productnaam, bedrijfsnaam van de leverancier, naam van de categorie.</p>',
            'solution' => "SELECT p.ProductName, s.CompanyName, c.CategoryName\nFROM Products AS p\nINNER JOIN Suppliers AS s ON s.SupplierID = p.SupplierID\nINNER JOIN Categories AS c ON c.CategoryID = p.CategoryID\nWHERE p.UnitsInStock < p.ReorderLevel;",
        ],
        [
            'title'    => 'Units sold per category',
            'points'   => 6,
            'task'     => '<p>Show for every category the total number of units sold of its products: the quantities of all order lines together.</p>'
                . '<p>Columns: category name, units sold.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Toon voor elke categorie het totale aantal verkochte stuks van haar producten: de aantallen van alle bestellijnen samen.</p>'
                . '<p lang="nl">Kolommen: naam van de categorie, verkochte stuks.</p>',
            'solution' => "SELECT c.CategoryName, SUM(od.Quantity) AS Units\nFROM Categories AS c\nINNER JOIN Products AS p ON p.CategoryID = c.CategoryID\nINNER JOIN OrderDetails AS od ON od.ProductID = p.ProductID\nGROUP BY c.CategoryID, c.CategoryName;",
        ],
        [
            'title'    => 'Loyal customers in the USA',
            'points'   => 6,
            'task'     => '<p>Only look at customers from the USA. Show the customers that placed <strong>more than 10</strong> orders, and how many orders they placed.</p>'
                . '<p>Columns: company name, number of orders.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Kijk alleen naar klanten uit de USA. Toon de klanten die <strong>meer dan 10</strong> bestellingen plaatsten, en hoeveel bestellingen ze plaatsten.</p>'
                . '<p lang="nl">Kolommen: bedrijfsnaam, aantal bestellingen.</p>',
            'solution' => "SELECT c.CompanyName, COUNT(*) AS Orders\nFROM Customers AS c\nINNER JOIN Orders AS o ON o.CustomerID = c.CustomerID\nWHERE c.Country = 'USA'\nGROUP BY c.CustomerID, c.CompanyName\nHAVING COUNT(*) > 10;",
        ],
        // ---- Harder: a business question, the student finds the tables and columns ----
        [
            'title'    => 'Expensive shipping',
            'points'   => 10,
            'task'     => '<p><em>Logistics</em> thinks some orders cost too much to ship. They want every order with a freight cost above the average freight cost of all orders, and the name of the customer who placed it.</p>'
                . '<p>Columns: order id, customer name, freight cost.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> <em>Logistiek</em> vindt dat sommige bestellingen te duur zijn om te verzenden. Ze willen elke bestelling met een vrachtkost boven de gemiddelde vrachtkost van alle bestellingen, en de naam van de klant die ze plaatste.</p>'
                . '<p lang="nl">Kolommen: bestelnummer, naam van de klant, vrachtkost.</p>',
            'solution' => "SELECT o.OrderID, c.CompanyName, o.Freight\nFROM Orders AS o\nINNER JOIN Customers AS c ON c.CustomerID = o.CustomerID\nWHERE o.Freight > (SELECT AVG(Freight) FROM Orders);",
        ],
        [
            'title'    => 'Never with Federal Shipping',
            'points'   => 10,
            'task'     => '<p>The shipper <em>Federal Shipping</em> plans a promotion for customers who do not know them yet. Which customers never had a single order shipped by Federal Shipping? Customers without any order count too.</p>'
                . '<p>Columns: customer name.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> De vervoerder <em>Federal Shipping</em> plant een actie voor klanten die hen nog niet kennen. Welke klanten kregen nog nooit een bestelling geleverd door Federal Shipping? Klanten zonder enige bestelling tellen ook mee.</p>'
                . '<p lang="nl">Kolommen: naam van de klant.</p>',
            'solution' => "SELECT CompanyName\nFROM Customers\nWHERE CustomerID NOT IN (\n  SELECT o.CustomerID\n  FROM Orders AS o\n  INNER JOIN Shippers AS s ON s.ShipperID = o.ShipVia\n  WHERE s.CompanyName = 'Federal Shipping'\n);",
        ],
        [
            'title'    => 'Top 5 customers of 1997',
            'points'   => 10,
            'task'     => '<p><em>Management</em> wants to thank the five best customers of 1997. The best customers are those with the highest revenue on the orders they placed in that year. '
                . 'Revenue is price times quantity of everything on the order; ignore discounts. Round the revenue to 2 decimals and put the best customer first.</p>'
                . '<p>Columns: customer name, revenue. Exactly five rows, highest revenue first.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> <em>Het management</em> wil de vijf beste klanten van 1997 bedanken. De beste klanten zijn die met de hoogste omzet op de bestellingen die ze in dat jaar plaatsten. '
                . 'Omzet is prijs maal aantal van alles op de bestelling; hou geen rekening met kortingen. Rond de omzet af op 2 decimalen en zet de beste klant eerst.</p>'
                . '<p lang="nl">Kolommen: naam van de klant, omzet. Precies vijf rijen, hoogste omzet eerst.</p>',
            'solution' => "SELECT c.CompanyName, ROUND(SUM(od.UnitPrice * od.Quantity), 2) AS Revenue\nFROM Customers AS c\nINNER JOIN Orders AS o ON o.CustomerID = c.CustomerID\nINNER JOIN OrderDetails AS od ON od.OrderID = o.OrderID\nWHERE YEAR(o.OrderDate) = 1997\nGROUP BY c.CustomerID, c.CompanyName\nORDER BY Revenue DESC\nLIMIT 5;",
            'ordered'  => true,
        ],
        [
            'title'    => 'Pricey categories',
            'points'   => 10,
            'task'     => '<p><em>Purchasing</em> wants to know which product categories are pricey: categories whose products cost on average more than the average price of all products together. '
                . 'Round the average price of the category to 2 decimals.</p>'
                . '<p>Columns: category name, average price of the category.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> <em>Aankoop</em> wil weten welke productcategorieën duur zijn: categorieën waarvan de producten gemiddeld meer kosten dan de gemiddelde prijs van alle producten samen. '
                . 'Rond de gemiddelde prijs van de categorie af op 2 decimalen.</p>'
                . '<p lang="nl">Kolommen: naam van de categorie, gemiddelde prijs van de categorie.</p>',
            'solution' => "SELECT c.CategoryName, ROUND(AVG(p.UnitPrice), 2) AS AvgPrice\nFROM Categories AS c\nINNER JOIN Products AS p ON p.CategoryID = c.CategoryID\nGROUP BY c.CategoryID, c.CategoryName\nHAVING AVG(p.UnitPrice) > (SELECT AVG(UnitPrice) FROM Products);",
        ],
        // ---- ERD: a briefing only, no names, no verdict ----
        [
            'type'     => 'erd',
            'title'    => 'ERD: Fitness club',
            'points'   => 20,
            'feedback' => false,
            'task'     => '<h3>English</h3>'
                . '<p>A <strong>fitness club</strong> needs a database.</p>'
                . '<p>People become a member with their first name, last name, e-mail address and the day they joined. '
                . 'Every member has one membership plan, for example Basic or Premium. A plan has a name and a monthly price.</p>'
                . '<p>The club offers group classes such as yoga or spinning. A class has a name and a level of difficulty. '
                . 'A class is given many times: every session of a class takes place in one room, is led by one trainer, starts at a certain moment and lasts a number of minutes. '
                . 'A room has a name and a maximum number of people. Of a trainer the club keeps the first name, the last name and the day they were hired.</p>'
                . '<p>Members book a place in a session. A member can book many sessions and a session is booked by many members. '
                . 'The club keeps the moment of the booking and whether the member really showed up.</p>'
                . '<p>Design the database for this case. A complete design has entities with their attributes and data types, primary keys, foreign keys, '
                . 'and relationships with the right ends (one or many).</p>'
                . '<hr class="lang">'
                . '<h3 lang="nl">Nederlands</h3>'
                . '<div lang="nl">'
                . '<p>Een <strong>fitnessclub</strong> heeft een databank nodig.</p>'
                . '<p>Mensen worden lid met hun voornaam, achternaam, e-mailadres en de dag van inschrijving. '
                . 'Elk lid heeft één abonnement, bijvoorbeeld Basic of Premium. Een abonnement heeft een naam en een maandprijs.</p>'
                . '<p>De club biedt groepslessen aan zoals yoga of spinning. Een groepsles heeft een naam en een moeilijkheidsgraad. '
                . 'Een groepsles wordt vaak gegeven: elke sessie van een groepsles vindt plaats in één zaal, wordt geleid door één trainer, begint op een bepaald moment en duurt een aantal minuten. '
                . 'Een zaal heeft een naam en een maximum aantal personen. Van een trainer houdt de club de voornaam, de achternaam en de dag van indiensttreding bij.</p>'
                . '<p>Leden reserveren een plaats in een sessie. Een lid kan veel sessies reserveren en een sessie wordt door veel leden gereserveerd. '
                . 'De club houdt het moment van de reservatie bij en of het lid echt is komen opdagen.</p>'
                . '<p>Ontwerp de databank voor deze casus. Een volledig ontwerp heeft entiteiten met hun attributen en datatypes, primaire sleutels, vreemde sleutels '
                . 'en relaties met de juiste uiteinden (één of veel).</p>'
                . '</div>',
            'solution' => "Plans: PlanID int PK, Name varchar, MonthlyPrice decimal\n"
                . "Members: MemberID int PK, FirstName varchar, LastName varchar, Email varchar, JoinedOn date, PlanID int > Plans\n"
                . "Bookings: MemberID int PK > Members, SessionID int PK > Sessions, BookedAt datetime, Attended boolean\n"
                . "Sessions: SessionID int PK, StartsAt datetime, Minutes int, ClassID int > Classes, RoomID int > Rooms, TrainerID int > Trainers\n"
                . "Classes: ClassID int PK, Name varchar, Level varchar\n"
                . "+ Rooms: RoomID int PK, Name varchar, Capacity int\n"
                . "+ Trainers: TrainerID int PK, FirstName varchar, LastName varchar, HiredOn date",
        ],
        // ---- Written: statements that change the database ('type' => 'write': stored, never run, no verdict) ----
        // Added after the test exam was opened: new assignments go at the END, because the
        // answers are stored by assignment number.
        [
            'type'     => 'write',
            'title'    => 'From ERD to tables',
            'points'   => 10,
            'task'     => '<p>A cooking site made this design. Write the <strong>CREATE TABLE</strong> statements that build it in MySQL, in an order that works.</p>'
                . '<erd>
Chefs: ChefID int PK, FirstName varchar(30), LastName varchar(30)
Recipes: RecipeID int PK, Name varchar(60), Minutes int, Vegetarian boolean, ChefID int > Chefs
RecipeIngredients: RecipeID int PK > Recipes, IngredientID int PK > Ingredients, Quantity decimal(6,2)
Ingredients: IngredientID int PK, Name varchar(40), Unit varchar(10)
</erd>'
                . '<p>Every table gets its primary key and its foreign keys. The keys of chefs, recipes and ingredients are numbered automatically. '
                . 'Every column must be filled in, except the unit of an ingredient. A recipe is not vegetarian unless said otherwise.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Een kooksite maakte dit ontwerp. Schrijf de <strong>CREATE TABLE</strong>-statements die het in MySQL bouwen, in een volgorde die werkt.</p>'
                . '<p lang="nl">Elke tabel krijgt haar primaire sleutel en haar vreemde sleutels. De sleutels van chefs, recepten en ingrediënten worden automatisch genummerd. '
                . 'Elke kolom moet ingevuld zijn, behalve de eenheid van een ingrediënt. Een recept is niet vegetarisch, tenzij anders aangegeven.</p>',
            'solution' => "CREATE TABLE Chefs (\n    ChefID    INT         NOT NULL AUTO_INCREMENT,\n    FirstName VARCHAR(30) NOT NULL,\n    LastName  VARCHAR(30) NOT NULL,\n    PRIMARY KEY (ChefID)\n);\n\n"
                . "CREATE TABLE Ingredients (\n    IngredientID INT         NOT NULL AUTO_INCREMENT,\n    Name         VARCHAR(40) NOT NULL,\n    Unit         VARCHAR(10),\n    PRIMARY KEY (IngredientID)\n);\n\n"
                . "CREATE TABLE Recipes (\n    RecipeID   INT         NOT NULL AUTO_INCREMENT,\n    Name       VARCHAR(60) NOT NULL,\n    Minutes    INT         NOT NULL,\n    Vegetarian BOOLEAN     NOT NULL DEFAULT 0,\n    ChefID     INT         NOT NULL,\n    PRIMARY KEY (RecipeID),\n    FOREIGN KEY (ChefID) REFERENCES Chefs (ChefID)\n);\n\n"
                . "CREATE TABLE RecipeIngredients (\n    RecipeID     INT          NOT NULL,\n    IngredientID INT          NOT NULL,\n    Quantity     DECIMAL(6,2) NOT NULL,\n    PRIMARY KEY (RecipeID, IngredientID),\n    FOREIGN KEY (RecipeID)     REFERENCES Recipes (RecipeID),\n    FOREIGN KEY (IngredientID) REFERENCES Ingredients (IngredientID)\n);",
        ],
        [
            'type'     => 'write',
            'title'    => 'A new shipper',
            'points'   => 5,
            'task'     => '<p>Northwind starts working with a new shipper: <em>Flash Parcel</em>, phone number (503) 555-0199. Write the statement that adds it. The database gives it its number.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Northwind gaat werken met een nieuwe vervoerder: <em>Flash Parcel</em>, telefoonnummer (503) 555-0199. Schrijf het statement dat hem toevoegt. De databank geeft hem zijn nummer.</p>',
            'solution' => "INSERT INTO Shippers (CompanyName, Phone)\nVALUES ('Flash Parcel', '(503) 555-0199');",
        ],
        [
            'type'     => 'write',
            'title'    => 'A price increase',
            'points'   => 5,
            'task'     => '<p>The supplier <em>Exotic Liquids</em> raises its prices: all its products become 10% more expensive. Write the statement that changes the prices. You only know the name of the supplier, not its number.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> De leverancier <em>Exotic Liquids</em> verhoogt zijn prijzen: al zijn producten worden 10% duurder. Schrijf het statement dat de prijzen aanpast. Je kent alleen de naam van de leverancier, niet zijn nummer.</p>',
            'solution' => "UPDATE Products\nSET UnitPrice = UnitPrice * 1.10\nWHERE SupplierID = (SELECT SupplierID FROM Suppliers WHERE CompanyName = 'Exotic Liquids');",
        ],
        [
            'type'     => 'write',
            'title'    => 'Cleaning up customers',
            'points'   => 5,
            'task'     => '<p>Northwind cleans up its customer list: every customer that never placed an order is removed. Write the statement.</p>'
                . '<hr class="lang">'
                . '<p lang="nl"><em>NL:</em> Northwind ruimt zijn klantenlijst op: elke klant die nooit een bestelling plaatste, wordt verwijderd. Schrijf het statement.</p>',
            'solution' => "DELETE FROM Customers\nWHERE CustomerID NOT IN (SELECT CustomerID FROM Orders);",
        ],
    ],
];
