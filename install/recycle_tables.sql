-- Reciclagem / Desmanche de Itens — Plugin Recycle
-- Regras vinculadas ao catálogo do shopping (mucrm_shop_items) + logs de transações
-- Rode no SQL Server

IF OBJECT_ID('mucrm_recycle_logs', 'U') IS NOT NULL
  DROP TABLE mucrm_recycle_logs;
GO

IF OBJECT_ID('mucrm_recycle_rules', 'U') IS NOT NULL
  DROP TABLE mucrm_recycle_rules;
GO

CREATE TABLE mucrm_recycle_rules (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  item_proto_id INT NOT NULL,
  min_level INT NOT NULL DEFAULT 0,
  allow_normal TINYINT NOT NULL DEFAULT 0,
  allow_excellent TINYINT NOT NULL DEFAULT 0,
  allow_ancient TINYINT NOT NULL DEFAULT 0,
  allow_harmony TINYINT NOT NULL DEFAULT 0,
  allow_socket TINYINT NOT NULL DEFAULT 0,
  allow_380 TINYINT NOT NULL DEFAULT 0,
  currency_type INT NOT NULL DEFAULT 0,
  reward_amount INT NOT NULL DEFAULT 0,
  status TINYINT NOT NULL DEFAULT 1,
  created_at DATETIME NULL DEFAULT GETDATE(),
  updated_at DATETIME NULL DEFAULT GETDATE(),

  CONSTRAINT FK_mucrm_recycle_rules_shop_proto FOREIGN KEY (item_proto_id) REFERENCES mucrm_shop_items(id)
);
GO

CREATE INDEX idx_mucrm_recycle_rules_proto ON mucrm_recycle_rules(item_proto_id, status);
GO

CREATE TABLE mucrm_recycle_logs (
  id INT IDENTITY(1, 1) PRIMARY KEY,
  account_id VARCHAR(10) NOT NULL,
  item_details_json NVARCHAR(MAX) NOT NULL,
  currency INT NOT NULL,
  total_amount INT NOT NULL DEFAULT 0,
  created_at DATETIME NULL DEFAULT GETDATE()
);
GO

CREATE INDEX idx_mucrm_recycle_logs_account ON mucrm_recycle_logs(account_id);
GO
