START TRANSACTION;

INSERT INTO publicadores (id, nombre) VALUES
    ('PUB01', 'Caribe Editorial'),
    ('PUB02', 'Isla Letras'),
    ('PUB03', 'Nexo Académico')
ON DUPLICATE KEY UPDATE id = publicadores.id;

INSERT INTO tiendas (id, codigo, nombre, ciudad, telefono, estado) VALUES
    (1, 'ST-001', 'Librería Central', 'Santo Domingo', '809-555-0142', 'Activa'),
    (2, 'ST-002', 'Punto Cultural', 'Santiago', '809-555-0178', 'Activa'),
    (3, 'ST-003', 'Lectura Norte', 'Puerto Plata', '809-555-0195', 'Revisión')
ON DUPLICATE KEY UPDATE id = tiendas.id;

INSERT INTO titulos (id, titulo, id_pub, tipo, precio, stock) VALUES
    ('BU1032', 'Diseño Web Moderno', 'PUB01', 'Tecnología', 1495.00, 18),
    ('PS2091', 'Historias del Caribe', 'PUB02', 'Narrativa', 895.00, 32),
    ('MC3020', 'Gestión de Proyectos', 'PUB03', 'Negocios', 1275.50, 9),
    ('TC4205', 'Fundamentos de PHP', 'PUB01', 'Tecnología', 1690.00, 14)
ON DUPLICATE KEY UPDATE id = titulos.id;

COMMIT;
