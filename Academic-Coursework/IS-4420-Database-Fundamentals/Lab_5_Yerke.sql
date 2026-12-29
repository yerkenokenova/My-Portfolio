
-- Student Name: <Nokenova, Yerke>
-- Student uNID: <u1493782>
USE Lab_5_Yerke;
-- Q1:

SELECT CustomerID,
	CONCAT(FirstName,' ',COALESCE (MiddleName,' '), ' ', LastName) AS FullName,
	State,
	EmailOptIn
FROM Customers
WHERE State <> 'NM'
AND EmailOPtIn = 'Y'
ORDER BY CustomerID;

-- Q2:
SELECT P.ProductID,
	   P.ProductName,
       PH.PriceChangeDate,
       PH.SalesPrice
FROM Products AS P
INNER JOIN ProductPriceHistory PH ON P.ProductID = PH.ProductID;

-- Q3:
SELECT E.EmployeeID,
	CONCAT(E.FirstName, '', COALESCE (E.MiddleName,''),'', E.LastName) AS EmployeeName,
    COUNT(D.EmployeeID) AS DependentCount
FROM Employees AS E
LEFT OUTER JOIN Dependents AS D ON E.EmployeeID = D.EmployeeID
GROUP BY E.EmployeeID, 
	E.Firstname, E.MiddleName, E.LastName
ORDER BY dependentCount DESC;

-- Q4:
SELECT C.CustomerID,
	C.FirstName, C.LastName,
    CE. * 
FROM Customers AS C
LEFT OUTER JOIN CustomerEmails AS CE ON c.CustomerID = CE.CustomerID
WHERE CE.CustomerID IS NULL;

-- Q5:
SELECT C.CustomerID,
C.FirstName, C.LastName, 
C.State,
O.OrderDate,
SUM(OL.Price * OL.Quantity) AS OrderTotal
FROM Customers AS C
INNER JOIN Orders AS O ON C.CustomerID = O.CustomerID
INNER JOIN OrderLines AS OL ON O.OrderID = OL.OrderID
WHERE C.State IN ('WA','CA')
GROUP BY C.CustomerID,
C.FirstName, C.LastName, 
C.State,
O.OrderDate
ORDER BY C.CustomerID ASC, O.OrderDate DESC;

-- Q6:
SELECT E.EmployeeID,
CONCAT(E.FirstName, '',COALESCE( E.MiddleName,''), '', E.LastName) AS EmployeeName,
 E.State,
 CONCAT(D.FirstName,'', D.LastName) AS DependentName, 
 D.BirthDate,
FLOOR(DATEDIFF(current_date(),BirthDate)/365) AS Age
FROM Employees AS E 
INNER JOIN Dependents AS D ON E.EmployeeID =D.EmployeeID
WHERE State ='CO'
ORDER BY BirthDate DESC;

	SELECT DATEDIFF(current_date(),'1979-05-25')/365;
    
-- Q7:
SELECT YEAR(O.OrderDate) AS OrderYear,
		MONTH(O.OrderDate) AS OrderMonth,
        SUM(OL.Price * OL.Quantity ) AS SalesVolume
FROM Orders AS O
INNER JOIN OrderLines AS OL ON O.OrderID=OL.OrderID
GROUP BY YEAR(O.OrderDate),
		MONTH(O.OrderDate)
ORDER BY YEAR(O.OrderDate),
		MONTH(O.OrderDate);
        
-- Q8:
SELECT O.OrderID, O.OrderDate,
	(
    
    SELECT S.StatusName
	FROM Statuses AS S
    INNER JOIN OrderStatuses AS OS ON S.StatusID = OS.StatusID
    WHERE OS.OrderID = O.OrderID
    ORDER BY OS.StatusDate DESC, OS.StatusTime DESC
    LIMIT 1 
    
	) AS CurrentStatus
FROM Orders AS O
ORDER BY OrderID ASC;

-- Q9:
SELECT
	CONCAT(E.FirstName,'', E.LastName) AS Employee,
    E.Title, 
    E.Salary
FROM Employees AS E
WHERE Salary > 
( SELECT AVG(Salary)
FROM Employees 

);
-- Q10:
SELECT V.VendorID,
V.VendorName, V.VendorDescription, P.ProductName
FROM Vendors AS V
INNER JOIN  ProductVendors AS PV ON V.VendorID=PV.VendorID
INNER JOIN  Products AS P ON PV.ProductID=P.ProductID
WHERE P.ProductName like 'Bear%' 
ORDER BY V.VendorID ASC;

-- Q11:
SELECT OL.OrderID,
O.OrderDate, P.ProductName, OL.Price, OL.Quantity, SUM(OL.Price*OL.Quantity) AS LineTotal
FROM OrderLines AS OL
INNER JOIN Orders AS O ON OL.OrderID=O.OrderID
INNER JOIN Products AS P ON OL.ProductID=P.ProductID
WHERE OL.OrderID = 6
GROUP BY OL.OrderID,O.OrderDate, P.ProductName, OL.Price, OL.Quantity

UNION

SELECT O.OrderID, 
O.OrderDate, 'Order Total' AS ProductName, NULL AS Price, NULL AS Quantity, SUM(OL.Price * OL.Quantity) AS LineTotal
FROM Orders AS O
INNER JOIN OrderLines AS OL ON O.OrderID = OL.OrderID
WHERE O.OrderID = 6
GROUP BY O.OrderID, O.OrderDate;

-- Please put your answers to the review questions inside the multi-line comment below
/*

1: What is the difference between Calculated Columns vs Aggregations?

New columns created from already existing ones are called calculated columns; 
for instance, if you add price and tax to get the total. Row by row, it operates. 
SUM and AVERAGE are examples of aggregations that analyze multiple rows simultaneously and provide a single result. In other words, aggregations are for summaries, whereas computed columns are for details.


2: What is the GROUP BY clause used for?  Provide an example of when you would use it.

When you need to group your data and view the outcomes for each group, you use GROUP BY. 
For instance, you would group by client name if you wanted to know the total sales for each customer. 
It allows the usage of functions such as SUM or COUNT for each group rather than the entire table. 

3: Describe what Boolean (Predicate) Logic is, and how it is used to filter rows from the result set.

By determining whether something is true or untrue, boolean logic helps in data processing. 
It is used with operators like =, >, or AND in a WHERE condition. 
For instance, you might write something like WHERE State = 'CA' AND Age > 20 if you only want clients from California who are at least 20 years old.
 Only this kind of matching rows will be displayed.

4: Describe the difference between Joins vs Set Operators.  Describe the criteria for datasets to be combined when using set operators.

Joins are used to connect columns from other tables, such as combining order and customer information. 
Rows from two result sets are combined using set operators such as UNION or INTERSECT. 
Both results must have the same amount of columns, be in the same order, and have similar data types for them to be used with set operators. 
So, set operators put similar data on top of each other, and joins connect related information side by side.

*/





