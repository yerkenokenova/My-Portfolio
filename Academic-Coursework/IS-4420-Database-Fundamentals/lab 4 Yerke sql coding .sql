DROP DATABASE IF EXISTS Lab_4_Yerke; -- Example: Lab_4_Yerke
CREATE DATABASE Lab_4_Yerke;

USE Lab_4_Yerke;

-- Create the Customers table
DROP TABLE IF EXISTS Customers;
CREATE TABLE Customers
( CustomerID		SMALLINT NOT NULL AUTO_INCREMENT, -- Surrogate Primary Key
  FirstName			VARCHAR(30) NOT NULL,
  MiddleName		VARCHAR(30) DEFAULT NULL,
  LastName			VARCHAR(30) NOT NULL,
  StreetAddress		VARCHAR(45) NOT NULL,
  City				VARCHAR(30) NOT NULL,
  State			CHAR(2) NOT NULL,
  ZipCode			VARCHAR(10) NOT NULL,
  CONSTRAINT PK_Customers_CustomerID PRIMARY KEY ( CustomerID )
);

ALTER TABLE Customers ADD EmailOptIn CHAR (1) DEFAULT 'Y';

INSERT INTO Customers ( FirstName,MiddleName, LastName, StreetAddress,City,State,ZipCode)
VALUES ('Jacob',NULL, 'Case', '12309 Ventura Street','Los Angeles','CA','95634' );

INSERT INTO Customers ( FirstName,MiddleName, LastName, StreetAddress,City,State,ZipCode)
VALUES ('Gustavo',NULL, 'Fring','101 Cartel BLVD','Albuquerque','NM','85347' );

SELECT * FROM Customers;


-- Create the CustomerEmails table
DROP TABLE IF EXISTS CustomerEmails;
CREATE TABLE CustomerEmails
( CustomerID			SMALLINT NOT NULL,
  EmailAddress			VARCHAR(254) NOT NULL,
  PrimaryEmailFlag		CHAR(1) NOT NULL DEFAULT 'Y',
  CONSTRAINT PK_CustomerEmails_CustomerID_EmailAddress PRIMARY KEY ( CustomerID, EmailAddress ),
  CONSTRAINT FK_CustomerEmails_CustomerID FOREIGN KEY ( CustomerID ) REFERENCES Customers ( CustomerID ),
  CONSTRAINT CHECK_CustomerEmails_PrimaryEmailFlag CHECK ( PrimaryEmailFlag IN ( 'Y', 'N' ) )
);



INSERT INTO CustomerEmails (CustomerID, EmailAddress, PrimaryEmailFlag)
VALUES  ( 1, 'jacob@gmail.com', 'Y'),
		(2, 'GusFring@gmail.com', 'Y');

SELECT * FROM CustomerEmails;


-- Create the Employees table
DROP TABLE IF EXISTS Employees;
CREATE TABLE Employees
( EmployeeID			SMALLINT NOT NULL AUTO_INCREMENT, -- Surrogate Primary Key
  SSN					CHAR(11) NOT NULL,
  FirstName				VARCHAR(30) NOT NULL,
  MiddleName			VARCHAR(30) DEFAULT NULL,
  LastName				VARCHAR(30) NOT NULL,
  StreetAddress			VARCHAR(35) NOT NULL,
  City					VARCHAR(30) NOT NULL,
  State				CHAR(2) NOT NULL,
  ZipCode				VARCHAR(10) NOT NULL,
  Title					VARCHAR(25) NOT NULL,
  Salary				DECIMAL(8,2) NOT NULL,
  CONSTRAINT PK_Employees_EmployeeID PRIMARY KEY ( EmployeeID )
);

INSERT INTO Employees (SSN, FirstName, MiddleName, LastName, StreetAddress,City,State,ZipCode,Title, Salary)
VALUES ('05030434567','Lola',NULL,'Patrick', '23461 Orange County Street','Los Angeles','CA','96112','manager','7000');

