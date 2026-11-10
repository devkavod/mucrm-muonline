-- ============================================================================
-- MUCRM — Guild Bank (Baú Virtual + Carteira da Guild)
-- SQL Server 2008+
-- ============================================================================

IF OBJECT_ID('mucrm_guild_bank_ledger', 'U') IS NOT NULL DROP TABLE mucrm_guild_bank_ledger;
GO
IF OBJECT_ID('mucrm_guild_bank_permissions', 'U') IS NOT NULL DROP TABLE mucrm_guild_bank_permissions;
GO
IF OBJECT_ID('mucrm_guild_bank_jewels', 'U') IS NOT NULL DROP TABLE mucrm_guild_bank_jewels;
GO
IF OBJECT_ID('mucrm_guild_bank_wallets', 'U') IS NOT NULL DROP TABLE mucrm_guild_bank_wallets;
GO
IF OBJECT_ID('mucrm_guild_bank_items', 'U') IS NOT NULL DROP TABLE mucrm_guild_bank_items;
GO
IF OBJECT_ID('mucrm_guild_bank_accounts', 'U') IS NOT NULL DROP TABLE mucrm_guild_bank_accounts;
GO

-- Conta do sistema (1 por guild). Vinculada ao G_Name.
CREATE TABLE mucrm_guild_bank_accounts (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  guild_name VARCHAR(8) NOT NULL,
  status TINYINT NOT NULL DEFAULT 1, -- 1=active 0=suspended 2=dissolved_hold
  purchased_by VARCHAR(10) NOT NULL,
  purchased_at DATETIME NOT NULL DEFAULT GETDATE(),
  price_paid INT NOT NULL DEFAULT 0,
  coin_key INT NOT NULL DEFAULT 0,
  vault_capacity INT NOT NULL DEFAULT 120, -- células por página (15x8)
  vault_pages INT NOT NULL DEFAULT 1,      -- páginas do baú no site
  notes NVARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT GETDATE(),
  updated_at DATETIME NOT NULL DEFAULT GETDATE(),
  CONSTRAINT UQ_mucrm_guild_bank_accounts_guild UNIQUE (guild_name)
);
GO

CREATE INDEX idx_guild_bank_accounts_status ON mucrm_guild_bank_accounts(status);
GO

-- Itens do baú virtual (hex completo, independente do Warehouse)
CREATE TABLE mucrm_guild_bank_items (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  account_id UNIQUEIDENTIFIER NOT NULL,
  guild_name VARCHAR(8) NOT NULL,
  item_hex VARCHAR(150) NOT NULL,
  item_proto_id INT NULL,
  width INT NOT NULL DEFAULT 1,
  height INT NOT NULL DEFAULT 1,
  section INT NOT NULL DEFAULT 0,
  page_index INT NOT NULL DEFAULT 1,
  slot_line INT NOT NULL DEFAULT 0,
  slot_column INT NOT NULL DEFAULT 0,
  locked TINYINT NOT NULL DEFAULT 0,
  deposited_by VARCHAR(10) NOT NULL,
  deposited_char VARCHAR(10) NULL,
  created_at DATETIME NOT NULL DEFAULT GETDATE(),
  updated_at DATETIME NOT NULL DEFAULT GETDATE(),
  CONSTRAINT FK_guild_bank_items_account FOREIGN KEY (account_id) REFERENCES mucrm_guild_bank_accounts(id)
);
GO

CREATE INDEX idx_guild_bank_items_guild ON mucrm_guild_bank_items(guild_name);
CREATE INDEX idx_guild_bank_items_account ON mucrm_guild_bank_items(account_id);
CREATE INDEX idx_guild_bank_items_page ON mucrm_guild_bank_items(account_id, page_index);
GO

-- Carteira (1 linha por moeda / guild)
CREATE TABLE mucrm_guild_bank_wallets (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  account_id UNIQUEIDENTIFIER NOT NULL,
  guild_name VARCHAR(8) NOT NULL,
  coin_key INT NOT NULL,
  balance INT NOT NULL DEFAULT 0,
  total_deposited INT NOT NULL DEFAULT 0,
  total_withdrawn INT NOT NULL DEFAULT 0,
  total_spent INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT GETDATE(),
  updated_at DATETIME NOT NULL DEFAULT GETDATE(),
  CONSTRAINT UQ_guild_bank_wallet UNIQUE (account_id, coin_key),
  CONSTRAINT FK_guild_bank_wallets_account FOREIGN KEY (account_id) REFERENCES mucrm_guild_bank_accounts(id),
  CONSTRAINT CK_guild_bank_wallet_balance CHECK (balance >= 0)
);
GO

