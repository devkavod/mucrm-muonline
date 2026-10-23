-- Drops em ordem de dependência (filhas → pais) para respeitar FKs
IF OBJECT_ID('dbo.mucrm_ticket_messages', 'U') IS NOT NULL DROP TABLE dbo.mucrm_ticket_messages;
IF OBJECT_ID('dbo.mucrm_tickets', 'U') IS NOT NULL DROP TABLE dbo.mucrm_tickets;

IF OBJECT_ID('dbo.mucrm_post_comments', 'U') IS NOT NULL DROP TABLE dbo.mucrm_post_comments;
IF OBJECT_ID('dbo.mucrm_posts', 'U') IS NOT NULL DROP TABLE dbo.mucrm_posts;
IF OBJECT_ID('dbo.mucrm_post_categories', 'U') IS NOT NULL DROP TABLE dbo.mucrm_post_categories;

IF OBJECT_ID('dbo.mucrm_market_items', 'U') IS NOT NULL DROP TABLE dbo.mucrm_market_items;
IF OBJECT_ID('dbo.mucrm_market_characters', 'U') IS NOT NULL DROP TABLE dbo.mucrm_market_characters;

IF OBJECT_ID('dbo.mucrm_recycle_logs', 'U') IS NOT NULL DROP TABLE dbo.mucrm_recycle_logs;
IF OBJECT_ID('dbo.mucrm_recycle_rules', 'U') IS NOT NULL DROP TABLE dbo.mucrm_recycle_rules;

IF OBJECT_ID('dbo.mucrm_guardian_package_items', 'U') IS NOT NULL DROP TABLE dbo.mucrm_guardian_package_items;
IF OBJECT_ID('dbo.mucrm_guardian_packages', 'U') IS NOT NULL DROP TABLE dbo.mucrm_guardian_packages;