INSERT INTO Employees (SSN, FirstName, MiddleName, LastName, StreetAddress,City,State,ZipCode,Title, Salary)
VALUES ('67234516743','Emily',NULL,'Kellin', '151 S Connor Rd','Salt Lake City','UT','84112','student leader','1500');

-- Create the Orders table
DROP TABLE IF EXISTS Orders;
CREATE TABLE Orders
( OrderID				INT NOT NULL AUTO_INCREMENT, -- Surrogate Primary Key
  EmployeeID			SMALLINT NOT NULL,
  CustomerID			SMALLINT NOT NULL,
  OrderDate				DATE NOT NULL,
  OrderTime				TIME NOT NULL,
  CONSTRAINT PK_Orders_OrderID PRIMARY KEY ( OrderID ),
  CONSTRAINT FK_Orders_EmployeeID FOREIGN KEY ( EmployeeID ) REFERENCES Employees ( EmployeeID ),
  CONSTRAINT FK_Orders_CustomerID FOREIGN KEY ( CustomerID ) REFERENCES Customers ( CustomerID )
);

INSERT INTO Orders (EmployeeID, CustomerID,OrderDate, OrderTime)
VALUES ('1','1','2025-04-14', '13:00:25');

INSERT INTO Orders (EmployeeID, CustomerID,OrderDate, OrderTime)
VALUES ('2','2','2023-02-15', '2:00:27');

SELECT * FROM Employees;

-- Create the Statuses table
DROP TABLE IF EXISTS Statuses;
CREATE TABLE Statuses
( StatusID				TINYINT NOT NULL AUTO_INCREMENT, -- Surrogate Primary Key
  StatusName			VARCHAR(25) NOT NULL,
  StatusDescription		VARCHAR(100) NOT NULL,
  CONSTRAINT PK_Statuses_StatusID PRIMARY KEY ( StatusID )
);

INSERT INTO Statuses (StatusName, StatusDescription)
VALUES ('Summer','is coming');

INSERT INTO Statuses (StatusName, StatusDescription)
VALUES ('Winter','cold');


-- Create the OrderStatuses table
DROP TABLE IF EXISTS OrderStatuses;
CREATE TABLE OrderStatuses
( OrderID				INT NOT NULL,
  StatusID				TINYINT NOT NULL,
  StatusDate			DATE NOT NULL,
  StatusTime			TIME NOT NULL,
  CONSTRAINT PK_OrderStatuses_OrderID_StatusID PRIMARY KEY ( OrderID, StatusID ),
  CONSTRAINT FK_OrderStatuses_OrderID FOREIGN KEY ( OrderID ) REFERENCES Orders ( OrderID ),
  CONSTRAINT FK_OrderStatuses_StatusID FOREIGN KEY ( StatusID ) REFERENCES Statuses ( StatusID )
);

INSERT INTO OrderStatuses (OrderID, StatusID, StatusDate, StatusTime)
VALUES ('1','1','2013-12-01','1:02:29');

INSERT INTO OrderStatuses (OrderID, StatusID, StatusDate, StatusTime)
VALUES ('2','2','2011-10-03','2:09:59');


CREATE TABLE Dependents
(EmployeeID SMALLINT NOT NULL,
DependentNumber TINYINT NOT NULL,
FirstName VARCHAR(50) NOT NULL,
LastName VARCHAR (50) NOT NULL,
BirthDate DATE NOT NULL,
SSN CHAR(11),

CONSTRAINT PK_Dependents_EmployeeID_DependentNumber PRIMARY KEY ( EmployeeID, DependentNumber ),
CONSTRAINT FK_Dependets_EmployeeID  FOREIGN KEY ( EmployeeID ) REFERENCES Employees ( EmployeeID )
);

INSERT INTO Dependents (EmployeeID, DependentNumber,FirstName, LastName, BirthDate,SSN)
VALUES ('1','3','Lola','Patrick','2004-12-03','05030434567');

