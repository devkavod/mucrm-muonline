-- Medalhas e troféus exibidos no perfil do personagem (Gold, Prata e Bronze).
-- Rode no SQL Server. Pode rodar mais de uma vez.

IF COL_LENGTH('Character', 'MedalGold') IS NULL
  ALTER TABLE Character ADD MedalGold INT NOT NULL CONSTRAINT DF_Character_MedalGold DEFAULT 0;

IF COL_LENGTH('Character', 'MedalSilver') IS NULL
  ALTER TABLE Character ADD MedalSilver INT NOT NULL CONSTRAINT DF_Character_MedalSilver DEFAULT 0;

IF COL_LENGTH('Character', 'MedalBronze') IS NULL
  ALTER TABLE Character ADD MedalBronze INT NOT NULL CONSTRAINT DF_Character_MedalBronze DEFAULT 0;

IF COL_LENGTH('Character', 'TrophyGold') IS NULL
  ALTER TABLE Character ADD TrophyGold INT NOT NULL CONSTRAINT DF_Character_TrophyGold DEFAULT 0;

IF COL_LENGTH('Character', 'TrophySilver') IS NULL
  ALTER TABLE Character ADD TrophySilver INT NOT NULL CONSTRAINT DF_Character_TrophySilver DEFAULT 0;

IF COL_LENGTH('Character', 'TrophyBronze') IS NULL
  ALTER TABLE Character ADD TrophyBronze INT NOT NULL CONSTRAINT DF_Character_TrophyBronze DEFAULT 0;
