-- MuCRM Queue — mucrm_failed_jobs (SQL Server)

IF OBJECT_ID('dbo.mucrm_failed_jobs', 'U') IS NULL
BEGIN
    CREATE TABLE dbo.mucrm_failed_jobs (
        id         BIGINT IDENTITY(1, 1) NOT NULL PRIMARY KEY,
        queue      VARCHAR(100)          NOT NULL,
        payload    NVARCHAR(MAX)         NOT NULL,
        exception  NVARCHAR(MAX)         NOT NULL,
        failed_at  DATETIME              NOT NULL
    );
END
GO
