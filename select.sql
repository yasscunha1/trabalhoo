INSERT INTO produto (nome, descricao, preco, imagem) VALUES

('Pizza', 'Pizza de calabresa', 35.00, 'pizzacalabresa.png'),

('Hambúrguer', 'Hambúrguer com queijo e salada', 18.00, 'hamburguer.png'),

('Milk Shake', 'Milk shake cremoso', 12.00, 'milkshake.webp'),

('Rocambole de Chocolate', 'Rocambole recheado com chocolate', 8.00, 'rocambolechocolate.jpeg'),

('Salada', 'Salada fresca e saudável', 10.00, 'salada.jpeg'),

('Batata Frita', 'Porção de batatas fritas', 15.00, 'batata.jpeg'),

('Pastel', 'Pastel recheado', 9.00, 'pastel.jpeg');

INSERT INTO usuarios (nome, email, senha) VALUES
('Otavio', 'otavio@gmail.com', '54321'),
('Joao', 'joao@gmail.com', '12345'),
('Maria', 'maria@gmail.com', '12345'),
('Pedro', 'pedro@gmail.com', '12345'),
('Ana', 'ana@gmail.com', '12345');


INSERT INTO pedido (valor_total, status, id_usuarios)
VALUES
(35.00, 'Pendente', 1),
(52.50, 'Em preparo', 2),
(25.00, 'Finalizado', 1),
(70.00, 'Pendente', 3),
(42.00, 'Finalizado', 2);