-- Banco de joias (saldo numérico)
CREATE TABLE mucrm_guild_bank_jewels (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  account_id UNIQUEIDENTIFIER NOT NULL,
  guild_name VARCHAR(8) NOT NULL,
  jewel_key VARCHAR(32) NOT NULL,
  balance INT NOT NULL DEFAULT 0,
  total_deposited INT NOT NULL DEFAULT 0,
  total_withdrawn INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT GETDATE(),
  updated_at DATETIME NOT NULL DEFAULT GETDATE(),
  CONSTRAINT UQ_guild_bank_jewel UNIQUE (account_id, jewel_key),
  CONSTRAINT FK_guild_bank_jewels_account FOREIGN KEY (account_id) REFERENCES mucrm_guild_bank_accounts(id),
  CONSTRAINT CK_guild_bank_jewel_balance CHECK (balance >= 0)
);
GO

-- Permissões por personagem (membro da guild)
CREATE TABLE mucrm_guild_bank_permissions (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  account_id UNIQUEIDENTIFIER NOT NULL,
  guild_name VARCHAR(8) NOT NULL,
  character_name VARCHAR(10) NOT NULL,
  can_view_vault TINYINT NOT NULL DEFAULT 1,
  can_view_wallet TINYINT NOT NULL DEFAULT 1,
  can_deposit_item TINYINT NOT NULL DEFAULT 1,
  can_withdraw_item TINYINT NOT NULL DEFAULT 0,
  can_deposit_jewel TINYINT NOT NULL DEFAULT 1,
  can_withdraw_jewel TINYINT NOT NULL DEFAULT 0,
  can_deposit_coin TINYINT NOT NULL DEFAULT 1,
  can_withdraw_coin TINYINT NOT NULL DEFAULT 0,
  can_shop TINYINT NOT NULL DEFAULT 0,
  can_view_history TINYINT NOT NULL DEFAULT 1,
  daily_coin_limit INT NOT NULL DEFAULT 0,
  daily_jewel_limit INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT GETDATE(),
  updated_at DATETIME NOT NULL DEFAULT GETDATE(),
  CONSTRAINT UQ_guild_bank_perm UNIQUE (account_id, character_name),
  CONSTRAINT FK_guild_bank_perm_account FOREIGN KEY (account_id) REFERENCES mucrm_guild_bank_accounts(id)
);
GO

-- Ledger imutável (auditoria)
CREATE TABLE mucrm_guild_bank_ledger (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  account_id UNIQUEIDENTIFIER NOT NULL,
  guild_name VARCHAR(8) NOT NULL,
  tx_id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID(),
  op_type VARCHAR(40) NOT NULL,
  resource_type VARCHAR(20) NOT NULL, -- item|coin|jewel|system|permission|shop
  resource_key VARCHAR(64) NULL,
  amount INT NOT NULL DEFAULT 0,
  balance_before INT NULL,
  balance_after INT NULL,
  item_hex VARCHAR(150) NULL,
  account_login VARCHAR(10) NULL,
  character_name VARCHAR(10) NULL,
  origin NVARCHAR(80) NULL,
  destination NVARCHAR(80) NULL,
  authorized_by VARCHAR(10) NULL,
  admin_login VARCHAR(50) NULL,
  reason NVARCHAR(500) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'completed', -- completed|pending|cancelled|failed
  meta_json NVARCHAR(MAX) NULL,
  created_at DATETIME NOT NULL DEFAULT GETDATE()
);
GO

CREATE INDEX idx_guild_bank_ledger_guild ON mucrm_guild_bank_ledger(guild_name, created_at);
CREATE INDEX idx_guild_bank_ledger_op ON mucrm_guild_bank_ledger(op_type, created_at);
CREATE INDEX idx_guild_bank_ledger_tx ON mucrm_guild_bank_ledger(tx_id);
GO
