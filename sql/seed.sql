
USE pc_builder_pro;


-- USERS 

INSERT INTO User (name, email, phone, password, type) VALUES
('Admin User',       'admin@pcbuilder.com',        '01700000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin'),
('Mahin Khondoker',  'mahin@g.bracu.ac.bd',        '01800000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Regular'),
('Prapon Saha',      'prapon@g.bracu.ac.bd',       '01800000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Regular'),
('Sayma Shazrin',    'sayma@g.bracu.ac.bd',        '01800000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Regular');



-- COMPONENTS


-- CPUs 
INSERT INTO Component (type, brand, model, price, release_date, wattage, perf_score, socket_type, ram_type) VALUES
('CPU','Intel','Core i9-13900K',  589.00,'2022-10-20',125,95,'LGA1700','DDR5'),
('CPU','Intel','Core i7-13700K',  409.00,'2022-10-20',125,85,'LGA1700','DDR5'),
('CPU','Intel','Core i5-13600K',  319.00,'2022-10-20',125,75,'LGA1700','DDR4'),
('CPU','Intel','Core i5-12400F',  175.00,'2022-01-04', 65,60,'LGA1700','DDR4'),
('CPU','Intel','Core i3-12100F',  109.00,'2022-01-04', 58,45,'LGA1700','DDR4'),
('CPU','AMD',  'Ryzen 9 7950X',   699.00,'2022-09-27',170,98,'AM5','DDR5'),
('CPU','AMD',  'Ryzen 7 7700X',   399.00,'2022-09-27',105,82,'AM5','DDR5'),
('CPU','AMD',  'Ryzen 5 7600X',   299.00,'2022-09-27',105,70,'AM5','DDR5'),
('CPU','AMD',  'Ryzen 5 5600X',   199.00,'2020-11-05', 65,65,'AM4','DDR4'),
('CPU','AMD',  'Ryzen 7 5800X3D', 349.00,'2022-04-20',105,80,'AM4','DDR4');

-- GPUs 
INSERT INTO Component (type, brand, model, price, release_date, wattage, perf_score) VALUES
('GPU','NVIDIA','RTX 4090',       1599.00,'2022-10-12',450,100),
('GPU','NVIDIA','RTX 4080',       1199.00,'2022-11-16',320, 90),
('GPU','NVIDIA','RTX 4070 Ti',     799.00,'2023-01-05',285, 82),
('GPU','NVIDIA','RTX 4070',        599.00,'2023-04-13',200, 74),
('GPU','NVIDIA','RTX 3060',        329.00,'2021-02-25',170, 55),
('GPU','NVIDIA','RTX 3060 Ti',     399.00,'2020-12-02',200, 62),
('GPU','AMD',   'RX 7900 XTX',     999.00,'2022-12-13',355, 88),
('GPU','AMD',   'RX 7800 XT',      499.00,'2023-09-06',263, 73),
('GPU','AMD',   'RX 6700 XT',      349.00,'2021-03-18',230, 58),
('GPU','Intel', 'Arc A770',        349.00,'2022-10-12',225, 50);

-- Motherboards 
INSERT INTO Component (type, brand, model, price, release_date, wattage, socket_type, ram_type, form_factor) VALUES
('Motherboard','ASUS','ROG Maximus Z790 Hero',  599.00,'2022-10-20',30,'LGA1700','DDR5','ATX'),
('Motherboard','MSI', 'MEG Z790 ACE',           499.00,'2022-10-20',30,'LGA1700','DDR5','ATX'),
('Motherboard','ASUS','Prime Z690-P',            229.00,'2022-01-04',25,'LGA1700','DDR4','ATX'),
('Motherboard','Gigabyte','B660M DS3H',           99.00,'2022-01-04',20,'LGA1700','DDR4','mATX'),
('Motherboard','ASUS','ROG Crosshair X670E Hero',599.00,'2022-09-27',30,'AM5','DDR5','ATX'),
('Motherboard','MSI', 'MAG X670E Tomahawk WiFi', 349.00,'2022-09-27',25,'AM5','DDR5','ATX'),
('Motherboard','ASUS','Prime B550M-A',            119.00,'2020-07-16',20,'AM4','DDR4','mATX'),
('Motherboard','MSI', 'MAG B550 Tomahawk',        179.00,'2020-07-17',22,'AM4','DDR4','ATX'),
('Motherboard','Gigabyte','X570 AORUS Elite',     249.00,'2019-07-01',25,'AM4','DDR4','ATX');

