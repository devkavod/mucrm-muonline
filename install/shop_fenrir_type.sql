-- Variante do Horn of Fenrir vendida por cada oferta do shopping: red, black, blue ou golden.
-- Cada variante é uma oferta com preço próprio. NULL em oferta de Fenrir vale como red.
-- Rode no SQL Server. Pode rodar mais de uma vez.

IF COL_LENGTH('mucrm_shop_offers', 'fenrir_type') IS NULL
  ALTER TABLE mucrm_shop_offers ADD fenrir_type VARCHAR(10) NULL;

-- Remove as colunas de um rascunho anterior, caso aquele script tenha sido rodado.
IF COL_LENGTH('mucrm_shop_offers', 'price_red') IS NOT NULL
  ALTER TABLE mucrm_shop_offers DROP COLUMN price_red;

IF COL_LENGTH('mucrm_shop_offers', 'price_black') IS NOT NULL
  ALTER TABLE mucrm_shop_offers DROP COLUMN price_black;

IF COL_LENGTH('mucrm_shop_offers', 'price_blue') IS NOT NULL
  ALTER TABLE mucrm_shop_offers DROP COLUMN price_blue;

IF COL_LENGTH('mucrm_shop_offers', 'price_golden') IS NOT NULL
  ALTER TABLE mucrm_shop_offers DROP COLUMN price_golden;
