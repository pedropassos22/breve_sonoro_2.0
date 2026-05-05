CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin','usuario') DEFAULT 'usuario',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bandas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    imagem VARCHAR(255) NULL,
    ano_formacao YEAR NULL,
    cidade VARCHAR(150) NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE albuns (
    id INT AUTO_INCREMENT PRIMARY KEY,

    banda_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    ano YEAR NULL,
    capa VARCHAR(255) NULL,

    criado_por INT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (banda_id) REFERENCES bandas(id)
        ON DELETE CASCADE,

    FOREIGN KEY (criado_por) REFERENCES usuarios(id)
        ON DELETE SET NULL
);