CREATE DATABASE IF NOT EXISTS taller;

USE taller;

CREATE TABLE IF NOT EXISTS usuarios(
    id_usuarios INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(100),
    ap_paterno VARCHAR(100),
    ap_materno VARCHAR(100),
    correo VARCHAR(100),
    contraseña VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS clientes(
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(50),
    telefono VARCHAR(50),
    correo VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS tiposrefa(
    id_tRefa INT AUTO_INCREMENT PRIMARY KEY,
    nombre_refa VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS stockRefa(
    id_stockRefa INT AUTO_INCREMENT PRIMARY KEY,
    nombre_refaStock VARCHAR(50),
    stock DECIMAL(10,0),
    dueño VARCHAR(50),
    id_tRefa INT,
    FOREIGN KEY (id_tRefa) REFERENCES tiposrefa(id_tRefa)
);

CREATE TABLE IF NOT EXISTS historialVentas(
    id_hVentas INT AUTO_INCREMENT PRIMARY KEY,
    nombre_venta VARCHAR(50),
    fecha_venta DATE,
    costo_venta VARCHAR(50),
    cantidad_venta DECIMAL(10,0),
    id_tRefa INT,
    id_stockRefa INT,
    FOREIGN KEY (id_tRefa) REFERENCES tiposRefa(id_tRefa),
    FOREIGN KEY (id_stockRefa) REFERENCES stockRefa(id_stockRefa)
);

CREATE TABLE IF NOT EXISTS historialCompras(
    id_hCompras INT AUTO_INCREMENT PRIMARY KEY,
    nombre_compra VARCHAR(50),
    fecha_compra DATE,
    costo_compra VARCHAR(50),
    cantidad_compra DECIMAL(10,0),
    id_tRefa INT,
    id_stockRefa INT,
    FOREIGN KEY (id_tRefa) REFERENCES tiposRefa(id_tRefa),
    FOREIGN KEY (id_stockRefa) REFERENCES stockRefa(id_stockRefa)
);

CREATE TABLE IF NOT EXISTS trabajos(
    id_trabajos INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(50),
    marca VARCHAR(50),
    submarca VARCHAR(50),
    placas VARCHAR(20),
    color VARCHAR(20),
    descripcion TEXT,
    fecha_entrada DATE,
    fecha_salida DATE,
    total DECIMAL(10,0)
);