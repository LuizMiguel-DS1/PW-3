# CRUD Mundo — PHP + MySQL + HTML + CSS + JS

Sistema de cadastro (CRUD) de Continentes, Países, Cidades e Governantes, com **tela de autenticação de usuário**.

## Como rodar

1. Suba os arquivos em um servidor com PHP (ex: XAMPP/WAMP/Laragon) e MySQL.
2. Importe o arquivo `database/bd_mundo.sql` no seu MySQL (ele cria o banco `bd_mundo`, todas as tabelas e o usuário administrador padrão).
3. Ajuste, se necessário, as credenciais em `config/conexao.php`.
4. Acesse `index.php` pelo navegador — você será redirecionado automaticamente para a tela de login.

## Login padrão

| Usuário | Senha      |
|---------|------------|
| admin   | admin123   |

Como é o primeiro acesso desse usuário, o sistema vai obrigar a troca da senha assim que você entrar pela primeira vez.

## Autenticação do Usuário

O acesso ao sistema agora exige login. Isso foi implementado através de:

- **Tabela `usuarios`**: guarda nome, usuário, senha (com hash bcrypt via `password_hash`), quantidade de tentativas de login incorretas, se a conta está bloqueada e se é o primeiro acesso do usuário.
- **Tabela `logs`**: registra automaticamente todas as ações relevantes do sistema — login com sucesso, tentativa de senha incorreta, bloqueio de conta, troca de senha, logout, além dos cadastros e exclusões feitos no CRUD.

### Bloqueio após 3 tentativas incorretas

Cada vez que o usuário digita a senha errada, o contador de tentativas na tabela `usuarios` é incrementado. Ao atingir **3 tentativas consecutivas incorretas**, a conta é automaticamente marcada como bloqueada (`bloqueado = 1`) e o acesso passa a ser negado mesmo que a senha correta seja digitada depois — até que a coluna seja resetada manualmente no banco:

```sql
UPDATE usuarios SET tentativas = 0, bloqueado = 0 WHERE usuario = 'admin';
```

Ao acertar a senha antes de completar 3 erros, o contador é zerado normalmente.

### Troca de senha obrigatória no primeiro acesso

Todo usuário é criado com `primeiro_acesso = 1`. Ao fazer login pela primeira vez, o sistema redireciona obrigatoriamente para a tela de troca de senha (`pages/trocar_senha.php`) antes de liberar qualquer outra página — inclusive tentar acessar diretamente uma URL do sistema é bloqueado enquanto essa troca não é feita. Depois de trocar a senha, `primeiro_acesso` vira `0` e o usuário passa a acessar o sistema normalmente.

## Estrutura de pastas

```
CRUD-MUNDO/
├── actions/
│   ├── salvar.php          # grava cadastros do CRUD (protegido por login)
│   ├── excluir.php         # exclui registros do CRUD (protegido por login)
│   ├── autenticar.php      # processa o login / controla tentativas e bloqueio
│   ├── atualizar_senha.php # processa a troca de senha
│   └── logout.php          # encerra a sessão
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── config/
│   ├── conexao.php         # conexão com o MySQL
│   └── auth.php            # exigirLogin() e registrarLog()
├── database/
│   └── bd_mundo.sql        # schema completo + usuário admin padrão
├── pages/
│   ├── paises.php
│   ├── cidades.php
│   ├── continentes.php
│   ├── governantes.php
│   ├── login.php           # tela de login
│   └── trocar_senha.php    # tela de troca de senha obrigatória
├── index.php                # dashboard (protegido por login)
└── README.md
```
