-- Guild Bank: páginas extras do baú virtual (site)
-- Rode se as tabelas já existem.

IF COL_LENGTH('mucrm_guild_bank_accounts', 'vault_pages') IS NULL
BEGIN
  ALTER TABLE mucrm_guild_bank_accounts ADD vault_pages INT NOT NULL DEFAULT 1;
END
GO

IF COL_LENGTH('mucrm_guild_bank_items', 'page_index') IS NULL
BEGIN
  ALTER TABLE mucrm_guild_bank_items ADD page_index INT NOT NULL DEFAULT 1;
END
GO

IF COL_LENGTH('mucrm_guild_bank_items', 'slot_line') IS NULL
BEGIN
  ALTER TABLE mucrm_guild_bank_items ADD slot_line INT NOT NULL DEFAULT 0;
END
GO

IF COL_LENGTH('mucrm_guild_bank_items', 'slot_column') IS NULL
BEGIN
  ALTER TABLE mucrm_guild_bank_items ADD slot_column INT NOT NULL DEFAULT 0;
END
GO

CREATE INDEX idx_guild_bank_items_page ON mucrm_guild_bank_items(account_id, page_index);
GO