-- RAM 
INSERT INTO Component (type, brand, model, price, release_date, wattage, ram_type, ram_speed, capacity) VALUES
('RAM','Corsair','Vengeance DDR5-5600 32GB', 119.00,'2022-09-01',5,'DDR5',5600,'32GB'),
('RAM','G.Skill','Trident Z5 DDR5-6000 32GB',139.00,'2022-09-01',5,'DDR5',6000,'32GB'),
('RAM','Kingston','Fury Beast DDR5-4800 16GB',69.00,'2022-06-01',3,'DDR5',4800,'16GB'),
('RAM','Corsair','Vengeance DDR4-3200 32GB',  89.00,'2021-01-01',4,'DDR4',3200,'32GB'),
('RAM','G.Skill','Ripjaws V DDR4-3600 16GB',  49.00,'2020-01-01',3,'DDR4',3600,'16GB'),
('RAM','Kingston','Fury Beast DDR4-3200 8GB', 29.00,'2020-06-01',2,'DDR4',3200,'8GB'),
('RAM','TeamGroup','T-Force Delta DDR5-5200 16GB',59.00,'2022-11-01',3,'DDR5',5200,'16GB');

-- Storage 
INSERT INTO Component (type, brand, model, price, release_date, wattage, capacity) VALUES
('Storage','Samsung','990 Pro NVMe 2TB',   179.00,'2022-10-03',7,'2TB'),
('Storage','WD',     'Black SN850X 1TB',   129.00,'2022-06-13',7,'1TB'),
('Storage','Seagate','Barracuda HDD 2TB',   59.00,'2020-01-01',9,'2TB'),
('Storage','Samsung','870 EVO SATA 1TB',    99.00,'2021-01-22',3,'1TB'),
('Storage','Crucial','P3 NVMe 1TB',         69.00,'2022-07-19',5,'1TB'),
('Storage','WD',     'Blue HDD 4TB',        89.00,'2021-03-01',8,'4TB');

-- PSUs 
INSERT INTO Component (type, brand, model, price, release_date, wattage) VALUES
('PSU','Corsair','RM1000x 1000W Gold',    189.00,'2021-09-01',1000),
('PSU','EVGA',   '850 G6 850W Gold',      139.00,'2021-07-01',850),
('PSU','Seasonic','Focus GX-750 750W',    129.00,'2020-01-01',750),
('PSU','NZXT',   'C650 650W Gold',         89.00,'2021-01-01',650),
('PSU','Cooler Master','MWE 550W Bronze',  59.00,'2020-01-01',550),
('PSU','be quiet!','Dark Power 13 1000W', 229.00,'2022-09-01',1000);

-- Casings
INSERT INTO Component (type, brand, model, price, release_date, form_factor) VALUES
('Casing','NZXT',       'H9 Elite',          199.00,'2023-01-01','ATX'),
('Casing','Lian Li',    'O11 Dynamic EVO',   179.00,'2022-08-01','ATX'),
('Casing','Fractal',    'Meshify 2 Compact',  129.00,'2021-04-01','mATX'),
('Casing','Corsair',    '4000D Airflow',       94.00,'2020-09-01','ATX'),
('Casing','Cooler Master','HAF 700 EVO',      249.00,'2022-11-01','ATX');

