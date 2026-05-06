
SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

DROP DATABASE IF EXISTS pc_builder_pro;
CREATE DATABASE pc_builder_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pc_builder_pro;


-- USER

CREATE TABLE User (
    user_id   INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    email     VARCHAR(150) NOT NULL UNIQUE,
    phone     VARCHAR(20),
    password  VARCHAR(255) NOT NULL,
    type      ENUM('Admin','Regular') NOT NULL DEFAULT 'Regular',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- COMPONENT

CREATE TABLE Component (
    comp_id       INT AUTO_INCREMENT PRIMARY KEY,
    type          ENUM('CPU','GPU','Motherboard','RAM','PSU','Casing','Cooler','Monitor','Mouse','Keyboard','Storage') NOT NULL,
    brand         VARCHAR(100) NOT NULL,
    model         VARCHAR(150) NOT NULL,
    price         DECIMAL(10,2) NOT NULL,
    release_date  DATE,
    wattage       INT DEFAULT NULL,   -- NULL if not applicable
    avg_rating    DECIMAL(3,2) DEFAULT 0.00,
    perf_score    INT DEFAULT 0,      -- for bottleneck calculation
    socket_type   VARCHAR(50) DEFAULT NULL,  -- for CPU/Motherboard compatibility (e.g. AM4, LGA1700)
    ram_type      VARCHAR(20) DEFAULT NULL,  -- DDR4/DDR5 for RAM/Motherboard
    ram_speed     INT DEFAULT NULL,   -- MHz
    capacity      VARCHAR(50) DEFAULT NULL,  -- e.g. 16GB, 1TB
    form_factor   VARCHAR(50) DEFAULT NULL   -- ATX, mATX, ITX
) ENGINE=InnoDB;


-- PC_BUILDS

CREATE TABLE PC_Builds (
    build_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    build_name   VARCHAR(150) NOT NULL DEFAULT 'My Build',
    cpu_id       INT DEFAULT NULL,
    gpu_id       INT DEFAULT NULL,
    mboard_id    INT DEFAULT NULL,
    ram_id       INT DEFAULT NULL,
    casing_id    INT DEFAULT NULL,
    storage_id   INT DEFAULT NULL,
    psu_id       INT DEFAULT NULL,
    cooler_id    INT DEFAULT NULL,
    monitor_id   INT DEFAULT NULL,
    keyboard_id  INT DEFAULT NULL,
    mouse_id     INT DEFAULT NULL,
    share_token  VARCHAR(64) DEFAULT NULL UNIQUE,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES User(user_id) ON DELETE CASCADE,
    FOREIGN KEY (cpu_id)      REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (gpu_id)      REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (mboard_id)   REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (ram_id)      REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (casing_id)   REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (storage_id)  REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (psu_id)      REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (cooler_id)   REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (monitor_id)  REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (keyboard_id) REFERENCES Component(comp_id) ON DELETE SET NULL,
    FOREIGN KEY (mouse_id)    REFERENCES Component(comp_id) ON DELETE SET NULL
) ENGINE=InnoDB;


-- BOTTLENECK

CREATE TABLE Bottleneck (
    build_id       INT PRIMARY KEY,
    cpu_id         INT,
    gpu_id         INT,
    bottleneck_pct DECIMAL(5,2) DEFAULT 0.00,
    bottleneck_side VARCHAR(10) DEFAULT NULL,  -- 'CPU' or 'GPU'
    FOREIGN KEY (build_id) REFERENCES PC_Builds(build_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- COMPATIBILITY

CREATE TABLE Compatibility (
    compat_id     INT AUTO_INCREMENT PRIMARY KEY,
    build_id      INT,
    comp_id       INT,    -- CPU or RAM only
    mboard_id     INT,
    is_compatible BOOLEAN DEFAULT FALSE,
    UNIQUE KEY uk_compat (build_id, comp_id, mboard_id),
    FOREIGN KEY (build_id)  REFERENCES PC_Builds(build_id) ON DELETE CASCADE,
    FOREIGN KEY (comp_id)   REFERENCES Component(comp_id) ON DELETE CASCADE,
    FOREIGN KEY (mboard_id) REFERENCES Component(comp_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- TEMPLATE

CREATE TABLE Template (
    temp_id      INT AUTO_INCREMENT PRIMARY KEY,
    type         ENUM('High-end','Mid-end','Low-end') NOT NULL,
    total_price  DECIMAL(10,2) DEFAULT 0.00,
    user_id      INT NOT NULL,   -- Admin who published
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- TEMP_ITEMS 

CREATE TABLE Temp_Items (
    temp_id  INT NOT NULL,
    comp_id  INT NOT NULL,
    PRIMARY KEY (temp_id, comp_id),
    FOREIGN KEY (temp_id) REFERENCES Template(temp_id) ON DELETE CASCADE,
    FOREIGN KEY (comp_id) REFERENCES Component(comp_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- USER_RATES_COMPONENTS

CREATE TABLE User_rates_components (
    user_id  INT NOT NULL,
    comp_id  INT NOT NULL,
    rating   TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    rated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, comp_id),
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE,
    FOREIGN KEY (comp_id) REFERENCES Component(comp_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ADD_TO_FAVOURITE

CREATE TABLE add_to_favourite (
    user_id  INT NOT NULL,
    comp_id  INT NOT NULL,
    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, comp_id),
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE,
    FOREIGN KEY (comp_id) REFERENCES Component(comp_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ADD_COMPONENTS 

CREATE TABLE add_components (
    user_id   INT NOT NULL,
    comp_id   INT NOT NULL,
    build_id  INT NOT NULL,
    added_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, comp_id, build_id),
    FOREIGN KEY (user_id)  REFERENCES User(user_id) ON DELETE CASCADE,
    FOREIGN KEY (comp_id)  REFERENCES Component(comp_id) ON DELETE CASCADE,
    FOREIGN KEY (build_id) REFERENCES PC_Builds(build_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- VIEW 

CREATE TABLE view_template (
    user_id  INT NOT NULL,
    temp_id  INT NOT NULL,
    viewed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, temp_id),
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE,
    FOREIGN KEY (temp_id) REFERENCES Template(temp_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- MODIFY 

CREATE TABLE modify_component (
    comp_id     INT NOT NULL,
    user_id     INT NOT NULL,
    modified_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    action      ENUM('Add','Edit','Delete') DEFAULT 'Edit',
    PRIMARY KEY (comp_id, user_id),
    FOREIGN KEY (comp_id) REFERENCES Component(comp_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- SEARCH HISTORY

CREATE TABLE Search_History (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    entity_type ENUM('component','build','template') NOT NULL,
    entity_id   INT NOT NULL,
    viewed_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- TRIGGER: Update avg_rating after INSERT into User_rates_components

DELIMITER $$

CREATE TRIGGER trg_update_avg_rating_insert
AFTER INSERT ON User_rates_components
FOR EACH ROW
BEGIN
    UPDATE Component
    SET avg_rating = (
        SELECT ROUND(AVG(rating), 2)
        FROM User_rates_components
        WHERE comp_id = NEW.comp_id
    )
    WHERE comp_id = NEW.comp_id;
END$$


-- TRIGGER: Update avg_rating after UPDATE in User_rates_components

CREATE TRIGGER trg_update_avg_rating_update
AFTER UPDATE ON User_rates_components
FOR EACH ROW
BEGIN
    UPDATE Component
    SET avg_rating = (
        SELECT ROUND(AVG(rating), 2)
        FROM User_rates_components
        WHERE comp_id = NEW.comp_id
    )
    WHERE comp_id = NEW.comp_id;
END$$


-- TRIGGER: Update avg_rating after DELETE from User_rates_components

CREATE TRIGGER trg_update_avg_rating_delete
AFTER DELETE ON User_rates_components
FOR EACH ROW
BEGIN
    UPDATE Component
    SET avg_rating = IFNULL((
        SELECT ROUND(AVG(rating), 2)
        FROM User_rates_components
        WHERE comp_id = OLD.comp_id
    ), 0)
    WHERE comp_id = OLD.comp_id;
END$$

DELIMITER ;


-- VIEW: PC Builds with computed total_cost and estimated_power (derived attributes)

CREATE OR REPLACE VIEW v_builds_full AS
SELECT
    b.build_id,
    b.user_id,
    b.build_name,
    b.cpu_id, b.gpu_id, b.mboard_id, b.ram_id,
    b.casing_id, b.storage_id, b.psu_id, b.cooler_id,
    b.monitor_id, b.keyboard_id, b.mouse_id,
    b.share_token, b.created_at,
    ROUND(
        IFNULL(cpu.price,0) + IFNULL(gpu.price,0) + IFNULL(mb.price,0) +
        IFNULL(ram.price,0) + IFNULL(cas.price,0) + IFNULL(sto.price,0) +
        IFNULL(psu.price,0) + IFNULL(coo.price,0) + IFNULL(mon.price,0) +
        IFNULL(kbd.price,0) + IFNULL(mou.price,0), 2
    ) AS total_cost,
    (
        IFNULL(cpu.wattage,0) + IFNULL(gpu.wattage,0) + IFNULL(ram.wattage,0) +
        IFNULL(sto.wattage,0) + IFNULL(coo.wattage,0) + IFNULL(mb.wattage,0)
    ) AS estimated_power
FROM PC_Builds b
LEFT JOIN Component cpu  ON b.cpu_id      = cpu.comp_id
LEFT JOIN Component gpu  ON b.gpu_id      = gpu.comp_id
LEFT JOIN Component mb   ON b.mboard_id   = mb.comp_id
LEFT JOIN Component ram  ON b.ram_id      = ram.comp_id
LEFT JOIN Component cas  ON b.casing_id   = cas.comp_id
LEFT JOIN Component sto  ON b.storage_id  = sto.comp_id
LEFT JOIN Component psu  ON b.psu_id      = psu.comp_id
LEFT JOIN Component coo  ON b.cooler_id   = coo.comp_id
LEFT JOIN Component mon  ON b.monitor_id  = mon.comp_id
LEFT JOIN Component kbd  ON b.keyboard_id = kbd.comp_id
LEFT JOIN Component mou  ON b.mouse_id    = mou.comp_id;

DELIMITER ;

SET foreign_key_checks = 1;
