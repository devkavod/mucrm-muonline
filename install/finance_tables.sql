-- Lançamentos financeiros manuais (entradas + contas a pagar/saídas)
-- Rode no SQL Server (MuOnline / banco do site)

IF OBJECT_ID('dbo.mucrm_finance_entries', 'U') IS NULL
BEGIN
  CREATE TABLE dbo.mucrm_finance_entries (
    id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
    type VARCHAR(20) NOT NULL,
    title NVARCHAR(150) NOT NULL,
    description NVARCHAR(500) NULL,
    category VARCHAR(50) NULL,
    amount DECIMAL(12, 2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'paid',
    due_date DATE NULL,
    paid_at DATETIME NULL,
    payment_method VARCHAR(50) NULL,
    receipt VARCHAR(255) NULL,
    reference VARCHAR(100) NULL,
    created_at DATETIME NULL DEFAULT GETDATE(),
    updated_at DATETIME NULL DEFAULT GETDATE()
  );

  CREATE INDEX idx_mucrm_finance_entries_type_status ON dbo.mucrm_finance_entries(type, status);
  CREATE INDEX idx_mucrm_finance_entries_created ON dbo.mucrm_finance_entries(created_at);
  CREATE INDEX idx_mucrm_finance_entries_paid ON dbo.mucrm_finance_entries(paid_at);
END
GO