IF OBJECT_ID('dbo.mucrm_shop_offers', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_offers;
IF OBJECT_ID('dbo.mucrm_shop_combo_package_items', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_combo_package_items;
IF OBJECT_ID('dbo.mucrm_shop_combo_packages', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_combo_packages;
IF OBJECT_ID('dbo.mucrm_shop_combo_sub_categories', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_combo_sub_categories;
IF OBJECT_ID('dbo.mucrm_shop_combo_categories', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_combo_categories;
IF OBJECT_ID('dbo.mucrm_shop_sub_categories', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_sub_categories;
IF OBJECT_ID('dbo.mucrm_shop_categories', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_categories;
IF OBJECT_ID('dbo.mucrm_shop_combo_items', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_combo_items;
IF OBJECT_ID('dbo.mucrm_shop_items', 'U') IS NOT NULL DROP TABLE dbo.mucrm_shop_items;

IF OBJECT_ID('dbo.mucrm_downloads', 'U') IS NOT NULL DROP TABLE dbo.mucrm_downloads;
IF OBJECT_ID('dbo.mucrm_packages', 'U') IS NOT NULL DROP TABLE dbo.mucrm_packages;
IF OBJECT_ID('dbo.mucrm_sliders', 'U') IS NOT NULL DROP TABLE dbo.mucrm_sliders;
IF OBJECT_ID('dbo.mucrm_donations', 'U') IS NOT NULL DROP TABLE dbo.mucrm_donations;

IF OBJECT_ID('dbo.mucrm_roulette_prizes', 'U') IS NOT NULL DROP TABLE dbo.mucrm_roulette_prizes;
IF OBJECT_ID('dbo.mucrm_roulette_logs', 'U') IS NOT NULL DROP TABLE dbo.mucrm_roulette_logs;


GO
  IF OBJECT_ID('dbo.CashShopData', 'U') IS NULL BEGIN CREATE TABLE [dbo].[CashShopData] (
    [AccountID] VARCHAR(10) NOT NULL,
    [WCoinC] INT DEFAULT 0 NOT NULL,
    [WCoinP] INT DEFAULT 0 NOT NULL,
    [GoblinPoint] INT DEFAULT 0 NOT NULL,
    CONSTRAINT [PK_CashShopData] PRIMARY KEY CLUSTERED ([AccountID] ASC)
  );

END;

GO
  IF OBJECT_ID('dbo.PcPointData', 'U') IS NULL BEGIN CREATE TABLE [dbo].[PcPointData] (
    [AccountID] VARCHAR(10) NOT NULL,
    [PcPoint] INT NULL,
    CONSTRAINT [PK_PcPointData] PRIMARY KEY CLUSTERED ([AccountID] ASC)
  );

END;

GO
  CREATE TABLE mucrm_shop_items (
    id INT IDENTITY(1, 1) PRIMARY KEY,
    name varchar(100) NOT NULL,
    image varchar(255),
    section int NOT NULL DEFAULT 0,
    id_item int NOT NULL DEFAULT 0,
    x int NOT NULL DEFAULT 1,
    y int NOT NULL DEFAULT 1,
    req_strength int NOT NULL DEFAULT 0,
    req_dexterity int NOT NULL DEFAULT 0,
    req_energy int NOT NULL DEFAULT 0,
    req_vitality int NOT NULL DEFAULT 0,
    req_leadership int NOT NULL DEFAULT 0,
    req_level int NOT NULL DEFAULT 0,
    dw tinyint NOT NULL DEFAULT 0,
    dk tinyint NOT NULL DEFAULT 0,
    fe tinyint NOT NULL DEFAULT 0,
    mg tinyint NOT NULL DEFAULT 0,
    dl tinyint NOT NULL DEFAULT 0,
    su tinyint NOT NULL DEFAULT 0,
    rf tinyint NOT NULL DEFAULT 0,
    defense int NOT NULL DEFAULT 0,
    attackspeed int NOT NULL DEFAULT 0,
    damage_min int NOT NULL DEFAULT 0,
    damage_max int NOT NULL DEFAULT 0,
    durability int NOT NULL DEFAULT 0,
    use_level int NOT NULL DEFAULT 0,
    active_in_market tinyint NOT NULL DEFAULT 0
  );

CREATE UNIQUE INDEX idx_mucrm_unique_item ON mucrm_shop_items (section, id_item);

CREATE TABLE mucrm_shop_categories (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  name varchar(50) NOT NULL,
  slug varchar(50),
  description NVARCHAR(200),
  active tinyint DEFAULT 1,
  order_view int DEFAULT 0,
  repeat_socket tinyint DEFAULT 0,
  socket_active tinyint DEFAULT 0,
  use_380_active tinyint DEFAULT 0,
  harmony_active tinyint DEFAULT 0,
  elemental_active tinyint DEFAULT 0,
  ancient_active tinyint DEFAULT 0,
  ancient_mode int DEFAULT 1,
  coin_discount int DEFAULT 0
);

CREATE TABLE mucrm_shop_sub_categories (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  name varchar(50) NOT NULL,
  slug varchar(50),
  category_id UNIQUEIDENTIFIER NOT NULL,
  active tinyint DEFAULT 1,
  order_view int DEFAULT 0,
  level int DEFAULT 15,
  luck tinyint DEFAULT 1,
  skill tinyint DEFAULT 1,
  aditional int DEFAULT 28,
  excellent_count int DEFAULT 6,
  max_sockets int DEFAULT 5,
  tax_excellent int DEFAULT 0,
  tax_luck int DEFAULT 0,
  tax_skill int DEFAULT 0,
  tax_level int DEFAULT 0,
  CONSTRAINT FK_Shop_SubCategory FOREIGN KEY (category_id) REFERENCES mucrm_shop_categories(id)
);

CREATE TABLE mucrm_shop_combo_categories (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  name varchar(50) NOT NULL,
  slug varchar(50),
  description NVARCHAR(200),
  active tinyint DEFAULT 1,
  coin_discount int DEFAULT 0
);

CREATE TABLE mucrm_shop_combo_sub_categories (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  name varchar(50) NOT NULL,
  slug varchar(50),
  category_id UNIQUEIDENTIFIER NOT NULL,
  active tinyint DEFAULT 1,
  order_view int DEFAULT 1,
  CONSTRAINT FK_Shop_Combo_SubCategory FOREIGN KEY (category_id) REFERENCES mucrm_shop_combo_categories(id)
);

CREATE TABLE mucrm_shop_combo_packages (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  image VARCHAR(150),
  name varchar(50) NOT NULL,
  slug varchar(50),
  sub_category_id UNIQUEIDENTIFIER NOT NULL,
  active tinyint DEFAULT 1,
  level int DEFAULT 15,
  luck tinyint DEFAULT 1,
  skill tinyint DEFAULT 1,
  aditional int DEFAULT 28,
  socket_1 int DEFAULT 255,
  socket_2 int DEFAULT 255,
  socket_3 int DEFAULT 255,
  socket_4 int DEFAULT 255,
  socket_5 int DEFAULT 255,
  item_380_active tinyint DEFAULT 0,
  harmony_opt INT DEFAULT 0,
  elemental_opt INT DEFAULT 0,
  ancient_opt INT DEFAULT 0,
  price int NOT NULL DEFAULT 0,
  CONSTRAINT FK_Shop_Combo_Package_Category FOREIGN KEY (sub_category_id) REFERENCES mucrm_shop_combo_sub_categories(id)
);

CREATE TABLE mucrm_shop_combo_package_items (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  package_id UNIQUEIDENTIFIER NOT NULL,
  item_proto_id INT NOT NULL,
  quantity INT DEFAULT(1),
  excellent int DEFAULT 6,
  CONSTRAINT FK_Shop_Combo_Package_Offer FOREIGN KEY (package_id) REFERENCES mucrm_shop_combo_packages(id),
  CONSTRAINT FK_Shop_Combo_Package_Proto FOREIGN KEY (item_proto_id) REFERENCES mucrm_shop_items(id)
);

CREATE TABLE mucrm_shop_offers (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  sub_category_id UNIQUEIDENTIFIER NOT NULL,
  item_proto_id INT NOT NULL,
  price int NOT NULL DEFAULT 0,
  active tinyint DEFAULT 1,
  CONSTRAINT FK_Shop_SubCategory_Offer FOREIGN KEY (sub_category_id) REFERENCES mucrm_shop_sub_categories(id),
  CONSTRAINT FK_Shop_Proto FOREIGN KEY (item_proto_id) REFERENCES mucrm_shop_items(id)
);

CREATE TABLE mucrm_downloads (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  name NVARCHAR(150),
  description NVARCHAR(150),
  url NVARCHAR(150),
  version VARCHAR(15),
  size INT NOT NULL DEFAULT 0,
  active TINYINT DEFAULT 1,
  updated_at DATETIME DEFAULT GETDATE()
);

CREATE UNIQUE INDEX idx_mucrm_downloads_id ON mucrm_downloads(id);

CREATE TABLE mucrm_packages (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  title NVARCHAR(150) NOT NULL,
  description NVARCHAR(150) NULL,
  image VARCHAR(255) NULL,
  coin_discount INT NULL DEFAULT 0,
  type VARCHAR(50) NOT NULL,
  price INT NULL DEFAULT 0,
  quantity_coin INT NULL DEFAULT 0,
  quantity_vip INT NULL DEFAULT 0,
  active TINYINT NULL DEFAULT 1,
  type_coin INT NULL DEFAULT 0,
  type_vip INT NULL DEFAULT 0,
  created_at DATETIME NULL DEFAULT GETDATE(),
  updated_at DATETIME NULL DEFAULT GETDATE()
);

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
  item_proto_id INT NULL,
  item_level INT NULL DEFAULT 0,
  item_luck TINYINT NULL DEFAULT 0,
  item_skill TINYINT NULL DEFAULT 0,
  item_aditional INT NULL DEFAULT 0,
  item_excellent INT NULL DEFAULT 0,
  item_380_active TINYINT NULL DEFAULT 0,
  item_harmony_opt INT NULL DEFAULT 0,
  item_ancient_opt TINYINT NULL DEFAULT 0,
  socket_1 INT NULL DEFAULT 255,
  socket_2 INT NULL DEFAULT 255,
  socket_3 INT NULL DEFAULT 255,
  socket_4 INT NULL DEFAULT 255,
  socket_5 INT NULL DEFAULT 255,
  created_at DATETIME NULL DEFAULT GETDATE(),
  updated_at DATETIME NULL DEFAULT GETDATE()
);

CREATE TABLE mucrm_roulette_logs (
  id INT IDENTITY(1, 1) PRIMARY KEY,
  account_id NVARCHAR(10) NOT NULL,
  prize_id UNIQUEIDENTIFIER NOT NULL,
  prize_name NVARCHAR(150) NOT NULL,
  prize_type VARCHAR(50) NOT NULL,
  cost INT NULL DEFAULT 0,
  created_at DATETIME NULL DEFAULT GETDATE()
);

CREATE UNIQUE INDEX idx_mucrm_packages_id ON mucrm_packages(id);

CREATE TABLE mucrm_sliders (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  image varchar(250),
  description NVARCHAR(150),
  url NVARCHAR(150),
  type varchar(50),
  active tinyint DEFAULT 1
);

CREATE UNIQUE INDEX idx_mucrm_sliders_id ON mucrm_sliders(id);

CREATE TABLE mucrm_post_categories (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  name NVARCHAR(50) NOT NULL,
  color_tag VARCHAR(8) NOT NULL DEFAULT '#333333',
  active TINYINT DEFAULT 1,
  slug VARCHAR(60) NOT NULL UNIQUE,
  created_at DATETIME DEFAULT GETDATE()
);

CREATE TABLE mucrm_posts (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  category_id UNIQUEIDENTIFIER NOT NULL,
  title NVARCHAR(150) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  description NVARCHAR(150),
  content NVARCHAR(MAX) NOT NULL,
  image VARCHAR(255) NULL,
  view_count INT DEFAULT 0,
  active TINYINT DEFAULT 1,
  active_comment TINYINT DEFAULT 0,
  created_at DATETIME DEFAULT GETDATE(),
  updated_at DATETIME DEFAULT GETDATE(),
  CONSTRAINT FK_Post_Category FOREIGN KEY (category_id) REFERENCES mucrm_post_categories(id)
);

CREATE UNIQUE INDEX idx_mucrm_posts_id ON mucrm_posts(id);

CREATE TABLE mucrm_post_comments (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  post_id UNIQUEIDENTIFIER NOT NULL,
  memb___id VARCHAR(10) NOT NULL,
  comment TEXT NOT NULL,
  created_at DATETIME DEFAULT GETDATE(),
  CONSTRAINT FK_Comment_Post FOREIGN KEY (post_id) REFERENCES mucrm_posts(id)
);

CREATE UNIQUE INDEX idx_mucrm_post_comments_id ON mucrm_post_comments(id);

CREATE TABLE mucrm_donations (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  account VARCHAR(10),
  price INT NOT NULL,
  institution VARCHAR(50) DEFAULT 'mercadopago',
  external_reference VARCHAR(100) UNIQUE,
  payment_id VARCHAR(100),
  status VARCHAR(50) DEFAULT 'pending',
  coin_id int NOT NULL,
  created_at DATETIME DEFAULT GETDATE(),
  updated_at DATETIME DEFAULT GETDATE()
);

CREATE UNIQUE INDEX idx_mucrm_donations_id ON mucrm_donations(id);

CREATE TABLE mucrm_finance_entries (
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
  created_at DATETIME DEFAULT GETDATE(),
  updated_at DATETIME DEFAULT GETDATE()
);

CREATE INDEX idx_mucrm_finance_entries_type_status ON mucrm_finance_entries(type, status);
CREATE INDEX idx_mucrm_finance_entries_created ON mucrm_finance_entries(created_at);

CREATE TABLE mucrm_tickets (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  memb___id VARCHAR(10) NOT NULL,
  subject NVARCHAR(150) NOT NULL,
  department VARCHAR(50) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'open',
  image VARCHAR(255) NULL,
  created_at DATETIME DEFAULT GETDATE(),
  updated_at DATETIME DEFAULT GETDATE()
);

CREATE UNIQUE INDEX idx_mucrm_tickets_id ON mucrm_tickets(id);

CREATE TABLE mucrm_ticket_messages (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  ticket_id UNIQUEIDENTIFIER NOT NULL,
  sender_id VARCHAR(10) NOT NULL,
  sender_type VARCHAR(20) NOT NULL,
  message NVARCHAR(MAX) NOT NULL,
  created_at DATETIME DEFAULT GETDATE(),
  updated_at DATETIME DEFAULT GETDATE(),
  CONSTRAINT FK_Message_Ticket FOREIGN KEY (ticket_id) REFERENCES mucrm_tickets(id) ON DELETE CASCADE
);

CREATE UNIQUE INDEX idx_mucrm_ticket_messages_id ON mucrm_ticket_messages(id);

CREATE TABLE mucrm_guardian_packages(
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  name varchar(255),
  imagem varchar(255),
  price int not null default(0),
  description text,
  limited tinyint DEFAULT 1,
  quantity int not null default(0),
  coin_discount int not null default(0),
  active tinyint DEFAULT 0,
  sold int not null default(0)
);

CREATE UNIQUE INDEX idx_mucrm_guardian_packages_id ON mucrm_guardian_packages(id);

CREATE TABLE mucrm_guardian_package_items(
  id int primary key identity(1, 1),
  package_id UNIQUEIDENTIFIER NOT NULL,
  name varchar(255),
  section int not null default(0),
  id_item int not null default(0),
  level int not null default(15),
  dur int not null default(255),
  skill int not null default(0),
  luck int not null default(0),
  opt int not null default(16),
  exc int not null default(0),
  days int not null default(0),
  CONSTRAINT FK_Package_Item FOREIGN KEY (package_id) REFERENCES mucrm_guardian_packages(id)
);

CREATE UNIQUE INDEX idx_mucrm_guardian_package_items_id ON mucrm_guardian_package_items(id);

CREATE TABLE mucrm_market_characters (
  id UNIQUEIDENTIFIER NOT NULL DEFAULT NEWID() PRIMARY KEY,
  username VARCHAR(10) NOT NULL,
  character_name VARCHAR(10) NOT NULL,
  price INT NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT GETDATE(),
  updated_at DATETIME DEFAULT GETDATE()
);

CREATE UNIQUE INDEX idx_mucrm_market_char_id ON mucrm_market_characters(id);

CREATE INDEX idx_mucrm_market_char_name ON mucrm_market_characters(character_name);

CREATE INDEX idx_mucrm_market_username ON mucrm_market_characters(username);

CREATE TABLE mucrm_market_items (
  id UNIQUEIDENTIFIER PRIMARY KEY DEFAULT NEWID(),
  username VARCHAR(10),
  item_hex VARCHAR(150),
  item_proto_id INT NOT NULL,
  price int NOT NULL DEFAULT 0,
  created_at DATETIME NULL DEFAULT GETDATE(),
  updated_at DATETIME NULL DEFAULT GETDATE()
  
  CONSTRAINT FK_mucrm_market_items_shop_proto FOREIGN KEY (item_proto_id) REFERENCES mucrm_shop_items(id)
);

CREATE INDEX idx_mucrm_market_items_user_hex ON mucrm_market_items(username, item_hex);
CREATE INDEX idx_mucrm_market_items_username ON mucrm_market_items(username);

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

CREATE INDEX idx_mucrm_recycle_rules_proto ON mucrm_recycle_rules(item_proto_id, status);

CREATE TABLE mucrm_recycle_logs (
  id INT IDENTITY(1, 1) PRIMARY KEY,
  account_id VARCHAR(10) NOT NULL,
  item_details_json NVARCHAR(MAX) NOT NULL,
  currency INT NOT NULL,
  total_amount INT NOT NULL DEFAULT 0,
  created_at DATETIME NULL DEFAULT GETDATE()
);

CREATE INDEX idx_mucrm_recycle_logs_account ON mucrm_recycle_logs(account_id);

GO
  IF NOT EXISTS (
    SELECT
      *
    FROM
      INFORMATION_SCHEMA.COLUMNS
    WHERE
      TABLE_NAME = 'Character'
      AND COLUMN_NAME = 'Avatar'
  ) BEGIN
ALTER TABLE
  Character
ADD
  Avatar VARCHAR(255) DEFAULT 'default.png';

END;

IF NOT EXISTS (
  SELECT
    *
  FROM
    INFORMATION_SCHEMA.COLUMNS
  WHERE
    TABLE_NAME = 'Character'
    AND COLUMN_NAME = 'LeaderShip'
) BEGIN
ALTER TABLE
  Character
ADD
  LeaderShip INT DEFAULT 0;

END;

IF NOT EXISTS (
  SELECT
    *
  FROM
    INFORMATION_SCHEMA.COLUMNS
  WHERE
    TABLE_NAME = 'MEMB_INFO'
    AND COLUMN_NAME = 'AccountExpireDate'
) BEGIN
ALTER TABLE
  MEMB_INFO
ADD
  AccountExpireDate DATETIME NULL;

END;

IF NOT EXISTS (
  SELECT
    *
  FROM
    INFORMATION_SCHEMA.COLUMNS
  WHERE
    TABLE_NAME = 'MEMB_INFO'
    AND COLUMN_NAME = 'vip'
) BEGIN
ALTER TABLE
  MEMB_INFO
ADD
  vip INT DEFAULT 0;

END;

IF NOT EXISTS (
  SELECT
    *
  FROM
    INFORMATION_SCHEMA.COLUMNS
  WHERE
    TABLE_NAME = 'Character'
    AND COLUMN_NAME = 'Resets'
) BEGIN
ALTER TABLE
  MEMB_INFO
ADD
  Resets INT DEFAULT 0;

END;

IF NOT EXISTS (
  SELECT
    *
  FROM
    INFORMATION_SCHEMA.COLUMNS
  WHERE
    TABLE_NAME = 'MEMB_INFO'
    AND COLUMN_NAME = 'amount'
) BEGIN
ALTER TABLE
  MEMB_INFO
ADD
  amount INT DEFAULT 0;

END;

IF NOT EXISTS (
  SELECT
    *
  FROM
    INFORMATION_SCHEMA.COLUMNS
  WHERE
    TABLE_NAME = 'GuildMember'
    AND COLUMN_NAME = 'G_Status'
) BEGIN
ALTER TABLE
  Character
ADD
  G_Status INT DEFAULT 0;

END;

GO