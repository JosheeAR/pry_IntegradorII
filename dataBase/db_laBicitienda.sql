CREATE DATABASE IF NOT EXISTS db_laBicitienda


CREATE TABLE usuarios(
 id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 correo VARCHAR(100) NOT NULL UNIQUE,
 contraseña_hash VARCHAR(255) NOT NULL,
 rol ENUM('admin','tecnico') NOT NULL,
 activo TINYINT(1) DEFAULT 1,
 fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 ultima_sesion TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE clientes(
 id_cliente INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(150) NOT NULL,
 contacto_telefono VARCHAR(20) NOT NULL,
 contacto_email VARCHAR(100),
 direccion TEXT,
 fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 notas TEXT,
 activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE bicicletas(
 id_bicicleta INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_cliente INT UNSIGNED NOT NULL,
 marca VARCHAR(50) NOT NULL,
 modelo VARCHAR(50) NOT NULL,
 tipo VARCHAR(30),
 color VARCHAR(30),
 numero_serie VARCHAR(100) UNIQUE,
 año_fabricacion YEAR,
 foto_url VARCHAR(255),
 notas TEXT,
 fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_bici_cliente FOREIGN KEY(id_cliente) REFERENCES clientes(id_cliente)
) ENGINE=InnoDB;

CREATE TABLE categorias(
 id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL UNIQUE,
 descripcion TEXT,
 activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE proveedores(
 id_proveedor INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(150) NOT NULL,
 contacto_nombre VARCHAR(100),
 telefono VARCHAR(20),
 email VARCHAR(100),
 direccion TEXT,
 ruc VARCHAR(20),
 fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 activo TINYINT(1) DEFAULT 1,
 notas TEXT
) ENGINE=InnoDB;

CREATE TABLE productos(
 id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_categoria INT UNSIGNED NOT NULL,
 id_proveedor INT UNSIGNED,
 sku VARCHAR(50) NOT NULL UNIQUE,
 nombre VARCHAR(150) NOT NULL,
 descripcion TEXT,
 precio_compra DECIMAL(10,2),
 precio_venta DECIMAL(10,2) NOT NULL,
 stock_actual INT NOT NULL DEFAULT 0,
 stock_minimo INT NOT NULL DEFAULT 0,
 unidad_medida ENUM('Unidad','Par','Juego','Metro','Litro','Kilo') DEFAULT 'Unidad',
 activo TINYINT(1) DEFAULT 1,
 fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(id_categoria) REFERENCES categorias(id_categoria),
 FOREIGN KEY(id_proveedor) REFERENCES proveedores(id_proveedor)
) ENGINE=InnoDB;

CREATE TABLE ordenes_servicio(
 id_orden INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 codigo_seguimiento VARCHAR(10) UNIQUE,
 id_cliente INT UNSIGNED NOT NULL,
 id_bicicleta INT UNSIGNED NOT NULL,
 id_usuario_creador INT UNSIGNED NOT NULL,
 id_usuario_asignado INT UNSIGNED,
 fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 fecha_estimada_entrega DATE,
 fecha_finalizacion TIMESTAMP NULL,
 estado ENUM('Pendiente','En Diagnostico','Esperando Aprobacion','En Reparacion','Listo para Entrega','Entregado','Cancelado') DEFAULT 'Pendiente',
 prioridad ENUM('Baja','Normal','Alta','Urgente') DEFAULT 'Normal',
 descripcion_problema TEXT NOT NULL,
 diagnostico_tecnico TEXT,
 observaciones_entrega TEXT,
 costo_mano_obra DECIMAL(10,2) DEFAULT 0,
 costo_productos DECIMAL(10,2) DEFAULT 0,
 descuento DECIMAL(10,2) DEFAULT 0,
 costo_total DECIMAL(10,2) DEFAULT 0,
 requiere_aprobacion TINYINT(1) DEFAULT 0,
 fecha_aprobacion TIMESTAMP NULL,
 aprobado_por_cliente TINYINT(1) DEFAULT 0,
 FOREIGN KEY(id_cliente) REFERENCES clientes(id_cliente),
 FOREIGN KEY(id_bicicleta) REFERENCES bicicletas(id_bicicleta),
 FOREIGN KEY(id_usuario_creador) REFERENCES usuarios(id_usuario),
 FOREIGN KEY(id_usuario_asignado) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE detalle_orden(
 id_detalle INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_orden INT UNSIGNED NOT NULL,
 id_producto INT UNSIGNED NOT NULL,
 cantidad INT NOT NULL,
 precio_unitario_congelado DECIMAL(10,2) NOT NULL,
 subtotal DECIMAL(10,2) NOT NULL,
 FOREIGN KEY(id_orden) REFERENCES ordenes_servicio(id_orden),
 FOREIGN KEY(id_producto) REFERENCES productos(id_producto)
) ENGINE=InnoDB;

CREATE TABLE citas(
 id_cita INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_cliente INT UNSIGNED NOT NULL,
 id_bicicleta INT UNSIGNED,
 fecha_hora DATETIME NOT NULL,
 id_usuario_asignado INT UNSIGNED,
 motivo TEXT NOT NULL,
 estado VARCHAR(25),
 fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 notas TEXT,
 FOREIGN KEY(id_cliente) REFERENCES clientes(id_cliente),
 FOREIGN KEY(id_bicicleta) REFERENCES bicicletas(id_bicicleta),
 FOREIGN KEY(id_usuario_asignado) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE pagos(
 id_pago INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_orden INT UNSIGNED NOT NULL,
 monto DECIMAL(10,2) NOT NULL,
 metodo_pago ENUM('Efectivo','Tarjeta Debito','Tarjeta Credito','Transferencia','Yape','Plin','Otro') NOT NULL,
 fecha_pago TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 numero_comprobante VARCHAR(50),
 tipo_comprobante ENUM('Boleta','Factura','Recibo') DEFAULT 'Boleta',
 id_usuario_registra INT UNSIGNED NOT NULL,
 notas TEXT,
 FOREIGN KEY(id_orden) REFERENCES ordenes_servicio(id_orden),
 FOREIGN KEY(id_usuario_registra) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE garantias(
 id_garantia INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_orden INT UNSIGNED NOT NULL,
 fecha_inicio DATE NOT NULL,
 fecha_fin DATE NOT NULL,
 descripcion TEXT,
 condiciones TEXT,
 estado ENUM('Activa','Vencida','Usada','Cancelada') DEFAULT 'Activa',
 fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(id_orden) REFERENCES ordenes_servicio(id_orden)
) ENGINE=InnoDB;

CREATE TABLE historial_estados_orden(
 id_historial INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_orden INT UNSIGNED NOT NULL,
 estado_anterior VARCHAR(30),
 estado_nuevo VARCHAR(30) NOT NULL,
 id_usuario INT UNSIGNED NOT NULL,
 fecha_cambio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 comentario TEXT,
 FOREIGN KEY(id_orden) REFERENCES ordenes_servicio(id_orden),
 FOREIGN KEY(id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE movimientos_inventario(
 id_movimiento INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_producto INT UNSIGNED NOT NULL,
 tipo_movimiento ENUM('Entrada','Salida','Ajuste','Merma','Devolucion') NOT NULL,
 cantidad INT NOT NULL,
 stock_anterior INT NOT NULL,
 stock_nuevo INT NOT NULL,
 id_usuario INT UNSIGNED NOT NULL,
 id_orden INT UNSIGNED,
 fecha_movimiento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 motivo TEXT,
 costo_unitario DECIMAL(10,2),
 FOREIGN KEY(id_producto) REFERENCES productos(id_producto),
 FOREIGN KEY(id_usuario) REFERENCES usuarios(id_usuario),
 FOREIGN KEY(id_orden) REFERENCES ordenes_servicio(id_orden)
) ENGINE=InnoDB;

CREATE TABLE notificaciones(
 id_notificacion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_orden INT UNSIGNED NOT NULL,
 tipo ENUM('SMS','Email','WhatsApp','Llamada') NOT NULL,
 destinatario VARCHAR(100) NOT NULL,
 asunto VARCHAR(200),
 mensaje TEXT NOT NULL,
 fecha_programada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 fecha_envio TIMESTAMP NULL,
 estado ENUM('Pendiente','Enviado','Error','Cancelado') DEFAULT 'Pendiente',
 error_detalle TEXT,
 FOREIGN KEY(id_orden) REFERENCES ordenes_servicio(id_orden)
) ENGINE=InnoDB;

CREATE TABLE configuracion(
 clave VARCHAR(50) PRIMARY KEY,
 valor VARCHAR(255) NOT NULL,
 descripcion VARCHAR(255),
 tipo_dato ENUM('texto','numero','booleano','fecha') DEFAULT 'texto'
);
