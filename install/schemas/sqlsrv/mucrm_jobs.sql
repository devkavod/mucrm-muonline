-- MuCRM Queue — mucrm_jobs (SQL Server)

IF OBJECT_ID('dbo.mucrm_jobs', 'U') IS NULL
BEGIN
    CREATE TABLE dbo.mucrm_jobs (
        id            BIGINT IDENTITY(1, 1) NOT NULL PRIMARY KEY,
        queue         VARCHAR(100)          NOT NULL CONSTRAINT DF_mucrm_jobs_queue DEFAULT ('default'),
        signature     VARCHAR(255)          NULL,
        payload       NVARCHAR(MAX)         NOT NULL,
        attempts      INT                   NOT NULL CONSTRAINT DF_mucrm_jobs_attempts DEFAULT (0),
        reserved_at   DATETIME              NULL,
        available_at  DATETIME              NOT NULL,
        created_at    DATETIME              NOT NULL CONSTRAINT DF_mucrm_jobs_created DEFAULT (GETDATE()),
        last_error    NVARCHAR(MAX)         NULL
    );

    CREATE INDEX idx_jobs_processing ON dbo.mucrm_jobs (reserved_at, available_at);

    ALTER TABLE dbo.mucrm_jobs
        ADD CONSTRAINT uq_mucrm_jobs_signature UNIQUE (signature);
END
GO
