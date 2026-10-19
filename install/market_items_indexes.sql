-- Índices do mercado de itens (instalações já existentes)
-- Rode no SQL Server. Seguro reexecutar.

IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'idx_mucrm_market_items_user_hex'
      AND object_id = OBJECT_ID(N'dbo.mucrm_market_items')
)
BEGIN
    CREATE INDEX idx_mucrm_market_items_user_hex
        ON dbo.mucrm_market_items(username, item_hex);
END
GO

IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'idx_mucrm_market_items_username'
      AND object_id = OBJECT_ID(N'dbo.mucrm_market_items')
)
BEGIN
    CREATE INDEX idx_mucrm_market_items_username
        ON dbo.mucrm_market_items(username);
END
GO