-- Coolers 
INSERT INTO Component (type, brand, model, price, release_date, wattage) VALUES
('Cooler','Noctua',     'NH-D15',              99.00,'2020-01-01',6),
('Cooler','Corsair',    'iCUE H150i Elite',   169.00,'2022-01-01',12),
('Cooler','NZXT',       'Kraken Z73',         189.00,'2021-07-01',12),
('Cooler','be quiet!',  'Dark Rock Pro 4',    119.00,'2019-01-01',6),
('Cooler','DeepCool',   'AK620',               59.00,'2022-01-01',6);

-- Monitors
INSERT INTO Component (type, brand, model, price, release_date) VALUES
('Monitor','LG',    'UltraGear 27GP950-B 4K', 799.00,'2021-07-01'),
('Monitor','ASUS',  'ROG Swift PG279QM 1440p', 699.00,'2021-09-01'),
('Monitor','Samsung','Odyssey G7 1440p 240Hz', 499.00,'2020-08-01'),
('Monitor','Dell',  'S2721DGF 1440p',          299.00,'2021-02-01'),
('Monitor','AOC',   '24G2 1080p 144Hz',         149.00,'2020-01-01');

-- Keyboards
INSERT INTO Component (type, brand, model, price, release_date) VALUES
('Keyboard','Corsair',   'K70 RGB Pro',     139.00,'2021-11-01'),
('Keyboard','Logitech',  'G915 TKL',        229.00,'2020-07-01'),
('Keyboard','Keychron',  'Q1 Pro',          199.00,'2022-10-01'),
('Keyboard','Razer',     'Huntsman V2',     189.00,'2021-08-01'),
('Keyboard','HyperX',    'Alloy Origins',    99.00,'2020-10-01');

-- Mouse
INSERT INTO Component (type, brand, model, price, release_date) VALUES
('Mouse','Logitech', 'G Pro X Superlight',  159.00,'2021-03-01'),
('Mouse','Razer',    'DeathAdder V3',        99.00,'2022-10-01'),
('Mouse','SteelSeries','Aerox 5',            99.00,'2022-01-01'),
('Mouse','Corsair',  'M65 RGB Elite',        59.00,'2020-01-01'),
('Mouse','Glorious', 'Model O',              49.00,'2019-07-01');


-- TEMPLATES 

-- High-end
INSERT INTO Template (type, total_price, user_id) VALUES ('High-end', 0.00, 1);
SET @tid_high = LAST_INSERT_ID();
INSERT INTO Temp_Items (temp_id, comp_id) SELECT @tid_high, comp_id FROM Component WHERE model IN (
  'Core i9-13900K','RTX 4090','ROG Maximus Z790 Hero','Vengeance DDR5-5600 32GB',
  '990 Pro NVMe 2TB','RM1000x 1000W Gold','H9 Elite','iCUE H150i Elite',
  'UltraGear 27GP950-B 4K','K70 RGB Pro','G Pro X Superlight'
);
UPDATE Template SET total_price = (SELECT SUM(c.price) FROM Temp_Items ti JOIN Component c ON ti.comp_id=c.comp_id WHERE ti.temp_id=@tid_high) WHERE temp_id=@tid_high;

-- Mid-end 
INSERT INTO Template (type, total_price, user_id) VALUES ('Mid-end', 0.00, 1);
SET @tid_mid = LAST_INSERT_ID();
INSERT INTO Temp_Items (temp_id, comp_id) SELECT @tid_mid, comp_id FROM Component WHERE model IN (
  'Core i5-13600K','RTX 4070','Prime Z690-P','Vengeance DDR4-3200 32GB',
  'Black SN850X 1TB','850 G6 850W Gold','O11 Dynamic EVO','NH-D15',
  'Odyssey G7 1440p 240Hz','G915 TKL','DeathAdder V3'
);
UPDATE Template SET total_price = (SELECT SUM(c.price) FROM Temp_Items ti JOIN Component c ON ti.comp_id=c.comp_id WHERE ti.temp_id=@tid_mid) WHERE temp_id=@tid_mid;

