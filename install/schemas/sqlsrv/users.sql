IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'users')
BEGIN
    CREATE TABLE [dbo].[users] (
        [id]         INT(10) UNSIGNED NOT NULL PRIMARY KEY IDENTITY(1,1),
        [email]      NVARCHAR(255)  NOT NULL,
        [password]   NVARCHAR(255) NOT NULL,
        [name]       NVARCHAR(80)  NOT NULL,
        [created_at] DATETIME2(0)  NOT NULL CONSTRAINT DF_users_created DEFAULT (SYSUTCDATETIME()),
        [updated_at] DATETIME2(0)  NOT NULL CONSTRAINT DF_users_updated DEFAULT (SYSUTCDATETIME())
    );
END
GO
