-- 2. Crear base
CREATE DATABASE biblioteca_virtual;
-- 3. Usarla
USE biblioteca_virtual;

-- 4. Tabla usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- 5. Tabla libros
CREATE TABLE IF NOT EXISTS libros (
    id_libro INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    genero VARCHAR(50) NOT NULL DEFAULT 'General'
) ENGINE=InnoDB;

-- 6. Tabla prestamos (ya con las columnas nuevas incluidas)
CREATE TABLE IF NOT EXISTS prestamos (
    id_prestamo INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_libro INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_devolucion DATE DEFAULT NULL,
    estado ENUM('activo', 'devuelto') DEFAULT 'activo',
    CONSTRAINT fk_usuario_prestamo 
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_libro_prestamo 
        FOREIGN KEY (id_libro) REFERENCES libros(id_libro)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Tabla compras
CREATE TABLE IF NOT EXISTS compras (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_compra DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_usuario_compra
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 8. Tabla detalle_compras
CREATE TABLE IF NOT EXISTS detalle_compras (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_compra INT NOT NULL,
    id_libro INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_compra_detalle
        FOREIGN KEY (id_compra) REFERENCES compras(id_compra)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_libro_detalle
        FOREIGN KEY (id_libro) REFERENCES libros(id_libro)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. Tabla facturas
CREATE TABLE IF NOT EXISTS facturas (
    id_factura INT AUTO_INCREMENT PRIMARY KEY,
    id_compra INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha_emision DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_compra_factura
        FOREIGN KEY (id_compra) REFERENCES compras(id_compra)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_usuario_factura
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. Insertar usuarios
INSERT INTO usuarios (nombre, correo, password) VALUES
('Juan Pérez', 'juan@example.com', '123456'),
('María López', 'maria@example.com', 'abcdef'),
('Carlos Gómez', 'carlos@example.com', 'qwerty'),
('Ana Torres', 'ana@example.com', 'password'),
('Luis Martínez', 'luis@example.com', 'admin123');

-- 11. Insertar libros
INSERT INTO libros (titulo, autor, precio, stock, genero) VALUES
('Don Quijote', 'Miguel de Cervantes', 15.00, 10, 'Literatura'),
('Cien años de soledad', 'Gabriel García Márquez', 20.00, 5, 'Literatura'),
('El Principito', 'Antoine de Saint-Exupéry', 12.50, 20, 'Literatura'),
('It', 'Stephen King', 18.00, 8, 'Terror'),
('El Resplandor', 'Stephen King', 16.00, 6, 'Terror'),
('Drácula', 'Bram Stoker', 14.00, 10, 'Terror'),
('Frankenstein', 'Mary Shelley', 13.00, 9, 'Terror'),
('Orgullo y Prejuicio', 'Jane Austen', 15.00, 12, 'Romance'),
('Cumbres Borrascosas', 'Emily Brontë', 14.00, 8, 'Romance'),
('Me Before You', 'Jojo Moyes', 16.00, 7, 'Romance'),
('El Diario de Bridget Jones', 'Helen Fielding', 13.50, 5, 'Romance'),
('El Señor de los Anillos', 'J.R.R. Tolkien', 25.00, 6, 'Fantasía'),
('Harry Potter y la Piedra Filosofal', 'J.K. Rowling', 20.00, 10, 'Fantasía'),
('Las Crónicas de Narnia', 'C.S. Lewis', 18.00, 8, 'Fantasía'),
('El Nombre del Viento', 'Patrick Rothfuss', 22.00, 5, 'Fantasía'),
('1984', 'George Orwell', 15.00, 10, 'Ciencia Ficción'),
('Un Mundo Feliz', 'Aldous Huxley', 14.00, 8, 'Ciencia Ficción'),
('Fahrenheit 451', 'Ray Bradbury', 13.00, 9, 'Ciencia Ficción'),
('Dune', 'Frank Herbert', 20.00, 6, 'Ciencia Ficción'),
('Sapiens', 'Yuval Noah Harari', 22.00, 7, 'Historia'),
('El Arte de la Guerra', 'Sun Tzu', 10.00, 15, 'Historia'),
('Breve Historia del Tiempo', 'Stephen Hawking', 18.00, 6, 'Historia'),
('La Odisea', 'Homero', 12.00, 10, 'Historia'),
('La Isla del Tesoro', 'Robert L. Stevenson', 13.00, 9, 'Aventura'),
('Moby Dick', 'Herman Melville', 15.00, 7, 'Aventura'),
('El Conde de Montecristo', 'Alejandro Dumas', 19.00, 5, 'Aventura'),
('Veinte Mil Leguas de Viaje Submarino', 'Julio Verne', 16.00, 8, 'Aventura');

-- 12. Verificar todo
SELECT * FROM usuarios;
SELECT * FROM libros ORDER BY genero;
SELECT * FROM prestamos;
SELECT * FROM compras;
SELECT * FROM detalle_compras;
SELECT * FROM facturas;