-- Low-end
INSERT INTO Template (type, total_price, user_id) VALUES ('Low-end', 0.00, 1);
SET @tid_low = LAST_INSERT_ID();
INSERT INTO Temp_Items (temp_id, comp_id) SELECT @tid_low, comp_id FROM Component WHERE model IN (
  'Core i5-12400F','RTX 3060','B660M DS3H','Ripjaws V DDR4-3600 16GB',
  'P3 NVMe 1TB','C650 650W Gold','4000D Airflow','AK620',
  '24G2 1080p 144Hz','Alloy Origins','Model O'
);
UPDATE Template SET total_price = (SELECT SUM(c.price) FROM Temp_Items ti JOIN Component c ON ti.comp_id=c.comp_id WHERE ti.temp_id=@tid_low) WHERE temp_id=@tid_low;


-- SAMPLE BUILDS

INSERT INTO PC_Builds (user_id, build_name, cpu_id, gpu_id, mboard_id, ram_id, storage_id, psu_id, casing_id, cooler_id, monitor_id, keyboard_id, mouse_id, share_token)
SELECT 2,'Mahin High-end Build',
  (SELECT comp_id FROM Component WHERE model='Core i9-13900K'),
  (SELECT comp_id FROM Component WHERE model='RTX 4090'),
  (SELECT comp_id FROM Component WHERE model='ROG Maximus Z790 Hero'),
  (SELECT comp_id FROM Component WHERE model='Vengeance DDR5-5600 32GB'),
  (SELECT comp_id FROM Component WHERE model='990 Pro NVMe 2TB'),
  (SELECT comp_id FROM Component WHERE model='RM1000x 1000W Gold'),
  (SELECT comp_id FROM Component WHERE model='H9 Elite'),
  (SELECT comp_id FROM Component WHERE model='iCUE H150i Elite'),
  (SELECT comp_id FROM Component WHERE model='UltraGear 27GP950-B 4K'),
  (SELECT comp_id FROM Component WHERE model='K70 RGB Pro'),
  (SELECT comp_id FROM Component WHERE model='G Pro X Superlight'),
  UUID();

INSERT INTO PC_Builds (user_id, build_name, cpu_id, gpu_id, mboard_id, ram_id, storage_id, psu_id, casing_id, cooler_id, monitor_id, keyboard_id, mouse_id, share_token)
SELECT 3,'Prapon Mid-Range Build',
  (SELECT comp_id FROM Component WHERE model='Ryzen 5 5600X'),
  (SELECT comp_id FROM Component WHERE model='RTX 3060 Ti'),
  (SELECT comp_id FROM Component WHERE model='MAG B550 Tomahawk'),
  (SELECT comp_id FROM Component WHERE model='Ripjaws V DDR4-3600 16GB'),
  (SELECT comp_id FROM Component WHERE model='Black SN850X 1TB'),
  (SELECT comp_id FROM Component WHERE model='850 G6 850W Gold'),
  (SELECT comp_id FROM Component WHERE model='Meshify 2 Compact'),
  (SELECT comp_id FROM Component WHERE model='NH-D15'),
  (SELECT comp_id FROM Component WHERE model='S2721DGF 1440p'),
  (SELECT comp_id FROM Component WHERE model='Q1 Pro'),
  (SELECT comp_id FROM Component WHERE model='DeathAdder V3'),
  UUID();


-- SAMPLE RATINGS

SET @r_i9k    = (SELECT comp_id FROM Component WHERE model='Core i9-13900K');
SET @r_rtx4090= (SELECT comp_id FROM Component WHERE model='RTX 4090');
SET @r_5600x  = (SELECT comp_id FROM Component WHERE model='Ryzen 5 5600X');
SET @r_3060   = (SELECT comp_id FROM Component WHERE model='RTX 3060');

INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (2, @r_i9k,    5);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (3, @r_i9k,    4);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (4, @r_i9k,    5);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (2, @r_rtx4090,5);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (3, @r_rtx4090,4);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (2, @r_5600x,  4);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (3, @r_5600x,  5);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (4, @r_3060,   4);
INSERT INTO User_rates_components (user_id, comp_id, rating) VALUES (2, @r_3060,   3);


-- SAMPLE FAVOURITES

INSERT INTO add_to_favourite (user_id, comp_id) VALUES
(2,(SELECT comp_id FROM Component WHERE model='Core i9-13900K')),
(2,(SELECT comp_id FROM Component WHERE model='RTX 4090')),
(2,(SELECT comp_id FROM Component WHERE model='ROG Maximus Z790 Hero')),
(3,(SELECT comp_id FROM Component WHERE model='Ryzen 5 5600X')),
(3,(SELECT comp_id FROM Component WHERE model='RTX 3060 Ti')),
(4,(SELECT comp_id FROM Component WHERE model='Core i5-12400F'));


-- BOTTLENECK DATA for existing builds

-- Build 1
INSERT INTO Bottleneck (build_id, cpu_id, gpu_id, bottleneck_pct, bottleneck_side)
SELECT 1,
  (SELECT comp_id FROM Component WHERE model='Core i9-13900K'),
  (SELECT comp_id FROM Component WHERE model='RTX 4090'),
  ROUND(ABS(95-100)/100.0*100, 2),
  'GPU';

-- Build 2
INSERT INTO Bottleneck (build_id, cpu_id, gpu_id, bottleneck_pct, bottleneck_side)
SELECT 2,
  (SELECT comp_id FROM Component WHERE model='Ryzen 5 5600X'),
  (SELECT comp_id FROM Component WHERE model='RTX 3060 Ti'),
  ROUND(ABS(65-62)/65.0*100, 2),
  'CPU';


-- COMPATIBILITY DATA (builds)

-- Build 1
INSERT INTO Compatibility (build_id, comp_id, mboard_id, is_compatible)
SELECT 1,
  (SELECT comp_id FROM Component WHERE model='Core i9-13900K'),
  (SELECT comp_id FROM Component WHERE model='ROG Maximus Z790 Hero'),
  TRUE;
INSERT INTO Compatibility (build_id, comp_id, mboard_id, is_compatible)
SELECT 1,
  (SELECT comp_id FROM Component WHERE model='Vengeance DDR5-5600 32GB'),
  (SELECT comp_id FROM Component WHERE model='ROG Maximus Z790 Hero'),
  TRUE;

-- Build 2
INSERT INTO Compatibility (build_id, comp_id, mboard_id, is_compatible)
SELECT 2,
  (SELECT comp_id FROM Component WHERE model='Ryzen 5 5600X'),
  (SELECT comp_id FROM Component WHERE model='MAG B550 Tomahawk'),
  TRUE;
INSERT INTO Compatibility (build_id, comp_id, mboard_id, is_compatible)
SELECT 2,
  (SELECT comp_id FROM Component WHERE model='Ripjaws V DDR4-3600 16GB'),
  (SELECT comp_id FROM Component WHERE model='MAG B550 Tomahawk'),
  TRUE;


-- VIEW HISTORY

INSERT INTO view_template (user_id, temp_id) VALUES (2,1),(2,2),(3,2),(3,3),(4,3);
INSERT INTO Search_History (user_id, entity_type, entity_id) VALUES
(2,'component',(SELECT comp_id FROM Component WHERE model='Core i9-13900K')),
(2,'component',(SELECT comp_id FROM Component WHERE model='RTX 4090')),
(3,'component',(SELECT comp_id FROM Component WHERE model='Ryzen 5 5600X')),
(3,'build',1),(2,'template',1);
