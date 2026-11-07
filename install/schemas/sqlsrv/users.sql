IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'users')
BEGIN
    CREATE TABLE [dbo].[users] (
        [email]      NVARCHAR(10)  NOT NULL PRIMARY KEY,
        [password]   NVARCHAR(255) NOT NULL,
        [name]       NVARCHAR(10)  NOT NULL,
        [created_at] DATETIME2(0)  NOT NULL CONSTRAINT DF_users_created DEFAULT (SYSUTCDATETIME()),
        [updated_at] DATETIME2(0)  NOT NULL CONSTRAINT DF_users_updated DEFAULT (SYSUTCDATETIME())
    );
END
GO
