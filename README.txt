Mural Emaús — PHP + MySQL
=========================

1) Banco de Dados (MySQL)
-------------------------
- Importe o arquivo `db.sql` no seu MySQL (por exemplo, via phpMyAdmin, MySQL Workbench ou CLI).
- Isso criará o banco `mural_emaus` e a tabela `photos`.

2) Configurar credenciais
-------------------------
- Abra `config.php` e ajuste $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS conforme seu ambiente.
- Em XAMPP/WAMP, geralmente usuário é `root` e senha vazia.

3) Colocar no servidor
----------------------
- Copie a pasta `mural-emaus-php` para o diretório do servidor (ex.: `htdocs` no XAMPP ou `public_html` na hospedagem).
- A pasta `uploads` precisa estar com permissão de escrita pelo PHP.

4) Acessar
----------
- Acesse `http://localhost/mural-emaus-php/` (ou seu domínio).
- Envie uma imagem (JPG, PNG, WEBP até 5MB) e, se quiser, escreva uma legenda.
- A legenda aparecerá acima do selo `#Emaús` em cada foto.

Segurança/Boas práticas
-----------------------
- Uploads têm limite de 5MB e validação de tipo MIME.
- Os arquivos são salvos com nomes aleatórios.
- A pasta `uploads` inclui um `.htaccess` para impedir execução de scripts.

Bom uso! :)