IF NOT EXISTS (SELECT '' FROM sys.databases WHERE name = 'InventarioExamen')
BEGIN
	CREATE DATABASE InventarioExamen;
END
GO

USE InventarioExamen;
GO

IF  EXISTS (SELECT '' FROM SYS.OBJECTS WHERE OBJECT_ID=OBJECT_ID('Productos') AND type='U')
	DROP TABLE Productos
GO

CREATE TABLE Productos (
    Id INT IDENTITY(1,1) PRIMARY KEY,
    Nombre NVARCHAR(100) NOT NULL,
    Descripcion NVARCHAR(255) NULL,
    Precio DECIMAL(10,2) NOT NULL,
    Stock INT NOT NULL DEFAULT 0,
    FechaRegistro DATETIME DEFAULT GETDATE(),
	FechaModificacion DATETIME DEFAULT GETDATE(),
	Estado BIT NOT NULL DEFAULT 1
);

 
IF EXISTS (SELECT '' FROM SYS.OBJECTS WHERE OBJECT_ID=OBJECT_ID('SP_CrearProductos') AND type='P')
	DROP PROCEDURE SP_CrearProductos
GO

CREATE PROCEDURE SP_CrearProductos
@nombre NVARCHAR(100),
@descripcion NVARCHAR(255),
@precio DECIMAL(10,2),
@stock INT

-- =============================================
-- Author:		FABIOLA PAEZ ARAMBURO
-- Create date: 21/12/2026
-- Description:	Crea nuevos registros de productos
-- Parametros de ejecución: SP_CrearProductos 'tenis', 'marca nike', 200.30, 100
-- =============================================
AS
BEGIN
	
	SET NOCOUNT ON;

    INSERT INTO Productos (Nombre, Descripcion, Precio, Stock) VALUES (@nombre, @descripcion, @precio, @stock)

	SELECT @@IDENTITY

	SET NOCOUNT OFF;
END
GO


 
IF EXISTS (SELECT '' FROM SYS.OBJECTS WHERE OBJECT_ID=OBJECT_ID('SP_ObtieneProductos') AND type='P')
	DROP PROCEDURE SP_ObtieneProductos
GO

CREATE PROCEDURE SP_ObtieneProductos


-- =============================================
-- Author:		FABIOLA PAEZ ARAMBURO
-- Create date: 21/12/2026
-- Description: Obtiene los productos activos
-- Parametros de ejecucion: SP_ObtieneProductos
-- =============================================
AS
BEGIN
	
	SET NOCOUNT ON;

    SELECT Id, Nombre, Descripcion, Precio, Stock, FechaRegistro, FechaModificacion FROM Productos(NOLOCK) WHERE Estado = 1

	SET NOCOUNT OFF;
END
GO

 
IF EXISTS (SELECT '' FROM SYS.OBJECTS WHERE OBJECT_ID=OBJECT_ID('SP_ModificarProducto') AND type='P')
	DROP PROCEDURE SP_ModificarProducto
GO

CREATE PROCEDURE SP_ModificarProducto
@nombre NVARCHAR(100),
@descripcion NVARCHAR(255),
@precio DECIMAL(10,2),
@stock INT,
@id INT

-- =============================================
-- Author:		FABIOLA PAEZ ARAMBURO
-- Create date: 22/12/2026
-- Description: Modifica producto por ID
-- Parametros de ejecución: SP_ModificarProducto 'tenis', 'marca nike', 200.30, 10, 1
-- =============================================
AS
BEGIN
	
	SET NOCOUNT ON;

    UPDATE Productos SET Nombre = @nombre, Descripcion = @descripcion, Precio = @precio, Stock = @stock, FechaModificacion = GETDATE() WHERE 
	ID = @id

	SELECT @id

	SET NOCOUNT OFF;
END
GO

 
IF EXISTS (SELECT '' FROM SYS.OBJECTS WHERE OBJECT_ID=OBJECT_ID('SP_EliminaProducto') AND type='P')
	DROP PROCEDURE SP_EliminaProducto
GO

CREATE PROCEDURE SP_EliminaProducto
@id INT

-- =============================================
-- Author:		FABIOLA PAEZ ARAMBURO
-- Create date: 22/12/2026
-- Description:	Elimina producto, borrado logico
-- =============================================
AS
BEGIN
	
	SET NOCOUNT ON;

    UPDATE Productos SET Estado = 0 WHERE ID = @id

	SELECT @id

	SET NOCOUNT OFF;
END
GO

INSERT INTO Productos (Nombre, Descripcion, Precio, Stock) VALUES

('tenis', 'marca nike', 500.30, 100),
('sandaliras', 'para dama', 25.36, 800),
('zapato', 'casual', 499, 200),
('calcetines', 'blancos', 60, 500),
('botas', 'americanas', 788, 20)


