-- MuCRM 2.0 — Personal Access Tokens (SQL Server)

IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'mucrm_api_tokens')
BEGIN
    CREATE TABLE [dbo].[mucrm_api_tokens] (
        [id]              BIGINT IDENTITY(1,1) NOT NULL PRIMARY KEY,
        [tokenable_type]  NVARCHAR(255)        NOT NULL,
        [tokenable_id]    NVARCHAR(255)        NOT NULL,
        [name]            NVARCHAR(255)        NOT NULL,
        [token]           CHAR(64)             NOT NULL,
        [abilities]       NVARCHAR(MAX)        NULL,
        [last_used_at]    DATETIME2(0)         NULL,
        [expires_at]      DATETIME2(0)         NULL,
        [created_at]      DATETIME2(0)         NOT NULL CONSTRAINT DF_mucrm_api_tokens_created DEFAULT (SYSUTCDATETIME())
    );

    CREATE UNIQUE INDEX [UQ_mucrm_api_tokens_token] ON [dbo].[mucrm_api_tokens] ([token]);
    CREATE INDEX [IX_mucrm_api_tokens_tokenable] ON [dbo].[mucrm_api_tokens] ([tokenable_type], [tokenable_id]);
END
GO
