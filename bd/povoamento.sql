INSERT INTO `ama`.`casa` (`nome`) VALUES ('Copas'),('Chapeleiro'),('Gato'),('Coelho');

INSERT INTO `ama`.`jogador` (`email`, `senha`, `username`) VALUES ('pettiprince@gmail.com', '123', 'petti');
INSERT INTO `ama`.`jogador` (`email`, `senha`, `username`) VALUES ('cardan@gmail.com', '321', 'cobrinha');
INSERT INTO `ama`.`jogador` (`email`, `senha`, `username`) VALUES ('bascubas@gmail.com', '1900', 'cadever');
INSERT INTO `ama`.`jogador` (`email`, `senha`, `username`) VALUES ('howl@outlook.com', '1', 'pendragon');
INSERT INTO `ama`.`jogador` (`email`, `senha`, `username`) VALUES ('odisseu@gmail.com', 'penelope', 'odysseus');

INSERT INTO `ama`.`personagem` (`nome`, `idade`, `serie`, `descricao`, `casa_id`, `attr_cafe`, `attr_imaginario`, `attr_caos`, `attr_amor`, `pe`, `pv`) VALUES ('Rosa', '1', '1', 'uma bela flor', '1', '1', '1', '1', '1', '11', '11');
INSERT INTO `ama`.`personagem` (`nome`, `idade`, `serie`, `descricao`, `casa_id`, `attr_cafe`, `attr_imaginario`, `attr_caos`, `attr_amor`, `pe`, `pv`) VALUES ('Rei', '150', '50', 'um rei que manda nos ratos', '2', '0', '10', '3', '1', '5', '5');
INSERT INTO `ama`.`personagem` (`nome`, `idade`, `serie`, `descricao`, `casa_id`, `attr_cafe`, `attr_imaginario`, `attr_caos`, `attr_amor`, `pe`, `pv`) VALUES ('Jude', '26', '2', 'uma linda mulher, minha rainha', '1', '10', '1', '1', '10', '1', '1');
INSERT INTO `ama`.`personagem` (`nome`, `idade`, `serie`, `descricao`, `casa_id`, `attr_cafe`, `attr_imaginario`, `attr_caos`, `attr_amor`, `pe`, `pv`) VALUES ('Verme', '1', '1', 'ao verme que primeiro roeu as frias carne do meu cadaver', '4', '0', '0', '0', '0', '1', '1');
INSERT INTO `ama`.`personagem` (`nome`, `idade`, `serie`, `descricao`, `casa_id`, `attr_cafe`, `attr_imaginario`, `attr_caos`, `attr_amor`, `pe`, `pv`) VALUES ('Mago pendragon', '?', '3', 'um mago muito poderoso', '3', '5', '11', '11', '11', '11', '11');
INSERT INTO `ama`.`personagem` (`nome`, `idade`, `serie`, `descricao`, `casa_id`, `attr_cafe`, `attr_imaginario`, `attr_caos`, `attr_amor`, `pe`, `pv`) VALUES ('Faxineira', '26', '2', 'uma faxineira doida', '4', '7', '5', '12', '10', '5', '15');
INSERT INTO `ama`.`personagem` (`nome`, `idade`, `serie`, `descricao`, `casa_id`, `attr_cafe`, `attr_imaginario`, `attr_caos`, `attr_amor`, `pe`, `pv`) VALUES ('Penelope', '40', '3', 'rainha de ilíada, mãe de telemáco', '1', '10', '10', '10', '10', '10', '10');

INSERT INTO `ama`.`arma` (`descricao`, `personagem_id`) VALUES ('espinhos', '1');
INSERT INTO `ama`.`arma` (`descricao`, `personagem_id`) VALUES ('trono', '2');
INSERT INTO `ama`.`arma` (`descricao`, `personagem_id`) VALUES ('adaga', '3');
INSERT INTO `ama`.`arma` (`descricao`, `personagem_id`) VALUES ('fome', '4');
INSERT INTO `ama`.`arma` (`descricao`, `personagem_id`) VALUES ('calcifer', '5');
INSERT INTO `ama`.`arma` (`descricao`, `personagem_id`) VALUES ('calcifer', '6');
INSERT INTO `ama`.`arma` (`descricao`, `personagem_id`) VALUES ('odisseu', '7');

INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula1', 'on', '1');
INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula3', 'on', '2');
INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula2', 'on', '3');
INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula3', 'on', '3');
INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula1', 'on', '4');
INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula2', 'on', '5');
INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula3', 'on', '6');
INSERT INTO `ama`.`aula` (`nome`, `ativa`, `personagem_id`) VALUES ('aula3', 'on', '7');

INSERT INTO `ama`.`equipamento` (`descricao`, `personagem_id`) VALUES ('petalas', '1');
INSERT INTO `ama`.`equipamento` (`descricao`, `personagem_id`) VALUES ('cetro', '2');
INSERT INTO `ama`.`equipamento` (`descricao`, `personagem_id`) VALUES ('cardan', '3');
INSERT INTO `ama`.`equipamento` (`descricao`, `personagem_id`) VALUES ('caixão', '4');
INSERT INTO `ama`.`equipamento` (`descricao`, `personagem_id`) VALUES ('anel', '5');
INSERT INTO `ama`.`equipamento` (`descricao`, `personagem_id`) VALUES ('vassoura', '6');
INSERT INTO `ama`.`equipamento` (`descricao`, `personagem_id`) VALUES ('tear', '7');

INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade1', 'on', '1');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade3', 'on', '1');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade10', 'on', '2');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade5', 'on', '3');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade8', 'on', '4');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade10', 'on', '5');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade3', 'on', '5');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade2', 'on', '6');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade1', 'on', '6');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade6', 'on', '7');
INSERT INTO `ama`.`habilidade` (`nome`, `ativa`, `personagem_id`) VALUES ('habilidade4', 'on', '7');

INSERT INTO `ama`.`ficha` (`personagem_id`) VALUES ('1');
INSERT INTO `ama`.`ficha` (`personagem_id`) VALUES ('2');
INSERT INTO `ama`.`ficha` (`personagem_id`) VALUES ('3');
INSERT INTO `ama`.`ficha` (`personagem_id`) VALUES ('4');
INSERT INTO `ama`.`ficha` (`personagem_id`) VALUES ('5');
INSERT INTO `ama`.`ficha` (`personagem_id`) VALUES ('6');
INSERT INTO `ama`.`ficha` (`personagem_id`) VALUES ('7');

INSERT INTO `ama`.`registro` (`jogador_id`, `ficha_id`, `tipo_acesso`) VALUES ('1', '1', '0');
INSERT INTO `ama`.`registro` (`jogador_id`, `ficha_id`, `tipo_acesso`) VALUES ('1', '2', '0');
INSERT INTO `ama`.`registro` (`jogador_id`, `ficha_id`, `tipo_acesso`) VALUES ('2', '3', '0');
INSERT INTO `ama`.`registro` (`jogador_id`, `ficha_id`, `tipo_acesso`) VALUES ('3', '4', '0');
INSERT INTO `ama`.`registro` (`jogador_id`, `ficha_id`, `tipo_acesso`) VALUES ('4', '5', '0');
INSERT INTO `ama`.`registro` (`jogador_id`, `ficha_id`, `tipo_acesso`) VALUES ('4', '6', '0');
INSERT INTO `ama`.`registro` (`jogador_id`, `ficha_id`, `tipo_acesso`) VALUES ('5', '7', '0');



