# Mercado - Sistema de Controle de Estoque (TechAcademy3)

Projeto mínimo pronto em PHP (MVC simples) usando MySQL e Composer.

## Requisitos
- PHP 8.1+
- MySQL
- Composer

## Como usar (rápido)
1. Extraia o zip e abra a pasta `mercado_project`.
2. Copie `.env.example` para `.env` e ajuste as credenciais do banco.
3. Importe o banco: `mysql -u USER -p DBNAME < migrations.sql`
   - ou use `migrations.sql` para criar o schema.
4. Instale dependências: `composer install`
5. Rode o servidor embutido do PHP (apontando para a pasta `public`):
   ```
   php -S localhost:8000 -t public
   ```
6. Acesse `http://localhost:8000` e use o sistema.

### Observações
- Senhas e segurança minimais (projeto educacional).
- Erros não são exibidos ao usuário (configuração básica).
