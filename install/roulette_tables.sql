-- Roleta da Sorte — Shopping de baú (mesmo padrão do Combo Packages)
-- Tipos: coin | vip | item | troll
-- Rode no SQL Server

IF OBJECT_ID('mucrm_roulette_logs', 'U') IS NOT NULL
  DROP TABLE mucrm_roulette_logs;
GO

IF OBJECT_ID('mucrm_roulette_prizes', 'U') IS NOT NULL
  DROP TABLE mucrm_roulette_prizes;
GO

CREATE TABLE mucrm_roulette_prizes (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  name NVARCHAR(150) NOT NULL,
  image VARCHAR(255) NULL,
  type VARCHAR(50) NOT NULL,
  quantity INT NULL DEFAULT 0,
  type_coin INT NULL DEFAULT 0,
  type_vip INT NULL DEFAULT 0,
  probability DECIMAL(10, 4) NOT NULL DEFAULT 0,
  rarity VARCHAR(20) NOT NULL DEFAULT 'blue',
  active TINYINT NULL DEFAULT 1,
  sort_order INT NULL DEFAULT 0,

  -- Item do shopping (mucrm_shop_items) — entrega no baú via ItemHexService + VaultService
  item_proto_id INT NULL,
  item_level INT NULL DEFAULT 0,
  item_luck TINYINT NULL DEFAULT 0,
  item_skill TINYINT NULL DEFAULT 0,
  item_aditional INT NULL DEFAULT 0,
  item_excellent INT NULL DEFAULT 0, -- 0 | 3 | 5 | 6 (igual combo)
  item_380_active TINYINT NULL DEFAULT 0,
  item_harmony_opt INT NULL DEFAULT 0,
  item_ancient_opt TINYINT NULL DEFAULT 0, -- 0 | 1 | 2
  socket_1 INT NULL DEFAULT 255,
  socket_2 INT NULL DEFAULT 255,
  socket_3 INT NULL DEFAULT 255,
  socket_4 INT NULL DEFAULT 255,
  socket_5 INT NULL DEFAULT 255,

  created_at DATETIME NULL DEFAULT GETDATE(),
  updated_at DATETIME NULL DEFAULT GETDATE()
);
GO

CREATE TABLE mucrm_roulette_logs (
  id INT IDENTITY(1, 1) PRIMARY KEY,
  account_id NVARCHAR(10) NOT NULL,
  prize_id UNIQUEIDENTIFIER NOT NULL,
  prize_name NVARCHAR(150) NOT NULL,
  prize_type VARCHAR(50) NOT NULL,
  cost INT NULL DEFAULT 0,
  created_at DATETIME NULL DEFAULT GETDATE()
);
GO