INSERT INTO Dependents (EmployeeID, DependentNumber,FirstName, LastName, BirthDate,SSN)
VALUES ('2','1','Emily','Kellin','2003-06-18','67234516743');

DROP TABLE IF EXISTS Products;


CREATE TABLE Products
(ProductID INT NOT NULL,
ProductName VARCHAR (50) NOT NULL,
ProductDescription VARCHAR(250) NOT NULL,
SalesPrice DECIMAL(18,2) NOT NULL,
InventoryOnHand SMALLINT NOT NULL,

CONSTRAINT PK_Products_ProductID PRIMARY KEY (ProductID)
);

INSERT INTO Products (ProductID, ProductName, ProductDescription, SalesPrice, InventoryOnHand)
VALUES ('8823','apple','sweet','2','400');

INSERT INTO Products (ProductID, ProductName, ProductDescription, SalesPrice, InventoryOnHand)
VALUES ('5632','pineapple','summer','5','360');

SELECT * FROM Products;

CREATE TABLE Vendors
(VendorID SMALLINT NOT NULL ,
VendorName VARCHAR(50) NOT NULL,
VendorDescription VARCHAR(250) NOT NULL,

CONSTRAINT PK_Vendors_VendorID PRIMARY KEY (VendorID)
);

INSERT INTO Vendors (VendorID,VendorName,VendorDescription)
VALUES ('849','queen','majesty');
INSERT INTO Vendors (VendorID,VendorName,VendorDescription)
VALUES ('320','king','lol');

SELECT * FROM Vendors;

CREATE TABLE ProductVendors
(ProductID 	INT NOT NULL,
VendorID 	SMALLINT NOT NULL,
UnitCost DECIMAL (18,2) NOT NULL,

CONSTRAINT PK_ProductVendors_ProductID_VendorID PRIMARY KEY (ProductID, VendorID),
CONSTRAINT FK_ProductVendors_ProductID FOREIGN KEY (ProductID) REFERENCES Products (ProductID),
CONSTRAINT FK_ProductVendors_VendorID FOREIGN KEY (VendorID) REFERENCES Vendors (VendorID)
);

INSERT INTO ProductVendors (ProductID, VendorID, UnitCost)
VALUES ('5632','849','90');

INSERT INTO ProductVendors (ProductID, VendorID, UnitCost)
VALUES ('8823','320','30');

CREATE TABLE ProductPriceHistory
(ProductID INT NOT NULL,
PriceChangeDate DATE NOT NULL, 
SalesPrice DECIMAL(18,2) NOT NULL,

CONSTRAINT PK_ProductPriceHistory_PriceChangeDate PRIMARY KEY(ProductID, PriceChangeDate),
CONSTRAINT FK_ProductPriceHistory_ProductID FOREIGN KEY (ProductID) REFERENCES Products (ProductID)
);

INSERT INTO ProductPriceHistory (ProductID, PriceChangeDate, SalesPrice)
VALUES ('8823','2017-05-27','38');

INSERT INTO ProductPriceHistory (ProductID, PriceChangeDate, SalesPrice)
VALUES ('5632','2013-02-17','78');


CREATE TABLE OrderLines 
(OrderID INT NOT NULL,
ProductID INT NOT NULL,
Price DECIMAL(18,2) NOT NULL,
Quantity INT NOT NULL,

CONSTRAINT PK_OrderLines PRIMARY KEY (OrderID,ProductID),   
CONSTRAINT FK_OrderLines_OrderID FOREIGN KEY (OrderID) REFERENCES Orders (OrderID),
CONSTRAINT FK_OrderLines_ProductID FOREIGN KEY (ProductID) REFERENCES Products (ProductID)
);

INSERT INTO OrderLines (OrderID, ProductID, Price, Quantity)
VALUES ('1','5632','400','20');

INSERT INTO OrderLines (OrderID, ProductID, Price, Quantity)
VALUES ('2','8823','300','40');
