CREATE TABLE IF NOT EXISTS tiendas (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(24) CHARACTER SET ascii COLLATE ascii_general_ci NULL,
    nombre VARCHAR(120) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NULL,
    direccion VARCHAR(250) NULL,
    estado VARCHAR(12) COLLATE utf8mb4_bin NOT NULL DEFAULT 'Activa',
    PRIMARY KEY (id),
    UNIQUE KEY uq_tiendas_codigo (codigo),
    CONSTRAINT ck_tiendas_nombre CHECK (CHAR_LENGTH(TRIM(nombre)) > 0),
    CONSTRAINT ck_tiendas_ciudad CHECK (CHAR_LENGTH(TRIM(ciudad)) > 0),
    CONSTRAINT ck_tiendas_estado CHECK (estado IN ('Activa', 'Revisión', 'Inactiva'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS publicadores (
    id VARCHAR(24) CHARACTER SET ascii COLLATE ascii_general_ci NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_publicadores_nombre (nombre),
    CONSTRAINT ck_publicadores_nombre CHECK (CHAR_LENGTH(TRIM(nombre)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS titulos (
    id VARCHAR(24) CHARACTER SET ascii COLLATE ascii_general_ci NOT NULL,
    titulo VARCHAR(180) NOT NULL,
    id_pub VARCHAR(24) CHARACTER SET ascii COLLATE ascii_general_ci NOT NULL,
    tipo VARCHAR(16) COLLATE utf8mb4_bin NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    fecha DATE NULL,
    notas VARCHAR(1000) NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY ix_titulos_publicador (id_pub),
    KEY ix_titulos_creado (creado_en, id),
    CONSTRAINT fk_titulos_publicador FOREIGN KEY (id_pub) REFERENCES publicadores (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT ck_titulos_titulo CHECK (CHAR_LENGTH(TRIM(titulo)) > 0),
    CONSTRAINT ck_titulos_tipo CHECK (tipo IN ('Tecnología', 'Narrativa', 'Negocios', 'Educación')),
    CONSTRAINT ck_titulos_precio CHECK (precio >= 0),
    CONSTRAINT ck_titulos_fecha CHECK (fecha >= '1000-01-01')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
