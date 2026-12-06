SET NAMES utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE logistica_db;

CREATE TABLE IF NOT EXISTS envios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    cliente VARCHAR(100) NOT NULL,
    origen VARCHAR(100) NOT NULL,
    destino VARCHAR(100) NOT NULL,
    peso DECIMAL(10,2) NOT NULL,
    costo DECIMAL(10,2) NOT NULL,
    estado VARCHAR(30) NOT NULL,
    fecha_envio DATE NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

INSERT INTO envios (codigo, cliente, origen, destino, peso, costo, estado, fecha_envio) VALUES
('ENV001', 'Comercial Sur', 'Arequipa', 'Lima', 25, 150, 'Entregado', '2026-11-20'),
('ENV002', 'Distribuidora Andina', 'Cusco', 'Arequipa', 80, 320, 'En tránsito', '2026-11-21'),
('ENV003', 'Tecno Perú', 'Lima', 'Tacna', 15, 90, 'Pendiente', '2026-11-22'),
('ENV004', 'Inversiones Sol', 'Puno', 'Cusco', 120, 450, 'Entregado', '2026-11-23'),
('ENV005', 'Agroexport Sur', 'Arequipa', 'Ica', 200, 680, 'En tránsito', '2026-11-24'),
('ENV006', 'Importaciones Lima', 'Lima', 'Arequipa', 45, 210, 'Entregado', '2026-11-25'),
('ENV007', 'Corporación Norte', 'Trujillo', 'Lima', 60, 280, 'Pendiente', '2026-11-26'),
('ENV008', 'Mercado Central', 'Cusco', 'Puno', 35, 140, 'En tránsito', '2026-11-27'),
('ENV009', 'Logística Pacífico', 'Tacna', 'Arequipa', 95, 390, 'Entregado', '2026-11-28'),
('ENV010', 'Servicios Globales', 'Ica', 'Lima', 55, 230, 'Pendiente', '2026-11-29');
