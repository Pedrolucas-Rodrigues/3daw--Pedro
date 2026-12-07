# Albergue do Almeidão

Aplicação acadêmica em PHP puro, MySQL, HTML, CSS e JavaScript.

## Instalação no XAMPP
1. Copie a pasta `albergue-almeida` para `C:\xampp\htdocs\`.
2. Inicie Apache e MySQL no XAMPP.
3. Abra `http://localhost/phpmyadmin`.
4. Importe `database/albergue.sql`.
5. Confira usuário/senha do MySQL em `config/conexao.php`.
6. Abra `http://localhost/albergue-almeida/database/seed_demo.php` para inserir dados de demonstração.
7. Apague `database/seed_demo.php` após executar.
8. Acesse `http://localhost/albergue-almeida/`.

## Contas demonstrativas
- Admin: `admin@almeida.com` / `Admin@123`
- Cliente: `cliente@almeida.com` / `Cliente@123`

## Funcionalidades
- Cadastro e login de cliente; perfil admin separado.
- CRUD básico de quartos e camas (criar, listar, ativar/desativar e excluir).
- Reserva de cama(s), com preço individual e checagem de conflito por período.
- Para reservar o quarto inteiro, selecione todas as camas disponíveis desse quarto.
- Cancelamento de reservas futuras pelo cliente.
- Consulta e pagamento demonstrativo.

## Observações
- Pagamentos são simulados; nenhum dinheiro é processado.
- Para produção, revisar segurança, política de cancelamento, e-mail, logs, backup e configuração HTTPS.
- `BASE_URL` em `config/config.php` assume a pasta `/albergue-almeida`.
